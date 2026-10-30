<?php

namespace App\Http\Controllers;

use App\Support\AdminNotifications;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AdminNotificationController extends Controller
{
    private const PER_PAGE = 8;

    public function index(Request $request)
    {
        $this->authorizeAdmin();
        Carbon::setLocale('id');

        $persistent = Schema::hasTable('admin_notifications');

        if ($persistent) {
            AdminNotifications::sync();
        }

        // Fallback jika tabel notifikasi belum tersedia.
        if (!$persistent) {
            $items = DB::table('organizer_profiles as op')
                ->join('users as u', 'u.id', '=', 'op.user_id')
                ->where('u.role', 'penyelenggara')
                ->where('op.verification_status', 'pending')
                ->selectRaw('
                    NULL as nid,
                    NULL as read_at,
                    op.created_at as notified_at,
                    op.user_id,
                    op.organization_name,
                    u.name as user_name,
                    u.status as account_status,
                    op.verification_status,
                    NULL as title,
                    NULL as message,
                    NULL as type
                ')
                ->orderByDesc('op.created_at')
                ->paginate(self::PER_PAGE)
                ->through(fn ($row) => $this->mapRow($row));

            return view('admin.notifications', [
                'items' => $items,
                'total' => $items->total(),
                'unread' => 0,
                'persistent' => false,
            ]);
        }

        $paginator = DB::table('admin_notifications as n')
            ->leftJoin('users as u', 'u.id', '=', 'n.user_id')
            ->leftJoin('organizer_profiles as op', 'op.user_id', '=', 'n.organizer_id')
            ->select([
                'n.id as nid',
                'n.type',
                'n.user_id',
                'n.organizer_id',
                'n.title',
                'n.message',
                'n.url',
                'n.read_at',
                'n.created_at as notified_at',
                'u.name as user_name',
                'u.status as account_status',
                'op.organization_name',
                'op.verification_status',
            ])
            ->orderByDesc('n.created_at')
            ->orderByDesc('n.id')
            ->paginate(self::PER_PAGE)
            ->withQueryString();

        $items = $paginator->through(
            fn ($row) => $this->mapRow($row)
        );

        return view('admin.notifications', [
            'items' => $items,
            'total' => $paginator->total(),
            'unread' => AdminNotifications::unreadCount(),
            'persistent' => true,
        ]);
    }


public function open(Request $request, int $id)
{
    $this->authorizeAdmin();

    $notification = DB::table('admin_notifications')
        ->where('id', $id)
        ->first();

    abort_if(!$notification, 404);

    // Tandai sudah dibaca.
    DB::table('admin_notifications')
        ->where('id', $id)
        ->whereNull('read_at')
        ->update([
            'read_at' => now(),
            'updated_at' => now(),
        ]);

    // Semua aktivitas penyelenggara menuju halaman tinjau berkas.
    $hostTypes = [
        AdminNotifications::TYPE,
        'host_disetujui',
        'host_ditolak',
        'host_diblokir',
        'host_dibuka_blokir',
    ];

    if (
        in_array($notification->type, $hostTypes, true)
        && !empty($notification->organizer_id)
    ) {
        return redirect()->route('admin.organizers.review', [
            'id' => $notification->organizer_id,
            'back' => '/admin/notifikasi',
        ]);
    }

    // Aktivitas lain menggunakan URL yang tersimpan.
    if (
        !empty($notification->url)
        && str_starts_with($notification->url, '/admin/')
        && !str_starts_with($notification->url, '//')
        && !str_contains($notification->url, '\\')
    ) {
        return redirect($notification->url);
    }

    return redirect()->route('admin.notifications');
}
    public function readAll()
    {
        $this->authorizeAdmin();

        if (!Schema::hasTable('admin_notifications')) {
            return back()->with(
                'error',
                'Tabel notifikasi belum dibuat. Jalankan php artisan migrate terlebih dahulu.'
            );
        }

        $count = DB::table('admin_notifications')
            ->whereNull('read_at')
            ->update([
                'read_at' => now(),
                'updated_at' => now(),
            ]);

        return back()->with(
            'status',
            $count > 0
                ? "{$count} notifikasi ditandai sudah dibaca."
                : 'Semua notifikasi sudah dibaca.'
        );
    }

    private function mapRow($row): array
    {
        $type = $row->type ?? AdminNotifications::TYPE;

        $isApplication = $type === AdminNotifications::TYPE;

        $name = trim((string) ($row->organization_name ?? ''))
            ?: trim((string) ($row->user_name ?? ''))
            ?: 'Pengguna';

        if ($isApplication) {
            $title = $row->title
                ?: 'Pengajuan Akun Penyelenggara Baru: ' . $name;

            $body = $row->message
                ?: 'Ada pengajuan akun penyelenggara baru yang perlu ditinjau.';

            $state = 'menunggu';
            $pending = true;
        } else {
            $title = $row->title
                ?: $this->fallbackTitle($type);

            $body = $row->message
                ?: 'Aktivitas admin tercatat.';

            $state = $this->stateFromType($type);
            $pending = false;
        }

        $url = !empty($row->nid)
            ? route('admin.notifications.open', [
                'id' => $row->nid,
                'back' => request()->getRequestUri(),
            ])
            : route('admin.organizers.review', [
                'id' => $row->user_id,
                'back' => request()->getRequestUri(),
            ]);

        return [
            'id' => $row->nid,
            'title' => $title,
            'body' => $body,
            'read' => !empty($row->read_at),
            'state' => $state,
            'pending' => $pending,
            'url' => $url,
            'created_at' => $row->notified_at ?? null,
        ];
    }

    private function fallbackTitle(string $type): string
    {
        return match ($type) {
            'host_disetujui' => 'Pengajuan Penyelenggara Disetujui',
            'host_ditolak' => 'Pengajuan Penyelenggara Ditolak',
            'host_diblokir' => 'Penyelenggara Diblokir',
            'host_dibuka_blokir' => 'Blokir Penyelenggara Dibuka',
            'peserta_diblokir' => 'Peserta Diblokir',
            'peserta_dibuka_blokir' => 'Blokir Peserta Dibuka',
            default => 'Aktivitas Admin',
        };
    }

    private function stateFromType(string $type): string
    {
        return match ($type) {
            'host_disetujui' => 'disetujui',
            'host_ditolak' => 'ditolak',
            'host_diblokir',
            'peserta_diblokir' => 'diblokir',
            'host_dibuka_blokir',
            'peserta_dibuka_blokir' => 'aktif',
            default => 'aktivitas',
        };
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
