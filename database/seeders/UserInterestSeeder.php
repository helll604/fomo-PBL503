<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserInterestSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil akun peserta contoh.
        $participant = User::where('email', 'peserta@gmail.com')
            ->where('role', 'peserta')
            ->first();

        if (!$participant) {
            return;
        }

        // Kategori yang menjadi minat peserta contoh.
        $categoryNames = [
            'Teknologi & Teknik',
            'Kreatif & Gaya Hidup',
            'Edukasi & Soft Skills',
        ];

        $categoryIds = Category::whereIn('name', $categoryNames)
            ->pluck('id');

        foreach ($categoryIds as $categoryId) {
            // Tambahkan hanya jika relasi belum tersedia.
            DB::table('user_interests')->insertOrIgnore([
                'user_id' => $participant->id,
                'category_id' => $categoryId,
            ]);
        }
    }
}
