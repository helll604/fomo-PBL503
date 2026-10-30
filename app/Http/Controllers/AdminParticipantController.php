<?php

namespace App\Http\Controllers;

use App\Support\AdminNotifications;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class AdminParticipantController extends Controller
{
    private const PER_PAGE = 5;

    private const BLOCK_REASONS = [
        'Anomali Aktivitas',
        'Pelanggaran Ketentuan',
        'Spam atau Penipuan',
        'Permintaan Pengguna',
        'Lainnya',
    ];

    public function index(Request $request)
    {
        $this->authorizeAdmin();
        Carbon::setLocale('id');

        $cols = Schema::getColumnListing('users');
        $has = fn ($c) => in_array($c, $cols, true);

        $cityCol = $has('domisili')
            ? 'u.domisili'
            : ($has('city')
                ? 'u.city'
                : ($has('kota') ? 'u.kota' : 'NULL'));

        $reasonCol = $has('block_reason')
            ? 'u.block_reason'
            : 'NULL';

        $noteCol = $has('block_note')
            ? 'u.block_note'
            : 'NULL';

        $ready = $has('block_reason')
            && $has('block_note')
            && $has('blocked_at');

        $paginator = DB::table('users as u')
            ->where('u.role', 'peserta')
            ->selectRaw("
                u.id,
                u.name,
                u.email,
                u.status,
                u.created_at,
                {$cityCol} as city,
                {$reasonCol} as block_reason,
                {$noteCol} as block_note,

                (
                    select count(distinct r.event_id)
                    from registrations r
                    where r.user_id = u.id
                    and r.status <> 'dibatalkan'
                ) as events_count,

                (
                    select count(*)
                    from registrations r
                    join events e on e.id = r.event_id
                    where r.user_id = u.id
                    and r.status in (
                        'terdaftar',
                        'menunggu_pembayaran'
                    )
                    and e.end_at >= ?
                ) as active_tickets,

                (
                    select max(r.registered_at)
                    from registrations r
                    where r.user_id = u.id
                ) as last_registered
            ", [now()])
            ->orderByDesc('u.id')
            ->paginate(self::PER_PAGE)
            ->withQueryString();

        $participants = $paginator->through(function ($r) {
            $blocked = $r->status === 'diblokir';
            $events = (int) $r->events_count;
            $tickets = (int) $r->active_tickets;

            $isNew = $events === 1
                && $r->last_registered
                && Carbon::parse($r->last_registered)
                    ->gte(now()->subDays(7));

            if ($blocked) {
                $top = $r->block_reason ?: 'Diblokir';
                $sub = $r->block_note ?: 'Tanpa keterangan';
            } else {
                $top = $events === 0
                    ? 'Belum ada event'
                    : ($isNew ? '1 Event Baru' : "{$events} Event");

                $sub = $tickets > 0
                    ? "{$tickets} Tiket Aktif"
                    : ($events > 0 ? 'Tiket selesai' : 'Belum ada tiket');
            }

            return [
                'id' => $r->id,
                'name' => $r->name,
                'initials' => $this->initials($r->name),
                'email' => $r->email,
                'city' => $r->city ?: '-',
                'blocked' => $blocked,
                'top' => $top,
                'sub' => $sub,
                'active' => $tickets > 0,
                'detail' => $this->detail($r->id),
            ];
        });

        return view('admin.participants', [
            'participants' => $participants,
            'reasons' => self::BLOCK_REASONS,
            'ready' => $ready,
        ]);
    }

    /**
     * Blokir akun peserta.
     */
    public function block(Request $request, int $id)
    {
        $this->authorizeAdmin();

        if (
            !Schema::hasColumn('users', 'block_reason') ||
            !Schema::hasColumn('users', 'block_note') ||
            !Schema::hasColumn('users', 'blocked_at')
        ) {
            return back()->with(
                'error',
                'Kolom alasan blokir belum ada. Jalankan php artisan migrate terlebih dahulu.'
            );
        }

        $validator = Validator::make($request->all(), [
            'block_reason' => [
                'required',
                Rule::in(self::BLOCK_REASONS),
            ],
            'block_note' => [
                'required',
                'string',
                'min:10',
                'max:500',
            ],
        ], [
            'block_reason.required' => 'Pilih kategori alasan pemblokiran.',
            'block_reason.in' => 'Kategori alasan tidak valid.',
            'block_note.required' => 'Alasan tertulis wajib diisi.',
            'block_note.min' => 'Alasan tertulis minimal 10 karakter.',
            'block_note.max' => 'Alasan tertulis maksimal 500 karakter.',
        ]);

        if ($validator->fails()) {
            return back()->with(
                'error',
                $validator->errors()->first()
            );
        }

        // Hanya akun peserta yang boleh diblokir dari halaman ini.
        $user = DB::table('users')
            ->where('id', $id)
            ->where('role', 'peserta')
            ->first();

        abort_if(!$user, 404);

        DB::table('users')
            ->where('id', $id)
            ->update([
                'status' => 'diblokir',
                'block_reason' => $request->input('block_reason'),
                'block_note' => trim($request->input('block_note')),
                'blocked_at' => now(),
                'updated_at' => now(),
            ]);

        // Paksa keluar dari semua sesi yang sedang aktif.
        if (Schema::hasTable('sessions')) {
            DB::table('sessions')
                ->where('user_id', $id)
                ->delete();
        }

        // Catat aktivitas pemblokiran peserta.
        AdminNotifications::record(
            'peserta_diblokir',
            (int) $id,
            'peserta',
            'Peserta Diblokir',
            "Akun peserta {$user->name} diblokir. " .
                'Alasan: ' . $request->input('block_reason') .
                '. Keterangan: ' . trim($request->input('block_note')),
            '/admin/peserta'
        );

        return back()->with(
            'status',
            "Akun {$user->name} berhasil diblokir."
        );
    }

    /**
     * Buka blokir akun peserta.
     */
    public function unblock(int $id)
    {
        $this->authorizeAdmin();

        $user = DB::table('users')
            ->where('id', $id)
            ->where('role', 'peserta')
            ->first();

        abort_if(!$user, 404);

        $data = [
            'status' => 'aktif',
            'updated_at' => now(),
        ];

        foreach (
            ['block_reason', 'block_note', 'blocked_at'] as $col
        ) {
            if (Schema::hasColumn('users', $col)) {
                $data[$col] = null;
            }
        }

        DB::table('users')
            ->where('id', $id)
            ->update($data);

        // Catat aktivitas pembukaan blokir peserta.
        AdminNotifications::record(
            'peserta_dibuka_blokir',
            (int) $id,
            'peserta',
            'Blokir Peserta Dibuka',
            "Blokir akun peserta {$user->name} telah dibuka oleh admin.",
            '/admin/peserta'
        );

        return back()->with(
            'status',
            "Blokir akun {$user->name} dibuka kembali."
        );
    }

    /**
     * Data lengkap satu peserta untuk kartu detail.
     */
    private function detail(int $id): ?array
    {
        $user = DB::table('users')
            ->where('id', $id)
            ->where('role', 'peserta')
            ->first();

        if (!$user) {
            return null;
        }

        $cols = Schema::getColumnListing('users');
        $has = fn ($c) => in_array($c, $cols, true);
        $val = fn ($c) => $has($c)
            ? ($user->{$c} ?? null)
            : null;

        $city = $val('domisili')
            ?: ($val('city') ?: $val('kota'));

        $phone = $val('phone')
            ?: ($val('no_hp') ?: $val('whatsapp'));

        $stat = fn ($status) => DB::table('registrations')
            ->where('user_id', $id)
            ->where('status', $status)
            ->count();

        $eventsJoined = DB::table('registrations')
            ->where('user_id', $id)
            ->where('status', '<>', 'dibatalkan')
            ->distinct()
            ->count('event_id');

        $activeTickets = DB::table('registrations as r')
            ->join('events as e', 'e.id', '=', 'r.event_id')
            ->where('r.user_id', $id)
            ->whereIn('r.status', [
                'terdaftar',
                'menunggu_pembayaran',
            ])
            ->where('e.end_at', '>=', now())
            ->count();

        $spent = (float) DB::table('payments as p')
            ->join(
                'registrations as r',
                'r.id',
                '=',
                'p.registration_id'
            )
            ->where('r.user_id', $id)
            ->where('p.status', 'paid')
            ->sum('p.amount');

        $lastActive = Schema::hasTable('sessions')
            ? DB::table('sessions')
                ->where('user_id', $id)
                ->max('last_activity')
            : null;

        $history = DB::table('registrations as r')
            ->join('events as e', 'e.id', '=', 'r.event_id')
            ->where('r.user_id', $id)
            ->orderByDesc('r.registered_at')
            ->limit(5)
            ->get([
                'r.registration_code',
                'r.status',
                'r.registered_at',
                'e.title',
                'e.end_at',
            ])
            ->map(function ($h) {
                $label = match ($h->status) {
                    'menunggu_pembayaran' => 'Menunggu Pembayaran',
                    'dibatalkan' => 'Dibatalkan',
                    'hadir' => 'Hadir',
                    default => Carbon::parse($h->end_at)->lt(now())
                        ? 'Selesai'
                        : 'Terdaftar',
                };

                return [
                    'title' => $h->title,
                    'code' => $h->registration_code,
                    'date' => Carbon::parse($h->registered_at)
                        ->translatedFormat('j M Y'),
                    'status' => $label,
                    'key' => match ($label) {
                        'Dibatalkan' => 'bad',
                        'Menunggu Pembayaran' => 'warn',
                        'Selesai' => 'plain',
                        default => 'ok',
                    },
                ];
            });

        $interests = DB::table('user_interests as ui')
            ->join(
                'categories as c',
                'c.id',
                '=',
                'ui.category_id'
            )
            ->where('ui.user_id', $id)
            ->orderBy('c.id')
            ->pluck('c.name')
            ->all();

        $blocked = $user->status === 'diblokir';

        return [
            'id' => $user->id,
            'name' => $user->name,
            'initials' => $this->initials($user->name),
            'email' => $user->email,
            'blocked' => $blocked,
            'city' => $city ?: 'Belum diisi',
            'phone' => $phone ?: 'Belum diisi',
            'joined' => $user->created_at
                ? Carbon::parse($user->created_at)
                    ->translatedFormat('j F Y')
                : '-',
            'last_active' => $lastActive
                ? Carbon::createFromTimestamp($lastActive)
                    ->diffForHumans()
                : 'Belum pernah tercatat',
            'login' => $user->google_id
                ? 'Akun Google'
                : 'Email dan kata sandi',
            'events' => $eventsJoined,
            'tickets' => $activeTickets,
            'attended' => $stat('hadir'),
            'cancelled' => $stat('dibatalkan'),
            'spent' => 'Rp ' . number_format($spent, 0, ',', '.'),
            'history' => $history,
            'interests' => $interests,
            'reason' => $val('block_reason'),
            'note' => $val('block_note'),
            'blocked_at' => $val('blocked_at')
                ? Carbon::parse($val('blocked_at'))
                    ->translatedFormat('j F Y, H:i') . ' WIB'
                : null,
        ];
    }

    private function initials(?string $name): string
    {
        return collect(
            preg_split('/\s+/', trim((string) $name))
        )
            ->filter()
            ->map(
                fn ($w) => Str::upper(Str::substr($w, 0, 1))
            )
            ->take(2)
            ->implode('');
    }

    private function authorizeAdmin(): void
    {
        $user = auth()->user();

        abort_unless(
            $user && $user->role === 'admin',
            403
        );
    }
}
