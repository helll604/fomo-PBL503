@php
    $chips = [
        ['semua', 'Semua'],
        ['gratis', 'Gratis'],
        ['berbayar', 'Berbayar'],
        ['Teknologi & Teknik', 'Teknologi & Teknik'],
        ['Karier & Bisnis', 'Karier & Bisnis'],
        ['Kreatif & Gaya Hidup', 'Kreatif & Gaya Hidup'],
        ['Edukasi & Soft Skills', 'Edukasi & Soft Skills'],
        ['Lainnya', 'Lainnya'],
    ];

    $events = [
        [
            'slug' => 'meetup-komunitas-kreatif',
            'img' => 'events/meetup-komunitas-kreatif.png',
            'kategori' => 'Kreatif & Gaya Hidup',
            'waktu' => 'Sabtu, 17 Okt 2026 • 15:00 WIB',
            'title' => 'Meetup Komunitas Kreatif',
            'desc' => 'Kumpul santai untuk berkolaborasi, berbagi ide, dan membangun relasi dengan komunitas kreatif.',
            'harga' => 0,
        ],
        [
            'slug' => 'workshop-umkm-digital',
            'img' => 'events/workshop-umkm-digital.png',
            'kategori' => 'Karier & Bisnis',
            'waktu' => 'Minggu, 18 Okt 2026 • 09:30 WIB',
            'title' => 'Workshop UMKM Digital',
            'desc' => 'Pelajari strategi pemasaran digital, optimalisasi media sosial, dan pengembangan bisnis.',
            'harga' => 75000,
        ],
        [
            'slug' => 'malam-musik-komunitas',
            'img' => 'events/malam-musik-komunitas.png',
            'kategori' => 'Lainnya',
            'waktu' => 'Jumat, 23 Okt 2026 • 19:30 WIB',
            'title' => 'Malam Musik Komunitas',
            'desc' => 'Nikmati pertunjukan musik akustik bersama talenta independen dan komunitas lokal.',
            'harga' => 50000,
        ],
        [
            'slug' => 'sesi-berbagi-desain-kopi',
            'img' => 'events/sesi-desain-kopi.png',
            'kategori' => 'Edukasi & Soft Skills',
            'waktu' => 'Sabtu, 24 Okt 2026 • 10:00 WIB',
            'title' => 'Sesi Berbagi Desain & Kopi',
            'desc' => 'Diskusi santai mengenai portofolio, desain visual, dan pengalaman berkarya.',
            'harga' => 0,
        ],
        [
            'slug' => 'festival-kuliner-budaya-lokal',
            'img' => 'events/festival-kuliner.png',
            'kategori' => 'Lainnya',
            'waktu' => 'Minggu, 25 Okt 2026 • 11:00 WIB',
            'title' => 'Festival Kuliner & Budaya Lokal',
            'desc' => 'Jelajahi kuliner khas daerah dan nikmati pertunjukan seni budaya lokal.',
            'harga' => 25000,
        ],
        [
            'slug' => 'akustik-indie-senja',
            'img' => 'events/akustik-indie-senja.png',
            'kategori' => 'Lainnya',
            'waktu' => 'Sabtu, 31 Okt 2026 • 17:00 WIB',
            'title' => 'Akustik Indie Senja',
            'desc' => 'Nikmati suasana senja dengan alunan musik dan penampilan musisi independen.',
            'harga' => 40000,
        ],
    ];
@endphp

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
        <form id="formCariEvent"
              class="flex flex-col gap-3 rounded-3xl bg-white p-3 shadow-[0_10px_30px_rgba(117,0,15,0.10)] md:flex-row md:items-center md:rounded-full md:p-2.5">

            <label class="flex flex-1 items-center gap-3 px-4 py-1">
                <svg class="h-5 w-5 shrink-0 text-[#75000F]"
                     fill="none" stroke="currentColor" stroke-width="1.8"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>

                <span class="block w-full">
                    <span class="block text-[9px] font-bold tracking-widest text-[#9B2C4A]">
                        LOKASI
                    </span>

                    <input id="inputLokasi"
                           type="text"
                           placeholder="Kota, kabupaten, atau provinsi"
                           class="w-full bg-transparent text-sm font-medium text-[#4A0510] outline-none placeholder:text-[#D9A0AD]">
                </span>
            </label>

            <div class="hidden h-8 w-px bg-[#F5C6D0] md:block"></div>

            <label class="flex flex-1 items-center gap-3 px-4 py-2">
                <svg class="h-5 w-5 shrink-0 text-[#75000F]"
                     fill="none" stroke="currentColor" stroke-width="1.8"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z"/>
                </svg>

                <input id="inputTanggal"
                       type="text"
                       placeholder="Tanggal event"
                       onfocus="this.type='date'"
                       onblur="if (!this.value) this.type='text'"
                       class="w-full bg-transparent text-sm text-[#4A0510] outline-none placeholder:text-[#D9A0AD]">
            </label>

            <button type="submit"
                    class="flex items-center justify-center gap-2 rounded-full bg-[#75000F] px-8 py-3 text-sm font-semibold text-white transition hover:bg-[#5E000C]">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M21 21l-4.35-4.35M17 10a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                Cari
            </button>
        </form>

        {{-- FILTER KATEGORI --}}
        <div class="mt-5 flex flex-wrap gap-2">
            @foreach ($chips as $i => $chip)
                <button type="button"
                        data-chip="{{ $chip[0] }}"
                        class="rounded-full border px-4 py-2 text-xs font-semibold transition
                        {{ $i === 0
                            ? 'border-[#75000F] bg-[#75000F] text-white'
                            : 'border-white bg-white text-[#75000F] hover:border-[#75000F]' }}">
                    {{ $chip[1] }}
                </button>
            @endforeach
        </div>

        {{-- JUDUL --}}
        <div class="mt-10 flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
            <div>
                <p class="text-[10px] font-bold tracking-[0.2em] text-[#9B2C4A]">
                    EKSPLORASI AGENDA
                </p>

                <h1 class="mt-1 text-3xl font-extrabold text-[#75000F] md:text-4xl">
                    Jelajahi Semua Event
                </h1>

                <p class="mt-2 text-sm text-[#9B2C4A]">
                    Temukan kegiatan menarik sesuai minatmu.
                </p>
            </div>

            <p class="flex items-center gap-2 text-xs text-[#9B2C4A]">
                <span class="h-2 w-2 rounded-full bg-[#75000F]"></span>
                Menampilkan <span id="jumlah" class="font-bold">{{ count($events) }}</span> event
            </p>
        </div>

        {{-- DAFTAR EVENT --}}
        <div id="daftarEvent" class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">

            @foreach ($events as $e)
                <article
                    data-event
                    data-kategori="{{ $e['kategori'] }}"
                    data-harga="{{ $e['harga'] }}"
                    data-judul="{{ $e['title'] }}"
                    data-lokasi=""
                    data-tanggal=""
                    class="overflow-hidden rounded-2xl bg-white shadow-lg shadow-[#75000F]/10 transition duration-300 hover:-translate-y-1 hover:shadow-xl">

                    <div class="relative overflow-hidden">
                        <img src="{{ asset('images/' . $e['img']) }}"
                             alt="{{ $e['title'] }}"
                             class="aspect-[16/9] w-full bg-[#FBD5DD] object-cover transition duration-300 hover:scale-105"
                             onerror="this.onerror=null;this.src='{{ asset('images/logo-fomo.png') }}';">

                        <span class="absolute left-3 top-3 rounded-full bg-[#FFF5F5]/95 px-3 py-1.5 text-xs font-semibold text-[#75000F]">
                            {{ $e['kategori'] }}
                        </span>

                       
                    </div>

                    <div class="p-5">
                        <p class="flex items-start gap-2 text-[11px] font-medium text-[#9B2C4A]">
                            <svg class="mt-0.5 h-3.5 w-3.5 shrink-0"
                                 fill="none" stroke="currentColor" stroke-width="1.8"
                                 viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="9"/>
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M12 7v5l3 2"/>
                            </svg>
                            {{ $e['waktu'] }}
                        </p>

                        <h2 class="mt-3 text-base font-bold text-[#4A0510]">
                            {{ $e['title'] }}
                        </h2>

                        <p class="mt-2 line-clamp-2 text-xs leading-relaxed text-[#9B2C4A]">
                            {{ $e['desc'] }}
                        </p>

                        <div class="mt-5 flex items-end justify-between gap-3 border-t border-[#FCE3E8] pt-4">
                            <div>
                                <p class="text-[10px] text-[#9B2C4A]">
                                    Biaya Tiket
                                </p>

                                <p class="mt-1 text-sm font-bold text-[#4A0510]">
                                    {{ $e['harga'] === 0
                                        ? 'Gratis'
                                        : 'Rp ' . number_format($e['harga'], 0, ',', '.') }}
                                </p>
                            </div>

                            <a href="{{ route('event.detail', ['slug' => $e['slug']]) }}"
                               class="inline-flex shrink-0 items-center gap-2 rounded-full bg-[#75000F] px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-[#5E000C]">
                                Detail
                                <svg class="h-3.5 w-3.5" fill="none"
                                     stroke="currentColor" stroke-width="2.5"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M5 12h14m0 0l-6-6m6 6l-6 6"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <p id="kosong"
           class="mt-10 hidden rounded-2xl bg-white p-8 text-center text-sm text-[#9B2C4A]">
            Tidak ada event yang sesuai dengan pencarian atau filter kamu.
        </p>

        {{-- AJAKAN KOMUNITAS --}}
        <section class="mt-12 flex flex-col gap-4 rounded-2xl bg-white/80 p-5 sm:flex-row sm:items-center sm:justify-between sm:p-7">
            <div class="flex items-center gap-4">
                <div class="flex -space-x-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-full border-2 border-white bg-[#F6BBCF] text-[11px] font-bold text-[#75000F]">RS</span>
                    <span class="flex h-10 w-10 items-center justify-center rounded-full border-2 border-white bg-[#4A0510] text-[11px] font-bold text-white">AM</span>
                    <span class="flex h-10 w-10 items-center justify-center rounded-full border-2 border-white bg-[#75000F] text-[11px] font-bold text-white">ON</span>
                </div>

                <div>
                    <p class="text-sm font-bold text-[#4A0510]">
                        Temukan Komunitasmu
                    </p>
                    <p class="mt-1 text-xs text-[#9B2C4A]">
                        Temukan kegiatan baru dan perluas relasimu.
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <span class="text-xs text-[#9B2C4A]">
                    Punya inisiatif event sendiri?
                </span>

                <a href="{{ route('login') }}"
                   class="rounded-full bg-[#75000F] px-5 py-2.5 text-xs font-semibold text-white transition hover:bg-[#5E000C]">
                    Buat Event
                </a>
            </div>
        </section>
    </main>

    {{-- FOOTER --}}
    <footer class="bg-[#75000F] text-white">
        <div class="mx-auto flex w-full max-w-[1800px] flex-col gap-8 px-6 py-10 md:flex-row md:justify-between md:px-[6%]">
            <div>
                <a href="{{ route('home') }}">
                    <img src="{{ asset('images/logo-fomo.png') }}"
                         alt="FOMO"
                         class="h-7 w-auto brightness-0 invert">
                </a>

                <p class="mt-3 text-xs text-[#FBD5DD]">
                    Platform Informasi Event dan Komunitas.
                </p>
            </div>

            <div class="flex gap-12 text-xs sm:gap-16">
                <div>
                    <p class="font-bold tracking-widest">NAVIGASI</p>

                    <ul class="mt-3 space-y-2 text-[#FBD5DD]">
                        <li>
                            <a href="{{ route('home') }}" class="transition hover:text-white">
                                Beranda
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('jelajah') }}" class="transition hover:text-white">
                                Jelajah
                            </a>
                        </li>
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
            <p class="mx-auto w-full max-w-[1800px] px-6 py-5 text-xs text-[#FBD5DD] md:px-[6%]">
                © {{ date('Y') }} FOMO. Hak cipta dilindungi.
            </p>
        </div>
    </footer>

    {{-- FILTER DAN PENCARIAN --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const chips = document.querySelectorAll('[data-chip]');
            const cards = document.querySelectorAll('[data-event]');
            const jumlah = document.getElementById('jumlah');
            const kosong = document.getElementById('kosong');
            const formCari = document.getElementById('formCariEvent');
            const inputLokasi = document.getElementById('inputLokasi');
            const inputTanggal = document.getElementById('inputTanggal');

            let filterAktif = 'semua';
            let pencarianAktif = false;

            function terapkanFilter() {
                const kataKunci = pencarianAktif
                    ? inputLokasi.value.trim().toLowerCase()
                    : '';

                const tanggal = pencarianAktif
                    ? inputTanggal.value
                    : '';

                let total = 0;

                cards.forEach(card => {
                    const kategori = card.dataset.kategori;
                    const harga = Number(card.dataset.harga);
                    const judul = card.dataset.judul.toLowerCase();
                    const lokasi = (card.dataset.lokasi || '').toLowerCase();
                    const tanggalEvent = card.dataset.tanggal || '';

                    const cocokKategori =
                        filterAktif === 'semua' ||
                        (filterAktif === 'gratis' && harga === 0) ||
                        (filterAktif === 'berbayar' && harga > 0) ||
                        kategori === filterAktif;

                    const cocokKataKunci =
                        kataKunci === '' ||
                        judul.includes(kataKunci) ||
                        kategori.toLowerCase().includes(kataKunci) ||
                        lokasi.includes(kataKunci);

                    const cocokTanggal =
                        tanggal === '' || tanggalEvent === tanggal;

                    const tampil =
                        cocokKategori && cocokKataKunci && cocokTanggal;

                    card.classList.toggle('hidden', !tampil);

                    if (tampil) {
                        total++;
                    }
                });

                jumlah.textContent = total;
                kosong.classList.toggle('hidden', total !== 0);
            }

            chips.forEach(chip => {
                chip.addEventListener('click', function () {
                    filterAktif = this.dataset.chip;

                    chips.forEach(c => {
                        const aktif = c === this;

                        c.classList.toggle('bg-[#75000F]', aktif);
                        c.classList.toggle('text-white', aktif);
                        c.classList.toggle('border-[#75000F]', aktif);

                        c.classList.toggle('bg-white', !aktif);
                        c.classList.toggle('text-[#75000F]', !aktif);
                        c.classList.toggle('border-white', !aktif);
                    });

                    terapkanFilter();
                });
            });

            formCari.addEventListener('submit', function (e) {
                e.preventDefault();
                pencarianAktif = true;
                terapkanFilter();
            });

            inputLokasi.addEventListener('input', function () {
                if (pencarianAktif) {
                    terapkanFilter();
                }
            });

            inputTanggal.addEventListener('change', function () {
                if (pencarianAktif) {
                    terapkanFilter();
                }
            });
        });
    </script>
</body>
</html>
