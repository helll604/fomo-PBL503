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

class AdminHostController extends Controller
{
    private const PER_PAGE = 15;

    private const STATES = [
        'semua',
        'menunggu',
        'disetujui',
        'ditolak',
        'diblokir',
    ];

    private const BLOCK_REASONS = [
        'Pelanggaran Ketentuan',
        'Indikasi Penipuan',
        'Dana Bermasalah',
        'Data Tidak Valid',
        'Permintaan Host',
        'Lainnya',
    ];

    private const STATE_SQL = "CASE
        WHEN u.status = 'diblokir' THEN 'diblokir'
        WHEN op.verification_status = 'terverifikasi' THEN 'disetujui'
        WHEN op.verification_status = 'pending' THEN 'menunggu'
        ELSE 'ditolak' END";

    public function index(Request $request)
    {
        $this->authorizeAdmin();
        Carbon::setLocale('id');

        $q = trim((string) $request->query('q', ''));

        $status = in_array(
            $request->query('status'),
            self::STATES,
            true
        ) ? $request->query('status') : 'semua';

        $cols = Schema::getColumnListing('users');
        $has = fn ($c) => in_array($c, $cols, true);

        $reasonCol = $has('block_reason') ? 'u.block_reason' : 'NULL';
        $noteCol = $has('block_note') ? 'u.block_note' : 'NULL';
        $atCol = $has('blocked_at') ? 'u.blocked_at' : 'NULL';

        $ready = $has('block_reason')
            && $has('block_note')
            && $has('blocked_at');

        $base = fn () => DB::table('users as u')
            ->join(
                'organizer_profiles as op',
                'op.user_id',
                '=',
                'u.id'
            )
            ->where('u.role', 'penyelenggara');

        $inner = $base()->selectRaw(self::STATE_SQL . ' as st');

        $raw = DB::query()
            ->fromSub($inner, 't')
            ->selectRaw('st, count(*) as total')
            ->groupBy('st')
            ->pluck('total', 'st');

        $counts = [
            'menunggu' => (int) ($raw['menunggu'] ?? 0),
            'disetujui' => (int) ($raw['disetujui'] ?? 0),
            'ditolak' => (int) ($raw['ditolak'] ?? 0),
            'diblokir' => (int) ($raw['diblokir'] ?? 0),
        ];

        $counts['semua'] = array_sum($counts);

        $query = $base()->selectRaw("
            u.id,
            u.name as user_name,
            u.email,
            u.status as account_status,
            op.organization_name,
            op.pic_name,
            op.whatsapp,
            op.address,
            op.bank_type,
            op.bank_account,
            op.account_name,
            op.verification_status,
            op.created_at as submitted_at,
            {$reasonCol} as block_reason,
            {$noteCol} as block_note,
            {$atCol} as blocked_at,
            " . self::STATE_SQL . " as host_state,
            (
                select group_concat(
                    distinct c.name
                    order by c.id
                    separator ', '
                )
                from events e
                join event_categories ec on ec.event_id = e.id
                join categories c on c.id = ec.category_id
                where e.organizer_id = u.id
            ) as categories_all,
            (
                select count(*)
                from events e
                where e.organizer_id = u.id
                and e.status = 'published'
                and e.end_at >= ?
            ) as events_active,
            (
                select count(*)
                from events e
                where e.organizer_id = u.id
            ) as events_total
        ", [now()]);

        if ($status !== 'semua') {
            $query->whereRaw(self::STATE_SQL . ' = ?', [$status]);
        }

        if ($q !== '') {
            $query->where(function ($w) use ($q) {
                $w->where(
                    'op.organization_name',
                    'like',
                    "%{$q}%"
                )
                ->orWhere('op.pic_name', 'like', "%{$q}%")
                ->orWhere('u.name', 'like', "%{$q}%")
                ->orWhere('u.email', 'like', "%{$q}%");
            });
        }

        $paginator = $query
            ->orderByRaw(
                "FIELD(" . self::STATE_SQL . ",
                'menunggu',
                'disetujui',
                'ditolak',
                'diblokir'
                ), op.created_at ASC"
            )
            ->paginate(self::PER_PAGE)
            ->withQueryString();

        $hosts = $paginator->through(
            fn ($r) => $this->mapRow($r)
        );

        return view('admin.hosts', [
            'hosts' => $hosts,
            'counts' => $counts,
            'status' => $status,
            'q' => $q,
            'mode' => $status === 'menunggu' ? 'cards' : 'table',
            'reasons' => self::BLOCK_REASONS,
            'ready' => $ready,
        ]);
    }

    /**
     * Blokir akun penyelenggara dengan alasan tertulis.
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

        $host = DB::table('users')
            ->where('id', $id)
            ->where('role', 'penyelenggara')
            ->first();

        abort_if(!$host, 404);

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

        // Catat aktivitas pemblokiran ke riwayat notifikasi admin.
        AdminNotifications::record(
            'host_diblokir',
            (int) $id,
            'penyelenggara',
            'Penyelenggara Diblokir',
            "Akun penyelenggara {$host->name} diblokir. " .
                'Alasan: ' . $request->input('block_reason') .
                '. Keterangan: ' . trim($request->input('block_note')),
            '/admin/penyelenggara',
            null
        );

        return back()->with(
            'status',
            "Akun {$host->name} berhasil diblokir."
        );
    }

    /**
     * Buka blokir akun penyelenggara.
     */
    public function unblock(int $id)
    {
        $this->authorizeAdmin();

        $host = DB::table('users')
            ->where('id', $id)
            ->where('role', 'penyelenggara')
            ->first();

        abort_if(!$host, 404);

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

        // Catat aktivitas pembukaan blokir.
        AdminNotifications::record(
            'host_dibuka_blokir',
            (int) $id,
            'penyelenggara',
            'Blokir Penyelenggara Dibuka',
            "Blokir akun penyelenggara {$host->name} telah dibuka oleh admin.",
            '/admin/penyelenggara',
            null
        );

        return back()->with(
            'status',
            "Blokir akun {$host->name} dibuka kembali."
        );
    }

    /**
     * Ubah satu baris database menjadi data siap tampil.
     */
    private function mapRow($r): array
    {
        $org = $r->organization_name ?: $r->user_name;

        $account = trim((string) $r->bank_account);
        $hasAcc = $account !== '' && $account !== '-';

        $category = $r->categories_all
            ? Str::before($r->categories_all, ',')
            : 'Belum ada kegiatan';

        $year = Carbon::parse($r->submitted_at)->format('Y');

        $code = '#REG-HST-' . $year . '-'
            . str_pad($r->id, 3, '0', STR_PAD_LEFT);

        $active = (int) $r->events_active;
        $total = (int) $r->events_total;

        $sub = match ($r->host_state) {
            'menunggu' => $category . ' • ' . $code,
            'diblokir' => $category . ' • Akun Dibekukan',
            default => $category . ' • ' . (
                $active > 0
                    ? "{$active} Event Berjalan"
                    : (
                        $total > 0
                            ? "{$total} Event Digelar"
                            : 'Belum ada event'
                    )
            ),
        };

        // Kecocokan nama pemilik rekening dengan penanggung jawab.
        $holderNorm = $this->normalizeName($r->account_name);
        $picNorm = $this->normalizeName($r->pic_name);

        similar_text($holderNorm, $picNorm, $percent);

        $match = (
            $holderNorm !== '' &&
            $holderNorm === $picNorm
        ) ? 100 : (int) round($percent);

        return [
            'id' => $r->id,
            'state' => $r->host_state,
            'org' => $org,
            'initials' => $this->initials($org),
            'sub' => $sub,
            'categories' => $r->categories_all
                ?: 'Belum ada kegiatan',
            'email' => $r->email,
            'pic' => $this->blank($r->pic_name)
                ?: $r->user_name,
            'phone' => $this->formatPhone($r->whatsapp),
            'address' => $this->blank($r->address)
                ?: 'Belum diisi',
            'bank' => $this->blank($r->bank_type) ?: '-',
            'has_account' => $hasAcc,
            'masked' => $hasAcc
                ? $this->maskAccount($account)
                : '',
            'full' => $hasAcc
                ? trim(
                    chunk_split(
                        preg_replace('/\s+/', '', $account),
                        4,
                        ' '
                    )
                )
                : 'Belum diisi',
            'holder' => $this->blank($r->account_name) ?: '-',
            'match' => $match,
            'submitted' => Carbon::parse($r->submitted_at)
                ->translatedFormat('j M Y, H:i') . ' WIB',
            'blocker' => $this->approvalBlocker($r),
            'reason' => $r->block_reason,
            'note' => $r->block_note,
            'blocked_at' => $r->blocked_at
                ? Carbon::parse($r->blocked_at)
                    ->translatedFormat('j F Y, H:i') . ' WIB'
                : null,
        ];
    }

    /**
     * Syarat persetujuan sama dengan halaman Tinjau Berkas.
     */
    private function approvalBlocker($r): ?string
    {
        $account = trim((string) $r->bank_account);

        if ($account === '' || $account === '-') {
            return 'Nomor rekening wajib diisi.';
        }

        $holder = $this->normalizeName($r->account_name);
        $pic = $this->normalizeName($r->pic_name);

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

    private function blank($v): ?string
    {
        $v = trim((string) $v);

        return ($v === '' || $v === '-') ? null : $v;
    }

    private function normalizeName($value): string
    {
        return mb_strtolower(
            preg_replace('/\s+/', ' ', trim((string) $value))
        );
    }

    /**
     * 8077123456678 menjadi 8077****678.
     */
    private function maskAccount(string $account): string
    {
        $digits = preg_replace('/\s+/', '', $account);

        return strlen($digits) > 7
            ? substr($digits, 0, 4) . '****' . substr($digits, -3)
            : $digits;
    }

    /**
     * 081234567890 menjadi +62 812-3456-7890.
     */
    private function formatPhone($value): string
    {
        $d = preg_replace('/\D/', '', (string) $value);

        if ($d === '') {
            return 'Belum diisi';
        }

        if (str_starts_with($d, '0')) {
            $d = '62' . substr($d, 1);
        }

        if (!str_starts_with($d, '62') || strlen($d) < 10) {
            return (string) $value;
        }

        $rest = substr($d, 2);

        return '+62 ' . substr($rest, 0, 3)
            . '-' . substr($rest, 3, 4)
            . (
                strlen($rest) > 7
                    ? '-' . substr($rest, 7)
                    : ''
            );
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
