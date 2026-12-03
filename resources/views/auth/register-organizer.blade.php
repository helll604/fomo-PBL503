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
<body class="relative flex min-h-screen items-center justify-center
             overflow-x-hidden bg-gradient-to-br
             from-[#FFE4EA] via-[#FFD6DF] to-[#FFE9EE]
             px-4 py-10 font-['Plus_Jakarta_Sans']
             text-[#4A0510] antialiased">
  
     {{-- BUBBLE DEKORASI BACKGROUND --}}
    <div class="pointer-events-none absolute -left-20 top-10
                h-96 w-96 rounded-full
                bg-[#EFA0B1]/70 blur-2xl">
    </div>
    {{-- Bubble kanan tengah --}}
    <div class="pointer-events-none absolute -right-20 top-[45%]
                h-[420px] w-[420px] rounded-full
                bg-[#EFA0B1]/70 blur-2xl">
    </div>
    {{-- Bubble bawah --}}
    <div class="pointer-events-none absolute -bottom-20 left-[30%]
                h-72 w-72 rounded-full
                bg-[#FFB3C1]/50 blur-2xl">
    </div>

    {{-- CARD UTAMA --}}
    <div class="relative z-10 w-full max-w-lg
                overflow-hidden rounded-3xl
                border border-white/80
                bg-[#FFF8F7]/90
                shadow-[0_20px_60px_rgba(139,10,31,0.15)]
                backdrop-blur-xl">

        {{-- Bubble kecil di sudut card --}}
        <div class="pointer-events-none absolute -right-10 -top-10
                    h-36 w-36 rounded-full
                    bg-[#FFE0E6]/70 blur-xl">
        </div>

        {{-- Padding utama --}}
        <div class="relative z-10 p-8 pb-10">

            {{-- Header --}}
            <div class="mb-6 text-center sm:text-left">
                <h1 class="text-2xl font-bold text-[#75000F]">
                    Daftar ke FOMO
                </h1>

                <p class="mt-2 text-sm text-[#9B2C4A]">
                    Daftar untuk temukan dan ikuti kegiatan seru di sekitarmu.
                </p>
            </div>

            {{-- TAMPILKAN ERROR VALIDASI --}}
            @if ($errors->any())
                <div class="relative mb-4 rounded border
                            border-red-400 bg-red-100
                            px-4 py-3 text-sm text-red-700">

                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                </div>
            @endif

            {{-- FORM PENDAFTARAN PENYELENGGARA --}}
            <form action="{{ route('register.organizer.submit') }}"
                  method="POST"
                  class="space-y-4">
                @csrf
                {{-- Nama Penyelenggara --}}
                <div>
                    <div class="mb-1 flex items-center justify-between">
                        <label class="text-sm font-semibold text-[#4A0510]">
                            Nama Penyelenggara
                        </label>
                        <span class="text-xs text-[#9B2C4A]">
                            (Komunitas / Perusahaan / Lembaga)
                        </span>
                    </div>
                    <div class="relative">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                            <svg class="h-5 w-5 text-[#E58BA0]"
                                 fill="none"
                                 stroke="currentColor"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                                </path>
                            </svg>
                        </div>
                        <input type="text"
                               name="organization_name"
                               value="{{ old('organization_name', session('registration_data.organization_name')) }}"
                               placeholder="Contoh: Komunitas Desain Grafis Jakarta"
                               class="w-full rounded-xl border-none
                                      bg-[#FCE3E8] py-2.5 pl-10 pr-4
                                      text-sm text-[#4A0510]
                                      placeholder-[#D9A0AD]
                                      focus:ring-2 focus:ring-[#75000F]">
                                @error('organization_name')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                    </div>
                </div>
                {{-- Nama PIC & WhatsApp --}}
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    {{-- Nama Penanggung Jawab --}}
                    <div>
                        <label class="mb-1 block text-sm font-semibold text-[#4A0510]">
                            Nama Penanggung Jawab
                        </label>
                        <div class="relative">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                <svg class="h-5 w-5 text-[#E58BA0]"
                                     fill="none"
                                     stroke="currentColor"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          stroke-width="2"
                                          d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                    </path>
                                </svg>
                            </div>

                            <input type="text"
                                   name="pic_name"
                                   id="inputPicName"
                                   value="{{ old('pic_name', session('registration_data.pic_name')) }}"
                                   placeholder="Nama sesuai KTP"
                                   class="w-full rounded-xl border-none
                                          bg-[#FCE3E8] py-2.5 pl-10 pr-4
                                          text-sm text-[#4A0510]
                                          placeholder-[#D9A0AD]
                                          focus:ring-2 focus:ring-[#75000F]">
                                    </div>
                                @error('pic_name')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Nomor WhatsApp --}}
                    <div>
                        <label class="mb-1 block text-sm font-semibold text-[#4A0510]">
                            Nomor WhatsApp Aktif
                        </label>
                        <div class="relative">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                <svg class="h-5 w-5 text-[#E58BA0]"
                                     fill="none"
                                     stroke="currentColor"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          stroke-width="2"
                                          d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                                    </path>
                                </svg>
                            </div>
                            <input type="text"
                                   name="whatsapp"
                                   value="{{ old('whatsapp', session('registration_data.whatsapp')) }}"
                                   placeholder="+62 812-3456-7890"
                                   class="w-full rounded-xl border-none
                                          bg-[#FCE3E8] py-2.5 pl-10 pr-4
                                          text-sm text-[#4A0510]
                                          placeholder-[#D9A0AD]
                                          focus:ring-2 focus:ring-[#75000F]">
                                    </div>
                        @error('whatsapp')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                {{-- Alamat & Email --}}
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    {{-- Alamat --}}
                    <div>
                        <label class="mb-1 block text-sm font-semibold text-[#4A0510]">
                            Alamat / Domisili
                        </label>
                        <div class="relative">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                <svg class="h-5 w-5 text-[#E58BA0]"
                                     fill="none"
                                     stroke="currentColor"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          stroke-width="2"
                                          d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z">
                                    </path>
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          stroke-width="2"
                                          d="M15 11a3 3 0 11-6 0 3 3 0 016 0z">
                                    </path>
                                </svg>
                            </div>
                            <input type="text"
                                   name="address"
                                   value="{{ old('address', session('registration_data.address')) }}"
                                   placeholder="Misal: Jakarta Selatan"
                                   class="w-full rounded-xl border-none
                                          bg-[#FCE3E8] py-2.5 pl-10 pr-4
                                          text-sm text-[#4A0510]
                                          placeholder-[#D9A0AD]
                                          focus:ring-2 focus:ring-[#75000F]">
                            </div>
                        @error('address')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Email Resmi --}}
                    <div>
                        <label class="mb-1 block text-sm font-semibold text-[#4A0510]">
                            Email Resmi Penyelenggara
                        </label>
                        <div class="relative">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                <svg class="h-5 w-5 text-[#E58BA0]"
                                     fill="none"
                                     stroke="currentColor"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          stroke-width="2"
                                          d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                    </path>
                                </svg>
                            </div>
                            <input type="email"
                                   name="email"
                                   value="{{ old('email', session('registration_data.email')) }}"
                                   placeholder="kontak@komunitas.id"
                                   class="w-full rounded-xl border-none
                                          bg-[#FCE3E8] py-2.5 pl-10 pr-4
                                          text-sm text-[#4A0510]
                                          placeholder-[#D9A0AD]
                                          focus:ring-2 focus:ring-[#75000F]">
                                    </div>
                                </div>
                    @error('email')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror   
                </div>
                                {{-- Password --}}
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    {{-- Password Baru --}}
                    <div>
                        <label class="mb-1 block text-sm font-semibold text-[#4A0510]">
                            Password
                        </label>
                        <div class="relative"> {{-- Ini penting biar tombol mata posisinya pas --}}
                            <input type="password"
                                   name="password"
                                   id="password"
                                   placeholder="Minimal 8 karakter"
                                   class="w-full rounded-xl border-none
                                          bg-[#FCE3E8] px-4 py-2.5 pr-10
                                          text-sm text-[#4A0510]
                                          placeholder-[#D9A0AD]
                                          focus:ring-2 focus:ring-[#75000F]">
                            
                            {{-- Tombol Mata --}}
                            <button type="button"
                                    onclick="togglePassword('password')"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-[#E58BA0] transition hover:text-[#75000F]">
                                <svg id="eye-password" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </button>
                        </div>
                        
                        {{-- Hint & Error di bawah input --}}
                        <p class="mt-1.5 text-[11px] leading-tight text-[#B5546A]">Wajib mengandung huruf besar, huruf kecil, angka, dan simbol.</p>
                        @error('password')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Konfirmasi Password --}}
                    <div>
                        <label class="mb-1 block text-sm font-semibold text-[#4A0510]">
                            Konfirmasi Password
                        </label>
                        <div class="relative">
                            <input type="password"
                                   name="password_confirmation"
                                   id="password_confirmation"
                                   placeholder="Ulangi password"
                                   class="w-full rounded-xl border-none
                                          bg-[#FCE3E8] px-4 py-2.5 pr-10
                                          text-sm text-[#4A0510]
                                          placeholder-[#D9A0AD]
                                          focus:ring-2 focus:ring-[#75000F]">
                            
                            {{-- Tombol Mata --}}
                            <button type="button"
                                    onclick="togglePassword('password_confirmation')"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-[#E58BA0] transition hover:text-[#75000F]">
                                <svg id="eye-password_confirmation" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </button>
                        </div>
                        
                        {{-- Error di bawah input --}}
                        @error('password_confirmation')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                
                {{-- BOX VIRTUAL ACCOUNT --}}
                <div class="mt-4 rounded-2xl border border-[#F5C6D0]
                            bg-[#FCE3E8] p-4">
                    <div class="mb-4 flex items-start gap-3">
                        <div class="rounded-full bg-white p-2 text-[#75000F]">
                            <svg class="h-5 w-5"
                                 fill="none"
                                 stroke="currentColor"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                                </path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-[#75000F]">
                                Nomor Virtual Account / Rekening Penyaluran Dana
                            </h3>
                            <p class="mt-1 text-xs text-[#9B2C4A]">
                                Harus sama persis dengan nama penanggung jawab
                                untuk verifikasi pencairan dana tiket.
                            </p>
                        </div>
                    </div>

                    <div class="space-y-3">
                        {{-- Pilih Bank --}}
                        <div>
                            <label class="mb-1 block text-[11px] font-semibold text-[#9B2C4A]">
                                PILIH BANK / PENYEDIA VA
                            </label>
                            <select name="bank_type"
                                    class="w-full rounded-xl border-none
                                           bg-white px-4 py-2.5
                                           text-sm text-[#4A0510]
                                           focus:ring-2 focus:ring-[#75000F]">
                                <option value="BCA">BCA Virtual Account / Rekening</option>
                                <option value="Mandiri">Mandiri Virtual Account</option>
                                <option value="BNI">BNI Virtual Account</option>
                                <option value="BRI">BRI Virtual Account</option>
                            </select>
                        </div>
                        {{-- Nomor Rekening --}}
                        <div>
                            <label class="mb-1 block text-[11px] font-semibold text-[#9B2C4A]">
                                NOMOR VIRTUAL ACCOUNT / REKENING BANK
                            </label>
                            <input type="text"
                                   name="bank_account"
                                   value="{{ old('bank_account', session('registration_data.bank_account')) }}"
                                   placeholder="Contoh: 807770812345678"
                                   class="w-full rounded-xl border-none
                                          bg-white px-4 py-2.5
                                          text-sm text-[#4A0510]
                                          placeholder-[#D9A0AD]
                                          focus:ring-2 focus:ring-[#75000F]">
                                @error('bank_account')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                        {{-- Nama Pemilik Rekening Otomatis --}}
                        <div class="mt-2 flex items-center gap-2 px-2">
                            <span class="flex h-4 w-4 items-center justify-center
                                         rounded-full bg-[#75000F] text-white">
                                <svg class="h-2.5 w-2.5"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="3"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="M5 13l4 4L19 7">
                                    </path>
                                </svg>
                            </span>
                            <span class="text-[11px] text-[#9B2C4A]">
                                Atas Nama:
                                <strong class="uppercase text-[#4A0510]"
                                        id="textPicName">
                                    NAMA PENANGGUNG JAWAB
                                </strong>
                            </span>
                            <span class="ml-auto rounded bg-[#F6BBCF]
                                         px-2 py-0.5 text-[9px]
                                         font-bold uppercase tracking-wider
                                         text-[#75000F]">
                                Auto-Sync
                            </span>
                        </div>
                    </div>
                </div>

                {{-- TOMBOL SUBMIT --}}
                <button type="submit"
                        class="mt-6 flex w-full items-center justify-center
                               gap-2 rounded-full border border-transparent
                               bg-[#75000F] px-4 py-3.5
                               text-sm font-bold text-white shadow-sm
                               transition hover:bg-[#5E000C]
                               focus:outline-none focus:ring-2
                               focus:ring-[#75000F] focus:ring-offset-2">
                    Daftar sebagai Penyelenggara
                    <svg class="h-4 w-4"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M14 5l7 7m0 0l-7 7m7-7H3">
                        </path>
                    </svg>

                </button>
            
                {{-- TEKS KETENTUAN --}}
                <p class="mt-5 text-center text-[11px]
                          leading-relaxed text-[#9B2C4A]">
                    Dengan mendaftar, kamu menyetujui
                    <a href="#"
                       class="font-bold text-[#75000F] underline">
                        Ketentuan Penyelenggara FOMO
                    </a>
                    dan
                    <a href="#"
                       class="font-bold text-[#75000F] underline">
                        Kebijakan Privasi
                    </a>.
                </p>
            </form>
            {{-- LINK LOGIN --}}
            <div class="mt-8 text-center">
                <p class="text-sm text-[#9B2C4A]">
                    Sudah punya akun?
                    <a href="{{ route('login') }}"
                       class="font-bold text-[#75000F] hover:underline">
                        Masuk di sini
                    </a>
                </p>
            </div>
        </div>
    </div>
    {{-- SCRIPT SINKRONISASI NAMA PENANGGUNG JAWAB --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const inputPicName = document.getElementById('inputPicName');
            const textPicName = document.getElementById('textPicName');
            // Sinkronisasi nilai lama jika validasi gagal
            if (inputPicName.value) {
                textPicName.textContent = inputPicName.value;
            }
            // Update nama secara otomatis saat pengguna mengetik
            inputPicName.addEventListener('input', function () {
                if (this.value.trim() !== '') {
                    textPicName.textContent = this.value;
                } else {
                    textPicName.textContent = 'NAMA PENANGGUNG JAWAB';
                }
            });
        });
    </script>
    {{-- SCRIPT TOGGLE PASSWORD --}}
        <script>
        // Fungsi untuk show/hide password
        function togglePassword(id) {
            const input = document.getElementById(id);
            const icon = document.getElementById('eye-' + id);
            
            if (input.type === 'password') {
                input.type = 'text';
                // Ubah ikon jadi mata dicoret (opsional, kalau mau lebih interaktif)
                icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/>';
            } else {
                input.type = 'password';
                // Kembalikan ke ikon mata terbuka
                icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>';
            }
        }

        // Script Sinkronisasi Nama (yang sudah ada)
        document.addEventListener('DOMContentLoaded', function () {
            const inputPicName = document.getElementById('inputPicName');
            const textPicName = document.getElementById('textPicName');
            
            if (inputPicName.value) {
                textPicName.textContent = inputPicName.value;
            }
            inputPicName.addEventListener('input', function () {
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
