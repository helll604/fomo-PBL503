<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Penyelenggara - FOMO</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#FFE9EB] font-['Plus_Jakarta_Sans'] text-[#4A0510] antialiased min-h-screen flex items-center justify-center p-4 py-10">

    {{-- CARD UTAMA (PUTIH) --}}
    <div class="w-full max-w-lg bg-white rounded-3xl shadow-xl overflow-hidden border border-[#F6BBCF]">
        
        {{-- Padding Utama (p-8) --}}
        <div class="p-8 pb-10"> 
            
            {{-- Header --}}
            <div class="mb-6 text-center sm:text-left">
                <h1 class="text-2xl font-bold text-[#75000F]">Daftar ke FOMO</h1>
                <p class="mt-2 text-sm text-[#9B2C4A]">Daftar untuk temukan dan ikuti kegiatan seru di sekitarmu.</p>
            </div>

            {{-- Tampilkan Error Validasi --}}
            @if ($errors->any())
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative text-sm">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register.organizer.submit') }}" method="POST" class="space-y-4">
                @csrf

                {{-- Nama Penyelenggara --}}
                <div>
                    <div class="flex justify-between items-center mb-1">
                        <label class="text-sm font-semibold text-[#4A0510]">Nama Penyelenggara</label>
                        <span class="text-xs text-[#9B2C4A]">(Komunitas / Perusahaan / Lembaga)</span>
                    </div>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-[#E58BA0]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        </div>
                        <input type="text" name="organization_name" value="{{ old('organization_name') }}" placeholder="Contoh: Komunitas Desain Grafis Jakarta" class="w-full pl-10 pr-4 py-2.5 bg-[#FCE3E8] border-none rounded-xl focus:ring-2 focus:ring-[#75000F] text-sm text-[#4A0510] placeholder-[#D9A0AD]">
                    </div>
                </div>

                {{-- Nama PIC & WA --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-[#4A0510] mb-1">Nama Penanggung Jawab</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-[#E58BA0]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            </div>
                            <input type="text" name="pic_name" id="inputPicName" value="{{ old('pic_name') }}" placeholder="Nama sesuai KTP" class="w-full pl-10 pr-4 py-2.5 bg-[#FCE3E8] border-none rounded-xl focus:ring-2 focus:ring-[#75000F] text-sm text-[#4A0510] placeholder-[#D9A0AD]">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-[#4A0510] mb-1">Nomor WhatsApp Aktif</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-[#E58BA0]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            </div>
                            <input type="text" name="whatsapp" value="{{ old('whatsapp') }}" placeholder="+62 812-3456-7890" class="w-full pl-10 pr-4 py-2.5 bg-[#FCE3E8] border-none rounded-xl focus:ring-2 focus:ring-[#75000F] text-sm text-[#4A0510] placeholder-[#D9A0AD]">
                        </div>
                    </div>
                </div>

                {{-- Alamat & Email --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-[#4A0510] mb-1">Alamat / Domisili</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-[#E58BA0]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            </div>
                            <input type="text" name="address" value="{{ old('address') }}" placeholder="Misal: Jakarta Selatan" class="w-full pl-10 pr-4 py-2.5 bg-[#FCE3E8] border-none rounded-xl focus:ring-2 focus:ring-[#75000F] text-sm text-[#4A0510] placeholder-[#D9A0AD]">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-[#4A0510] mb-1">Email Resmi Penyelenggara</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-[#E58BA0]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            </div>
                            <input type="email" name="email" value="{{ old('email') }}" placeholder="kontak@komunitas.id" class="w-full pl-10 pr-4 py-2.5 bg-[#FCE3E8] border-none rounded-xl focus:ring-2 focus:ring-[#75000F] text-sm text-[#4A0510] placeholder-[#D9A0AD]">
                        </div>
                    </div>
                </div>

                {{-- Password --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-[#4A0510] mb-1">Password</label>
                        <input type="password" name="password" placeholder="Minimal 8 karakter" class="w-full px-4 py-2.5 bg-[#FCE3E8] border-none rounded-xl focus:ring-2 focus:ring-[#75000F] text-sm text-[#4A0510] placeholder-[#D9A0AD]">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-[#4A0510] mb-1">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" placeholder="Ulangi password" class="w-full px-4 py-2.5 bg-[#FCE3E8] border-none rounded-xl focus:ring-2 focus:ring-[#75000F] text-sm text-[#4A0510] placeholder-[#D9A0AD]">
                    </div>
                </div>

                {{-- Box Virtual Account --}}
                <div class="mt-4 p-4 bg-[#FCE3E8] rounded-2xl border border-[#F5C6D0]">
                    <div class="flex items-start gap-3 mb-4">
                        <div class="p-2 bg-white rounded-full text-[#75000F]">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-[#75000F]">Nomor Virtual Account / Rekening Penyaluran Dana</h3>
                            <p class="text-xs text-[#9B2C4A] mt-1">Harus sama persis dengan nama penanggung jawab untuk verifikasi pencairan dana tiket.</p>
                        </div>
                    </div>

                    <div class="space-y-3">
                        <div>
                            <label class="block text-[11px] font-semibold text-[#9B2C4A] mb-1">PILIH BANK / PENYEDIA VA</label>
                            <select name="bank_type" class="w-full px-4 py-2.5 bg-white border-none rounded-xl focus:ring-2 focus:ring-[#75000F] text-sm text-[#4A0510]">
                                <option value="BCA">BCA Virtual Account / Rekening</option>
                                <option value="Mandiri">Mandiri Virtual Account</option>
                                <option value="BNI">BNI Virtual Account</option>
                                <option value="BRI">BRI Virtual Account</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-[#9B2C4A] mb-1">NOMOR VIRTUAL ACCOUNT / REKENING BANK</label>
                            <input type="text" name="bank_account" value="{{ old('bank_account') }}" placeholder="Contoh: 807770812345678" class="w-full px-4 py-2.5 bg-white border-none rounded-xl focus:ring-2 focus:ring-[#75000F] text-sm text-[#4A0510] placeholder-[#D9A0AD]">
                        </div>
                        
                        {{-- Teks Atas Nama (Otomatis di-update oleh JS) --}}
                        <div class="flex items-center gap-2 mt-2 px-2">
                            <span class="flex h-4 w-4 items-center justify-center rounded-full bg-[#75000F] text-white">
                                <svg class="h-2.5 w-2.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            </span>
                            <span class="text-[11px] text-[#9B2C4A]">Atas Nama: <strong class="text-[#4A0510] uppercase" id="textPicName">NAMA PENANGGUNG JAWAB</strong></span>
                            <span class="ml-auto bg-[#F6BBCF] text-[#75000F] text-[9px] font-bold px-2 py-0.5 rounded uppercase tracking-wider">Auto-Sync</span>
                        </div>
                    </div>
                </div>

                {{-- Tombol Submit --}}
                <button type="submit" class="w-full flex justify-center items-center gap-2 py-3.5 px-4 border border-transparent rounded-full shadow-sm text-sm font-bold text-white bg-[#75000F] hover:bg-[#5E000C] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#75000F] transition mt-6">
                    Daftar sebagai Penyelenggara
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </button>

                {{-- Teks Ketentuan --}}
                <p class="text-center text-[11px] text-[#9B2C4A] leading-relaxed mt-5">
                    Dengan mendaftar, kamu menyetujui <a href="#" class="font-bold underline text-[#75000F]">Ketentuan Penyelenggara FOMO</a> dan <a href="#" class="font-bold underline text-[#75000F]">Kebijakan Privasi</a>.
                </p>
            </form>

            {{-- LINK LOGIN (Menyatu di dalam kotak putih, ada jarak dari atas) --}}
            <div class="mt-8 text-center">
                <p class="text-sm text-[#9B2C4A]">
                    Sudah punya akun? <a href="{{ route('login') }}" class="font-bold text-[#75000F] hover:underline">Masuk di sini</a>
                </p>
            </div>

        </div> {{-- Penutup Padding p-8 --}}
    </div> {{-- Penutup Card Putih --}}

    {{-- SCRIPT OTOMATIS SINKRON NAMA --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const inputPicName = document.getElementById('inputPicName');
            const textPicName = document.getElementById('textPicName');

            // Jika ada nilai dari old('pic_name') (misal saat validasi gagal), set langsung
            if (inputPicName.value) {
                textPicName.textContent = inputPicName.value;
            }

            // Update saat user mengetik
            inputPicName.addEventListener('input', function() {
                if (this.value.trim() !== '') {
                    textPicName.textContent = this.value;
                } else {
                    textPicName.textContent = 'NAMA PENANGGUNG JAWAB';
                }
            });
        });
    </script>
</body>
</html>