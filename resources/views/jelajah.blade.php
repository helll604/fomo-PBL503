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
<body class="bg-[#FFF0F2] font-['Plus_Jakarta_Sans'] text-[#4A0510] antialiased">

    @include('partials.navbar', ['active' => 'jelajah'])

    <main class="mx-auto w-full max-w-[1800px] px-6 pb-16 pt-4 md:px-[6%]">

        {{-- SEARCH BAR --}}
        <section class="relative z-10 flex justify-center">
            <form action="{{ route('jelajah') }}" method="GET"
                  class="flex w-full flex-col gap-1 rounded-3xl bg-white p-3 shadow-[0_10px_30px_rgba(117,0,15,0.10)] sm:flex-row sm:items-center sm:gap-0 sm:rounded-full sm:p-2">
                <label for="keyword" class="flex min-w-0 flex-1 items-center gap-3 px-4 py-2">
                    <svg class="h-4 w-4 shrink-0 text-[#75000F]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="7"/>
                        <path stroke-linecap="round" d="m16 16 4 4"/>
                    </svg>
                    <input id="keyword" type="text" name="keyword"
                           value="{{ request('keyword') }}"
                           placeholder="Cari event"
                           class="w-full min-w-0 bg-transparent text-sm text-[#4A0510] outline-none placeholder:text-[#E58BA0]">
                </label>

                <div class="hidden h-6 w-px bg-[#F5C6D0] sm:block"></div>

                <label for="lokasi" class="flex min-w-0 flex-1 items-center gap-3 px-4 py-2">
                    <svg class="h-4 w-4 shrink-0 text-[#75000F]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <input id="lokasi" type="text" name="lokasi"
                           value="{{ request('lokasi') }}"
                           placeholder="Kota atau lokasi"
                           class="w-full min-w-0 bg-transparent text-sm text-[#4A0510] outline-none placeholder:text-[#E58BA0]">
                </label>

                <div class="hidden h-6 w-px bg-[#F5C6D0] sm:block"></div>

                <label for="tanggal" class="flex min-w-0 flex-1 items-center gap-3 px-4 py-2">
                    <svg class="h-4 w-4 shrink-0 cursor-pointer text-[#75000F]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z"/>
                    </svg>
                    <input id="tanggal" type="text" name="tanggal"
                           value="{{ request('tanggal') }}"
                           placeholder="Tanggal event"
                           onfocus="this.type='date'; try { this.showPicker(); } catch (e) {}"
                           onblur="if (!this.value) this.type='text'"
                           class="w-full min-w-0 bg-transparent text-sm text-[#4A0510] outline-none placeholder:text-[#E58BA0] [&::-webkit-calendar-picker-indicator]:hidden">
                </label>

                <button type="submit"
                        class="flex shrink-0 items-center justify-center gap-2 rounded-full bg-[#75000F] px-7 py-3 text-sm font-semibold text-white transition hover:bg-[#5E000C]">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="10.5" cy="10.5" r="6.5"/>
                        <path stroke-linecap="round" d="m15.5 15.5 5 5"/>
                    </svg>
                    Cari
                </button>
            </form>
        </section>

  {{-- FILTER KATEGORI (SEMUA SINGLE-SELECT) --}}
<div class="mt-5 flex flex-wrap gap-2">
    {{-- Chip: Semua --}}
    @php
        $urlSemua = route('jelajah', request()->except(['kategori', 'tiket']));
        $semuaAktif = !request('tiket') && !request('kategori');
    @endphp
    <a href="{{ $urlSemua }}"
       class="rounded-full px-4 py-1.5 text-xs font-semibold transition hover:opacity-80 {{ $semuaAktif ? 'bg-[#75000F] text-white' : 'bg-white text-[#75000F]' }}">
        Semua
    </a>

    {{-- Chip: Gratis (single-select) --}}
    @php
        $gratisAktif = request('tiket') === 'gratis';
        $urlGratis = route('jelajah', array_merge(
            request()->except('tiket'),
            $gratisAktif ? [] : ['tiket' => 'gratis']
        ));
    @endphp
    <a href="{{ $urlGratis }}"
       class="rounded-full px-4 py-1.5 text-xs font-semibold transition hover:opacity-80 {{ $gratisAktif ? 'bg-[#75000F] text-white' : 'bg-white text-[#75000F]' }}">
        Gratis
    </a>

    {{-- Chip: Berbayar (single-select) --}}
    @php
        $berbayarAktif = request('tiket') === 'berbayar';
        $urlBerbayar = route('jelajah', array_merge(
            request()->except('tiket'),
            $berbayarAktif ? [] : ['tiket' => 'berbayar']
        ));
    @endphp
    <a href="{{ $urlBerbayar }}"
       class="rounded-full px-4 py-1.5 text-xs font-semibold transition hover:opacity-80 {{ $berbayarAktif ? 'bg-[#75000F] text-white' : 'bg-white text-[#75000F]' }}">
        Berbayar
    </a>

    {{-- Chip: Kategori (single-select) --}}
    @foreach ($categories as $cat)
        @php
            $aktif = request('kategori') === $cat->slug;
            $url = route('jelajah', array_merge(
                request()->except('kategori'),
                $aktif ? [] : ['kategori' => $cat->slug]
            ));
        @endphp
        <a href="{{ $url }}"
           class="rounded-full px-4 py-1.5 text-xs font-semibold transition hover:opacity-80 {{ $aktif ? 'bg-[#75000F] text-white' : 'bg-white text-[#75000F]' }}">
            {{ $cat->name }}
        </a>
    @endforeach
</div>

{{-- FILTER AKTIF --}}
@php
    $filterAktif = [];
    if (request('keyword')) {
        $filterAktif[] = ['label' => 'Kata Kunci: "' . request('keyword') . '"', 'url' => route('jelajah', request()->except('keyword'))];
    }
    if (request('lokasi')) {
        $filterAktif[] = ['label' => 'Lokasi: ' . request('lokasi'), 'url' => route('jelajah', request()->except('lokasi'))];
    }
    if (request('tanggal')) {
        $filterAktif[] = ['label' => 'Tanggal: ' . \Carbon\Carbon::parse(request('tanggal'))->format('d M Y'), 'url' => route('jelajah', request()->except('tanggal'))];
    }
    if (request('tiket')) {
        $filterAktif[] = ['label' => 'Tiket: ' . ucfirst(request('tiket')), 'url' => route('jelajah', request()->except('tiket'))];
    }
    if (request('kategori')) {
        $cat = $categories->firstWhere('slug', request('kategori'));
        $label = $cat ? $cat->name : request('kategori');
        $filterAktif[] = ['label' => 'Kategori: ' . $label, 'url' => route('jelajah', request()->except('kategori'))];
    }
@endphp

@if (count($filterAktif) > 0)
    <div class="mt-3 flex flex-wrap items-center gap-2">
        <span class="text-[11px] font-semibold text-[#9B2C4A]">Filter Aktif:</span>

        @foreach ($filterAktif as $filter)
            <a href="{{ $filter['url'] }}"
               class="inline-flex items-center gap-1.5 rounded-full bg-[#FBD5DD] px-3 py-1 text-[11px] font-semibold text-[#75000F] transition hover:bg-[#F6BBCF]">
                {{ $filter['label'] }}
                <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </a>
        @endforeach

        <a href="{{ route('jelajah') }}"
           class="text-[11px] font-semibold text-[#75000F] underline hover:text-[#5E000C]">
            Hapus Semua
        </a>
    </div>
@endif
        {{-- JUDUL --}}
        <div class="mt-10 flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
            <div>
                <p class="text-[10px] font-bold tracking-widest text-[#9B2C4A]">EKSPLORASI AGENDA</p>
                <h1 class="mt-1 text-3xl font-extrabold text-[#75000F] md:text-4xl">Jelajahi Semua Event</h1>
            </div>
            <p class="flex items-center gap-2 text-xs text-[#9B2C4A]">
                <span class="h-2 w-2 rounded-full bg-[#75000F]"></span>
                Menampilkan <span id="jumlah" class="font-bold">{{ $events->count() }}</span> event seru di sekitarmu.
            </p>
        </div>

        {{-- DAFTAR EVENT --}}
        <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($events as $e)
                <article data-event data-kategori="{{ $e->ticket_type }}" data-harga="{{ $e->price }}"
                         class="overflow-hidden rounded-2xl bg-white shadow-lg shadow-[#75000F]/10">
                    <div class="relative">
                        <img src="{{ asset('images/events/' . $e->image) }}" alt="{{ $e->title }}"
                             class="aspect-[16/9] w-full bg-[#FBD5DD] object-cover">
                        <span class="absolute left-3 top-3 rounded-full bg-[#FFF5F5]/95 px-4 py-1.5 text-xs font-semibold text-[#75000F]">
                            {{ $e->location_detail }}
                        </span>
                    </div>
                    <div class="p-4">
                        <p class="flex items-center gap-1.5 text-[11px] font-medium text-[#9B2C4A]">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2"/></svg>
                            {{ $e->start_at->format('l, d M Y • H:i') }} WIB
                        </p>
                        <h3 class="mt-2 text-base font-bold text-[#4A0510]">{{ $e->title }}</h3>
                        <p class="mt-1 line-clamp-2 text-xs leading-relaxed text-[#9B2C4A]">{{ $e->description }}</p>

                        <div class="mt-4 flex items-end justify-between">
                            <div>
                                <p class="text-[10px] text-[#9B2C4A]">Biaya Tiket</p>
                                <p class="text-sm font-bold text-[#4A0510]">
                                    {{ $e->ticket_type === 'gratis' ? 'Gratis' : 'Rp ' . number_format($e->price, 0, ',', '.') }}
                                </p>
                            </div>
                            <a href="{{ route('event.detail', \Illuminate\Support\Str::slug($e->title)) }}"
                                class="inline-flex items-center gap-1.5 rounded-full bg-[#75000F] px-4 py-2 text-xs font-semibold text-white transition hover:bg-[#5E000C]">
                                Detail
                                <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m0 0l-6-6m6 6l-6 6"/></svg>
                            </a>
                        </div>
                    </div>
                </article>
  @empty
    <div class="col-span-full rounded-2xl bg-white py-20 px-6 text-center shadow-[0_10px_40px_rgba(117,0,15,0.06)]">
        {{-- Icon --}}
        <div class="mx-auto mb-5 flex h-20 w-20 items-center justify-center rounded-full bg-[#FBD5DD]/50 relative">
            <div class="flex h-16 w-16 items-center justify-center rounded-full bg-[#FBD5DD]">
                <svg class="h-8 w-8 text-[#E58BA0]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <rect x="3" y="5" width="18" height="16" rx="2"/>
                    <path stroke-linecap="round" d="M8 3v4M16 3v4M3 11h18"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 16l6-6M9 10l6 6"/>
                </svg>
            </div>
            {{-- Icon search kecil di pojok kanan bawah --}}
            <div class="absolute bottom-0 right-0 flex h-7 w-7 items-center justify-center rounded-full bg-[#FBD5DD] shadow-sm">
                <svg class="h-3.5 w-3.5 text-[#75000F]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <circle cx="11" cy="11" r="7"/>
                    <path stroke-linecap="round" d="m16 16 4 4"/>
                </svg>
            </div>
        </div>

        {{-- Judul --}}
        <h3 class="text-xl font-bold text-[#75000F]">Belum ada kegiatan yang cocok</h3>

        {{-- Deskripsi --}}
        <p class="mx-auto mt-2 max-w-md text-sm leading-relaxed text-[#9B2C4A]">
            Coba ubah kata kunci atau sesuaikan filter pencarianmu untuk menemukan acara komunitas lainnya.
        </p>

        {{-- Tombol --}}
        <div class="mt-8 flex flex-wrap items-center justify-center gap-4">
            <a href="{{ route('jelajah') }}"
               class="inline-flex items-center gap-2 rounded-full bg-[#FBD5DD] px-6 py-3 text-sm font-semibold text-[#75000F] transition hover:bg-[#F6BBCF]">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                </svg>
                Reset Filter & Pencarian
            </a>
            <a href="{{ route('jelajah') }}"
               class="text-sm font-semibold text-[#75000F] hover:underline">
                Jelajahi Semua Kategori →
            </a>
        </div>
    </div>
@endforelse
        </div>

        <p id="kosong" class="mt-10 hidden text-center text-sm text-[#9B2C4A]">Belum ada event di kategori ini.</p>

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
                    // Ambil kategori pertama untuk badge
                    $kategoriUtama = $r->categories->first();
                    $badgeKategori = $kategoriUtama ? $kategoriUtama->name : 'Lainnya';

                    // Dummy follower count (nanti bisa dari tabel registrations)
                    $hadir = rand(20, 100);
                @endphp

                <article class="group overflow-hidden rounded-2xl bg-white shadow-lg shadow-[#75000F]/5 transition hover:shadow-xl hover:shadow-[#75000F]/10">
                    {{-- Gambar --}}
                    <div class="relative">
                        <img src="{{ asset('images/events/' . $r->image) }}" alt="{{ $r->title }}"
                             class="aspect-[16/10] w-full bg-[#FBD5DD] object-cover">

                        {{-- Badge Kategori di kiri atas --}}
                        <span class="absolute left-3 top-3 rounded-full bg-white/95 px-3 py-1 text-[10px] font-bold text-[#75000F] shadow-sm">
                            {{ $badgeKategori }}
                        </span>

                        {{-- Badge Harga di kanan bawah --}}
                        <span class="absolute bottom-3 right-3 rounded-full bg-[#75000F] px-3 py-1.5 text-[10px] font-bold text-white shadow-sm">
                            {{ $r->ticket_type === 'gratis' ? 'Gratis' : 'Rp ' . number_format($r->price, 0, ',', '.') }}
                        </span>
                    </div>

                    {{-- Konten --}}
                    <div class="p-4">
                        <p class="flex items-center gap-1.5 text-[11px] font-medium text-[#9B2C4A]">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <rect x="3" y="5" width="18" height="16" rx="2"/>
                                <path stroke-linecap="round" d="M8 3v4M16 3v4M3 11h18"/>
                            </svg>
                            {{ $r->start_at->translatedFormat('l, d M • H:i') }} WIB
                        </p>

                        <h3 class="mt-2 line-clamp-2 text-base font-bold text-[#4A0510]">
                            {{ $r->title }}
                        </h3>

                        <p class="mt-1 line-clamp-2 text-xs leading-relaxed text-[#9B2C4A]">
                            {{ $r->description }}
                        </p>

                        {{-- Avatar + Jumlah Hadir --}}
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
        <div class="mt-10 flex flex-col gap-4 rounded-2xl bg-white/70 p-5 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-4">
                <div class="flex -space-x-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-full border-2 border-white bg-[#F6BBCF] text-[11px] font-bold text-[#75000F]">RS</span>
                    <span class="flex h-10 w-10 items-center justify-center rounded-full border-2 border-white bg-[#4A0510] text-[11px] font-bold text-white">AM</span>
                    <span class="flex h-10 w-10 items-center justify-center rounded-full border-2 border-white bg-[#75000F] text-[11px] font-bold text-white">ON</span>
                </div>
                <div>
                    <p class="text-sm font-bold text-[#4A0510]">1.400+ Teman Komunitas</p>
                    <p class="text-xs text-[#9B2C4A]">Telah bergabung dan bertemu di event pekan ini</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <span class="text-xs text-[#9B2C4A]">Punya inisiatif event sendiri?</span>
                <a href="{{ route('login') }}" class="rounded-full bg-white px-4 py-2 text-xs font-semibold text-[#75000F] shadow-sm transition hover:bg-[#FFE4E6]">Buat Event</a>
            </div>
        </div>
    </main>

    {{-- FOOTER --}}
    <footer class="bg-[#75000F] text-white">
        <div class="mx-auto flex w-full max-w-[1800px] flex-col gap-8 px-6 pt-10 md:flex-row md:justify-between md:px-[6%]">
            <div>
                <img src="{{ asset('images/logo-fomo.png') }}" alt="FOMO" class="h-6 w-auto brightness-0 invert">
                <p class="mt-2 text-xs text-[#FBD5DD]">Platform Event Komunitas</p>
            </div>
            <div class="flex gap-16 text-xs">
                <div>
                    <p class="font-bold tracking-widest">NAVIGASI</p>
                    <ul class="mt-3 space-y-2 text-[#FBD5DD]">
                        <li><a href="{{ route('home') }}" class="hover:text-white">Beranda</a></li>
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
        <p class="mx-auto w-full max-w-[1800px] px-6 py-8 text-xs text-[#FBD5DD] md:px-[6%]">© 2026 FOMO Inc. Hak cipta dilindungi.</p>
    </footer>

    <script>
        const chips = document.querySelectorAll('[data-chip]');
        const cards = document.querySelectorAll('[data-event]');
        const jumlah = document.getElementById('jumlah');
        const kosong = document.getElementById('kosong');

        chips.forEach(chip => chip.addEventListener('click', () => {
            const f = chip.dataset.chip;

            chips.forEach(c => {
                const on = c === chip;
                c.classList.toggle('bg-[#75000F]', on);
                c.classList.toggle('text-white', on);
                c.classList.toggle('bg-white', !on);
                c.classList.toggle('text-[#75000F]', !on);
            });

            let n = 0;
            cards.forEach(card => {
                const harga = parseFloat(card.dataset.harga) || 0;
                const cocok = f === 'semua'
                    || (f === 'gratis' && harga === 0)
                    || (f === 'berbayar' && harga > 0)
                    || card.dataset.kategori === f;
                card.classList.toggle('hidden', !cocok);
                if (cocok) n++;
            });

            jumlah.textContent = n;
            kosong.classList.toggle('hidden', n !== 0);
        }));
    </script>
</body>
</html>