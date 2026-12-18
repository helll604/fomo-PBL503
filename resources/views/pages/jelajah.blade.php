<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.favicon')
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Jelajah Event - FOMO</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#FFF8F7] font-['Plus_Jakarta_Sans'] text-[#4A0510] antialiased">

@include(session('user.role') === 'peserta' ? 'partials.navbar-peserta' : 'partials.navbar-guest')

@php
    // Kelas input untuk panel filter mobile
    $inp = 'w-full min-w-0 rounded-lg border border-[#F2C6CE] bg-[#FFF8F7] px-3 py-2.5 text-xs text-[#75000F] outline-none focus:ring-0';
    $lbl = 'text-[11px] font-semibold text-[#75000F]';

    $tiket    = request('tiket');
    $kategori = request('kategori');

    // Chip filter: [label, url, aktif?]
    $chips = collect([['Semua', route('jelajah', request()->except(['kategori', 'tiket'])), !$tiket && !$kategori]])
        ->merge(collect(['gratis' => 'Gratis', 'berbayar' => 'Berbayar'])->map(fn ($l, $v) => [
            $l, route('jelajah', array_merge(request()->except('tiket'), $tiket === $v ? [] : ['tiket' => $v])), $tiket === $v,
        ])->values())
        ->merge($categories->map(fn ($c) => [
            $c->name, route('jelajah', array_merge(request()->except('kategori'), $kategori === $c->slug ? [] : ['kategori' => $c->slug])), $kategori === $c->slug,
        ])->values());

    // Filter aktif: key = nama parameter, value = label
    $filterAktif = collect([
        'keyword'  => request('keyword') ? 'Kata Kunci: "' . request('keyword') . '"' : null,
        'lokasi'   => request('lokasi') ? 'Lokasi: ' . request('lokasi') : null,
        'tanggal'  => request('tanggal') ? 'Tanggal: ' . \Carbon\Carbon::parse(request('tanggal'))->format('d M Y') : null,
        'tiket'    => $tiket ? 'Tiket: ' . ucfirst($tiket) : null,
        'kategori' => $kategori ? 'Kategori: ' . ($categories->firstWhere('slug', $kategori)->name ?? $kategori) : null,
    ])->filter();
@endphp

<main class="mx-auto w-full max-w-[1800px] px-3.5 pb-8 pt-20 max-[360px]:px-2.5 md:px-[6%] md:pb-16 md:pt-28">

    {{-- ================= SEARCH & FILTER (MOBILE) ================= --}}
    <form action="{{ route('jelajah') }}" method="GET" class="md:hidden">
        <input type="hidden" name="kategori" value="{{ $kategori }}">

        <div class="flex h-[42px] items-center gap-2.5 rounded-full border border-[#F2C6CE] bg-white px-3.5">
            <button type="submit" aria-label="Cari event" class="flex shrink-0 items-center justify-center p-0 text-[#75000F]">
                <svg class="size-[17px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m16 16 4 4"/>
                </svg>
            </button>

            <input type="text" name="keyword" value="{{ request('keyword') }}"
                   placeholder="Cari kegiatan favoritmu..." aria-label="Cari kegiatan"
                   autocomplete="off" enterkeyhint="search"
                   class="w-0 min-w-0 flex-1 border-0 bg-transparent p-0 text-xs text-[#75000F] shadow-none outline-none ring-0 placeholder:text-[#AD7685] focus:ring-0">

            <button type="button" id="filterToggle" aria-label="Buka filter" aria-controls="mobileFilterPanel" aria-expanded="false"
                    class="flex shrink-0 items-center justify-center p-0 text-[#75000F]">
                <svg class="size-[17px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                    <path d="M4 6h16M4 12h16M4 18h16M9 3v6M15 9v6M9 15v6"/>
                </svg>
            </button>
        </div>

        <div id="mobileFilterPanel" class="mt-2.5 hidden flex-col gap-2.5 rounded-2xl border border-[#F2C6CE] bg-white p-4 shadow-[0_5px_20px_rgba(117,0,15,.07)]">
            <div class="mb-[5px] flex items-center justify-between text-sm font-bold text-[#75000F]">
                <h3>Filter Kegiatan</h3>
                <button type="button" id="closeFilter" aria-label="Tutup filter">
                    <svg class="size-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/>
                    </svg>
                </button>
            </div>

           <label for="mobileLokasi" class="{{ $lbl }}">Lokasi</label>

            <div class="relative">
                <input id="mobileLokasi"
                    type="text"
                    name="lokasi"
                    value="{{ request('lokasi') }}"
                    placeholder="Kota atau lokasi"
                    autocomplete="off"
                    class="{{ $inp }}">

                <div id="saran-lokasi"
                    class="absolute left-0 right-0 top-full z-50 mt-2 hidden max-h-60 overflow-y-auto rounded-xl border border-[#F5C6D0] bg-white py-2 shadow-xl">
                </div>
            </div>
            <label for="mobileTanggal" class="{{ $lbl }}">Tanggal</label>
            <input id="mobileTanggal" type="date" name="tanggal" value="{{ request('tanggal') }}" class="{{ $inp }}">

            <label for="mobileTiket" class="{{ $lbl }}">Jenis Tiket</label>
            <select id="mobileTiket" name="tiket" class="{{ $inp }}">
                <option value="">Semua Tiket</option>
                <option value="gratis" @selected($tiket === 'gratis')>Gratis</option>
                <option value="berbayar" @selected($tiket === 'berbayar')>Berbayar</option>
            </select>

            <div class="mt-2 flex gap-2.5 text-xs font-semibold">
                <a href="{{ route('jelajah') }}" class="rounded-full border border-[#75000F] px-5 py-2.5 text-[#75000F]">Reset</a>
                <button type="submit" class="flex-1 rounded-full bg-[#75000F] p-2.5 text-white">Terapkan Filter</button>
            </div>
        </div>
    </form>

    {{-- ================= FILTER KATEGORI ================= --}}
    <div class="mt-3.5 flex gap-[7px] overflow-x-auto pb-[5px] [scrollbar-width:none] [&::-webkit-scrollbar]:hidden md:mt-5 md:flex-wrap md:gap-2 md:overflow-visible md:pb-0">
        @foreach ($chips as [$label, $url, $active])
            <a href="{{ $url }}" class="shrink-0 whitespace-nowrap rounded-full border px-[13px] py-[7px] text-[11px] font-semibold transition md:px-4 md:py-2 md:text-xs {{ $active ? 'border-[#75000F] bg-[#75000F] text-white' : 'border-white bg-white text-[#75000F] hover:border-[#75000F]' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    {{-- ================= FILTER AKTIF ================= --}}
    @if ($filterAktif->isNotEmpty())
        <div class="mt-3 flex flex-wrap items-center gap-2">
            <span class="text-[11px] font-semibold text-[#9B2C4A]">Filter Aktif:</span>

            @foreach ($filterAktif as $key => $label)
                <a href="{{ route('jelajah', request()->except($key)) }}"
                   class="inline-flex items-center gap-1.5 rounded-full bg-[#FBD5DD] px-3 py-1 text-[11px] font-semibold text-[#75000F] transition hover:bg-[#F6BBCF]">
                    {{ $label }}
                    <svg class="size-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </a>
            @endforeach

            <a href="{{ route('jelajah') }}" class="text-[11px] font-semibold text-[#75000F] underline">Hapus Semua</a>
        </div>
    @endif

    {{-- ================= JUDUL ================= --}}
    <div class="mt-6 flex flex-col gap-2 md:mt-10 md:flex-row md:items-end md:justify-between md:gap-3">
        <div>
            <h1 class="mt-1 text-2xl font-extrabold leading-[1.3] text-[#75000F] md:text-4xl md:leading-10">Jelajahi Semua Event</h1>
            <p class="mt-2 text-[11px] text-[#9B2C4A] md:text-sm">Temukan kegiatan menarik sesuai minatmu.</p>
        </div>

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
            </div>
        @endforelse
    </div>

    {{-- ================= REKOMENDASI EVENT ================= --}}
    @if ($rekomendasi->isNotEmpty())
        <section class="mt-8 md:mt-16">
            <p class="text-[10px] font-bold tracking-widest text-[#9B2C4A]">ALTERNATIF PILIHAN</p>
            <h2 class="mt-1 text-xl font-extrabold text-[#75000F] md:text-3xl">Kegiatan Terpopuler Pekan Ini</h2>

            <div class="mt-4 grid grid-cols-2 gap-3 max-[360px]:gap-[9px] md:mt-6 md:gap-6 lg:grid-cols-3">
                @foreach ($rekomendasi as $r)
                    @php
                        $badge = $r->categories->first()->name ?? 'Lainnya';
                        $badge = $kategori ? ($r->categories->firstWhere('slug', $kategori)->name ?? $badge) : $badge;
                    @endphp

                    <article class="min-w-0 overflow-hidden rounded-xl bg-white shadow-[0_3px_12px_rgba(117,0,15,.08)] transition md:rounded-2xl md:shadow-lg md:shadow-[#75000F]/5 md:hover:shadow-xl md:hover:shadow-[#75000F]/10">
                        <div class="relative overflow-hidden">
                            <img src="{{ $r->gambar_url ?: asset('images/logo-fomo.png') }}" alt="{{ $r->title }}"
                                 class="aspect-[16/10] w-full bg-[#FBD5DD] {{ $r->gambar_url ? 'object-cover' : 'object-contain p-6' }}"
                                 onerror="this.onerror=null;this.src='{{ asset('images/logo-fomo.png') }}';this.classList.remove('object-cover');this.classList.add('object-contain','p-6');">

                            @if ($r->isEnded())
                                <div class="absolute inset-0 z-10 flex items-center justify-center bg-black/45">
                                    <span class="rounded-full bg-[#FFF7EC] px-4 py-1.5 text-xs font-bold text-[#4A0510] shadow-md">
                                        Event Berakhir
                                    </span>
                                </div>
                            @endif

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
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @endif

    {{-- ================= AJAKAN KOMUNITAS ================= --}}
    <section class="mt-7 flex flex-col gap-4 rounded-2xl bg-white/80 p-4 sm:flex-row sm:items-center sm:justify-between md:mt-12 md:p-7">
        <div class="flex items-center gap-4">
            <div class="flex shrink-0 -space-x-3">
                <span class="flex size-10 items-center justify-center rounded-full border-2 border-white bg-[#F6BBCF] text-[11px] font-bold text-[#75000F]">RS</span>
                <span class="flex size-10 items-center justify-center rounded-full border-2 border-white bg-[#4A0510] text-[11px] font-bold text-white">AM</span>
                <span class="flex size-10 items-center justify-center rounded-full border-2 border-white bg-[#75000F] text-[11px] font-bold text-white">ON</span>
            </div>
            <div>
                <p class="text-sm font-bold text-[#4A0510]">Temukan Komunitasmu</p>
                <p class="mt-1 text-xs text-[#9B2C4A]">Temukan kegiatan baru dan perluas relasimu.</p>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <span class="text-xs text-[#9B2C4A]">Punya inisiatif event sendiri?</span>
            <a href="{{ route('login') }}" class="rounded-full bg-[#75000F] px-5 py-2.5 text-xs font-semibold text-white transition hover:bg-[#5E000C]">Buat Event</a>
        </div>
    </section>

</main>

{{-- ================= FOOTER ================= --}}
@include('partials.footer-tamu')

<script>
    (() => {
        const toggle = document.getElementById('filterToggle');
        const panel = document.getElementById('mobileFilterPanel');

        const setOpen = open => {
            panel.classList.toggle('hidden', !open);
            panel.classList.toggle('flex', open);
            toggle.setAttribute('aria-expanded', open);
            toggle.setAttribute('aria-label', open ? 'Tutup filter' : 'Buka filter');
        };

        toggle.addEventListener('click', () => setOpen(panel.classList.contains('hidden')));
        document.getElementById('closeFilter').addEventListener('click', () => { setOpen(false); toggle.focus(); });
        document.addEventListener('keydown', e => e.key === 'Escape' && setOpen(false));
    })();
</script>
        <script>
        document.addEventListener('DOMContentLoaded', () => {
            const input = document.getElementById('mobileLokasi');
            const dropdown = document.getElementById('saran-lokasi');

            if (!input || !dropdown) return;

            let timer;
            let controller;

            input.addEventListener('input', () => {
                clearTimeout(timer);

                if (controller) controller.abort();

                const keyword = input.value.trim();

                dropdown.replaceChildren();
                dropdown.classList.add('hidden');

                if (keyword.length < 2) return;

                timer = setTimeout(async () => {
                    controller = new AbortController();

                    dropdown.textContent = 'Mencari lokasi...';
                    dropdown.classList.remove('hidden');

                    try {
                        const url = new URL('https://photon.komoot.io/api/');
                        url.searchParams.set('q', keyword);
                        url.searchParams.set('limit', '6');

                        const response = await fetch(url, {
                            signal: controller.signal
                        });

                        if (!response.ok) {
                            throw new Error('Gagal mencari lokasi');
                        }

                        const result = await response.json();

                        dropdown.replaceChildren();

                        result.features.forEach(feature => {
                            const p = feature.properties || {};
                            const name = p.name || p.city || p.district;

                            if (!name) return;

                            const detail = [
                                p.city !== name ? p.city : null,
                                p.state,
                                p.country
                            ].filter((v, i, arr) =>
                                v && arr.indexOf(v) === i
                            ).join(', ');

                            const button = document.createElement('button');
                            button.type = 'button';
                            button.className =
                                'block w-full px-4 py-3 text-left hover:bg-[#FFF0F2]';

                            const title = document.createElement('span');
                            title.className =
                                'block text-xs font-bold text-[#4A0510]';
                            title.textContent = name;

                            const subtitle = document.createElement('span');
                            subtitle.className =
                                'mt-1 block text-[11px] text-[#9B2C4A]';
                            subtitle.textContent = detail;

                            button.append(title, subtitle);

                            button.addEventListener('click', () => {
                                input.value = name;
                                dropdown.classList.add('hidden');
                                dropdown.replaceChildren();
                            });

                            dropdown.appendChild(button);
                        });

                        if (!dropdown.children.length) {
                            dropdown.textContent = 'Lokasi tidak ditemukan.';
                        }

                    } catch (error) {
                        if (error.name === 'AbortError') return;

                        dropdown.textContent =
                            'Saran lokasi tidak tersedia. Coba lagi.';
                    }
                }, 500);
            });

            document.addEventListener('click', event => {
                if (!dropdown.contains(event.target) && event.target !== input) {
                    dropdown.classList.add('hidden');
                }
            });

            input.addEventListener('keydown', event => {
                if (event.key === 'Escape') {
                    dropdown.classList.add('hidden');
                }
            });
        });
</script>
</body>
</html>