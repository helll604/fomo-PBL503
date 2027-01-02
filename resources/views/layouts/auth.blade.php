<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.favicon')
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - FOMO</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

   <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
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
{{-- Mengubah overflow-hidden menjadi overflow-y-auto agar bisa di-scroll jika layar kecil --}}
<body class="relative min-h-screen overflow-x-hidden overflow-y-auto bg-[#FFF5F5] font-['Plus_Jakarta_Sans'] antialiased"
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
    
    {{-- Konten utama --}}
    <div class="relative z-10 mx-auto flex min-h-screen max-w-md flex-col justify-center px-6 py-10">

        {{-- Tombol kembali --}}
        @unless (View::hasSection('hide_back'))
        <a href="@yield('back_url', route('home'))"
            class="fomo-back-btn mb-4 inline-flex w-fit items-center gap-1.5 rounded-full border border-[#F5C6D0] bg-white px-3.5 py-1.5 text-xs font-medium text-[#8B0A1F] shadow-sm transition hover:border-[#75000F] hover:bg-[#75000F] hover:text-white">
            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>
            @yield('back_label', 'Kembali ke Beranda')
        </a>
        @endunless

        {{-- Card login / register --}}
        <div class="rounded-3xl border border-white/80
                    bg-white p-5 sm:p-8
                    shadow-[0_20px_60px_rgba(139,10,31,0.12)]">

            @yield('content')
            
        </div>

    @include('partials.faq')
    @stack('scripts')
</body>
</html>