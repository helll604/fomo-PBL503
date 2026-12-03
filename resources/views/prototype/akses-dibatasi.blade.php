<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Akses Dibatasi — FOMO</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-[#FFF5F5] px-4 font-['Plus_Jakarta_Sans'] text-[#4A0510] antialiased">

    <div class="w-full max-w-md rounded-3xl bg-white p-8 text-center shadow-xl">
        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-[#FFE4E6] text-3xl">
            🔒
        </div>

        <h1 class="mt-6 text-2xl font-extrabold text-[#75000F]">Akses Dibatasi</h1>
        <p class="mt-2 text-sm text-[#9B2C4A]">
            Mode Uji Coba hanya bisa diakses lewat tombol khusus di halaman login.
        </p>

        <a href="{{ route('login') }}"
           class="mt-6 inline-flex items-center justify-center rounded-full bg-[#75000F] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#5E000C]">
            ← Kembali ke Login
        </a>
    </div>

</body>
</html>