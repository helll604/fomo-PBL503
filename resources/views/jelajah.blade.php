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
        ['slug' => 'meetup-komunitas-kreatif', 'img' => 'events/meetup-komunitas-kreatif.png', 'kategori' => 'Kreatif & Gaya Hidup', 'label' => 'true', 'waktu' => 'Sabtu, 4 Okt 2025 • 15:00 WIB', 'title' => 'Meetup komunitas kreatif', 'desc' => 'Kumpul santai kolaborasi desainer, seniman, dan penggiat visual untuk berbagi proyek masa depan.', 'harga' => 0],
        ['slug' => 'workshop-umkm-digital', 'img' => 'events/workshop-umkm-digital.png', 'kategori' => 'Karier & Bisnis', 'label' => 'true', 'waktu' => 'Minggu, 5 Okt 2025 • 09:30 WIB', 'title' => 'Workshop UMKM digital', 'desc' => 'Pelajari strategi go-digital, optimalisasi pasar lokal, dan penataan display visual brand lokal.', 'harga' => 75000],
        ['slug' => 'malam-musik-komunitas', 'img' => 'events/malam-musik-komunitas.png', 'kategori' => 'Lainnya', 'label' => 'true', 'waktu' => 'Jumat, 10 Okt 2025 • 19:30 WIB', 'title' => 'Malam musik komunitas', 'desc' => 'Pertunjukan musik akustik hangat dan intim bersama talenta independen kota dari berbagai genre.', 'harga' => 50000],
        ['slug' => 'sesi-berbagi-desain-kopi', 'img' => 'events/malam-musik-komunitas.png', 'kategori' => 'Edukasi & Soft Skills', 'label' => 'true', 'waktu' => 'Sabtu, 11 Okt 2025 • 10:00 WIB', 'title' => 'Sesi Berbagi Desain & Kopi', 'desc' => 'Sesi santai mengulas portofolio, bedah tipografi, dan mencicipi seduhan kopi lokal pilihan.', 'harga' => 0],
        ['slug' => 'festival-kuliner-budaya-lokal', 'img' => 'events/festival-kuliner.png', 'kategori' => 'Lainnya', 'label' => 'true', 'waktu' => 'Minggu, 12 Okt 2025 • 11:00 WIB', 'title' => 'Festival Kuliner & Budaya Lokal', 'desc' => 'Jelajahi sajian kuliner resep warisan nusantara disertai kekayaan seni budaya langsung.', 'harga' => 25000],
        ['slug' => 'akustik-indie-senja', 'img' => 'events/akustik-indie-senja.png', 'kategori' => 'Lainnya', 'label' => 'true', 'waktu' => 'Sabtu, 18 Okt 2025 • 17:00 WIB', 'title' => 'Akustik Indie Senja', 'desc' => 'Menikmati momen matahari terbenam dengan alunan petikan gitar dan melodi lembut independen.', 'harga' => 40000],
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
<body class="bg-[#FFF0F2] font-['Plus_Jakarta_Sans'] text-[#4A0510] antialiased">

    @include('partials.navbar', ['active' => 'jelajah'])

    <main class="mx-auto w-full max-w-[1800px] px-6 pb-16 pt-4 md:px-[6%]">

        {{-- SEARCH BAR --}}
        <form action="#" onsubmit="return false"
              class="flex flex-col gap-3 rounded-3xl bg-white p-3 shadow-[0_10px_30px_rgba(117,0,15,0.10)] md:flex-row md:items-center md:rounded-full md:p-2.5">
            <label class="flex flex-1 items-center gap-3 px-4 py-1">
                <svg class="h-4 w-4 shrink-0 text-[#75000F]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <span class="block w-full">
                    <span class="block text-[9px] font-bold tracking-widest text-[#9B2C4A]">LOKASI</span>
                    <input type="text" placeholder="kota, kabupaten, atau provinsi" 
                    class="w-full bg-transparent text-sm font-medium text-[#4A0510] outline-none placeholder:text-[#E58BAO]">
                </span>
            </label>
            <div class="hidden h-8 w-px bg-[#F5C6D0] md:block">
            </div>
            <label class="flex flex-1 items-center gap-3 px-4 py-2">
                <svg class="h-4 w-4 shrink-0 text-[#75000F]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z"/></svg>
                <input type="text" placeholder="Tanggal event"
                       onfocus="this.type='date'"
                       onclick="try { this.showPicker(); } catch (e) {}"
                       onblur="if (!this.value) this.type='text'"
                       class="w-full bg-transparent text-sm text-[#4A0510] outline-none placeholder:text-[#E58BA0] [&::-webkit-calendar-picker-indicator]:hidden">
            </label>
            <button type="submit"
                    class="flex items-center justify-center gap-2 rounded-full bg-[#75000F] px-8 py-3 text-sm font-semibold text-white transition hover:bg-[#5E000C]">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 10a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                Cari
            </button>
        </form>

        {{-- FILTER KATEGORI --}}
        <div class="mt-5 flex flex-wrap gap-2">
            @foreach ($chips as $i => $chip)
                <button type="button" data-chip="{{ $chip[0] }}"
                        class="rounded-full px-4 py-1.5 text-xs font-semibold transition hover:opacity-80 {{ $i === 0 ? 'bg-[#75000F] text-white' : 'bg-white text-[#75000F]' }}">
                    {{ $chip[1] }}
                </button>
            @endforeach
        </div>

        {{-- JUDUL --}}
        <div class="mt-10 flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
            <div>
                <p class="text-[10px] font-bold tracking-widest text-[#9B2C4A]">EKSPLORASI AGENDA</p>
                <h1 class="mt-1 text-3xl font-extrabold text-[#75000F] md:text-4xl">Jelajahi Semua Event</h1>
            </div>
            <p class="flex items-center gap-2 text-xs text-[#9B2C4A]">
                <span class="h-2 w-2 rounded-full bg-[#75000F]"></span>
                Menampilkan <span id="jumlah" class="font-bold">{{ count($events) }}</span> event seru di sekitarmu.
            </p>
        </div>

        {{-- DAFTAR EVENT --}}
        <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($events as $e)
                <article data-event data-kategori="{{ $e['kategori'] }}" data-harga="{{ $e['harga'] }}"
                         class="overflow-hidden rounded-2xl bg-white shadow-lg shadow-[#75000F]/10">
                    <div class="relative">
                        <img src="{{ asset('images/' . $e['img']) }}" alt="{{ $e['title'] }}"
                             class="aspect-[16/9] w-full bg-[#FBD5DD] object-cover">
                        @if (!empty($e['label']))
                            <span class="absolute left-3 top-3 rounded-full bg-[#FFF5F5]/95 px-4 py-1.5 text-xs font-semibold text-[#7500F]">{{ $e['kategori']}}</span>
                        @endif
                    </div>
                    <div class="p-4">
                        <p class="flex items-center gap-1.5 text-[11px] font-medium text-[#9B2C4A]">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2"/></svg>
                            {{ $e['waktu'] }}
                        </p>
                        <h3 class="mt-2 text-base font-bold text-[#4A0510]">{{ $e['title'] }}</h3>
                        <p class="mt-1 line-clamp-2 text-xs leading-relaxed text-[#9B2C4A]">{{ $e['desc'] }}</p>

                        <div class="mt-4 flex items-end justify-between">
                            <div>
                                <p class="text-[10px] text-[#9B2C4A]">Biaya Tiket</p>
                                <p class="text-sm font-bold text-[#4A0510]">
                                    {{ $e['harga'] === 0 ? 'Gratis' : 'Rp ' . number_format($e['harga'], 0, ',', '.') }}
                                </p>
                            </div>
                            <a href="{{ route('event.detail', \Illuminate\Support\Str::slug($e['title'])) }}"
                                class="inline-flex items-center gap-1.5 rounded-full bg-[#75000F] px-4 py-2 text-xs font-semibold text-white transition hover:bg-[#5E000C]">
                                Detail
                                <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m0 0l-6-6m6 6l-6 6"/></svg>
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <p id="kosong" class="mt-10 hidden text-center text-sm text-[#9B2C4A]">Belum ada event di kategori ini.</p>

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
                <img src="{{ asset('images/logo-fomo.png') }}" kategori="FOMO" class="h-6 w-auto brightness-0 invert">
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
        // Filter kategori (client-side, sementara pakai data dummy)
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
                const cocok = f === 'semua'
                    || (f === 'gratis' && card.dataset.harga === '0')
                    || (f === 'berbayar' && card.dataset.harga !== '0')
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