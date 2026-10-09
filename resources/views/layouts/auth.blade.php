<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - FOMO</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="relative min-h-screen overflow-hidden bg-gradient-to-br from-[#FFE4EA] via-[#FFD6DF] to-[#FFE9EE] font-['Plus_Jakarta_Sans'] antialiased">

    {{-- Blob blur dekorasi --}}
    <div class="pointer-events-none absolute -left-24 -top-24 h-72 w-72 rounded-full bg-[#FFB3C1]/60 blur-3xl"></div>
    <div class="pointer-events-none absolute -bottom-24 -right-24 h-80 w-80 rounded-full bg-[#FFB3C1]/60 blur-3xl"></div>

    <div class="relative mx-auto flex min-h-screen max-w-md flex-col justify-center px-4 py-10">

        <a href="{{ route('home') }}"
           class="mb-3 inline-flex w-fit items-center gap-1.5 rounded-full bg-white/80 px-3 py-1.5 text-xs font-medium text-[#8B0A1F] shadow-sm">
            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali ke Beranda
        </a>

        <div class="rounded-3xl border border-white/70 bg-white/60 p-8 shadow-[0_20px_60px_rgba(139,10,31,0.12)] backdrop-blur-xl">
            @yield('content')
        </div>
    </div>
</body>
</html>