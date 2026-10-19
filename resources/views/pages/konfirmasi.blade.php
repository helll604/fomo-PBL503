@php
    // Data dummy (sama dengan halaman detail). Nanti pindahkan ke controller/model.
    $semua = [
        [
            'img' => 'events/meetup-komunitas-kreatif.png', 
            'kategori' => 'Pengembangan Diri', 
            'waktu' => 'Sabtu, 4 Okt 2025 • 15:00 WIB', 
            'judul' => 'Kelas Komunitas Kreatif: Sesi Kolaborasi & Portofolio Review',
            'title' => 'meetup-komunitas-kreatif', 
            'harga' => 0
        ],
        [
            'img' => 'events/workshop-umkm-digital.png', 
            'kategori' => 'Karier & Bisnis', 
            'waktu' => 'Minggu, 5 Okt 2025 • 09:30 WIB', 
            'judul' => 'Workshop UMKM digital',
            'title' => 'workshop-umkm-digital', 
            'harga' => 75000
        ],
        [
            'img' => 'events/malam-musik-komunitas.png', 
            'kategori' => 'Lainnya', 
            'waktu' => 'Jumat, 10 Okt 2025 • 19:30 WIB', 
            'judul' => 'Malam musik komunitas',
            'title' => 'malam-musik-komunitas', 
            'harga' => 50000
        ],
        [
            'img' => 'events/sesi-desain-kopi.png', 
            'kategori' => 'Edukasi & Soft Skills', 
            'waktu' => 'Sabtu, 11 Okt 2025 • 10:00 WIB', 
            'judul' => 'Sesi Berbagi Desain & Kopi',
            'title' => 'sesi-desain-kopi', 
            'harga' => 0
        ],
        [
            'img' => 'events/festival-kuliner.png', 
            'kategori' => 'Lainnya', 
            'waktu' => 'Minggu, 12 Okt 2025 • 11:00 WIB', 
            'judul' => 'Festival Kuliner & Budaya Lokal',
            'title' => 'festival-kuliner', 
            'harga' => 25000
        ],
        [
            'img' => 'events/akustik-indie-senja.png', 
            'kategori' => 'Lainnya', 
            'waktu' => 'Sabtu, 18 Okt 2025 • 17:00 WIB', 
            'judul' => 'Akustik Indie Senja',
            'title' => 'akustik-indie-senja', 
            'harga' => 60000
        ],
    ];

    $event = collect($semua)->first(
        fn ($e) => \Illuminate\Support\Str::slug($e['title']) === $slug
    );

    abort_if(! $event, 404);

    $lokasi = 'Kroma Creative Hub, Batam';

    $bagian = explode(' • ', $event['waktu']);
    $tanggal = $bagian[0];
    $jam = $bagian[1] ?? '';

    $gratis = $event['harga'] === 0;
    $hargaTeks = $gratis
        ? 'Gratis (Rp 0)'
        : 'Rp ' . number_format($event['harga'], 0, ',', '.');

    // Data peserta dari session (sesuaikan dengan isi session('user') kamu)
    $user = session('user');
    $nama = data_get($user, 'nama') ?? 'Peserta FOMO';
    $email = data_get($user, 'email') ?? '-';
    $inisial = collect(explode(' ', trim($nama)))
        ->filter()
        ->take(2)
        ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))
        ->implode('');

    $kodeTiket = '#FOMO-' . (crc32($slug) % 9000 + 1000);
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Konfirmasi Pendaftaran - FOMO</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-[#FFE9EB] font-['Plus_Jakarta_Sans'] text-[#4A0510] antialiased">

    {{-- NAVBAR --}}
    <header class="bg-[#FFF0F1]">
        @include('partials.navbar-peserta')
    </header>

    {{-- KONTEN --}}
    <main class="flex-1 px-4 py-10">
        <div class="mx-auto w-full max-w-[460px] rounded-3xl bg-[#FFF8F8] p-6 shadow-[0_15px_40px_rgba(117,0,15,0.12)]">

            {{-- Baris atas --}}
            <div class="flex items-center justify-between">
                <a href="{{ route('event.detail', ['slug' => $slug]) }}"
                   class="inline-flex items-center gap-1.5 text-[11px] font-medium text-[#75000F] transition hover:underline">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Kembali
                </a>

                <span class="rounded-full bg-[#FFE4E6] px-3 py-1 text-[10px] font-semibold text-[#75000F]">
                    Tiket {{ $kodeTiket }}
                </span>
            </div>

            <h1 class="mt-4 text-xl font-extrabold text-[#75000F]">Konfirmasi Pendaftaran</h1>
            <p class="mt-1 text-xs leading-relaxed text-[#9B2C4A]">
                Selesaikan pendaftaran untuk mengamankan tiketmu sebelum kehabisan.
            </p>

            <div class="mt-4 flex rounded-full bg-[#FCE3E8] p-1 text-xs font-semibold text-[#75000F]">
                <div class="flex-1 rounded-full py-2 text-center {{ ! $gratis ? 'bg-[#75000F] text-white shadow-sm' : 'text-[#9B2C4A]' }}">
                    Berbayar
                </div>
                <div class="flex-1 rounded-full py-2 text-center {{ $gratis ? 'bg-[#75000F] text-white shadow-sm' : 'text-[#9B2C4A]' }}">
                    Gratis
                </div>
            </div>

            {{-- Ringkasan event --}}
            <section class="mt-5 rounded-2xl bg-white p-3 shadow-sm">
                <div class="flex gap-3">
                    <img src="{{ asset('images/' . $event['img']) }}"
                         alt="{{ $event['judul'] ?? $event['title'] }}"
                         class="h-16 w-16 shrink-0 rounded-lg bg-[#FBD5DD] object-cover"
                         onerror="this.onerror=null;this.src='{{ asset('images/logo-fomo.png') }}';">

                    <div class="min-w-0">
                        <span class="inline-block rounded-full bg-[#FFE4E6] px-2.5 py-0.5 text-[10px] font-semibold text-[#75000F]">
                            {{ $event['kategori'] }}
                        </span>
                        <h2 class="mt-1 text-sm font-bold leading-snug text-[#4A0510]">
                            {{ $event['judul'] ?? $event['title'] }}
                        </h2>
                    </div>
                </div>

                <div class="mt-3 space-y-2 rounded-xl bg-[#FFF0F1] p-3 text-[11px] text-[#9B2C4A]">
                    <p class="flex items-center gap-2">
                        <svg class="h-3.5 w-3.5 shrink-0 text-[#75000F]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z"/>
                        </svg>
                        {{ $tanggal }} · {{ $jam }}
                    </p>

                    <p class="flex items-center gap-2">
                        <svg class="h-3.5 w-3.5 shrink-0 text-[#75000F]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        {{ $lokasi }}
                    </p>

                    <div class="flex items-center justify-between gap-2">
                        <p class="flex items-center gap-2">
                            <svg class="h-3.5 w-3.5 shrink-0 text-[#75000F]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 5h16v4a3 3 0 000 6v4H4v-4a3 3 0 000-6V5z"/>
                            </svg>
                            1 Tiket Reguler
                        </p>
                        <p class="font-bold text-[#75000F]">{{ $hargaTeks }}</p>
                    </div>
                </div>
            </section>

            {{-- Rincian tiket --}}
            <section class="mt-4 rounded-2xl bg-white p-4 shadow-sm">
                <p class="text-xs font-bold text-[#4A0510]">
                    {{ $gratis ? 'Tiket Gratis' : 'Tiket Reguler' }}
                </p>
                <p class="mt-0.5 text-[11px] text-[#9B2C4A]">
                    {{ $gratis
                        ? 'Pendaftaran gratis tanpa dipungut biaya apapun.'
                        : 'Selesaikan pembayaran untuk mengamankan tiketmu.' }}
                </p>

                <div class="mt-3 flex items-center justify-between border-t border-[#FCE3E8] pt-3">
                    <p class="text-xs text-[#4A0510]">Biaya Tiket</p>
                    <p class="text-sm font-extrabold text-[#75000F]">
                        {{ $gratis ? 'Rp 0' : 'Rp ' . number_format($event['harga'], 0, ',', '.') }}
                        @if ($gratis)
                            <span class="text-[10px] font-medium text-[#9B2C4A]">(Bebas Biaya)</span>
                        @endif
                    </p>
                </div>
            </section>

            {{-- Data peserta --}}
            <section class="mt-4 flex items-center gap-3 rounded-xl bg-[#FFE4E6] p-3">
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#75000F] text-[10px] font-bold text-white">
                    {{ $inisial }}
                </span>
                <div class="min-w-0">
                    <p class="truncate text-xs font-bold text-[#4A0510]">{{ $nama }}</p>
                    <p class="truncate text-[11px] text-[#9B2C4A]">{{ $email }}</p>
                </div>
            </section>

            {{-- Tombol konfirmasi --}}
            <form action="{{ route('event.daftar.proses', ['slug' => $slug]) }}" method="POST" class="mt-5">
                @csrf
                <button type="submit"
                        class="flex w-full items-center justify-center gap-2 rounded-full bg-[#75000F] py-3.5 text-sm font-semibold text-white shadow-lg shadow-[#75000F]/25 transition hover:bg-[#5E000C]">
                    {{ $gratis ? 'Konfirmasi Pendaftaran' : 'Lanjut ke Pembayaran' }}
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m0 0l-6-6m6 6l-6 6"/>
                    </svg>
                </button>
            </form>

            <p class="mt-4 text-center text-[11px] leading-relaxed text-[#9B2C4A]">
                E-tiket dan kode registrasi akan langsung dikirimkan ke emailmu setelah konfirmasi.
            </p>
        </div>
    </main>

    {{-- FOOTER --}}
    <footer class="bg-[#75000F] text-white">
        <div class="mx-auto flex w-full max-w-[1800px] flex-col gap-8 px-6 pt-10 md:flex-row md:justify-between md:px-[6%]">
            <div>
                <img src="{{ asset('images/logo-fomo.png') }}" alt="FOMO" class="h-6 w-auto brightness-0 invert">
                <p class="mt-2 text-xs text-[#FBD5DD]">Platform Kegiatan Komunitas</p>
            </div>
            <div class="text-xs text-[#FBD5DD] md:text-right">
                <ul class="flex flex-wrap items-center gap-x-6 gap-y-1 md:justify-end">
                    <li><a href="#" class="hover:text-white">Perusahaan</a></li>
                    <li><a href="#" class="hover:text-white">Syarat &amp; Ketentuan</a></li>
                    <li><a href="#" class="hover:text-white">Kebijakan Privasi</a></li>
                </ul>
            </div>
        </div>
        <p class="mx-auto w-full max-w-[1800px] px-6 py-8 text-xs text-[#FBD5DD] md:px-[6%]">
            E-tiket dan kode registrasi akan langsung dikirimkan ke emailmu setelah konfirmasi.
        </p>
    </footer>
</body>
</html>