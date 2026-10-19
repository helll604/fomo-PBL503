@php
    $semua = [
        [
            'judul' => 'Meetup Komunitas Kreatif: Sesi Kolaborasi & Portfolio Review',
            'img' => 'events/meetup-komunitas-kreatif.png',
            'kategori' => 'Kreatif & Gaya Hidup',
            'waktu' => 'Sabtu, 4 Okt 2025 • 15:00 WIB',
            'title' => 'Meetup komunitas kreatif',
            'harga' => 0,
        ],
        [
            'img' => 'events/workshop-umkm-digital.png',
            'kategori' => 'Karier & Bisnis',
            'waktu' => 'Minggu, 5 Okt 2025 • 09:30 WIB',
            'title' => 'Workshop UMKM digital',
            'harga' => 75000,
        ],
        [
            'img' => 'events/malam-musik-komunitas.png',
            'kategori' => 'Lainnya',
            'waktu' => 'Jumat, 10 Okt 2025 • 19:30 WIB',
            'title' => 'Malam musik komunitas',
            'harga' => 50000,
        ],
        [
            'img' => 'events/sesi-desain-kopi.png',
            'kategori' => 'Edukasi & Soft Skills',
            'waktu' => 'Sabtu, 11 Okt 2025 • 10:00 WIB',
            'title' => 'Sesi Berbagi Desain & Kopi',
            'harga' => 0,
        ],
        [
            'img' => 'events/festival-kuliner.png',
            'kategori' => 'Lainnya',
            'waktu' => 'Minggu, 12 Okt 2025 • 11:00 WIB',
            'title' => 'Festival Kuliner & Budaya Lokal',
            'harga' => 25000,
        ],
        [
            'img' => 'events/akustik-indie-senja.png',
            'kategori' => 'Lainnya',
            'waktu' => 'Sabtu, 18 Okt 2025 • 17:00 WIB',
            'title' => 'Akustik Indie Senja',
            'harga' => 60000,
        ],
    ];

    $event = collect($semua)->first(
        fn ($e) => \Illuminate\Support\Str::slug($e['title']) === $slug
    );

    abort_if(! $event, 404);

    // Detail event dummy
    $penyelenggara = 'Komunitas Desain Grafis Jakarta';

    $host = [
        'nama' => 'KDG Jakarta',
        'inisial' => 'KD',
        'bio' => 'Komunitas desainer dan kreator visual yang rutin mengadakan sesi belajar bareng, kolaborasi, dan pameran kecil di Jakarta.',
    ];

    $venue = 'Kroma Creative Hub';
    $alamat = 'Jl. Pasar Minggu Raya No. 12, Jakarta Selatan';
    $kuota = 50;
    $terdaftar = 38;
    $tutup = '3 Okt 2025';

    $tentang = [
        'Kumpul santai bersama desainer, seniman, dan penggiat visual untuk berbagi proyek, saling memberi masukan, dan membangun kolaborasi baru di komunitas kreatif.',
        'Di sesi ini kamu bisa membawa portofolio terbaikmu untuk direview langsung oleh para mentor, lalu lanjut ngobrol santai dan bertukar kontak dengan sesama peserta.',
    ];

    $agenda = [
        [
            'jam' => '15:00 – 15:30',
            'judul' => 'Welcoming, Registrasi & Coffee Break',
            'desc' => 'Sambut peserta, ambil name tag, dan nikmati kopi sebelum acara dimulai.',
        ],
        [
            'jam' => '15:30 – 16:30',
            'judul' => 'Portfolio Review & Sharing Session',
            'desc' => 'Mentor mereview portofolio peserta, dilanjut sesi berbagi pengalaman.',
        ],
        [
            'jam' => '16:30 – 18:00',
            'judul' => 'Open Networking & Kolaborasi',
            'desc' => 'Ngobrol bebas, cari partner proyek, dan foto bersama.',
        ],
    ];

    $pembicara = [
        [
            'nama' => 'Ardiansyah Pratama',
            'foto' => 'events/ardiansyah-pratama.png',
            'peran' => 'Lead Brand Designer di Studio Kroma',
            'desc' => '10+ tahun merancang identitas visual untuk brand global dan lokal.',
        ],
        [
            'nama' => 'Nadia Larasati',
            'foto' => 'events/nadia-larasati.png',
            'peran' => 'Senior Typography & Type Designer',
            'desc' => 'Spesialis tipografi eksploratif dan kurator pameran huruf Nusantara.',
        ],
        [
            'nama' => 'Bima Wicaksana',
            'foto' => 'events/bima-wicaksana.png',
            'peran' => 'Creative Director & Founder KDGJ',
            'desc' => 'Fasilitator portfolio review dan penggerak inisiatif desain kolaboratif.',
        ],
    ];

    $persiapan = [
        [
            'ikon' => 'laptop',
            'judul' => 'Laptop / Portofolio Fisik',
            'desc' => 'Bawa karya terbaikmu (digital atau cetak) untuk direview bareng.',
        ],
        [
            'ikon' => 'mail',
            'judul' => 'Konfirmasi E-Tiket',
            'desc' => 'E-tiket dikirim ke email setelah daftar, tunjukkan saat registrasi.',
        ],
    ];

    $judul = $event['judul'] ?? $event['title'];
    $bagian = explode(' • ', $event['waktu']);
    $tanggal = $bagian[0];
    $jam = $bagian[1] ?? '';

    $gratis = $event['harga'] === 0;
    $hargaTeks = $gratis
        ? 'Gratis (Rp 0)'
        : 'Rp ' . number_format($event['harga'], 0, ',', '.');

    $sisa = $kuota - $terdaftar;
    $persen = $kuota > 0 ? round($terdaftar / $kuota * 100) : 0;
    $daftarUrl = session('user.role') === 'peserta' 
    ? route('event.daftar', ['slug' => $slug])
    : route('login');

    // Kumpulan path SVG icon
    $ic = [
        'cal' => 'M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z',
        'pin' => 'M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z',
        'money' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
        'list' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01',
        'user' => 'M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.118a7.5 7.5 0 0115 0',
        'users' => 'M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-4.13a4 4 0 11-8 0 4 4 0 018 0zm6 0a3 3 0 11-6 0 3 3 0 016 0z',
        'check' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
        'laptop' => 'M9.75 17L9 20h6l-.75-3M3 13h18M5 5h14a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z',
        'mail' => 'M3 8l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z',
        'arrow' => 'M5 12h14m0 0l-6-6m6 6l-6 6',
        'back' => 'M10 19l-7-7m0 0l7-7m-7 7h18',
        'share' => 'M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z',
        'link' => 'M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1',
        'clock' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z',      
        'ticket' => 'M4 5h16v4a3 3 0 000 6v4H4v-4a3 3 0 000-6V5z M12 8v8',
        'align-left' => 'M4 6h16M4 10h16M4 14h16M4 18h16',
        'box' => 'M21 16V8a2 2 0 00-1-1.73l-7-4a2 2 0 00-2 0l-7 4A2 2 0 003 8v8a2 2 0 001 1.73l7 4a2 2 0 002 0l7-4A2 2 0 0021 16z M3.3 7l8.7 5 8.7-5 M12 22V12',
        'chat' => 'M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z',
    ];

    $icon = function ($n, $c = 'h-4 w-4') use ($ic) {
        if ($n === 'ticket') {
            return '<svg class="' . $c . '" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M4 5h16v4a3 3 0 000 6v4H4v-4a3 3 0 000-6V5z"/>
                <path stroke-linecap="round" stroke-dasharray="0.5 4"
                    stroke-width="3" d="M12 8v8"/>
            </svg>';
        }

        if (! isset($ic[$n])) {
            return '';
        }
        return '<svg class="' . $c . '" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="' . $ic[$n] . '"/>
        </svg>';
    };
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $judul }} - FOMO</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#FFE9EB] font-['Plus_Jakarta_Sans'] text-[#4A0510] antialiased">
    @if (session('user.role') === 'peserta')
        @include('partials.navbar-peserta')
    @else
        @include('partials.navbar-guest')
    @endif
    <main class="mx-auto w-full max-w-[1800px] px-6 pb-16 pt-4 md:px-[6%]">
        {{-- HERO --}}
        <section class="relative overflow-hidden rounded-3xl">
            <img
                src="{{ asset('images/' . $event['img']) }}"
                alt="{{ $judul }}"
                class="h-72 w-full bg-[#FBD5DD] object-cover md:h-[380px]"
            >
            {{-- GRADASI (bawah aja) --}}
            <div class="pointer-events-none absolute inset-x-0 bottom-0 h-3/5 bg-gradient-to-t from-[#75000F]/90 via-[#75000F]/40 to-transparent"></div>
            
            <div class="absolute inset-x-0 bottom-0 p-6 text-white md:p-8">
                <div class="flex flex-wrap gap-2 text-[11px] font-semibold">
                    <span class="rounded-full bg-[#FFD9E0] px-3 py-1 text-xs font-semibold text-[#75000F] shadow-sm">
                        {{ $event['kategori'] }}
                    </span>
                    @if ($gratis)
                        <span class="rounded-full bg-white px-3 py-1 text-xs font-semibold text-[#75000F] shadow-sm">
                            Gratis
                        </span>
                    @endif
                    <span class="rounded-full bg-white/20 px-3 py-1 backdrop-blur">
                        Tersisa {{ $sisa }} slot
                    </span>
                </div>
                <h1 class="mt-3 max-w-4xl text-[36px] font-semibold leading-[44px] tracking-[-0.72px] text-white">
                    {{ $judul }}
                </h1>
                <div class="mt-4 flex flex-wrap items-center gap-x-6 gap-y-1 text-xs text-[#FBD5DD]">
                    <span class="inline-flex items-center gap-1.5">
                        {!! $icon('cal', 'h-4 w-4') !!}
                        {{ $tanggal }}
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        {!! $icon('clock', 'h-4 w-4') !!}
                        {{ $jam }}
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        {!! $icon('pin', 'h-4 w-4') !!}
                        {{ $venue }}, Batam
                    </span>
                </div>
            </div>
        </section>

        <div class="mt-6 grid gap-6 lg:grid-cols-[minmax(0,1fr)_340px]">
            {{-- KOLOM UTAMA --}}
            <div class="space-y-8 rounded-3xl bg-white p-6 shadow-sm md:p-8">
                {{-- Penyelenggara --}}
                <div class="flex items-center justify-between border-b border-[#FFE1E4]/60 pb-4">
                    <div class="flex items-center gap-3">
                        <span class="flex h-11 w-11 items-center justify-center rounded-full bg-[#FFE4E6] text-xs font-bold text-[#75000F]">
                            {{ $host['inisial'] }}
                        </span>
                        <div>
                            <p class="text-[11px] text-[#9B2C4A]">Penyelenggara Acara</p>
                            <p class="flex items-center gap-1 text-sm font-bold text-[#4A0510]">
                                {{ $penyelenggara }}
                                <span class="text-[#75000F]">
                                    {!! $icon('check', 'h-4 w-4') !!}
                                </span>
                            </p>
                        </div>
                    </div>
                    <span class="rounded-full bg-[#FFE9EB] px-3.5 py-1 text-xs font-medium text-[#75000F]">
                        Kolektif Kreatif
                    </span>
                </div>

                {{-- Informasi acara --}}
                <div class="grid grid-cols-1 gap-3 rounded-xl bg-[#FFF0F1] p-3 sm:grid-cols-3">
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#FFE1E4] text-[#75000F]">
                            {!! $icon('cal', 'h-4 w-4') !!}
                        </span>
                        <div class="min-w-0">
                            <p class="text-[11px] text-[#9B2C4A]">Hari & Tanggal</p>
                            <p class="text-xs font-bold text-[#4A0510]">4 Oktober 2025</p>
                            <p class="text-[11px] text-[#9B2C4A]">15:00 - 18:00 WIB</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#FFE1E4] text-[#75000F]">
                            {!! $icon('pin', 'h-4 w-4') !!}
                        </span>
                        <div class="min-w-0">
                            <p class="text-[11px] text-[#9B2C4A]">Lokasi Pertemuan</p>
                            <p class="truncate text-xs font-bold text-[#4A0510]">Kroma Creative Hub</p>
                            <p class="truncate text-[11px] text-[#9B2C4A]">Panglima Polim, Batam</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#FFE1E4] text-[#75000F]">
                            {!! $icon('ticket', 'h-4 w-4') !!}
                        </span>
                        <div class="min-w-0">
                            <p class="text-[11px] text-[#9B2C4A]">Akses Masuk</p>
                            <p class="text-xs font-bold text-[#4A0510]">100% Gratis</p>
                            <p class="text-[11px] text-[#9B2C4A]">Terbuka Untuk Umum</p>
                        </div>
                    </div>
                </div>

                {{-- Kuota --}}
                <div class="space-y-2 rounded-xl bg-[#FBDFE1] p-4">
                    <div class="flex items-center justify-between text-xs font-bold text-[#4A0510]">
                        <p class="flex items-center gap-1.5">
                            {!! $icon('users', 'h-4 w-4 text-[#75000F]') !!}
                            <span>
                                Sisa slot:
                                <span class="text-[#75000F]">{{ $sisa }} dari {{ $kuota }} peserta</span>
                            </span>
                        </p>
                        <p class="text-[11px] font-medium text-[#75000F]">
                            ● Cepat daftar sebelum kuota habis!
                        </p>
                    </div>
                    <div class="h-2.5 w-full overflow-hidden rounded-full bg-white">
                        <div class="h-full rounded-full bg-[#75000F]" style="width: {{ $persen }}%"></div>
                    </div>
                    <div class="flex items-center justify-between text-[11px] text-[#9B2C4A]">
                        <span>{{ $terdaftar }} Telah Terdaftar</span>
                        <span class="font-bold text-[#75000F]">{{ $persen }}% Terisi</span>
                    </div>
                </div>

                {{-- Tentang --}}
                <section class="space-y-3">
                    <h2 class="flex items-center gap-2 text-lg font-bold text-[#75000F]">
                        {!! $icon('align-left', 'h-5 w-5') !!}
                        Tentang Acara Ini
                    </h2>
                    <div class="space-y-3 text-sm leading-relaxed text-[#75000F]/90">
                        @foreach ($tentang as $p)
                            <p>{{ $p }}</p>
                        @endforeach
                    </div>
                </section>

                {{-- Rundown --}}
                <section class="space-y-4">
                    <h2 class="flex items-center gap-2 text-lg font-bold text-[#75000F]">
                        {!! $icon('list', 'h-5 w-5') !!}
                        Rundown Agenda Acara
                    </h2>
                    <div class="mt-3 space-y-3">
                        @foreach ($agenda as $a)
                            <div class="flex gap-4 rounded-xl bg-[#FFF0F1] p-4">
                                <p class="w-32 shrink-0 text-xs font-bold text-[#75000F]">
                                    {{ $a['jam'] }}
                                </p>
                                <div>
                                    <p class="text-sm font-bold text-[#4A0510]">
                                        {{ $a['judul'] }}
                                    </p>
                                    <p class="mt-0.5 text-xs leading-relaxed text-[#9B2C4A]">
                                        {{ $a['desc'] }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>

                {{-- Pembicara --}}
                <section class="space-y-4">
                    <h2 class="flex items-center gap-2 text-lg font-bold text-[#75000F]">
                        {!! $icon('users', 'h-5 w-5') !!}
                        Pembicara &amp; Mentor
                    </h2>
                    <div class="mt-3 grid gap-4 sm:grid-cols-3">
                        @foreach ($pembicara as $s)
                            <div class="rounded-xl border border-[#FFE1E4]/60 bg-[#FFF0F1] p-4 text-center">
                                <img
                                    src="{{ asset('images/' . $s['foto']) }}"
                                    alt="{{ $s['nama'] }}"
                                    class="mx-auto h-16 w-16 rounded-full object-cover shadow-sm"
                                >
                                <p class="mt-3 text-sm font-bold text-[#4A0510]">
                                    {{ $s['nama'] }}
                                </p>
                                <p class="mt-0.5 text-[11px] font-semibold text-[#9B2C4A]">
                                    {{ $s['peran'] }}
                                </p>
                                <p class="mt-3 text-[11px] leading-relaxed text-[#9B2C4A]">
                                    {{ $s['desc'] }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                </section>

                {{-- Persiapan --}}
                <section class="space-y-4 border-b border-[#FFE1E4]/60 pb-6">
                    <h2 class="flex items-center gap-2 text-lg font-bold text-[#75000F]">
                        {!! $icon('box', 'h-5 w-5') !!}
                        Hal yang Perlu Disiapkan
                    </h2>
                    <div class="grid gap-4 sm:grid-cols-2">
                        @foreach ($persiapan as $p)
                            <div class="flex items-start gap-3 rounded-xl border border-[#FFE1E4]/60 bg-[#FFF0F1] p-4">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-white text-[#75000F] shadow-sm">
                                    {!! $icon($p['ikon'], 'h-5 w-5') !!}
                                </span>
                                <div>
                                    <p class="text-xs font-bold text-[#4A0510]">
                                        {{ $p['judul'] }}
                                    </p>
                                    <p class="mt-1 text-[11px] leading-relaxed text-[#9B2C4A]">
                                        {{ $p['desc'] }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>

                {{-- Biaya + tombol daftar --}}
                <section class="space-y-4">
                    <div class="flex items-end justify-between">
                        <div>
                            <p class="text-xs text-[#9B2C4A]">Biaya Pendaftaran</p>
                            <p class="text-2xl font-black text-[#4A0510]">{{ $hargaTeks }}</p>
                        </div>
                        <p class="text-xs font-medium text-[#9B2C4A]">Pendaftaran ditutup {{ $tutup }}</p>
                    </div>
                    <a
                        href="{{ $daftarUrl }}"
                        class="flex w-full items-center justify-center gap-2 rounded-xl bg-[#75000F] py-3.5 text-sm font-bold text-white shadow-lg transition hover:bg-[#5a000b]"
                    >
                        Daftar Sekarang <span class="text-lg">→</span>
                    </a>

                    <div class="text-center text-[11px] leading-relaxed text-[#9B2C4A]">
                        <p>Tiket instan akan dikirimkan ke profil FOMO dan alamat email kamu.</p>
                        <p class="font-semibold text-[#75000F]">Kode registrasi dikirim ke email setelah pendaftaran berhasil.</p>
                    </div>
                </section>

                {{-- Peserta --}}
                <section class="space-y-3">
                    <h2 class="flex items-center gap-2 text-lg font-bold text-[#75000F]">
                        {!! $icon('users', 'h-5 w-5') !!}
                        Peserta yang Akan Hadir
                    </h2>
                    <div class="flex items-center gap-3 rounded-xl bg-[#FFF0F1] p-4 text-xs font-semibold text-[#4A0510]">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#FFE1E4] text-[#75000F]">
                            {!! $icon('users', 'h-4 w-4') !!}
                        </span>
                        <span>{{ $terdaftar }} peserta sudah mendaftar</span>
                    </div>
                </section>
            </div>

            {{-- SIDEBAR --}}
            <aside class="space-y-5 lg:sticky lg:top-6 lg:self-start">
                {{-- Peta lokasi --}}
                <section class="rounded-2xl bg-white p-5 shadow-sm">
                    <p class="text-[10px] font-bold tracking-widest text-[#9B2C4A]">
                        PETA LOKASI
                    </p>
                    <div class="mt-3 flex h-36 items-center justify-center rounded-xl bg-[#F6BBCF]/60">
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-white px-3 py-1.5 text-[11px] font-semibold text-[#75000F] shadow">
                            {!! $icon('pin', 'h-3.5 w-3.5') !!}
                            {{ $venue }}
                        </span>
                    </div>
                    <p class="mt-3 text-sm font-bold">{{ $venue }}</p>
                    <p class="text-xs text-[#9B2C4A]">{{ $alamat }}</p>
                    <a
                        href="https://www.google.com/maps/search/?api=1&query={{ urlencode($venue . ' ' . $alamat) }}"
                        target="_blank"
                        rel="noopener"
                        class="mt-4 flex items-center justify-center gap-2 rounded-full border border-[#FBD5DD] py-2 text-xs font-semibold text-[#75000F] transition hover:bg-[#FFE4E6]"
                    >
                        {!! $icon('pin', 'h-3.5 w-3.5') !!}
                        Buka di Google Maps
                    </a>
                </section>

                {{-- Bagikan acara --}}
                <section class="space-y-3 rounded-2xl bg-white p-5 shadow-sm">
                    <p class="text-[10px] font-bold tracking-widest text-[#9B2C4A]">
                        BAGIKAN ACARA
                    </p>
                    <p class="text-xs leading-relaxed text-[#9B2C4A]">
                        Ajak teman seprofesi atau teman satu kampus untuk hadir bersama!
                    </p>
                    <div class="grid grid-cols-2 gap-2">
                        <a
                            href="https://wa.me/?text={{ urlencode($judul . ' - ' . url()->current()) }}"
                            target="_blank"
                            rel="noopener"
                            class="flex items-center justify-center gap-1.5 rounded-xl bg-[#FFF0F1] py-2.5 text-xs font-semibold text-[#75000F] transition hover:bg-[#FFE4E6]"
                        >
                            {!! $icon('chat', 'h-4 w-4') !!}
                            WhatsApp
                        </a>
                        <button
                            type="button"
                            id="salin"
                            class="flex items-center justify-center gap-1.5 rounded-xl bg-[#FFF0F1] py-2.5 text-xs font-semibold text-[#75000F] transition hover:bg-[#FFE4E6]"
                        >
                            {!! $icon('link', 'h-4 w-4') !!}
                            <span id="salinTeks">Salin Tautan</span>
                        </button>
                    </div>
                </section>
            </aside>
        </div>
    </main>

    {{-- FOOTER (Disamakan dengan Figma) --}}
    <footer class="bg-[#75000F] text-white">
        <div class="mx-auto flex w-full max-w-[1800px] flex-col gap-8 px-6 pt-10 md:flex-row md:justify-between md:px-[6%]">
            <div>
                <img
                    src="{{ asset('images/logo-fomo.png') }}"
                    alt="FOMO"
                    class="h-6 w-auto brightness-0 invert"
                >
                <p class="mt-2 text-xs text-[#FBD5DD]">
                    Platform Event Komunitas
                </p>
            </div>
            <div class="flex gap-16 text-xs">
                <div>
                    <p class="font-bold tracking-widest">NAVIGASI</p>
                    <ul class="mt-3 space-y-2 text-[#FBD5DD]">
                        <li>
                            <a href="{{ route('home') }}" class="hover:text-white">
                                Beranda
                            </a>
                        </li>
                        <li>
                            <a href="#" class="hover:text-white">
                                Tentang Kami
                            </a>
                        </li>
                    </ul>
                </div>
                <div>
                    <p class="font-bold tracking-widest">LEGAL</p>
                    <ul class="mt-3 space-y-2 text-[#FBD5DD]">
                        <li>
                            <a href="#" class="hover:text-white">
                                Syarat &amp; Ketentuan
                            </a>
                        </li>
                        <li>
                            <a href="#" class="hover:text-white">
                                Kebijakan Privasi
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <p class="mx-auto w-full max-w-[1800px] px-6 py-8 text-xs text-[#FBD5DD] md:px-[6%]">
            © 2026 FOMO. Hak cipta dilindungi.
        </p>
    </footer>

    {{-- SCRIPT SALIN TAUTAN --}}
    <script>
        const tombolSalin = document.getElementById('salin');
        const teksSalin = document.getElementById('salinTeks');

        if (tombolSalin && teksSalin) {
            tombolSalin.addEventListener('click', async () => {
                try {
                    await navigator.clipboard.writeText(location.href);
                    teksSalin.textContent = 'Tersalin!';
                } catch (e) {
                    teksSalin.textContent = 'Gagal menyalin';
                }

                setTimeout(() => {
                    teksSalin.textContent = 'Salin Tautan';
                }, 1500);
            });
        }
    </script>
</body>
</html>