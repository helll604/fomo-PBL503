<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pendaftaran Gagal - FOMO</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        @keyframes popIkon {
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
        @include('partials.navbar-peserta', ['active' => 'jelajah'])
    </header>

    {{-- KONTEN --}}
    <main class="flex-1 px-4 pb-10 pt-24 lg:pt-28">
        <div class="relative mx-auto w-full max-w-[768px] animate-[naikPelan_0.5s_ease-out] overflow-hidden rounded-3xl bg-[#FFF8F7] px-4 pb-10 pt-10 shadow-[0_12px_40px_rgba(112,2,15,0.06)] sm:px-6 sm:pb-12 sm:pt-12">

            {{-- Hiasan latar --}}
            <div class="pointer-events-none absolute -right-16 -top-16 h-56 w-56 rounded-full bg-[#FFE4E6]/70 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-20 -left-16 h-56 w-56 rounded-full bg-[#FFE4E6]/70 blur-3xl"></div>

            <div class="relative">

                {{-- Ikon gagal --}}
                <span class="mx-auto flex h-24 w-24 animate-[popIkon_0.5s_ease-out] items-center justify-center rounded-full bg-[#75000F] shadow-[0_10px_30px_rgba(117,0,15,0.35)]">
                    <span class="flex h-11 w-11 items-center justify-center rounded-full bg-white text-[#75000F]">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="3.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </span>
                </span>

                <h1 class="mt-5 text-center text-2xl font-extrabold tracking-tight text-[#75000F] sm:text-4xl">
                    Pendaftaran Gagal!
                </h1>

                <p class="mx-auto mt-2 max-w-lg text-center text-xs leading-relaxed text-[#9B2C4A] sm:text-[15px]">
                    Transaksi pembayaran tidak dapat diselesaikan atau waktu sesi pemesanan telah habis.
                    Kuota tiket belum terpotong.
                </p>

                {{-- Penyebab & solusi --}}
                <section class="mt-7 flex items-start gap-3 rounded-xl bg-[#FFE1E4] p-4 text-[13px] leading-relaxed text-[#9B2C4A]">
                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#75000F]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="9"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01"/>
                    </svg>
                    <p>
                        <span class="font-bold text-[#75000F]">Penyebab &amp; Solusi:</span>
                        Saldo tidak mencukupi, batas waktu transfer QRIS habis, atau terjadi kendala pada jaringan bank.
                        Jangan khawatir, kamu dapat mencoba melakukan pembayaran ulang tanpa mengisi data dari awal.
                    </p>
                </section>

                {{-- Tombol aksi --}}
                <div class="mt-6 flex flex-col items-center justify-center gap-2 sm:flex-row">
                    {{-- Coba Lagi → halaman konfirmasi --}}
                    <a href="{{ route('event.daftar', ['slug' => $slug]) }}"
                       class="flex w-full items-center justify-center gap-2 rounded-full bg-[#70020F] px-8 py-3.5 text-sm font-semibold text-white shadow-[0_8px_20px_rgba(117,0,15,0.3)] transition hover:bg-[#5E000C] sm:w-auto">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                        Coba Lagi
                    </a>

                    {{-- Kembali → detail event --}}
                    <a href="{{ route('event.detail', ['slug' => $slug]) }}"
                       class="flex w-full items-center justify-center rounded-full bg-[#FFE4E6] px-8 py-3.5 text-sm font-semibold text-[#75000F] transition hover:bg-[#FBD5DD] sm:w-auto">
                        Kembali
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
            © {{ date('Y') }} FOMO Inc. Hak cipta dilindungi.
        </p>
    </footer>

</body>
</html>