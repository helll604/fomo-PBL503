<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat akun penyelenggara contoh jika belum ada.
        $user = User::firstOrCreate(
            ['email' => 'organizer@fomo.test'],
            [
                'name' => 'Organizer FOMO',
                'password' => Hash::make('password'),
                'role' => 'penyelenggara',
                'status' => 'aktif',
            ]
        );

        // 2. Ambil kategori yang sudah tersedia.
        $categories = Category::pluck('id', 'name');

        // 3. Tanggal kegiatan dibuat dinamis.
        $today = Carbon::today();

        $events = [
            [
                'title' => 'Meetup komunitas kreatif',
                'description' => 'Kumpul santai kolaborasi desainer, seniman, dan penggiat visual untuk berbagi proyek masa depan.',
                'image' => 'meetup-komunitas-kreatif.png',
                'start_at' => $today->copy()->addDays(3)->setTime(15, 0),
                'end_at' => $today->copy()->addDays(3)->setTime(18, 0),
                'location_type' => 'offline',
                'location_detail' => 'Jakarta Selatan',
                'ticket_type' => 'gratis',
                'price' => 0,
                'categories' => ['Kreatif & Gaya Hidup'],
            ],
            [
                'title' => 'Workshop UMKM digital',
                'description' => 'Pelajari strategi go-digital, optimalisasi pasar lokal, dan penataan display visual brand lokal.',
                'image' => 'workshop-umkm-digital.png',
                'start_at' => $today->copy()->addDays(5)->setTime(9, 30),
                'end_at' => $today->copy()->addDays(5)->setTime(12, 30),
                'location_type' => 'offline',
                'location_detail' => 'Bandung',
                'ticket_type' => 'berbayar',
                'price' => 75000,
                'categories' => ['Karier & Bisnis', 'Teknologi & Teknik'],
            ],
            [
                'title' => 'Malam musik komunitas',
                'description' => 'Pertunjukan musik akustik hangat dan intim bersama talenta independen kota dari berbagai genre.',
                'image' => 'malam-musik-komunitas.png',
                'start_at' => $today->copy()->addDays(7)->setTime(19, 30),
                'end_at' => $today->copy()->addDays(7)->setTime(22, 0),
                'location_type' => 'offline',
                'location_detail' => 'Yogyakarta',
                'ticket_type' => 'berbayar',
                'price' => 50000,
                'categories' => ['Kreatif & Gaya Hidup'],
            ],
            [
                'title' => 'Sesi Berbagi Desain dan Kopi',
                'description' => 'Sesi santai mengulas portofolio, bedah tipografi, dan mencicipi seduhan kopi lokal pilihan.',
                'image' => 'sesi-desain-kopi.png',
                'start_at' => $today->copy()->addDays(10)->setTime(10, 0),
                'end_at' => $today->copy()->addDays(10)->setTime(12, 0),
                'location_type' => 'offline',
                'location_detail' => 'Jakarta Pusat',
                'ticket_type' => 'gratis',
                'price' => 0,
                'categories' => ['Kreatif & Gaya Hidup', 'Edukasi & Soft Skills'],
            ],
            [
                'title' => 'Festival Kuliner dan Budaya Lokal',
                'description' => 'Jelajahi sajian kuliner resep warisan nusantara disertai kekayaan seni budaya langsung.',
                'image' => 'festival-kuliner.png',
                'start_at' => $today->copy()->addDays(14)->setTime(11, 0),
                'end_at' => $today->copy()->addDays(14)->setTime(20, 0),
                'location_type' => 'offline',
                'location_detail' => 'Surabaya',
                'ticket_type' => 'berbayar',
                'price' => 25000,
                'categories' => ['Lainnya'],
            ],
            [
                'title' => 'Akustik Indie Senja',
                'description' => 'Menikmati momen matahari terbenam dengan alunan petikan gitar dan melodi lembut independen.',
                'image' => 'akustik-indie-senja.png',
                'start_at' => $today->copy()->addDays(17)->setTime(17, 0),
                'end_at' => $today->copy()->addDays(17)->setTime(19, 30),
                'location_type' => 'offline',
                'location_detail' => 'Jakarta Selatan',
                'ticket_type' => 'berbayar',
                'price' => 40000,
                'categories' => ['Kreatif & Gaya Hidup', 'Lainnya'],
            ],
        ];

        // 4. Buat kegiatan hanya jika belum ada.
        foreach ($events as $eventData) {
            $categoryNames = $eventData['categories'];
            unset($eventData['categories']);

            $slug = Str::slug($eventData['title']);

            $event = Event::firstOrCreate(
                ['share_slug' => $slug],
                array_merge($eventData, [
                    'organizer_id' => $user->id,
                    'visibility' => 'publik',
                    'share_slug' => $slug,
                    'quota' => 100,
                    'remaining_quota' => 100,
                    'status' => 'published',
                    'is_sold_out' => false,
                ])
            );

            // 5. Hubungkan kategori tanpa membuat relasi duplikat.
            $categoryIds = collect($categoryNames)
                ->map(fn ($name) => $categories[$name] ?? null)
                ->filter()
                ->values()
                ->all();

            $event->categories()->syncWithoutDetaching($categoryIds);
        }
    }
}