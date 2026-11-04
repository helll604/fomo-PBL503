@php
    $user = auth()->user();
    $nama = $user->name ?? 'Dimas Anggara';

    // true = tombol Keluar memunculkan pop-up "Tidak dapat keluar!" (nanti diisi dari data kegiatan aktif di database)
    $adaKegiatanAktif = false;

    $profil = [
        'komunitas' => 'Kroma Creative Hub & Collective',
        'whatsapp'  => $user->phone ?? '+62 812-3456-7890',
        'alamat'    => $user->address ?? 'Jakarta Selatan, DKI Jakarta',
        'email'     => $user->email ?? 'kontak@kromacollective.id',
        'bank'      => 'BCA (Bank Central Asia) - Virtual Account / Rekening',
        'va'        => '887778812345678',
        'bio'       => 'Kroma Creative Hub adalah ruang temu kreatif dan diskusi portofolio desainer muda Jakarta. Menyelenggarakan workshop rutin mingguan, live critique session, dan penjurian seni terbuka.',
        'instagram' => 'instagram.com/kromacreative',
        'website'   => 'https://kromacollective.id',
        'logo'      => !empty($user->logo ?? null) ? asset('storage/' . $user->logo) : null,
    ];

    $daftarBank = [
        'BCA (Bank Central Asia) - Virtual Account / Rekening',
        'BNI - Virtual Account / Rekening',
        'BRI - Virtual Account / Rekening',
        'Mandiri - Virtual Account / Rekening',
    ];

    $kata = array_values(array_filter(explode(' ', $profil['komunitas'])));
    $inisial = mb_strtoupper(mb_substr($kata[0] ?? 'F', 0, 1) . mb_substr($kata[1] ?? '', 0, 1));

    $urlAkun = Route::has('penyelenggara.akun') ? route('penyelenggara.akun') : '#';
    $urlSimpan = Route::has('penyelenggara.akun.update') ? route('penyelenggara.akun.update') : '#';

    $ic = [
        'user' => 'M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.118a7.5 7.5 0 0115 0',
        'keluar' => 'M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75',
        'telepon' => 'M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z',
        'pin' => 'M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z',
        'email' => 'M3 8l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z',
        'bank' => 'M3 10h18M5 10v8M9 10v8M15 10v8M19 10v8M3 20h18M12 3L3 8h18l-9-5z',
        'salin' => 'M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z',
        'chevron' => 'M19 9l-7 7-7-7',
        'kamera' => 'M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z M15 13a3 3 0 11-6 0 3 3 0 016 0z',
        'gembok' => 'M16 11V7a4 4 0 00-8 0v4m-2 0h12a1 1 0 011 1v7a1 1 0 01-1 1H6a1 1 0 01-1-1v-7a1 1 0 011-1z',
        'instagram' => 'M7 2h10a5 5 0 015 5v10a5 5 0 01-5 5H7a5 5 0 01-5-5V7a5 5 0 015-5zm5 5a5 5 0 100 10 5 5 0 000-10zm5.5-1.5a1 1 0 11-2 0 1 1 0 012 0z',
        'globe' => 'M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9',
        'info' => 'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
    ];
    $ikon = fn ($n, $c = 'h-4 w-4') => '<svg class="' . $c . '" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="' . $ic[$n] . '"/></svg>';

    // Kelas bersama (padding kiri/kanan ditambah per input supaya tidak bentrok)
    $dasar = 'w-full rounded-xl border border-[#FBD5DD] py-2.5 text-xs font-semibold text-[#4A0510] outline-none transition placeholder:font-normal placeholder:text-[#E58BA0] focus:border-[#75000F]';
    $merah = $dasar . ' bg-[#FFF0F1] focus:bg-white';
    $putih = $dasar . ' bg-white';
    $label = 'text-[11px] font-bold text-[#4A0510]';
    $ikonInput = 'pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-[#75000F]';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Profil Penyelenggara - FOMO</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-[#FFE9EB] font-['Plus_Jakarta_Sans'] text-[#4A0510] antialiased">

    @include('penyelenggara.navbar-penyelenggara', ['menuAktif' => 'profil'])

    <main class="mx-auto w-full max-w-[1280px] flex-1 px-4 py-6 sm:px-8 lg:px-12">

        {{-- KARTU JUDUL --}}
        <section class="rounded-3xl bg-[#FFFFFF] px-6 py-7 sm:px-9 sm:py-9">
            <h1 class="text-3xl font-extrabold text-[#75000F] sm:text-[34px]">Profil Penyelenggara</h1>
            <p class="mt-2 max-w-xl text-xs leading-relaxed text-[#9B2C4A]">
                Kelola informasi identitas organisasi/komunitas, penanggung jawab, kontak resmi, dan rekening pencairan dana secara terintegrasi.
            </p>
        </section>

        <div class="mt-5 grid gap-5 lg:grid-cols-[240px_minmax(0,1fr)] lg:items-start">

            {{-- SIDEBAR --}}
            <aside class="rounded-2xl bg-white p-4 shadow-sm lg:sticky lg:top-6">
                <p class="px-2 text-[9px] font-bold tracking-widest text-[#9B2C4A]">MENU NAVIGASI</p>
                <nav class="mt-3 space-y-1">
                    <a href="{{ $urlAkun }}" class="flex items-center gap-2.5 rounded-xl bg-[#FFE4E6] px-3 py-2.5 text-xs font-bold text-[#75000F]">
                        {!! $ikon('user') !!} Profil
                    </a>
                    {{-- Pop-up konfirmasi keluar ada di navbar-penyelenggara (dipicu atribut data-keluar) --}}
                    <button type="button" data-keluar
                            class="flex w-full items-center gap-2.5 rounded-xl px-3 py-2.5 text-left text-xs font-bold text-[#75000F] transition hover:bg-[#FFF0F1]">
                        {!! $ikon('keluar') !!} Keluar
                    </button>
                </nav>
            </aside>

            {{-- FORM --}}
            <section class="rounded-2xl bg-white p-5 shadow-sm sm:p-7">

                @if (session('sukses'))
                    <p class="mb-5 rounded-xl bg-[#E8F7EE] px-4 py-3 text-xs font-semibold text-[#1E7A4C]">{{ session('sukses') }}</p>
                @endif
                @if ($errors->any())
                    <p class="mb-5 rounded-xl bg-[#FFE4E6] px-4 py-3 text-xs font-semibold text-[#B3261E]">{{ $errors->first() }}</p>
                @endif

                <form action="{{ $urlSimpan }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    <div>
                        <h2 class="text-lg font-extrabold">Informasi Penyelenggara &amp; Legalitas</h2>
                        <p class="mt-1 text-[11px] text-[#9B2C4A]">Data ini terhubung langsung dengan halaman publik event dan sistem pencairan dana tiket FOMO.</p>
                    </div>

                    {{-- LOGO --}}
                    <div>
                        <p class="text-[11px] font-bold text-[#70020F]">Logo Komunitas / Brand Organisasi</p>
                        <div class="mt-3 flex items-center gap-4">
                            <div class="relative h-20 w-20 shrink-0">
                                <div class="flex h-20 w-20 items-center justify-center overflow-hidden rounded-full border border-[#FBD5DD] bg-[#FFF0F1] text-xl font-extrabold text-[#75000F]">
                                    <img id="logoPreview" src="{{ $profil['logo'] }}" alt="Logo komunitas"
                                         class="h-full w-full object-cover {{ $profil['logo'] ? '' : 'hidden' }}">
                                    <span id="logoInisial" class="{{ $profil['logo'] ? 'hidden' : '' }}">{{ $inisial }}</span>
                                </div>
                                <button type="button" aria-label="Ubah logo"
                                        class="js-ubah-logo absolute -bottom-0.5 -right-0.5 flex h-6 w-6 items-center justify-center rounded-full border-2 border-white bg-[#75000F] text-white">
                                    {!! $ikon('kamera', 'h-3 w-3') !!}
                                </button>
                            </div>

                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <button type="button" class="js-ubah-logo rounded-full border border-[#75000F] bg-[#FFF0F1] px-4 py-1.5 text-[11px] font-semibold text-[#75000F] transition hover:bg-[#FFE4E6]">Ganti Logo / Foto</button>
                                    <button type="button" id="hapusLogo" class="px-2 py-1.5 text-[11px] font-semibold text-[#9B2C4A] transition hover:text-[#75000F]">Hapus Foto</button>
                                </div>
                                <p class="mt-2 max-w-xs text-[10px] leading-relaxed text-[#9B2C4A]">Format disarankan: JPG, PNG, atau SVG (Maks. 5MB). Resolusi ideal 400×400px.</p>
                            </div>
                        </div>
                        <input type="file" name="logo" id="inputLogo" accept="image/png,image/jpeg,image/svg+xml" class="hidden">
                        <input type="hidden" name="hapus_logo" id="hapusLogoFlag" value="0">
                    </div>

                    {{-- NAMA PENYELENGGARA --}}
                    <div>
                        <label for="komunitas" class="{{ $label }}">Nama Penyelenggara (Komunitas / Perusahaan / Lembaga) <span class="text-[#B3261E]">*</span></label>
                        <div class="relative mt-1.5">
                            <span class="{{ $ikonInput }}">
                                <svg class="block h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <path d="M12 12.75c1.63 0 3.07.39 4.24.9 1.08.48 1.76 1.56 1.76 2.73V18H6v-1.61c0-1.18.68-2.26 1.76-2.73 1.17-.52 2.61-.91 4.24-.91zM4 13c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm1.13 1.1c-.37-.06-.74-.1-1.13-.1-.99 0-1.93.21-2.78.58C.48 14.9 0 15.62 0 16.43V18h4.5v-1.61c0-.83.23-1.61.63-2.29zM20 13c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm4 3.43c0-.81-.48-1.53-1.22-1.85-.85-.37-1.79-.58-2.78-.58-.39 0-.76.04-1.13.1.4.68.63 1.46.63 2.29V18H24v-1.57zM12 6c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3z"/>
                                </svg>
                            </span>
                            <input id="komunitas" name="nama_penyelenggara" type="text" value="{{ old('nama_penyelenggara', $profil['komunitas']) }}"
                                   class="{{ $merah }} pl-10 pr-3.5">
                        </div>
                        <p class="mt-1 text-[10px] text-[#9B2C4A]">Nama ini yang akan ditampilkan pada halaman event dan dilihat oleh pengguna.</p>
                    </div>

                    {{-- PENANGGUNG JAWAB + WHATSAPP --}}
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <label for="pj" class="{{ $label }}">Nama Penanggung Jawab Utama <span class="text-[#B3261E]">*</span></label>
                                <span class="inline-flex shrink-0 items-center gap-1 text-[9px] font-semibold text-[#9B2C4A]">{!! $ikon('gembok', 'h-3 w-3') !!} Terhubung KTP</span>
                            </div>
                            <div class="relative mt-1.5">
                                <span class="{{ $ikonInput }}">{!! $ikon('user') !!}</span>
                                <input id="pj" name="penanggung_jawab" type="text" value="{{ old('penanggung_jawab', $nama) }}"
                                       class="{{ $merah }} pl-10 pr-16">
                                <span class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 rounded-md bg-[#FFE4E6] px-2 py-0.5 text-[9px] font-bold text-[#75000F]">KTP Sah</span>
                            </div>
                        </div>

                        <div>
                            <label for="wa" class="{{ $label }}">Nomor WhatsApp Aktif <span class="text-[#B3261E]">*</span></label>
                            <div class="relative mt-1.5">
                                <span class="{{ $ikonInput }}">{!! $ikon('telepon') !!}</span>
                                <input id="wa" name="whatsapp" type="text" value="{{ old('whatsapp', $profil['whatsapp']) }}"
                                       class="{{ $merah }} pl-10 pr-3.5">
                            </div>
                        </div>
                    </div>

                    {{-- ALAMAT + EMAIL --}}
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="alamat" class="{{ $label }}">Alamat / Domisili Utama <span class="text-[#B3261E]">*</span></label>
                            <div class="relative mt-1.5">
                                <span class="{{ $ikonInput }}">{!! $ikon('pin') !!}</span>
                                <input id="alamat" name="alamat" type="text" value="{{ old('alamat', $profil['alamat']) }}"
                                       class="{{ $merah }} pl-10 pr-3.5">
                            </div>
                        </div>

                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <label for="email" class="{{ $label }}">Email Resmi Penyelenggara <span class="text-[#B3261E]">*</span></label>
                                <span class="shrink-0 text-[9px] font-bold text-[#1E7A4C]">✓ Terverifikasi</span>
                            </div>
                            <div class="relative mt-1.5">
                                <span class="{{ $ikonInput }}">{!! $ikon('email') !!}</span>
                                <input id="email" name="email" type="email" value="{{ $profil['email'] }}" readonly
                                       class="{{ $merah }} cursor-not-allowed pl-10 pr-3.5">
                            </div>
                        </div>
                    </div>

                    {{-- REKENING --}}
                    <div class="rounded-2xl border border-[#FBD5DD] bg-[#FFF0F1] p-4 sm:p-5">
                        <h3 class="flex items-center gap-2 text-sm font-bold text-[#75000F]">
                            {!! $ikon('bank') !!} Nomor Virtual Account / Rekening Penyaluran Dana
                        </h3>
                        <p class="mt-1 text-[11px] leading-relaxed text-[#9B2C4A]">
                            Rekening penerima hasil penjualan tiket event. Harus sesuai dengan nama penanggung jawab utama dan KTP yang tercantum.
                        </p>

                        <div class="mt-4 grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="bank" class="text-[9px] font-bold tracking-widest text-[#9B2C4A]">BANK / PENYEDIA VA TERDAFTAR</label>
                                <div class="relative mt-1.5">
                                    <select id="bank" name="bank" class="{{ $putih }} appearance-none pl-3.5 pr-9">
                                        @foreach ($daftarBank as $b)
                                            <option value="{{ $b }}" @selected(old('bank', $profil['bank']) === $b)>{{ $b }}</option>
                                        @endforeach
                                    </select>
                                    <span class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-[#75000F]">{!! $ikon('chevron', 'h-3.5 w-3.5') !!}</span>
                                </div>
                            </div>

                            <div>
                                <label for="va" class="text-[9px] font-bold tracking-widest text-[#9B2C4A]">NOMOR REKENING / ESCROW VA</label>
                                <div class="relative mt-1.5">
                                    <input id="va" name="nomor_rekening" type="text" inputmode="numeric" value="{{ old('nomor_rekening', $profil['va']) }}"
                                           class="{{ $putih }} pl-3.5 pr-10">
                                    <button type="button" id="salinVa" aria-label="Salin nomor"
                                            class="absolute right-3 top-1/2 -translate-y-1/2 text-[#75000F] transition hover:opacity-70">{!! $ikon('salin', 'h-3.5 w-3.5') !!}</button>
                                </div>
                                <p id="pesanSalin" class="mt-1 hidden text-[10px] font-semibold text-[#1E7A4C]">Nomor tersalin ✓</p>
                            </div>
                        </div>

                        <div class="mt-4 flex flex-wrap items-center justify-between gap-2 rounded-xl bg-[#FFFFFF] px-3.5 py-2.5">
                            <div class="flex items-center gap-2.5">
                                <span class="text-[#75000F]">{!! $ikon('user', 'h-4 w-4') !!}</span>
                                <p class="text-[10px] leading-tight text-[#9B2C4A]">
                                    Nama Pemilik Rekening Tercatat
                                    <b class="block text-[11px] text-[#4A0510]">{{ mb_strtoupper($nama) }}</b>
                                </p>
                            </div>
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-white px-2.5 py-1 text-[9px] font-bold text-[#75000F]">
                                <span class="h-1.5 w-1.5 rounded-full bg-[#75000F]"></span> AUTO-SYNC SESUAI KTP
                            </span>
                        </div>
                    </div>

                    {{-- PROFIL PUBLIK --}}
                    <div>
                        <h3 class="text-sm font-bold text-[#75000F]">Profil Publik &amp; Tautan Eksternal</h3>
                        <p class="mt-0.5 text-[11px] text-[#9B2C4A]">Informasi ini memperkuat kepercayaan pada Anda di mata calon audiens FOMO.</p>

                        <div class="mt-4">
                            <div class="flex items-center justify-between">
                                <label for="bio" class="{{ $label }}">Bio Singkat Komunitas</label>
                                <span id="hitungBio" class="text-[10px] font-semibold text-[#9B2C4A]">0 / 200 Karakter</span>
                            </div>
                            <textarea id="bio" name="bio" rows="3" maxlength="200"
                                      class="{{ $merah }} mt-1.5 px-3.5 leading-relaxed">{{ old('bio', $profil['bio']) }}</textarea>
                        </div>

                        <div class="mt-4 grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="instagram" class="{{ $label }}">Tautan Instagram / Portofolio</label>
                                <div class="relative mt-1.5">
                                    <span class="{{ $ikonInput }}">{!! $ikon('instagram') !!}</span>
                                    <input id="instagram" name="instagram" type="text" value="{{ old('instagram', $profil['instagram']) }}"
                                           class="{{ $merah }} pl-10 pr-3.5">
                                </div>
                            </div>
                            <div>
                                <label for="website" class="{{ $label }}">Website Resmi / Katalog</label>
                                <div class="relative mt-1.5">
                                    <span class="{{ $ikonInput }}">{!! $ikon('globe') !!}</span>
                                    <input id="website" name="website" type="text" value="{{ old('website', $profil['website']) }}"
                                           class="{{ $merah }} pl-10 pr-3.5">
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- PERINGATAN --}}
                    <div class="flex gap-2.5 rounded-xl border border-[#FBD5DD] bg-[#FFF0F1] p-3.5 text-[11px] leading-relaxed text-[#9B2C4A]">
                        <span class="mt-0.5 shrink-0 text-[#75000F]">{!! $ikon('info', 'h-4 w-4') !!}</span>
                        <p>
                            Perubahan pada nama, nomor rekening, atau data penanggung jawab memerlukan proses verifikasi ulang otomatis dalam waktu maks.
                            <b class="text-[#4A0510]">1×24 jam kerja</b> oleh tim keamanan FOMO demi melindungi dana konsumen.
                        </p>
                    </div>

                    {{-- TOMBOL --}}
                    <div class="flex items-center justify-end gap-4">
                        <a href="{{ route('penyelenggara.dashboard') }}" class="text-xs font-bold text-[#75000F] hover:underline">Batal</a>
                        <button type="submit"
                                class="rounded-full bg-[#75000F] px-7 py-3 text-xs font-bold text-white transition hover:bg-[#5E000C]">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </section>
        </div>
    </main>

    {{-- FOOTER --}}
    <footer class="mt-8 bg-[#75000F] text-white">
        <div class="mx-auto flex w-full max-w-[1280px] flex-col gap-6 px-4 pt-10 sm:flex-row sm:justify-between sm:px-8 lg:px-12">
            <div>
                <img src="{{ asset('images/logo-fomo.png') }}" alt="FOMO" class="h-6 w-auto brightness-0 invert">
                <p class="mt-2 text-[10px] text-[#FBD5DD]">Platform Event Komunitas</p>
            </div>
            <ul class="flex flex-wrap gap-x-8 gap-y-2 text-[11px] text-[#FBD5DD]">
                <li><a href="#" class="hover:text-white">Bantuan</a></li>
                <li><a href="#" class="hover:text-white">Syarat &amp; Ketentuan</a></li>
                <li><a href="#" class="hover:text-white">Kebijakan Privasi</a></li>
            </ul>
        </div>
        <div class="mx-auto flex w-full max-w-[1280px] flex-col gap-1 px-4 py-8 text-[10px] text-[#FBD5DD] sm:flex-row sm:justify-between sm:px-8 lg:px-12">
            <p>© 2025 FOMO. Hak Cipta Dilindungi Undang-Undang.</p>
            <p>Dirancang untuk Pengelola &amp; Komunitas Event</p>
        </div>
    </footer>

    <script>
        // Logo: ganti, preview, hapus
        const inputLogo = document.getElementById('inputLogo');
        const logoPreview = document.getElementById('logoPreview');
        const logoInisial = document.getElementById('logoInisial');
        const hapusFlag = document.getElementById('hapusLogoFlag');

        document.querySelectorAll('.js-ubah-logo').forEach(b => b.addEventListener('click', () => inputLogo.click()));

        inputLogo.addEventListener('change', () => {
            const f = inputLogo.files[0];
            if (!f) return;
            if (f.size > 5 * 1024 * 1024) {
                alert('Ukuran file maksimal 5MB.');
                inputLogo.value = '';
                return;
            }
            logoPreview.src = URL.createObjectURL(f);
            logoPreview.classList.remove('hidden');
            logoInisial.classList.add('hidden');
            hapusFlag.value = '0';
        });

        document.getElementById('hapusLogo').addEventListener('click', () => {
            inputLogo.value = '';
            logoPreview.removeAttribute('src');
            logoPreview.classList.add('hidden');
            logoInisial.classList.remove('hidden');
            hapusFlag.value = '1';
        });

        // Counter bio
        const bio = document.getElementById('bio');
        const hitungBio = document.getElementById('hitungBio');
        const hitung = () => hitungBio.textContent = bio.value.length + ' / 200 Karakter';
        bio.addEventListener('input', hitung);
        hitung();

        // Salin nomor VA
        document.getElementById('salinVa').addEventListener('click', async () => {
            const pesan = document.getElementById('pesanSalin');
            try {
                await navigator.clipboard.writeText(document.getElementById('va').value);
                pesan.classList.remove('hidden');
                setTimeout(() => pesan.classList.add('hidden'), 1500);
            } catch (e) {}
        });
    </script>
</body>
</html>