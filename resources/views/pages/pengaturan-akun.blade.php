@php
    $user = $user ?? Auth::user();
    $nama = $user->name;
    $email = $user->email;
    $fotoUrl = $fotoUrl ?? $user?->avatar_url;

    $telepon = preg_replace('/\D/', '', (string) ($user->phone ?? ''));
    if (str_starts_with($telepon, '62')) {
        $telepon = substr($telepon, 2);
    } elseif (str_starts_with($telepon, '0')) {
        $telepon = substr($telepon, 1);
    }
    $kata = preg_split('/\s+/', trim($nama));
    $inisial = mb_strtoupper(
        count($kata) >= 2
            ? mb_substr($kata[0], 0, 1) . mb_substr(end($kata), 0, 1)
            : mb_substr($nama, 0, 2)
    );

    /* ================= IKON ================= */
    $ic = [
        'user'    => 'M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.118a7.5 7.5 0 0115 0',
        'keluar'  => 'M10 17l5-5-5-5m5 5H3m12-9h4a2 2 0 012 2v14a2 2 0 01-2 2h-4',
        'galeri'  => 'M3 4h18v16H3zM3 16l5-5 4 4 3-3 6 6M16 8h.01',
        'sampah'  => 'M3 6h18M8 6V3h8v3M5 6l1 15h12l1-15M10 10v7M14 10v7',
        'kamera'  => 'M4 6h4l2-3h4l2 3h4a2 2 0 012 2v11a2 2 0 01-2 2H4a2 2 0 01-2-2V8a2 2 0 012-2zM16 13a4 4 0 11-8 0 4 4 0 018 0z',
        'lock'    => 'M5 11h14v10H5zM8 11V7a4 4 0 018 0v4M12 15v2',
        'eye'     => 'M2 12s4-7 10-7 10 7 10 7-4 7-10 7-10-7-10-7zM15 12a3 3 0 11-6 0 3 3 0 016 0z',
        'eye-off' => 'M3 3l18 18M10.5 10.5a2 2 0 002.8 2.8M9 5.5A11 11 0 0112 5c6 0 10 7 10 7a16 16 0 01-3 3.8M6 6.5C3.5 8.5 2 12 2 12s4 7 10 7a10 10 0 004-.8',
        'check'   => 'M5 13l4 4L19 7',
        'close'   => 'M6 6l12 12M18 6L6 18',
        'chevron' => 'M9 18l6-6-6-6',
        'info'    => 'M12 3a9 9 0 100 18 9 9 0 000-18zM12 11v5M12 8h.01',
    ];

    $ikon = fn ($n, $kelas = 'h-4 w-4') =>
        '<svg class="'.$kelas.'" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">'
        . '<path stroke-linecap="round" stroke-linejoin="round" d="'.$ic[$n].'"/></svg>';

    /* ================= CLASS & KOMPONEN KECIL ================= */
    $kelasInput = 'w-full min-w-0 rounded-xl border border-[#EBC7D0] bg-[#FFF5F5] px-4 py-3 text-sm text-[#4A0510] outline-none transition-colors placeholder:text-[#B77A8B] focus:border-[#75000F] focus:ring-2 focus:ring-[#75000F]/10';
    $kelasLabel = 'mb-2 block text-xs font-bold text-[#75000F]';

    // Judul section (ikon + judul + subjudul)
    $kepala = fn ($i, $judul, $sub) =>
        '<div class="mb-5 flex items-center gap-3">'
        . '<span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#FFF0F2] text-[#75000F]">'.$ikon($i, 'h-5 w-5').'</span>'
        . '<div><h3 class="text-sm font-extrabold text-[#75000F]">'.e($judul).'</h3>'
        . '<p class="mt-1 text-[10px] text-[#9B2C4A] md:text-xs">'.e($sub).'</p></div></div>';

    $fieldSandi = [
        ['id' => 'password', 'label' => 'Kata Sandi Baru', 'opsional' => true,
         'placeholder' => 'Minimal 8 karakter', 'min' => 8],
        ['id' => 'password_confirmation', 'label' => 'Konfirmasi Kata Sandi', 'opsional' => false,
         'placeholder' => 'Ulangi kata sandi baru', 'min' => null],
    ];

    $aksiFoto = [
        ['id' => 'btnPilihGaleri', 'ikon' => 'galeri', 'judul' => 'Unggah Foto Baru',
         'sub' => 'Pilih gambar dari perangkatmu.',
         'btn' => 'border-[#F1DFE3] hover:bg-[#FFF5F5]',
         'box' => 'bg-[#FFF0F2] text-[#75000F]', 'teks' => 'text-[#75000F]'],
        ['id' => 'btnHapusFoto', 'ikon' => 'sampah', 'judul' => 'Hapus Foto',
         'sub' => 'Gunakan inisial sebagai foto profil.',
         'btn' => 'mt-3 border-[#F5CDD4] hover:bg-red-50',
         'box' => 'bg-red-50 text-[#B42335]', 'teks' => 'text-[#B42335]'],
    ];
@endphp

<!DOCTYPE html>
<html lang="id">

<head>
    @include('partials.favicon')
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Pengaturan Akun - FOMO</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { background: #FFF5F5; font-family: 'Plus Jakarta Sans', sans-serif; }

        /* ===== CARD ===== */
        .account-card {
            background: #FFFFFF; border: 1px solid #F1DFE3; border-radius: 20px;
            box-shadow: 0 8px 25px rgba(117, 0, 15, .05);
        }

        /* ===== FOTO PROFIL ===== */
        .profile-avatar { position: relative; width: 110px; height: 110px; flex-shrink: 0; cursor: pointer; }
        .avatar-circle {
            width: 100%; height: 100%; overflow: hidden;
            border: 4px solid #FFF0F2; border-radius: 50%; background: #75000F;
        }
        .avatar-camera {
            position: absolute; right: 0; bottom: 0;
            display: flex; align-items: center; justify-content: center;
            width: 35px; height: 35px; border: 3px solid #FFFFFF; border-radius: 50%;
            background: #75000F; color: #FFFFFF; transition: background .2s;
        }
        .profile-avatar:hover .avatar-camera { background: #9B2C4A; }

        /* ===== MODAL ===== */
        .account-modal[hidden] { display: none !important; }
        .account-modal {
            position: fixed; inset: 0; z-index: 200;
            display: flex; align-items: center; justify-content: center; padding: 20px;
            background: rgba(74, 5, 16, .35); backdrop-filter: blur(4px);
        }
        .account-modal-content {
            width: 100%; max-width: 400px; max-height: 90dvh; overflow-y: auto;
            padding: 24px; border-radius: 22px; background: #FFFFFF;
            box-shadow: 0 15px 45px rgba(74, 5, 16, .15);
            animation: accountModalIn .25s ease-out;
        }
        @keyframes accountModalIn {
            from { opacity: 0; transform: translateY(15px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes accountSheetIn {
            from { transform: translateY(100%); }
            to   { transform: translateY(0); }
        }

        /* ===== MOBILE ===== */
        @media (max-width: 767px) {
            .account-card { border-radius: 15px; box-shadow: 0 5px 18px rgba(117, 0, 15, .045); }
            .profile-avatar { width: 92px; height: 92px; }
            .avatar-camera { width: 30px; height: 30px; }
            .avatar-camera svg { width: 14px; height: 14px; }

            .account-modal { align-items: flex-end; padding: 0; }
            .account-modal-content {
                max-width: 520px; padding: 20px;
                padding-bottom: calc(20px + env(safe-area-inset-bottom, 0px));
                border-radius: 24px 24px 0 0;
                animation: accountSheetIn .25s ease-out;
            }

            #formProfil input:not([type="hidden"]) { font-size: 16px; }
        }

        @media (prefers-reduced-motion: reduce) {
            .account-modal-content { animation: none; }
        }
    </style>
</head>

<body class="flex min-h-screen flex-col text-[#4A0510] antialiased">

    @include('partials.navbar-peserta', ['active' => 'akun'])

    <main class="flex-1 px-4 pb-12 pt-[85px] md:px-[6%] lg:pb-20 lg:pt-32">
        <div class="mx-auto w-full max-w-[1150px]">

            {{-- ================= HEADING ================= --}}
            <div class="mb-6 md:mb-9">
                <h1 class="text-2xl font-extrabold tracking-tight text-[#75000F] md:text-4xl">Pengaturan Akun</h1>
                <p class="mt-2 max-w-2xl text-xs leading-relaxed text-[#9B2C4A] md:text-sm">
                    Kelola informasi pribadi, kontak, dan keamanan akunmu bersama FOMO.
                </p>
            </div>

            {{-- ================= NOTIFIKASI ================= --}}
            @if (session('sukses'))
                <div role="status"
                     class="mb-5 flex items-center gap-3 rounded-xl border border-[#C8EAD8] bg-[#E5F6ED] px-4 py-3 text-xs font-semibold text-[#26734D] md:text-sm">
                    {!! $ikon('check', 'h-5 w-5 shrink-0') !!}
                    {{ session('sukses') }}
                </div>
            @endif

            @if ($errors->any())
                <div role="alert"
                     class="mb-5 rounded-xl border border-[#F5CDD4] bg-[#FFF0F2] p-4 text-xs text-[#B42335] md:text-sm">
                    <div class="mb-2 flex items-center gap-2 font-bold">
                        {!! $ikon('info') !!}
                        Periksa kembali informasi berikut.
                    </div>
                    <ul class="list-disc space-y-1 pl-6">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- ================= LAYOUT ================= --}}
            <div class="grid grid-cols-1 items-start gap-5 lg:grid-cols-12 lg:gap-7">

                {{-- ===== SIDEBAR DESKTOP ===== --}}
                <aside class="hidden lg:sticky lg:top-28 lg:col-span-3 lg:block">
                    <div class="account-card p-4">
                        <p class="px-2 text-[10px] font-bold uppercase tracking-[.14em] text-[#9B2C4A]">Pengaturan</p>

                        <nav class="mt-4 space-y-2">
                            <a href="{{ route('akun') }}" aria-current="page"
                               class="flex items-center justify-between gap-2 rounded-xl bg-[#FFF0F2] px-3 py-3 text-xs font-bold text-[#75000F]">
                                <span class="flex items-center gap-3">
                                    {!! $ikon('user', 'h-5 w-5') !!}
                                    Profil Saya
                                </span>
                                {!! $ikon('chevron') !!}
                            </a>

                            <div class="border-t border-[#F1DFE3]"></div>

                            <button type="button" data-open-logout
                                    class="flex w-full items-center gap-3 rounded-xl px-3 py-3 text-left text-xs font-semibold text-[#B42335] transition hover:bg-red-50">
                                {!! $ikon('keluar', 'h-5 w-5') !!}
                                Keluar dari Akun
                            </button>
                        </nav>
                    </div>
                </aside>

                {{-- ===== FORM PROFIL ===== --}}
                <section class="min-w-0 lg:col-span-9">

                    <form id="formProfil" action="{{ route('akun.update') }}" method="POST"
                          enctype="multipart/form-data" class="account-card p-5 md:p-8">
                        @csrf

                        <input type="hidden" id="hapusFoto" name="hapus_foto" value="0">
                        <input type="file" id="inputFoto" name="avatar" accept="image/jpeg,image/png,image/gif" class="hidden">

                        <h2 class="text-base font-extrabold text-[#75000F] md:text-xl">Informasi Profil</h2>
                        <p class="mt-1.5 text-xs leading-relaxed text-[#9B2C4A]">
                            Perbarui foto profil dan informasi pribadi akunmu.
                        </p>

                        {{-- FOTO PROFIL --}}
                        <div class="mt-6 flex flex-col items-center gap-5 border-b border-[#F1DFE3] pb-7 sm:flex-row sm:gap-7 md:mt-8">

                            <button type="button" id="avatarContainer" class="profile-avatar" aria-label="Ubah foto profil">
                                <div class="avatar-circle">
                                    <img id="avatarFoto"
                                         {!! $fotoUrl ? 'src="'.e($fotoUrl).'"' : '' !!}
                                         alt="Foto profil"
                                         class="{{ $fotoUrl ? '' : 'hidden' }} h-full w-full object-cover">

                                    <div id="avatarInisial"
                                         class="{{ $fotoUrl ? 'hidden' : 'flex' }} h-full w-full items-center justify-center bg-[#75000F] text-3xl font-extrabold text-white">
                                        {{ $inisial ?: 'P' }}
                                    </div>
                                </div>

                                <span class="avatar-camera">{!! $ikon('kamera') !!}</span>
                            </button>

                            <div class="min-w-0 text-center sm:text-left">
                                <h3 class="break-words text-lg font-extrabold text-[#75000F] md:text-2xl">{{ $nama }}</h3>
                                <p class="mt-1.5 break-all text-xs text-[#9B2C4A] md:text-sm">{{ $email }}</p>

                                <button type="button" id="btnEditFoto"
                                        class="mt-3 inline-flex items-center justify-center gap-2 rounded-full border border-[#EBC7D0] px-4 py-2 text-[11px] font-bold text-[#75000F] transition hover:border-[#75000F] hover:bg-[#FFF0F2]">
                                    {!! $ikon('kamera') !!}
                                    Edit Foto Profil
                                </button>
                            </div>
                        </div>

                        {{-- INFORMASI PRIBADI --}}
                        <div class="mt-6">
                            {!! $kepala('user', 'Informasi Pribadi', 'Identitas dan kontak akunmu.') !!}

                            <div class="grid grid-cols-1 gap-x-5 gap-y-5 sm:grid-cols-2">

                                <div class="min-w-0">
                                    <label for="name" class="{{ $kelasLabel }}">Nama Lengkap</label>
                                    <input type="text" id="name" name="name" value="{{ old('name', $nama) }}"
                                           autocomplete="name" class="{{ $kelasInput }}" required>
                                </div>

                                <div class="min-w-0">
                                    <label for="email" class="{{ $kelasLabel }}">Alamat Email</label>
                                    <input type="email" id="email" value="{{ $email }}" readonly
                                           class="w-full min-w-0 cursor-not-allowed rounded-xl border border-[#F1DFE3] bg-[#F7ECEE] px-4 py-3 text-sm text-[#9B2C4A] outline-none">
                                    <p class="mt-1.5 text-[10px] leading-relaxed text-[#9B2C4A]">Alamat email tidak dapat diubah.</p>
                                </div>

                                <div class="min-w-0">
                                    <label for="phone" class="{{ $kelasLabel }}">Nomor Handphone</label>
                                    <div class="flex items-stretch gap-2">
                                        <span class="flex shrink-0 items-center justify-center rounded-xl border border-[#EBC7D0] bg-[#FFF0F2] px-3 text-xs font-bold text-[#75000F]">+62</span>
                                        <input type="tel" id="phone" name="phone" value="{{ old('phone', $telepon) }}"
                                               placeholder="81234567890" autocomplete="tel-national"
                                               inputmode="numeric" minlength="9" maxlength="12" pattern="[0-9]{9,12}"
                                               class="{{ $kelasInput }}">
                                    </div>
                                    <p class="mt-1.5 text-[10px] text-[#9B2C4A]">Gunakan nomor WhatsApp yang aktif (9–12 angka setelah +62).</p>
                                </div>

                                <div class="min-w-0">
                                    <label for="address" class="{{ $kelasLabel }}">Domisili</label>
                                    <input type="text" id="address" name="address" value="{{ old('address', $domisili ?? $user->address) }}"
                                           placeholder="Kota atau kabupaten" class="{{ $kelasInput }}">
                                </div>

                            </div>
                        </div>

                        {{-- KEAMANAN AKUN --}}
                        <div class="mt-7 border-t border-[#F1DFE3] pt-6">
                            {!! $kepala('lock', 'Keamanan Akun', 'Perbarui kata sandi jika diperlukan.') !!}

                            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                                @foreach ($fieldSandi as $s)
                                    <div class="min-w-0">
                                        <label for="{{ $s['id'] }}" class="{{ $kelasLabel }}">
                                            {{ $s['label'] }}
                                            @if ($s['opsional'])
                                                <span class="font-normal text-[#9B2C4A]">(Opsional)</span>
                                            @endif
                                        </label>

                                        <div class="relative">
                                            <input type="password" id="{{ $s['id'] }}" name="{{ $s['id'] }}"
                                                   placeholder="{{ $s['placeholder'] }}"
                                                   @if ($s['min']) minlength="{{ $s['min'] }}" @endif
                                                   autocomplete="new-password"
                                                   class="{{ $kelasInput }} !pr-12">

                                            <button type="button" data-toggle-password="{{ $s['id'] }}"
                                                    aria-label="Tampilkan kata sandi" aria-pressed="false"
                                                    class="absolute right-3 top-1/2 -translate-y-1/2 p-1 text-[#9B2C4A] transition hover:text-[#75000F]">
                                                <span data-eye-show>{!! $ikon('eye', 'h-5 w-5') !!}</span>
                                                <span data-eye-hide class="hidden">{!! $ikon('eye-off', 'h-5 w-5') !!}</span>
                                            </button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="mt-4 flex items-start gap-2 rounded-xl bg-[#FFF5F5] p-3 text-[11px] leading-relaxed text-[#9B2C4A]">
                                {!! $ikon('info', 'h-4 w-4 shrink-0') !!}
                                Kata sandi baru minimal 8 karakter dan wajib mengandung huruf besar, huruf kecil, angka, dan simbol. Kosongkan kolom kata sandi apabila tidak ingin mengubahnya.
                            </div>
                        </div>

                        {{-- TOMBOL FORM --}}
                        <div class="mt-7 flex items-center justify-end gap-3 border-t border-[#F1DFE3] pt-6">
                            <button type="reset" id="btnBatal"
                                    class="inline-flex items-center justify-center rounded-xl border border-[#EBC7D0] px-5 py-3 text-xs font-bold text-[#75000F] transition hover:bg-[#FFF0F2] md:px-7">
                                Batal
                            </button>

                            <button type="submit"
                                    class="inline-flex flex-1 items-center justify-center gap-2 rounded-xl bg-[#75000F] px-4 py-3 text-xs font-bold text-white transition hover:bg-[#52000A] sm:flex-none md:px-7">
                                {!! $ikon('check') !!}
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>

                    {{-- LOGOUT MOBILE --}}
                    <div class="account-card mt-5 overflow-hidden lg:hidden">
                        <button type="button" data-open-logout
                                class="flex w-full items-center gap-3 p-4 text-left text-xs font-bold text-[#B42335] transition hover:bg-red-50">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-red-50">
                                {!! $ikon('keluar', 'h-5 w-5') !!}
                            </span>
                            <span class="flex-1">Keluar dari Akun</span>
                            {!! $ikon('chevron') !!}
                        </button>
                    </div>

                </section>
            </div>
        </div>
    </main>

    {{-- ================= FOOTER ================= --}}
    @include('partials.footer-tamu')

    {{-- ================= MODAL EDIT FOTO ================= --}}
    <div id="bottomSheet" class="account-modal" role="dialog" aria-modal="true" aria-labelledby="photoModalTitle" hidden>
        <div class="account-modal-content">

            <div class="mx-auto mb-5 h-1 w-10 rounded-full bg-[#EBC7D0] md:hidden"></div>

            <div class="mb-4 flex items-center justify-between">
                <h2 id="photoModalTitle" class="text-base font-extrabold text-[#75000F]">Edit Foto Profil</h2>

                <button type="button" data-close-modal aria-label="Tutup"
                        class="flex h-8 w-8 items-center justify-center rounded-full bg-[#FFF0F2] text-[#75000F]">
                    {!! $ikon('close') !!}
                </button>
            </div>

            <p class="mb-5 text-xs leading-relaxed text-[#9B2C4A]">Pilih foto baru atau hapus foto profil akunmu.</p>

            @foreach ($aksiFoto as $a)
                <button type="button" id="{{ $a['id'] }}"
                        class="{{ $a['btn'] }} flex w-full items-center gap-3 rounded-xl border p-3 text-left transition">
                    <span class="{{ $a['box'] }} flex h-10 w-10 shrink-0 items-center justify-center rounded-xl">
                        {!! $ikon($a['ikon'], 'h-5 w-5') !!}
                    </span>

                    <span class="min-w-0 flex-1">
                        <span class="{{ $a['teks'] }} block text-sm font-bold">{{ $a['judul'] }}</span>
                        <span class="mt-1 block text-[10px] text-[#9B2C4A]">{{ $a['sub'] }}</span>
                    </span>

                    @if ($loop->first)
                        {!! $ikon('chevron', 'h-4 w-4 shrink-0 text-[#75000F]') !!}
                    @endif
                </button>
            @endforeach

            <p class="mt-4 text-center text-[10px] leading-relaxed text-[#9B2C4A]">
                Perubahan foto akan diterapkan setelah kamu menekan Simpan Perubahan.
            </p>
        </div>
    </div>

    {{-- ================= MODAL LOGOUT ================= --}}
    <div id="logoutModal" class="account-modal" role="dialog" aria-modal="true" aria-labelledby="logoutModalTitle" hidden>
        <div class="account-modal-content">

            <div class="mx-auto mb-5 h-1 w-10 rounded-full bg-[#EBC7D0] md:hidden"></div>

            <div class="text-center">
                <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-[#FFF0F2] text-[#75000F]">
                    {!! $ikon('keluar', 'h-7 w-7') !!}
                </span>

                <h2 id="logoutModalTitle" class="mt-4 text-lg font-extrabold text-[#75000F]">Keluar dari Akun?</h2>

                <p class="mt-2 text-xs leading-relaxed text-[#9B2C4A]">
                    Kamu perlu masuk kembali untuk mengakses tiket dan informasi akun FOMO.
                </p>
            </div>

            <form action="{{ route('logout') }}" method="POST" class="mt-6 grid grid-cols-2 gap-3">
                @csrf

                <button type="button" data-close-modal
                        class="rounded-xl border border-[#EBC7D0] px-4 py-3 text-xs font-bold text-[#75000F] transition hover:bg-[#FFF0F2]">
                    Batal
                </button>

                <button type="submit"
                        class="rounded-xl bg-[#75000F] px-4 py-3 text-xs font-bold text-white transition hover:bg-[#52000A]">
                    Ya, Keluar
                </button>
            </form>
        </div>
    </div>

    {{-- ================= JAVASCRIPT ================= --}}
    <script>
        (() => {
            const $ = id => document.getElementById(id);
            const $$ = sel => document.querySelectorAll(sel);

            const form = $('formProfil');
            const avatarFoto = $('avatarFoto');
            const avatarInisial = $('avatarInisial');
            const inputFoto = $('inputFoto');
            const hapusFoto = $('hapusFoto');
            const bottomSheet = $('bottomSheet');
            const logoutModal = $('logoutModal');
            const password = $('password');
            const confirmation = $('password_confirmation');
            const phone = $('phone');
            const passwordButtons = $$('[data-toggle-password]');

            const fotoAwal = @json($fotoUrl);

            let previewUrl = null;
            let activeModal = null;
            let previousFocus = null;
            let bodyWasLocked = false;

            /* ================= MODAL ================= */
            function bukaModal(modal) {
                previousFocus = document.activeElement;
                activeModal = modal;
                bodyWasLocked = document.body.classList.contains('overflow-hidden');
                document.body.classList.add('overflow-hidden');
                modal.hidden = false;
                modal.querySelector('button')?.focus();
            }

            function tutupModal(restoreFocus = true) {
                if (!activeModal) return;

                activeModal.hidden = true;
                activeModal = null;

                if (!bodyWasLocked) document.body.classList.remove('overflow-hidden');
                if (restoreFocus) previousFocus?.focus();
            }

            $$('[data-close-modal]').forEach(b => b.addEventListener('click', () => tutupModal()));

            [bottomSheet, logoutModal].forEach(modal =>
                modal.addEventListener('click', e => { if (e.target === modal) tutupModal(); })
            );

            ['btnEditFoto', 'avatarContainer'].forEach(id =>
                $(id).addEventListener('click', () => bukaModal(bottomSheet))
            );

            $$('[data-open-logout]').forEach(b => b.addEventListener('click', () => bukaModal(logoutModal)));

            /* ================= FOTO ================= */
            function hapusPreview() {
                if (previewUrl) {
                    URL.revokeObjectURL(previewUrl);
                    previewUrl = null;
                }
            }

            // src terisi -> tampilkan foto, kosong -> tampilkan inisial
            function tampilFoto(src) {
                src ? avatarFoto.src = src : avatarFoto.removeAttribute('src');
                avatarFoto.classList.toggle('hidden', !src);
                avatarInisial.classList.toggle('hidden', !!src);
                avatarInisial.classList.toggle('flex', !src);
            }

            // Kembali ke foto awal (atau inisial bila foto dihapus / belum ada)
            const pulihFoto = () =>
                tampilFoto(hapusFoto.value === '1' ? null : fotoAwal);

            avatarFoto.addEventListener('error', () => {
                if (avatarFoto.getAttribute('src')) tampilFoto(null);
            });

            $('btnPilihGaleri').addEventListener('click', () => {
                tutupModal();
                inputFoto.click();
            });

            inputFoto.addEventListener('change', () => {
                const file = inputFoto.files[0];
                if (!file) return;

                hapusPreview();

                if (!['image/jpeg', 'image/png', 'image/gif'].includes(file.type)) {
                    inputFoto.value = '';
                    pulihFoto();
                    alert('Gunakan gambar dengan format JPG, PNG, atau GIF.');
                    return;
                }

                hapusFoto.value = '0';
                previewUrl = URL.createObjectURL(file);
                tampilFoto(previewUrl);
            });

            $('btnHapusFoto').addEventListener('click', () => {
                inputFoto.value = '';
                hapusFoto.value = '1';
                hapusPreview();
                tampilFoto(null);
                tutupModal();
            });

            /* ================= PASSWORD ================= */
            function setPasswordVisibility(button, visible) {
                $(button.dataset.togglePassword).type = visible ? 'text' : 'password';

                button.querySelector('[data-eye-show]').classList.toggle('hidden', visible);
                button.querySelector('[data-eye-hide]').classList.toggle('hidden', !visible);

                button.setAttribute('aria-pressed', String(visible));
                button.setAttribute('aria-label', visible ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
            }

            passwordButtons.forEach(button =>
                button.addEventListener('click', () =>
                    setPasswordVisibility(button, button.getAttribute('aria-pressed') !== 'true')
                )
            );

            function validatePhone() {
                const clean = phone.value.replace(/\D/g, '').slice(0, 12);
                if (phone.value !== clean) phone.value = clean;

                phone.setCustomValidity(
                    clean !== '' && clean.length < 9
                        ? 'Nomor handphone minimal 9 angka setelah +62.'
                        : ''
                );
            }

            phone.addEventListener('input', validatePhone);

            function validatePassword() {
                confirmation.setCustomValidity(
                    password.value !== confirmation.value ? 'Konfirmasi kata sandi tidak sesuai.' : ''
                );
            }

            [password, confirmation].forEach(el => el.addEventListener('input', validatePassword));

            form.addEventListener('submit', e => {
                validatePhone();
                validatePassword();

                if (!form.checkValidity()) {
                    e.preventDefault();
                    form.reportValidity();
                }
            });

            /* ================= RESET ================= */
            form.addEventListener('reset', () => {
                requestAnimationFrame(() => {
                    hapusFoto.value = '0';
                    inputFoto.value = '';
                    hapusPreview();
                    pulihFoto();
                    passwordButtons.forEach(b => setPasswordVisibility(b, false));
                    phone.setCustomValidity('');
                    confirmation.setCustomValidity('');
                });
            });

            /* ================= KEYBOARD ================= */
            document.addEventListener('keydown', e => {
                if (!activeModal) return;

                if (e.key === 'Escape') return tutupModal();
                if (e.key !== 'Tab') return;

                const items = [...activeModal.querySelectorAll('button:not([disabled]), a[href]')];
                const first = items[0];
                const last = items[items.length - 1];

                if (e.shiftKey && document.activeElement === first) {
                    e.preventDefault();
                    last.focus();
                } else if (!e.shiftKey && document.activeElement === last) {
                    e.preventDefault();
                    first.focus();
                }
            });
        })();
    </script>

</body>
</html>