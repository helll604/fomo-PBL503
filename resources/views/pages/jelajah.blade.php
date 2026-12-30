<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.favicon')
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Jelajah Event - FOMO</title>

    @includeIf('partials.favicon')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* Warna FOMO dan tata letak halaman Jelajah. */
        body.fomo-jelajah-page {
            background: #FFF5F5;
            color: #75000F;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .fomo-explore {
            --brand: #75000F;
            --page: #FFF5F5;
            --surface: #FFFFFF;
            --muted: #9B2C4A;
            --icon: #FFF0F2;
            --border: #EBC7D0;
            --soft-border: #F3DDE2;
            --card-gap: 24px;
            width: 100%;
            max-width: 1480px;
            margin: 0 auto;
            /* Memberi ruang bagi navbar FOMO yang sudah ada. */
            padding: 100px 56px 48px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--brand);
            font-weight: 400;
            font-size: 14px;
            line-height: 1.55;
        }

        .fomo-explore *,
        .fomo-explore *::before,
        .fomo-explore *::after { box-sizing: border-box; font-family: inherit; }

        .fomo-explore [hidden] { display: none !important; }
        .fomo-explore h1, .fomo-explore h2, .fomo-explore h3,
        .fomo-explore p { margin: 0; }
        .fomo-explore a { text-decoration: none; }
        .fomo-explore button { font: inherit; cursor: pointer; }
        .fomo-explore button:disabled { opacity: .4; cursor: default; }
        .fomo-explore :is(a, button, [tabindex]):focus-visible {
            outline: 2px solid var(--muted);
            outline-offset: 3px;
        }
        .fomo-explore svg {
            width: 17px;
            height: 17px;
            flex: 0 0 auto;
        }

        /* FILTER */
        .fomo-explore .event-filters {
            display: flex;
            align-items: center;
            gap: 8px;
            min-width: 0;
            overflow-x: auto;
            padding: 4px 2px 8px;
            scrollbar-width: none;
            overscroll-behavior-inline: contain;
        }

        .fomo-explore .event-filters::-webkit-scrollbar,
        .fomo-explore .event-carousel::-webkit-scrollbar {
            display: none;
        }

        .fomo-explore .filter-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 auto;
            min-height: 35px;
            padding: 7px 15px;
            border: 1px solid transparent;
            border-radius: 999px;
            color: var(--muted);
            background: var(--surface);
            font-size: 12px;
            font-weight: 400;
            line-height: 1.4;
            white-space: nowrap;
            transition: color .15s, border-color .15s, background .15s;
        }

        .fomo-explore .filter-pill:hover {
            border-color: var(--border);
        }

        .fomo-explore .filter-pill.is-active {
            background: var(--brand);
            border-color: var(--brand);
            color: var(--surface);
        }

        /* SECTION */
        .fomo-explore .event-section {
            margin: 28px 0 34px;
        }

        .fomo-explore .section-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            margin-bottom: 14px;
        }

        .fomo-explore .section-heading h2 {
            color: var(--brand);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: clamp(26px, 2.5vw, 36px);
            font-weight: 800;
            line-height: 1.3;
            letter-spacing: -.025em;
        }

        .fomo-explore .carousel-controls {
            display: flex;
            align-items: center;
            flex-shrink: 0;
            gap: 8px;
        }

        .fomo-explore .carousel-arrow {
            display: grid;
            place-items: center;
            width: 36px;
            height: 36px;
            padding: 0;
            border: 1px solid var(--border);
            border-radius: 50%;
            background: var(--surface);
            color: var(--brand);
            transition: background .15s, color .15s, border-color .15s;
        }

        .fomo-explore .carousel-arrow:not(:disabled):hover {
            background: var(--brand);
            border-color: var(--brand);
            color: var(--surface);
        }

        /* CAROUSEL: dipakai untuk Terpopuler dan Kegiatan Berakhir. */
        .fomo-explore .event-carousel {
            display: grid;
            grid-auto-flow: column;
            grid-auto-columns: calc((100% - 2 * var(--card-gap)) / 3);
            align-items: stretch;
            gap: var(--card-gap);
            min-width: 0;
            overflow-x: auto;
            overflow-y: hidden;
            padding: 2px 0 8px;
            scroll-snap-type: x mandatory;
            scroll-behavior: smooth;
            scrollbar-width: none;
            overscroll-behavior-inline: contain;
        }

        /* GRID: Jelajahi Semua Kegiatan — semua card tampil, tanpa geser & tanpa panah. */
        .fomo-explore .event-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            align-items: stretch;
            gap: var(--card-gap);
            min-width: 0;
        }

        .fomo-explore .event-carousel.is-empty,
        .fomo-explore .event-grid.is-empty {
            display: block;
            overflow: visible;
        }

        @media (pointer: fine) {
            .fomo-explore .event-carousel.is-draggable { cursor: grab; }
            .fomo-explore .event-carousel.is-dragging,
            .fomo-explore .event-carousel.is-dragging * {
                cursor: grabbing !important;
                user-select: none;
                -webkit-user-select: none;
            }
            .fomo-explore .event-carousel.is-dragging {
                scroll-behavior: auto;
                scroll-snap-type: none;
            }
        }

        /* EVENT CARD */
        .fomo-explore a.event-card {
            display: flex;
            flex-direction: column;
            min-width: 0;
            overflow: hidden;
            scroll-snap-align: start;
            border: 1px solid var(--soft-border);
            border-radius: 12px;
            background: var(--surface);
            color: var(--brand);
            cursor: pointer;
            -webkit-user-drag: none;
            transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease;
            -webkit-tap-highlight-color: transparent;
        }

        .fomo-explore a.event-card:hover {
            border-color: var(--border);
            box-shadow: 0 4px 12px rgba(117, 0, 15, .055);
        }

        .fomo-explore a.event-card:active {
            transform: scale(.98);
            box-shadow: 0 2px 6px rgba(117, 0, 15, .08);
        }

        .fomo-explore .event-poster {
            position: relative;
            display: block;
            width: 100%;
            aspect-ratio: 16 / 9;
            overflow: hidden;
            background: var(--icon);
        }

        .fomo-explore .event-poster img {
            display: block;
            width: 100%;
            height: 100%;
            pointer-events: none;
            -webkit-user-drag: none;
        }

        .fomo-explore .event-poster .object-cover { object-fit: cover; }
        .fomo-explore .event-poster .object-contain {
            object-fit: contain;
            padding: 24px;
        }

        .fomo-explore .event-category {
            position: absolute;
            top: 12px;
            left: 12px;
            max-width: calc(100% - 24px);
            padding: 6px 13px;
            border-radius: 999px;
            background: var(--surface);
            color: var(--brand);
            font-size: 12px;
            font-weight: 500;
            line-height: 1.3;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            box-shadow: 0 1px 4px rgba(117, 0, 15, .12);
        }

        .fomo-explore .event-ended {
            position: absolute;
            right: 10px;
            bottom: 10px;
            padding: 4px 9px;
            border-radius: 6px;
            background: #6F6F6F;
            color: #FFFFFF;
            font-size: 11px;
            font-weight: 400;
        }

        .fomo-explore .event-content {
            display: flex;
            flex-direction: column;
            flex: 1;
            min-width: 0;
            gap: 6px;
            padding: 14px 16px 15px;
        }

        .fomo-explore .event-meta {
            display: flex;
            align-items: flex-start;
            gap: 6px;
            color: var(--muted);
            font-size: 11px;
            font-weight: 400;
            line-height: 1.45;
        }

        .fomo-explore .event-meta svg {
            width: 13px;
            height: 13px;
            margin-top: 1px;
        }

        /* Hanya judul card yang bold. */
        .fomo-explore .event-title {
            display: -webkit-box;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 2;
            overflow: hidden;
            color: var(--brand);
            font-size: 16px;
            font-weight: 700;
            line-height: 1.4;
            letter-spacing: -.02em;
            overflow-wrap: anywhere;
        }

        .fomo-explore .event-desc {
            display: -webkit-box;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 2;
            overflow: hidden;
            min-height: 36px;
            color: var(--muted);
            font-size: 12px;
            font-weight: 400;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        .fomo-explore .event-price {
            display: flex;
            flex-direction: column;
            gap: 1px;
            margin-top: auto;
            padding-top: 9px;
            line-height: 1.45;
        }

        .fomo-explore .price-label {
            color: var(--muted);
            font-size: 11px;
            font-weight: 400;
        }

        .fomo-explore .price-value {
            color: var(--brand);
            font-size: 14px;
            font-weight: 400;
        }

        .fomo-explore .event-empty {
            padding: 20px 0;
            color: var(--muted);
            font-size: 13px;
            font-weight: 400;
        }

        /* CARD ABU-ABU untuk kegiatan yang sudah berakhir. */
        .fomo-explore a.event-card.is-ended {
            background: #F2F2F2;
            border-color: #DEDEDE;
            color: #8C8C8C;
        }

        .fomo-explore a.event-card.is-ended:hover {
            border-color: #DEDEDE;
            box-shadow: none;
        }

        .fomo-explore .is-ended .event-poster { background: #E4E4E4; }
        .fomo-explore .is-ended .event-poster img {
            filter: grayscale(1);
            opacity: .7;
        }

        .fomo-explore .is-ended .event-category {
            background: #EDEDED;
            color: #8C8C8C;
        }

        .fomo-explore .is-ended .event-title { color: #6F6F6F; }

        .fomo-explore .is-ended .event-meta,
        .fomo-explore .is-ended .event-desc,
        .fomo-explore .is-ended .price-label,
        .fomo-explore .is-ended .price-value {
            color: #8C8C8C;
        }

        /* TOMBOL KEGIATAN BERAKHIR: tanpa ikon; maroon saat dibuka. */
        .fomo-explore .past-toggle-wrap {
            display: flex;
            justify-content: center;
            margin: 3px 0 28px;
        }

        .fomo-explore .past-toggle {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 42px;
            padding: 10px 22px;
            border: 1px solid var(--border);
            border-radius: 999px;
            background: var(--surface);
            color: var(--brand);
            font-size: 12px;
            font-weight: 400;
            text-align: center;
            transition: background .15s, color .15s, border-color .15s;
        }

        .fomo-explore .past-toggle:hover {
            background: var(--icon);
        }

        .fomo-explore .past-toggle[aria-expanded="true"],
        .fomo-explore .past-toggle[aria-expanded="true"]:hover {
            background: var(--brand);
            border-color: var(--brand);
            color: var(--surface);
        }

        /* MOBILE — 2 card terlihat. */
        @media (max-width: 700px) {
            .fomo-explore {
                --card-gap: 12px;
                padding: 84px 16px 36px;
            }

            .fomo-explore .event-filters { gap: 7px; }
            .fomo-explore .filter-pill {
                min-height: 34px;
                padding: 7px 12px;
                font-size: 11px;
            }

            .fomo-explore .event-section { margin: 20px 0 27px; }
            .fomo-explore .section-heading { gap: 8px; margin-bottom: 12px; }
            .fomo-explore .section-heading h2 { font-size: 16px; }
            .fomo-explore .carousel-controls { gap: 6px; }
            .fomo-explore .carousel-arrow { width: 34px; height: 34px; }

            .fomo-explore .event-carousel {
                grid-auto-columns: calc((100% - var(--card-gap)) / 2);
            }

            .fomo-explore .event-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .fomo-explore .event-content { padding: 10px; }
            .fomo-explore .event-title { font-size: 13px; }
            .fomo-explore .event-meta { font-size: 10px; gap: 4px; }
            .fomo-explore .event-desc { font-size: 11px; min-height: 33px; }
            .fomo-explore .price-label { font-size: 10px; }
            .fomo-explore .price-value { font-size: 13px; }
            .fomo-explore .event-category {
                top: 8px;
                left: 8px;
                max-width: calc(100% - 16px);
                font-size: 10px;
                padding: 4px 9px;
            }
        }

        @media (max-width: 390px) {
            .fomo-explore {
                padding-left: 12px;
                padding-right: 12px;
            }
            .fomo-explore .section-heading h2 { font-size: 16px; }
            .fomo-explore .carousel-arrow { width: 30px; height: 30px; }
        }

        @media (prefers-reduced-motion: reduce) {
            .fomo-explore *,
            .fomo-explore *::before,
            .fomo-explore *::after {
                scroll-behavior: auto !important;
                transition: none !important;
            }
        }
    </style>
</head>
<body class="fomo-jelajah-page antialiased">

{{-- Navbar asli FOMO: tidak mengubah role peserta ataupun role tamu. --}}
@include(session('user.role') === 'peserta' ? 'partials.navbar-peserta' : 'partials.navbar-guest')

@php
    $tiket = request('tiket', request('ticket_type'));
    $kategori = request('kategori');
    $categories = $categories ?? collect();

    $logo = asset('images/logo-fomo.png');
    $onerror = "this.onerror=null;this.src=" . json_encode($logo) . ";this.classList.remove('object-cover');this.classList.add('object-contain');";

    $gambarSrc = fn ($event) => $event->gambar_url ?: $logo;
    $gambarClass = fn ($event) => $event->gambar_url ? 'object-cover' : 'object-contain';
    $harga = fn ($event) => $event->ticket_type === 'gratis'
        ? 'Gratis'
        : 'Rp ' . number_format($event->price, 0, ',', '.');

    $badgeKategori = function ($event) use ($kategori) {
        $first = $event->categories->first()->name ?? 'Lainnya';

        return $kategori
            ? ($event->categories->firstWhere('slug', $kategori)->name ?? $first)
            : $first;
    };

    $eventMendatang = $events->reject(fn ($event) => $event->isEnded())
        ->sortBy('start_at')
        ->values();

    $eventBerakhir = $events->filter(fn ($event) => $event->isEnded())
        ->sortByDesc('start_at')
        ->values();

    $eventTerpopuler = ($rekomendasi ?? collect())
        ->reject(fn ($event) => $event->isEnded())
        ->filter(function ($event) use ($tiket, $kategori) {
            $sesuaiTiket = !$tiket || $event->ticket_type === $tiket;
            $sesuaiKategori = !$kategori || $event->categories->contains('slug', $kategori);
            return $sesuaiTiket && $sesuaiKategori;
        })
        ->values();

    // 'carousel' => true: bisa digeser + panah. false: grid biasa, semua card tampil.
    $bagianEvent = [
        [
            'id' => 'terpopuler',
            'judul' => 'Terpopuler Pekan Ini',
            'data' => $eventTerpopuler,
            'carousel' => true,
            'kosong' => 'Belum ada kegiatan terpopuler pada kategori ini.',
        ],
        [
            'id' => 'mendatang',
            'judul' => 'Jelajahi Semua Kegiatan',
            'data' => $eventMendatang,
            'carousel' => false,
            'kosong' => 'Belum ada kegiatan yang berlangsung pada kategori ini.',
        ],
        [
            'id' => 'berakhir',
            'judul' => 'Kegiatan yang Sudah Berakhir',
            'data' => $eventBerakhir,
            'carousel' => false,
            'kosong' => 'Belum ada kegiatan yang sudah berakhir.',
        ],
    ];
@endphp

<main class="fomo-explore">

    {{-- ========== FILTER KATEGORI DAN HARGA ========== --}}
    @if (session('user.role') === 'peserta')
    <nav class="event-filters" aria-label="Filter kegiatan">
        <a href="{{ route('jelajah') }}"
           class="filter-pill {{ !$tiket && !$kategori ? 'is-active' : '' }}"
           @if(!$tiket && !$kategori) aria-current="true" @endif>
            Semua
        </a>

        <a href="{{ route('jelajah', ['tiket' => 'gratis']) }}"
           class="filter-pill {{ $tiket === 'gratis' && !$kategori ? 'is-active' : '' }}"
           @if($tiket === 'gratis' && !$kategori) aria-current="true" @endif>
            Gratis
        </a>

        <a href="{{ route('jelajah', ['tiket' => 'berbayar']) }}"
           class="filter-pill {{ $tiket === 'berbayar' && !$kategori ? 'is-active' : '' }}"
           @if($tiket === 'berbayar' && !$kategori) aria-current="true" @endif>
            Berbayar
        </a>

        @foreach ($categories as $category)
            <a href="{{ route('jelajah', ['kategori' => $category->slug]) }}"
               class="filter-pill {{ $kategori === $category->slug ? 'is-active' : '' }}"
               @if($kategori === $category->slug) aria-current="true" @endif>
                {{ $category->name }}
            </a>
        @endforeach
    </nav>
    @else
        @php
            $kategoriAktif = $kategori
                ? $categories->firstWhere('slug', $kategori)
                : null;

            $tiketAktif = in_array($tiket, ['gratis', 'berbayar'], true);
        @endphp

        @if ($tiketAktif || $kategoriAktif)
            <nav class="event-filters" aria-label="Filter aktif">

                @if ($tiketAktif)
                    <a href="{{ route('jelajah', request()->except(['tiket', 'ticket_type', 'page'])) }}"
                       class="filter-pill is-active"
                       aria-label="Hapus filter {{ ucfirst($tiket) }}">
                        {{ ucfirst($tiket) }} &nbsp;<span aria-hidden="true">×</span>
                    </a>
                @endif

                @if ($kategoriAktif)
                    <a href="{{ route('jelajah', request()->except(['kategori', 'page'])) }}"
                       class="filter-pill is-active"
                       aria-label="Hapus filter {{ $kategoriAktif->name }}">
                        {{ $kategoriAktif->name }} &nbsp;<span aria-hidden="true">×</span>
                    </a>
                @endif

            </nav>
        @endif
    @endif

    {{-- ========== TERPOPULER, SEMUA KEGIATAN, DAN SUDAH BERAKHIR ========== --}}
    @foreach ($bagianEvent as $bagian)
        @php
            $isBerakhir = $bagian['id'] === 'berakhir';
            $isCarousel = $bagian['carousel'];
        @endphp

<<<<<<< Updated upstream
        <p class="flex items-center gap-2 text-[11px] text-[#9B2C4A] md:text-xs">
            <span class="size-2 rounded-full bg-[#75000F]"></span>
            Menampilkan <span class="font-bold">{{ $events->count() }}</span> event
        </p>
    </div>

    {{-- ================= DAFTAR EVENT ================= --}}
    <div id="daftarEvent" class="mt-4 grid grid-cols-2 gap-3 max-[360px]:gap-[9px] md:mt-6 md:gap-6 lg:grid-cols-3">
        @forelse ($events as $e)
            @php
                $badgeE = $kategori
                    ? ($e->categories->firstWhere('slug', $kategori)->name ?? 'Umum')
                    : ($e->categories->first()->name ?? 'Umum');
            @endphp

            <article class="flex h-full min-w-0 flex-col overflow-hidden rounded-xl bg-white shadow-[0_3px_12px_rgba(117,0,15,.09)] transition duration-300 md:block md:h-auto md:rounded-2xl md:shadow-lg md:shadow-[#75000F]/10 md:hover:-translate-y-1 md:hover:shadow-xl">

                {{-- POSTER --}}
                <div class="relative overflow-hidden">
                    <img src="{{ $e->gambar_url ?: asset('images/logo-fomo.png') }}"
                         alt="{{ $e->title }}"
                         class="aspect-[16/9] w-full bg-[#FBD5DD] {{ $e->gambar_url ? 'object-cover' : 'object-contain p-6' }} transition duration-300 hover:scale-105"
                         onerror="this.onerror=null;this.src='{{ asset('images/logo-fomo.png') }}';this.classList.remove('object-cover');this.classList.add('object-contain','p-6');">

                    @if ($e->isEnded())
                        <div class="absolute inset-0 z-10 flex items-center justify-center bg-black/45">
                            <span class="rounded-full bg-[#FFF7EC] px-4 py-1.5 text-xs font-bold text-[#4A0510] shadow-md">
                                Event Berakhir
                            </span>
                        </div>
                    @endif

                    <span class="absolute left-[7px] top-[7px] z-20 max-w-[calc(100%-14px)] truncate rounded-full bg-[#FFF5F5]/95 px-[7px] py-1 text-[8px] font-semibold text-[#75000F] md:left-3 md:top-3 md:max-w-none md:px-3 md:py-1.5 md:text-xs">
                        {{ $badgeE }}
                    </span>
                </div>

                <div class="flex flex-1 flex-col p-2.5 max-[360px]:p-2 md:block md:p-5">

                    {{-- INFO: urutan mobile (judul dulu) dan desktop (tanggal dulu) diatur pakai order --}}
                    <div class="flex min-w-0 flex-1 flex-col pb-3 md:flex-none md:pb-0">

                        <h2 class="order-1 mb-1 line-clamp-2 min-h-9 text-[13px] font-bold leading-[1.4] text-[#4A0510] md:order-2 md:mb-0 md:mt-3 md:line-clamp-none md:min-h-0 md:text-base md:leading-6">
                            <a href="{{ route('event.detail', $e->share_slug) }}" class="transition hover:text-[#75000F] hover:underline">
                                {{ $e->title }}
                            </a>
                        </h2>

                        @if ($e->organizer)
                            <a href="{{ route('organizer.profile', ['id' => $e->organizer->id]) }}"
                               class="order-2 mb-1.5 inline-flex w-fit max-w-full items-center gap-1 truncate text-[10px] font-semibold text-[#75000F] hover:underline md:order-3 md:mt-1 md:mb-0 md:text-[11px]">
                                {{ $e->organizer->organizerProfile?->organization_name ?? $e->organizer->name }}
                            </a>
                        @endif

                        <p class="order-2 flex min-w-0 items-center gap-[5px] text-[11px] leading-normal text-[#9B2C4A] md:order-1 md:items-start md:gap-2 md:font-medium">
                            <svg class="size-3 shrink-0 md:hidden" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <rect x="3" y="5" width="18" height="16" rx="2"/>
                                <path stroke-linecap="round" d="M8 3v4M16 3v4M3 11h18"/>
                            </svg>
                            <svg class="mt-0.5 hidden size-3.5 shrink-0 md:block" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="9"/>
                                <path stroke-linecap="round" d="M12 7v5l3 2"/>
                            </svg>
                            <span class="truncate md:hidden">{{ $e->start_at->translatedFormat('d M Y') }}</span>
                            <span class="hidden md:inline">{{ $e->start_at->translatedFormat('l, d M Y • H:i') }} WIB</span>
                        </p>

                        {{-- Lokasi (mobile saja) --}}
                        <p class="order-3 mt-[5px] flex min-w-0 items-center gap-[5px] text-[11px] leading-normal text-[#9B2C4A] md:hidden">
                            <svg class="size-3 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1116 0z"/>
                                <circle cx="12" cy="10" r="2.5"/>
                            </svg>
                            <span class="truncate" title="{{ $e->location_detail }}">{{ $e->location_detail ?: 'Lokasi belum tersedia' }}</span>
                        </p>

                        {{-- Deskripsi (desktop saja) --}}
                        <p class="order-3 mt-2 line-clamp-2 text-xs leading-relaxed text-[#9B2C4A] max-md:hidden">{{ $e->description }}</p>
                    </div>

                    {{-- HARGA & DETAIL --}}
                    <div class="mt-auto flex flex-wrap items-end justify-between gap-1.5 border-t border-[#FCE3E8] pt-2.5 md:mt-5 md:flex-nowrap md:gap-3 md:pt-4">
                        <div>
                            <p class="text-[10px] text-[#9B2C4A]">Biaya Tiket</p>
                            <p class="mt-1 whitespace-nowrap text-xs font-extrabold text-[#75000F] max-[360px]:text-[11px] md:text-sm md:font-bold md:text-[#4A0510]">
                                {{ $e->ticket_type === 'gratis' ? 'Gratis' : 'Rp ' . number_format($e->price, 0, ',', '.') }}
                            </p>
                        </div>

                        <a href="{{ route('event.detail', $e->share_slug) }}"
                           class="inline-flex shrink-0 items-center gap-2 rounded-[7px] bg-[#75000F] px-[11px] py-2 text-[11px] font-semibold text-white transition hover:bg-[#5E000C] max-[360px]:px-[9px] max-[360px]:py-[7px] max-[360px]:text-[10px] md:rounded-full md:px-4 md:py-2.5 md:text-xs">
                            Detail
                            <svg class="hidden size-3.5 md:block" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m0 0l-6-6m6 6l-6 6"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </article>
        @empty
            <div class="col-span-full rounded-2xl bg-white px-4 py-8 text-center shadow-[0_10px_40px_rgba(117,0,15,0.06)] md:px-6 md:py-20">
                <div class="relative mx-auto mb-5 flex size-20 items-center justify-center rounded-full bg-[#FBD5DD]/50">
                    <div class="flex size-16 items-center justify-center rounded-full bg-[#FBD5DD]">
                        <svg class="size-8 text-[#E58BA0]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <rect x="3" y="5" width="18" height="16" rx="2"/>
                            <path stroke-linecap="round" d="M8 3v4M16 3v4M3 11h18M9 16l6-6M9 10l6 6"/>
                        </svg>
                    </div>
                    <div class="absolute bottom-0 right-0 flex size-7 items-center justify-center rounded-full bg-[#FBD5DD] shadow-sm">
                        <svg class="size-3.5 text-[#75000F]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m16 16 4 4"/>
                        </svg>
                    </div>
                </div>

                <h3 class="text-xl font-bold text-[#75000F]">Belum ada kegiatan yang cocok</h3>
                <p class="mx-auto mt-2 max-w-md text-sm leading-relaxed text-[#9B2C4A]">
                    Coba ubah kata kunci atau sesuaikan filter pencarianmu untuk menemukan acara komunitas lainnya.
                </p>

                <div class="mt-8 flex items-center justify-center">
                    <a href="{{ route('jelajah') }}" class="inline-flex items-center gap-2 rounded-full bg-[#FBD5DD] px-6 py-3 text-sm font-semibold text-[#75000F] transition hover:bg-[#F6BBCF]">
                        <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h5m-5 0a8 8 0 111 9"/>
                        </svg>
                        Reset Filter & Pencarian
                    </a>
                </div>
=======
        @if ($isBerakhir)
            <div class="past-toggle-wrap">
                <button type="button"
                        id="toggleEventBerakhir"
                        class="past-toggle"
                        aria-expanded="false"
                        aria-controls="section-berakhir">
                    <span id="teksEventBerakhir">Lihat Kegiatan yang Sudah Berakhir</span>
                </button>
>>>>>>> Stashed changes
            </div>
        @endif

        <section class="event-section"
                 id="section-{{ $bagian['id'] }}"
                 aria-labelledby="heading-{{ $bagian['id'] }}"
                 @if($isBerakhir) hidden @endif>

            <div class="section-heading">
                <h2 id="heading-{{ $bagian['id'] }}">{{ $bagian['judul'] }}</h2>

                {{-- Panah hanya ada di section carousel, dan hanya muncul jika card bisa digeser. --}}
                @if ($isCarousel)
                    <div class="carousel-controls" data-carousel-controls hidden>
                        <button type="button"
                                class="carousel-arrow"
                                data-carousel-prev
                                aria-label="Geser kegiatan ke kiri"
                                aria-controls="carousel-{{ $bagian['id'] }}">
                            <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                 stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m15 18-6-6 6-6"/>
                            </svg>
                        </button>

                        <button type="button"
                                class="carousel-arrow"
                                data-carousel-next
                                aria-label="Geser kegiatan ke kanan"
                                aria-controls="carousel-{{ $bagian['id'] }}">
                            <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                 stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m9 18 6-6-6-6"/>
                            </svg>
                        </button>
                    </div>
                @endif
            </div>

            <div class="{{ $isCarousel ? 'event-carousel' : 'event-grid' }} {{ $bagian['data']->isEmpty() ? 'is-empty' : '' }}"
                 id="carousel-{{ $bagian['id'] }}"
                 @if($isCarousel) data-carousel @endif
                 role="region"
                 aria-label="{{ $bagian['judul'] }}"
                 @if($isCarousel && $bagian['data']->isNotEmpty()) tabindex="0" @endif>

                @forelse ($bagian['data'] as $event)
                    <a href="{{ route('event.detail', $event->share_slug) }}"
                       class="event-card {{ $isBerakhir ? 'is-ended' : '' }}"
                       aria-label="Lihat detail {{ $event->title }}"
                       draggable="false">

                        <div class="event-poster">
                            <img src="{{ $gambarSrc($event) }}"
                                 alt="{{ $event->title }}"
                                 class="{{ $gambarClass($event) }}"
                                 loading="lazy"
                                 draggable="false"
                                 onerror="{{ $onerror }}">

                            <span class="event-category">
                                {{ $badgeKategori($event) }}
                            </span>

                            @if ($isBerakhir)
                                <span class="event-ended">Sudah berakhir</span>
                            @endif
                        </div>

                        <div class="event-content">

                            <p class="event-meta">
                                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                     stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="5" width="18" height="16" rx="2"/>
                                    <path d="M8 3v4M16 3v4M3 11h18"/>
                                </svg>
                                <span>
                                    {{ $event->start_at
                                        ? $event->start_at->translatedFormat('l, d M Y • H:i') . ' WIB'
                                        : 'Tanggal belum tersedia' }}
                                </span>
                            </p>

                            <h3 class="event-title">{{ $event->title }}</h3>

                            @if (filled($event->description))
                                <p class="event-desc">{{ strip_tags($event->description) }}</p>
                            @endif

<<<<<<< Updated upstream
                            <span class="absolute left-1.5 top-1.5 z-20 max-w-[calc(100%-12px)] truncate rounded-full bg-white/95 px-1.5 py-1 text-[8px] font-bold text-[#75000F] shadow-sm md:left-3 md:top-3 md:max-w-none md:px-3 md:text-[10px]">
                                {{ $badge }}
                            </span>

                            <span class="absolute bottom-1.5 right-1.5 z-20 rounded-full bg-[#75000F] px-[7px] py-1 text-[9px] font-bold text-white shadow-sm md:bottom-3 md:right-3 md:px-3 md:py-1.5 md:text-[10px]">
                                {{ $r->ticket_type === 'gratis' ? 'Gratis' : 'Rp ' . number_format($r->price, 0, ',', '.') }}
                            </span>
                        </div>

                        <div class="p-2.5 md:p-4">
                            <p class="flex items-center gap-1.5 text-[9px] font-medium text-[#9B2C4A] md:text-[11px]">
                                <svg class="size-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <rect x="3" y="5" width="18" height="16" rx="2"/>
                                    <path stroke-linecap="round" d="M8 3v4M16 3v4M3 11h18"/>
                                </svg>
                                {{ $r->start_at->translatedFormat('l, d M • H:i') }} WIB
                            </p>

                            <h3 class="mt-2 line-clamp-2 text-xs font-bold text-[#4A0510] md:text-base">
                                <a href="{{ route('event.detail', $r->share_slug) }}" class="transition hover:text-[#75000F] hover:underline">
                                    {{ $r->title }}
                                </a>
                            </h3>
                            @if ($r->organizer)
                                <a href="{{ route('organizer.profile', ['id' => $r->organizer->id]) }}"
                                   class="mt-1 inline-block max-w-full truncate text-[10px] font-semibold text-[#75000F] hover:underline md:text-[11px]">
                                    {{ $r->organizer->organizerProfile?->organization_name ?? $r->organizer->name }}
                                </a>
                            @endif

                            {{-- Desktop saja --}}
                            <p class="mt-1 line-clamp-2 text-xs leading-relaxed text-[#9B2C4A] max-md:hidden">{{ $r->description }}</p>

                            <div class="mt-4 flex items-center gap-2 max-md:hidden">
                                <div class="flex -space-x-2">
                                    <span class="flex size-6 items-center justify-center rounded-full border-2 border-white bg-[#9B2C4A] text-[9px] font-bold text-white">A</span>
                                    <span class="flex size-6 items-center justify-center rounded-full border-2 border-white bg-[#75000F] text-[9px] font-bold text-white">R</span>
                                    <span class="flex size-6 items-center justify-center rounded-full border-2 border-white bg-[#F6BBCF] text-[9px] font-bold text-[#75000F]">B</span>
                                </div>
                                <span class="text-[11px] font-medium text-[#9B2C4A]">+{{ rand(20, 100) }} hadir</span>
=======
                            <div class="event-price">
                                <span class="price-label">Biaya tiket</span>
                                <span class="price-value">{{ $harga($event) }}</span>
>>>>>>> Stashed changes
                            </div>

                        </div>
                    </a>
                @empty
                    <p class="event-empty">{{ $bagian['kosong'] }}</p>
                @endforelse

            </div>
        </section>
    @endforeach
</main>

{{-- Footer asli FOMO. --}}
@include('partials.footer-tamu')

<script>
document.addEventListener('DOMContentLoaded', () => {
    const root = document.querySelector('.fomo-explore');
    if (!root) return;

    const reduceMotion = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const refreshers = [];

    /*
     * CAROUSEL — hanya untuk section yang punya [data-carousel]
     * (Terpopuler & Kegiatan Berakhir). Jelajahi Semua Kegiatan memakai grid biasa.
     * - Desktop: panah atau klik-tahan-geser dengan mouse.
     * - Mobile: swipe bawaan browser.
     * - Klik tanpa menggeser tetap membuka detail event.
     */
    root.querySelectorAll('[data-carousel]').forEach(carousel => {
        const section = carousel.closest('.event-section');
        const controls = section.querySelector('[data-carousel-controls]');
        const prev = section.querySelector('[data-carousel-prev]');
        const next = section.querySelector('[data-carousel-next]');

        if (!controls || !prev || !next) return;

        const maxScroll = () => Math.max(0, carousel.scrollWidth - carousel.clientWidth);

        const updateNavigation = () => {
            const max = maxScroll();
            controls.hidden = max <= 2;
            carousel.classList.toggle('is-draggable', max > 2);
            prev.disabled = carousel.scrollLeft <= 2;
            next.disabled = carousel.scrollLeft >= max - 2;
        };

        const cardStep = () => {
            const card = carousel.querySelector('.event-card');

            if (!card) return 0;

            const gap = parseFloat(getComputedStyle(carousel).columnGap) || 0;
            return card.getBoundingClientRect().width + gap;
        };

        const move = direction => {
            const step = cardStep();
            if (!step) return;

            carousel.scrollBy({
                left: direction * step,
                behavior: reduceMotion() ? 'auto' : 'smooth'
            });
        };

        let drag = null;
        let suppressClickUntil = 0;

        carousel.addEventListener('dragstart', event => event.preventDefault());

        carousel.addEventListener('pointerdown', event => {
            if (event.pointerType !== 'mouse' || event.button !== 0 || maxScroll() <= 2) {
                return;
            }

            drag = {
                id: event.pointerId,
                startX: event.clientX,
                startScroll: carousel.scrollLeft,
                active: false
            };
        });

        const onPointerMove = event => {
            if (!drag || event.pointerId !== drag.id) return;

            const distance = event.clientX - drag.startX;

            if (!drag.active) {
                if (Math.abs(distance) < 6) return;

                drag.active = true;
                carousel.classList.add('is-dragging');

                try {
                    carousel.setPointerCapture(event.pointerId);
                } catch (_) {
                    // Listener window tetap menangani pointer apabila capture gagal.
                }
            }

            event.preventDefault();
            carousel.scrollLeft = drag.startScroll - distance;
        };

        const endDrag = event => {
            if (!drag || (event && event.pointerId != null && event.pointerId !== drag.id)) {
                return;
            }

            const { id, active } = drag;
            drag = null;

            const current = carousel.scrollLeft;
            const step = cardStep();
            const max = maxScroll();

            carousel.classList.remove('is-dragging');

            if (carousel.hasPointerCapture(id)) carousel.releasePointerCapture(id);

            if (!active) return;

            suppressClickUntil = performance.now() + 250;

            if (!Number.isFinite(step) || step <= 0) return;

            const target = Math.max(0, Math.min(max, Math.round(current / step) * step));

            carousel.scrollTo({
                left: Math.abs(max - current) < Math.abs(target - current) ? max : target,
                behavior: reduceMotion() ? 'auto' : 'smooth'
            });

            updateNavigation();
        };

        window.addEventListener('pointermove', onPointerMove, { passive: false });
        window.addEventListener('pointerup', endDrag);
        window.addEventListener('pointercancel', endDrag);
        window.addEventListener('blur', () => endDrag(null));

        carousel.addEventListener('click', event => {
            if (performance.now() < suppressClickUntil) {
                event.preventDefault();
                event.stopPropagation();
            }
        }, true);

        prev.addEventListener('click', () => move(-1));
        next.addEventListener('click', () => move(1));

        carousel.addEventListener('scroll', updateNavigation, { passive: true });

        carousel.addEventListener('keydown', event => {
            if (event.target !== carousel) return;

            if (event.key === 'ArrowLeft' || event.key === 'ArrowRight') {
                event.preventDefault();
                move(event.key === 'ArrowLeft' ? -1 : 1);
            }
        });

        window.addEventListener('resize', updateNavigation);
        window.addEventListener('load', updateNavigation);

        if ('ResizeObserver' in window) {
            new ResizeObserver(updateNavigation).observe(carousel);
        }

        refreshers.push(updateNavigation);
        updateNavigation();
    });

    // Buka/tutup bagian kegiatan yang sudah berakhir.
    const toggle = root.querySelector('#toggleEventBerakhir');
    const past = root.querySelector('#section-berakhir');
    const toggleText = root.querySelector('#teksEventBerakhir');

    if (toggle && past && toggleText) {
        toggle.addEventListener('click', () => {
            const open = past.hidden;

            past.hidden = !open;
            toggle.setAttribute('aria-expanded', String(open));

            toggleText.textContent = open
                ? 'Sembunyikan Kegiatan yang Sudah Berakhir'
                : 'Lihat Kegiatan yang Sudah Berakhir';

            requestAnimationFrame(() => refreshers.forEach(refresh => refresh()));
        });
    }
});
</script>
</body>
</html>