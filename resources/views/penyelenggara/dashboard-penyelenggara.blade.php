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

    // 5. Alat Host (Biarkan Sama)
    $tools = [
        ['ikon' => 'baru',    'title' => 'Buat Kegiatan Baru',           'desc' => 'Lengkapi rincian agenda...', 'cta' => 'Mulai Buat Kegiatan', 'href' => route('penyelenggara.kegiatan-baru')],
        ['ikon' => 'qr',      'title' => 'Presensi Tiket',               'desc' => 'Validasi tiket digital peserta...', 'cta' => 'Buka Absen Web',      'href' => '#'],
        ['ikon' => 'peserta', 'title' => 'Kelola Peserta & Export Data', 'desc' => 'Unduh data CSV peserta...', 'cta' => 'Buka Daftar Peserta', 'href' => '#'],
    ];

    $persen = fn ($a, $b) => $b > 0 ? round($a / $b * 100) : 0;
    $namaHost = auth()->user()->name ?? 'Penyelenggara';

    // ===== IKON =====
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

    $ikon = function ($nama, $kelas = 'h-4 w-4', $tebal = '1.8') use ($ic) {
        if (! isset($ic[$nama])) {
            return '';
        }

        return '<svg class="' . $kelas . '" fill="none" stroke="currentColor" stroke-width="' . $tebal . '" viewBox="0 0 24 24">'
            . '<path stroke-linecap="round" stroke-linejoin="round" d="' . $ic[$nama] . '"/></svg>';
    };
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
</head>

{{-- Palet: maroon #720011 | latar #FFE9EB | chip pink #FFE3E3 | strip kartu #FFF8F7 | teks menu #584140 | notif #FF3B3B --}}
<body class="flex min-h-screen flex-col bg-[#FFE9EB] font-['Plus_Jakarta_Sans'] text-[#70020F] antialiased">

    {{-- ===== NAVBAR ===== --}}
    @include('penyelenggara.navbar-penyelenggara', ['menuAktif' => 'beranda'])

    <main class="mx-auto w-full max-w-[1280px] flex-1 space-y-8 px-12 py-8">

                @if (session('error'))
            <div class="mb-6 flex items-center gap-3 rounded-2xl border border-[#F5C6D0] bg-[#FFF0F1] p-4 shadow-sm">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#FFE4E6] text-[#75000F]">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.008v.008H12v-.008z"/>
                    </svg>
                </span>
                <div>
                    <p class="text-sm font-bold text-[#75000F]">Akses Dibatasi</p>
                    <p class="mt-1 text-xs leading-relaxed text-[#9B2C4A]">{{ session('error') }}</p>
                </div>
            </div>
        @endif

                {{-- ===== 1. HERO SAPAAN ===== --}}
        <section class="flex items-center justify-between rounded-[20px] bg-white p-8 shadow-[0_1px_2px_rgba(0,0,0,0.05)]">
            <div>
                {{-- Ambil nama komunitas, kalau nggak ada pakai nama user --}}
                <h1 class="text-[32px] font-extrabold leading-tight tracking-tight">
                    Halo, {{ auth()->user()->organizerProfile->organization_name ?? $namaHost }}!
                </h1>
                <p class="mt-1.5 max-w-md text-xs leading-relaxed text-[#720011]/70">
                    Kelola kegiatan komunitasmu, pantau penjualan tiket, dan sambut peserta dengan mudah dalam satu tempat.
                </p>
            </div>

            {{-- Tampilkan tombol HANYA kalau akun sudah diverifikasi --}}
            @if ((auth()->user()->organizerProfile->verification_status ?? 'pending') === 'terverifikasi')
                <a href="{{ route('penyelenggara.kegiatan-baru') }}"
                   class="inline-flex items-center gap-2 rounded-full bg-[#720011] px-5 py-2.5 text-xs font-semibold text-white transition hover:bg-[#5a000d]">
                    <span class="text-base leading-none">+</span> Buat Kegiatan Baru
                </a>
            @else
                {{-- Kalau belum diverifikasi, tampilkan badge pending --}}
                <span class="inline-flex items-center gap-2 rounded-full bg-[#FDE8E8] px-5 py-2.5 text-xs font-semibold text-[#B4002B]">
                    Menunggu Verifikasi Admin
                </span>
            @endif
        </section>

        {{-- ===== 2. KARTU STATISTIK ===== --}}
        <section class="grid grid-cols-3 gap-5">

            {{-- Kegiatan aktif (tanpa overflow-hidden supaya panel kalender tidak terpotong) --}}
            <div class="rounded-2xl bg-white shadow-[0_4px_4px_rgba(0,0,0,0.1)]">
                <div class="flex items-start justify-between p-5">
                    <div>
                        <p class="text-[11px] text-[#720011]/70">Kegiatan Berjalan / Aktif</p>
                        <p class="mt-2 text-[32px] font-extrabold leading-tight">{{ $stats['aktif'] }} Kegiatan</p>
                    </div>

                    {{-- Ikon kalender + panel kalender --}}
                    <div class="relative">
                        <button type="button" id="tombolKalender" aria-label="Buka kalender" aria-expanded="false"
                                class="flex h-9 w-9 items-center justify-center rounded-full bg-[#FFE3E3] transition hover:bg-[#ffd3d3]">
                            {!! $ikon('kalender', 'h-4 w-4') !!}
                        </button>

                        <div id="panelKalender"
                             class="absolute right-0 top-11 z-30 hidden w-[264px] rounded-2xl border border-[#720011]/10 bg-white p-4 shadow-xl">
                            <div class="flex items-center justify-between">
                                <button type="button" id="bulanPrev" aria-label="Bulan sebelumnya"
                                        class="flex h-7 w-7 items-center justify-center rounded-full text-lg leading-none hover:bg-[#FFE3E3]">‹</button>
                                <p id="judulBulan" class="text-xs font-bold"></p>
                                <button type="button" id="bulanNext" aria-label="Bulan berikutnya"
                                        class="flex h-7 w-7 items-center justify-center rounded-full text-lg leading-none hover:bg-[#FFE3E3]">›</button>
                            </div>

                            <div class="mt-3 grid grid-cols-7 text-center text-[10px] font-semibold text-[#720011]/60">
                                <span>Sen</span><span>Sel</span><span>Rab</span><span>Kam</span><span>Jum</span><span>Sab</span><span>Min</span>
                            </div>
                            <div id="gridTanggal" class="mt-1 grid grid-cols-7 place-items-center gap-y-1 text-[11px]"></div>

                            <button type="button" id="bulanIni"
                                    class="mt-3 w-full rounded-full bg-[#FFE3E3] py-1.5 text-[10px] font-bold hover:bg-[#ffd3d3]">
                                Kembali ke hari ini
                            </button>
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-1.5 rounded-b-2xl bg-[#FFF8F7] px-5 py-2.5 text-[10px] text-[#720011]/80">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#720011]"></span>
                    {{ $stats['hari_ini'] ?? 1 }} kegiatan berlangsung hari ini
                </div>
            </div>

            {{-- Total peserta --}}
            <div class="overflow-hidden rounded-2xl bg-white shadow-[0_4px_4px_rgba(0,0,0,0.1)]">
                <div class="flex items-start justify-between p-5">
                    <div>
                        <p class="text-[11px] text-[#720011]/70">Total Peserta Terdaftar</p>
                        <p class="mt-2 text-[32px] font-extrabold leading-tight">{{ $stats['peserta'] }} Orang</p>
                    </div>
                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-[#FFE3E3]">
                        {!! $ikon('peserta', 'h-4 w-4') !!}
                    </span>
                </div>
                <div class="flex items-center justify-between bg-[#FFF8F7] px-5 py-2.5 text-[10px] text-[#720011]/80">
                    <span>+{{ $stats['baru'] ?? 28 }} pendaftar minggu ini</span>
                    <span class="rounded-full bg-[#FFE3E3] px-2 py-0.5 font-semibold">Hadir {{ $stats['hadir'] ?? 88 }}%</span>
                </div>
            </div>

            {{-- Pendapatan --}}
            <div class="overflow-hidden rounded-2xl bg-white shadow-[0_4px_4px_rgba(0,0,0,0.1)]">
                <div class="flex items-start justify-between p-5">
                    <div>
                        <p class="text-[11px] text-[#720011]/70">Total Pendapatan Tiket</p>
                        <p class="mt-2 text-[32px] font-extrabold leading-tight">Rp {{ number_format($stats['pendapatan'], 0, ',', '.') }}</p>
                    </div>
                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-[#FFE3E3]">
                        {!! $ikon('dompet', 'h-4 w-4') !!}
                    </span>
                </div>
                <div class="flex items-center justify-between bg-[#FFF8F7] px-5 py-2.5 text-[10px] text-[#720011]/80">
                    <span>Tersedia pencairan H+1</span>
                    <a href="#" class="font-semibold hover:underline">Rincian →</a>
                </div>
            </div>
        </section>

        {{-- ===== 3. KEGIATAN HARI INI ===== --}}
        @if ($todayEvent)
        <section class="flex items-center gap-8 rounded-[20px] bg-white p-8 shadow-[0_1px_2px_rgba(0,0,0,0.05)]">
            <div class="relative h-[160px] w-[160px] shrink-0 overflow-hidden rounded-xl bg-[#FFE3E3]">
                <img src="{{ $todayEvent['image'] }}" alt="{{ $todayEvent['title'] }}" class="h-full w-full object-cover"
                     onerror="this.onerror=null;this.src='{{ asset('images/logo-fomo.png') }}';">
                <span class="absolute bottom-2 left-2 inline-flex items-center gap-1 rounded-full bg-black/55 px-2.5 py-1 text-[9px] font-medium text-white backdrop-blur">
                    {!! $ikon('pin', 'h-2.5 w-2.5', '2') !!}
                    {{ $todayEvent['badge'] }}
                </span>
            </div>

            <div class="min-w-0 flex-1">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-[#FFE3E3] px-2.5 py-1 text-[9px] font-semibold">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#720011]"></span> Berlangsung Hari Ini
                </span>

                <h2 class="mt-2 text-2xl font-extrabold leading-snug tracking-tight">{{ $todayEvent['title'] }}</h2>

                <div class="mt-2 flex gap-x-5 text-[11px] text-[#720011]/80">
                    <span class="inline-flex items-center gap-1.5">{!! $ikon('kalender', 'h-3.5 w-3.5') !!} {{ $todayEvent['date'] }}</span>
                    <span class="inline-flex items-center gap-1.5">{!! $ikon('pin', 'h-3.5 w-3.5') !!} {{ $todayEvent['location'] }}</span>
                </div>

                <div class="mt-4 max-w-xl">
                    <div class="flex justify-between text-[10px] font-semibold">
                        <span>Progres Kehadiran Peserta</span>
                        <span>{{ $todayEvent['terisi'] }} / {{ $todayEvent['kuota'] }} Peserta</span>
                    </div>
                    <div class="mt-1.5 h-2 w-full overflow-hidden rounded-full bg-[#FFE3E3]">
                        <div class="h-full rounded-full bg-[#720011]" style="width: {{ $persen($todayEvent['terisi'], $todayEvent['kuota']) }}%"></div>
                    </div>
                </div>

                <a href="#"
                   class="mt-4 inline-flex items-center gap-2 rounded-full bg-[#720011] px-5 py-2.5 text-xs font-semibold text-white transition hover:bg-[#5a000d]">
                    {!! $ikon('cek', 'h-3.5 w-3.5') !!}
                    Kelola Absen & Check-in ({{ $todayEvent['checkin'] }} Peserta)
                </a>
            </div>
        </section>
        @endif

                {{-- ===== 4. KEGIATAN KAMU ===== --}}
        <section>
            <div class="mb-3 flex items-end justify-between">
                <h2 class="text-2xl font-extrabold tracking-tight">Kegiatan Kamu</h2>
                <a href="{{ route('penyelenggara.kegiatan') }}" class="text-[11px] font-semibold hover:underline">Lihat Semua Kegiatan →</a>
            </div>

            <div class="grid grid-cols-2 gap-5">
                @forelse ($events as $event)
                    <article class="rounded-2xl bg-white p-4 shadow-[0_1px_2px_rgba(0,0,0,0.05)]">
                        <div class="flex gap-3">
                            <img src="{{ $event['image'] }}" alt="" class="h-12 w-12 shrink-0 rounded-lg bg-[#FFE3E3] object-cover"
                                 onerror="this.onerror=null;this.src='{{ asset('images/logo-fomo.png') }}';">

                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-2 text-[9px]">
                                    <span class="rounded-full bg-[#FFE3E3] px-2 py-0.5 font-semibold">{{ $event['status'] }}</span>
                                    <span class="text-[#720011]/70">{{ $event['date'] }}</span>
                                </div>
                                <h3 class="mt-1 truncate text-sm font-bold">{{ $event['title'] }}</h3>
                                <p class="mt-0.5 flex items-center gap-1.5 text-[10px] text-[#720011]/70">
                                    {!! $ikon('tiket', 'h-3 w-3') !!}
                                    {{ $event['terisi'] }} / {{ $event['kuota'] }} Terdaftar ({{ $persen($event['terisi'], $event['kuota']) }}% Kuota)
                                </p>
                            </div>
                        </div>

                        {{-- Bagian Bawah Card --}}
                        <div class="mt-4 flex items-center justify-between">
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
                            <a href="{{ route('penyelenggara.kegiatan') }}" class="text-[11px] font-bold hover:underline">Kelola Kegiatan</a>
                        </div>
                    </article>
                @empty
                    <div class="col-span-2 rounded-2xl bg-white p-8 text-center text-sm text-[#9B2C4A] shadow-sm">
                        Kamu belum membuat kegiatan apa pun.
                    </div>
                @endforelse
            </div>
        </section>

        {{-- ===== 5. PINTASAN ALAT HOST ===== --}}
        <section>
            <h2 class="mb-3 text-2xl font-extrabold tracking-tight">Pintasan Alat Host</h2>

            <div class="grid grid-cols-3 gap-5">
                @foreach ($tools as $tool)
                    <div class="flex flex-col rounded-2xl bg-white p-5 shadow-[0_1px_2px_rgba(0,0,0,0.05)]">
                        <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#FFE3E3]">
                            {!! $ikon($tool['ikon'], 'h-[18px] w-[18px]') !!}
                        </span>
                        <h3 class="mt-3 text-sm font-bold">{{ $tool['title'] }}</h3>
                        <p class="mt-1 flex-1 text-[11px] leading-relaxed text-[#720011]/70">{{ $tool['desc'] }}</p>
                        <a href="{{ $tool['href'] }}"
                           class="mt-4 rounded-full bg-[#FFE3E3] py-2.5 text-center text-[11px] font-bold transition hover:bg-[#ffd3d3]">
                            {{ $tool['cta'] }}
                        </a>
                    </div>
                @endforeach
            </div>
        </section>
    </main>

    {{-- ===== FOOTER ===== --}}
    <footer class="mt-8 bg-[#720011] text-white">
        <div class="mx-auto flex max-w-[1280px] items-start justify-between px-12 py-10">
            <div>
                <img src="{{ asset('images/logo-fomo.png') }}" alt="FOMO" class="h-6 w-auto brightness-0 invert">
                <p class="mt-2 text-[10px] text-white/70">Platform Kegiatan Komunitas</p>
            </div>
            <nav class="flex gap-8 text-[11px] text-white/80">
                <a href="#" class="hover:text-white">Bantuan</a>
                <a href="#" class="hover:text-white">Syarat &amp; Ketentuan</a>
                <a href="#" class="hover:text-white">Kebijakan Privasi</a>
            </nav>
        </div>

        <div class="mx-auto flex max-w-[1280px] justify-between px-12 pb-6 text-[10px] text-white/60">
            <p>© {{ date('Y') }} FOMO Inc. Hak cipta dilindungi.</p>
            <p>Mengelola &amp; Komunitas Kegiatan</p>
        </div>
    </footer>

    <script>
        // ===== Kalender bulanan (dropdown akun ada di navbar) =====
        const namaBulan = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
        const tombolKalender = document.getElementById('tombolKalender');
        const panelKalender = document.getElementById('panelKalender');
        const judulBulan = document.getElementById('judulBulan');
        const gridTanggal = document.getElementById('gridTanggal');
        let tglAktif = new Date();
        tglAktif.setDate(1);

        function renderKalender() {
            const y = tglAktif.getFullYear();
            const m = tglAktif.getMonth();
            const awal = (new Date(y, m, 1).getDay() + 6) % 7; // minggu dimulai Senin
            const jumlah = new Date(y, m + 1, 0).getDate();
            const now = new Date();
            let html = '';

            judulBulan.textContent = namaBulan[m] + ' ' + y;

            for (let i = 0; i < awal; i++) html += '<span></span>';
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

        document.getElementById('bulanIni').addEventListener('click', () => {
            tglAktif = new Date();
            tglAktif.setDate(1);
            renderKalender();
        });

        // Klik di luar panel / tekan Esc menutup kalender
        document.addEventListener('click', (e) => {
            if (!panelKalender.contains(e.target) && !tombolKalender.contains(e.target)) tutupKalender();
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') tutupKalender();
        });
    </script>
</body>
</html>