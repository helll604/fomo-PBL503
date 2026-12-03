<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FOMO — Mode Uji Coba</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="flex min-h-screen flex-col items-center justify-center bg-[#FFF5F5] p-6 font-['Plus_Jakarta_Sans'] text-[#4A0510] antialiased">

    {{-- BADGE MODE UJI COBA --}}
    <div class="fixed right-4 top-4 z-50 rounded-full bg-yellow-400 px-4 py-1.5 text-xs font-bold text-yellow-900 shadow-lg">
        MODE UJI COBA
    </div>

    <div class="w-full max-w-4xl text-center">
        
        {{-- HEADER --}}
        <h1 class="text-3xl font-extrabold tracking-tight text-[#75000F] md:text-4xl">
            Pilih Mode Tampilan
        </h1>
        <p class="mt-3 text-sm text-[#9B2C4A]">
            Silakan pilih role di bawah ini untuk mulai menjelajahi fitur FOMO.
        </p>

        {{-- KARTU ROLE --}}
        <div class="mt-10 grid gap-6 sm:grid-cols-3">
            
            {{-- KARTU PESERTA --}}
            <a href="{{ route('demo.peserta.beranda') }}" class="group relative flex flex-col items-center rounded-3xl bg-white p-8 shadow-[0_8px_30px_rgba(117,0,15,0.08)] transition-all hover:-translate-y-1 hover:shadow-[0_15px_40px_rgba(117,0,15,0.12)]">
                <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-[#FFE4E6] text-3xl transition-transform group-hover:scale-110">
                    🎟️
                </div>
                <h2 class="mt-6 text-lg font-extrabold text-[#75000F]">Peserta</h2>
                <p class="mt-2 text-[11px] leading-relaxed text-[#9B2C4A]">
                    Tampilan untuk pengguna yang ingin mencari dan mendaftar event.
                </p>
                <span class="mt-6 rounded-full bg-[#75000F] px-5 py-2 text-[11px] font-bold text-white transition group-hover:bg-[#5E000C]">
                    Masuk Sebagai Peserta
                </span>
            </a>

            {{-- KARTU PENYELENGGARA --}}
            <a href="{{ route('demo.penyelenggara.dashboard') }}" class="group relative flex flex-col items-center rounded-3xl bg-white p-8 shadow-[0_8px_30px_rgba(117,0,15,0.08)] transition-all hover:-translate-y-1 hover:shadow-[0_15px_40px_rgba(117,0,15,0.12)]">
                <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-[#FFE4E6] text-3xl transition-transform group-hover:scale-110">
                    🏢
                </div>
                <h2 class="mt-6 text-lg font-extrabold text-[#75000F]">Penyelenggara</h2>
                <p class="mt-2 text-[11px] leading-relaxed text-[#9B2C4A]">
                    Tampilan dashboard untuk mengelola event dan peserta.
                </p>
                <span class="mt-6 rounded-full bg-[#75000F] px-5 py-2 text-[11px] font-bold text-white transition group-hover:bg-[#5E000C]">
                    Masuk Sebagai Penyelenggara
                </span>
            </a>

            {{-- KARTU ADMIN --}}
            <a href="{{ route('demo.admin.dashboard') }}" class="group relative flex flex-col items-center rounded-3xl bg-white p-8 shadow-[0_8px_30px_rgba(117,0,15,0.08)] transition-all hover:-translate-y-1 hover:shadow-[0_15px_40px_rgba(117,0,15,0.12)]">
                <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-[#FFE4E6] text-3xl transition-transform group-hover:scale-110">
                    🛡️
                </div>
                <h2 class="mt-6 text-lg font-extrabold text-[#75000F]">Admin</h2>
                <p class="mt-2 text-[11px] leading-relaxed text-[#9B2C4A]">
                    Tampilan untuk memantau seluruh aktivitas platform.
                </p>
                <span class="mt-6 rounded-full bg-[#75000F] px-5 py-2 text-[11px] font-bold text-white transition group-hover:bg-[#5E000C]">
                    Masuk Sebagai Admin
                </span>
            </a>

        </div>

        {{-- TOMBOL KELUAR --}}
        <div class="mt-12">
            <a href="{{ route('home') }}" class="text-xs font-semibold text-[#9B2C4A] hover:text-[#75000F] hover:underline">
                ← Kembali ke Web Utama
            </a>
        </div>

    </div>
</body>
</html>