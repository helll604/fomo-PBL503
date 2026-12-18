@php
    $events = \App\Models\Event::with(['categories', 'registrations.user'])
                ->where('organizer_id', auth()->id())
                ->orderBy('created_at', 'desc')
                ->get();

    $mapEvent = function ($event) {
        $pendaftar = $event->registrations->whereIn('status', ['terdaftar', 'hadir', 'menunggu_pembayaran']);
        $waitinglist = $event->registrations->where('status', 'waitinglist');

        $avatarList = $pendaftar->take(3)->map(function ($reg) {
            $nama = $reg->user->name ?? 'P';
            $kata = explode(' ', trim($nama));
            return strtoupper(substr($kata[0], 0, 1) . (isset($kata[1]) ? substr($kata[1], 0, 1) : ''));
        })->values()->toArray();

        $lainnya = max(0, $pendaftar->count() - 3);

        return [
            'slug' => $event->share_slug,
            'judul' => $event->title,
            'kategori' => $event->categories->first()->name ?? 'Lainnya',
            'visibility' => $event->visibility,
            'harga_teks' => $event->ticket_type === 'gratis' ? 'Gratis' : 'Rp ' . number_format($event->price, 0, ',', '.'),
            'harga' => $event->price,
            'tanggal_iso' => $event->start_at->format('Y-m-d'),
            'tanggal' => $event->start_at->translatedFormat('l, d F Y'),
            'jam' => $event->start_at->format('H:i') . ' WIB',
            'lokasi' => $event->location_detail,
            'terdaftar' => $pendaftar->count(),
            'waitinglist' => $waitinglist->count(),
            'kuota' => $event->quota,
            'hadir' => $event->registrations->where('status', 'hadir')->count(),
            'penjualan' => 'Rp ' . number_format($event->ticket_type === 'gratis' ? 0 : ($event->registrations->whereIn('status', ['terdaftar', 'hadir'])->count() * (float) $event->price), 0, ',', '.'),
            'avatar' => $avatarList,
            'lainnya' => $lainnya,
            'gambar' => $event->gambar_url ?: asset('images/logo-fomo.png'),
        ];
    };

    // Pisahkan event aktif dan selesai berdasarkan status di database
    $aktif = $events->where('status', 'published')->map($mapEvent)->values()->toArray();
    $selesai = $events->where('status', 'selesai')->map($mapEvent)->values()->toArray();

    $daftarTab = ['aktif' => $aktif, 'selesai' => $selesai];

    // Fungsi bantuan
    $logo = asset('images/logo-fomo.png');
    $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
    $persen = fn ($a, $b) => $b > 0 ? min(100, round($a / $b * 100)) : 0;
    $urlGambar = fn ($path) => preg_match('~^https?://~i', $path ?? '') ? $path : asset($path ?: 'images/logo-fomo.png');

    // Ikon
    $ic = [
        'plus' => 'M12 5v14M5 12h14',
        'cari' => 'M21 21l-4.35-4.35M17 10a7 7 0 11-14 0 7 7 0 0114 0z',
        'panah-bawah' => 'M19 9l-7 7-7-7',
        'kalender' => 'M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z',
        'pin' => 'M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z',
        'roda' => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z M15 12a3 3 0 11-6 0 3 3 0 016 0z',
        'atur' => 'M10.5 6h9.75M10.5 6a1.5 1.5 0 11-3 0m3 0a1.5 1.5 0 10-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-9.75 0h9.75',
        'tutup' => 'M6 18L18 6M6 6l12 12',
        'edit' => 'M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z',
        'peserta' => 'M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2M9 11a4 4 0 100-8 4 4 0 000 8zM23 21v-2a4 4 0 00-3-3.9M16 3.1a4 4 0 010 7.8',
        'bagikan' => 'M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z',
        'salin' => 'M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z',
        'sampah' => 'M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16',
        'peringatan' => 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z',
        'cek-bulat' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
        'chevron' => 'M9 5l7 7-7 7',
    ];

    $ikon = function ($nama, $kelas = 'h-4 w-4', $tebal = '1.8') use ($ic) {
        if (!isset($ic[$nama])) return '';
        return '<svg class="' . $kelas . '" fill="none" stroke="currentColor" stroke-width="' . $tebal . '" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="' . $ic[$nama] . '"/></svg>';
    };
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.favicon')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FOMO - Kegiatan Saya</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* Font seragam: Plus Jakarta Sans untuk semua teks, termasuk form */
        html, body, button, input, select, textarea {
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
        }

        .host-card { background: #FFFFFF; border: 1px solid #EBC7D0; border-radius: 20px; box-shadow: 0 6px 20px rgba(117, 0, 15, .045); }

        @keyframes modalMasuk {
            from { opacity: 0; transform: translateY(12px) scale(.97); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        /* Tinggi maksimum kotak modal (fallback vh untuk browser lama) */
        .modal-box { max-height: calc(100vh - 48px); max-height: calc(100dvh - 48px); }
        @media (max-width: 640px) {
            .modal-box { max-height: calc(100vh - 32px); max-height: calc(100dvh - 32px); }
        }

        .scroll-tipis { scrollbar-width: thin; scrollbar-color: #D9B9C1 transparent; }

        /* Kegiatan Saya: clean, compact, responsive */
        .fomo-event-card { border:1px solid #EBDDE0; border-radius:20px; background:#fff; box-shadow:0 5px 18px #75000F08; overflow:hidden; }
        .fomo-event-card:not(.hidden) { display:flex; flex-direction:column; }
        .fomo-event-media { aspect-ratio:16/9; margin:12px 12px 0; border-radius:12px; overflow:hidden; background:#F8F2F3; }
        .fomo-event-media img { display:block; width:100%; height:100%; object-fit:contain; }
        .fomo-event-content { display:flex; flex:1; flex-direction:column; padding:18px; min-width:0; }
        .fomo-event-meta { display:flex; flex-wrap:wrap; align-items:center; gap:8px 12px; margin-bottom:12px; }
        .fomo-event-category { font-size:11px; font-weight:600; color:#75000F; background:#F5E5E9; padding:5px 10px; border-radius:6px; overflow-wrap:anywhere; }
        .fomo-event-status { display:inline-flex; align-items:center; gap:5px; font-size:11px; font-weight:600; color:#16803D; white-space:nowrap; }
        .fomo-event-status.is-finished { color:#79545C; }
        .fomo-event-visibility { display:inline-flex; align-items:center; gap:5px; border-left:1px solid #DCC9CD; padding-left:10px; font-size:11px; font-weight:500; color:#79545C; white-space:nowrap; }
        .fomo-event-visibility svg { width:13px; height:13px; flex:none; }
        .fomo-event-status::before { content:''; display:inline-block; flex:none; width:6px; height:6px; border-radius:50%; background:#16A34A; }
        .fomo-event-title { font-size:17px; font-weight:800; color:#75000F; line-height:1.4; overflow-wrap:anywhere; }
        .fomo-event-info { display:grid; gap:8px; margin:12px 0 16px; font-size:12px; color:#79545C; }
        .fomo-event-info li { display:flex; align-items:flex-start; gap:8px; overflow-wrap:anywhere; }
        .fomo-event-info svg { margin-top:2px; }
        .fomo-event-quota { margin-top:auto; padding:12px 0; border-top:1px solid #F1E3E6; }
        .fomo-event-actions { display:grid; grid-template-columns:1fr 1fr; gap:8px; margin-top:12px; padding-top:14px; border-top:1px solid #F1E3E6; }
        .fomo-event-actions a,.fomo-event-actions button { display:flex; align-items:center; justify-content:center; gap:5px; min-height:42px; padding:9px 8px; border-radius:10px; font-size:11px; font-weight:700; text-align:center; line-height:1.4; transition:background .2s; }
        .fomo-event-detail { border:1px solid #EBC7D0; color:#75000F; background:white; }
        .fomo-event-detail:hover { background:#FFF0F2; }
        .fomo-event-primary { background:#75000F; color:white; }
        .fomo-event-primary:hover { background:#52000A; }
        .fomo-event-actions .fomo-event-payout { grid-column:1/-1; background:#FFF0F2; color:#75000F; }
        .fomo-event-actions a:focus-visible,.fomo-event-actions button:focus-visible { outline:2px solid #9B2C4A; outline-offset:2px; }
        #kelolaGambar { display:block; width:auto; height:auto; max-width:min(180px,36%); max-height:112px; object-fit:contain; }
        #modalKelola { z-index:9999; }
        #modalHapus,#modalSelesai { z-index:10000; }
        #toast { z-index:10001; }
        @media (max-width:640px) { #kelolaGambar { max-width:min(120px,36%); max-height:96px; } .fomo-event-content { padding:16px; } }
        @media (max-width:340px) { .fomo-event-actions { grid-template-columns:1fr; } }

        /* Seluruh card membuka detail, tombol aksi tetap independen. */
        .fomo-event-card { position:relative; isolation:isolate; transition:border-color .2s,box-shadow .2s; }
        .fomo-event-card:hover { border-color:#CFAAB4; box-shadow:0 8px 24px #75000F12; }
        .fomo-event-detail::after { content:''; position:absolute; inset:0; z-index:1; cursor:pointer; }
        .fomo-event-detail:focus-visible::after { outline:2px solid #75000F; outline-offset:-3px; border-radius:20px; }
        .fomo-event-actions .fomo-event-primary,
        .fomo-event-actions .fomo-event-payout { position:relative; z-index:2; }
        .fomo-event-actions .fomo-event-detail { background:#75000F; color:#fff; border-color:#75000F; }
        .fomo-event-actions .fomo-event-detail:hover { background:#52000A; }
        .fomo-event-actions .fomo-event-primary { background:#fff; color:#75000F; border:1px solid #EBC7D0; }
        .fomo-event-actions .fomo-event-primary:hover { background:#FFF0F2; }
        .fomo-event-actions.is-active { grid-template-columns:minmax(0,1fr) 44px; }
        .fomo-event-actions.is-active button { padding:0; position:relative; z-index:3; }
        .fomo-event-status.is-finished::before { background:#927D83; }
        @media (prefers-reduced-motion:reduce) { .fomo-event-card { transition:none; } }

        #modalBagikan { z-index:10000; background:rgba(0,0,0,.40); -webkit-backdrop-filter:blur(4px); backdrop-filter:blur(4px); }
        #modalBagikan .share-box { width:100%; max-width:384px; padding:24px; box-sizing:border-box; background:#FFFFFF; border-radius:24px; box-shadow:0 24px 60px #0003; overflow-y:auto; }
        .share-head { display:flex; align-items:flex-start; gap:12px; }
        .share-head-icon { display:grid; place-items:center; width:40px; height:40px; flex:none; background:#EFDDDF; border-radius:50%; color:#75000F; }
        .share-head h2 { margin:0; line-height:1.5; font-size:18px; font-weight:800; color:#75000F; letter-spacing:0; }
        .share-head p { font-size:11px; color:#9B2C4A; margin:0; line-height:1.5; }
        .share-close { margin-left:auto; align-self:flex-start; display:grid; place-items:center; width:32px; height:32px; flex:none; border-radius:50%; background:transparent; color:#98A2B3; transition:color .2s; }
        .share-close:hover { color:#75000F; }
        .share-close svg { width:24px; height:24px; }
        .share-grid { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:16px; margin:20px 0 24px; }
        .share-option { display:flex; flex-direction:column; align-items:center; gap:8px; font-size:11px; font-weight:700; color:#4A0510; }
        .share-icon { display:grid; place-items:center; width:56px; height:56px; border-radius:50%; transition:transform .2s; }
        .share-option:hover .share-icon { transform:translateY(-3px); }
        .share-icon svg { width:28px; height:28px; }
        .share-copy { display:flex; align-items:center; justify-content:center; gap:8px; width:100%; padding:14px 0; border-radius:12px; background:#75000F; color:#FFFFFF; font-size:14px; font-weight:700; line-height:1.5; transition:background .2s; }
        .share-copy:hover { background:#5E000C; }
        .share-box button:focus-visible,.share-box a:focus-visible { outline:2px solid #75000F; outline-offset:3px; }
        @media(max-width:400px) { .share-box { padding:20px 16px; } .share-icon { width:56px; height:56px; } .share-head h2 { margin:0; line-height:1.5; font-size:18px; } .share-grid { gap:16px 8px; } }
        @media(prefers-reduced-motion:reduce) { .share-option .share-icon { transition:none; } .share-box { animation:none; } }
    </style>
</head>

<body class="flex min-h-screen flex-col bg-[#FFF5F5] text-[#4A0510] antialiased">

    @include('penyelenggara.navbar-penyelenggara', ['menuAktif' => 'kegiatan'])
    <main class="mx-auto w-full max-w-[1280px] flex-1 px-4 py-5 sm:px-8 sm:py-8 lg:px-12">

        {{-- Judul halaman --}}
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <h1 class="text-xl font-extrabold leading-tight tracking-tight text-[#75000F] sm:text-2xl">Kegiatan Saya</h1>
                <p class="mt-1.5 max-w-lg text-xs leading-relaxed text-[#79545C]">
                    Kelola jadwal, penjualan tiket, kuota peserta, dan laporan analitik komunitasmu dalam satu dasbor terpadu.
                </p>
            </div>

            <a href="{{ route('penyelenggara.kegiatan-baru') }}"
               class="inline-flex items-center gap-2 rounded-full bg-[#75000F] px-5 py-2.5 text-xs font-semibold text-white transition hover:bg-[#5E000C]">
                {!! $ikon('plus', 'h-3.5 w-3.5', '2.4') !!}
                Buat Kegiatan Baru
            </a>
        </div>

        {{-- Tab, pencarian, dan pengurutan --}}
        <div class="mt-8 flex flex-wrap items-center justify-between gap-4">
            <div class="inline-flex w-fit items-center gap-1 rounded-full bg-[#FFF8F7] p-1 shadow-sm">
                <button type="button" data-tab="aktif" aria-pressed="true"
                    class="inline-flex items-center gap-1.5 rounded-full bg-[#75000F] px-4 py-2 text-xs font-semibold text-white transition">
                    Aktif ({{ count($aktif) }})
                </button>

                <button type="button" data-tab="selesai" aria-pressed="false"
                    class="inline-flex items-center gap-1.5 rounded-full px-4 py-2 text-xs font-semibold text-[#75000F] transition">
                    Selesai ({{ count($selesai) }})
                </button>
            </div>

            <div class="flex w-full flex-wrap items-center gap-3 sm:w-auto">
                <label class="relative block min-w-0 flex-1 sm:flex-none">
                    <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-[#79545C]/70">
                        {!! $ikon('cari', 'h-3.5 w-3.5', '2') !!}
                    </span>
                    <input type="text" id="kolomCari" placeholder="Cari nama kegiatan..."
                        class="w-full rounded-full border border-transparent bg-white py-2 pl-9 pr-4 text-[11px] text-[#75000F] outline-none transition placeholder:text-[#79545C]/70 focus:border-[#75000F]/40 sm:w-[240px]">
                </label>

                <label class="relative block">
                    <select id="urutkan"
                        class="appearance-none rounded-full border border-transparent bg-white py-2 pl-4 pr-9 text-[11px] font-semibold text-[#75000F] outline-none transition focus:border-[#75000F]/40">
                        <option value="tanggal">Tanggal Terdekat</option>
                        <option value="peserta">Peserta Terbanyak</option>
                        <option value="nama">Nama (A–Z)</option>
                    </select>
                    <span class="pointer-events-none absolute right-3.5 top-1/2 -translate-y-1/2">
                        {!! $ikon('panah-bawah', 'h-3 w-3', '2.4') !!}
                    </span>
                </label>
            </div>
        </div>

        {{-- Daftar card kegiatan --}}
        @foreach ($daftarTab as $kunciTab => $daftar)
            <div data-panel="{{ $kunciTab }}" class="mt-6 {{ $kunciTab === 'aktif' ? '' : 'hidden' }}">
                <div data-daftar class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3">

                    @foreach ($daftar as $e)
                        @php
                            $persenTerisi = $persen($e['terdaftar'], $e['kuota']);
                            $sisa = max(0, $e['kuota'] - $e['terdaftar']);
                            $hampirPenuh = $persenTerisi >= 90;
                            $urlEvent = route('penyelenggara.kegiatan.detail', ['slug' => $e['slug']]);
                            $gambarUrl = $urlGambar($e['gambar']);
                        @endphp

                        <article data-kartu
                            data-cari="{{ mb_strtolower($e['judul'] . ' ' . $e['lokasi']) }}"
                            data-nama="{{ mb_strtolower($e['judul']) }}"
                            data-tanggal="{{ $e['tanggal_iso'] }}"
                            data-terdaftar="{{ $e['terdaftar'] }}"
                            class="fomo-event-card">

                            {{-- Banner utuh, tanpa crop --}}
                            <div class="fomo-event-media">
                                <img src="{{ $gambarUrl }}" alt="{{ $e['judul'] }}" loading="lazy" onerror="this.onerror=null;this.src='{{ $logo }}';">
                            </div>
                            <div class="fomo-event-content">
                                <div class="fomo-event-meta">
                                    <span class="fomo-event-category">{{ $e['kategori'] }}</span>
                                    <span class="fomo-event-status {{ $kunciTab === 'selesai' ? 'is-finished' : '' }}">{{ $kunciTab === 'aktif' ? 'Aktif' : 'Selesai' }}</span>
                                    @if (in_array($e['visibility'], ['publik', 'privat'], true))
                                        <span class="fomo-event-visibility">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                @if ($e['visibility'] === 'publik')
                                                    <circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a15 15 0 0 1 0 18M12 3a15 15 0 0 0 0 18"/>
                                                @else
                                                    <rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/>
                                                @endif
                                            </svg>
                                            {{ $e['visibility'] === 'publik' ? 'Publik' : 'Privat' }}
                                        </span>
                                    @endif
                                </div>
                                <h2 class="fomo-event-title">{{ $e['judul'] }}</h2>
                                <p class="mt-2 text-sm font-extrabold text-[#75000F]">{{ $e['harga_teks'] }}</p>
                                <ul class="fomo-event-info">
                                    <li>{!! $ikon('kalender', 'h-4 w-4 shrink-0') !!}<span>{{ $e['tanggal'] }} • {{ $e['jam'] }}</span></li>
                                    <li>{!! $ikon('pin', 'h-4 w-4 shrink-0') !!}<span>{{ $e['lokasi'] }}</span></li>
                                </ul>

                                {{-- Progres kuota --}}
                                <div class="fomo-event-quota">
                                    <div class="flex flex-wrap items-center justify-between gap-2 sm:gap-3 text-[11px]">
                                        <span class="font-bold">{{ $e['terdaftar'] }} terdaftar</span>

                                        <span class="text-right text-[#79545C]">
                                            @if ($kunciTab === 'selesai')
                                                {{ $e['hadir'] }} hadir (Total {{ $e['kuota'] }})
                                            @elseif ($sisa <= 0)
                                                <span class="font-bold text-[#75000F]">Kuota Penuh</span>
                                                @if ($e['waitinglist'] > 0)
                                                    ({{ $e['waitinglist'] }} waiting list)
                                                @endif
                                            @elseif ($hampirPenuh)
                                                {{ $sisa }} slot tersisa (Hampir Penuh!)
                                            @else
                                                {{ $sisa }} slot tersisa (Total {{ $e['kuota'] }})
                                            @endif
                                        </span>
                                    </div>

                                    <div class="mt-1.5 h-1.5 w-full overflow-hidden rounded-full bg-[#FFE3E3]">
                                        <div class="h-full rounded-full {{ $hampirPenuh ? 'bg-[#A43B60]' : 'bg-[#75000F]' }}"
                                            style="width: {{ $persenTerisi }}%">
                                        </div>
                                    </div>
                                </div>

                                {{-- Avatar dan tombol aksi --}}
                                <div class="mt-1">
                                    <div class="flex min-w-0 items-center">
                                        @foreach ($e['avatar'] as $i => $huruf)
                                            <span class="{{ $i ? '-ml-2' : '' }} flex h-7 w-7 shrink-0 items-center justify-center rounded-full border-2 border-white bg-[#FFC9CE] text-[9px] font-bold">
                                                {{ $huruf }}
                                            </span>
                                        @endforeach

                                        @if ($e['lainnya'] > 0)
                                            <span class="ml-2 text-[11px] text-[#79545C]">+{{ $e['lainnya'] }} lainnya</span>
                                        @elseif ($e['terdaftar'] === 0)
                                            <span class="text-[11px] text-[#79545C]">Belum ada peserta</span>
                                        @endif
                                    </div>

                                </div>
                                <div class="fomo-event-actions {{ $kunciTab === 'aktif' ? 'is-active' : '' }}">
                                    <a href="{{ $urlEvent }}" class="fomo-event-detail">
                                        Lihat Detail Kegiatan {!! $ikon('chevron', 'h-3.5 w-3.5 shrink-0') !!}
                                    </a>
                                    @if ($kunciTab === 'aktif')
                                        <button type="button" data-kelola
                                            data-slug="{{ $e['slug'] }}"
                                            data-judul="{{ $e['judul'] }}"
                                            data-gambar="{{ $gambarUrl }}"
                                            data-tanggal="{{ $e['tanggal'] }}"
                                            data-jam="{{ $e['jam'] }}"
                                            data-terdaftar="{{ $e['terdaftar'] }}"
                                            data-hadir="{{ $e['hadir'] }}"
                                            data-penjualan="{{ $rp($e['terdaftar'] * $e['harga']) }}"
                                            data-url="{{ $urlEvent }}"
                                            data-url-share="{{ route('event.detail', ['slug' => $e['slug']]) }}"
                                            data-url-edit="{{ route('penyelenggara.kegiatan.edit', $e['slug']) }}"
                                            data-url-peserta="{{ route('penyelenggara.kegiatan.peserta', $e['slug']) }}"
                                            data-url-selesai="{{ route('penyelenggara.kegiatan.selesai', $e['slug']) }}"
                                            data-url-hapus="{{ route('penyelenggara.kegiatan.hapus', $e['slug']) }}"
                                            class="fomo-event-primary" aria-label="Kelola Kegiatan" title="Kelola Kegiatan" aria-haspopup="dialog" aria-controls="modalKelola">
                                            {!! $ikon('roda', 'h-5 w-5') !!}
                                        </button>
                                    @else
                                            <a href="{{ route('penyelenggara.kegiatan.peserta', $e['slug']) }}"
                                                class="fomo-event-primary">
                                                Kelola &amp; Rekap Peserta
                                            </a>

                                            {{-- Pencairan hanya untuk event berbayar --}}
                                            @if ($e['harga'] > 0)
                                                <a href="{{ route('penyelenggara.pendapatan') }}"
                                                    class="fomo-event-payout">
                                                    Pencairan
                                                </a>
                                            @endif
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <p data-kosong class="hidden host-card p-8 text-center text-sm text-[#79545C]">
                    Tidak ada kegiatan yang sesuai dengan pencarianmu.
                </p>
            </div>
        @endforeach
    </main>

    {{-- Footer --}}
    @include('penyelenggara.partials.footer-penyelenggara')

    {{-- Modal Kelola Kegiatan --}}
<div id="modalKelola"
    class="fixed inset-0 z-[9999] hidden items-center justify-center bg-[#2B0007]/50 p-4 backdrop-blur-[3px]"
    role="dialog"
    aria-modal="true"
    aria-labelledby="judulKelola">

    <div data-dialog tabindex="-1"
        class="modal-box relative flex w-[520px] max-w-full
               animate-[modalMasuk_0.2s_ease-out]
               flex-col overflow-hidden rounded-3xl bg-white
               shadow-2xl outline-none">

        {{-- Header popup --}}
        <div class="flex shrink-0 items-start justify-between
                    gap-4 px-5 pb-5 pt-6 sm:px-7">

            <div>
                <h2 id="judulKelola"
                    class="text-xl font-extrabold tracking-tight text-[#75000F]">
                    Kelola Kegiatan
                </h2>

                <p class="mt-1 text-xs text-[#79545C]">
                    Atur dan pantau kegiatanmu.
                </p>
            </div>

            <button type="button"
                data-tutup="modalKelola"
                aria-label="Tutup"
                class="flex h-8 w-8 shrink-0 items-center
                       justify-center rounded-full bg-[#F8EDF0]
                       text-[#75000F] transition hover:bg-[#FFE3E3]">

                {!! $ikon('tutup', 'h-4 w-4', '2') !!}
            </button>

        </div>

        {{-- Konten popup --}}
        <div class="scroll-tipis min-h-0 flex-1 overflow-y-auto
                    overscroll-contain px-5 pb-6 sm:px-7">

            {{-- Ringkasan kegiatan --}}
            <div class="flex items-center gap-4 rounded-2xl
                        bg-[#FFF5F5] p-4">

                <img id="kelolaGambar"
                    src=""
                    alt="Banner kegiatan"
                    class="shrink-0 rounded-xl object-contain"
                    onerror="this.onerror=null;this.src='{{ $logo }}';">

                <div class="min-w-0 flex-1 [overflow-wrap:anywhere]">

                    <div class="mb-2 flex items-center gap-1.5">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#278052]"></span>
                        <span class="text-[10px] font-semibold text-[#278052]">
                            Aktif
                        </span>
                    </div>

                    <p id="kelolaJudul"
                        class="text-base font-bold leading-snug text-[#3B0A12]">
                    </p>

                    <p class="mt-2 flex items-start gap-1.5
                              text-[11px] leading-relaxed text-[#79545C]">

                        {!! $ikon('kalender', 'h-3.5 w-3.5 shrink-0') !!}

                        <span id="kelolaWaktu"></span>
                    </p>

                </div>
            </div>

            {{-- Statistik kegiatan --}}
            <div class="mt-4 grid grid-cols-2 gap-3">

                <div class="rounded-xl border border-[#EBDDE0] p-4">

                    <p class="text-[11px] font-medium text-[#79545C]">
                        Peserta terdaftar
                    </p>

                    <p id="kelolaTerdaftar"
                        class="mt-2 text-xl font-extrabold text-[#75000F]">
                        0
                    </p>

                </div>

                <div class="rounded-xl border border-[#EBDDE0] p-4">

                    <p class="text-[11px] font-medium text-[#79545C]">
                        Estimasi penjualan
                    </p>

                    <p id="kelolaPenjualan"
                        class="mt-2 break-words text-xl font-extrabold text-[#75000F]">
                        Rp 0
                    </p>

                </div>

            </div>

            {{-- Menu pengelolaan --}}
            <p class="mb-2 mt-6 text-[10px] font-bold
                      uppercase tracking-widest text-[#79545C]">
                Pengelolaan Kegiatan
            </p>

            <div class="divide-y divide-[#F1E5E8]">

                {{-- Edit kegiatan --}}
                <a href="#" id="btnEditKegiatan"
                    class="group flex items-center gap-3 rounded-xl
                           px-2 py-3.5 transition hover:bg-[#FFF5F5]">

                    <span class="flex h-10 w-10 shrink-0 items-center
                                 justify-center rounded-xl bg-[#FFF0F2]
                                 text-[#75000F]">

                        {!! $ikon('edit', 'h-5 w-5') !!}

                    </span>

                    <span class="min-w-0 flex-1">
                        <span class="block text-[13px] font-bold text-[#3B0A12]">
                            Edit Kegiatan
                        </span>

                        <span class="mt-1 block text-[11px] text-[#79545C]">
                            Ubah informasi jika belum ada peserta terdaftar.
                        </span>
                    </span>

                    {!! $ikon('chevron', 'h-4 w-4 shrink-0 text-[#927D83]') !!}

                </a>

                {{-- Kelola peserta --}}
                <a href="#" id="btnLihatPeserta"
                    class="group flex items-center gap-3 rounded-xl
                           px-2 py-3.5 transition hover:bg-[#FFF5F5]">

                    <span class="flex h-10 w-10 shrink-0 items-center
                                 justify-center rounded-xl bg-[#FFF0F2]
                                 text-[#75000F]">

                        {!! $ikon('peserta', 'h-5 w-5') !!}

                    </span>

                    <span class="min-w-0 flex-1">
                        <span class="block text-[13px] font-bold text-[#3B0A12]">
                            Kelola Peserta
                        </span>

                        <span class="mt-1 block text-[11px] text-[#79545C]">
                            Kelola pendaftaran, check-in, dan ekspor CSV.
                        </span>
                    </span>

                    {!! $ikon('chevron', 'h-4 w-4 shrink-0 text-[#927D83]') !!}

                </a>

                {{-- Salin tautan --}}
                <button type="button" id="btnSalinTautan"
                    class="group flex w-full items-center gap-3 rounded-xl
                           px-2 py-3.5 text-left transition hover:bg-[#FFF5F5]">

                    <span class="flex h-10 w-10 shrink-0 items-center
                                 justify-center rounded-xl bg-[#FFF0F2]
                                 text-[#75000F]">

                        {!! $ikon('bagikan', 'h-5 w-5') !!}

                    </span>

                    <span class="min-w-0 flex-1">
                        <span class="block text-[13px] font-bold text-[#3B0A12]">
                            Bagikan Kegiatan
                        </span>

                        <span class="mt-1 block text-[11px] text-[#79545C]">
                            Bagikan acara melalui media sosial atau salin tautan.
                        </span>
                    </span>

                    {!! $ikon('chevron', 'h-4 w-4 shrink-0 text-[#927D83]') !!}

                </button>

            </div>

            {{-- Tindakan akhir --}}
            <div class="mt-5 space-y-3 border-t border-[#EBDDE0] pt-5">

                <button type="button" id="btnSelesaikan"
                    class="flex w-full items-center justify-center
                           gap-2 rounded-xl bg-[#75000F] px-4 py-3.5
                           text-[13px] font-semibold text-white
                           transition hover:bg-[#5E000C]">

                    {!! $ikon('cek-bulat', 'h-4 w-4') !!}

                    Selesaikan Kegiatan

                </button>

                <button type="button" id="btnHapus"
                    class="flex w-full items-center justify-center
                           gap-2 rounded-xl px-4 py-2.5
                           text-xs font-semibold text-[#B4002B]
                           transition hover:bg-[#FFF0F2]">

                    {!! $ikon('sampah', 'h-4 w-4') !!}

                    Hapus Kegiatan

                </button>

            </div>

        </div>
    </div>
</div>

    {{-- Modal Bagikan Acara --}}
    <div id="modalBagikan" class="fixed inset-0 hidden items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="judulBagikan">
        <div data-dialog tabindex="-1" class="modal-box share-box animate-[modalMasuk_0.2s_ease-out] outline-none">
            <div class="share-head">
                <span class="share-head-icon">{!! $ikon('bagikan', 'h-5 w-5') !!}</span>
                <div class="min-w-0"><h2 id="judulBagikan">Bagikan Acara</h2><p>Pilih platform untuk membagikan acara ini</p></div>
                <button type="button" class="share-close" data-tutup="modalBagikan" aria-label="Tutup">{!! $ikon('tutup', 'h-6 w-6') !!}</button>
            </div>
            <div class="share-grid">
                <button type="button" class="share-option" data-share-platform="whatsapp"><span class="share-icon" style="background:#E4F5E9;color:#16CC63"><svg style="width: 28px; height: 28px; color: #25D366;" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"></path></svg></span><span>WhatsApp</span></button>
                <button type="button" class="share-option" data-share-platform="instagram"><span class="share-icon" style="background:#FBE6EF;color:#EC2868"><svg style="width: 28px; height: 28px; color: #E1306C;" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"></path></svg></span><span>Instagram</span></button>
                <button type="button" class="share-option" data-share-platform="facebook"><span class="share-icon" style="background:#E5EEFF;color:#1877F2"><svg style="width: 28px; height: 28px; color: #1877F2;" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"></path></svg></span><span>Facebook</span></button>
                <button type="button" class="share-option" data-share-platform="telegram"><span class="share-icon" style="background:#E1F2F9;color:#209BD0"><svg style="width: 28px; height: 28px; color: #229ED9;" fill="currentColor" viewBox="0 0 24 24"><path d="M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z"></path></svg></span><span>Telegram</span></button>
                <button type="button" class="share-option" data-share-platform="x"><span class="share-icon" style="background:#EFEFEF;color:#111111"><svg style="width: 24px; height: 24px; color: #000;" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"></path></svg></span><span>X</span></button>
                <button type="button" class="share-option" data-share-platform="more"><span class="share-icon" style="background:#F0E1E3;color:#75000F"><svg style="width: 28px; height: 28px; color: #75000F;" fill="currentColor" viewBox="0 0 24 24"><path d="M6 10c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zm12 0c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zm-6 0c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2z"></path></svg></span><span>Lainnya</span></button>
            </div>
            <div style="border-top:1px solid #EBDDE0;padding-top:20px">
                <button type="button" id="btnCopyBagikan" class="share-copy"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 13a4 4 0 0 0 6 0l4-4a4 4 0 0 0-6-6l-2 2M14 11a4 4 0 0 0-6 0l-4 4a4 4 0 0 0 6 6l2-2"/></svg>Salin Tautan</button>
                <p id="shareStatus" role="status" class="mt-2 text-center text-xs text-[#79545C]" hidden></p>
                <input id="shareManual" aria-label="Tautan acara untuk disalin" readonly hidden class="mt-2 w-full rounded-lg border border-[#EBC7D0] bg-white p-2 text-xs" />
            </div>
        </div>
    </div>

    {{-- Modal Konfirmasi Hapus --}}
    <div id="modalHapus" class="fixed inset-0 z-[10000] hidden items-center justify-center bg-[#2B0007]/60 p-4 backdrop-blur-[2px]" role="dialog" aria-modal="true" aria-labelledby="judulHapus">
        <div data-dialog tabindex="-1" class="modal-box relative w-full max-w-[440px] animate-[modalMasuk_0.2s_ease-out] overflow-y-auto rounded-3xl bg-white p-6 shadow-2xl outline-none sm:p-8">
            <button type="button" data-tutup="modalHapus" aria-label="Tutup" class="absolute right-5 top-5 flex h-8 w-8 items-center justify-center rounded-full bg-[#FFF0F2] text-[#75000F]">
                {!! $ikon('tutup', 'h-4 w-4', '2') !!}
            </button>
            <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-[#FFF0F2] text-[#B4002B]">{!! $ikon('sampah', 'h-7 w-7') !!}</span>
            <h2 id="judulHapus" class="mt-4 text-center text-lg font-extrabold text-[#75000F]">Hapus Kegiatan?</h2>
            <p class="mt-3 text-center text-xs leading-relaxed text-[#79545C]">Apakah kamu yakin ingin menghapus <strong id="hapusJudul" class="text-[#75000F]"></strong>? Kegiatan dengan peserta terdaftar tidak dapat dihapus.</p>
            <div class="mt-6 grid grid-cols-2 gap-3">
                <button type="button" data-tutup="modalHapus" class="rounded-xl border border-[#EBC7D0] py-3 text-xs font-semibold text-[#75000F] hover:bg-[#FFF5F5]">Batal</button>
                <button type="button" id="btnYaHapus" class="rounded-xl bg-[#B4002B] py-3 text-xs font-semibold text-white hover:bg-[#900022]">Ya, Hapus</button>
            </div>
        </div>
    </div>

    {{-- Modal Tandai Selesai --}}
    <div id="modalSelesai"
        class="fixed inset-0 z-[10000] hidden items-center justify-center bg-[#2B0007]/60 p-4 backdrop-blur-[2px] sm:py-6"
        role="dialog" aria-modal="true" aria-labelledby="judulSelesai">

        <div data-dialog tabindex="-1"
            class="modal-box relative w-full max-w-[520px] animate-[modalMasuk_0.2s_ease-out] overflow-y-auto overscroll-contain rounded-3xl bg-white px-8 pb-8 pt-9 shadow-2xl outline-none">

            <button type="button" data-tutup="modalSelesai" aria-label="Tutup"
                class="absolute right-5 top-5 flex h-8 w-8 items-center justify-center rounded-full bg-[#FFE3E3] transition hover:bg-[#FFD3D3]">
                {!! $ikon('tutup', 'h-4 w-4', '2') !!}
            </button>

            <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-[#DDF5E3] text-[#1E9E4F]">
                {!! $ikon('cek-bulat', 'h-7 w-7') !!}
            </span>

            <h2 id="judulSelesai" class="mt-4 text-center text-lg font-extrabold tracking-tight">
                Tandai Kegiatan Telah Selesai?
            </h2>

            <p class="mx-auto mt-3 max-w-md text-center text-xs leading-relaxed text-[#79545C]">
                Apakah kegiatan <strong id="selesaiJudul" class="text-[#75000F]"></strong> telah berakhir?
                Status event akan ditutup menjadi <strong class="text-[#75000F]">“Selesai”</strong>,
                presensi ditutup, dan rekapitulasi data kehadiran otomatis dikirim.
            </p>

            <dl class="mt-5 divide-y divide-[#FFD0D5] overflow-hidden rounded-2xl border border-[#EBC7D0] bg-[#FFF1F0] text-xs">
                <div class="flex items-start justify-between gap-6 px-4 py-3">
                    <dt class="shrink-0 text-[#79545C]">Event</dt>
                    <dd id="selesaiEvent" class="text-right font-bold"></dd>
                </div>
                <div class="flex items-start justify-between gap-6 px-4 py-3">
                    <dt class="shrink-0 text-[#79545C]">Tanggal Pelaksanaan</dt>
                    <dd id="selesaiTanggal" class="text-right font-bold"></dd>
                </div>
                <div class="flex items-start justify-between gap-6 px-4 py-3">
                    <dt class="shrink-0 text-[#79545C]">Total Peserta Hadir</dt>
                    <dd id="selesaiHadir" class="text-right font-bold text-[#1E8A4C]"></dd>
                </div>
                <div class="flex items-start justify-between gap-6 px-4 py-3">
                    <dt class="shrink-0 text-[#79545C]">Total Penjualan Tiket</dt>
                    <dd class="text-right">
                        <span id="selesaiPenjualan" class="block font-bold"></span>
                        <span id="selesaiCatatan" class="mt-0.5 block text-[10px] text-[#79545C]">
                            (Siap dicairkan H+1)
                        </span>
                    </dd>
                </div>
            </dl>

            <div class="mt-6 grid grid-cols-2 gap-3">
                <button type="button" data-tutup="modalSelesai"
                    class="rounded-full border border-[#EBC7D0] bg-white py-3 text-xs font-semibold transition hover:bg-[#FFF1F0]">
                    Batal
                </button>
                <button type="button" id="btnYaSelesai"
                    class="rounded-full bg-[#75000F] py-3 text-xs font-semibold text-white shadow-[0_8px_20px_rgba(114,0,17,0.25)] transition hover:bg-[#5E000C]">
                    Ya, Selesaikan Kegiatan
                </button>
            </div>
        </div>
    </div>

    {{-- Toast --}}
    <div id="toast"
        class="pointer-events-none fixed bottom-6 left-1/2 z-[10001] hidden -translate-x-1/2 rounded-full bg-[#75000F] px-5 py-2.5 text-xs font-semibold text-white shadow-lg">
    </div>

    <script>
        const $ = id => document.getElementById(id);

        // =========================
        // Tab, pencarian, pengurutan
        // =========================
        const tabs = document.querySelectorAll('[data-tab]');
        const panels = document.querySelectorAll('[data-panel]');
        const kolomCari = $('kolomCari');
        const urutkan = $('urutkan');

        const kelasTabAktif = ['bg-[#75000F]', 'text-white'];
        const kelasTabNonaktif = ['text-[#75000F]'];

        function terapkan() {
            const kata = kolomCari.value.trim().toLowerCase();
            const mode = urutkan.value;

            panels.forEach(panel => {
                const wadah = panel.querySelector('[data-daftar]');
                const kartu = Array.from(panel.querySelectorAll('[data-kartu]'));

                kartu.sort((a, b) => {
                    if (mode === 'peserta') return Number(b.dataset.terdaftar) - Number(a.dataset.terdaftar);
                    if (mode === 'nama') return a.dataset.nama.localeCompare(b.dataset.nama);

                    return panel.dataset.panel === 'selesai'
                        ? b.dataset.tanggal.localeCompare(a.dataset.tanggal)
                        : a.dataset.tanggal.localeCompare(b.dataset.tanggal);
                });

                let tampil = 0;

                kartu.forEach(item => {
                    const cocok = kata === '' || item.dataset.cari.includes(kata);
                    item.classList.toggle('hidden', !cocok);
                    if (cocok) tampil++;
                    wadah.appendChild(item);
                });

                panel.querySelector('[data-kosong]').classList.toggle('hidden', tampil !== 0);
            });
        }

        tabs.forEach(tab => {
            tab.addEventListener('click', () => {
                tabs.forEach(t => {
                    const aktif = t === tab;
                    t.setAttribute('aria-pressed', String(aktif));
                    t.classList.remove(...kelasTabAktif, ...kelasTabNonaktif);
                    t.classList.add(...(aktif ? kelasTabAktif : kelasTabNonaktif));
                });

                panels.forEach(panel => {
                    panel.classList.toggle('hidden', panel.dataset.panel !== tab.dataset.tab);
                });
            });
        });

        kolomCari.addEventListener('input', terapkan);
        urutkan.addEventListener('change', terapkan);
        terapkan();

        // =========================
        // Toast
        // =========================
        const toast = $('toast');
        let waktuToast;

        function tampilToast(teks) {
            toast.textContent = teks;
            toast.classList.remove('hidden');
            clearTimeout(waktuToast);
            waktuToast = setTimeout(() => toast.classList.add('hidden'), 2500);
        }

        // =========================
        // Modal
        // =========================
        const modalKelola = $('modalKelola');
        const modalSelesai = $('modalSelesai');
        const modalHapus = $('modalHapus');
        const modalBagikan = $('modalBagikan');
        const semuaModal = [modalKelola, modalSelesai, modalHapus, modalBagikan].filter(Boolean);

        // Demo: kegiatan dengan peserta tidak boleh dihapus.
        const blokirHapusJikaAdaPeserta = true;

        let kegiatanDipilih = null;
        let pemicuFokus = null;

        const adaModalTerbuka = () => semuaModal.some(m => !m.classList.contains('hidden'));

        function bukaModal(modal) {
            if (!modal) return;
            if (!adaModalTerbuka()) pemicuFokus = document.activeElement;

            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.classList.add('overflow-hidden');
            modal.querySelector('[data-dialog]')?.focus({ preventScroll: true });
        }

        function tutupModal(modal) {
            if (!modal || modal.classList.contains('hidden')) return;

            modal.classList.add('hidden');
            modal.classList.remove('flex');

            if (!adaModalTerbuka()) {
                document.body.classList.remove('overflow-hidden');
                pemicuFokus?.focus?.({ preventScroll: true });
            }
        }

        // Tombol tutup (X / Batal) dan klik area gelap, untuk semua modal
        document.querySelectorAll('[data-tutup]').forEach(btn => {
            btn.addEventListener('click', () => tutupModal($(btn.dataset.tutup)));
        });

        semuaModal.forEach(modal => {
            modal.addEventListener('click', e => {
                if (e.target === modal) tutupModal(modal);
            });
        });

        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') {
                const modal = [...semuaModal].reverse().find(m => !m.classList.contains('hidden'));
                if (modal) { e.preventDefault(); tutupModal(modal); }
            }
            if (e.key === 'Tab') {
                const modal = [...semuaModal].reverse().find(m => !m.classList.contains('hidden'));
                if (!modal) return;
                const fokus = [...modal.querySelectorAll('a[href], button:not([disabled]), input:not([disabled]), [tabindex="0"]')].filter(el => el.getClientRects().length);
                if (!fokus.length) return;
                const awal = fokus[0], akhir = fokus[fokus.length - 1];
                if (e.shiftKey && (document.activeElement === awal || !fokus.includes(document.activeElement))) { e.preventDefault(); akhir.focus(); }
                else if (!e.shiftKey && (document.activeElement === akhir || !fokus.includes(document.activeElement))) { e.preventDefault(); awal.focus(); }
            }
        });

        // Buka modal kelola
        document.querySelectorAll('[data-kelola]').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                kegiatanDipilih = btn.dataset;

                $('kelolaGambar').src = kegiatanDipilih.gambar;
                $('kelolaJudul').textContent = kegiatanDipilih.judul;
                $('kelolaWaktu').textContent = kegiatanDipilih.tanggal + ' • ' + kegiatanDipilih.jam;
                $('kelolaTerdaftar').textContent = kegiatanDipilih.terdaftar || '0';
                $('kelolaPenjualan').textContent = kegiatanDipilih.penjualan || 'Rp 0';          
                $('btnEditKegiatan').href = kegiatanDipilih.urlEdit;
                $('btnLihatPeserta').href = kegiatanDipilih.urlPeserta;

                bukaModal(modalKelola);
            });
        });

        // Bagikan acara menggunakan tautan detail publik, bukan halaman host.
        function shareUrl() {
            return new URL(kegiatanDipilih.urlShare, window.location.origin).href;
        }
        function shareStatus(message) {
            $('shareStatus').textContent = message;
            $('shareStatus').hidden = false;
        }
        async function copyShare() {
            const url = shareUrl();
            try {
                await navigator.clipboard.writeText(url);
                $('shareManual').hidden = true;
                shareStatus('Tautan berhasil disalin!');
                return true;
            } catch (_) {
                const input = $('shareManual');
                input.value = url;
                input.hidden = false;
                input.focus(); input.select();
                shareStatus('Salin tautan yang terpilih secara manual.');
                return false;
            }
        }
        $('btnSalinTautan').addEventListener('click', () => {
            if (!kegiatanDipilih) return;
            $('shareStatus').hidden = true;
            $('shareManual').hidden = true;
            tutupModal(modalKelola);
            bukaModal(modalBagikan);
        });
        $('btnCopyBagikan').addEventListener('click', copyShare);
        modalBagikan.querySelectorAll('[data-share-platform]').forEach(button => {
            button.addEventListener('click', async () => {
                if (!kegiatanDipilih) return;
                const url = shareUrl();
                const title = kegiatanDipilih.judul;
                const u = encodeURIComponent(url), t = encodeURIComponent(title);
                const platform = button.dataset.sharePlatform;
                const links = {
                    whatsapp: 'https://wa.me/?text=' + encodeURIComponent(title + '\n' + url),
                    facebook: 'https://www.facebook.com/sharer/sharer.php?u=' + u,
                    telegram: 'https://t.me/share/url?url=' + u + '&text=' + t,
                    x: 'https://twitter.com/intent/tweet?url=' + u + '&text=' + t
                };
                if (links[platform]) { window.open(links[platform], '_blank', 'noopener,noreferrer'); return; }
                if (platform === 'instagram') {
                    if (await copyShare()) shareStatus('Tautan disalin. Tempel di DM atau Story Instagram.');
                    return;
                }
                if (navigator.share) {
                    try { await navigator.share({title, url}); }
                    catch (error) { if (error.name !== 'AbortError') await copyShare(); }
                } else await copyShare();
            });
        });

        // Hapus kegiatan
        $('btnHapus').addEventListener('click', () => {
            if (!kegiatanDipilih) return;

            $('hapusJudul').textContent = kegiatanDipilih.judul;
            tutupModal(modalKelola);
            bukaModal(modalHapus);
        });

        $('btnYaHapus').addEventListener('click', async () => {
            if (!kegiatanDipilih) return;

            if (blokirHapusJikaAdaPeserta && Number(kegiatanDipilih.terdaftar) > 0) {
                tutupModal(modalHapus);
                tampilToast('Tidak dapat dihapus: sudah ada peserta terdaftar');
                return;
            }

            const btn = $('btnYaHapus');
            const labelAwal = btn.textContent.trim();
            btn.disabled = true;
            btn.textContent = 'Menghapus...';

            try {
                const res = await fetch(kegiatanDipilih.urlHapus, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': @json(csrf_token())
                    }
                });

                const data = await res.json().catch(() => ({}));
                if (!res.ok || !data.success) {
                    throw new Error(data.message || 'Gagal menghapus kegiatan.');
                }

                tutupModal(modalHapus);
                tampilToast(data.message || 'Kegiatan berhasil dihapus');
                setTimeout(() => window.location.reload(), 600);
            } catch (err) {
                tutupModal(modalHapus);
                tampilToast(err.message || 'Terjadi kesalahan saat menghapus kegiatan');
            } finally {
                btn.disabled = false;
                btn.textContent = labelAwal;
            }
        });

        // Selesaikan kegiatan
        $('btnSelesaikan').addEventListener('click', () => {
            if (!kegiatanDipilih) return;

            const hadir = Number(kegiatanDipilih.hadir);
            const total = Number(kegiatanDipilih.terdaftar);
            const persenHadir = total > 0 ? Math.round(hadir / total * 100) : 0;

            $('selesaiJudul').textContent = kegiatanDipilih.judul;
            $('selesaiEvent').textContent = kegiatanDipilih.judul;
            $('selesaiTanggal').textContent = kegiatanDipilih.tanggal;
            $('selesaiHadir').textContent = hadir + ' / ' + total + ' Peserta (' + persenHadir + '%)';
            $('selesaiPenjualan').textContent = kegiatanDipilih.penjualan;
            $('selesaiCatatan').classList.toggle('hidden', kegiatanDipilih.penjualan === 'Rp 0');

            tutupModal(modalKelola);
            bukaModal(modalSelesai);
        });

        $('btnYaSelesai').addEventListener('click', async () => {
            if (!kegiatanDipilih) return;

            const btn = $('btnYaSelesai');
            const labelAwal = btn.textContent.trim();
            btn.disabled = true;
            btn.textContent = 'Menyimpan...';

            try {
                const res = await fetch(kegiatanDipilih.urlSelesai, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': @json(csrf_token())
                    }
                });

                const data = await res.json().catch(() => ({}));
                if (!res.ok || !data.success) {
                    throw new Error(data.message || 'Gagal menyelesaikan kegiatan.');
                }

                tutupModal(modalSelesai);
                tampilToast(data.message || 'Kegiatan berhasil ditandai selesai');
                setTimeout(() => window.location.reload(), 600);
            } catch (err) {
                tutupModal(modalSelesai);
                tampilToast(err.message || 'Terjadi kesalahan saat menyelesaikan kegiatan');
            } finally {
                btn.disabled = false;
                btn.textContent = labelAwal;
            }
        });
    </script>
    @include('penyelenggara.partials.popup-sukses')
</body>
</html>