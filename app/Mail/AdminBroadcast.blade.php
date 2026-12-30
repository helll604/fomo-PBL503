<?php

namespace App\Http\Controllers;

use App\Models\EarlyAccessClaim;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;

class AdminBroadcastController extends Controller
{
    public function index()
    {
        $this->authorizeAdmin();

        $counts = [
            'early_access' => $this->getRecipients('early_access')->count(),
            'peserta' => $this->getRecipients('peserta')->count(),
            'penyelenggara' => $this->getRecipients('penyelenggara')->count(),
            'semua' => $this->getRecipients('semua')->count(),
        ];

        $earlyAccessList = Schema::hasTable('early_access_claims')
            ? EarlyAccessClaim::query()->latest()->take(50)->get()
            : collect();

        $history = Schema::hasTable('admin_broadcasts')
            ? DB::table('admin_broadcasts')
                ->orderByDesc('created_at')
                ->take(10)
                ->get()
            : (Schema::hasTable('admin_notifications')
                ? DB::table('admin_notifications')
                    ->where('type', 'pengumuman')
                    ->orderByDesc('created_at')
                    ->take(10)
                    ->get()
                : collect());

        return view('admin.broadcasts', [
            'counts' => $counts,
            'earlyAccessList' => $earlyAccessList,
            'history' => $history,
        ]);
    }

    public function send(Request $request): RedirectResponse
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'target' => ['required', 'in:early_access,peserta,penyelenggara,semua'],
            'category_label' => ['nullable', 'string', 'max:40'],
            'subject' => ['required', 'string', 'max:120'],
            'heading' => ['required', 'string', 'max:120'],
            'message' => ['required', 'string', 'max:3000'],
            'cta_text' => ['nullable', 'string', 'max:40'],
            'cta_url' => ['nullable', 'url', 'max:255'],
        ], [
            'target.required' => 'Pilih target penerima pengumuman.',
            'subject.required' => 'Subjek email wajib diisi.',
            'heading.required' => 'Judul pengumuman wajib diisi.',
            'message.required' => 'Isi pesan pengumuman wajib diisi.',
            'cta_url.url' => 'URL tombol aksi harus berupa tautan lengkap (https://...).',
        ]);

        $recipients = $this->getRecipients($validated['target']);

        if ($recipients->isEmpty()) {
            return back()->withInput()->with('error', 'Belum ada penerima pada target yang dipilih.');
        }

        $targetLabel = match ($validated['target']) {
            'early_access' => 'Early Access / Waiting List',
            'peserta' => 'Semua Peserta',
            'penyelenggara' => 'Semua Penyelenggara',
            default => 'Semua Pengguna & Early Access',
        };

        $categoryLabel = trim((string) ($validated['category_label'] ?? '')) ?: 'PENGUMUMAN';
        $ctaText = trim((string) ($validated['cta_text'] ?? '')) ?: null;
        $ctaUrl = trim((string) ($validated['cta_url'] ?? '')) ?: null;

        $sent = 0;
        $failed = 0;
        $firstError = null;

        foreach ($recipients as $recipient) {
            try {
                $viewData = [
                    'mailSubject' => $validated['subject'],
                    'categoryLabel' => $categoryLabel,
                    'heading' => $validated['heading'],
                    'bodyMessage' => $validated['message'],
                    'recipientName' => $recipient['name'],
                    'ctaText' => ($ctaText && $ctaUrl) ? $ctaText : null,
                    'ctaUrl' => ($ctaText && $ctaUrl) ? $ctaUrl : null,
                ];

                Mail::send('emails.admin-broadcast', $viewData, function ($mail) use ($recipient, $validated) {
                    $mail->to($recipient['email'])->subject($validated['subject']);
                });

                $sent++;
            } catch (\Throwable $e) {
                $failed++;
                if ($firstError === null) {
                    $firstError = $e->getMessage();
                }
                Log::warning('Gagal mengirim email pengumuman admin: ' . $e->getMessage(), [
                    'email' => $recipient['email'],
                    'target' => $validated['target'],
                ]);
            }
        }

        if ($sent === 0 && $failed > 0) {
            $errorMsg = "Pengumuman gagal dikirim ke {$failed} penerima ({$targetLabel}). Cek konfigurasi MAIL_* di .env atau lihat storage/logs/laravel.log.";
            if (config('app.debug') && $firstError) {
                $errorMsg .= ' Detail: ' . $firstError;
            }

            return back()->withInput()->with('error', $errorMsg);
        }

        if (Schema::hasTable('admin_broadcasts')) {
            DB::table('admin_broadcasts')->insert([
                'sent_by' => auth()->id(),
                'target' => $validated['target'],
                'target_label' => $targetLabel,
                'category_label' => $categoryLabel,
                'subject' => $validated['subject'],
                'heading' => $validated['heading'],
                'message' => $validated['message'],
                'cta_text' => $ctaText,
                'cta_url' => $ctaUrl,
                'total_recipients' => $recipients->count(),
                'sent_count' => $sent,
                'failed_count' => $failed,
                'status' => $failed === 0 ? 'sent' : ($sent > 0 ? 'partial' : 'failed'),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        if (Schema::hasTable('admin_notifications')) {
            DB::table('admin_notifications')->insert([
                'type' => 'pengumuman',
                'user_id' => auth()->id(),
                'organizer_id' => null,
                'title' => $validated['subject'],
                'message' => "Target: {$targetLabel} · Terkirim: {$sent}" . ($failed > 0 ? ", Gagal: {$failed}" : ''),
                'url' => '/admin/pengumuman',
                'read_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $statusMsg = "Pengumuman berhasil dikirim ke {$sent} penerima ({$targetLabel}).";
        if ($failed > 0) {
            $statusMsg .= " {$failed} email gagal terkirim.";
        }

        return redirect()->route('admin.broadcasts')->with('status', $statusMsg);
    }

    private function getRecipients(string $target)
    {
        $map = [];

        if (in_array($target, ['early_access', 'semua'], true) && Schema::hasTable('early_access_claims')) {
            $claims = EarlyAccessClaim::query()->select(['email'])->get();
            foreach ($claims as $claim) {
                $email = mb_strtolower(trim((string) $claim->email));
                if ($email && filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $map[$email] = [
                        'email' => $email,
                        'name' => null,
                    ];
                }
            }
        }

        if (in_array($target, ['peserta', 'semua'], true) && Schema::hasTable('users')) {
            $users = DB::table('users')
                ->where('role', 'peserta')
                ->whereNotNull('email')
                ->select(['name', 'email'])
                ->get();

            foreach ($users as $user) {
                $email = mb_strtolower(trim((string) $user->email));
                if ($email && filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $map[$email] = [
                        'email' => $email,
                        'name' => $user->name ?: null,
                    ];
                }
            }
        }

        if (in_array($target, ['penyelenggara', 'semua'], true) && Schema::hasTable('users')) {
            $hosts = DB::table('users')
                ->whereIn('role', ['penyelenggara', 'organizer'])
                ->whereNotNull('email')
                ->select(['name', 'email'])
                ->get();

            foreach ($hosts as $host) {
                $email = mb_strtolower(trim((string) $host->email));
                if ($email && filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $map[$email] = [
                        'email' => $email,
                        'name' => $host->name ?: null,
                    ];
                }
            }
        }

        return collect(array_values($map));
    }

    private function authorizeAdmin(): void
    {
        $user = auth()->user();
        abort_unless($user && $user->role === 'admin', 403);
    }
}