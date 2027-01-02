<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.favicon')
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pilih Peran - FOMO</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
        }
        .fomo-back-btn:hover,
        .fomo-back-btn:focus-visible,
        .fomo-back-btn:active,
        .fomo-back-btn.is-pressed {
            background-color: #75000F !important;
            border-color: #75000F !important;
            color: #FFFFFF !important;
        }
        .fomo-back-btn:hover svg,
        .fomo-back-btn:focus-visible svg,
        .fomo-back-btn:active svg,
        .fomo-back-btn.is-pressed svg {
            stroke: #FFFFFF !important;
        }
    </style>
</head>
<body class="relative flex min-h-screen items-center justify-center
             overflow-x-hidden overflow-y-auto bg-[#FFF5F5]
             px-6 py-10 sm:px-4 font-['Plus_Jakarta_Sans'] antialiased"
      style="background-image: radial-gradient(rgba(139, 10, 31, 0.085) 1.5px, transparent 1.5px); background-size: 22px 22px;">

    {{-- Blob dekorasi kiri atas --}}
    <div class="pointer-events-none fixed -left-20 -top-16
                h-96 w-96 rounded-full
                bg-[#FFD6DF]/50 blur-2xl">
    </div>

    {{-- Blob dekorasi kanan bawah --}}
    <div class="pointer-events-none fixed -bottom-16 -right-20
                h-[420px] w-[420px] rounded-full
                bg-[#FFD6DF]/50 blur-2xl">
    </div>

    <div class="relative z-10 w-full max-w-[410px]">

        {{-- Tombol kembali ke halaman login --}}
        <a href="{{ route('login') }}"
           class="fomo-back-btn mb-4 inline-flex w-fit items-center gap-1.5 rounded-full border border-[#F5C6D0] bg-white px-3.5 py-1.5 text-xs font-medium text-[#8B0A1F] shadow-sm transition">
            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>
            Kembali ke Halaman Masuk
        </a>

        {{-- Card pilih peran --}}
        <div class="rounded-3xl
                    border border-white/80
                    bg-white p-5 sm:p-8
                    shadow-[0_20px_60px_rgba(139,10,31,0.12)]">

            <div>

                <h1 class="text-center text-2xl font-bold text-[#8B0A1F]">
                    Daftar sebagai apa?
                </h1>

                <p class="mx-auto mt-2 max-w-[280px] text-center
                          text-sm leading-relaxed text-[#B5546A]">
                    Pilih peran akunmu. Peran ini tidak bisa diubah setelah akun dibuat.
                </p>

                @if ($errors->any())
                    <div class="mt-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-center text-xs font-semibold text-red-700">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="GET"
                      action="{{ route('register.form') }}"
                      class="mt-6">

                    <div class="grid grid-cols-2 gap-2.5 sm:gap-3">

                        {{-- Pilihan Peserta --}}
                        <label class="relative block cursor-pointer">
                            <input
                                type="radio"
                                name="role"
                                value="peserta"
                                class="peer sr-only"
                                checked>

                            <div class="h-full rounded-2xl border
                                        border-[#FBD5DD] bg-white p-3 sm:p-4
                                        transition hover:bg-[#FFF5F7]
                                        peer-checked:border-[#8B0A1F]
                                        peer-checked:bg-[#FFF5F7]
                                        peer-focus-visible:ring-2
                                        peer-focus-visible:ring-[#8B0A1F]
                                        peer-focus-visible:ring-offset-2">

                                <div class="flex h-8 w-8 sm:h-10 sm:w-10 items-center justify-center
                                            rounded-full bg-[#FFF5F7] text-[#8B0A1F]">
                                    <svg class="h-4 w-4 sm:h-5 sm:w-5" fill="none"
                                         stroke="currentColor" stroke-width="1.8"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round"
                                              stroke-linejoin="round"
                                              d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.118a7.5 7.5 0 0115 0"/>
                                    </svg>
                                </div>
                                <h2 class="mt-2.5 sm:mt-4 text-sm sm:text-base font-bold text-[#3B0A12]">
                                    Peserta
                                </h2>
                                <p class="mt-1 text-[11px] sm:text-xs leading-snug text-[#B5546A]">
                                    Cari dan ikuti event seru di sekitarmu.
                                </p>
                                <p class="mt-2.5 sm:mt-3 text-[11px] sm:text-xs font-semibold text-[#8B0A1F]">
                                    Eksplorasi
                                </p>
                            </div>
                            {{-- Indikator pilihan Peserta --}}
                            <div class="pointer-events-none absolute right-2.5 top-2.5 sm:right-4 sm:top-4
                                        flex h-4 w-4 sm:h-5 sm:w-5 items-center justify-center
                                        rounded-full bg-[#FBD5DD] text-transparent
                                        transition
                                        peer-checked:bg-[#8B0A1F]
                                        peer-checked:text-white">

                                <svg class="h-2.5 w-2.5 sm:h-3 sm:w-3" fill="none"
                                     stroke="currentColor" stroke-width="3"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                        </label>

                        {{-- Pilihan Penyelenggara --}}
                        <label class="relative block cursor-pointer">
                            <input
                                type="radio"
                                name="role"
                                value="penyelenggara"
                                class="peer sr-only">

                            <div class="h-full rounded-2xl border
                                        border-[#FBD5DD] bg-white p-3 sm:p-4
                                        transition hover:bg-[#FFF5F7]
                                        peer-checked:border-[#8B0A1F]
                                        peer-checked:bg-[#FFF5F7]
                                        peer-focus-visible:ring-2
                                        peer-focus-visible:ring-[#8B0A1F]
                                        peer-focus-visible:ring-offset-2">

                                <div class="flex h-8 w-8 sm:h-10 sm:w-10 items-center justify-center
                                            rounded-full bg-[#FFF5F7] text-[#8B0A1F]">
                                    <svg class="h-4 w-4 sm:h-5 sm:w-5" fill="none"
                                         stroke="currentColor" stroke-width="1.8"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round"
                                              stroke-linejoin="round"
                                              d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                                    </svg>
                                </div>

                                <h2 class="mt-2.5 sm:mt-4 text-sm sm:text-base font-bold text-[#3B0A12]">
                                    Penyelenggara
                                </h2>

                                <p class="mt-1 text-[11px] sm:text-xs leading-snug text-[#B5546A]">
                                    Buat dan kelola event untuk komunitasmu.
                                </p>

                                <p class="mt-2.5 sm:mt-3 text-[11px] sm:text-xs font-semibold text-[#8B0A1F]">
                                    Kelola Event
                                </p>
                            </div>

                            {{-- Indikator pilihan Penyelenggara --}}
                            <div class="pointer-events-none absolute right-2.5 top-2.5 sm:right-4 sm:top-4
                                        flex h-4 w-4 sm:h-5 sm:w-5 items-center justify-center
                                        rounded-full bg-[#FBD5DD] text-transparent
                                        transition
                                        peer-checked:bg-[#8B0A1F]
                                        peer-checked:text-white">

                                <svg class="h-2.5 w-2.5 sm:h-3 sm:w-3" fill="none"
                                     stroke="currentColor" stroke-width="3"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                        </label>

                    </div>

                    {{-- Tombol lanjutkan --}}
                    <button
                        type="submit"
                        class="mt-5 w-full rounded-xl bg-gradient-to-r from-[#8B0A1F] to-[#6B0716] py-3
                               text-sm font-semibold text-white
                               shadow-lg shadow-[#8B0A1F]/30
                               transition hover:opacity-90">
                        Lanjutkan
                    </button>
                </form>

                {{-- Link login --}}
                <p class="mt-5 text-center text-xs text-[#B5546A]">
                    Sudah pernah daftar?
                    <a href="{{ route('login') }}"
                       class="font-semibold text-[#8B0A1F] hover:underline">
                        Masuk 
                    </a>
                </p>

            </div>
        </div>
    </div>

</body>
</html>