<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FOMO - Platform Kegiatan Komunitas</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#FFF5F5] font-['Plus_Jakarta_Sans'] text-[#4A0510] antialiased">

    @if (Auth::check())
        @include('partials.navbar-peserta')
    @else
        @include('partials.navbar-guest')
    @endif

    {{-- HERO --}}
    <section class="bg-[#75000F] pb-24 pt-14 text-white">
        <div class="mx-auto grid w-full max-w-[1800px] items-center gap-10 px-6 md:grid-cols-2 md:gap-16 md:px-[6%]">

            {{-- TEKS HERO --}}
            <div class="reveal">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-[#FFE4E6] px-3 py-1 text-[11px] font-semibold text-[#75000F]">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-4.13a4 4 0 11-8 0 4 4 0 018 0zm6 0a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    Hub komunitas
                </span>

                <h1 class="mt-5 text-4xl font-medium leading-tight tracking-tight md:text-5xl">
                    Temukan kegiatan seru<br class="hidden md:block">
                    dengan mudah
                </h1>

                <p class="mt-4 max-w-md text-sm leading-relaxed text-[#FBD5DD]">
                    Kegiatan komunitas dan penyelenggara favoritmu, semua di satu tempat.
                </p>

                <a href="{{ route('jelajah') }}"
                   class="mt-7 inline-flex items-center gap-2 rounded-full border border-white/70 px-6 py-3 text-sm font-semibold text-white transition hover:bg-white hover:text-[#75000F]">
                    Jelajah kegiatan
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m0 0l-6-6m6 6l-6 6"/>
                    </svg>
                </a>
            </div>

            {{-- GAMBAR HERO + GRADASI --}}
            <div class="reveal relative overflow-hidden rounded-3xl shadow-2xl shadow-black/30" style="--delay: 150ms">
                <img
                    src="{{ asset('images/featured-community-event.png') }}"
                    alt="Featured community event"
                    class="h-full w-full object-cover"
                >
                <div class="pointer-events-none absolute inset-x-0 bottom-0 h-1/4 bg-gradient-to-t from-[#75000F]/80 to-transparent"></div>
            </div>
        </div>
    </section>


    {{-- SEARCH BAR (dengan autocomplete lokasi) --}}
    <section class="relative z-10 -mt-8 flex justify-center px-4 sm:px-6">
        <form
            action="{{ route('jelajah') }}"
            method="GET"
            class="reveal flex w-full max-w-5xl flex-col gap-1 rounded-3xl bg-white p-2 shadow-[0_15px_40px_rgba(117,0,15,0.18)] sm:flex-row sm:items-center sm:gap-0 sm:rounded-full"
            style="--delay: 200ms"
        >
            {{-- KEYWORD --}}
            <label for="keyword" class="flex min-w-0 flex-1 items-center gap-3 px-4 py-2">
                <svg class="h-4 w-4 shrink-0 text-[#75000F]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <circle cx="11" cy="11" r="7"/>
                    <path stroke-linecap="round" d="m16 16 4 4"/>
                </svg>
                <input
                    id="keyword"
                    type="text"
                    name="keyword"
                    value="{{ request('keyword') }}"
                    placeholder="Cari kegiatan"
                    class="w-full min-w-0 bg-transparent text-sm text-[#4A0510] outline-none placeholder:text-[#E58BA0]"
                >
            </label>

            <div class="hidden h-6 w-px bg-[#F5C6D0] sm:block"></div>

            {{-- LOKASI + AUTOCOMPLETE --}}
            <div class="relative min-w-0 flex-1">
                <label for="lokasi" class="flex items-center gap-3 px-4 py-2">
                    <svg class="h-4 w-4 shrink-0 text-[#75000F]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <input
                        id="lokasi"
                        type="text"
                        name="lokasi"
                        value="{{ request('lokasi') }}"
                        placeholder="Kota atau lokasi"
                        autocomplete="off"
                        class="w-full min-w-0 bg-transparent text-sm text-[#4A0510] outline-none placeholder:text-[#E58BA0]"
                    >
                </label>

                <div id="saran-lokasi"
                     class="absolute left-0 right-0 top-full z-50 mt-3 hidden max-h-72 overflow-y-auto rounded-2xl border border-[#F5C6D0] bg-white py-2 shadow-xl"></div>
            </div>

            <div class="hidden h-6 w-px bg-[#F5C6D0] sm:block"></div>

            {{-- TANGGAL --}}
            <label for="tanggal" class="flex min-w-0 flex-1 items-center gap-3 px-4 py-2">
                <svg class="h-4 w-4 shrink-0 cursor-pointer text-[#75000F]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"
                     onclick="document.getElementById('tanggal').focus(); try { document.getElementById('tanggal').showPicker(); } catch (e) {}">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z"/>
                </svg>
                <input
                    id="tanggal"
                    type="text"
                    name="tanggal"
                    value="{{ request('tanggal') }}"
                    placeholder="Tanggal kegiatan"
                    onfocus="this.type='date'; try { this.showPicker(); } catch (e) {}"
                    onblur="if (!this.value) this.type='text'"
                    class="w-full min-w-0 bg-transparent text-sm text-[#4A0510] outline-none placeholder:text-[#E58BA0] [&::-webkit-calendar-picker-indicator]:hidden"
                >
            </label>

            {{-- TOMBOL CARI --}}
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


    {{-- TENTANG KAMI --}}
    <section class="mx-auto grid w-full max-w-[1800px] items-center gap-10 px-6 py-20 md:grid-cols-2 md:gap-16 md:px-[6%]">
        <div class="reveal">
            <img src="{{ asset('images/Overlay-Border-Shadow.png') }}" alt="Komunitas FOMO" class="w-full">
        </div>

        <div class="reveal w-full min-w-0" style="--delay: 150ms">
            <span class="inline-block rounded-full bg-[#FFE4E6] px-3 py-1 text-[10px] font-bold tracking-widest text-[#75000F]">
                TENTANG KAMI
            </span>

            <h2 class="mt-4 text-3xl font-extrabold text-[#75000F] md:text-4xl">
                Kenalan sama FOMO?
            </h2>

            <p class="mt-3 max-w-md text-sm leading-relaxed text-[#9B2C4A]">
                FOMO membantu kamu menemukan informasi kegiatan yang sesuai
                dengan minat, hobi, dan kebutuhanmu. Mulai dari workshop,
                seminar, kegiatan komunitas, hingga acara hiburan,
                semuanya bisa kamu jelajahi dalam satu tempat.
            </p>
        </div>
    </section>


    {{-- KEGIATAN PILIHAN --}}
    <section id="event" class="rounded-t-[40px] bg-[#F6BBCF] py-16">
        <div class="mx-auto w-full max-w-[1800px] px-6 md:px-[6%]">

            <div class="reveal flex flex-col items-center justify-between gap-3 sm:flex-row">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-[#9B2C4A]">
                        Pilihan untukmu
                    </span>
                    <h2 class="mt-1 text-2xl font-extrabold text-[#75000F]">
                        Kegiatan pilihan minggu ini
                    </h2>
                </div>

                <a href="{{ route('jelajah') }}" class="text-sm font-semibold text-[#75000F] transition hover:underline">
                    Lihat semua kegiatan →
                </a>
            </div>

            <div class="mt-10 grid gap-6 md:grid-cols-3">
    @forelse ($events as $event)
        <div class="reveal" style="--delay: {{ $loop->index * 120 }}ms">
            <article class="h-full overflow-hidden rounded-2xl bg-white shadow-lg shadow-[#75000F]/10 transition duration-300 hover:-translate-y-1 hover:shadow-xl">
                <div class="relative overflow-hidden">
                    {{-- Sesuaikan path image: 'images/' atau 'storage/events/' --}}
                    <img
                        src="{{ Storage::url(str_contains($event->image ?? '', '/') ? $event->image : 'events/' . $event->image) }}"
                        alt="{{ $event->title }}"
                        class="aspect-[366/192] w-full bg-[#FBD5DD] object-cover"
                        onerror="this.onerror=null;this.src='{{ asset('images/logo-fomo.png') }}';"
                    >
                    @if ($event->categories->isNotEmpty())
                        <span class="absolute left-3 top-3 rounded-full bg-[#FFE4E6] px-3 py-1 text-[11px] font-semibold text-[#75000F]">
                            {{ $event->categories->first()->name }}
                        </span>
                    @endif
                </div>

                <div class="flex items-end justify-between gap-3 p-4">
                    <div>
                        <h3 class="text-base font-bold text-[#4A0510]">
                            {{ $event->title }}
                        </h3>
                        <p class="mt-1 text-xs text-[#9B2C4A]">
                            {{ \Carbon\Carbon::parse($event->start_at)->translatedFormat('D, j M') }}
                            ·
                            {{ $event->price == 0 ? 'Gratis' : 'Rp' . number_format($event->price, 0, ',', '.') }}
                        </p>
                    </div>

                    <a href="{{ Auth::check() ? route('event.detail', $event->share_slug) : route('login') }}"
                    class="shrink-0 rounded-full bg-[#75000F] px-4 py-1.5 text-xs font-semibold text-white transition hover:bg-[#5E000C]">
                        {{ Auth::check() ? 'Lihat Kegiatan' : 'Daftar' }}
                    </a>
                </div>
            </article>
        </div>
                @empty
                <div class="col-span-3 rounded-2xl bg-white/60 py-12 text-center text-sm text-[#9B2C4A]">
                    Belum ada kegiatan yang tersedia minggu ini.
                </div>
            @endforelse
            </div> {{-- Penutup grid md:grid-cols-3 --}}
        </div> {{-- Penutup mx-auto max-w-[1800px] --}}
    </section> {{-- Penutup section bg-[#F6BBCF] --}}

    {{-- SECTION MEMBERSHIP / SUBSCRIPTION --}}
<section id="membership" class="bg-[#FFF5F5] py-20">
    <div class="mx-auto w-full max-w-[1800px] px-6 md:px-[6%]">

        {{-- HEADER --}}
        <div class="reveal mx-auto max-w-2xl text-center">
            <span class="inline-block rounded-full bg-[#FFE4E6] px-3 py-1 text-[10px] font-bold tracking-widest text-[#75000F]">
                MEMBERSHIP
            </span>
            <h2 class="mt-4 text-3xl font-extrabold text-[#75000F] md:text-4xl">
                Upgrade pengalaman FOMO kamu
            </h2>
            <p class="mt-3 text-sm leading-relaxed text-[#9B2C4A]">
                Dapatkan early access, diskon tiket, dan benefit eksklusif lain
                dengan menjadi FOMO+ Member.
            </p>
        </div>

        {{-- CARD PLAN (dengan transisi reveal seperti card event) --}}
        <div class="mt-10 grid gap-6 md:grid-cols-2 md:gap-8 max-w-4xl mx-auto">

            {{-- CARD FREE --}}
            <div class="reveal" style="--delay: 0ms">
                <div class="flex h-full flex-col rounded-3xl bg-white p-8 shadow-[0_15px_40px_rgba(117,0,15,0.10)]">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-extrabold text-[#75000F]">Free</h3>
                        <span class="rounded-full bg-[#FFF0F2] px-3 py-1 text-[10px] font-bold text-[#9B2C4A]">
                            Plan Aktif
                        </span>
                    </div>

                    <div class="mt-5">
                        <span class="text-4xl font-extrabold text-[#75000F]">Rp 0</span>
                        <span class="text-sm text-[#9B2C4A]">/selamanya</span>
                    </div>

                    <ul class="mt-6 flex-1 space-y-3 text-sm text-[#4A0510]">
                        <li class="flex items-start gap-2">
                            <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#75000F]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            Beli tiket event publik
                        </li>
                        <li class="flex items-start gap-2">
                            <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#75000F]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            Profil standar
                        </li>
                        <li class="flex items-start gap-2 text-[#C98A9A]">
                            <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                            Early access
                        </li>
                        <li class="flex items-start gap-2 text-[#C98A9A]">
                            <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                            Diskon tiket 10%
                        </li>
                        <li class="flex items-start gap-2 text-[#C98A9A]">
                            <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                            Bebas service fee
                        </li>
                        <li class="flex items-start gap-2 text-[#C98A9A]">
                            <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                            Badge FOMO+ Member
                        </li>
                        <li class="flex items-start gap-2 text-[#C98A9A]">
                            <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                            Priority waitlist
                        </li>
                        <li class="flex items-start gap-2 text-[#C98A9A]">
                            <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                            Support prioritas
                        </li>
                    </ul>

                    <button disabled
                            class="mt-8 w-full rounded-full border border-[#F5C6D0] px-6 py-3 text-sm font-semibold text-[#9B2C4A] cursor-not-allowed">
                        Plan Aktif
                    </button>
                </div>
            </div>

            {{-- CARD FOMO+ --}}
            <div class="reveal" style="--delay: 120ms">
                <div class="relative flex h-full flex-col rounded-3xl bg-[#75000F] p-8 text-white shadow-[0_20px_50px_rgba(117,0,15,0.30)]">
                    <span class="absolute -top-3 left-1/2 -translate-x-1/2 rounded-full bg-[#FFE4E6] px-4 py-1 text-[10px] font-bold text-[#75000F] shadow">
                        ⭐ PALING POPULER
                    </span>

                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-extrabold">FOMO+</h3>
                    </div>

                    <div class="mt-5">
                        <span class="text-4xl font-extrabold">Rp 29.000</span>
                        <span class="text-sm text-[#FBD5DD]">/bulan</span>
                    </div>

                    <ul class="mt-6 flex-1 space-y-3 text-sm text-[#FBD5DD]">
                        <li class="flex items-start gap-2">
                            <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#FFE4E6]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            Semua fitur Free
                        </li>
                        <li class="flex items-start gap-2">
                            <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#FFE4E6]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            Early access 24–48 jam
                        </li>
                        <li class="flex items-start gap-2">
                            <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#FFE4E6]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            Diskon tiket 10%
                        </li>
                        <li class="flex items-start gap-2">
                            <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#FFE4E6]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            Bebas service fee
                        </li>
                        <li class="flex items-start gap-2">
                            <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#FFE4E6]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            Badge FOMO+ Member
                        </li>
                        <li class="flex items-start gap-2">
                            <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#FFE4E6]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            Priority waitlist
                        </li>
                        <li class="flex items-start gap-2">
                            <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#FFE4E6]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            Support prioritas
                        </li>
                    </ul>

                    <button type="button"
                            class="mt-8 w-full rounded-full bg-white px-6 py-3 text-sm font-semibold text-[#75000F] transition hover:bg-[#FFE4E6]">
                        Upgrade ke FOMO+
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

    {{-- FOOTER --}}
    <footer class="bg-[#75000F] text-white">
        <div class="mx-auto flex w-full max-w-[1800px] flex-col gap-6 px-6 py-10 md:flex-row md:items-end md:justify-between md:px-[6%]">
            <div>
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/logo-fomo.png') }}" alt="FOMO" class="h-6 w-auto brightness-0 invert">
                    <span class="text-xs font-medium text-[#FBD5DD]">Platform Kegiatan Komunitas</span>
                </div>
                <p class="mt-2 max-w-xs text-xs leading-relaxed text-[#FBD5DD]">
                    Jelajahi, temukan, dan ikuti kegiatan komunitas favoritmu.
                </p>
            </div>

            <div class="text-xs text-[#FBD5DD] md:text-right">
                <ul class="flex flex-wrap items-center gap-x-4 gap-y-1 md:justify-end">
                    <li><a href="{{ route('jelajah') }}" class="hover:text-white">Jelajah Kegiatan</a></li>
                    <li><a href="#" class="hover:text-white">Bantuan</a></li>
                    <li><a href="#" class="hover:text-white">Syarat &amp; Ketentuan</a></li>
                    <li><a href="#" class="hover:text-white">Privasi</a></li>
                </ul>
                <p class="mt-3">© {{ date('Y') }} FOMO. Hak cipta dilindungi.</p>
            </div>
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

    {{-- SCRIPT TOGGLE SUBSCRIPTION --}}
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const btnBulanan = document.getElementById('toggle-bulanan');
        const btnTahunan = document.getElementById('toggle-tahunan');
        const harga = document.getElementById('harga-fomo');
        const periode = document.getElementById('periode-fomo');
        const hemat = document.getElementById('hemat-fomo');

        if (!btnBulanan || !btnTahunan) return;

        const setActive = (active, inactive) => {
            active.classList.add('bg-[#75000F]', 'text-white');
            active.classList.remove('text-[#9B2C4A]');
            inactive.classList.remove('bg-[#75000F]', 'text-white');
            inactive.classList.add('text-[#9B2C4A]');
        };

        btnBulanan.addEventListener('click', () => {
            setActive(btnBulanan, btnTahunan);
            harga.textContent = 'Rp 29.000';
            periode.textContent = '/bulan';
            hemat.classList.add('hidden');
        });

        btnTahunan.addEventListener('click', () => {
            setActive(btnTahunan, btnBulanan);
            harga.textContent = 'Rp 249.000';
            periode.textContent = '/tahun';
            hemat.classList.remove('hidden');
        });
    });
    </script>
</body>
</html>