<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AdminNotifications
{
    public const TYPE = 'pengajuan_host';

    /**
     * Menyimpan satu aktivitas sebagai riwayat notifikasi baru.
     */
    public static function record(
        string $type,
        int $userId,
        string $role,
        string $title,
        string $message,
        ?string $url = null,
        ?int $organizerId = null
    ): void {
        if (!Schema::hasTable('admin_notifications')) {
            return;
        }

        $data = [
            'type'         => $type,
            'organizer_id' => $organizerId ?? $userId,
            'user_id'      => $userId,
            'user_role'    => $role,
            'title'        => $title,
            'message'      => $message,
            'url'          => $url,
            'read_at'      => null,
            'created_at'   => now(),
            'updated_at'   => now(),
        ];

        DB::table('admin_notifications')->insert($data);
    }

    /**
     * Membuat notifikasi untuk pengajuan host yang masih pending.
     */
    public static function sync(): void
    {
        if (
            !Schema::hasTable('admin_notifications') ||
            !Schema::hasTable('organizer_profiles') ||
            !Schema::hasTable('users')
        ) {
            return;
        }

        $pending = DB::table('organizer_profiles as op')
            ->join('users as u', 'u.id', '=', 'op.user_id')
            ->where('u.role', 'penyelenggara')
            ->where('op.verification_status', 'pending')
            ->select(
                'op.user_id',
                'op.organization_name',
                'u.name'
            )
            ->get();

        foreach ($pending as $host) {
            $exists = DB::table('admin_notifications')
                ->where('type', self::TYPE)
                ->where('organizer_id', $host->user_id)
                ->exists();

            if ($exists) {
                continue;
            }

            $name = trim((string) $host->organization_name)
                ?: $host->name;

            self::record(
                self::TYPE,
                (int) $host->user_id,
                'penyelenggara',
                'Pengajuan Akun Penyelenggara Baru: ' . $name,
                'Ada pengajuan akun penyelenggara baru yang perlu ditinjau.',
                null,
                (int) $host->user_id
            );
        }
    }

    /**
     * Menghitung semua notifikasi yang belum dibaca.
     */
    public static function unreadCount(): int
    {
        if (!Schema::hasTable('admin_notifications')) {
            return 0;
        }

        self::sync();

        return (int) DB::table('admin_notifications')
            ->whereNull('read_at')
            ->count();
    }
}