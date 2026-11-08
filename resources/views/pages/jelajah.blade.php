<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Jelajah Event - FOMO</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#FFE9EB] font-['Plus_Jakarta_Sans'] text-[#4A0510] antialiased">
   
{{---Header:Navbar + Search + Filter}} 
<header class="bg-[#FFF0F1]">

    {{-- NAVBAR BERDASARKAN STATUS LOGIN --}}
    @if (session('user.role') === 'peserta')
        @include('partials.navbar-peserta')
    @else
        @include('partials.navbar-guest')
    @endif

    <main class="mx-auto w-full max-w-[1800px] px-6 pb-16 pt-6 md:px-[6%]">

                {{-- SEARCH BAR --}}
        <form action="{{ route('jelajah') }}" method="GET"
              class="flex flex-col gap-3 rounded-3xl bg-white p-3 shadow-[0_10px_30px_rgba(117,0,15,0.10)] md:flex-row md:items-center md:rounded-full md:p-2.5">

            {{-- KEYWORD --}}
            <label for="keyword" class="flex flex-1 items-center gap-3 px-4 py-1">
                <svg class="h-5 w-5 shrink-0 text-[#75000F]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m16 16 4 4"/></svg>
                <span class="block w-full">
                    <span class="block text-[9px] font-bold tracking-widest text-[#9B2C4A]">CARI EVENT</span>
                    <input id="keyword" type="text" name="keyword" value="{{ request('keyword') }}" placeholder="Cari nama event" class="w-full bg-transparent text-sm font-medium text-[#4A0510] outline-none placeholder:text-[#D9A0AD]">
                </span>
            </label>

            <div class="hidden h-8 w-px bg-[#F5C6D0] md:block"></div>

            {{-- LOKASI + AUTOCOMPLETE --}}
            <div class="relative flex-1">
                <label for="lokasi" class="flex items-center gap-3 px-4 py-1">
                    <svg class="h-5 w-5 shrink-0 text-[#75000F]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <span class="block w-full">
                        <span class="block text-[9px] font-bold tracking-widest text-[#9B2C4A]">LOKASI</span>
                        <input id="lokasi" type="text" name="lokasi" value="{{ request('lokasi') }}" placeholder="Kota atau lokasi" autocomplete="off" class="w-full bg-transparent text-sm font-medium text-[#4A0510] outline-none placeholder:text-[#D9A0AD]">
                    </span>
                </label>
                
                {{-- Dropdown Saran Lokasi --}}
                <div id="saran-lokasi" class="absolute left-0 right-0 top-full z-50 mt-3 hidden max-h-72 overflow-y-auto rounded-2xl border border-[#F5C6D0] bg-white py-2 shadow-xl"></div>
            </div>

            <div class="hidden h-8 w-px bg-[#F5C6D0] md:block"></div>

            {{-- TANGGAL --}}
            <label for="tanggal" class="flex flex-1 items-center gap-3 px-4 py-1 cursor-pointer">
                <svg class="h-5 w-5 shrink-0 text-[#75000F] cursor-pointer" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" onclick="document.getElementById('tanggal').focus(); try { document.getElementById('tanggal').showPicker(); } catch (e) {}">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z"/>
                </svg>
                <span class="block w-full">
                    <span class="block text-[9px] font-bold tracking-widest text-[#9B2C4A]">TANGGAL</span>
                    <input id="tanggal" type="text" name="tanggal" value="{{ request('tanggal') }}" placeholder="Tanggal kegiatan"
                           onfocus="this.type='date'; try { this.showPicker(); } catch (e) {}"
                           onblur="if (!this.value) this.type='text'"
                           class="w-full bg-transparent text-sm font-medium text-[#4A0510] outline-none placeholder:text-[#D9A0AD] [&::-webkit-calendar-picker-indicator]:hidden">
                </span>
            </label>

            <button type="submit" class="flex items-center justify-center gap-2 rounded-full bg-[#75000F] px-8 py-3 text-sm font-semibold text-white transition hover:bg-[#5E000C]">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="10.5" cy="10.5" r="6.5"/><path stroke-linecap="round" d="m15.5 15.5 5 5"/></svg>
                Cari
            </button>
        </form>

        {{-- FILTER KATEGORI --}}
        <div class="mt-5 flex flex-wrap gap-2">
            <a href="{{ route('jelajah', request()->except(['kategori', 'tiket'])) }}"
               class="rounded-full border px-4 py-2 text-xs font-semibold transition {{ !request('tiket') && !request('kategori') ? 'border-[#75000F] bg-[#75000F] text-white' : 'border-white bg-white text-[#75000F] hover:border-[#75000F]' }}">
                Semua
            </a>
            <a href="{{ route('jelajah', array_merge(request()->except('tiket'), request('tiket') === 'gratis' ? [] : ['tiket' => 'gratis'])) }}"
               class="rounded-full border px-4 py-2 text-xs font-semibold transition {{ request('tiket') === 'gratis' ? 'border-[#75000F] bg-[#75000F] text-white' : 'border-white bg-white text-[#75000F] hover:border-[#75000F]' }}">
                Gratis
            </a>
            <a href="{{ route('jelajah', array_merge(request()->except('tiket'), request('tiket') === 'berbayar' ? [] : ['tiket' => 'berbayar'])) }}"
               class="rounded-full border px-4 py-2 text-xs font-semibold transition {{ request('tiket') === 'berbayar' ? 'border-[#75000F] bg-[#75000F] text-white' : 'border-white bg-white text-[#75000F] hover:border-[#75000F]' }}">
                Berbayar
            </a>
            @foreach ($categories as $cat)
                <a href="{{ route('jelajah', array_merge(request()->except('kategori'), request('kategori') === $cat->slug ? [] : ['kategori' => $cat->slug])) }}"
                   class="rounded-full border px-4 py-2 text-xs font-semibold transition {{ request('kategori') === $cat->slug ? 'border-[#75000F] bg-[#75000F] text-white' : 'border-white bg-white text-[#75000F] hover:border-[#75000F]' }}">
                    {{ $cat->name }}
                </a>
            @endforeach
        </div>

        {{-- FILTER AKTIF --}}
        @php
            $filterAktif = [];
            if (request('keyword')) $filterAktif[] = ['label' => 'Kata Kunci: "' . request('keyword') . '"', 'url' => route('jelajah', request()->except('keyword'))];
            if (request('lokasi')) $filterAktif[] = ['label' => 'Lokasi: ' . request('lokasi'), 'url' => route('jelajah', request()->except('lokasi'))];
            if (request('tanggal')) $filterAktif[] = ['label' => 'Tanggal: ' . \Carbon\Carbon::parse(request('tanggal'))->format('d M Y'), 'url' => route('jelajah', request()->except('tanggal'))];
            if (request('tiket')) $filterAktif[] = ['label' => 'Tiket: ' . ucfirst(request('tiket')), 'url' => route('jelajah', request()->except('tiket'))];
            if (request('kategori')) {
                $cat = $categories->firstWhere('slug', request('kategori'));
                $filterAktif[] = ['label' => 'Kategori: ' . ($cat ? $cat->name : request('kategori')), 'url' => route('jelajah', request()->except('kategori'))];
            }
        @endphp
        @if (count($filterAktif) > 0)
            <div class="mt-3 flex flex-wrap items-center gap-2">
                <span class="text-[11px] font-semibold text-[#9B2C4A]">Filter Aktif:</span>
                @foreach ($filterAktif as $filter)
                    <a href="{{ $filter['url'] }}" class="inline-flex items-center gap-1.5 rounded-full bg-[#FBD5DD] px-3 py-1 text-[11px] font-semibold text-[#75000F] transition hover:bg-[#F6BBCF]">
                        {{ $filter['label'] }}
                        <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </a>
                @endforeach
                <a href="{{ route('jelajah') }}" class="text-[11px] font-semibold text-[#75000F] underline hover:text-[#5E000C]">Hapus Semua</a>
            </div>
        @endif

        {{-- JUDUL --}}
        <div class="mt-10 flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
            <div>
                <p class="text-[10px] font-bold tracking-[0.2em] text-[#9B2C4A]">EKSPLORASI AGENDA</p>
                <h1 class="mt-1 text-3xl font-extrabold text-[#75000F] md:text-4xl">Jelajahi Semua Event</h1>
                <p class="mt-2 text-sm text-[#9B2C4A]">Temukan kegiatan menarik sesuai minatmu.</p>
            </div>
            <p class="flex items-center gap-2 text-xs text-[#9B2C4A]">
                <span class="h-2 w-2 rounded-full bg-[#75000F]"></span>
                Menampilkan <span class="font-bold">{{ $events->count() }}</span> event
            </p>
        </div>

        {{-- DAFTAR EVENT --}}
        <div id="daftarEvent" class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($events as $e)
                @php
                    // Logika Kesesuaian Badge Filter
                    $filterAktif = request('kategori');
                    if ($filterAktif) {
                        $kategoriTampil = $e->categories->firstWhere('slug', $filterAktif)->name ?? 'Lainnya';
                    } else {
                        $kategoriTampil = $e->categories->first()->name ?? 'Lainnya';
                    }
                @endphp
                <article class="overflow-hidden rounded-2xl bg-white shadow-lg shadow-[#75000F]/10 transition duration-300 hover:-translate-y-1 hover:shadow-xl">
                    <div class="relative overflow-hidden">
                        <img
                            src="{{ Storage::url(str_contains($e->image ?? '', '/') ? $e->image : 'events/' . $e->image) }}"
                            alt="{{ $e->title }}"
                            class="aspect-[16/9] w-full bg-[#FBD5DD] object-cover transition duration-300 hover:scale-105"
                            onerror="this.onerror=null;this.src='{{ asset('images/logo-fomo.png') }}';"
                            >        
                            
                        {{-- Badge Kategori --}}
                        <span class="absolute left-3 top-3 rounded-full bg-[#FFF5F5]/95 px-3 py-1.5 text-xs font-semibold text-[#75000F]">
                            {{ $kategoriTampil }}
                        </span>
                    </div>
                    <div class="p-5">
                        <p class="flex items-start gap-2 text-[11px] font-medium text-[#9B2C4A]">
                            <svg class="mt-0.5 h-3.5 w-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2"/></svg>
                            {{ $e->start_at->translatedFormat('l, d M Y • H:i') }} WIB
                        </p>
                        <h2 class="mt-3 text-base font-bold text-[#4A0510]">{{ $e->title }}</h2>
                        <p class="mt-2 line-clamp-2 text-xs leading-relaxed text-[#9B2C4A]">{{ $e->description }}</p>
                        <div class="mt-5 flex items-end justify-between gap-3 border-t border-[#FCE3E8] pt-4">
                            <div>
                                <p class="text-[10px] text-[#9B2C4A]">Biaya Tiket</p>
                                <p class="mt-1 text-sm font-bold text-[#4A0510]">
                                    {{ $e->ticket_type === 'gratis' ? 'Gratis' : 'Rp ' . number_format($e->price, 0, ',', '.') }}
                                </p>
                            </div>
                            <a href="{{ route('event.detail', $e->share_slug) }}" class="inline-flex shrink-0 items-center gap-2 rounded-full bg-[#75000F] px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-[#5E000C]">
                                Detail
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m0 0l-6-6m6 6l-6 6"/></svg>
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-full rounded-2xl bg-white py-20 px-6 text-center shadow-[0_10px_40px_rgba(117,0,15,0.06)]">
                    <div class="mx-auto mb-5 flex h-20 w-20 items-center justify-center rounded-full bg-[#FBD5DD]/50 relative">
                        <div class="flex h-16 w-16 items-center justify-center rounded-full bg-[#FBD5DD]">
                            <svg class="h-8 w-8 text-[#E58BA0]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="2"/><path stroke-linecap="round" d="M8 3v4M16 3v4M3 11h18"/><path stroke-linecap="round" stroke-linejoin="round" d="M9 16l6-6M9 10l6 6"/></svg>
                        </div>
                        <div class="absolute bottom-0 right-0 flex h-7 w-7 items-center justify-center rounded-full bg-[#FBD5DD] shadow-sm">
                            <svg class="h-3.5 w-3.5 text-[#75000F]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m16 16 4 4"/></svg>
                        </div>
                    </div>
                    <h3 class="text-xl font-bold text-[#75000F]">Belum ada kegiatan yang cocok</h3>
                    <p class="mx-auto mt-2 max-w-md text-sm leading-relaxed text-[#9B2C4A]">Coba ubah kata kunci atau sesuaikan filter pencarianmu untuk menemukan acara komunitas lainnya.</p>
                    <div class="mt-8 flex flex-wrap items-center justify-center gap-4">
                        <a href="{{ route('jelajah') }}" class="inline-flex items-center gap-2 rounded-full bg-[#FBD5DD] px-6 py-3 text-sm font-semibold text-[#75000F] transition hover:bg-[#F6BBCF]">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                            Reset Filter & Pencarian
                        </a>
                    </div>
                </div>
            @endforelse
        </div>

        {{-- REKOMENDASI EVENT --}}
        @if ($rekomendasi->count() > 0)
            <div class="mt-16">
                <div class="flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
                    <div>
                        <p class="text-[10px] font-bold tracking-widest text-[#9B2C4A]">ALTERNATIF PILIHAN</p>
                        <h2 class="mt-1 text-2xl font-extrabold text-[#75000F] md:text-3xl">Kegiatan Terpopuler Pekan Ini</h2>
                    </div>
                </div>
                <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($rekomendasi as $r)
                        @php
                            $badgeKategori = $r->categories->first()->name ?? 'Lainnya';
                            
                            // Logika Kesesuaian Badge untuk Rekomendasi
                            $filterAktifR = request('kategori');
                            if ($filterAktifR) {
                                $kategoriTampilR = $r->categories->firstWhere('slug', $filterAktifR)->name ?? $badgeKategori;
                            } else {
                                $kategoriTampilR = $badgeKategori;
                            }
                            
                            $hadir = rand(20, 100);
                        @endphp
                        <article class="group overflow-hidden rounded-2xl bg-white shadow-lg shadow-[#75000F]/5 transition hover:shadow-xl hover:shadow-[#75000F]/10">
                            <div class="relative">
                                <img
                                    src="{{ Storage::url(str_contains($r->image ?? '', '/') ? $r->image : 'events/' . $r->image) }}"
                                    alt="{{ $r->title }}"
                                    class="aspect-[16/9] w-full bg-[#FBD5DD] object-cover transition duration-300 hover:scale-105"
                                    onerror="this.onerror=null;this.src='{{ asset('images/logo-fomo.png') }}';"
                                >
                                <span class="absolute left-3 top-3 rounded-full bg-white/95 px-3 py-1 text-[10px] font-bold text-[#75000F] shadow-sm">{{ $kategoriTampilR }}</span>
                                <span class="absolute bottom-3 right-3 rounded-full bg-[#75000F] px-3 py-1.5 text-[10px] font-bold text-white shadow-sm">{{ $r->ticket_type === 'gratis' ? 'Gratis' : 'Rp ' . number_format($r->price, 0, ',', '.') }}</span>
                            </div>
                            <div class="p-4">
                                <p class="flex items-center gap-1.5 text-[11px] font-medium text-[#9B2C4A]">
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="2"/><path stroke-linecap="round" d="M8 3v4M16 3v4M3 11h18"/></svg>
                                    {{ $r->start_at->translatedFormat('l, d M • H:i') }} WIB
                                </p>
                                <h3 class="mt-2 line-clamp-2 text-base font-bold text-[#4A0510]">{{ $r->title }}</h3>
                                <p class="mt-1 line-clamp-2 text-xs leading-relaxed text-[#9B2C4A]">{{ $r->description }}</p>
                                <div class="mt-4 flex items-center gap-2">
                                    <div class="flex -space-x-2">
                                        <span class="flex h-6 w-6 items-center justify-center rounded-full border-2 border-white bg-[#9B2C4A] text-[9px] font-bold text-white">A</span>
                                        <span class="flex h-6 w-6 items-center justify-center rounded-full border-2 border-white bg-[#75000F] text-[9px] font-bold text-white">R</span>
                                        <span class="flex h-6 w-6 items-center justify-center rounded-full border-2 border-white bg-[#F6BBCF] text-[9px] font-bold text-[#75000F]">B</span>
                                    </div>
                                    <span class="text-[11px] font-medium text-[#9B2C4A]">+{{ $hadir }} hadir</span>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- AJAKAN KOMUNITAS --}}
        <section class="mt-12 flex flex-col gap-4 rounded-2xl bg-white/80 p-5 sm:flex-row sm:items-center sm:justify-between sm:p-7">
            <div class="flex items-center gap-4">
                <div class="flex -space-x-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-full border-2 border-white bg-[#F6BBCF] text-[11px] font-bold text-[#75000F]">RS</span>
                    <span class="flex h-10 w-10 items-center justify-center rounded-full border-2 border-white bg-[#4A0510] text-[11px] font-bold text-white">AM</span>
                    <span class="flex h-10 w-10 items-center justify-center rounded-full border-2 border-white bg-[#75000F] text-[11px] font-bold text-white">ON</span>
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

    {{-- FOOTER --}}
    <footer class="bg-[#75000F] text-white">
        <div class="mx-auto flex w-full max-w-[1800px] flex-col gap-8 px-6 py-10 md:flex-row md:justify-between md:px-[6%]">
            <div>
                <a href="{{ route('home') }}"><img src="{{ asset('images/logo-fomo.png') }}" alt="FOMO" class="h-7 w-auto brightness-0 invert"></a>
                <p class="mt-3 text-xs text-[#FBD5DD]">Platform Informasi Event dan Komunitas.</p>
            </div>
            <div class="flex gap-12 text-xs sm:gap-16">
                <div>
                    <p class="font-bold tracking-widest">NAVIGASI</p>
                    <ul class="mt-3 space-y-2 text-[#FBD5DD]">
                        <li><a href="{{ route('home') }}" class="transition hover:text-white">Beranda</a></li>
                        <li><a href="{{ route('jelajah') }}" class="transition hover:text-white">Jelajah</a></li>
                    </ul>
                </div>
                <div>
                    <p class="font-bold tracking-widest">INFORMASI</p>
                    <ul class="mt-3 space-y-2 text-[#FBD5DD]">
                        <li><a href="#" class="transition hover:text-white">Syarat &amp; Ketentuan</a></li>
                        <li><a href="#" class="transition hover:text-white">Kebijakan Privasi</a></li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="border-t border-white/15">
            <p class="mx-auto w-full max-w-[1800px] px-6 py-5 text-xs text-[#FBD5DD] md:px-[6%]">© {{ date('Y') }} FOMO. Hak cipta dilindungi.</p>
        </div>
    </footer>
        {{-- SCRIPT AUTOCOMPLETE LOKASI --}}
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const input = document.getElementById('lokasi');
        const dropdown = document.getElementById('saran-lokasi');

        if (!input || !dropdown) return;

        let timer;
        let controller;

        input.addEventListener('input', () => {
            clearTimeout(timer);
            if (controller) controller.abort();

            const keyword = input.value.trim();

            if (keyword.length < 2) {
                dropdown.classList.add('hidden');
                dropdown.replaceChildren();
                return;
            }

            timer = setTimeout(async () => {
                controller = new AbortController();
                dropdown.replaceChildren();

                const loading = document.createElement('div');
                loading.className = 'px-4 py-3 text-sm text-[#9B2C4A]';
                loading.textContent = 'Mencari lokasi...';
                dropdown.appendChild(loading);
                dropdown.classList.remove('hidden');

                try {
                    const url = new URL('https://photon.komoot.io/api/');
                    url.searchParams.set('q', keyword);
                    url.searchParams.set('limit', '6');

                    const response = await fetch(url, { signal: controller.signal });
                    if (!response.ok) throw new Error('Gagal mencari lokasi');

                    const result = await response.json();
                    dropdown.replaceChildren();

                    result.features.forEach(feature => {
                        const p = feature.properties || {};
                        const name = p.name || p.city || p.district;
                        if (!name) return;

                        const detail = [p.city && p.city !== name ? p.city : null, p.state, p.country]
                            .filter((v, i, arr) => v && arr.indexOf(v) === i)
                            .join(', ');

                        const button = document.createElement('button');
                        button.type = 'button';
                        button.className = 'block w-full px-4 py-3 text-left hover:bg-[#FFF0F2]';

                        const title = document.createElement('span');
                        title.className = 'block text-sm font-semibold text-[#4A0510]';
                        title.textContent = name;

                        const subtitle = document.createElement('span');
                        subtitle.className = 'mt-1 block text-xs text-[#9B2C4A]';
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
                        const empty = document.createElement('div');
                        empty.className = 'px-4 py-3 text-sm text-[#9B2C4A]';
                        empty.textContent = 'Lokasi tidak ditemukan.';
                        dropdown.appendChild(empty);
                    }
                } catch (error) {
                    if (error.name === 'AbortError') return;
                    dropdown.replaceChildren();
                    const message = document.createElement('div');
                    message.className = 'px-4 py-3 text-sm text-[#9B2C4A]';
                    message.textContent = 'Saran lokasi tidak tersedia. Coba lagi.';
                    dropdown.appendChild(message);
                }
            }, 500);
        });

        document.addEventListener('click', event => {
            if (!dropdown.contains(event.target) && event.target !== input) {
                dropdown.classList.add('hidden');
            }
        });

        input.addEventListener('keydown', event => {
            if (event.key === 'Escape') dropdown.classList.add('hidden');
        });
    });
    </script>
</body>
</html>