<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Event;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RegistrationSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil akun peserta contoh.
        $participant = User::where('email', 'peserta@gmail.com')
            ->where('role', 'peserta')
            ->first();

        // Jika akun peserta belum tersedia, hentikan Seeder.
        if (!$participant) {
            return;
        }

        // Daftar kegiatan contoh dan status pendaftarannya.
        $registrations = [
            [
                'slug' => 'meetup-komunitas-kreatif',
                'code' => 'FOMO-REG-0001',
                'status' => 'terdaftar',
            ],
            [
                'slug' => 'workshop-umkm-digital',
                'code' => 'FOMO-REG-0002',
                'status' => 'menunggu_pembayaran',
            ],
            [
                'slug' => 'malam-musik-komunitas',
                'code' => 'FOMO-REG-0003',
                'status' => 'menunggu_pembayaran',
            ],
            [
                'slug' => 'sesi-berbagi-desain-dan-kopi',
                'code' => 'FOMO-REG-0004',
                'status' => 'terdaftar',
            ],
        ];

        foreach ($registrations as $data) {
            $event = Event::where('share_slug', $data['slug'])->first();

            if (!$event) {
                continue;
            }

            // Buat pendaftaran hanya jika belum ada.
            DB::table('registrations')->insertOrIgnore([
                'event_id' => $event->id,
                'user_id' => $participant->id,
                'registration_code' => $data['code'],
                'status' => $data['status'],
                'registered_at' => now(),
                'expires_at' => null,
                'attended_at' => null,
            ]);
        }
    }
}
