<?php

namespace App\Http\Controllers;

class PrototypeController extends Controller
{
    // ==========================================
    // DATA DUMMY
    // ==========================================
        private function dummyEvents()
    {
        return [
            [
                'title' => 'Workshop UI/UX untuk Pemula',
                'start_at' => 'Minggu, 15 Des 2025',
                'time' => '09:00 WIB',
                'price' => 50000,
                'category' => 'Workshop',
                'location' => 'Jakarta Selatan',
                'image' => asset('images/events/sesi-desain-kopi.png'),
                'slug' => 'workshop-uiux',
                'quota' => 50,
                'terisi' => 42,
                // TAMBAHAN UNTUK CARD
                'deskripsi_singkat' => 'Belajar dasar UI/UX dari praktisi dan bangun portofolio pertamamu di sini.',
                'penyelenggara' => 'Komunitas Kreatif',
            ],
            [
                'title' => 'Seminar AI & Masa Depan Kerja',
                'start_at' => 'Jumat, 20 Des 2025',
                'time' => '13:00 WIB',
                'price' => 0,
                'category' => 'Seminar',
                'location' => 'Online (Zoom)',
                'image' => asset('images/events/workshop-umkm-digital.png'),
                'slug' => 'seminar-ai',
                'quota' => 100,
                'terisi' => 85,
                // TAMBAHAN UNTUK CARD
                'deskripsi_singkat' => 'Kupas tuntas dampak AI pada karier dan skill apa yang harus kamu siapkan.',
                'penyelenggara' => 'Tech Meetup ID',
            ],
            [
                'title' => 'Meetup Komunitas Fotografi',
                'start_at' => 'Sabtu, 28 Des 2025',
                'time' => '16:00 WIB',
                'price' => 25000,
                'category' => 'Meetup',
                'location' => 'Bandung',
                'image' => asset('images/events/meetup-komunitas-kreatif.png'),
                'slug' => 'meetup-fotografi',
                'quota' => 30,
                'terisi' => 12,
                // TAMBAHAN UNTUK CARD
                'deskripsi_singkat' => 'Kumpul bareng fotografer, review karya, dan perluas relasi komunitasmu.',
                'penyelenggara' => 'Komunitas Fotografi Bandung',
            ],
        ];
    }

        private function dummyPeserta()
    {
        return [
            [
                'id' => 1, 
                'nama' => 'Alya Putri', 
                'email' => 'alya@demo.com', 
                'kode' => 'FOMO-123ABC', // <-- Key untuk kode tiket
                'tiket' => 'Regular', 
                'inisial' => 'AP', 
                'warna' => 'bg-[#FFC9D6] text-[#75000F]',
                'hadir' => '09:15', // <-- Key untuk jam hadir (isi null kalau belum hadir)
                'catatan' => null
            ],
            [
                'id' => 2, 
                'nama' => 'Budi Santoso', 
                'email' => 'budi@demo.com', 
                'kode' => 'FOMO-456DEF',
                'tiket' => 'Regular', 
                'inisial' => 'BS', 
                'warna' => 'bg-[#FFC9D6] text-[#75000F]',
                'hadir' => null,
                'catatan' => null
            ],
            [
                'id' => 3, 
                'nama' => 'Citra Dewi', 
                'email' => 'citra@demo.com', 
                'kode' => 'FOMO-789GHI',
                'tiket' => 'Regular', 
                'inisial' => 'CD', 
                'warna' => 'bg-[#FFC9D6] text-[#75000F]',
                'hadir' => null,
                'catatan' => null
            ],
        ];
    }

        private function dummyNotifikasi()
    {
        return [
            [
                'id' => 1,
                'kategori' => 'peserta',
                'ikon' => 'tabel',
                'warna_ikon' => 'bg-[#FFE3E3] text-[#720011]',
                'label' => 'Peserta Baru',
                'warna_label' => 'bg-[#FFE3E3] text-[#720011]',
                'waktu' => '2 jam lalu',
                'menit' => 120,
                'baru' => true,
                'judul' => 'Pendaftar Baru: Alya Putri',
                'isi' => 'Telah mendaftar di event <strong>Workshop UI/UX untuk Pemula</strong> dengan kode tiket <code class="rounded bg-[#FFE3E3] px-1.5 py-0.5 text-[10px]">FOMO-123ABC</code>.',
                'aksi' => ['teks' => 'Lihat Rekap Peserta', 'jenis' => 'link', 'url' => route('demo.penyelenggara.kelola-peserta', 'workshop-uiux')],
            ],
            [
                'id' => 2,
                'kategori' => 'keuangan',
                'ikon' => 'bendera',
                'warna_ikon' => 'bg-green-100 text-green-700',
                'label' => 'Pencairan Dana',
                'warna_label' => 'bg-green-100 text-green-700',
                'waktu' => '1 hari lalu',
                'menit' => 1440,
                'baru' => true,
                'judul' => 'Pencairan Dana Berhasil',
                'isi' => 'Dana tiket sebesar <strong>Rp 2.100.000</strong> dari event Workshop UI/UX telah dicairkan ke rekening BCA Anda.',
                'aksi' => null,
            ],
            [
                'id' => 3,
                'kategori' => 'event',
                'ikon' => 'jam',
                'warna_ikon' => 'bg-blue-100 text-blue-700',
                'label' => 'Pengingat Event',
                'warna_label' => 'bg-blue-100 text-blue-700',
                'waktu' => '2 hari lalu',
                'menit' => 2880,
                'baru' => false,
                'judul' => 'Event Segera Dimulai',
                'isi' => 'Event <strong>Seminar AI & Masa Depan Kerja</strong> akan dimulai dalam 3 hari lagi. Pastikan semua persiapan sudah matang.',
                'aksi' => null,
            ],
        ];
    }

    // ==========================================
    // HALAMAN UTAMA (PETA FITUR)
    // ==========================================
    public function index()
    {
        return view('prototype.index');
    }

    // ==========================================
    // PESERTA
    // ==========================================
    public function pesertaBeranda()
    {
        $events = $this->dummyEvents();
        return view('prototype.peserta.beranda', compact('events'));
    }

        public function pesertaJelajah()
    {
        $events = $this->dummyEvents();
        
        // Dummy rekomendasi (3 event teratas)
        $rekomendasi = array_slice($events, 0, 3);

        // Dummy kategori
        $categories = [
            (object) ['slug' => 'workshop', 'name' => 'Workshop'],
            (object) ['slug' => 'seminar', 'name' => 'Seminar'],
            (object) ['slug' => 'meetup', 'name' => 'Meetup'],
        ];

        return view('prototype.peserta.jelajah', compact('events', 'rekomendasi', 'categories'));
    }

            public function pesertaDetail($slug)
    {
        $eventArray = collect($this->dummyEvents())->firstWhere('slug', $slug) ?? $this->dummyEvents()[0];
        
        // 1. DESKRIPSI KUSTOM PER EVENT
        $deskripsiKustom = match($eventArray['slug']) {
            'workshop-uiux' => 'Ingin mulai berkarier di bidang desain? Workshop ini dirancang khusus untuk pemula yang ingin mempelajari dasar-dasar UI/UX, mulai dari riset pengguna, wireframing, hingga membuat prototipe interaktif. Kamu akan dibimbing langsung oleh praktisi industri dan berkesempatan membangun portofolio pertamamu!',
            
            'seminar-ai' => 'Bagaimana masa depan karier kita di era kecerdasan buatan? Seminar ini akan membahas secara mendalam bagaimana AI mengubah lanskap dunia kerja, skill apa yang paling dicari di masa depan, dan bagaimana kita bisa beradaptasi. Acara ini gratis dan terbuka untuk semua kalangan, mulai dari mahasiswa hingga profesional.',
            
            'meetup-fotografi' => 'Pecinta fotografi, mari berkumpul! Meetup komunitas ini adalah wadah yang tepat untuk berbagi pengalaman, belajar teknik fotografi baru, dan memperluas jaringan sesama fotografer. Bawa karya terbaikmu untuk sesi review bersama, dan dapatkan insight berharga dari para mentor. Santai, seru, dan pastinya menambah relasi baru!',
            
            default => 'Mari bergabung dalam acara ini untuk menambah wawasan, keterampilan baru, dan memperluas relasi bersama komunitas kreatif.',
        };

        // 2. FORMAT DATA KE OBJECT
        $event = (object) [
            'title' => $eventArray['title'],
            'gambar_url' => $eventArray['image'],
            'share_slug' => $eventArray['slug'],
            'description' => $deskripsiKustom,
            'start_at' => \Carbon\Carbon::parse('2025-12-15 09:00:00'),
            'location_detail' => $eventArray['location'],
            'ticket_type' => $eventArray['price'] === 0 ? 'gratis' : 'berbayar',
            'price' => $eventArray['price'],
            'quota' => $eventArray['quota'],
            'categories' => collect([(object)['name' => $eventArray['category']]]),
            
            // 3. LOGO PENYELENGGARA
            'organizer' => (object) [
                'avatar' => asset('images/events/meetup-komunitas-kreatif.png'), 
                'name' => 'Komunitas Kreatif',
                'organizerProfile' => (object) ['organization_name' => 'Komunitas Kreatif']
            ],

            // 4. AGENDA ACARA
            'agenda' => [
                ['waktu' => '09:00 - 09:30', 'judul' => 'Registrasi & Coffee Break', 'deskripsi' => 'Check-in peserta, sarapan ringan, dan sesi networking awal.'],
                ['waktu' => '09:30 - 12:00', 'judul' => 'Sesi Utama & Diskusi', 'deskripsi' => 'Penyampaian materi inti oleh expert, dilanjutkan dengan tanya jawab interaktif.'],
                ['waktu' => '12:00 - 13:00', 'judul' => 'Networking & Makan Siang', 'deskripsi' => 'Makan siang bersama, bertukar kontak, dan berdiskusi santai.'],
            ],

            // 5. PEMBICARA & FOTO
            'speakers' => [
                [
                    'nama' => 'Ardiansyah Pratama', 
                    'jabatan' => 'UI/UX Expert', 
                    'bio' => 'Berpengalaman mendesain aplikasi untuk jutaan pengguna.', 
                    'foto' => asset('images/events/ardiansyah-pratama.png')
                ],
                [
                    'nama' => 'Nadia Larasati', 
                    'jabatan' => 'Product Designer', 
                    'bio' => 'Spesialis riset pengguna dan pembuatan prototipe interaktif.', 
                    'foto' => asset('images/events/nadia-larasati.png')
                ],
                [
                    'nama' => 'Bima Wicaksana', 
                    'jabatan' => 'Frontend Engineer', 
                    'bio' => 'Praktisi yang fokus pada implementasi desain ke dalam kode.', 
                    'foto' => asset('images/events/bima-wicaksana.png')
                ],
            ],
        ];

        $sisa_slot = $event->quota - $eventArray['terisi'];
        $kuota = $event->quota;
        $terdaftar = $eventArray['terisi'];
        $persentase = $kuota > 0 ? round(($terdaftar / $kuota) * 100) : 0;

        return view('prototype.peserta.detail-event', compact('event', 'sisa_slot', 'kuota', 'terdaftar', 'persentase'));
    }

        public function pesertaKonfirmasi($slug)
    {
        $eventArray = collect($this->dummyEvents())->firstWhere('slug', $slug) ?? $this->dummyEvents()[0];
        


        $event = (object) [
            'title' => $eventArray['title'],
            'image' => $eventArray['image'], // Key image buat gambar
            'location_detail' => $eventArray['location'],
            'start_at' => \Carbon\Carbon::parse('2025-12-15 09:00:00'),
            'ticket_type' => $eventArray['price'] === 0 ? 'gratis' : 'berbayar',
            'price' => $eventArray['price'],
            'share_slug' => $eventArray['slug'],
            'description' => 'Ini deskripsi dummy.', // Jaga-jaga kalau dipanggil
        ];

        return view('prototype.peserta.konfirmasi', compact('event'));
    }

    public function pesertaPembayaran($slug)
    {
        $event = collect($this->dummyEvents())->firstWhere('slug', $slug) ?? $this->dummyEvents()[0];
        return view('prototype.peserta.pembayaran', compact('event'));
    }

        public function pesertaBerhasil($slug)
    {
        $eventArray = collect($this->dummyEvents())->firstWhere('slug', $slug) ?? $this->dummyEvents()[0];
        
        $event = [
            'judul' => $eventArray['title'],
            'waktu' => $eventArray['start_at'] . ' • ' . $eventArray['time'],
            'harga' => $eventArray['price'],
        ];

        $kode = 'ABCDEF';
        $lokasi = $eventArray['location'];
        $gratis = $eventArray['price'] === 0;
        $nama = 'Alya Putri';
        $email = 'alya@demo.com';

        return view('prototype.peserta.berhasil', compact('event', 'kode', 'lokasi', 'gratis', 'nama', 'email'));
    }

        public function pesertaGagal($slug)
    {
        return view('prototype.peserta.gagal', ['slug' => $slug]);
    }

        public function pesertaTiketSaya()
    {
        $events = $this->dummyEvents();

        // Dummy Tiket Akan Datang
        $tiketAkanDatang = collect([
            (object) [
                'registration_code' => 'FOMO-ABCDEF',
                'event' => (object) [
                    'title' => $events[0]['title'],
                    'gambar_url' => $events[0]['image'],
                    'start_at' => \Carbon\Carbon::parse('2025-12-15 09:00:00'),
                    'location_detail' => $events[0]['location'],
                    'ticket_type' => $events[0]['price'] === 0 ? 'gratis' : 'berbayar',
                    'price' => $events[0]['price'],
                    'categories' => collect([(object)['name' => $events[0]['category']]]),
                ]
            ],
        ]);

        // Dummy Tiket Riwayat
        $tiketRiwayat = collect([
            (object) [
                'registration_code' => 'FOMO-GHIJKL',
                'event' => (object) [
                    'title' => $events[2]['title'], // Event ke-3
                    'gambar_url' => $events[2]['image'],
                    'start_at' => \Carbon\Carbon::parse('2025-11-28 16:00:00'),
                    'location_detail' => $events[2]['location'],
                    'ticket_type' => $events[2]['price'] === 0 ? 'gratis' : 'berbayar',
                    'price' => $events[2]['price'],
                    'categories' => collect([(object)['name' => $events[2]['category']]]),
                ]
            ]
        ]);

        return view('prototype.peserta.tiket-saya', compact('tiketAkanDatang', 'tiketRiwayat'));
    }

        public function pesertaDetailTiket($kode)
    {
        $eventArray = collect($this->dummyEvents())->first() ?? $this->dummyEvents()[0];
        
        $event = (object) [
            'title' => $eventArray['title'],
            'image' => $eventArray['image'],
            'location_detail' => $eventArray['location'],
            'start_at' => \Carbon\Carbon::parse('2025-12-15 09:00:00'),
            'ticket_type' => $eventArray['price'] === 0 ? 'gratis' : 'berbayar',
            'price' => $eventArray['price'],
            'categories' => collect([(object)['name' => $eventArray['category']]]),
        ];

        $tiket = (object) [
            'registration_code' => $kode,
            'event' => $event,
        ];

        $user = (object) [
            'name' => 'Alya Putri',
            'email' => 'alya@demo.com',
        ];

        return view('prototype.peserta.detail-tiket', compact('tiket', 'user'));
    }

        public function pesertaNotifikasi()
    {
        // Dummy notifikasi
        $notifications = collect([
            (object) [
                'type' => 'konfirmasi',
                'status' => 'unread',
                'sent_at' => now()->subHours(2),
            ],
            (object) [
                'type' => 'pengingat',
                'status' => 'unread',
                'sent_at' => now()->subDays(1),
            ],
            (object) [
                'type' => 'konfirmasi',
                'status' => 'sent',
                'sent_at' => now()->subDays(3),
            ],
        ]);

        return view('prototype.peserta.notifikasi', compact('notifications'));
    }

        public function pesertaAkun()
    {
        // Data dummy pengganti Auth
        $nama = 'Alya Putri';
        $email = 'alya@demo.com';
        $telepon = '081234567890';
        $domisili = 'Jakarta Selatan';
        $fotoProfil = null; // Bisa diganti path kalau mau ngetes ada foto

        $kata = explode(' ', trim($nama));
        if (count($kata) >= 2) {
            $inisial = mb_strtoupper(mb_substr($kata[0], 0, 1) . mb_substr(end($kata), 0, 1));
        } else {
            $inisial = mb_strtoupper(mb_substr($nama, 0, 2));
        }

        return view('prototype.peserta.akun', compact('nama', 'email', 'telepon', 'domisili', 'fotoProfil', 'inisial'));
    }

    // ==========================================
    // PENYELENGGARA
    // ==========================================
    public function penyelenggaraDashboard()
    {
        $events = $this->dummyEvents();
        $stats = ['aktif' => 3, 'peserta' => 128, 'pendapatan' => 4500000];
        return view('prototype.penyelenggara.dashboard', compact('events', 'stats'));
    }

    public function penyelenggaraKegiatan()
    {
        $events = $this->dummyEvents();
        return view('prototype.penyelenggara.kegiatan-saya', compact('events'));
    }

    public function penyelenggaraKegiatanBaru()
    {
        return view('prototype.penyelenggara.kegiatan-baru');
    }

    public function penyelenggaraDetailKegiatan($slug)
    {
        $event = collect($this->dummyEvents())->firstWhere('slug', $slug) ?? $this->dummyEvents()[0];
        return view('prototype.penyelenggara.detail-kegiatan', compact('event'));
    }

    public function penyelenggaraKelolaPeserta($slug)
    {
        $event = collect($this->dummyEvents())->firstWhere('slug', $slug) ?? $this->dummyEvents()[0];
        $peserta = $this->dummyPeserta();
        
        // Data untuk header halaman kelola peserta
        $kegiatan = [
            'judul' => $event['title'],
            'tanggal' => $event['start_at'],
            'waktu' => $event['start_at'] . ' • ' . $event['location'],
            'kuota' => $event['quota'],
        ];

        // Data semua event untuk dropdown
        $semuaEvent = collect($this->dummyEvents())->map(function($e) {
            return (object) [
                'share_slug' => $e['slug'],
                'title' => $e['title'],
            ];
        });

        // Event aktif
        $eventAktif = (object) [
            'share_slug' => $event['slug'],
            'title' => $event['title'],
        ];

        return view('prototype.penyelenggara.kelola-peserta', compact('event', 'peserta', 'kegiatan', 'semuaEvent', 'eventAktif'));
    }

        public function penyelenggaraAkun()
    {
        // Data dummy untuk profil
        $profil = [
            'komunitas' => 'Komunitas Kreatif',
            'pj'        => 'Budi Santoso',
            'whatsapp'  => '081234567890',
            'alamat'    => 'Jl. Sudirman No. 12, Jakarta',
            'email'     => 'kreatif@demo.com',
            'bank'      => 'BCA - Virtual Account / Rekening',
            'va'        => '1234567890',
            'logo'      => null,
            'bio'       => 'Komunitas pecinta desain dan teknologi.',
            'instagram' => '@komunitaskreatif',
            'website'   => 'www.komunitaskreatif.com',
        ];

        return view('prototype.penyelenggara.akun', compact('profil'));
    }

    public function penyelenggaraNotifikasi()
    {
        $notifikasi = $this->dummyNotifikasi();
        return view('prototype.penyelenggara.notifikasi', compact('notifikasi'));
    }

    public function penyelenggaraEditKegiatan($slug)
    {
        $event = collect($this->dummyEvents())->firstWhere('slug', $slug) ?? $this->dummyEvents()[0];
        
        // Format data untuk halaman edit
        $kegiatan = [
            'slug' => $event['slug'],
            'judul' => $event['title'],
            'deskripsi' => 'Ini adalah deskripsi dummy untuk kegiatan ' . $event['title'] . '. Silakan lengkapi detail acara.',
            'kategori' => $event['category'],
            'gambar' => $event['image'],
            'format' => 'offline',
            'visibilitas' => 'publik',
            'lokasi' => $event['location'],
            'tanggal_iso' => '2025-12-15',
            'waktu_mulai' => '09:00',
            'waktu_selesai' => '12:00',
            'biaya' => $event['price'] > 0 ? 'berbayar' : 'gratis',
            'harga' => $event['price'],
            'kuota' => $event['quota'],
        ];

        return view('prototype.penyelenggara.edit-kegiatan', compact('kegiatan'));
    }

    // ==========================================
    // ADMIN
    // ==========================================
        public function adminDashboard()
    {
        $today = \Carbon\Carbon::now()->translatedFormat('j F Y');
        
        $stats = [
            ['icon' => 'ticket', 'value' => '12', 'label' => 'Total Kegiatan', 'note' => '+3 kegiatan baru minggu ini', 'alert' => false],
            ['icon' => 'users', 'value' => '340', 'label' => 'Total Peserta', 'note' => '+45 peserta baru terdaftar', 'alert' => false],
            ['icon' => 'store', 'value' => '8', 'label' => 'Penyelenggara Aktif', 'note' => 'Host komunitas terverifikasi', 'alert' => false],
            ['icon' => 'filewarn', 'value' => '2', 'label' => 'Menunggu Tinjauan', 'note' => '1 pengajuan melewati batas 2x24 jam', 'alert' => true],
        ];

        $requests = [
            [
                'ini' => 'TM', 'name' => 'Tech Meetup ID', 'cat' => 'Teknologi', 'status' => 'Dokumen Lengkap',
                'pj' => 'Budi Santoso', 'time' => '2 jam yang lalu', 'info' => 'BCA • Rekening Escrow Terisi',
                'icon' => 'bank', 'reject' => false, 'sla' => ['state' => 'ok', 'label' => 'Sisa 46 jam']
            ],
            [
                'ini' => 'KS', 'name' => 'Komunitas Seni', 'cat' => 'Kreatif', 'status' => 'Dokumen Tidak Lengkap',
                'pj' => 'Siti Aminah', 'time' => '1 hari yang lalu', 'info' => 'Nama rekening tidak sesuai penanggung jawab',
                'icon' => 'shield', 'reject' => true, 'sla' => ['state' => 'urgent', 'label' => 'Sisa 10 jam']
            ],
        ];

        $categories = [
            ['short' => 'Teknologi', 'label' => 'Teknologi', 'value' => 5, 'pct' => 42, 'color' => '#70020F'],
            ['short' => 'Kreatif', 'label' => 'Kreatif', 'value' => 4, 'pct' => 33, 'color' => '#A03A5B'],
            ['short' => 'Bisnis', 'label' => 'Bisnis', 'value' => 3, 'pct' => 25, 'color' => '#490006'],
        ];

        return view('prototype.admin.dashboard', [
            'today' => $today,
            'stats' => $stats,
            'requests' => $requests,
            'pendingCount' => 2,
            'escrowCount' => 8,
            'activeEvents' => 12,
            'periode' => 'bulan-ini',
            'monthLabel' => \Carbon\Carbon::now()->translatedFormat('F Y'),
            'categories' => $categories,
            'chartMax' => 10,
        ]);
    }

    public function adminKegiatan()
    {
        // Data Dummy
        $events = [
            (object) [
                'id' => 1, 'code' => '#KEG-001', 'title' => 'Workshop UI/UX untuk Pemula',
                'host' => 'Komunitas Kreatif', 'host_sub' => 'Verified Host', 'host_ini' => 'KK',
                'category' => 'Teknologi & Teknik', 'date' => '15 Des 2025', 'image' => asset('images/Featured-community-event.png')
            ],
            (object) [
                'id' => 2, 'code' => '#KEG-002', 'title' => 'Seminar AI & Masa Depan Kerja',
                'host' => 'Tech Meetup ID', 'host_sub' => 'Verified Host', 'host_ini' => 'TM',
                'category' => 'Karier & Bisnis', 'date' => '20 Des 2025', 'image' => null
            ],
        ];

        return view('prototype.admin.kegiatan', compact('events'));
    }

        public function adminDetailKegiatan($id)
    {
        // Data Dummy
        $event = [
            'title' => 'Workshop UI/UX untuk Pemula',
            'code' => '#KEG-001',
            'status' => 'Aktif',
            'status_key' => 'ok',
            'categories' => ['Teknologi', 'Desain'],
            'date' => '15 Desember 2025',
            'time' => '09:00 WIB',
            'location_type' => 'Offline',
            'location_detail' => 'Jakarta Selatan',
            'image' => asset('images/Featured-community-event.png'),
            'registrants' => 42,
            'attended' => 15,
            'remaining' => 8,
            'quota' => 50,
            'filled_pct' => 84,
            'ticket' => 'Rp 50.000',
            'ticket_type' => 'Berbayar',
            'description' => 'Workshop ini dirancang untuk pemula yang ingin mempelajari dasar-dasar UI/UX. Peserta akan dibimbing langsung oleh praktisi industri.',
        ];

        $host = [
            'id' => 1,
            'org' => 'Komunitas Kreatif',
            'initials' => 'KK',
            'joined' => '12 Jan 2024',
            'verification' => 'Terverifikasi',
            'verification_key' => 'ok',
            'pic' => 'Budi Santoso',
            'email' => 'kreatif@demo.com',
            'whatsapp' => '081234567890',
            'address' => 'Jl. Sudirman No. 12, Jakarta',
            'bank' => 'BCA',
            'account_fmt' => '1234 5678 90',
            'account_name' => 'BUDI SANTOSO',
            'status' => 'aktif',
            'events' => 4,
        ];

        return view('prototype.admin.event-detail', compact('event', 'host'));
    }

    public function adminPeserta()
    {
        $peserta = $this->dummyPeserta();
        return view('prototype.admin.peserta', compact('peserta'));
    }

    public function adminPenyelenggara()
    {
        $penyelenggara = [
            ['nama' => 'Komunitas Kreatif', 'email' => 'kreatif@demo.com', 'status' => 'Terverifikasi'],
            ['nama' => 'Tech Meetup ID', 'email' => 'tech@demo.com', 'status' => 'Pending'],
        ];
        return view('prototype.admin.penyelenggara', compact('penyelenggara'));
    }

    public function adminNotifikasi()
    {
        $notifikasi = $this->dummyNotifikasi();
        return view('prototype.admin.notifikasi', compact('notifikasi'));
    }

    public function adminProfil()
    {
        return view('prototype.admin.profil');
    }

    public function adminOrganizerReview($id)
    {
        return view('prototype.admin.organizer-review');
    }
}