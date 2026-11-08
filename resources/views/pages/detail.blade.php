@php
    $judul = $event->title;

    // KATEGORI
    $badgeKategori = $event->categories->first()?->name ?? 'Lainnya';

    // GAMBAR ACARA
    $gambarAcara = $event->image;

    if ($gambarAcara && !preg_match('/^https?:\/\//i', $gambarAcara)) {
        $gambarAcara = Storage::url(
            str_contains($gambarAcara, '/')
                ? $gambarAcara
                : 'events/' . $gambarAcara
        );
    }

    $gratis = $event->ticket_type === 'gratis';
    $hargaTeks = $gratis
        ? 'Gratis (Rp 0)'
        : 'Rp ' . number_format($event->price, 0, ',', '.');

    $daftarUrl = session('user.role') === 'peserta'
        ? route('event.daftar', ['slug' => $slug])
        : route('login');

    /*
    |--------------------------------------------------------------------------
    | AKSES MELALUI NOTIFIKASI
    |--------------------------------------------------------------------------
    | Jika peserta membuka halaman ini dari tombol "Detail Acara" di halaman
    | notifikasi (?sumber=notifikasi), tampilkan kartu status pendaftaran
    | dan jangan sorot menu "Jelajah" di navbar.
    */
    

    $dariNotifikasi = request()->query('sumber') === 'notifikasi';

    // Kode tiket dari URL (?tiket=FOMO-XXXXXX). Hanya format yang valid yang diterima.
    $kodeDariUrl = strtoupper((string) request()->query('tiket', ''));
    $kodeTiket = preg_match('/^FOMO-[A-Z0-9]{6}$/', $kodeDariUrl)
        ? $kodeDariUrl
        : 'FOMO-7K3QX9';

    /*
    | Data tiket masih dummy. Untuk produksi, ambil dari database
    | berdasarkan $kodeTiket dan pastikan tiket itu milik peserta yang login.
    */
    $infoTiket = [
        'kode_tiket' => $kodeTiket,
        'status' => 'AKTIF',
        'kategori' => $gratis ? 'Tiket Reguler — 100% Gratis' : 'Tiket Reguler — ' . $hargaTeks,
    ];

    /*
    |--------------------------------------------------------------------------
    | STATUS PENDAFTARAN
    |--------------------------------------------------------------------------
    | Controller sebaiknya mengirimkan $sudahDaftar berdasarkan database.
    | Jika datang dari notifikasi, peserta dianggap sudah terdaftar.
    */

    $sudahDaftar = ($sudahDaftar ?? false) || $dariNotifikasi;

    /*
    |--------------------------------------------------------------------------
    | URL
    |--------------------------------------------------------------------------
    */

    $mapsUrl = 'https://www.google.com/maps/search/?api=1&query='
        . urlencode($event->location_detail ?? '');

    $waUrl = 'https://wa.me/?text=' . urlencode(
        'Yuk hadiri ' . $judul . ' di FOMO! ' . url()->current()
    );

    /*
    |--------------------------------------------------------------------------
    | IKON SVG
    |--------------------------------------------------------------------------
    */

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
        'ticket' => 'M4 5h16v4a3 3 0 000 6v4H4v-4a3 3 0 000-6V5z',
        'align-left' => 'M4 6h16M4 10h16M4 14h16M4 18h16',
        'box' => 'M21 16V8a2 2 0 00-1-1.73l-7-4a2 2 0 00-2 0l-7 4A2 2 0 003 8v8a2 2 0 001 1.73l7 4a2 2 0 002 0l7-4a2 2 0 001-1.73zM3.3 7l8.7 5 8.7-5M12 22V12',
        'chat' => 'M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z',
    ];

    $icon = function ($n, $c = 'h-4 w-4') use ($ic) {
        if (!isset($ic[$n])) {
            return '';
        }

        $path = $ic[$n];

        if ($n === 'ticket') {
            return '<svg class="' . $c . '" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="' . $path . '"/>
                <path stroke-linecap="round" stroke-dasharray="0.5 4" stroke-width="3" d="M12 8v8"/>
            </svg>';
        }

        return '<svg class="' . $c . '" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="' . $path . '"/></svg>';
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

    {{-- NAVBAR --}}
    {{--
        $menuAktif memberi tahu navbar menu mana yang disorot.
        Dari notifikasi  -> 'notifikasi' (menu Jelajah TIDAK aktif)
        Dari jelajah     -> 'jelajah'
        Pastikan partials/navbar-peserta.blade.php memakai variabel ini
        (lihat catatan di bawah jawaban).
    --}}
    @if (session('user.role') === 'peserta')
        @include('partials.navbar-peserta', [
            'menuAktif' => $dariNotifikasi ? 'notifikasi' : 'jelajah',
        ])
    @else
        @include('partials.navbar-guest')
    @endif

    <main class="mx-auto w-full max-w-[1800px] px-4 pb-16 pt-4 sm:px-6 md:px-[6%]">

        {{-- HERO --}}
        <section class="relative overflow-hidden rounded-3xl">
            <img
                src="{{ $gambarAcara ?: asset('images/logo-fomo.png') }}"
                alt="{{ $judul }}"
                class="h-72 w-full bg-[#FBD5DD] object-cover md:h-[380px]"
                onerror="this.onerror=null;this.src='{{ asset('images/logo-fomo.png') }}';"
            >

            <div class="pointer-events-none absolute inset-x-0 bottom-0 h-3/5 bg-gradient-to-t from-[#75000F]/90 via-[#75000F]/40 to-transparent"></div>

            <div class="absolute inset-x-0 bottom-0 p-5 text-white sm:p-6 md:p-8">
                <div class="flex flex-wrap gap-2 text-[11px] font-semibold">
                    <span class="rounded-full bg-[#FFD9E0] px-3 py-1 text-xs text-[#75000F] shadow-sm">
                        {{ $badgeKategori }}
                    </span>

                    @if ($gratis)
                        <span class="rounded-full bg-white px-3 py-1 text-xs text-[#75000F] shadow-sm">
                            Gratis
                        </span>
                    @endif

                    <span class="rounded-full bg-white/20 px-3 py-1 backdrop-blur">
                        Tersisa {{ $sisa_slot }} slot
                    </span>
                </div>

                <h1 class="mt-3 max-w-4xl text-2xl font-bold leading-tight tracking-tight text-white sm:text-3xl md:text-[36px] md:leading-[44px]">
                    {{ $judul }}
                </h1>

                <div class="mt-4 flex flex-wrap items-center gap-x-6 gap-y-2 text-xs text-[#FBD5DD]">
                    <span class="inline-flex items-center gap-1.5">
                        {!! $icon('cal') !!}
                        {{ $event->start_at->translatedFormat('l, d F Y') }}
                    </span>

                    <span class="inline-flex items-center gap-1.5">
                        {!! $icon('clock') !!}
                        {{ $event->start_at->format('H:i') }} WIB
                    </span>

                    <span class="inline-flex items-center gap-1.5">
                        {!! $icon('pin') !!}
                        {{ $event->location_detail }}
                    </span>
                </div>
            </div>
        </section>

        {{-- KONTEN DAN SIDEBAR --}}
        <div class="mt-6 grid grid-cols-1 items-start gap-6 lg:grid-cols-[minmax(0,1fr)_340px]">

            {{-- KOLOM UTAMA --}}
            <div class="min-w-0 space-y-8 rounded-3xl bg-white p-4 shadow-sm sm:p-6 md:p-8">

                {{-- PENYELENGGARA --}}
                <section class="flex items-center justify-between gap-3 border-b border-[#FFE1E4]/60 pb-4">
                                        <div class="flex min-w-0 items-center gap-3">
                        {{-- Cek apakah user punya foto profil --}}
                        @if ($event->organizer->avatar)
                            {{-- Hapus 'avatars/' agar tidak dobel folder --}}
                            <img
                                src="{{ asset('storage/' . $event->organizer->avatar) }}"
                                alt=""
                                class="h-11 w-11 shrink-0 rounded-full object-cover shadow-sm"
                            >
                        @else
                            {{-- Kalau nggak ada foto, tampilin inisial dari nama komunitas --}}
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#FFE4E6] text-xs font-bold text-[#75000F]">
                                {{ strtoupper(substr($event->organizer->organizerProfile->organization_name ?? $event->organizer->name ?? 'OR', 0, 2)) }}
                            </span>
                        @endif

                        <div class="min-w-0">
                            <p class="text-[11px] text-[#9B2C4A]">Penyelenggara Acara</p>

                            <p class="flex flex-wrap items-center gap-1 text-sm font-bold text-[#4A0510]">
                                {{ $event->organizer->organizerProfile->organization_name ?? $event->organizer->name ?? 'Organizer FOMO' }}
                                <span class="text-[#75000F]">{!! $icon('check') !!}</span>
                            </p>
                        </div>
                    </div>

                    <span class="shrink-0 rounded-full bg-[#FFE9EB] px-3 py-1 text-xs font-medium text-[#75000F]">
                        Terverifikasi
                    </span>
                </section>

                {{-- INFORMASI ACARA --}}
                <section class="grid grid-cols-1 gap-3 rounded-xl bg-[#FFF0F1] p-3 sm:grid-cols-3">
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#FFE1E4] text-[#75000F]">
                            {!! $icon('cal') !!}
                        </span>

                        <div class="min-w-0">
                            <p class="text-[11px] text-[#9B2C4A]">Hari &amp; Tanggal</p>
                            <p class="text-xs font-bold text-[#4A0510]">
                                {{ $event->start_at->translatedFormat('d F Y') }}
                            </p>
                            <p class="text-[11px] text-[#9B2C4A]">
                                {{ $event->start_at->format('H:i') }} WIB
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#FFE1E4] text-[#75000F]">
                            {!! $icon('pin') !!}
                        </span>

                        <div class="min-w-0">
                            <p class="text-[11px] text-[#9B2C4A]">Lokasi Pertemuan</p>
                            <p class="truncate text-xs font-bold text-[#4A0510]">
                                {{ $event->location_detail }}
                            </p>
                            <p class="truncate text-[11px] text-[#9B2C4A]">Detail alamat acara</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#FFE1E4] text-[#75000F]">
                            {!! $icon('ticket') !!}
                        </span>

                        <div class="min-w-0">
                            <p class="text-[11px] text-[#9B2C4A]">Akses Masuk</p>
                            <p class="text-xs font-bold text-[#4A0510]">
                                {{ $gratis ? '100% Gratis' : 'Tiket Berbayar' }}
                            </p>
                            <p class="text-[11px] text-[#9B2C4A]">Terbuka untuk umum</p>
                        </div>
                    </div>
                </section>

                {{-- KUOTA --}}
                <section class="space-y-2 rounded-xl bg-[#FBDFE1] p-4">
                    <div class="flex flex-col gap-2 text-xs font-bold text-[#4A0510] sm:flex-row sm:items-center sm:justify-between">
                        <p class="flex items-center gap-1.5">
                            {!! $icon('users', 'h-4 w-4 text-[#75000F]') !!}
                            <span>
                                Sisa slot:
                                <span class="text-[#75000F]">{{ $sisa_slot }} dari {{ $kuota }} peserta</span>
                            </span>
                        </p>

                        <p class="text-[11px] font-medium text-[#75000F]">
                            ● Cepat daftar sebelum kuota habis!
                        </p>
                    </div>

                    <div class="h-2.5 w-full overflow-hidden rounded-full bg-white">
                        <div
                            class="h-full rounded-full bg-[#75000F]"
                            style="width: {{ max(0, min(100, $persentase)) }}%"
                        ></div>
                    </div>

                    <div class="flex items-center justify-between gap-2 text-[11px] text-[#9B2C4A]">
                        <span>{{ $terdaftar }} Telah Terdaftar</span>
                        <span class="font-bold text-[#75000F]">{{ $persentase }}% Terisi</span>
                    </div>
                </section>

                {{-- TENTANG ACARA --}}
                <section class="space-y-3">
                    <h2 class="flex items-center gap-2 text-lg font-bold text-[#75000F]">
                        {!! $icon('align-left', 'h-5 w-5') !!}
                        Tentang Acara Ini
                    </h2>

                    <div class="space-y-3 text-sm leading-relaxed text-[#75000F]/90">
                        <p>{{ $event->description }}</p>
                    </div>
                </section>

                {{-- RUNDOWN --}}
                <section class="space-y-4">
                    <h2 class="flex items-center gap-2 text-lg font-bold text-[#75000F]">
                        {!! $icon('list', 'h-5 w-5') !!}
                        Rundown Agenda Acara
                    </h2>

                    <div class="space-y-3">
                        @forelse ($event->agenda ?? [] as $a)
                            <div class="flex flex-col gap-2 rounded-xl bg-[#FFF0F1] p-4 sm:flex-row sm:gap-4">
                                <p class="shrink-0 text-xs font-bold text-[#75000F] sm:w-32">
                                    {{ $a['waktu'] ?? $a['jam'] ?? '-' }}
                                </p>

                                <div>
                                    <p class="text-sm font-bold text-[#4A0510]">
                                        {{ $a['judul'] ?? '' }}
                                    </p>

                                    <p class="mt-0.5 text-xs leading-relaxed text-[#9B2C4A]">
                                        {{ $a['deskripsi'] ?? $a['desc'] ?? '' }}
                                    </p>
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-[#9B2C4A]">Belum ada rundown agenda.</p>
                        @endforelse
                    </div>
                </section>

                {{-- PEMBICARA --}}
                <section class="space-y-4">
                    <h2 class="flex items-center gap-2 text-lg font-bold text-[#75000F]">
                        {!! $icon('users', 'h-5 w-5') !!}
                        Pembicara &amp; Mentor
                    </h2>

                    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                                                @forelse ($event->speakers ?? [] as $s)
                            <div class="rounded-xl border border-[#FFE1E4]/60 bg-[#FFF0F1] p-4 text-center">
                                
                                @if (!empty($s['foto']))
                                    <img
                                        src="{{ asset('storage/' . $s['foto']) }}"
                                        alt=""
                                        class="mx-auto h-16 w-16 rounded-full object-cover shadow-sm"
                                        onerror="this.onerror=null;this.src='{{ asset('images/logo-fomo.png') }}';"
                                    >
                                @else
                                    {{-- Ambil inisial dari 2 kata pertama (Misal: Rina Wijaya -> RW) --}}
                                    @php
                                        $namaPembicara = explode(' ', trim($s['nama'] ?? 'P'));
                                        if (count($namaPembicara) >= 2) {
                                            $inisialPembicara = strtoupper(substr($namaPembicara[0], 0, 1) . substr($namaPembicara[1], 0, 1));
                                        } else {
                                            $inisialPembicara = strtoupper(substr($s['nama'] ?? 'P', 0, 2));
                                        }
                                    @endphp
                                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-[#FFE4E6] text-lg font-bold text-[#75000F] shadow-sm">
                                        {{ $inisialPembicara }}
                                    </div>
                                @endif

                                <p class="mt-3 text-sm font-bold text-[#4A0510]">
                                    {{ $s['nama'] }}
                                </p>
                                <p class="mt-0.5 text-[11px] font-semibold text-[#9B2C4A]">
                                    {{ $s['jabatan'] ?? '' }}
                                </p>
                                <p class="mt-3 text-[11px] leading-relaxed text-[#9B2C4A]">
                                    {{ $s['bio'] ?? '' }}
                                </p>
                            </div>
                        @empty
                            <p class="col-span-full text-sm text-[#9B2C4A]">Belum ada data pembicara.</p>
                        @endforelse
                    </div>
                </section>
                
                {{-- PERSIAPAN --}}
                <section class="space-y-4 border-b border-[#FFE1E4]/60 pb-6">
                    <h2 class="flex items-center gap-2 text-lg font-bold text-[#75000F]">
                        {!! $icon('box', 'h-5 w-5') !!}
                        Hal yang Perlu Disiapkan
                    </h2>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="flex items-start gap-3 rounded-xl border border-[#FFE1E4]/60 bg-[#FFF0F1] p-4">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-white text-[#75000F] shadow-sm">
                                {!! $icon('laptop', 'h-5 w-5') !!}
                            </span>

                            <div>
                                <p class="text-xs font-bold text-[#4A0510]">Laptop / Portofolio Fisik</p>
                                <p class="mt-1 text-[11px] leading-relaxed text-[#9B2C4A]">
                                    Bawa karya terbaikmu, digital atau cetak, untuk direview bersama.
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3 rounded-xl border border-[#FFE1E4]/60 bg-[#FFF0F1] p-4">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-white text-[#75000F] shadow-sm">
                                {!! $icon('mail', 'h-5 w-5') !!}
                            </span>

                            <div>
                                <p class="text-xs font-bold text-[#4A0510]">Konfirmasi E-Tiket</p>
                                <p class="mt-1 text-[11px] leading-relaxed text-[#9B2C4A]">
                                    Tunjukkan e-tiket saat registrasi atau check-in acara.
                                </p>
                            </div>
                        </div>
                    </div>
                </section>

                {{-- STATUS PENDAFTARAN / BIAYA DAN PENDAFTARAN --}}
                @if ($dariNotifikasi)
                    {{-- KARTU STATUS (muncul jika masuk dari notifikasi) --}}
                    <section class="rounded-2xl border border-[#BFE8CB] bg-[#F1FBF4] px-4 py-4 sm:px-5">
                        <div class="flex items-start justify-between gap-3">
                            <h2 class="flex min-w-0 flex-wrap items-center gap-2 text-sm font-extrabold text-[#237744] sm:text-base">
                                {!! $icon('check', 'h-5 w-5 shrink-0') !!}
                                <span>Kamu Sudah Terdaftar di Acara Ini</span>
                                <svg class="h-3.5 w-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                            </h2>

                            <span class="shrink-0 rounded-full border border-[#BFE8CB] bg-[#DDF5E5] px-2.5 py-1 text-[10px] font-bold tracking-wide text-[#237744]">
                                STATUS: {{ $infoTiket['status'] }}
                            </span>
                        </div>

                        <p class="mt-2 text-xs leading-relaxed text-[#2F6B45]">
                            E-tiket &amp; QR check-in sudah siap digunakan di hari-H saat registrasi ulang.
                        </p>

                        <div class="mt-3 grid grid-cols-1 gap-3 border-t border-[#CBEBD5] pt-3 sm:grid-cols-2">
                            <div>
                                <p class="text-[11px] text-[#6B7A70]">Kode E-Tiket FOMO</p>
                                <p class="mt-0.5 text-lg font-extrabold tracking-wide text-[#75000F]">
                                    #{{ $infoTiket['kode_tiket'] }}
                                </p>
                            </div>

                            <div>
                                <p class="text-[11px] text-[#6B7A70]">Kategori Tiket</p>
                                <p class="mt-0.5 text-xs font-bold text-[#4A0510]">
                                    {{ $infoTiket['kategori'] }}
                                </p>
                            </div>
                        </div>
                    </section>
                @else
                    <section class="space-y-4">
                        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                            <div>
                                <p class="text-xs text-[#9B2C4A]">Biaya Pendaftaran</p>
                                <p class="text-2xl font-black text-[#4A0510]">{{ $hargaTeks }}</p>
                            </div>

                            <p class="text-xs font-medium text-[#9B2C4A]">
                                Pastikan kuota masih tersedia.
                            </p>
                        </div>

                        @if ($sudahDaftar)
                            <button
                                type="button"
                                disabled
                                class="flex w-full cursor-not-allowed items-center justify-center gap-2 rounded-xl bg-gray-300 py-3.5 text-sm font-bold text-gray-500"
                            >
                                Sudah Terdaftar
                                {!! $icon('check') !!}
                            </button>
                        @elseif ((int) $sisa_slot <= 0)
                            <button
                                type="button"
                                disabled
                                class="flex w-full cursor-not-allowed items-center justify-center rounded-xl bg-gray-300 py-3.5 text-sm font-bold text-gray-500"
                            >
                                Kuota Penuh
                            </button>
                        @else
                            <a
                                href="{{ $daftarUrl }}"
                                class="flex w-full items-center justify-center gap-2 rounded-xl bg-[#75000F] py-3.5 text-sm font-bold text-white shadow-lg transition hover:bg-[#5a000b]"
                            >
                                Daftar Sekarang <span class="text-lg">→</span>
                            </a>
                        @endif

                        <div class="text-center text-[11px] leading-relaxed text-[#9B2C4A]">
                            <p>E-tiket dapat diakses setelah pendaftaran berhasil.</p>
                            <p class="font-semibold text-[#75000F]">
                                Simpan kode registrasi untuk keperluan check-in.
                            </p>
                        </div>
                    </section>
                @endif

                {{-- PESERTA --}}
                <section class="space-y-3">
                    <h2 class="flex items-center gap-2 text-lg font-bold text-[#75000F]">
                        {!! $icon('users', 'h-5 w-5') !!}
                        Peserta yang Akan Hadir
                    </h2>

                    <div class="flex items-center gap-3 rounded-xl bg-[#FFF0F1] p-4 text-xs font-semibold text-[#4A0510]">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#FFE1E4] text-[#75000F]">
                            {!! $icon('users') !!}
                        </span>

                        <span>{{ $terdaftar }} peserta sudah mendaftar</span>
                    </div>
                </section>
            </div>

            {{-- SIDEBAR --}}
            <aside class="space-y-5 lg:sticky lg:top-6">

                {{-- PETA LOKASI --}}
                <section class="rounded-2xl bg-white p-5 shadow-sm">
                    <p class="text-[10px] font-bold tracking-widest text-[#9B2C4A]">
                        PETA LOKASI
                    </p>

                    <div class="mt-3 flex h-36 items-center justify-center rounded-xl bg-[#F6BBCF]/60 p-3">
                        <span class="inline-flex max-w-full items-center gap-1.5 rounded-full bg-white px-3 py-1.5 text-[11px] font-semibold text-[#75000F] shadow">
                            {!! $icon('pin', 'h-3.5 w-3.5 shrink-0') !!}
                            <span class="truncate">{{ $event->location_detail }}</span>
                        </span>
                    </div>

                    <p class="mt-3 text-sm font-bold">{{ $event->location_detail }}</p>

                    <a
                        href="{{ $mapsUrl }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="mt-4 flex items-center justify-center gap-2 rounded-full border border-[#FBD5DD] py-2 text-xs font-semibold text-[#75000F] transition hover:bg-[#FFE4E6]"
                    >
                        {!! $icon('pin', 'h-3.5 w-3.5') !!}
                        Buka di Google Maps
                    </a>
                </section>

                {{-- BAGIKAN ACARA --}}
                <section class="space-y-3 rounded-2xl bg-white p-5 shadow-sm">
                    <p class="text-[10px] font-bold tracking-widest text-[#9B2C4A]">
                        BAGIKAN ACARA
                    </p>

                    <p class="text-xs leading-relaxed text-[#9B2C4A]">
                        Ajak teman seprofesi atau teman satu kampus untuk hadir bersama!
                    </p>

                    <div class="grid grid-cols-2 gap-2">
                        <a
                            href="{{ $waUrl }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="flex items-center justify-center gap-1.5 rounded-xl bg-[#FFF0F1] py-2.5 text-xs font-semibold text-[#75000F] transition hover:bg-[#FFE4E6]"
                        >
                            {!! $icon('chat') !!}
                            WhatsApp
                        </a>

                        <button
                            type="button"
                            id="salin"
                            class="flex items-center justify-center gap-1.5 rounded-xl bg-[#FFF0F1] py-2.5 text-xs font-semibold text-[#75000F] transition hover:bg-[#FFE4E6]"
                        >
                            {!! $icon('link') !!}
                            <span id="salinTeks">Salin Tautan</span>
                        </button>
                    </div>
                </section>
            </aside>
        </div>
    </main>

    {{-- FOOTER --}}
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

            <div class="flex flex-wrap gap-10 text-xs sm:gap-16">
                <div>
                    <p class="font-bold tracking-widest">NAVIGASI</p>
                    <ul class="mt-3 space-y-2 text-[#FBD5DD]">
                        <li><a href="{{ route('home') }}" class="hover:text-white">Beranda</a></li>
                        <li><a href="{{ route('jelajah') }}" class="hover:text-white">Jelajah Acara</a></li>
                        <li><a href="#" class="hover:text-white">Tentang Kami</a></li>
                    </ul>
                </div>

                <div>
                    <p class="font-bold tracking-widest">LEGAL</p>
                    <ul class="mt-3 space-y-2 text-[#FBD5DD]">
                        <li><a href="#" class="hover:text-white">Syarat &amp; Ketentuan</a></li>
                        <li><a href="#" class="hover:text-white">Kebijakan Privasi</a></li>
                    </ul>
                </div>
            </div>
        </div>

        <p class="mx-auto w-full max-w-[1800px] px-6 py-8 text-xs text-[#FBD5DD] md:px-[6%]">
            © {{ date('Y') }} FOMO. Hak cipta dilindungi.
        </p>
    </footer>

    {{-- SCRIPT SALIN TAUTAN DAN KODE TIKET --}}
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const tombolSalin = document.getElementById('salin');
            const teksSalin = document.getElementById('salinTeks');

            if (tombolSalin && teksSalin) {
                tombolSalin.addEventListener('click', async () => {
                    try {
                        await navigator.clipboard.writeText(window.location.href);
                        teksSalin.textContent = 'Tersalin!';
                    } catch (error) {
                        teksSalin.textContent = 'Gagal menyalin';
                    }

                    window.setTimeout(() => {
                        teksSalin.textContent = 'Salin Tautan';
                    }, 1500);
                });
            }
        });
    </script>
</body>
</html>