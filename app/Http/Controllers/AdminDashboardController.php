<?php

namespace App\Http\Controllers;

use App\Support\AdminNotifications;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AdminDashboardController extends Controller
{
    private const SLA_HOURS = 48;

    public function index()
    {
        $admin = auth()->user();
        abort_unless($admin && $admin->role === 'admin', 403);

        Carbon::setLocale('id');
        $weekAgo = now()->subWeek();

        $totalEvents = DB::table('events')->count();
        $newEvents = DB::table('events')->where('created_at', '>=', $weekAgo)->count();
        $totalPeserta = DB::table('users')->where('role', 'peserta')->count();
        $newPeserta = DB::table('users')
            ->where('role', 'peserta')
            ->where('created_at', '>=', $weekAgo)
            ->count();

        $activeHosts = DB::table('organizer_profiles as op')
            ->join('users as u', 'u.id', '=', 'op.user_id')
            ->where('u.role', 'penyelenggara')
            ->where('op.verification_status', 'terverifikasi')
            ->count();

        $pendingCount = DB::table('organizer_profiles as op')
            ->join('users as u', 'u.id', '=', 'op.user_id')
            ->where('u.role', 'penyelenggara')
            ->where('op.verification_status', 'pending')
            ->count();

        $overdue = DB::table('organizer_profiles as op')
            ->join('users as u', 'u.id', '=', 'op.user_id')
            ->where('u.role', 'penyelenggara')
            ->where('op.verification_status', 'pending')
            ->where('op.created_at', '<=', now()->subHours(self::SLA_HOURS))
            ->count();

        $stats = [
            [
                'icon' => 'ticket',
                'value' => number_format($totalEvents, 0, ',', '.'),
                'label' => 'Total Kegiatan',
                'note' => "+{$newEvents} kegiatan baru minggu ini",
            ],
            [
                'icon' => 'users',
                'value' => number_format($totalPeserta, 0, ',', '.'),
                'label' => 'Total Peserta',
                'note' => "+{$newPeserta} peserta baru terdaftar",
            ],
            [
                'icon' => 'store',
                'value' => number_format($activeHosts, 0, ',', '.'),
                'label' => 'Penyelenggara Aktif',
                'note' => 'Host komunitas terverifikasi',
            ],
            [
                'icon' => 'filewarn',
                'value' => number_format($pendingCount, 0, ',', '.'),
                'label' => 'Menunggu Tinjauan',
                'note' => $overdue > 0
                    ? "{$overdue} pengajuan melewati batas 2×24 jam"
                    : 'Batas tinjau maksimal 2×24 jam',
                'alert' => $overdue > 0,
            ],
        ];

        $rows = DB::table('organizer_profiles as op')
            ->join('users as u', 'u.id', '=', 'op.user_id')
            ->where('u.role', 'penyelenggara')
            ->where('op.verification_status', 'pending')
            ->orderBy('op.created_at')
            ->limit(3)
            ->selectRaw("
                op.user_id, op.organization_name, op.pic_name, op.bank_type,
                op.bank_account, op.account_name, op.created_at,
                u.name as user_name,
                (select c.name from events e
                    join event_categories ec on ec.event_id = e.id
                    join categories c on c.id = ec.category_id
                    where e.organizer_id = op.user_id
                    group by c.id, c.name
                    order by count(*) desc
                    limit 1) as category
            ")
            ->get();

        $requests = $rows->map(function ($r) {
            $hasAccount = !empty($r->bank_account)
                && trim((string) $r->bank_account) !== '-';

            $blocker = $this->approvalBlocker($r);

            $initials = collect(
                preg_split('/\s+/', trim($r->organization_name))
            )
                ->map(fn ($w) => Str::upper(Str::substr($w, 0, 1)))
                ->take(2)
                ->implode('');

            return [
                'id' => $r->user_id,
                'ini' => $initials,
                'name' => $r->organization_name,
                'cat' => $r->category ?? 'Belum ada kegiatan',
                'status' => $blocker === null
                    ? 'Dokumen Lengkap'
                    : 'Dokumen Tidak Lengkap',
                'pj' => $r->pic_name ?: $r->user_name,
                'time' => Carbon::parse($r->created_at)->diffForHumans(),
                'info' => $blocker === null
                    ? "{$r->bank_type} • Rekening Escrow Terisi"
                    : ($hasAccount
                        ? 'Nama rekening tidak sesuai penanggung jawab'
                        : 'Rekening escrow belum diisi'),
                'icon' => $blocker === null ? 'bank' : 'shield',
                'reject' => $blocker !== null,
                'sla' => $this->sla($r->created_at),
            ];
        });

        $escrowCount = DB::table('organizer_profiles as op')
            ->join('users as u', 'u.id', '=', 'op.user_id')
            ->where('u.role', 'penyelenggara')
            ->where('op.verification_status', 'terverifikasi')
            ->whereNotNull('op.bank_account')
            ->where('op.bank_account', '!=', '')
            ->where('op.bank_account', '!=', '-')
            ->count();

        $periode = request('periode') === 'semua'
            ? 'semua'
            : 'bulan-ini';

        $monthStart = now()->startOfMonth();
        $monthEnd = now()->endOfMonth();

        $catRows = DB::table('categories as c')
            ->leftJoin('event_categories as ec', 'ec.category_id', '=', 'c.id')
            ->leftJoin('events as e', function ($j) use (
                $periode,
                $monthStart,
                $monthEnd
            ) {
                $j->on('e.id', '=', 'ec.event_id')
                    ->where('e.status', 'published');

                if ($periode === 'bulan-ini') {
                    $j->whereBetween('e.start_at', [
                        $monthStart,
                        $monthEnd,
                    ]);
                }
            })
            ->groupBy('c.id', 'c.name')
            ->selectRaw('c.name, count(e.id) as total')
            ->orderByDesc('total')
            ->get();

        $activeEvents = DB::table('events')
            ->where('status', 'published')
            ->when(
                $periode === 'bulan-ini',
                fn ($q) => $q->whereBetween('start_at', [
                    $monthStart,
                    $monthEnd,
                ])
            )
            ->count();

        $colors = [
            '#70020F',
            '#A03A5B',
            '#490006',
            '#FE85A7',
            '#FFB1C4',
        ];

        $categories = $catRows->values()->map(fn ($c, $i) => [
            'short' => Str::before($c->name, ' '),
            'label' => $c->name,
            'value' => (int) $c->total,
            'pct' => $activeEvents > 0
                ? (int) round($c->total / $activeEvents * 100)
                : 0,
            'color' => $colors[$i % count($colors)],
        ]);

        $chartMax = max(
            10,
            (int) (ceil(($catRows->max('total') ?: 0) / 10) * 10)
        );

        return view('admin.dashboard', [
            'adminName' => $admin->name,
            'today' => now()->translatedFormat('j F Y'),
            'stats' => $stats,
            'requests' => $requests,
            'pendingCount' => $pendingCount,
            'escrowCount' => $escrowCount,
            'activeEvents' => $activeEvents,
            'periode' => $periode,
            'monthLabel' => $monthStart->translatedFormat('F Y'),
            'categories' => $categories,
            'chartMax' => $chartMax,
        ]);
    }

    public function review($id)
    {
        $admin = auth()->user();
        abort_unless($admin && $admin->role === 'admin', 403);

        Carbon::setLocale('id');

        $p = DB::table('organizer_profiles as op')
            ->join('users as u', 'u.id', '=', 'op.user_id')
            ->where('op.user_id', $id)
            ->where('u.role', 'penyelenggara')
            ->selectRaw('
                op.user_id, op.organization_name, op.pic_name,
                op.whatsapp, op.address, op.bank_type,
                op.bank_account, op.account_name,
                op.verification_status, op.verified_at,
                op.created_at as submitted_at,
                u.name as user_name, u.email,
                u.status as account_status
            ')
            ->first();

        abort_if(!$p, 404);

        $filled = fn ($v) => $v !== null
            && trim((string) $v) !== ''
            && trim((string) $v) !== '-';

        $show = fn ($v) => $filled($v)
            ? trim((string) $v)
            : 'Belum diisi';

        $same = fn ($a, $b) => $this->normalizeName($a)
            === $this->normalizeName($b);

        $item = fn ($label, $value, $icon, $state, $hint = null) => [
            'label' => $label,
            'value' => $value,
            'icon' => $icon,
            'state' => $state,
            'hint' => $hint,
        ];

        $waDigits = preg_replace('/\D/', '', (string) $p->whatsapp);

        $waState = !$filled($p->whatsapp)
            ? 'bad'
            : (
                strlen($waDigits) >= 9
                && strlen($waDigits) <= 15
                && preg_match('/^(0|62)/', $waDigits)
                    ? 'ok'
                    : 'warn'
            );

        $accState = !$filled($p->bank_account)
            ? 'bad'
            : (
                preg_match('/^\d{6,20}$/', trim((string) $p->bank_account))
                    ? 'ok'
                    : 'warn'
            );

        $nameState = !$filled($p->account_name)
            ? 'bad'
            : ($same($p->account_name, $p->pic_name) ? 'ok' : 'bad');

        $groups = [
            'Identitas' => [
                $item(
                    'Nama Organisasi',
                    $show($p->organization_name),
                    'store',
                    $filled($p->organization_name) ? 'ok' : 'bad',
                    $filled($p->organization_name) ? null : 'Wajib diisi'
                ),
                $item(
                    'Penanggung Jawab',
                    $show($p->pic_name),
                    'person',
                    $filled($p->pic_name) ? 'ok' : 'bad',
                    $filled($p->pic_name) ? null : 'Wajib diisi'
                ),
                $item(
                    'Email Akun',
                    $p->email,
                    'mail',
                    filter_var($p->email, FILTER_VALIDATE_EMAIL) ? 'ok' : 'bad',
                    null
                ),
            ],
            'Kontak & Lokasi' => [
                $item(
                    'WhatsApp',
                    $show($p->whatsapp),
                    'phone',
                    $waState,
                    $waState === 'bad'
                        ? 'Wajib diisi'
                        : ($waState === 'warn'
                            ? 'Format nomor tidak lazim, cek manual'
                            : null)
                ),
                $item(
                    'Alamat',
                    $show($p->address),
                    'pin',
                    $filled($p->address) ? 'ok' : 'bad',
                    $filled($p->address) ? null : 'Wajib diisi'
                ),
            ],
            'Rekening Pencairan' => [
                $item(
                    'Bank',
                    $show($p->bank_type),
                    'bank',
                    $filled($p->bank_type) ? 'ok' : 'bad',
                    $filled($p->bank_type) ? null : 'Belum memilih bank'
                ),
                $item(
                    'Nomor Rekening',
                    $show($p->bank_account),
                    'bank',
                    $accState,
                    $accState === 'bad'
                        ? 'Rekening belum diisi'
                        : ($accState === 'warn'
                            ? 'Berisi karakter selain angka, cek manual'
                            : null)
                ),
                $item(
                    'Nama Pemilik Rekening',
                    $show($p->account_name),
                    'person',
                    $nameState,
                    $nameState === 'ok'
                        ? null
                        : ($filled($p->account_name)
                            ? 'Harus sama dengan nama penanggung jawab (' . $show($p->pic_name) . ')'
                            : 'Wajib diisi')
                ),
            ],
        ];

        $all = collect($groups)->flatten(1);
        $total = $all->count();
        $okCount = $all->where('state', 'ok')->count();
        $hasBad = $all->contains('state', 'bad');
        $hasWarn = $all->contains('state', 'warn');

        $verdict = $hasBad
            ? [
                'key' => 'bad',
                'title' => 'Data belum lengkap',
                'text' => 'Ada isian wajib yang masih kosong. Sebaiknya tolak atau minta penyelenggara melengkapi data.',
            ]
            : ($hasWarn
                ? [
                    'key' => 'warn',
                    'title' => 'Perlu pengecekan manual',
                    'text' => 'Semua data terisi, tetapi ada isian yang janggal. Periksa dulu sebelum menyetujui.',
                ]
                : [
                    'key' => 'ok',
                    'title' => 'Siap disetujui',
                    'text' => 'Seluruh data pendaftaran lengkap dan tampak konsisten.',
                ]);

        $status = $p->verification_status;

        $timeline = [
            [
                'state' => 'done',
                'title' => 'Pendaftaran masuk',
                'note' => Carbon::parse($p->submitted_at)
                    ->translatedFormat('j F Y, H:i') . ' WIB',
            ],
            [
                'state' => $status === 'pending' ? 'current' : 'done',
                'title' => 'Ditinjau admin',
                'note' => $status === 'pending'
                    ? 'Menunggu keputusan Anda'
                    : 'Selesai ditinjau',
            ],
            $status === 'terverifikasi'
                ? [
                    'state' => 'done',
                    'title' => 'Terverifikasi',
                    'note' => $p->verified_at
                        ? Carbon::parse($p->verified_at)
                            ->translatedFormat('j F Y, H:i') . ' WIB'
                        : 'Disetujui admin',
                ]
                : (
                    $status === 'belum'
                        ? [
                            'state' => 'rejected',
                            'title' => 'Ditolak',
                            'note' => 'Pengajuan ditolak oleh admin',
                        ]
                        : [
                            'state' => 'todo',
                            'title' => 'Keputusan akhir',
                            'note' => 'Disetujui atau ditolak',
                        ]
                ),
        ];

        $sla = null;

        if ($status === 'pending') {
            $sla = $this->sla($p->submitted_at);
        } elseif ($status === 'terverifikasi' && $p->verified_at) {
            $took = max(
                0,
                Carbon::parse($p->verified_at)->timestamp
                - Carbon::parse($p->submitted_at)->timestamp
            );

            $late = $took > self::SLA_HOURS * 3600;

            $sla = [
                'done' => true,
                'late' => $late,
                'state' => $late ? 'late' : 'ok',
                'label' => 'Diputuskan dalam ' . $this->humanizeDuration($took),
                'pct' => min(
                    100,
                    (int) round($took / (self::SLA_HOURS * 3600) * 100)
                ),
                'deadline' => Carbon::parse($p->submitted_at)
                    ->addHours(self::SLA_HOURS)
                    ->translatedFormat('l, j F Y • H:i') . ' WIB',
            ];
        }

        $eventTotal = DB::table('events')
            ->where('organizer_id', $id)
            ->count();

        $events = DB::table('events')
            ->where('organizer_id', $id)
            ->orderByDesc('id')
            ->limit(4)
            ->get(['id', 'title', 'start_at', 'status'])
            ->map(fn ($e) => [
                'title' => $e->title,
                'date' => Carbon::parse($e->start_at)
                    ->translatedFormat('j M Y'),
                'status' => match ($e->status) {
                    'published' => 'Publik',
                    'draft' => 'Draft',
                    'selesai' => 'Selesai',
                    default => 'Dibatalkan',
                },
            ]);

        $org = $filled($p->organization_name)
            ? $p->organization_name
            : $p->user_name;

        $profile = [
            'id' => $p->user_id,
            'org' => $org,
            'initials' => collect(
                preg_split('/\s+/', trim($org))
            )
                ->filter()
                ->map(fn ($w) => Str::upper(Str::substr($w, 0, 1)))
                ->take(2)
                ->implode(''),
            'email' => $p->email,
            'status' => $status,
            'status_label' => match ($status) {
            'terverifikasi' => 'Terverifikasi',
            'pending' => 'Menunggu Verifikasi',
            'belum' => 'Ditolak',
            default => 'Belum Terverifikasi',
        },
            'submitted' => Carbon::parse($p->submitted_at)->diffForHumans(),
            'pct' => $total ? (int) round($okCount / $total * 100) : 0,
            'ok' => $okCount,
            'total' => $total,
        ];

        $approveBlocker = $this->approvalBlocker($p);
        $canApprove = $approveBlocker === null;

        $backUrl = $this->safeBack(request()->query('back'))
            ?: route('admin.hosts');

        $backPath = (string) parse_url($backUrl, PHP_URL_PATH);

        $backLabel = match (true) {
            str_starts_with($backPath, '/admin/notifikasi') =>
                'Kembali ke Notifikasi',
            str_starts_with($backPath, '/admin/penyelenggara') =>
                'Kembali ke Kelola Penyelenggara',
            str_starts_with($backPath, '/admin/dashboard') =>
                'Kembali ke Ringkasan',
            default => 'Kembali',
        };

        return view('admin.organizer-review', compact(
            'profile',
            'groups',
            'verdict',
            'timeline',
            'events',
            'eventTotal',
            'canApprove',
            'approveBlocker',
            'sla',
            'backUrl',
            'backLabel'
        ));
    }

    public function approve($id)
    {
        abort_unless(auth()->user()?->role === 'admin', 403);

        $profile = DB::table('organizer_profiles')
            ->where('user_id', $id)
            ->first();

        abort_if(!$profile, 404);

        if ($blocker = $this->approvalBlocker($profile)) {
            return back()->with(
                'error',
                'Penyelenggara tidak bisa disetujui: ' . lcfirst($blocker)
            );
        }

        DB::table('organizer_profiles')
            ->where('user_id', $id)
            ->update([
                'verification_status' => 'terverifikasi',
                'verified_at' => now(),
                'updated_at' => now(),
            ]);

        $user = DB::table('users')->where('id', $id)->first();

        AdminNotifications::record(
            'host_disetujui',
            (int) $id,
            'penyelenggara',
            'Pengajuan Penyelenggara Disetujui',
            'Pengajuan akun penyelenggara ' .
                ($profile->organization_name ?: ($user->name ?? '')) .
                ' telah disetujui oleh admin.',
            '/admin/penyelenggara',
            (int) $id
        );

        return back()->with(
            'status',
            'Penyelenggara berhasil disetujui.'
        );
    }

    public function reject($id)
    {
        abort_unless(auth()->user()?->role === 'admin', 403);

        $profile = DB::table('organizer_profiles')
            ->where('user_id', $id)
            ->first();

        abort_if(!$profile, 404);

        DB::table('organizer_profiles')
            ->where('user_id', $id)
            ->update([
                'verification_status' => 'belum',
                'verified_at' => null,
                'updated_at' => now(),
            ]);

        $user = DB::table('users')->where('id', $id)->first();

        AdminNotifications::record(
            'host_ditolak',
            (int) $id,
            'penyelenggara',
            'Pengajuan Penyelenggara Ditolak',
            'Pengajuan akun penyelenggara ' .
                ($profile->organization_name ?: ($user->name ?? '')) .
                ' telah ditolak oleh admin.',
            '/admin/penyelenggara',
            (int) $id
        );

        return back()->with(
            'status',
            'Pengajuan penyelenggara ditolak.'
        );
    }

    private function safeBack($raw): ?string
    {
        if (!is_string($raw) || $raw === '') {
            return null;
        }

        if (
            !str_starts_with($raw, '/admin/') ||
            str_contains($raw, '\\') ||
            str_starts_with($raw, '//')
        ) {
            return null;
        }

        $path = (string) parse_url($raw, PHP_URL_PATH);

        if (
            str_contains($path, '/berkas') ||
            str_contains($path, '/buka')
        ) {
            return null;
        }

        return $raw;
    }

    private function normalizeName($value): string
    {
        return mb_strtolower(
            preg_replace('/\s+/', ' ', trim((string) $value))
        );
    }

    private function approvalBlocker($profile): ?string
    {
        $account = trim((string) $profile->bank_account);

        if ($account === '' || $account === '-') {
            return 'Nomor rekening wajib diisi.';
        }

        $holder = $this->normalizeName($profile->account_name);
        $pic = $this->normalizeName($profile->pic_name);

        if ($holder === '' || $holder === '-') {
            return 'Nama pemilik rekening wajib diisi.';
        }

        if ($pic === '' || $pic === '-') {
            return 'Nama penanggung jawab belum diisi.';
        }

        if ($holder !== $pic) {
            return 'Nama pemilik rekening harus sama dengan nama penanggung jawab.';
        }

        return null;
    }

    private function sla($createdAt): array
    {
        $deadline = Carbon::parse($createdAt)->addHours(self::SLA_HOURS);
        $remaining = $deadline->timestamp - now()->timestamp;
        $total = self::SLA_HOURS * 3600;

        $state = $remaining < 0
            ? 'late'
            : ($remaining <= 12 * 3600
                ? 'urgent'
                : ($remaining <= 24 * 3600 ? 'warn' : 'ok'));

        $text = $this->humanizeDuration(abs($remaining));

        return [
            'done' => false,
            'late' => $remaining < 0,
            'state' => $state,
            'label' => $remaining < 0
                ? "Terlambat {$text}"
                : "Sisa {$text}",
            'pct' => max(
                0,
                min(100, (int) round((1 - $remaining / $total) * 100))
            ),
            'deadline' => $deadline->translatedFormat('l, j F Y • H:i') . ' WIB',
        ];
    }

    private function humanizeDuration(int $seconds): string
    {
        $mins = intdiv($seconds, 60);
        $d = intdiv($mins, 1440);
        $h = intdiv($mins % 1440, 60);
        $m = $mins % 60;

        if ($d > 0) {
            return $d . ' hari' . ($h ? " {$h} jam" : '');
        }

        if ($h > 0) {
            return $h . ' jam' . ($m ? " {$m} menit" : '');
        }

        return max($m, 1) . ' menit';
    }
}
