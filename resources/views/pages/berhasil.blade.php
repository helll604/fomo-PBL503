@php
    // Data dummy (sama dengan halaman detail & konfirmasi). Nanti pindahkan ke controller/model.
    $semua = [
        ['kategori' => 'Pengembangan Diri', 'waktu' => 'Sabtu, 4 Okt 2025 • 15:00 WIB', 'judul' => 'Kelas Komunitas Kreatif: Sesi Kolaborasi & Portofolio Review', 'title' => 'meetup-komunitas-kreatif', 'harga' => 0],
        ['kategori' => 'Karier & Bisnis', 'waktu' => 'Minggu, 5 Okt 2025 • 09:30 WIB', 'judul' => 'Workshop UMKM digital', 'title' => 'workshop-umkm-digital', 'harga' => 75000],
        ['kategori' => 'Lainnya', 'waktu' => 'Jumat, 10 Okt 2025 • 19:30 WIB', 'judul' => 'Malam musik komunitas', 'title' => 'malam-musik-komunitas', 'harga' => 50000],
        ['kategori' => 'Edukasi & Soft Skills', 'waktu' => 'Sabtu, 11 Okt 2025 • 10:00 WIB', 'judul' => 'Sesi Berbagi Desain & Kopi', 'title' => 'sesi-desain-kopi', 'harga' => 0],
        ['kategori' => 'Lainnya', 'waktu' => 'Minggu, 12 Okt 2025 • 11:00 WIB', 'judul' => 'Festival Kuliner & Budaya Lokal', 'title' => 'festival-kuliner', 'harga' => 25000],
        ['kategori' => 'Lainnya', 'waktu' => 'Sabtu, 18 Okt 2025 • 17:00 WIB', 'judul' => 'Akustik Indie Senja', 'title' => 'akustik-indie-senja', 'harga' => 60000],
    ];

    $event = collect($semua)->first(
        fn ($e) => \Illuminate\Support\Str::slug($e['title']) === $slug
    );

    abort_if(! $event, 404);

    $lokasi = 'Kroma Creative Hub, Batam';
    $gratis = $event['harga'] === 0;

    // Data peserta dari session
    $user = session('user');
    $nama = data_get($user, 'nama') ?? 'Peserta FOMO';
    $email = data_get($user, 'email') ?? '-';

    // $kode dikirim dari route (mis. "8B2NL4")
    $kodeTampil = '#FOMO-' . $kode;
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pendaftaran Berhasil - FOMO</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        @keyframes popCheck {
            0%   { opacity: 0; transform: scale(0.5); }
            70%  { opacity: 1; transform: scale(1.08); }
            100% { opacity: 1; transform: scale(1); }
        }
        @keyframes naikPelan {
            from { opacity: 0; transform: translateY(14px); }
            to   { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="flex min-h-screen flex-col bg-[#FFE9EB] font-['Plus_Jakarta_Sans'] text-[#4A0510] antialiased">

    {{-- NAVBAR --}}
    <header class="bg-[#FFF0F1]">
        @include('partials.navbar-peserta')
    </header>

    {{-- KONTEN --}}
    <main class="flex-1 px-4 py-10">
        <div class="relative mx-auto w-full max-w-[768px] animate-[naikPelan_0.5s_ease-out] overflow-hidden rounded-3xl bg-[#FFF8F7] px-6 pb-8 pt-14 shadow-[0_12px_40px_rgba(112,2,15,0.06)]">

            {{-- Hiasan latar --}}
            <div class="pointer-events-none absolute -right-16 -top-16 h-56 w-56 rounded-full bg-[#FFE4E6]/70 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-20 -left-16 h-56 w-56 rounded-full bg-[#FFE4E6]/70 blur-3xl"></div>

            <div class="relative">

                {{-- Ikon sukses --}}
                <span class="mx-auto flex h-24 w-24 animate-[popCheck_0.5s_ease-out] items-center justify-center rounded-full bg-[#75000F] shadow-[0_10px_30px_rgba(117,0,15,0.35)]">
                    <span class="flex h-11 w-11 items-center justify-center rounded-full bg-white text-[#75000F]">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="3.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                    </span>
                </span>

                <h1 class="mt-5 text-center text-4xl font-extrabold tracking-tight text-[#75000F]">
                    Pendaftaran Berhasil!
                </h1>

                <p class="mx-auto mt-2 max-w-xl text-center text-[15px] leading-relaxed text-[#9B2C4A]">
                    Kode registrasi dan e-tiket resmi telah dikirim ke
                    <span class="font-bold text-[#4A0510]">{{ $email }}</span>.
                    Simpan bukti ini untuk kelancaran saat registrasi ulang.
                </p>

                {{-- Kartu tiket --}}
                <section class="mt-5 rounded-2xl bg-[#F2D4D8] p-4">

                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="flex items-center gap-1.5 text-xs font-bold tracking-wide text-[#75000F]">
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 5h16v4a3 3 0 000 6v4H4v-4a3 3 0 000-6V5z"/>
                                </svg>
                                KODE REGISTRASI TIKET
                            </p>

                            <div class="mt-1 flex flex-wrap items-center gap-3">
                                <p id="kodeTiket" class="font-mono text-[28px] font-bold leading-none tracking-wide text-[#75000F]">
                                    {{ $kodeTampil }}
                                </p>

                                <button type="button" id="btnSalin" data-kode="{{ $kodeTampil }}"
                                        class="inline-flex items-center gap-1.5 rounded-full bg-white px-3 py-1.5 text-xs font-semibold text-[#75000F] shadow-sm transition hover:bg-[#FFF0F1]">
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <rect x="9" y="9" width="11" height="11" rx="2"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 15V6a2 2 0 012-2h9"/>
                                    </svg>
                                    <span id="teksSalin">Salin Kode</span>
                                </button>
                            </div>
                        </div>

                        <span class="inline-flex shrink-0 items-center gap-1.5 rounded-full bg-[#75000F] px-3 py-1.5 text-xs font-semibold text-white">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M1.5 12.5l4.5 4.5L15 8M9 15l2 2L21 7"/>
                            </svg>
                            {{ $gratis ? 'Terkonfirmasi' : 'Terkonfirmasi & Lunas' }}
                        </span>
                    </div>

                    <div class="mt-4 border-t border-[#E8BFC5] pt-4">
                        <h2 class="max-w-md text-[17px] font-bold leading-snug text-[#75000F]">
                            {{ $event['judul'] }}
                        </h2>

                        <ul class="mt-3 space-y-2 text-sm text-[#9B2C4A]">
                            <li class="flex items-center gap-2.5">
                                <svg class="h-4 w-4 shrink-0 text-[#75000F]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z"/>
                                </svg>
                                {{ $event['waktu'] }}
                            </li>
                            <li class="flex items-center gap-2.5">
                                <svg class="h-4 w-4 shrink-0 text-[#75000F]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                {{ $lokasi }}
                            </li>
                            <li class="flex items-center gap-2.5">
                                <svg class="h-4 w-4 shrink-0 text-[#75000F]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <rect x="3" y="5" width="18" height="14" rx="2"/>
                                    <circle cx="9" cy="11" r="2"/>
                                    <path stroke-linecap="round" d="M6.5 16c.5-1.2 1.5-1.8 2.5-1.8s2 .6 2.5 1.8M14 10h4M14 13h3"/>
                                </svg>
                                <span>Atas Nama: <span class="text-[#4A0510]">{{ $nama }}</span></span>
                            </li>
                        </ul>
                    </div>
                </section>

                {{-- Petunjuk masuk --}}
                <section class="mt-5 flex items-start gap-3 rounded-xl bg-[#FFE1E4] p-4 text-[13px] leading-relaxed text-[#9B2C4A]">
                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#75000F]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="9"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8h.01M11 12h1v4h1"/>
                    </svg>
                    <p>
                        <span class="font-bold text-[#75000F]">Petunjuk Masuk:</span>
                        Tunjukkan kode registrasi kepada panitia tiket FOMO saat check-in di pintu masuk venue.
                        Pintu dibuka 30 menit sebelum acara dimulai.
                    </p>
                </section>

                {{-- Tombol aksi --}}
                <div class="mt-6 flex flex-col items-center justify-center gap-3 sm:flex-row">
                    <a href="{{ route('tiket.saya') }}"
                       class="flex w-full items-center justify-center gap-2 rounded-full bg-[#75000F] px-8 py-3.5 text-sm font-semibold text-white shadow-[0_8px_20px_rgba(117,0,15,0.3)] transition hover:bg-[#5E000C] sm:w-auto">
                        Lihat Tiket Saya
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m0 0l-6-6m6 6l-6 6"/>
                        </svg>
                    </a>

                    <a href="{{ route('home') }}"
                       class="flex w-full items-center justify-center gap-2 rounded-full bg-[#FFE4E6] px-8 py-3.5 text-sm font-semibold text-[#75000F] transition hover:bg-[#FBD5DD] sm:w-auto">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 11l9-8 9 8M5 10v10h5v-6h4v6h5V10"/>
                        </svg>
                        Kembali ke Beranda
                    </a>
                </div>
            </div>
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
            @if ($gratis)
                E-tiket dan kode registrasi akan langsung dikirimkan ke emailmu setelah konfirmasi.
            @else
                © 2026 FOMO Inc. Hak cipta dilindungi.
            @endif
        </p>
    </footer>

    {{-- SCRIPT SALIN KODE --}}
    <script>
        const btnSalin = document.getElementById('btnSalin');
        const teksSalin = document.getElementById('teksSalin');

        btnSalin.addEventListener('click', async () => {
            try {
                await navigator.clipboard.writeText(btnSalin.dataset.kode);
                teksSalin.textContent = 'Tersalin!';
            } catch (e) {
                teksSalin.textContent = 'Gagal menyalin';
            }

            setTimeout(() => {
                teksSalin.textContent = 'Salin Kode';
            }, 1500);
        });
    </script>
</body>
</html>