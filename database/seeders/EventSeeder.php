<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        Event::query()->delete(); 

        // 1. Bikin user organizer
        $user = User::firstOrCreate(
            ['email' => 'organizer@fomo.test'],
            [
                'name' => 'Organizer FOMO',
                'password' => Hash::make('password'),
                'role' => 'penyelenggara',
                'status' => 'aktif',
            ]
        );

        // 2. Ambil kategori yang sudah di-seed oleh CategorySeeder
        $categories = Category::pluck('id', 'name');

        // 3. Data event — masing-masing punya kategori
        $events = [
            [
                'title' => 'Meetup komunitas kreatif',
                'description' => 'Kumpul santai kolaborasi desainer, seniman, dan penggiat visual untuk berbagi proyek masa depan.',
                'image' => 'meetup-komunitas-kreatif.png',
                'start_at' => '2025-10-04 15:00:00',
                'end_at' => '2025-10-04 18:00:00',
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
                'start_at' => '2025-10-05 09:30:00',
                'end_at' => '2025-10-05 12:30:00',
                'location_type' => 'offline',
                'location_detail' => 'Bandung',
                'ticket_type' => 'berbayar',
                'price' => 75000,
                'categories' => ['Karier & Bisnis', 'Teknologi & Teknik'],
            ],
            [
                'title' => 'Malam musik komunitas',
                'description' => 'Pertunjukan musik akustik hangat dan intim bersama talenta independen kota dari berbagai genre.',
                'image' => 'Malam-musik-komunitas.png',
                'start_at' => '2025-10-10 19:30:00',
                'end_at' => '2025-10-10 22:00:00',
                'location_type' => 'offline',
                'location_detail' => 'Yogyakarta',
                'ticket_type' => 'berbayar',
                'price' => 50000,
                'categories' => ['Kreatif & Gaya Hidup'],
            ],
            [
                'title' => 'Sesi Berbagi Desain & Kopi',
                'description' => 'Sesi santai mengulas portofolio, bedah tipografi, dan mencicipi seduhan kopi lokal pilihan.',
                'image' => 'sesi-desain-kopi.png',
                'start_at' => '2025-10-11 10:00:00',
                'end_at' => '2025-10-11 12:00:00',
                'location_type' => 'offline',
                'location_detail' => 'Jakarta Pusat',
                'ticket_type' => 'gratis',
                'price' => 0,
                'categories' => ['Kreatif & Gaya Hidup', 'Edukasi & Soft Skills'],
            ],
            [
                'title' => 'Festival Kuliner & Budaya Lokal',
                'description' => 'Jelajahi sajian kuliner resep warisan nusantara disertai kekayaan seni budaya langsung.',
                'image' => 'festival-kuliner.png',
                'start_at' => '2025-10-12 11:00:00',
                'end_at' => '2025-10-12 20:00:00',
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
                'start_at' => '2025-10-18 17:00:00',
                'end_at' => '2025-10-18 19:30:00',
                'location_type' => 'offline',
                'location_detail' => 'Jakarta Selatan',
                'ticket_type' => 'berbayar',
                'price' => 40000,
                'categories' => ['Kreatif & Gaya Hidup', 'Lainnya'],
            ],
        ];

        foreach ($events as $eventData) {
            $categoryNames = $eventData['categories'];
            unset($eventData['categories']);

            $event = Event::create(array_merge($eventData, [
                'organizer_id' => $user->id,
                'visibility' => 'publik',
                'share_slug' => Str::slug($eventData['title']) . '-' . uniqid(),
                'quota' => 100,
                'remaining_quota' => 100,
                'status' => 'published',
                'is_sold_out' => false,
            ]));

            $categoryIds = collect($categoryNames)
                ->map(fn($name) => $categories[$name] ?? null)
                ->filter()
                ->toArray();

            $event->categories()->attach($categoryIds);
        }
    }
}