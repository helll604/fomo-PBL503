<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Kegiatan (Demo)</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-[#FFE9EB] font-['Plus_Jakarta_Sans'] text-[#70020F] antialiased">
    @include('prototype.partials.navbar-penyelenggara-demo', ['menuAktif' => 'kegiatan'])

    <main class="mx-auto w-full max-w-[1280px] flex-1 px-4 py-8 sm:px-8 lg:px-12">
        <a href="{{ route('demo.penyelenggara.kegiatan') }}" class="text-xs font-semibold text-[#75000F] hover:underline">← Kembali ke Kegiatan Saya</a>
        
        <div class="mt-6 rounded-3xl bg-white p-6 shadow-sm sm:p-8">
            <span class="rounded-full bg-[#FBD5DD] px-3 py-1 text-[10px] font-bold text-[#75000F]">{{ $event['category'] }}</span>
            <h1 class="mt-3 text-2xl font-extrabold text-[#75000F]">{{ $event['title'] }}</h1>
            <p class="mt-2 text-sm text-[#720011]/70">{{ $event['start_at'] }} • {{ $event['location'] }}</p>
            
            <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div class="rounded-xl bg-[#FFF0F1] p-4"><p class="text-xs">Terdaftar</p><p class="mt-1 text-2xl font-extrabold">{{ $event['terisi'] }}</p></div>
                <div class="rounded-xl bg-[#FFF0F1] p-4"><p class="text-xs">Kuota</p><p class="mt-1 text-2xl font-extrabold">{{ $event['quota'] }}</p></div>
                <div class="rounded-xl bg-[#FFF0F1] p-4"><p class="text-xs">Harga</p><p class="mt-1 text-2xl font-extrabold">{{ $event['price'] == 0 ? 'Gratis' : 'Rp ' . number_format($event['price'], 0, ',', '.') }}</p></div>
            </div>

            <div class="mt-6 flex gap-3">
                <a href="{{ route('demo.penyelenggara.kelola-peserta', $event['slug']) }}" class="rounded-full bg-[#720011] px-5 py-2.5 text-xs font-semibold text-white">Kelola Peserta</a>
                <a href="#" class="rounded-full border border-[#720011] px-5 py-2.5 text-xs font-semibold text-[#720011]">Edit Kegiatan</a>
            </div>
        </div>
    </main>
</body>
</html>