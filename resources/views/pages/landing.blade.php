@php
    $events = [
        [
            'img' => 'Overlay-Border-Shadow.png',
            'tag' => 'Seni',
            'title' => 'Meetup komunitas kreatif',
            'meta' => 'Sab, 4 Okt · Gratis',
        ],
        [
            'img' => 'featured-community-event.png',
            'tag' => 'Bisnis & Komunitas',
            'title' => 'Workshop UMKM digital',
            'meta' => 'Min, 5 Okt · Rp75.000',
        ],
        [
            'img' => 'container.png',
            'tag' => null,
            'title' => 'Malam musik komunitas',
            'meta' => 'Jum, 10 Okt · Rp50.000',
        ],
    ];
@endphp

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

    {{-- NAVBAR: TERPISAH BERDASARKAN STATUS LOGIN --}}
    @if (session('user.role') === 'peserta')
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

                <h1 class="mt-5 font-['Plus_Jakarta_Sans'] text-4xl font-medium leading-tight tracking-tight md:text-5xl">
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
                {{-- GRADASI --}}
                <div class="pointer-events-none absolute inset-x-0 bottom-0 h-1/4 bg-gradient-to-t from-[#75000F]/80 to-transparent">
        </div>
    </section>


    {{-- SEARCH BAR --}}
    <section class="relative z-10 -mt-8 flex justify-center px-6">
        <form
            action="{{ route('jelajah') }}"
            method="GET"
            class="reveal flex w-full max-w-3xl flex-col gap-2 rounded-3xl bg-white p-2 shadow-[0_15px_40px_rgba(117,0,15,0.18)] sm:flex-row sm:items-center sm:rounded-full"
            style="--delay: 200ms"
        >

            {{-- LOKASI --}}
            <label class="flex flex-1 items-center gap-3 px-4 py-2">
                <svg class="h-4 w-4 shrink-0 text-[#75000F]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>

                <input
                    type="text"
                    name="lokasi"
                    value="{{ request('lokasi') }}"
                    placeholder="Kota atau lokasi"
                    class="w-full bg-transparent text-sm text-[#4A0510] outline-none placeholder:text-[#E58BA0]"
                >
            </label>

            <div class="hidden h-6 w-px bg-[#F5C6D0] sm:block"></div>

            {{-- TANGGAL --}}
            <label class="flex flex-1 items-center gap-3 px-4 py-2">
                <svg class="h-4 w-4 shrink-0 text-[#75000F]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z"/>
                </svg>

                <input
                    type="date"
                    name="tanggal"
                    value="{{ request('tanggal') }}"
                    class="w-full bg-transparent text-sm text-[#4A0510] outline-none"
                >
            </label>

            {{-- TOMBOL CARI --}}
            <button
                type="submit"
                class="flex items-center justify-center gap-2 rounded-full bg-[#75000F] px-7 py-3 text-sm font-semibold text-white transition hover:bg-[#5E000C]"
            >
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 10a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>

                Cari
            </button>

        </form>
    </section>


    {{-- TENTANG KAMI --}}
    <section class="mx-auto grid w-full max-w-[1800px] items-center gap-10 px-6 py-20 md:grid-cols-2 md:gap-16 md:px-[6%]">

        {{-- GAMBAR --}}
        <div class="reveal">
            <img
                src="{{ asset('images/Overlay-Border-Shadow.png') }}"
                alt="Komunitas FOMO"
                class="w-full"
            >
        </div>

        {{-- TEKS (tombol "Jelajahi Kegiatan" sudah dihapus) --}}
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

                <a
                    href="{{ route('jelajah') }}"
                    class="text-sm font-semibold text-[#75000F] transition hover:underline"
                >
                    Lihat semua kegiatan →
                </a>
            </div>

            <div class="mt-10 grid gap-6 md:grid-cols-3">

                @foreach ($events as $event)
                    {{-- WRAPPER REVEAL: muncul bergantian, hover kartu tetap aman --}}
                    <div class="reveal" style="--delay: {{ $loop->index * 120 }}ms">
                        <article class="h-full overflow-hidden rounded-2xl bg-white shadow-lg shadow-[#75000F]/10 transition duration-300 hover:-translate-y-1 hover:shadow-xl">

                            {{-- GAMBAR EVENT --}}
                            <div class="relative overflow-hidden">
                                <img
                                    src="{{ asset('images/' . $event['img']) }}"
                                    alt="{{ $event['title'] }}"
                                    class="aspect-[366/192] w-full bg-[#FBD5DD] object-cover {{ $event['img'] === 'Overlay-Border-Shadow.png' ? 'scale-110' : '' }}"
                                >

                                @if ($event['tag'])
                                    <span class="absolute left-3 top-3 rounded-full bg-[#FFE4E6] px-3 py-1 text-[11px] font-semibold text-[#75000F]">
                                        {{ $event['tag'] }}
                                    </span>
                                @endif
                            </div>

                            {{-- INFORMASI KEGIATAN --}}
                            <div class="flex items-end justify-between gap-3 p-4">
                                <div>
                                    <h3 class="text-base font-bold text-[#4A0510]">
                                        {{ $event['title'] }}
                                    </h3>

                                    <p class="mt-1 text-xs text-[#9B2C4A]">
                                        {{ $event['meta'] }}
                                    </p>
                                </div>

                                {{-- TAMU DIARAHKAN KE LOGIN --}}
                                {{-- PESERTA YANG LOGIN TIDAK PERLU LOGIN LAGI --}}
                                <a
                                    href="{{ session('user.role') === 'peserta' ? route('jelajah') : route('login') }}"
                                    class="shrink-0 rounded-full bg-[#75000F] px-4 py-1.5 text-xs font-semibold text-white transition hover:bg-[#5E000C]"
                                >
                                    {{ session('user.role') === 'peserta' ? 'Lihat Kegiatan' : 'Daftar' }}
                                </a>
                            </div>

                        </article>
                    </div>
                @endforeach

            </div>
        </div>
    </section>


    {{-- AJAKAN JELAJAH KEGIATAN --}}
    <section class="bg-[#FFF5F5] px-6 py-16">
        <div class="reveal mx-auto max-w-5xl rounded-3xl bg-[#FFE4E6] px-6 py-10 text-center md:px-12 md:py-14">

            <h2 class="text-2xl font-extrabold text-[#75000F] md:text-3xl">
                Siap menemukan kegiatan favoritmu?
            </h2>

            <p class="mx-auto mt-3 max-w-xl text-sm leading-relaxed text-[#9B2C4A]">
                Temukan kegiatan baru, perluas pengalaman, dan ikuti
                acara yang sesuai dengan minatmu bersama FOMO.
            </p>

            <a
                href="{{ route('jelajah') }}"
                class="mt-6 inline-flex items-center gap-2 rounded-full bg-[#75000F] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#5E000C]"
            >
                Mulai Jelajah

                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m0 0l-6-6m6 6l-6 6"/>
                </svg>
            </a>

        </div>
    </section>


    {{-- FOOTER --}}
    <footer class="bg-[#75000F] text-white">
        <div class="mx-auto flex w-full max-w-[1800px] flex-col gap-6 px-6 py-10 md:flex-row md:items-end md:justify-between md:px-[6%]">

            <div>
                <div class="flex items-center gap-3">
                    <img
                        src="{{ asset('images/logo-fomo.png') }}"
                        alt="FOMO"
                        class="h-6 w-auto brightness-0 invert"
                    >

                    <span class="text-xs font-medium text-[#FBD5DD]">
                        Platform Kegiatan Komunitas
                    </span>
                </div>

                <p class="mt-2 max-w-xs text-xs leading-relaxed text-[#FBD5DD]">
                    Jelajahi, temukan, dan ikuti kegiatan komunitas favoritmu.
                </p>
            </div>

            <div class="text-xs text-[#FBD5DD] md:text-right">
                <ul class="flex flex-wrap items-center gap-x-4 gap-y-1 md:justify-end">
                    <li>
                        <a href="{{ route('jelajah') }}" class="hover:text-white">
                            Jelajah Kegiatan
                        </a>
                    </li>

                    <li>
                        <a href="#" class="hover:text-white">
                            Bantuan
                        </a>
                    </li>

                    <li>
                        <a href="#" class="hover:text-white">
                            Syarat &amp; Ketentuan
                        </a>
                    </li>

                    <li>
                        <a href="#" class="hover:text-white">
                            Privasi
                        </a>
                    </li>
                </ul>

                <p class="mt-3">
                    © {{ date('Y') }} FOMO. Hak cipta dilindungi.
                </p>
            </div>

        </div>
    </footer>

</body>
</html>