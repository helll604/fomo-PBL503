<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrganizerProfileSeeder extends Seeder
{
    public function run(): void
    {
        $organizers = [
            [
                'email' => 'penyelenggara@gmail.com',
                'organization_name' => 'FOMO Creative Community',
                'pic_name' => 'Penyelenggara FOMO',
                'whatsapp' => '080000000001',
                'address' => 'Bandung',
                'bank_type' => 'BCA',
                'bank_account' => '000000000001',
                'account_name' => 'Penyelenggara FOMO',
                'verification_status' => 'terverifikasi',
            ],
            [
                'email' => 'organizer@fomo.test',
                'organization_name' => 'Organizer FOMO Community',
                'pic_name' => 'Organizer FOMO',
                'whatsapp' => '080000000002',
                'address' => 'Jakarta Selatan',
                'bank_type' => 'Mandiri',
                'bank_account' => '000000000002',
                'account_name' => 'Organizer FOMO',
                'verification_status' => 'pending',
            ],
        ];

        foreach ($organizers as $data) {
            $user = User::where('email', $data['email'])
                ->where('role', 'penyelenggara')
                ->first();

            if (!$user) {
                continue;
            }

            DB::table('organizer_profiles')->insertOrIgnore([
                'user_id' => $user->id,
                'organization_name' => $data['organization_name'],
                'pic_name' => $data['pic_name'],
                'whatsapp' => $data['whatsapp'],
                'address' => $data['address'],
                'bank_type' => $data['bank_type'],
                'bank_account' => $data['bank_account'],
                'account_name' => $data['account_name'],
                'verification_status' => $data['verification_status'],
                'verified_at' => $data['verification_status'] === 'terverifikasi'
                    ? now()
                    : null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}