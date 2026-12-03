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
                'image' => 'events/meetup-komunitas-kreatif.png',
                'start_at' => $today->copy()->addDays(3)->setTime(15, 0),
                'end_at' => $today->copy()->addDays(3)->setTime(18, 0),
                'location_type' => 'offline',
                'location_detail' => 'Jakarta Selatan',
                'ticket_type' => 'gratis',
                'price' => 0,
                'categories' => ['Kreatif & Gaya Hidup'],
                'agenda' => [
                    ['waktu' => '15:00 - 15:30', 'judul' => 'Registrasi & Coffee Break', 'deskripsi' => 'Sambut peserta, ambil name tag, dan nikmati kopi sebelum acara dimulai.'],
                    ['waktu' => '15:30 - 16:30', 'judul' => 'Portfolio Review & Sharing Session', 'deskripsi' => 'Mentor mereview portofolio peserta, dilanjut sesi berbagi pengalaman.'],
                    ['waktu' => '16:30 - 18:00', 'judul' => 'Open Networking & Kolaborasi', 'deskripsi' => 'Ngobrol bebas, cari partner proyek, dan foto bersama.'],
                ],
                'speakers' => [
                    ['nama' => 'Ardiansyah Pratama', 'jabatan' => 'Lead Brand Designer', 'bio' => '10+ tahun merancang identitas visual.', 'foto' => 'pembicara/ardiansyah-pratama.png'],
                    ['nama' => 'Nadia Larasati', 'jabatan' => 'Senior Typography', 'bio' => 'Spesialis tipografi eksploratif.', 'foto' => 'pembicara/nadia-larasati.png'],
                    ['nama' => 'Bima Wicaksana', 'jabatan' => 'Creative Director', 'bio' => 'Fasilitator portfolio review.', 'foto' => 'pembicara/bima-wicaksana.png'],
                ],
                'requirements' => [
                    ['nama' => 'Laptop / Portofolio Fisik', 'ket' => 'Bawa karya terbaikmu, digital atau cetak, untuk direview bersama.'],
                    ['nama' => 'Konfirmasi E-Tiket', 'ket' => 'Tunjukkan e-tiket saat registrasi atau check-in acara.'],
                ],
            ],
            [
                'title' => 'Workshop UMKM digital',
                'description' => 'Pelajari strategi go-digital, optimalisasi pasar lokal, dan penataan display visual brand lokal.',
                'image' => 'events/workshop-umkm-digital.png',
                'start_at' => $today->copy()->addDays(5)->setTime(9, 30),
                'end_at' => $today->copy()->addDays(5)->setTime(12, 30),
                'location_type' => 'offline',
                'location_detail' => 'Bandung',
                'ticket_type' => 'berbayar',
                'price' => 75000,
                'categories' => ['Karier & Bisnis', 'Teknologi & Teknik'],
                'agenda' => [
                    ['waktu' => '09:30 - 10:00', 'judul' => 'Pembukaan & Pengenalan', 'deskripsi' => 'Sambutan dari panitia dan pengenalan materi.'],
                    ['waktu' => '10:00 - 11:30', 'judul' => 'Strategi Pemasaran Digital', 'deskripsi' => 'Materi tentang SEO, media sosial, dan iklan digital.'],
                    ['waktu' => '11:30 - 12:30', 'judul' => 'Praktik & Diskusi', 'deskripsi' => 'Sesi tanya jawab dan praktik langsung.'],
                ],
                'speakers' => [
                    ['nama' => 'Rina Wijaya', 'jabatan' => 'Digital Marketing Expert', 'bio' => 'Praktisi pemasaran digital selama 8 tahun.', 'foto' => null], // Contoh kalau mau pakai inisial
                    ['nama' => 'Rahel Tarigan', 'jabatan' => 'UMKM Consultant', 'bio' => 'Mendampingi 100+ UMKM go-digital.', 'foto' => null],
                ],
                'requirements' => [
                    ['nama' => 'Laptop', 'ket' => 'Wajib membawa laptop untuk praktik.'],
                    ['nama' => 'Modul Belajar', 'ket' => 'Modul akan diberikan saat registrasi.'],
                ],
            ],
            [
                'title' => 'Malam musik komunitas',
                'description' => 'Pertunjukan musik akustik hangat dan intim bersama talenta independen kota dari berbagai genre.',
                'image' => 'events/Malam-musik-komunitas.png',
                'start_at' => $today->copy()->addDays(7)->setTime(19, 30),
                'end_at' => $today->copy()->addDays(7)->setTime(22, 0),
                'location_type' => 'offline',
                'location_detail' => 'Yogyakarta',
                'ticket_type' => 'berbayar',
                'price' => 50000,
                'categories' => ['Kreatif & Gaya Hidup'],
                'agenda' => [
                    ['waktu' => '19:30 - 20:00', 'judul' => 'Open Gate', 'deskripsi' => 'Pintu dibuka, peserta masuk dan mencari tempat duduk.'],
                    ['waktu' => '20:00 - 21:30', 'judul' => 'Penampilan Musisi', 'deskripsi' => 'Penampilan dari musisi independen pilihan.'],
                    ['waktu' => '21:30 - 22:00', 'judul' => 'Meet & Greet', 'deskripsi' => 'Sesi foto bersama dan perkenalan dengan musisi.'],
                ],
                'speakers' => [
                    ['nama' => 'The Acoustic Band', 'jabatan' => 'Musisi', 'bio' => 'Band akustik lokal dengan lagu-lagu orisinal.', 'foto' => null],
                ],
                'requirements' => [
                    ['nama' => 'E-Tiket', 'ket' => 'Tunjukkan e-tiket untuk masuk.'],
                    ['nama' => 'Jaket', 'ket' => 'Cuaca malam bisa dingin, bawa jaket.'],
                ],
            ],
            [
                'title' => 'Sesi Berbagi Desain dan Kopi',
                'description' => 'Sesi santai mengulas portofolio, bedah tipografi, dan mencicipi seduhan kopi lokal pilihan.',
                'image' => 'events/sesi-desain-kopi.png',
                'start_at' => $today->copy()->addDays(10)->setTime(10, 0),
                'end_at' => $today->copy()->addDays(10)->setTime(12, 0),
                'location_type' => 'offline',
                'location_detail' => 'Jakarta Pusat',
                'ticket_type' => 'gratis',
                'price' => 0,
                'categories' => ['Kreatif & Gaya Hidup', 'Edukasi & Soft Skills'],
                'agenda' => [
                    ['waktu' => '10:00 - 10:30', 'judul' => 'Ngopi & Kenalan', 'deskripsi' => 'Pesan kopi dan berkenalan dengan peserta lain.'],
                    ['waktu' => '10:30 - 11:30', 'judul' => 'Bedah Portofolio', 'deskripsi' => 'Review portofolio desain dari peserta.'],
                    ['waktu' => '11:30 - 12:00', 'judul' => 'Diskusi Bebas', 'deskripsi' => 'Diskusi seputar dunia desain dan kopi.'],
                ],
                'speakers' => [
                    ['nama' => 'Dimas Aryo', 'jabatan' => 'UI/UX Designer', 'bio' => 'Desainer produk digital di startup unicorn.', 'foto' => null],
                ],
                'requirements' => [
                    ['nama' => 'Portofolio', 'ket' => 'Bawa portofolio desain (bisa digital).'],
                ],
            ],
            [
                'title' => 'Festival Kuliner dan Budaya Lokal',
                'description' => 'Jelajahi sajian kuliner resep warisan nusantara disertai kekayaan seni budaya langsung.',
                'image' => 'events/festival-kuliner.png',
                'start_at' => $today->copy()->addDays(14)->setTime(11, 0),
                'end_at' => $today->copy()->addDays(14)->setTime(20, 0),
                'location_type' => 'offline',
                'location_detail' => 'Surabaya',
                'ticket_type' => 'berbayar',
                'price' => 25000,
                'categories' => ['Lainnya'],
                'agenda' => [
                    ['waktu' => '11:00 - 13:00', 'judul' => 'Food Truck & Bazaar', 'deskripsi' => 'Jelajahi berbagai tenant makanan dan minuman.'],
                    ['waktu' => '13:00 - 15:00', 'judul' => 'Pertunjukan Tari Tradisional', 'deskripsi' => 'Pertunjukan tari dari berbagai daerah.'],
                    ['waktu' => '15:00 - 20:00', 'judul' => 'Live Music & Closing', 'deskripsi' => 'Hiburan musik dan penutupan acara.'],
                ],
                'speakers' => [
                    ['nama' => 'Komunitas Budaya Nusantara', 'jabatan' => 'Komunitas', 'bio' => 'Komunitas pelestari budaya lokal.', 'foto' => null],
                ],
                'requirements' => [
                    ['nama' => 'Uang Tunai', 'ket' => 'Beberapa tenant mungkin tidak menerima pembayaran digital.'],
                ],
            ],
            [
                'title' => 'Akustik Indie Senja',
                'description' => 'Menikmati momen matahari terbenam dengan alunan petikan gitar dan melodi lembut independen.',
                'image' => 'events/akustik-indie-senja.png',
                'start_at' => $today->copy()->addDays(17)->setTime(17, 0),
                'end_at' => $today->copy()->addDays(17)->setTime(19, 30),
                'location_type' => 'offline',
                'location_detail' => 'Jakarta Selatan',
                'ticket_type' => 'berbayar',
                'price' => 40000,
                'categories' => ['Kreatif & Gaya Hidup', 'Lainnya'],
                'agenda' => [
                    ['waktu' => '17:00 - 17:30', 'judul' => 'Registrasi & Sunset View', 'deskripsi' => 'Peserta datang dan menikmati pemandangan senja.'],
                    ['waktu' => '17:30 - 19:00', 'judul' => 'Live Acoustic Performance', 'deskripsi' => 'Penampilan musisi akustik indie.'],
                    ['waktu' => '19:00 - 19:30', 'judul' => 'Foto Bersama', 'deskripsi' => 'Sesi foto bersama musisi dan peserta.'],
                ],
                'speakers' => [
                    ['nama' => 'Bunga Citra', 'jabatan' => 'Singer-Songwriter', 'bio' => 'Penyanyi indie dengan suara khas.', 'foto' => null],
                ],
                'requirements' => [
                    ['nama' => 'E-Tiket', 'ket' => 'Tunjukkan e-tiket saat masuk.'],
                    ['nama' => 'Alas Duduk', 'ket' => 'Bawa alas duduk jika ingin lesehan.'],
                ],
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