@php
    // 1. Ambil semua event milik penyelenggara ini
    $eventQuery = \App\Models\Event::where('organizer_id', auth()->id());
    
    // 2. Hitung Statistik
    $totalEventAktif = (clone $eventQuery)->where('status', 'published')->count();
    
    // Hitung total peserta terdaftar di semua event penyelenggara ini
    $eventIds = (clone $eventQuery)->pluck('id');
    $totalPeserta = \App\Models\Registration::whereIn('event_id', $eventIds)->count();
    
    // Hitung total pendapatan (hanya dari event berbayar)
    $totalPendapatan = \App\Models\Registration::whereIn('event_id', $eventIds)
        ->join('events', 'registrations.event_id', '=', 'events.id')
        ->where('events.ticket_type', 'berbayar')
        ->sum('events.price');

    $stats = [
        'aktif'      => $totalEventAktif,
        'peserta'    => $totalPeserta,
        'pendapatan' => $totalPendapatan,
        'hari_ini'   => 0, // Bisa dihitung nanti pakai whereDate('start_at', today())
        'baru'       => 0,
        'hadir'      => 0,
    ];

    // 3. Ambil Event Hari Ini (Opsional)
    $eventHariIni = (clone $eventQuery)->whereDate('start_at', \Carbon\Carbon::today())->first();
    $todayEvent = $eventHariIni ? [
        'title'    => $eventHariIni->title,
        'date'     => $eventHariIni->start_at->translatedFormat('l, d F Y') . ' • ' . $eventHariIni->start_at->format('H:i') . ' WIB',
        'location' => $eventHariIni->location_detail,
        'badge'    => 'Lokasi',
        'image'    => asset('storage/' . $eventHariIni->image),
        'terisi'   => \App\Models\Registration::where('event_id', $eventHariIni->id)->count(),
        'kuota'    => $eventHariIni->quota,
        'checkin'  => 0,
    ] : null; // Kalau nggak ada event hari ini, set null

        // 4. Ambil 2 Event Terbaru untuk "Kegiatan Kamu"
    $events = (clone $eventQuery)->orderBy('created_at', 'desc')->take(2)->get()->map(function($e) {
        
        // 1. Ambil data pendaftar yang statusnya 'terdaftar' atau 'hadir'
        $pendaftar = \App\Models\Registration::with('user')
            ->where('event_id', $e->id)
            ->whereIn('status', ['terdaftar', 'hadir'])
            ->get();

        // 2. Ambil 3 inisial pertama
        $avatarList = $pendaftar->take(3)->map(function($reg) {
            $nama = $reg->user->name ?? 'P';
            $kata = explode(' ', trim($nama));
            return strtoupper(substr($kata[0], 0, 1) . (isset($kata[1]) ? substr($kata[1], 0, 1) : ''));
        })->toArray();

        // 3. Hitung sisa pendaftar lainnya
        $lainnya = max(0, $pendaftar->count() - 3);

        return [
            'status'   => 'Published',
            'date'     => $e->start_at->translatedFormat('l, d M Y'),
            'title'    => $e->title,
            'terisi'   => $pendaftar->count(),
            'kuota'    => $e->quota,
            'image'    => asset('storage/' . $e->image),
            'avatars'  => $avatarList,
            'lainnya'  => $lainnya,
        ];
    })->toArray();

    // 5. Alat Host 
    $tools = [
        ['ikon' => 'baru',    'title' => 'Buat Kegiatan Baru',           'desc' => 'Lengkapi rincian agenda...', 'cta' => 'Mulai Buat Kegiatan', 'href' => route('penyelenggara.kegiatan-baru')],
        ['ikon' => 'qr',      'title' => 'Presensi Tiket',               'desc' => 'Validasi tiket digital peserta...', 'cta' => 'Buka Absen Web',      'href' => route('penyelenggara.peserta')],
        ['ikon' => 'peserta', 'title' => 'Kelola Peserta & Export Data', 'desc' => 'Unduh data CSV peserta...', 'cta' => 'Buka Daftar Peserta', 'href' => route('penyelenggara.peserta')],
    ];

    $persen = fn ($a, $b) => $b > 0 ? round($a / $b * 100) : 0;
    $namaHost = auth()->user()->name ?? 'Penyelenggara';
    $fallback = asset('images/logo-fomo.png');

    $ic = [
        'kalender' => 'M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z',
        'peserta'  => 'M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2M9 11a4 4 0 100-8 4 4 0 000 8zM23 21v-2a4 4 0 00-3-3.9M16 3.1a4 4 0 010 7.8',
        'dompet'   => 'M3 7a2 2 0 012-2h13a2 2 0 012 2v2M3 7v10a2 2 0 002 2h14a2 2 0 002-2v-2m0-6h-4a2 2 0 100 4h4V9z',
        'pin'      => 'M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z',
        'tiket'    => 'M4 5h16v4a3 3 0 000 6v4H4v-4a3 3 0 000-6V5z',
        'baru'     => 'M12 3v4M12 17v4M3 12h4M17 12h4M12 8l1.5 3.5L17 13l-3.5 1.5L12 18l-1.5-3.5L7 13l3.5-1.5L12 8z',
        'qr'       => 'M3 3h7v7H3V3zm11 0h7v7h-7V3zM3 14h7v7H3v-7zm11 3h3m1 0h3m-7 4h3m1-4v4',
        'cek'      => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
    ];

    $ikon = fn ($nama, $kelas = 'h-4 w-4', $tebal = '1.8') => isset($ic[$nama])
        ? '<svg class="' . $kelas . '" fill="none" stroke="currentColor" stroke-width="' . $tebal . '" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="' . $ic[$nama] . '"/></svg>'
        : '';
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FOMO - Dasbor Event Saya (Host)</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        @keyframes fadeUp    { from { opacity:0; transform:translateY(14px); } to { opacity:1; transform:translateY(0); } }
        @keyframes fadeIn    { from { opacity:0; }                            to { opacity:1; } }
        @keyframes popIn     { from { opacity:0; transform:scale(.94); }      to { opacity:1; transform:scale(1); } }
        @keyframes slideDown { from { opacity:0; transform:translateY(-8px); } to { opacity:1; transform:translateY(0); } }

        .anim-fade-up    { animation: fadeUp .55s cubic-bezier(.22,1,.36,1) both; }
        .anim-fade-in    { animation: fadeIn .35s ease both; }
        .anim-pop-in     { animation: popIn .35s cubic-bezier(.22,1,.36,1) both; }
        .anim-slide-down { animation: slideDown .22s cubic-bezier(.22,1,.36,1) both; }

        .stagger-1 { animation-delay: .05s; } .stagger-2 { animation-delay: .12s; }
        .stagger-3 { animation-delay: .19s; } .stagger-4 { animation-delay: .26s; }
        .stagger-5 { animation-delay: .33s; }

        .card-lift { transition: transform .25s cubic-bezier(.22,1,.36,1), box-shadow .25s ease; will-change: transform; }
        .card-lift:hover { transform: translateY(-3px); box-shadow: 0 10px 24px rgba(114,0,17,.10); }

        .btn-press { transition: transform .15s ease, background-color .2s ease; }
        .btn-press:active { transform: scale(.96); }

        .progress-fill { transition: width .8s cubic-bezier(.22,1,.36,1); }

        @media (prefers-reduced-motion: reduce) {
            .anim-fade-up, .anim-fade-in, .anim-pop-in, .anim-slide-down,
            .card-lift, .btn-press, .progress-fill {
                animation: none !important; transition: none !important;}}

        .membership-reveal {
            opacity: 0;
            transform: translateY(24px);
            transition: opacity .6s cubic-bezier(.22,1,.36,1), transform .6s cubic-bezier(.22,1,.36,1);
        }
        .membership-reveal.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        .membership-card {
            opacity: 0;
            transform: translateY(24px) scale(.97);
            transition: opacity .55s cubic-bezier(.22,1,.36,1), transform .55s cubic-bezier(.22,1,.36,1);
            transition-delay: var(--delay, 0ms);
        }
        .membership-reveal.is-visible .membership-card {
            opacity: 1;
            transform: translateY(0) scale(1);
        }

        @media (prefers-reduced-motion: reduce) {
            .membership-reveal,
            .membership-card {
                opacity: 1 !important;
                transform: none !important;
                transition: none !important;
            }
        }
    </style>
</head>

<body class="flex min-h-screen flex-col bg-[#FFE9EB] font-['Plus_Jakarta_Sans'] text-[#70020F] antialiased">
    @include('penyelenggara.navbar-penyelenggara', ['menuAktif' => 'beranda'])

    <main class="mx-auto w-full max-w-[1280px] flex-1 space-y-6 px-4 py-6 sm:space-y-8 sm:px-8 sm:py-8 lg:px-12">

        {{-- ALERT AKSES DIBATASI --}}
        @if (session('error'))
            <div class="mb-6 flex items-start gap-3 rounded-2xl bg-[#720011] p-4 text-white shadow-md sm:items-center">
                <svg class="h-5 w-5 shrink-0 opacity-90" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                <div>
                    <p class="text-xs font-bold tracking-wide">Akses Dibatasi</p>
                    <p class="mt-1 text-[11px] font-medium leading-relaxed text-white/80">{{ session('error') }}</p>
                </div>
            </div>
        @endif

        {{-- ===== 1. HERO SAPAAN ===== --}}
        <section class="flex flex-col gap-6 rounded-[20px] bg-white p-6 shadow-[0_1px_2px_rgba(0,0,0,0.05)] sm:flex-row sm:items-center sm:justify-between sm:p-8">
            <div class="w-full">
                <h1 class="text-[26px] font-extrabold leading-tight tracking-tight text-[#720011] sm:text-[32px]">
                    Halo, {{ auth()->user()->organizerProfile->organization_name ?? $namaHost }}!
                </h1>
                {{-- max-w-md dihapus diganti w-full agar teksnya penuh ke kanan --}}
                <p class="mt-2 w-full text-xs leading-relaxed text-[#720011]/70 sm:text-[13px]">
                    Kelola seluruh kegiatan komunitasmu dengan lebih mudah melalui FOMO. Pantau perkembangan pendaftaran peserta, lihat aktivitas kegiatan, kelola informasi acara, dan persiapkan pengalaman terbaik bagi setiap peserta.
                </p>
            </div>

            {{-- Tampilkan tombol HANYA kalau akun sudah diverifikasi --}}
            @if ((auth()->user()->organizerProfile->verification_status ?? 'pending') === 'terverifikasi')
                <a href="{{ route('penyelenggara.kegiatan-baru') }}"
                   class="inline-flex shrink-0 items-center justify-center gap-2 rounded-full bg-[#720011] px-6 py-3 text-xs font-semibold text-white shadow-sm transition hover:bg-[#5a000d]">
                    <span class="text-base leading-none">+</span> Buat Kegiatan Baru
                </a>
            @else
                {{-- Kalau belum diverifikasi, tampilkan badge pending --}}
                <span class="inline-flex shrink-0 items-center justify-center gap-2 rounded-full border border-[#720011]/10 bg-[#FFF0F1] px-6 py-3 text-xs font-semibold text-[#720011]">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Menunggu Verifikasi
                </span>
            @endif
        </section>
        
        {{-- STATISTIK --}}
        <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-5 lg:grid-cols-3">
            {{-- Card 1: Aktif + Kalender (Tambah relative z-10 & hapus card-lift agar tidak overridden) --}}
            <div class="anim-fade-up stagger-1 relative z-10 rounded-2xl bg-white shadow-[0_4px_4px_rgba(0,0,0,0.1)]">
                <div class="flex items-start justify-between p-5">
                    <div>
                        <p class="text-[11px] text-[#720011]/70">Kegiatan Berjalan / Aktif</p>
                        <p class="mt-2 text-[32px] font-extrabold leading-tight">{{ $stats['aktif'] }} Kegiatan</p>
                    </div>
                    <div class="relative">
                        <button type="button" id="tombolKalender" aria-label="Buka kalender" aria-expanded="false"
                                class="btn-press flex h-9 w-9 items-center justify-center rounded-full bg-[#FFE3E3] transition hover:bg-[#ffd3d3]">
                            {!! $ikon('kalender', 'h-4 w-4') !!}
                        </button>
                        
                        {{-- Panel Kalender (z-50) --}}
                        <div id="panelKalender"
                             class="anim-slide-down absolute right-0 top-11 z-50 hidden w-[264px] max-w-[calc(100vw-2rem)] rounded-2xl border border-[#720011]/10 bg-white p-4 shadow-xl">
                            <div class="flex items-center justify-between">
                                <button type="button" id="bulanPrev" aria-label="Bulan sebelumnya"
                                        class="btn-press flex h-7 w-7 items-center justify-center rounded-full text-lg leading-none hover:bg-[#FFE3E3]">‹</button>
                                <p id="judulBulan" class="text-xs font-bold"></p>
                                <button type="button" id="bulanNext" aria-label="Bulan berikutnya"
                                        class="btn-press flex h-7 w-7 items-center justify-center rounded-full text-lg leading-none hover:bg-[#FFE3E3]">›</button>
                            </div>
                            <div class="mt-3 grid grid-cols-7 text-center text-[10px] font-semibold text-[#720011]/60">
                                <span>Sen</span><span>Sel</span><span>Rab</span><span>Kam</span>
                                <span>Jum</span><span>Sab</span><span>Min</span>
                            </div>
                            <div id="gridTanggal" class="mt-1 grid grid-cols-7 place-items-center gap-y-1 text-[11px]"></div>
                        </div>
                    </div>
                </div>
                <div class="flex items-center gap-1.5 rounded-b-2xl bg-[#FFF8F7] px-5 py-2.5 text-[10px] text-[#720011]/80">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#720011]"></span>
                    {{ $stats['hari_ini'] }} kegiatan berlangsung hari ini
                </div>
            </div>

            {{-- Card 2: Peserta --}}
            <div class="anim-fade-up stagger-2 card-lift relative z-0 overflow-hidden rounded-2xl bg-white shadow-[0_4px_4px_rgba(0,0,0,0.1)]">
                <div class="flex items-start justify-between p-5">
                    <div>
                        <p class="text-[11px] text-[#720011]/70">Total Peserta Terdaftar</p>
                        <p class="mt-2 text-[32px] font-extrabold leading-tight">{{ $stats['peserta'] }} Orang</p>
                    </div>
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#FFE3E3]">
                        {!! $ikon('peserta', 'h-4 w-4') !!}
                    </span>
                </div>
                <div class="flex items-center justify-between bg-[#FFF8F7] px-5 py-2.5 text-[10px] text-[#720011]/80">
                    <span>+{{ $stats['baru'] }} pendaftar minggu ini</span>
                    <span class="rounded-full bg-[#FFE3E3] px-2 py-0.5 font-semibold">Hadir {{ $stats['hadir'] }}%</span>
                </div>
            </div>

            {{-- Card 3: Pendapatan --}}
            <div class="anim-fade-up stagger-3 card-lift relative z-0 overflow-hidden rounded-2xl bg-white shadow-[0_4px_4px_rgba(0,0,0,0.1)] sm:col-span-2 lg:col-span-1">
                <div class="flex items-start justify-between p-5">
                    <div class="min-w-0">
                        <p class="text-[11px] text-[#720011]/70">Total Pendapatan Tiket</p>
                        <p class="mt-2 truncate text-[32px] font-extrabold leading-tight">
                            Rp {{ number_format($stats['pendapatan'], 0, ',', '.') }}
                        </p>
                    </div>
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#FFE3E3]">
                        {!! $ikon('dompet', 'h-4 w-4') !!}
                    </span>
                </div>
                <div class="flex items-center justify-between bg-[#FFF8F7] px-5 py-2.5 text-[10px] text-[#720011]/80">
                    <span>Tersedia pencairan H+1</span>
                    <a href="#" class="font-semibold hover:underline">Rincian →</a>
                </div>
            </div>
        </section>
        
        {{-- KEGIATAN HARI INI --}}
        @if ($todayEvent)
        <section class="anim-fade-up stagger-3 card-lift relative z-0 flex flex-col gap-5 rounded-[20px] bg-white p-5 shadow-[0_1px_2px_rgba(0,0,0,0.05)] sm:flex-row sm:items-center sm:gap-8 sm:p-8">
            <div class="relative h-[160px] w-full shrink-0 overflow-hidden rounded-xl bg-[#FFE3E3] sm:h-[160px] sm:w-[160px]">
                <img src="{{ $todayEvent['image'] }}" alt="{{ $todayEvent['title'] }}"
                     class="h-full w-full object-cover transition-transform duration-500 hover:scale-105"
                     onerror="this.onerror=null;this.src='{{ $fallback }}';">
                <span class="absolute bottom-2 left-2 inline-flex items-center gap-1 rounded-full bg-black/55 px-2.5 py-1 text-[9px] font-medium text-white backdrop-blur">
                    {!! $ikon('pin', 'h-2.5 w-2.5', '2') !!}
                    {{ $todayEvent['badge'] }}
                </span>
            </div>

            <div class="min-w-0 flex-1">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-[#FFE3E3] px-2.5 py-1 text-[9px] font-semibold">
                    <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-[#720011]"></span>
                    Berlangsung Hari Ini
                </span>

                <h2 class="mt-2 text-xl font-extrabold leading-snug tracking-tight sm:text-2xl">{{ $todayEvent['title'] }}</h2>

                <div class="mt-2 flex flex-col gap-y-1.5 text-[11px] text-[#720011]/80 sm:flex-row sm:gap-x-5">
                    <span class="inline-flex items-center gap-1.5">
                        {!! $ikon('kalender', 'h-3.5 w-3.5') !!}
                        {{ $todayEvent['date'] }}
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        {!! $ikon('pin', 'h-3.5 w-3.5') !!}
                        {{ $todayEvent['location'] }}
                    </span>
                </div>

                <div class="mt-4 max-w-xl">
                    <div class="flex justify-between text-[10px] font-semibold">
                        <span>Progres Kehadiran Peserta</span>
                        <span>{{ $todayEvent['terisi'] }} / {{ $todayEvent['kuota'] }} Peserta</span>
                    </div>
                    <div class="mt-1.5 h-2 w-full overflow-hidden rounded-full bg-[#FFE3E3]">
                        <div class="progress-fill h-full rounded-full bg-[#720011]"
                             style="width: {{ $persen($todayEvent['terisi'], $todayEvent['kuota']) }}%"></div>
                    </div>
                </div>

                <button type="button" id="tombolCheckin"
                        class="btn-press mt-4 inline-flex items-center gap-2 rounded-full bg-[#720011] px-5 py-2.5 text-xs font-semibold text-white transition hover:bg-[#5a000d]">
                    {!! $ikon('cek', 'h-3.5 w-3.5') !!}
                    Kelola Absen & Check-in ({{ $todayEvent['checkin'] }} Peserta)
                </button>
            </div>
        </section>
        @endif

        {{-- KEGIATAN KAMU --}}
        <section class="anim-fade-up stagger-4 relative z-0">
            <div class="mb-3 flex items-end justify-between gap-4">
                <h2 class="text-xl font-extrabold tracking-tight sm:text-2xl">Kegiatan Kamu</h2>
                <a href="{{ route('penyelenggara.kegiatan') }}" class="text-[11px] font-semibold hover:underline">
                    Lihat Semua Kegiatan →
                </a>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:gap-5 lg:grid-cols-2">
                @forelse ($events as $event)
                    <article class="card-lift rounded-2xl bg-white p-4 shadow-[0_1px_2px_rgba(0,0,0,0.05)]">
                        <div class="flex gap-3">
                            <img src="{{ $event['image'] }}" alt=""
                                 class="h-12 w-12 shrink-0 rounded-lg bg-[#FFE3E3] object-cover"
                                 onerror="this.onerror=null;this.src='{{ $fallback }}';">
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2 text-[9px]">
                                    <span class="rounded-full bg-[#FFE3E3] px-2 py-0.5 font-semibold">{{ $event['status'] }}</span>
                                    <span class="text-[#720011]/70">{{ $event['date'] }}</span>
                                </div>
                                <h3 class="mt-1 truncate text-sm font-bold">{{ $event['title'] }}</h3>
                                <p class="mt-0.5 flex items-center gap-1.5 text-[10px] text-[#720011]/70">
                                    {!! $ikon('tiket', 'h-3 w-3') !!}
                                    {{ $event['terisi'] }} / {{ $event['kuota'] }} Terdaftar
                                    ({{ $persen($event['terisi'], $event['kuota']) }}% Kuota)
                                </p>
                            </div>
                        </div>

                        {{-- Bagian Bawah Card --}}
                        <div class="mt-4 flex items-center justify-between gap-2">
                            <div class="flex items-center">
                                {{-- Avatar Pendaftar --}}
                                @if (count($event['avatars']) > 0)
                                    @foreach ($event['avatars'] as $i => $inisial)
                                        <span class="{{ $i ? '-ml-2' : '' }} flex h-6 w-6 items-center justify-center rounded-full border-2 border-white bg-[#FFC9CE] text-[9px] font-bold">
                                            {{ $inisial }}
                                        </span>
                                    @endforeach
                                    
                                    @if ($event['lainnya'] > 0)
                                        <span class="ml-1.5 text-[9px] text-[#720011]/70">+{{ $event['lainnya'] }} lainnya</span>
                                    @endif
                                @else
                                    <span class="text-[9px] text-[#720011]/70">Belum ada pendaftar</span>
                                @endif
                            </div>
                            <a href="{{ route('penyelenggara.kegiatan') }}" class="text-[11px] font-bold hover:underline">
                                Kelola Kegiatan
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="col-span-2 rounded-2xl bg-white p-8 text-center text-sm text-[#9B2C4A] shadow-sm">
                        Kamu belum membuat kegiatan apa pun.
                    </div>
                @endforelse
            </div>
        </section>

        {{-- MEMBERSHIP PENYELENGGARA --}}
        <section id="section-membership" class="membership-reveal relative z-0">
            <div class="mb-4 flex items-end justify-between gap-4">
                <div>
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-[#FFE3E3] px-2.5 py-1 text-[9px] font-bold tracking-widest">
                        MEMBERSHIP
                    </span>
                    <h2 class="mt-2 text-xl font-extrabold tracking-tight sm:text-2xl">Upgrade Plan Penyelenggara</h2>
                    <p class="mt-1 text-[11px] text-[#720011]/65">Buka fitur premium untuk kelola kegiatan lebih powerful.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:gap-5 lg:grid-cols-2">

                {{-- CARD FREE --}}
                <div class="membership-card card-lift flex flex-col rounded-2xl bg-white p-5 shadow-[0_1px_3px_rgba(0,0,0,0.06)] sm:p-6" style="--delay: 0ms">
                    <div class="flex items-center justify-between">
                        <h3 class="text-base font-extrabold text-[#720011]">Free</h3>
                        <span class="rounded-full bg-[#FFF0F1] px-2.5 py-1 text-[9px] font-bold text-[#720011]/70">
                            Plan Aktif
                        </span>
                    </div>

                    <div class="mt-4">
                        <span class="text-3xl font-extrabold text-[#720011]">Rp 0</span>
                        <span class="text-[11px] text-[#720011]/60">/selamanya</span>
                    </div>

                    <ul class="mt-5 flex-1 space-y-2.5 text-[11px] text-[#720011]">
                        <li class="flex items-start gap-2">
                            <svg class="mt-0.5 h-3.5 w-3.5 shrink-0 text-[#720011]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            2 event aktif / bulan
                        </li>
                        <li class="flex items-start gap-2">
                            <svg class="mt-0.5 h-3.5 w-3.5 shrink-0 text-[#720011]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            Platform fee 5%
                        </li>
                        <li class="flex items-start gap-2">
                            <svg class="mt-0.5 h-3.5 w-3.5 shrink-0 text-[#720011]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            Branding FOMO Event
                        </li>
                        <li class="flex items-start gap-2 text-[#720011]/40">
                            <svg class="mt-0.5 h-3.5 w-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                            Unlimited event
                        </li>
                        <li class="flex items-start gap-2 text-[#720011]/40">
                            <svg class="mt-0.5 h-3.5 w-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                            Custom branding
                        </li>
                        <li class="flex items-start gap-2 text-[#720011]/40">
                            <svg class="mt-0.5 h-3.5 w-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                            Analytics & Reporting
                        </li>
                        <li class="flex items-start gap-2 text-[#720011]/40">
                            <svg class="mt-0.5 h-3.5 w-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                            Custom form pendaftaran
                        </li>
                        <li class="flex items-start gap-2 text-[#720011]/40">
                            <svg class="mt-0.5 h-3.5 w-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                            Email blast ke follower
                        </li>
                        <li class="flex items-start gap-2 text-[#720011]/40">
                            <svg class="mt-0.5 h-3.5 w-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                            Featured listing (2x/bulan)
                        </li>
                        <li class="flex items-start gap-2">
                            <svg class="mt-0.5 h-3.5 w-3.5 shrink-0 text-[#720011]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            Payout H+7
                        </li>
                        <li class="flex items-start gap-2 text-[#720011]/40">
                            <svg class="mt-0.5 h-3.5 w-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                            Support prioritas
                        </li>
                    </ul>

                    <button disabled
                            class="btn-press mt-5 w-full cursor-not-allowed rounded-full border border-[#FFE3E3] px-5 py-2.5 text-[11px] font-semibold text-[#720011]/50">
                        Plan Aktif
                    </button>
                </div>

                {{-- CARD PRO --}}
                <div class="membership-card relative flex flex-col rounded-2xl bg-[#720011] p-5 text-white shadow-lg shadow-[#720011]/20 sm:p-6" style="--delay: 120ms">
                    <span class="absolute -top-3 left-1/2 -translate-x-1/2 rounded-full bg-[#FFE3E3] px-3 py-1 text-[9px] font-bold text-[#720011] shadow">
                        ⭐ PALING POPULER
                    </span>

                    <div class="flex items-center justify-between">
                        <h3 class="text-base font-extrabold">Pro</h3>
                    </div>

                    <div class="mt-4">
                        <span class="text-3xl font-extrabold">Rp 199.000</span>
                        <span class="text-[11px] text-[#FBD5DD]">/bulan</span>
                    </div>

                    <ul class="mt-5 flex-1 space-y-2.5 text-[11px] text-[#FBD5DD]">
                        <li class="flex items-start gap-2">
                            <svg class="mt-0.5 h-3.5 w-3.5 shrink-0 text-[#FFE3E3]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            Semua fitur Free
                        </li>
                        <li class="flex items-start gap-2">
                            <svg class="mt-0.5 h-3.5 w-3.5 shrink-0 text-[#FFE3E3]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            Unlimited event
                        </li>
                        <li class="flex items-start gap-2">
                            <svg class="mt-0.5 h-3.5 w-3.5 shrink-0 text-[#FFE3E3]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            Platform fee 2% (hemat 3%)
                        </li>
                        <li class="flex items-start gap-2">
                            <svg class="mt-0.5 h-3.5 w-3.5 shrink-0 text-[#FFE3E3]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            Custom branding
                        </li>
                        <li class="flex items-start gap-2">
                            <svg class="mt-0.5 h-3.5 w-3.5 shrink-0 text-[#FFE3E3]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            Analytics & Reporting
                        </li>
                        <li class="flex items-start gap-2">
                            <svg class="mt-0.5 h-3.5 w-3.5 shrink-0 text-[#FFE3E3]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            Custom form pendaftaran
                        </li>
                        <li class="flex items-start gap-2">
                            <svg class="mt-0.5 h-3.5 w-3.5 shrink-0 text-[#FFE3E3]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            Email blast ke follower (5x/bln)
                        </li>
                        <li class="flex items-start gap-2">
                            <svg class="mt-0.5 h-3.5 w-3.5 shrink-0 text-[#FFE3E3]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            Featured listing (2x/bulan)
                        </li>
                        <li class="flex items-start gap-2">
                            <svg class="mt-0.5 h-3.5 w-3.5 shrink-0 text-[#FFE3E3]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            Payout H+3
                        </li>
                        <li class="flex items-start gap-2">
                            <svg class="mt-0.5 h-3.5 w-3.5 shrink-0 text-[#FFE3E3]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            Support prioritas
                        </li>
                    </ul>

                    <button type="button"
                            class="btn-press mt-5 w-full rounded-full bg-white px-5 py-2.5 text-[11px] font-semibold text-[#720011] transition hover:bg-[#FFE3E3]">
                        Upgrade ke Pro
                    </button>
                </div>
            </div>
        </section>
               {{-- PINTASAN ALAT HOST --}}
        <section class="anim-fade-up stagger-5 relative z-0">
            <div class="mb-4">
                <h2 class="text-xl font-extrabold tracking-tight sm:text-2xl">Pintasan Alat Host</h2>
                <p class="mt-1 text-[11px] text-[#720011]/65">Akses fitur yang membantu pengelolaan kegiatanmu.</p>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-5 lg:grid-cols-3">
                @foreach ($tools as $tool)
                    {{-- Bungkus dengan tag <a> --}}
                    <a href="{{ $tool['href'] }}" class="flex flex-col rounded-2xl bg-white p-5 shadow-[0_1px_3px_rgba(0,0,0,0.06)] transition hover:shadow-md hover:-translate-y-0.5">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#FFE3E3] text-[#720011]">
                            {!! $ikon($tool['ikon'], 'h-[19px] w-[19px]') !!}
                        </div>
                        
                        <h3 class="mt-4 text-[14px] font-bold leading-snug text-[#720011]">{{ $tool['title'] }}</h3>
                        
                        <p class="mt-2 flex-1 text-[11px] leading-relaxed text-[#720011]/70">{{ $tool['desc'] }}</p>
                        
                        {{-- Teks CTA (Call to Action) --}}
                        <div class="mt-4 inline-flex items-center text-[11px] font-bold text-[#720011]">
                            {{ $tool['cta'] }} &rarr;
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    </main>

    {{-- POP-UP DETAIL CHECK-IN --}}
    @if ($todayEvent)
    <div id="modalCheckin" class="fixed inset-0 z-[100] hidden items-center justify-center overflow-y-auto bg-black/50 px-4 py-6">
        <div class="anim-pop-in relative w-full max-w-lg rounded-2xl bg-white p-5 shadow-2xl sm:p-7">
            <button type="button" id="tutupCheckin" aria-label="Tutup pop-up"
                    class="btn-press absolute right-4 top-4 flex h-8 w-8 items-center justify-center rounded-full bg-[#FFE3E3] text-[#720011] transition hover:bg-[#FFC9CE] sm:right-5 sm:top-5">✕</button>

            <div class="mb-6 pr-10">
                <span class="inline-flex rounded-full bg-[#FFE3E3] px-3 py-1 text-[10px] font-bold text-[#720011]">KEGIATAN HARI INI</span>
                <h2 class="mt-3 text-xl font-extrabold text-[#720011]">Kelola Absen & Check-in</h2>
                <p class="mt-1 text-xs text-[#720011]/60">Pantau kehadiran peserta kegiatanmu.</p>
            </div>

            <div class="rounded-xl bg-[#FFF5F5] p-4">
                <h3 class="text-sm font-bold text-[#720011]">{{ $todayEvent['title'] }}</h3>
                <p class="mt-2 text-xs text-[#720011]/70">{{ $todayEvent['date'] }}</p>
                <p class="mt-1 text-xs text-[#720011]/70">{{ $todayEvent['location'] }}</p>
            </div>

            <div class="mt-5 grid grid-cols-2 gap-3">
                <div class="rounded-xl border border-[#FFE3E3] p-4">
                    <p class="text-[11px] text-[#720011]/60">Total Terdaftar</p>
                    <p class="mt-2 text-2xl font-extrabold text-[#720011]">{{ $todayEvent['kuota'] }}</p>
                    <p class="text-[10px] text-[#720011]/60">Peserta</p>
                </div>
                <div class="rounded-xl border border-[#FFE3E3] p-4">
                    <p class="text-[11px] text-[#720011]/60">Sudah Check-in</p>
                    <p class="mt-2 text-2xl font-extrabold text-green-700">{{ $todayEvent['checkin'] }}</p>
                    <p class="text-[10px] text-[#720011]/60">Peserta</p>
                </div>
            </div>

            <div class="mt-5">
                <div class="mb-2 flex justify-between text-xs font-semibold text-[#720011]">
                    <span>Progres Kehadiran</span>
                    <span>{{ $persen($todayEvent['checkin'], $todayEvent['kuota']) }}%</span>
                </div>
                <div class="h-2.5 overflow-hidden rounded-full bg-[#FFE3E3]">
                    <div class="progress-fill h-full rounded-full bg-[#720011]"
                         style="width: {{ $persen($todayEvent['checkin'], $todayEvent['kuota']) }}%"></div>
                </div>
            </div>

            <div class="mt-7 flex justify-end">
                <button type="button" id="tombolSelesaiCheckin"
                        class="btn-press rounded-full bg-[#720011] px-6 py-2.5 text-xs font-semibold text-white transition hover:bg-[#5a000d]">
                    Selesai
                </button>
            </div>
        </div>
    </div>
    @endif

    {{-- FOOTER --}}
    <footer class="mt-8 bg-[#720011] text-white">
        <div class="mx-auto flex max-w-[1280px] flex-col items-start gap-6 px-4 py-8 sm:flex-row sm:justify-between sm:px-8 sm:py-10 lg:px-12">
            <div>
                <img src="{{ asset('images/logo-fomo.png') }}" alt="FOMO" class="h-6 w-auto brightness-0 invert">
                <p class="mt-2 text-[10px] text-white/70">Platform Kegiatan Komunitas</p>
            </div>
            <nav class="flex flex-wrap gap-x-6 gap-y-2 text-[11px] text-white/80 sm:gap-8">
                <a href="#" class="hover:text-white">Bantuan</a>
                <a href="#" class="hover:text-white">Syarat &amp; Ketentuan</a>
                <a href="#" class="hover:text-white">Kebijakan Privasi</a>
            </nav>
        </div>
        <div class="mx-auto flex max-w-[1280px] flex-col gap-1 px-4 pb-6 text-[10px] text-white/60 sm:flex-row sm:justify-between sm:px-8 lg:px-12">
            <p>© {{ date('Y') }} FOMO Inc. Hak cipta dilindungi.</p>
            <p>Mengelola &amp; Komunitas Kegiatan</p>
        </div>
    </footer>

    <script>
        const namaBulan = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];

        const tombolKalender = document.getElementById('tombolKalender');
        const panelKalender  = document.getElementById('panelKalender');
        const judulBulan     = document.getElementById('judulBulan');
        const gridTanggal    = document.getElementById('gridTanggal');
        let   tglAktif       = new Date();

        tglAktif.setDate(1);

        function renderKalender() {
            const y = tglAktif.getFullYear();
            const m = tglAktif.getMonth();
            const awal = (new Date(y, m, 1).getDay() + 6) % 7;
            const jumlah = new Date(y, m + 1, 0).getDate();
            const now = new Date();

            judulBulan.textContent = namaBulan[m] + ' ' + y;

            let html = '<span></span>'.repeat(awal);
            for (let d = 1; d <= jumlah; d++) {
                const hariIni = d === now.getDate() && m === now.getMonth() && y === now.getFullYear();
                html += '<span class="flex h-7 w-7 items-center justify-center rounded-full '
                    + (hariIni ? 'bg-[#720011] font-bold text-white' : 'hover:bg-[#FFE3E3]')
                    + '">' + d + '</span>';
            }
            gridTanggal.innerHTML = html;
        }

        function tutupKalender() {
            panelKalender.classList.add('hidden');
            tombolKalender.setAttribute('aria-expanded', 'false');
        }

        tombolKalender.addEventListener('click', () => {
            const buka = panelKalender.classList.toggle('hidden') === false;
            tombolKalender.setAttribute('aria-expanded', buka ? 'true' : 'false');
            if (buka) renderKalender();
        });

        document.getElementById('bulanPrev').addEventListener('click', () => {
            tglAktif.setMonth(tglAktif.getMonth() - 1);
            renderKalender();
        });

        document.getElementById('bulanNext').addEventListener('click', () => {
            tglAktif.setMonth(tglAktif.getMonth() + 1);
            renderKalender();
        });

        // POP-UP CHECK-IN (Diperbaiki dengan pengecekan if)
        const tombolCheckin        = document.getElementById('tombolCheckin');
        const modalCheckin         = document.getElementById('modalCheckin');
        const tutupCheckin         = document.getElementById('tutupCheckin');
        const tombolSelesaiCheckin = document.getElementById('tombolSelesaiCheckin');

        if (tombolCheckin && modalCheckin) {
            function bukaModalCheckin() {
                modalCheckin.classList.remove('hidden');
                modalCheckin.classList.add('flex');
                document.body.style.overflow = 'hidden';
            }
            function tutupModalCheckin() {
                modalCheckin.classList.add('hidden');
                modalCheckin.classList.remove('flex');
                document.body.style.overflow = '';
            }

            tombolCheckin.addEventListener('click', bukaModalCheckin);
            tutupCheckin.addEventListener('click', tutupModalCheckin);
            tombolSelesaiCheckin.addEventListener('click', tutupModalCheckin);

            modalCheckin.addEventListener('click', (e) => {
                if (e.target === modalCheckin) tutupModalCheckin();
            });
        }

        // Satu listener global untuk Escape & klik di luar kalender
        document.addEventListener('click', (e) => {
            if (!panelKalender.contains(e.target) && !tombolKalender.contains(e.target)) {
                tutupKalender();
            }
        });
        
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                tutupKalender();
                if (modalCheckin && !modalCheckin.classList.contains('hidden')) {
                    tutupModalCheckin();
                }
            }
        });

        // ANIMASI MEMBERSHIP ON-SCROLL
            const sectionMembership = document.getElementById('section-membership');

            if (sectionMembership) {
                const observerMembership = new IntersectionObserver((entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            observerMembership.unobserve(entry.target); // animasi sekali saja
                        }
                    });
                }, {
                    threshold: 0.15, // muncul saat 15% section terlihat
                    rootMargin: '0px 0px -50px 0px' // trigger sedikit sebelum benar-benar masuk
                });

                observerMembership.observe(sectionMembership);
            }
    </script>
</body>
</html>