@php
    $user = auth()->user();
    $organizer = $user->organizerProfile;

    $profil = [
        'komunitas' => $organizer->organization_name ?? $user->name,
        'pj'        => $organizer->pic_name ?? $user->name,
        'whatsapp'  => $organizer->whatsapp ?? '',
        'alamat'    => $organizer->address ?? '',
        'email'     => $user->email,
        'bank'      => $organizer->bank_type ?? 'BCA - Virtual Account / Rekening',
        'va'        => $organizer->bank_account ?? '',
        'logo'      => $user?->avatar_url,
        'bio'       => $organizer->bio ?? '',
        'instagram' => $organizer->instagram ?? '',
        'website'   => $organizer->website ?? '',
    ];

    $verifStatus = $organizer->verification_status ?? 'pending';
    $isVerified  = $verifStatus === 'terverifikasi';

    $daftarBank = [
        'BCA - Virtual Account / Rekening',
        'Mandiri - Virtual Account / Rekening',
        'BNI - Virtual Account / Rekening',
        'BRI - Virtual Account / Rekening',
        'BSI - Virtual Account / Rekening',
        'CIMB Niaga - Virtual Account / Rekening',
        'PermataBank - Virtual Account / Rekening',
        'Bank Danamon - Virtual Account / Rekening',
        'BTN - Virtual Account / Rekening',
        'SeaBank - Rekening',
        'Bank Jago - Rekening',
        'OCBC NISP - Virtual Account / Rekening',
        'Maybank - Virtual Account / Rekening',
        'Bank Mega - Virtual Account / Rekening',
    ];
    if ($profil['bank'] && !in_array($profil['bank'], $daftarBank, true)) {
        array_unshift($daftarBank, $profil['bank']);
    }

    // Logika Inisial disamakan dengan Navbar (pakai nama komunitas)
    $kata = array_values(array_filter(explode(' ', $profil['komunitas'])));
    if (count($kata) >= 2) {
        $inisial = mb_strtoupper(mb_substr($kata[0], 0, 1) . mb_substr($kata[1], 0, 1));
    } else {
        $inisial = mb_strtoupper(mb_substr($profil['komunitas'], 0, 2));
    }

    $urlAkun   = Route::has('penyelenggara.akun') ? route('penyelenggara.akun') : '#';
    $urlSimpan = Route::has('penyelenggara.akun.update') ? route('penyelenggara.akun.update') : '#';

    $ic = [
        'user'      => 'M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.118a7.5 7.5 0 0115 0',
        'keluar'    => 'M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75',
        'telepon'   => 'M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z',
        'pin'       => 'M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z',
        'email'     => 'M3 8l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z',
        'bank'      => 'M3 10h18M5 10v8M9 10v8M15 10v8M19 10v8M3 20h18M12 3L3 8h18l-9-5z',
        'salin'     => 'M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z',
        'chevron'   => 'M19 9l-7 7-7-7',
        'kamera'    => 'M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z M15 13a3 3 0 11-6 0 3 3 0 016 0z',
        'gembok'    => 'M16 11V7a4 4 0 00-8 0v4m-2 0h12a1 1 0 011 1v7a1 1 0 01-1 1H6a1 1 0 01-1-1v-7a1 1 0 011-1z',
        'instagram' => 'M7 2h10a5 5 0 015 5v10a5 5 0 01-5 5H7a5 5 0 01-5-5V7a5 5 0 015-5zm5 5a5 5 0 100 10 5 5 0 000-10zm5.5-1.5a1 1 0 11-2 0 1 1 0 012 0z',
        'globe'     => 'M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9',
        'info'      => 'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
        'cek'       => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
    ];
    $ikon = fn ($n, $c = 'h-4 w-4') => '<svg class="' . $c . '" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="' . $ic[$n] . '"/></svg>';

    $dasar     = 'w-full min-w-0 rounded-xl border border-[#EBC7D0] bg-white py-2.5 text-sm font-medium text-[#3B0A12] outline-none transition placeholder:font-normal placeholder:text-[#A58A91] focus:border-[#75000F] focus:ring-2 focus:ring-[#75000F]/10';
    $merah     = $dasar;
    $putih     = $dasar;
    $label     = 'block text-xs font-bold text-[#4A0510]';
    $ikonInput = 'pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-[#9B2C4A]';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.favicon')
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Profil Penyelenggara - FOMO</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@25.3.1/build/css/intlTelInput.css">
    <style>
        .wa-field .iti { width: 100%; }
        .wa-field .iti__selected-country { border-radius: 12px 0 0 12px; color: #75000F; }
        .wa-field .iti__dropdown-content { color: #3B0A12; font-size: 12px; }
        .wa-field .iti__search-input { color: #3B0A12; }
        .iti--container { font-family: 'Plus Jakarta Sans', sans-serif; color: #3B0A12; z-index: 100; }

        /* Tata letak konsisten dengan dashboard-penyelenggara */
        .host-card {
            background: #FFFFFF;
            border: 1px solid #EBC7D0;
            border-radius: 20px;
            box-shadow: 0 6px 20px rgba(117, 0, 15, .045);
        }
        .host-primary-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 24px;
            border-radius: 999px;
            background: #75000F;
            color: #FFFFFF;
            font-size: 12px;
            font-weight: 700;
            box-shadow: 0 8px 18px rgba(117, 0, 15, .18);
            transition: background-color .2s ease, transform .15s ease, box-shadow .2s ease;
        }
        .host-primary-button:hover {
            background: #52000A;
            transform: translateY(-1px);
            box-shadow: 0 10px 22px rgba(117, 0, 15, .24);
        }
        .host-outline-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 10px 20px;
            border-radius: 999px;
            background: #FFFFFF;
            border: 1px solid #EBC7D0;
            font-size: 12px;
            font-weight: 700;
            color: #75000F;
            transition: background-color .2s ease, border-color .2s ease, transform .15s ease;
        }
        .host-outline-pill:hover {
            background: #FFF0F2;
            border-color: #75000F;
            transform: translateY(-1px);
        }
    </style>
</head>
<body class="flex min-h-screen flex-col bg-[#FFF5F5] font-['Plus_Jakarta_Sans'] text-[#4A0510] antialiased">

    @include('penyelenggara.navbar-penyelenggara', ['menuAktif' => 'profil'])

    <main class="mx-auto w-full max-w-[1440px] flex-1 px-4 py-6 sm:px-8 sm:py-8 lg:px-12">

        {{-- KARTU HEADER PROFIL --}}
        <section class="host-card flex flex-wrap items-center justify-between gap-4 px-6 py-6 sm:px-8">
            <div>
                <h1 class="text-xl font-extrabold leading-tight tracking-tight text-[#75000F] sm:text-2xl">Profil Penyelenggara</h1>
                <p class="mt-1.5 max-w-2xl text-xs leading-relaxed text-[#79545C] sm:text-sm">
                    Kelola informasi identitas organisasi/komunitas, penanggung jawab, kontak resmi, dan rekening pencairan dana secara terintegrasi.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                @if ($isVerified)
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-[#A7F3D0] bg-[#ECFDF5] px-3.5 py-1.5 text-xs font-bold text-[#047857]">
                        {!! $ikon('cek', 'h-4 w-4') !!} Akun Terverifikasi
                    </span>
                @elseif (in_array($verifStatus, ['ditolak', 'belum'], true))
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-[#FECACA] bg-[#FEF2F2] px-3.5 py-1.5 text-xs font-bold text-[#B91C1C]">
                        Verifikasi Ditolak
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-[#FDE68A] bg-[#FFFBEB] px-3.5 py-1.5 text-xs font-bold text-[#B45309]">
                        Menunggu Verifikasi Admin
                    </span>
                @endif
            </div>
        </section>

        {{-- FORM PROFIL --}}
        <section class="host-card mt-6 min-w-0 p-6 sm:p-8">

                @if (session('sukses'))
                    <p class="mb-5 rounded-xl border border-[#A7F3D0] bg-[#ECFDF5] px-4 py-3 text-xs font-semibold text-[#047857]">{{ session('sukses') }}</p>
                @endif
                @if ($errors->any())
                    <p class="mb-5 rounded-xl border border-[#FECACA] bg-[#FEF2F2] px-4 py-3 text-xs font-semibold text-[#B91C1C]">{{ $errors->first() }}</p>
                @endif

                <form action="{{ $urlSimpan }}" method="POST" enctype="multipart/form-data" class="space-y-7">
                    @csrf

                    <div class="border-b border-[#F3E4E8] pb-4">
                        <h2 class="text-lg font-extrabold text-[#75000F] sm:text-xl">Informasi Penyelenggara &amp; Legalitas</h2>
                        <p class="mt-1 text-xs text-[#79545C]">Data ini terhubung langsung dengan halaman publik event dan sistem pencairan dana tiket FOMO.</p>
                    </div>

                    {{-- LOGO --}}
                    <div>
                        <p class="{{ $label }}">Logo Komunitas / Brand Organisasi</p>
                        <div class="mt-3 flex flex-wrap items-center gap-5">
                            <div class="relative h-20 w-20 shrink-0">
                                <div class="flex h-20 w-20 items-center justify-center overflow-hidden rounded-full border border-[#EBC7D0] bg-[#FFF0F2] text-xl font-extrabold text-[#75000F]">
                                    @if ($profil['logo'])
                                        <img id="logoPreview" src="{{ $profil['logo'] }}" alt="Logo komunitas" class="h-full w-full object-cover">
                                        <span id="logoInisial" class="hidden">{{ $inisial }}</span>
                                    @else
                                        <img id="logoPreview" src="" alt="Logo komunitas" class="hidden h-full w-full object-cover">
                                        <span id="logoInisial">{{ $inisial }}</span>
                                    @endif
                                </div>
                                <button type="button" aria-label="Ubah logo"
                                        class="js-ubah-logo absolute -bottom-0.5 -right-0.5 flex h-7 w-7 items-center justify-center rounded-full border-2 border-white bg-[#75000F] text-white shadow-sm transition hover:bg-[#52000A]">
                                    {!! $ikon('kamera', 'h-3.5 w-3.5') !!}
                                </button>
                            </div>

                            <div>
                                <div class="flex flex-wrap items-center gap-2.5">
                                    <button type="button" class="js-ubah-logo host-outline-pill py-1.5 px-4 text-[11px]">Ganti Logo / Foto</button>
                                    <button type="button" id="hapusLogo" class="px-2 py-1.5 text-[11px] font-semibold text-[#79545C] transition hover:text-[#B91C1C]">Hapus Foto</button>
                                </div>
                                <p class="mt-2 max-w-sm text-xs leading-relaxed text-[#79545C]">Format disarankan: JPG, PNG, atau SVG (Maks. 5MB). Resolusi ideal 400×400px.</p>
                            </div>
                        </div>
                        <input type="file" name="logo" id="inputLogo" accept="image/png,image/jpeg,image/svg+xml" class="hidden">
                        <input type="hidden" name="hapus_logo" id="hapusLogoFlag" value="0">
                    </div>

                    {{-- NAMA PENYELENGGARA --}}
                    <div>
                        <label for="komunitas" class="{{ $label }}">Nama Penyelenggara (Komunitas / Perusahaan / Lembaga) <span class="text-[#B3261E]">*</span></label>
                        <div class="relative mt-1.5">
                            <span class="{{ $ikonInput }}">{!! $ikon('user', 'h-4 w-4') !!}</span>
                            <input id="komunitas" name="nama_penyelenggara" type="text" value="{{ old('nama_penyelenggara', $profil['komunitas']) }}"
                                   class="{{ $merah }} pl-10 pr-3.5">
                        </div>
                        <p class="mt-1.5 text-xs text-[#79545C]">Nama ini yang akan ditampilkan pada halaman event dan dilihat oleh pengguna.</p>
                    </div>

                    {{-- PENANGGUNG JAWAB + WHATSAPP --}}
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <label for="pj" class="{{ $label }}">Nama Penanggung Jawab Utama <span class="text-[#B3261E]">*</span></label>
                                <span class="inline-flex shrink-0 items-center gap-1 text-[10px] font-semibold text-[#79545C]">{!! $ikon('gembok', 'h-3 w-3') !!} Terhubung KTP</span>
                            </div>
                            <div class="relative mt-1.5">
                                <span class="{{ $ikonInput }}">{!! $ikon('user') !!}</span>
                                <input id="pj" name="penanggung_jawab" type="text" value="{{ old('penanggung_jawab', $profil['pj']) }}"
                                       class="{{ $merah }} pl-10 pr-24">
                                <span class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 rounded-full bg-[#FFF0F2] border border-[#EBC7D0] px-2.5 py-0.5 text-[10px] font-bold text-[#75000F]">KTP Sah</span>
                            </div>
                        </div>

                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <label for="wa" class="{{ $label }}">Nomor WhatsApp Aktif <span class="text-[#B3261E]">*</span></label>
                            </div>
                            <div class="relative mt-1.5 min-w-0 wa-field">
                                <input id="wa" name="whatsapp" type="tel" inputmode="tel" autocomplete="tel"
                                       required value="{{ old('whatsapp', $profil['whatsapp']) }}"
                                       class="{{ $merah }} px-3.5" aria-describedby="waHelp waError">
                            </div>
                            <p id="waHelp" class="mt-1 text-[11px] text-[#79545C]">Pilih kode negara, lalu masukkan nomor WhatsApp.</p>
                            <p id="waError" role="alert" class="mt-1 hidden text-[11px] text-[#B3261E]"></p>
                        </div>
                    </div>

                    {{-- ALAMAT + EMAIL --}}
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <label for="alamat" class="{{ $label }}">Alamat / Domisili Utama <span class="text-[#B3261E]">*</span></label>
                            </div>
                            <div class="relative mt-1.5">
                                <span class="{{ $ikonInput }}">{!! $ikon('pin') !!}</span>
                                <input id="alamat" name="alamat" type="text" value="{{ old('alamat', $profil['alamat']) }}"
                                       class="{{ $merah }} pl-10 pr-3.5">
                            </div>
                        </div>

                        <div>
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <label for="email" class="{{ $label }}">Email Resmi Penyelenggara <span class="text-[#B3261E]">*</span></label>
                                <span class="shrink-0 text-[10px] font-bold text-[#047857]">✓ Terverifikasi</span>
                            </div>
                            <div class="relative mt-1.5">
                                <span class="{{ $ikonInput }}">{!! $ikon('email') !!}</span>
                                <input id="email" name="email" type="email" value="{{ $profil['email'] }}" readonly
                                       class="{{ $merah }} cursor-not-allowed bg-[#FAF9FA] pl-10 pr-3.5 text-[#79545C]">
                            </div>
                        </div>
                    </div>

                    {{-- REKENING --}}
                    <div class="rounded-2xl border border-[#EBC7D0] bg-[#FFF8F8] p-5 sm:p-6">
                        <h3 class="flex items-center gap-2 text-base font-extrabold text-[#75000F]">
                            {!! $ikon('bank') !!} Nomor Virtual Account / Rekening Penyaluran Dana
                        </h3>
                        <p class="mt-1 text-xs leading-relaxed text-[#79545C]">
                            Rekening penerima hasil penjualan tiket event. Harus sesuai dengan nama penanggung jawab utama dan KTP yang tercantum.
                        </p>

                        <div class="mt-4 grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="bank" class="text-[10px] font-bold tracking-wider text-[#79545C]">BANK / PENYEDIA VA TERDAFTAR</label>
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
                                <label for="va" class="text-[10px] font-bold tracking-wider text-[#79545C]">NOMOR REKENING / ESCROW VA</label>
                                <div class="relative mt-1.5">
                                    <input id="va" name="nomor_rekening" type="text" inputmode="numeric" value="{{ old('nomor_rekening', $profil['va']) }}"
                                           class="{{ $putih }} pl-3.5 pr-10 tabular-nums">
                                    <button type="button" id="salinVa" aria-label="Salin nomor"
                                            class="absolute right-3 top-1/2 -translate-y-1/2 text-[#75000F] transition hover:opacity-70">{!! $ikon('salin', 'h-4 w-4') !!}</button>
                                </div>
                                <p id="pesanSalin" class="mt-1 hidden text-[11px] font-semibold text-[#047857]">Nomor tersalin ✓</p>
                            </div>
                        </div>

                        <div class="mt-4 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-[#EBC7D0] bg-white px-4 py-3">
                            <div class="flex items-center gap-2.5">
                                <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-[#FFF0F2] text-[#75000F]">{!! $ikon('user', 'h-4 w-4') !!}</span>
                                <p class="text-[11px] leading-tight text-[#79545C]">
                                    Nama Pemilik Rekening Tercatat
                                    <b id="namaRekening" class="mt-0.5 block text-xs text-[#4A0510]">{{ mb_strtoupper(old('penanggung_jawab', $profil['pj'])) }}</b>
                                </p>
                            </div>
                            <span class="inline-flex items-center gap-1.5 rounded-full border border-[#A7F3D0] bg-[#ECFDF5] px-3 py-1 text-[10px] font-bold text-[#047857]">
                                <span class="h-1.5 w-1.5 rounded-full bg-[#047857]"></span> AUTO-SYNC SESUAI KTP
                            </span>
                        </div>
                    </div>

                    {{-- PROFIL PUBLIK --}}
                    <div class="border-t border-[#F3E4E8] pt-6">
                        <h3 class="text-base font-extrabold text-[#75000F]">Profil Publik &amp; Tautan Eksternal</h3>
                        <p class="mt-0.5 text-xs text-[#79545C]">Informasi ini memperkuat kepercayaan pada Anda di mata calon audiens FOMO.</p>

                        <div class="mt-4">
                            <div class="flex items-center justify-between">
                                <label for="bio" class="{{ $label }}">Bio Singkat Komunitas</label>
                                <span id="hitungBio" class="text-[11px] font-semibold text-[#79545C]">0 / 200 Karakter</span>
                            </div>
                            <textarea id="bio" name="bio" rows="3" maxlength="200"
                                      placeholder="Ceritakan singkat tentang komunitas atau kegiatan yang sering kalian adakan..."
                                      class="{{ $merah }} mt-1.5 px-3.5 leading-relaxed">{{ old('bio', $profil['bio']) }}</textarea>
                        </div>

                        <div class="mt-4 grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="instagram" class="{{ $label }}">Tautan Instagram / Portofolio</label>
                                <div class="relative mt-1.5">
                                    <span class="{{ $ikonInput }}">{!! $ikon('instagram') !!}</span>
                                    <input id="instagram" name="instagram" type="text" placeholder="https://instagram.com/komunitas"
                                           value="{{ old('instagram', $profil['instagram']) }}"
                                           class="{{ $merah }} pl-10 pr-3.5">
                                </div>
                            </div>
                            <div>
                                <label for="website" class="{{ $label }}">Website Resmi / Katalog</label>
                                <div class="relative mt-1.5">
                                    <span class="{{ $ikonInput }}">{!! $ikon('globe') !!}</span>
                                    <input id="website" name="website" type="text" placeholder="https://komunitas.id"
                                           value="{{ old('website', $profil['website']) }}"
                                           class="{{ $merah }} pl-10 pr-3.5">
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- PERINGATAN --}}
                    <div class="flex gap-3 rounded-xl border border-[#EBC7D0] bg-[#FFF8F8] p-4 text-xs leading-relaxed text-[#79545C]">
                        <span class="mt-0.5 shrink-0 text-[#75000F]">{!! $ikon('info', 'h-4 w-4') !!}</span>
                        <p>
                            Perubahan pada nama, nomor rekening, atau data penanggung jawab memerlukan proses verifikasi ulang otomatis dalam waktu maks.
                            <b class="text-[#4A0510]">1×24 jam kerja</b> oleh tim keamanan FOMO demi melindungi dana konsumen.
                        </p>
                    </div>

                    {{-- TOMBOL --}}
                    <div class="flex flex-wrap items-center justify-end gap-3 border-t border-[#F3E4E8] pt-5">
                        <a href="{{ route('penyelenggara.dashboard') }}" class="host-outline-pill">Batal</a>
                        <button type="submit" class="host-primary-button">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
        </section>
    </main>

    {{-- FOOTER --}}
    @include('penyelenggara.partials.footer-penyelenggara')

    <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@25.3.1/build/js/intlTelInput.min.js"></script>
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

        // Sinkronisasi langsung Nama Penanggung Jawab -> Nama Pemilik Rekening Tercatat
        const inputPj = document.getElementById('pj');
        const namaRekening = document.getElementById('namaRekening');
        if (inputPj && namaRekening) {
            inputPj.addEventListener('input', () => {
                const val = inputPj.value.trim();
                namaRekening.textContent = val ? val.toUpperCase() : '—';
            });
        }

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

        // WhatsApp internasional — nama field backend tetap whatsapp.
        (() => {
            const wa = document.getElementById('wa');
            const error = document.getElementById('waError');
            const form = wa.form;
            let ready = false;
            let iti;
            const showError = (message) => {
                error.textContent = message;
                error.classList.toggle('hidden', !message);
                wa.setAttribute('aria-invalid', message ? 'true' : 'false');
            };
            form.addEventListener('submit', (event) => {
                if (!ready || !iti) {
                    event.preventDefault();
                    showError('Validasi nomor belum tersedia. Periksa koneksi internet lalu muat ulang halaman.');
                    return;
                }
                const full = iti.getNumber();
                if (!iti.isValidNumber() || !/^\+[1-9]\d{1,14}$/.test(full)) {
                    event.preventDefault();
                    showError('Nomor WhatsApp tidak valid untuk negara yang dipilih.');
                    wa.focus();
                    return;
                }
                showError('');
            });
            form.addEventListener('formdata', (event) => {
                if (ready && iti) event.formData.set('whatsapp', iti.getNumber());
            });
            if (typeof window.intlTelInput !== 'function') {
                showError('Pemilih negara gagal dimuat. Muat ulang halaman.');
                return;
            }
            let stored = wa.value.trim().replace(/[^\d+]/g, '');
            if (/^0/.test(stored)) stored = '+62' + stored.slice(1);
            else if (/^62\d+/.test(stored)) stored = '+' + stored;
            else if (/^8\d+/.test(stored)) stored = '+62' + stored;
            wa.value = stored;
            iti = window.intlTelInput(wa, {
                initialCountry: 'id',
                separateDialCode: true,
                strictMode: true,
                formatAsYouType: false,
                formatOnDisplay: false,
                countrySearch: true,
                loadUtils: () => import('https://cdn.jsdelivr.net/npm/intl-tel-input@25.3.1/build/js/utils.js')
            });
            iti.promise.then(() => { ready = true; }).catch(() => {
                showError('Validasi nomor gagal dimuat. Muat ulang halaman.');
            });
            wa.addEventListener('input', () => showError(''));
            wa.addEventListener('countrychange', () => showError(''));
        })();
    </script>
</body>
</html>