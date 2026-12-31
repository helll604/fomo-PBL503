<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.favicon')
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pendaftaran Berhasil - FOMO</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#FFF5F5] font-['Plus_Jakarta_Sans'] text-[#4A0510] antialiased min-h-screen flex items-center justify-center p-4 py-10"
      style="background-image: radial-gradient(rgba(139, 10, 31, 0.085) 1.5px, transparent 1.5px); background-size: 22px 22px;">

    {{-- Overlay gelap transparan di background (opsional, untuk efek modal) --}}
    <div class="fixed inset-0 bg-black/15 z-0"></div>

    {{-- Card Modal --}}
    <div class="relative z-10 w-full max-w-md bg-[#FFF8F7] border border-white/80 rounded-3xl shadow-2xl overflow-hidden p-5 sm:p-8 text-center">
        
        {{-- Ikon Mahkota & Centang --}}
        <div class="relative w-20 h-20 mx-auto mb-4">
            <div class="w-full h-full bg-[#FCE3E8] rounded-full flex items-center justify-center text-[#75000F]">
                <svg class="w-10 h-10" fill="currentColor" viewBox="0 0 24 24"><path d="M4 18h16v2H4v-2zm0-3l2.5-7 4.5 4 3-7 3 7 4.5-4L20 15H4z"/></svg>
            </div>
            <div class="absolute bottom-0 right-0 bg-[#75000F] text-white p-1 rounded-full border-2 border-white">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            </div>
        </div>

        {{-- Status Badge --}}
        <div class="inline-flex items-center gap-1.5 bg-[#FCE3E8] text-[#75000F] px-3 py-1 rounded-full text-xs font-semibold mb-4">
            <span class="w-2 h-2 rounded-full bg-[#75000F]"></span>
            Status: Sedang Ditinjau Admin
        </div>

        {{-- Judul --}}
        <h1 class="text-2xl font-extrabold text-[#75000F] leading-tight mb-2">
            Pengajuan Akun Sedang<br>Diverifikasi
        </h1>
        
        <p class="text-sm text-[#9B2C4A] mb-6 px-2">
            Terima kasih telah mendaftar sebagai penyelenggara di FOMO! Tim kurasi kami sedang memvalidasi kelengkapan data & identitas komunitasmu.
        </p>

        {{-- Box Info Estimasi --}}
        <div class="bg-[#FCE3E8]/60 rounded-2xl p-4 text-left space-y-4 mb-6 border border-[#F5C6D0]">
            <div class="flex gap-3">
                <div class="mt-0.5 text-[#9B2C4A]">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2"/></svg>
                </div>
                <div>
                    <div class="flex justify-between items-start">
                        <h3 class="text-xs font-bold text-[#4A0510]">Estimasi Waktu</h3>
                        <span class="text-[10px] font-bold text-[#75000F]">Maks. 1x24 Jam</span>
                    </div>
                    <p class="text-[11px] text-[#9B2C4A] mt-0.5">Hari Kerja (Senin - Jumat, 09.00 - 18.00 WIB).</p>
                </div>
            </div>
            
            <div class="flex gap-3">
                <div class="mt-0.5 text-[#9B2C4A]">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                </div>
                <div>
                    <h3 class="text-xs font-bold text-[#4A0510]">Notifikasi Hasil Instan</h3>
                    <p class="text-[11px] text-[#9B2C4A] mt-0.5">Pemberitahuan resmi dikirim via email akun host terdaftar.</p>
                </div>
            </div>

            <div class="flex gap-3">
                <div class="mt-0.5 text-[#9B2C4A]">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"/></svg>
                </div>
                <div>
                    <h3 class="text-xs font-bold text-[#4A0510]">Verifikasi Rekening Dana</h3>
                    <p class="text-[11px] text-[#9B2C4A] mt-0.5">Pencocokan nama KTP penanggung jawab dengan rekening bank pencairan tiket.</p>
                </div>
            </div>
        </div>

        <p class="text-[11px] text-[#9B2C4A] mb-6">
            Ada kebutuhan mendesak? Hubungi kami di<br>
            <a href="mailto:fomobatam@gmail.com" class="font-bold underline text-[#4A0510]">fomobatam@gmail.com</a>
        </p>

        {{-- Tombol Kembali ke Beranda --}}
        <a href="{{ route('home') }}" class="w-full flex justify-center items-center gap-2 py-3.5 px-4 rounded-full shadow-sm text-sm font-bold text-white bg-[#75000F] hover:bg-[#5E000C] transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
            Kembali ke Beranda
        </a>
    </div>

</body>
</html>