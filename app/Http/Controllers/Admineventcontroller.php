<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class AdminEventController extends Controller
{
    private const PER_PAGE    = 6;
    private const POPULAR_MIN = 2;   /* minimal kegiatan agar sebuah kategori dihitung populer */

    public function index(Request $request)
    {
        $this->authorizeAdmin();
        Event::syncExpiredEvents();
        Carbon::setLocale('id');

        $q = trim((string) $request->query('q', ''));
        $status = $this->statusParam($request->query('status'));

        $paginator = $this->baseQuery($q, $status)
            ->orderByDesc('e.id')
            ->paginate(self::PER_PAGE)
            ->withQueryString();

        $events = $paginator->through(function ($r) {
            $hostName = $r->organization_name ?: $r->host_user;

            return [
                'id'          => $r->id,
                'code'        => '#KEG-' . str_pad($r->id, 4, '0', STR_PAD_LEFT),
                'title'       => $r->title,
                'image'       => Event::resolveImageUrl($r->image),
                'host'        => $hostName,
                'host_avatar' => isset($r->host_avatar) ? (new User(['avatar' => $r->host_avatar]))->avatar_url : null,
                'host_ini'    => $this->initials($hostName),
                'host_sub' => $r->host_status === 'diblokir'
                    ? 'Akun Diblokir'
                    : match ($r->verification_status) {
                        'terverifikasi' => 'Mitra Terverifikasi',
                        'pending'       => 'Menunggu Verifikasi',
                        default         => 'Belum Terverifikasi',
                    },
                'category' => $r->category ?? 'Tanpa Kategori',
                'status'   => $this->statusInfo($r->status, $r->end_at)['label'],
                'date'     => Carbon::parse($r->start_at)->translatedFormat('j M Y • H:i') . ' WIB',
            ];
        });

        /* Selesai = berstatus selesai, ATAU masih published tetapi waktu berakhirnya sudah lewat */
        $selesai = DB::table('events')
            ->where(function ($w) {
                $w->where('status', 'selesai')
                  ->orWhere(function ($w2) {
                      $w2->where('status', 'published')->where('end_at', '<', now());
                  });
            })
            ->count();

        /* Aktif = published dan belum berakhir */
        $aktif = DB::table('events')
            ->where('status', 'published')
            ->where('end_at', '>=', now())
            ->count();

        $stats = [
            'active'   => $aktif,
            'finished' => $selesai,
            'selesai'  => $selesai,   /* alias, supaya cocok dengan nama key di Blade */
        ];

        /* Jumlah kegiatan untuk tiap pilihan filter */
        $counts = [
            'semua'  => DB::table('events')->count(),
            'aktif'  => $aktif,
            'selesai' => $selesai,
        ];

        return view('admin.events', compact('events', 'stats', 'q', 'status', 'counts'));
    }

    /** Ekspor CSV (mengikuti kata kunci pencarian yang sedang aktif). */
    public function export(Request $request)
    {
        $this->authorizeAdmin();
        Carbon::setLocale('id');

        $rows = $this->baseQuery(trim((string) $request->query('q', '')), $this->statusParam($request->query('status')))
            ->orderByDesc('e.id')
            ->get();

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); /* BOM supaya Excel membaca UTF-8 */
            fputcsv($out, ['ID', 'Nama Kegiatan', 'Host', 'Kategori', 'Tanggal', 'Status']);
            foreach ($rows as $r) {
                fputcsv($out, [
                    '#KEG-' . str_pad($r->id, 4, '0', STR_PAD_LEFT),
                    $r->title,
                    $r->organization_name ?: $r->host_user,
                    $r->category ?? '',
                    Carbon::parse($r->start_at)->translatedFormat('j M Y H:i') . ' WIB',
                    $this->statusInfo($r->status, $r->end_at)['label'],
                ]);
            }
            fclose($out);
        }, 'kegiatan-fomo-' . now()->format('Ymd') . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }


    /** Halaman detail kegiatan + data pendaftaran penyelenggara + status akun. */
    public function show(int $id)
    {
        $this->authorizeAdmin();
        Event::syncExpiredEvents();
        Carbon::setLocale('id');

        $hostAvatarSelect = Schema::hasColumn('users', 'avatar') ? ', u.avatar as host_avatar' : '';

        $e = DB::table('events as e')
            ->join('users as u', 'u.id', '=', 'e.organizer_id')
            ->leftJoin('organizer_profiles as op', 'op.user_id', '=', 'e.organizer_id')
            ->where('e.id', $id)
            ->selectRaw("
                e.id, e.title, e.description, e.image, e.start_at, e.end_at, e.location_type, e.location_detail,
                e.ticket_type, e.price, e.quota, e.remaining_quota, e.status,
                u.id as host_id, u.name as host_user, u.email as host_email, u.status as host_status, u.created_at as host_joined{$hostAvatarSelect},
                op.organization_name, op.pic_name, op.whatsapp, op.address, op.bank_type, op.bank_account,
                op.account_name, op.verification_status, op.verified_at
            ")
            ->first();

        abort_if(!$e, 404);

        $blank = fn ($v) => ($v === null || trim((string) $v) === '' || trim((string) $v) === '-') ? 'Belum diisi' : $v;

        $categories = DB::table('event_categories as ec')
            ->join('categories as c', 'c.id', '=', 'ec.category_id')
            ->where('ec.event_id', $id)->orderBy('c.id')->pluck('c.name');

        $registrants = DB::table('registrations')->where('event_id', $id)->where('status', '!=', 'dibatalkan')->count();
        $attended    = DB::table('registrations')->where('event_id', $id)->where('status', 'hadir')->count();

        $start = Carbon::parse($e->start_at);
        $end   = Carbon::parse($e->end_at);

        $quota     = (int) $e->quota;
        $remaining = (int) $e->remaining_quota;
        $info      = $this->statusInfo($e->status, $e->end_at);

        $event = [
            'id'              => $e->id,
            'code'            => '#KEG-' . str_pad($e->id, 4, '0', STR_PAD_LEFT),
            'title'           => $e->title,
            'description'     => $e->description,
            'image'           => Event::resolveImageUrl($e->image),
            'status_key'      => $info['key'],
            'status'          => $info['label'],
            'categories'      => $categories->all(),
            'date'            => $start->translatedFormat('l, j F Y'),
            'time'            => $start->format('H:i') . '–' . $end->format('H:i') . ' WIB',
            'location_type'   => $e->location_type === 'online' ? 'Online' : 'Offline',
            'location_detail' => $e->location_detail,
            'ticket'          => $e->ticket_type === 'gratis' ? 'Gratis' : 'Rp ' . number_format($e->price, 0, ',', '.'),
            'ticket_type'     => $e->ticket_type === 'gratis' ? 'Tiket gratis' : 'Tiket berbayar',
            'quota'           => $quota,
            'remaining'       => $remaining,
            'filled_pct'      => $quota > 0 ? (int) round(($quota - $remaining) / $quota * 100) : 0,
            'registrants'     => $registrants,
            'attended'        => $attended,
        ];

        $account = $blank($e->bank_account);
        $host = [
            'id'               => $e->host_id,
            'avatar'           => isset($e->host_avatar) ? (new User(['avatar' => $e->host_avatar]))->avatar_url : null,
            'initials'         => $this->initials($e->organization_name ?: $e->host_user),
            'org'              => $e->organization_name ?: $e->host_user,
            'pic'              => $blank($e->pic_name ?: $e->host_user),
            'email'            => $e->host_email,
            'whatsapp'         => $blank($e->whatsapp),
            'address'          => $blank($e->address),
            'bank'             => $blank($e->bank_type),
            'account'          => $account,
            'account_fmt'      => preg_match('/^\d+$/', (string) $account) ? trim(chunk_split($account, 4, ' ')) : $account,
            'account_name'     => $blank($e->account_name),
            'verification'     => match ($e->verification_status) {
                'terverifikasi' => 'Terverifikasi',
                'pending'       => 'Menunggu Verifikasi',
                default         => 'Belum Terverifikasi',
            },
            'verification_key' => match ($e->verification_status) {
                'terverifikasi' => 'ok', 'pending' => 'pending', default => 'no',
            },
            'joined'           => Carbon::parse($e->host_joined)->translatedFormat('j F Y'),
            'status'           => $e->host_status,   /* aktif | diblokir */
            'events'           => DB::table('events')->where('organizer_id', $e->host_id)->count(),
        ];

        return view('admin.event-detail', compact('event', 'host'));
    }

    /** Blokir atau aktifkan kembali akun penyelenggara. */
    public function updateHostStatus(Request $request, int $id)
    {
        $this->authorizeAdmin();

        $data = $request->validate(['status' => ['required', 'in:aktif,diblokir']]);

        /* Hanya akun penyelenggara yang boleh diubah (admin/peserta tidak bisa) */
        $host = DB::table('users')->where('id', $id)->where('role', 'penyelenggara')->first();
        abort_if(!$host, 404);

        DB::table('users')->where('id', $id)->update(['status' => $data['status'], 'updated_at' => now()]);

        /* Kalau diblokir, paksa keluar dari semua sesi yang sedang aktif */
        if ($data['status'] === 'diblokir' && Schema::hasTable('sessions')) {
            DB::table('sessions')->where('user_id', $id)->delete();
        }

        return back()->with('status', $data['status'] === 'diblokir'
            ? 'Akun penyelenggara berhasil diblokir.'
            : 'Akun penyelenggara diaktifkan kembali.');
    }


    private function baseQuery(string $q, string $status = 'semua')
    {
        $hostAvatarSelect = Schema::hasColumn('users', 'avatar') ? ', u.avatar as host_avatar' : '';

        $query = DB::table('events as e')
            ->join('users as u', 'u.id', '=', 'e.organizer_id')
            ->leftJoin('organizer_profiles as op', 'op.user_id', '=', 'e.organizer_id')
            ->selectRaw("
                e.id, e.title, e.image, e.start_at, e.end_at, e.status,
                u.name as host_user, u.status as host_status{$hostAvatarSelect}, op.organization_name, op.verification_status,
                (select c.name from event_categories ec
                   join categories c on c.id = ec.category_id
                  where ec.event_id = e.id order by c.id limit 1) as category
            ");

        if ($q !== '') {
            $digits     = preg_replace('/\D/', '', $q);
            $looksLikeId = preg_match('/^#?(KEG-?)?\d+$/i', $q) === 1;   /* contoh: #KEG-0012 */

            $query->where(function ($w) use ($q, $digits, $looksLikeId) {
                $w->where('e.title', 'like', "%{$q}%")
                  ->orWhere('op.organization_name', 'like', "%{$q}%")
                  ->orWhere('op.pic_name', 'like', "%{$q}%")
                  ->orWhere('u.name', 'like', "%{$q}%");

                if ($looksLikeId) {
                    $w->orWhere('e.id', (int) $digits);
                }
            });
        }

        /* Filter status: aktif = published dan belum berakhir, selesai = sudah berakhir */
        if ($status === 'aktif') {
            $query->where('e.status', 'published')->where('e.end_at', '>=', now());
        } elseif ($status === 'selesai') {
            $query->where(function ($w) {
                $w->where('e.status', 'selesai')
                  ->orWhere(function ($w2) {
                      $w2->where('e.status', 'published')->where('e.end_at', '<', now());
                  });
            });
        }

        return $query;
    }

    /* Status yang ditampilkan: Aktif / Selesai / Draft / Dibatalkan */
    private function statusInfo(?string $status, $endAt): array
    {
        $finished = $status === 'selesai' || ($status === 'published' && $endAt && Carbon::parse($endAt)->lt(now()));

        if ($finished) {
            return ['key' => 'selesai', 'label' => 'Selesai'];
        }

        return match ($status) {
            'published' => ['key' => 'aktif', 'label' => 'Aktif'],
            'draft'     => ['key' => 'draft', 'label' => 'Draft'],
            default     => ['key' => 'dibatalkan', 'label' => 'Dibatalkan'],
        };
    }

    private function statusParam($value): string
    {
        return in_array($value, ['aktif', 'selesai'], true) ? $value : 'semua';
    }

    private function initials(?string $name): string
    {
        return collect(preg_split('/\s+/', trim((string) $name)))
            ->filter()
            ->map(fn ($w) => Str::upper(Str::substr($w, 0, 1)))
            ->take(2)
            ->implode('');
    }

    private function authorizeAdmin(): void
    {
        $user = auth()->user();
        abort_unless($user && $user->role === 'admin', 403);
    }
}