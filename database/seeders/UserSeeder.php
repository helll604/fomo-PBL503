<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Peserta FOMO',
                'email' => 'peserta@gmail.com',
                'role' => 'peserta',
            ],
            [
                'name' => 'Penyelenggara FOMO',
                'email' => 'penyelenggara@gmail.com',
                'role' => 'penyelenggara',
            ],
            [
                'name' => 'Admin FOMO',
                'email' => 'admin@gmail.com',
                'role' => 'admin',
            ],
        ];

        foreach ($users as $data) {
            User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => Hash::make('Fomo12345!'),
                    'role' => $data['role'],
                    'status' => 'aktif',
                ]
            );
        }
    }
}