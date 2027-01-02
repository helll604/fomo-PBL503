<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.favicon')
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Penyelenggara - FOMO</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@25.2.1/build/css/intlTelInput.css">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
        }
        .fomo-back-btn:hover,
        .fomo-back-btn:focus-visible,
        .fomo-back-btn:active,
        .fomo-back-btn.is-pressed {
            background-color: #75000F !important;
            border-color: #75000F !important;
            color: #FFFFFF !important;
        }
        .fomo-back-btn:hover svg,
        .fomo-back-btn:focus-visible svg,
        .fomo-back-btn:active svg,
        .fomo-back-btn.is-pressed svg {
            stroke: #FFFFFF !important;
        }
        .iti { width: 100%; font-family: 'Plus Jakarta Sans', sans-serif; }
        .iti__selected-dial-code { color: #8B0A1F; font-weight: 600; font-size: 12px; }
        .iti__dropdown-content { z-index: 10000; border: 1px solid #FBD5DD; border-radius: 12px; background: white; color: #3B0A12; font-size: 13px; box-shadow: 0 12px 30px #75000f20; }
        .iti__search-input { padding: 10px; border: 1px solid #FBD5DD; color: #3B0A12; outline: none; }
        .iti__highlight { background: #FFF0F3; }
        .iti__selected-country { border-radius: 12px 0 0 12px; }
        .iti__country-list { max-height: 240px; }
    </style>
</head>
<body class="relative flex min-h-screen items-center justify-center
             overflow-x-hidden overflow-y-auto bg-[#FFF5F5]
             px-6 py-10 font-['Plus_Jakarta_Sans']
             text-[#3B0A12] antialiased"
      style="background-image: radial-gradient(rgba(139, 10, 31, 0.085) 1.5px, transparent 1.5px); background-size: 22px 22px;">

    {{-- BUBBLE DEKORASI BACKGROUND --}}
    <div class="pointer-events-none fixed -left-20 top-10
                h-96 w-96 rounded-full
                bg-[#FFD6DF]/50 blur-2xl">
    </div>
    <div class="pointer-events-none fixed -right-20 top-[45%]
                h-[420px] w-[420px] rounded-full
                bg-[#FFD6DF]/50 blur-2xl">
    </div>
    <div class="pointer-events-none fixed -bottom-20 left-[30%]
                h-72 w-72 rounded-full
                bg-[#FFD6DF]/40 blur-2xl">
    </div>

    <div class="relative z-10 w-full max-w-[400px] sm:max-w-2xl">

        {{-- Tombol kembali ke Pilih Peran --}}
        <a href="{{ route('register.role') }}"
           class="fomo-back-btn mb-4 inline-flex w-fit items-center gap-1.5 rounded-full border border-[#F5C6D0] bg-white px-3.5 py-1.5 text-xs font-medium text-[#8B0A1F] shadow-sm transition">
            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>
            Kembali ke Pilih Peran
        </a>

        {{-- CARD UTAMA --}}
        <div class="rounded-3xl
                    border border-white/80
                    bg-white
                    shadow-[0_20px_60px_rgba(139,10,31,0.12)]">

            <div class="p-5 sm:p-8">

                {{-- Header --}}
                <div class="mb-6 text-left">
                    <h1 class="text-2xl font-bold text-[#8B0A1F]">
                        Daftar ke FOMO
                    </h1>
                    <p class="mt-1 text-sm text-[#B5546A]">
                        Buat akun penyelenggara untuk mengelola kegiatan dan menjangkau lebih banyak peserta.
                    </p>
                </div>

                {{-- TAMPILKAN ERROR VALIDASI --}}
                @if ($errors->any())
                    <div class="relative mb-4 rounded-xl border
                                border-red-200 bg-red-50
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
                  autocomplete="off"
                  class="space-y-4">
                @csrf

                {{-- Nama Penyelenggara --}}
                <div>
                    <div class="mb-1 flex flex-wrap items-center justify-between gap-x-2">
                        <label class="text-xs font-semibold text-[#3B0A12]">
                            Nama Penyelenggara
                        </label>
                        <span class="text-[11px] text-[#B5546A]">
                            (Komunitas / Perusahaan / Lembaga)
                        </span>
                    </div>
                    <div class="relative">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                            <svg class="h-5 w-5 text-[#E58BA0]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        </div>
                        <input type="text"
                               name="organization_name"
                               value="{{ old('organization_name', session('registration_data.organization_name')) }}"
                               placeholder="Contoh: Komunitas Desain Grafis Jakarta"
                               class="w-full rounded-xl border border-[#FBD5DD]
                                      bg-white py-2.5 pl-10 pr-4
                                      text-sm text-[#3B0A12]
                                      placeholder:text-[#F0A9B8]
                                      focus:border-[#8B0A1F] focus:ring-2 focus:ring-[#8B0A1F]/20">
                    </div>
                    @error('organization_name')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Nama PIC & WhatsApp --}}
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-[#3B0A12]">
                            Nama Penanggung Jawab
                        </label>
                        <div class="relative">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                <svg class="h-5 w-5 text-[#E58BA0]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            </div>
                            <input type="text"
                                   name="pic_name"
                                   id="inputPicName"
                                   value="{{ old('pic_name', session('registration_data.pic_name')) }}"
                                   placeholder="Nama sesuai KTP"
                                   class="w-full rounded-xl border border-[#FBD5DD]
                                          bg-white py-2.5 pl-10 pr-4
                                          text-sm text-[#3B0A12]
                                          placeholder:text-[#F0A9B8]
                                          focus:border-[#8B0A1F] focus:ring-2 focus:ring-[#8B0A1F]/20">
                        </div>
                        @error('pic_name')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="min-w-0">
                        <label for="inputWhatsapp" class="mb-1 block text-xs font-semibold text-[#3B0A12]">
                            Nomor WhatsApp Aktif
                        </label>
                        <input type="tel" id="inputWhatsapp" name="whatsapp"
                               value="{{ old('whatsapp', session('registration_data.whatsapp')) }}"
                               inputmode="tel" autocomplete="tel" required
                               placeholder="81234567890"
                               class="w-full rounded-xl border border-[#FBD5DD] bg-white py-2.5 pr-3 text-sm text-[#3B0A12] placeholder:text-[#F0A9B8] focus:border-[#8B0A1F] focus:ring-2 focus:ring-[#8B0A1F]/20">
                        <p id="waInfo" class="mt-1 text-[10px] text-[#79545C]">Pilih negara dan masukkan nomor.</p>
                        <p id="waError" class="mt-1 hidden text-[11px] text-red-600" aria-live="polite"></p>
                        @error('whatsapp')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Alamat & Email --}}
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-[#3B0A12]">
                            Alamat / Domisili
                        </label>
                        <div class="relative">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                <svg class="h-5 w-5 text-[#E58BA0]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                            <input type="text"
                                   name="address"
                                   value="{{ old('address', session('registration_data.address')) }}"
                                   placeholder="Misal: Jakarta Selatan"
                                   class="w-full rounded-xl border border-[#FBD5DD]
                                          bg-white py-2.5 pl-10 pr-4
                                          text-sm text-[#3B0A12]
                                          placeholder:text-[#F0A9B8]
                                          focus:border-[#8B0A1F] focus:ring-2 focus:ring-[#8B0A1F]/20">
                        </div>
                        @error('address')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-1 block text-xs font-semibold text-[#3B0A12]">
                            Email Resmi Penyelenggara
                        </label>
                        <div class="relative">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                <svg class="h-5 w-5 text-[#E58BA0]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <input type="email"
                                   name="email"
                                   autocomplete="off"
                                   readonly
                                   onfocus="this.removeAttribute('readonly');"
                                   value="{{ old('email', session('registration_data.email')) }}"
                                   placeholder="kontak@komunitas.id"
                                   class="w-full rounded-xl border border-[#FBD5DD]
                                          bg-white py-2.5 pl-10 pr-4
                                          text-sm text-[#3B0A12]
                                          placeholder:text-[#F0A9B8]
                                          focus:border-[#8B0A1F] focus:ring-2 focus:ring-[#8B0A1F]/20">
                        </div>
                        @error('email')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Password --}}
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-[#3B0A12]">
                            Password
                        </label>
                        <div class="relative">
                            <input type="password"
                                   name="password"
                                   id="password"
                                   
                                   autocomplete="new-password"
                                   readonly
                                   onfocus="this.removeAttribute('readonly');"
                                   placeholder="Minimal 8 karakter"
                                   class="w-full rounded-xl border border-[#FBD5DD]
                                          bg-white px-4 py-2.5 pr-10
                                          text-sm text-[#3B0A12]
                                          placeholder:text-[#F0A9B8]
                                          focus:border-[#8B0A1F] focus:ring-2 focus:ring-[#8B0A1F]/20">
                            <button type="button"
                                    onclick="togglePassword('password')"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-[#E58BA0] transition hover:text-[#8B0A1F]">
                                <svg id="eye-password" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </button>
                        </div>
                        <p class="mt-1.5 text-[11px] leading-tight text-[#B5546A]">Wajib mengandung huruf besar, huruf kecil, angka, dan simbol.</p>
                        @error('password')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-1 block text-xs font-semibold text-[#3B0A12]">
                            Konfirmasi Password
                        </label>
                        <div class="relative">
                            <input type="password"
                                   name="password_confirmation"
                                   id="password_confirmation"
                                   
                                   autocomplete="new-password"
                                   readonly
                                   onfocus="this.removeAttribute('readonly');"
                                   placeholder="Ulangi password"
                                   class="w-full rounded-xl border border-[#FBD5DD]
                                          bg-white px-4 py-2.5 pr-10
                                          text-sm text-[#3B0A12]
                                          placeholder:text-[#F0A9B8]
                                          focus:border-[#8B0A1F] focus:ring-2 focus:ring-[#8B0A1F]/20">
                            <button type="button"
                                    onclick="togglePassword('password_confirmation')"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-[#E58BA0] transition hover:text-[#8B0A1F]">
                                <svg id="eye-password_confirmation" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </button>
                        </div>
                        @error('password_confirmation')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- BOX VIRTUAL ACCOUNT / REKENING --}}
                <div class="mt-4 rounded-2xl border border-[#FBD5DD]
                            bg-white p-4">
                    <div class="mb-4 flex items-start gap-3">
                        <div class="rounded-full bg-[#FFF5F7] p-2 text-[#8B0A1F]">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-[#8B0A1F]">
                                Nomor Virtual Account / Rekening Penyaluran Dana
                            </h3>
                            <p class="mt-1 text-xs text-[#B5546A]">
                                Harus sama persis dengan nama penanggung jawab
                                untuk verifikasi pencairan dana tiket.
                            </p>
                        </div>
                    </div>

                    @php $selectedBank = old('bank_type', session('registration_data.bank_type', 'BCA')); @endphp
                    <div class="space-y-3">
                        {{-- Pilih Bank --}}
                        <div>
                            <label class="mb-1 block text-[11px] font-semibold text-[#B5546A]">
                                PILIH BANK / PENYEDIA VA
                            </label>
                            <select name="bank_type"
                                    class="w-full rounded-xl border border-[#FBD5DD]
                                           bg-white px-4 py-2.5
                                           text-sm text-[#3B0A12]
                                           focus:border-[#8B0A1F] focus:ring-2 focus:ring-[#8B0A1F]/20">
                                <option value="BCA" @selected($selectedBank === 'BCA')>BCA (Bank Central Asia)</option>
                                <option value="Mandiri" @selected($selectedBank === 'Mandiri')>Bank Mandiri</option>
                                <option value="BNI" @selected($selectedBank === 'BNI')>BNI (Bank Negara Indonesia)</option>
                                <option value="BRI" @selected($selectedBank === 'BRI')>BRI (Bank Rakyat Indonesia)</option>
                                <option value="BSI" @selected($selectedBank === 'BSI')>BSI (Bank Syariah Indonesia)</option>
                                <option value="CIMB Niaga" @selected($selectedBank === 'CIMB Niaga')>CIMB Niaga</option>
                                <option value="Permata" @selected($selectedBank === 'Permata')>PermataBank</option>
                                <option value="Danamon" @selected($selectedBank === 'Danamon')>Bank Danamon</option>
                                <option value="BTN" @selected($selectedBank === 'BTN')>BTN (Bank Tabungan Negara)</option>
                                <option value="SeaBank" @selected($selectedBank === 'SeaBank')>SeaBank Indonesia</option>
                                <option value="Jago" @selected($selectedBank === 'Jago')>Bank Jago</option>
                                <option value="OCBC" @selected($selectedBank === 'OCBC')>OCBC NISP</option>
                                <option value="Maybank" @selected($selectedBank === 'Maybank')>Maybank Indonesia</option>
                                <option value="Mega" @selected($selectedBank === 'Mega')>Bank Mega</option>
                            </select>
                        </div>

                        {{-- Nomor Rekening --}}
                        <div>
                            <label class="mb-1 block text-[11px] font-semibold text-[#B5546A]">
                                NOMOR VIRTUAL ACCOUNT / REKENING BANK
                            </label>
                            <input type="text"
                                   name="bank_account"
                                   inputmode="numeric"
                                   value="{{ old('bank_account', session('registration_data.bank_account')) }}"
                                   placeholder="Contoh: 807770812345678"
                                   class="w-full rounded-xl border border-[#FBD5DD]
                                          bg-white px-4 py-2.5
                                          text-sm text-[#3B0A12]
                                          placeholder:text-[#F0A9B8]
                                          focus:border-[#8B0A1F] focus:ring-2 focus:ring-[#8B0A1F]/20">
                            @error('bank_account')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Nama Pemilik Rekening Otomatis --}}
                        <div class="mt-2 flex flex-wrap items-center gap-2 px-2">
                            <span class="flex h-4 w-4 items-center justify-center
                                         rounded-full bg-[#8B0A1F] text-white">
                                <svg class="h-2.5 w-2.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                            </span>
                            <span class="text-[11px] text-[#B5546A]">
                                Atas Nama:
                                <strong class="uppercase text-[#3B0A12]" id="textPicName">
                                    NAMA PENANGGUNG JAWAB
                                </strong>
                            </span>
                        </div>
                    </div>
                </div>

                {{-- TOMBOL SUBMIT --}}
                <button type="submit"
                        class="mt-6 w-full rounded-xl
                               bg-gradient-to-r from-[#8B0A1F] to-[#6B0716] px-4 py-3
                               text-sm font-semibold text-white shadow-lg shadow-[#8B0A1F]/30
                               transition hover:opacity-90
                               focus:outline-none focus:ring-2
                               focus:ring-[#8B0A1F] focus:ring-offset-2">
                    Daftar sebagai Penyelenggara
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

            {{-- LINK LOGIN --}}
            <div class="mt-5 text-center">
                <p class="text-xs text-[#B5546A]">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="font-semibold text-[#8B0A1F] hover:underline">
                        Masuk 
                    </a>
                </p>
            </div>
            </div>
        </div>
    </div>

    {{-- SCRIPT TOGGLE PASSWORD & AUTO-SYNC NAMA PENANGGUNG JAWAB --}}
    <script>
        function togglePassword(id) {
            const input = document.getElementById(id);
            const icon = document.getElementById('eye-' + id);

            if (input.type === 'password') {
                input.type = 'text';
                icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/>';
            } else {
                input.type = 'password';
                icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>';
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            const inputPicName = document.getElementById('inputPicName');
            const textPicName = document.getElementById('textPicName');

            if (inputPicName && inputPicName.value.trim() !== '') {
                textPicName.textContent = inputPicName.value;
            }
            if (inputPicName) {
                inputPicName.addEventListener('input', function () {
                    textPicName.textContent = this.value.trim() !== '' ? this.value : 'NAMA PENANGGUNG JAWAB';
                });
            }
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@25.2.1/build/js/intlTelInput.min.js"></script>
    <script>
        (() => {
            const wa = document.getElementById('inputWhatsapp');
            const info = document.getElementById('waInfo');
            const error = document.getElementById('waError');
            const form = wa.closest('form');
            let ready = false;
            const fail = (message) => {
                error.textContent = message;
                error.classList.remove('hidden');
                wa.setCustomValidity(message);
            };
            const clear = () => {
                error.textContent = '';
                error.classList.add('hidden');
                wa.setCustomValidity('');
            };
            wa.setCustomValidity('Validasi nomor sedang dimuat.');
            if (!window.intlTelInput) {
                fail('Kode negara gagal dimuat. Muat ulang halaman.');
                return;
            }
            // Nomor lama tanpa tanda + diasumsikan nomor Indonesia.
            const previous = wa.value.trim().replace(/[\s().-]/g, '');
            if (/^62[0-9]+$/.test(previous)) wa.value = '+' + previous;
            const iti = window.intlTelInput(wa, {
                initialCountry: 'id',
                separateDialCode: true,
                showFlags: true,
                countrySearch: true,
                strictMode: true,
                formatAsYouType: false,
                formatOnDisplay: false,
                autoPlaceholder: 'aggressive',
                validationNumberTypes: ['MOBILE'],
                dropdownContainer: document.body,
                loadUtils: () => import('https://cdn.jsdelivr.net/npm/intl-tel-input@25.2.1/build/js/utils.js'),
                i18n: { searchPlaceholder: 'Cari negara atau kode...', zeroSearchResults: 'Negara tidak ditemukan' }
            });
            const updateInfo = () => {
                const country = iti.getSelectedCountryData();
                info.textContent = country.name ? country.name + ' (+' + country.dialCode + ')' : 'Pilih kode negara.';
            };
            function validate() {
                if (!ready) { fail('Validasi nomor belum siap.'); return false; }
                if (!wa.value.trim() || !iti.isValidNumber() || !/^\+[1-9][0-9]{1,14}$/.test(iti.getNumber())) {
                    fail('Masukkan nomor seluler yang valid sesuai negara.');
                    return false;
                }
                clear();
                return true;
            }
            iti.promise.then(() => { ready = true; clear(); updateInfo(); }).catch(() => fail('Validasi gagal dimuat. Muat ulang halaman.'));
            wa.addEventListener('input', () => { if (ready) clear(); });
            wa.addEventListener('countrychange', () => { if (ready) clear(); updateInfo(); });
            wa.addEventListener('blur', () => { if (ready && wa.value.trim()) validate(); });
            form.addEventListener('submit', (event) => {
                if (!validate()) { event.preventDefault(); wa.reportValidity(); }
            });
            form.addEventListener('formdata', (event) => {
                if (ready && iti.isValidNumber()) event.formData.set('whatsapp', iti.getNumber());
            });
            updateInfo();
        })();
    </script>
</body>
</html>