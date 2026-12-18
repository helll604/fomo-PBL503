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
</head>
<body class="relative flex min-h-screen items-center justify-center
             overflow-x-hidden overflow-y-auto bg-[#FFF5F5]
             px-4 py-8 sm:py-10 font-['Plus_Jakarta_Sans'] antialiased"
      style="background-image: radial-gradient(rgba(139, 10, 31, 0.085) 1.5px, transparent 1.5px); background-size: 22px 22px;">

    {{-- Blob dekorasi kiri atas --}}
    <div class="pointer-events-none absolute -left-20 -top-16
                h-96 w-96 rounded-full
                bg-[#FFD6DF]/50 blur-2xl">
    </div>

    {{-- Blob dekorasi kanan bawah --}}
    <div class="pointer-events-none absolute -bottom-16 -right-20
                h-[420px] w-[420px] rounded-full
                bg-[#FFD6DF]/50 blur-2xl">
    </div>

    {{-- Card pilih peran --}}
    <div class="relative z-10 w-full max-w-[410px]
                overflow-hidden rounded-[28px]
                border border-white/80
                bg-[#FFF8F7] px-4 py-6 sm:px-8 sm:py-10
                shadow-[0_20px_60px_rgba(139,10,31,0.12)]">

        {{-- Bubble dekorasi di dalam card --}}
        <div class="pointer-events-none absolute -right-10 -top-10
                    h-36 w-36 rounded-full
                    bg-[#FFE0E6]/70 blur-xl">
        </div>

        <div class="pointer-events-none absolute -bottom-10 -left-10
                    h-36 w-36 rounded-full
                    bg-[#FFE0E6]/70 blur-xl">
        </div>

        <div class="relative z-10">

            <h1 class="text-center text-[26px] font-extrabold text-[#4A0510]">
                Daftar sebagai apa?
            </h1>

            <p class="mx-auto mt-3 max-w-[280px] text-center
                      text-sm leading-relaxed text-[#9B2C4A]">
                Pilih peran akunmu. Peran ini tidak bisa diubah setelah akun dibuat.
            </p>

            @if ($errors->any())
                <div class="mt-5 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-center text-xs font-semibold text-red-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="GET"
                  action="{{ route('register.form') }}"
                  class="mt-6 sm:mt-8">

                <div class="grid grid-cols-2 gap-2.5 sm:gap-3">

                    {{-- Pilihan Peserta --}}
                    <label class="relative block cursor-pointer">
                        <input
                            type="radio"
                            name="role"
                            value="peserta"
                            class="peer sr-only"
                            checked>

                        <div class="h-full rounded-2xl border-2
                                    border-transparent bg-[#FFEDEE] p-3 sm:p-4
                                    transition
                                    peer-checked:border-[#75000F]
                                    peer-checked:bg-[#FFE4E6]
                                    peer-focus-visible:ring-2
                                    peer-focus-visible:ring-[#75000F]
                                    peer-focus-visible:ring-offset-2">

                            <div class="flex h-8 w-8 sm:h-10 sm:w-10 items-center justify-center
                                        rounded-full bg-white text-[#75000F]">
                                <svg class="h-4 w-4 sm:h-5 sm:w-5" fill="none"
                                     stroke="currentColor" stroke-width="1.8"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.118a7.5 7.5 0 0115 0"/>
                                </svg>
                            </div>
                            <h2 class="mt-2.5 sm:mt-4 text-sm sm:text-base font-bold text-[#4A0510]">
                                Peserta
                            </h2>
                            <p class="mt-1 text-[11px] sm:text-xs leading-snug text-[#9B2C4A]">
                                Cari dan ikuti event seru di sekitarmu.
                            </p>
                            <p class="mt-2.5 sm:mt-3 text-[11px] sm:text-xs font-semibold text-[#4A0510]">
                                Eksplorasi →
                            </p>
                        </div>
                        {{-- Indikator pilihan Peserta --}}
                        <div class="pointer-events-none absolute right-2.5 top-2.5 sm:right-4 sm:top-4
                                    flex h-4 w-4 sm:h-5 sm:w-5 items-center justify-center
                                    rounded-full bg-[#FBD5DD] text-transparent
                                    transition
                                    peer-checked:bg-[#75000F]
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

                        <div class="h-full rounded-2xl border-2
                                    border-transparent bg-[#FFEDEE] p-3 sm:p-4
                                    transition
                                    peer-checked:border-[#75000F]
                                    peer-checked:bg-[#FFE4E6]
                                    peer-focus-visible:ring-2
                                    peer-focus-visible:ring-[#75000F]
                                    peer-focus-visible:ring-offset-2">

                            <div class="flex h-8 w-8 sm:h-10 sm:w-10 items-center justify-center
                                        rounded-full bg-white text-[#75000F]">
                                <svg class="h-4 w-4 sm:h-5 sm:w-5" fill="none"
                                     stroke="currentColor" stroke-width="1.8"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                                </svg>
                            </div>

                            <h2 class="mt-2.5 sm:mt-4 text-sm sm:text-base font-bold text-[#4A0510]">
                                Penyelenggara
                            </h2>

                            <p class="mt-1 text-[11px] sm:text-xs leading-snug text-[#9B2C4A]">
                                Buat dan kelola event untuk komunitasmu.
                            </p>

                            <p class="mt-2.5 sm:mt-3 text-[11px] sm:text-xs font-semibold text-[#4A0510]">
                                Kelola Event →
                            </p>
                        </div>

                        {{-- Indikator pilihan Penyelenggara --}}
                        <div class="pointer-events-none absolute right-2.5 top-2.5 sm:right-4 sm:top-4
                                    flex h-4 w-4 sm:h-5 sm:w-5 items-center justify-center
                                    rounded-full bg-[#FBD5DD] text-transparent
                                    transition
                                    peer-checked:bg-[#75000F]
                                    peer-checked:text-white">

                            <svg class="h-3 w-3" fill="none"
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
                    class="mt-4 flex w-full items-center justify-center gap-2
                           rounded-full bg-[#75000F] py-4
                           text-sm font-semibold text-white
                           shadow-lg shadow-[#75000F]/25
                           transition hover:bg-[#5E000C]">

                    Lanjutkan

                    <svg class="h-4 w-4" fill="none"
                         stroke="currentColor" stroke-width="2"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M5 12h14m0 0l-6-6m6 6l-6 6"/>
                    </svg>
                </button>
            </form>

            {{-- Link login --}}
            <p class="mt-6 text-center text-xs text-[#9B2C4A]">
                Sudah pernah daftar?
                <a href="{{ route('login') }}"
                   class="font-bold text-[#4A0510] hover:text-[#75000F]">
                    Masuk di sini
                </a>
            </p>

        </div>
    </div>

</body>
</html>
