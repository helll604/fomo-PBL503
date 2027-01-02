<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.favicon')
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar - FOMO</title>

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
        .fomo-back-btn.is-pressed,
        a[data-fomo-press]:hover,
        a[data-fomo-press]:focus-visible,
        a[data-fomo-press]:active,
        a[data-fomo-press].is-pressed {
            background-color: #75000F !important;
            border-color: #75000F !important;
            color: #FFFFFF !important;
        }
        .fomo-back-btn:hover svg,
        .fomo-back-btn:focus-visible svg,
        .fomo-back-btn:active svg,
        .fomo-back-btn.is-pressed svg,
        a[data-fomo-press]:hover svg,
        a[data-fomo-press]:focus-visible svg,
        a[data-fomo-press]:active svg,
        a[data-fomo-press].is-pressed svg {
            stroke: #FFFFFF !important;
        }
        a[data-fomo-press]:hover span,
        a[data-fomo-press]:focus-visible span,
        a[data-fomo-press]:active span,
        a[data-fomo-press].is-pressed span {
            color: #FFFFFF !important;
        }
    </style>
</head>

<body class="relative flex min-h-screen items-center justify-center overflow-x-hidden overflow-y-auto bg-[#FFF5F5] px-6 py-10 antialiased"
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

    <div class="relative z-10 w-full max-w-[400px]">

        {{-- Tombol kembali ke Pilih Peran --}}
        <a href="{{ route('register.role') }}"
           class="fomo-back-btn mb-4 inline-flex w-fit items-center gap-1.5 rounded-full border border-[#F5C6D0] bg-white px-3.5 py-1.5 text-xs font-medium text-[#8B0A1F] shadow-sm transition">
            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>
            Kembali ke Pilih Peran
        </a>

        {{-- Card daftar --}}
        <div class="relative overflow-hidden rounded-[28px]
                    border border-white/80
                    bg-white p-5 sm:p-8
                    shadow-[0_20px_60px_rgba(139,10,31,0.12)]">

            <div class="relative z-10">

                <h1 class="text-2xl font-extrabold text-[#75000F]">
                    Daftar ke FOMO
                </h1>

                <p class="mt-1 text-sm text-[#B5546A]">
                    Daftar untuk temukan dan ikuti event seru di sekitarmu.
                </p>

                <form id="registerForm"
                      action="{{ route('register.process') }}"
                      method="POST"
                      novalidate
                      class="mt-6 space-y-4">

                    @csrf

                    <input type="hidden"
                           name="role"
                           value="{{ request('role', 'peserta') }}">

                    <x-auth-input
                        label="Alamat Email"
                        name="email"
                        type="email"
                        placeholder="nama@email.com"
                        icon="M3 8l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />

                    <x-auth-input
                        label="Nama Pengguna"
                        name="name"
                        type="text"
                        placeholder="Masukkan nama pengguna"
                        icon="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2M12 11a4 4 0 100-8 4 4 0 000 8z" />

                    <x-auth-input
                        label="Password"
                        name="password"
                        type="password"
                        placeholder="Minimal 8 karakter"
                        hint="Wajib mengandung huruf besar, huruf kecil, angka, dan simbol."
                        icon="M16 11V7a4 4 0 00-8 0v4m-2 0h12a1 1 0 011 1v7a1 1 0 01-1 1H6a1 1 0 01-1-1v-7a1 1 0 011-1z" />

                    <button type="submit"
                            class="flex w-full items-center justify-center
                                   rounded-xl bg-gradient-to-r from-[#8B0A1F] to-[#6B0716] py-3
                                   text-sm font-semibold text-white
                                   shadow-lg shadow-[#8B0A1F]/30
                                   transition hover:opacity-90">
                        Kirim kode OTP
                    </button>

                    {{-- Teks persetujuan --}}
                    <p class="text-center text-[11px] leading-relaxed text-[#B5546A]">
                        Dengan mendaftar, kamu menyetujui
                        <a href="#" class="fomo-policy-link" data-policy-open>Syarat dan Ketentuan</a>
                        serta
                        <a href="#" class="fomo-policy-link" data-policy-open>Kebijakan Privasi</a>.
                    </p>

                    {{-- Pop-up kebijakan, harus di dalam form --}}
                    <div style="margin: 0;">
                        <x-policy-modal />
                    </div>
                </form>

                {{-- Pemisah --}}
                <div class="my-5 flex items-center gap-3">
                    <div class="h-px flex-1 bg-[#F5C6D0]"></div>
                    <span class="text-[10px] font-medium tracking-widest text-[#E58BA0]">
                        ATAU
                    </span>
                    <div class="h-px flex-1 bg-[#F5C6D0]"></div>
                </div>

                {{-- Daftar dengan Google --}}
                <a href="{{ route('register.google', ['role' => request('role', 'peserta')]) }}"
                   data-fomo-press
                   class="flex w-full items-center justify-center gap-2
                          rounded-xl border border-[#FBD5DD] bg-white
                          py-3 text-sm font-medium text-[#3B0A12]
                          transition hover:bg-[#FFF5F7]">

                    <svg class="h-4 w-4" viewBox="0 0 48 48" aria-hidden="true">
                        <path fill="#EA4335" d="M24 9.5c3.5 0 6.6 1.2 9.1 3.6l6.8-6.8C35.9 2.4 30.4 0 24 0 14.6 0 6.5 5.4 2.6 13.2l7.9 6.1C12.4 13.6 17.7 9.5 24 9.5z"/>
                        <path fill="#4285F4" d="M46.5 24.5c0-1.6-.1-3.1-.4-4.5H24v9h12.7c-.6 3-2.3 5.5-4.8 7.2l7.6 5.9c4.4-4.1 7-10.1 7-17.6z"/>
                        <path fill="#FBBC05" d="M10.5 28.7c-.5-1.5-.8-3.1-.8-4.7s.3-3.2.8-4.7l-7.9-6.1C.9 16.4 0 20.1 0 24s.9 7.6 2.6 10.8l7.9-6.1z"/>
                        <path fill="#34A853" d="M24 48c6.5 0 11.9-2.1 15.9-5.8l-7.6-5.9c-2.1 1.4-4.9 2.3-8.3 2.3-6.3 0-11.6-4.1-13.5-9.8l-7.9 6.1C6.5 42.6 14.6 48 24 48z"/>
                    </svg>

                    Lanjutkan dengan Google
                </a>

                {{-- Sudah punya akun --}}
                <a href="{{ route('login') }}"
                   data-fomo-press
                   class="mt-3 block rounded-xl border border-[#FBD5DD] bg-white py-3 text-center text-sm text-[#3B0A12] transition hover:bg-[#FFF5F7]">
                    Sudah punya akun?
                    <span class="font-semibold text-[#8B0A1F]">Masuk</span>
                </a>

            </div>
        </div>
    </div>

</body>
</html>