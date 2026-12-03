@php
    $daftarKategori = ['Teknologi & Teknik', 'Karier & Bisnis', 'Kreatif & Gaya Hidup', 'Edukasi & Soft Skills', 'Lainnya'];

    // Kelas bersama
    $kelasLabel = 'mb-1.5 block text-[13px] font-semibold text-[#720011]';
    $kelasSub = 'mb-1 block text-[10px] text-[#720011]/80';
    $kelasInput = 'w-full rounded-xl border border-transparent bg-[#FFEDEE] px-4 py-3.5 text-xs text-[#4A0510] outline-none transition placeholder:text-[#C98A95] focus:border-[#720011]/40 focus:bg-white';
    $kelasError = 'mt-1.5 text-[11px] font-semibold text-[#B4002B]';

    // Ikon (SVG outline)
    $ic = [
        'chevron-kiri' => 'M15 19l-7-7 7-7',
        'chevron-kanan' => 'M9 5l7 7-7 7',
        'kembali' => 'M10 19l-7-7m0 0l7-7m-7 7h18',
        'kamera' => 'M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316zM16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0z',
        'unggah' => 'M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M16 8l-4-4m0 0L8 8m4-4v12',
        'pin' => 'M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z',
        'video' => 'M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z',
        'globe' => 'M12 21a9 9 0 100-18 9 9 0 000 18zM3.6 9h16.8M3.6 15h16.8M12 3a15 15 0 010 18M12 3a15 15 0 000 18',
        'gembok' => 'M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z',
        'kalender' => 'M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z',
        'jam' => 'M12 8v4l3 2M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
        'peserta' => 'M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2M9 11a4 4 0 100-8 4 4 0 000 8zM23 21v-2a4 4 0 00-3-3.9M16 3.1a4 4 0 010 7.8',
        'cek' => 'M5 13l4 4L19 7',
        'plus' => 'M12 5v14M5 12h14',
        'tutup' => 'M6 18L18 6M6 6l12 12',
        'panah' => 'M5 12h14m0 0l-6-6m6 6l-6 6',
        'uang' => 'M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z',
    'info' => 'M12 21a9 9 0 100-18 9 9 0 000 18zM12 8v.01M11 12h1v4h1',
    ];

    $ikon = function ($nama, $kelas = 'h-4 w-4', $tebal = '1.8') use ($ic) {
        if (! isset($ic[$nama])) {
            return '';
        }

        return '<svg class="' . $kelas . '" fill="none" stroke="currentColor" stroke-width="' . $tebal . '" viewBox="0 0 24 24">'
            . '<path stroke-linecap="round" stroke-linejoin="round" d="' . $ic[$nama] . '"/></svg>';
    };

    $namaHost = auth()->user()->name ?? '';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FOMO - Buat Kegiatan Baru</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

{{-- Palet: maroon #720011 | latar #FFE9EB | kolom isian #FFEDEE | chip pink #FFE3E3 --}}
<body class="flex min-h-screen flex-col bg-[#FFE9EB] font-['Plus_Jakarta_Sans'] text-[#720011] antialiased">

    {{-- NAVBAR --}}
    @include('penyelenggara.navbar-penyelenggara', ['menuAktif' => 'kegiatan'])

    <main class="mx-auto w-full max-w-[832px] flex-1 px-4 py-8 sm:px-6">
        <a href="{{ route('penyelenggara.kegiatan') }}"
           class="inline-flex items-center gap-2 text-xs font-semibold transition hover:underline">
            {!! $ikon('kembali', 'h-3.5 w-3.5', '2') !!}
            Kembali
        </a>
        <h1 class="mt-5 text-[32px] font-extrabold leading-tight tracking-tight">Buat Kegiatan Baru</h1>
        <p class="mt-1.5 max-w-xl text-xs leading-relaxed text-[#720011]/80">
            Lengkapi detail informasi acara, kuota peserta, dan tiket untuk mulai mengundang komunitasmu.
        </p>

        @if ($errors->any())
            <div class="mt-5 rounded-xl bg-[#FFE3E3] px-4 py-3 text-xs font-semibold text-[#B4002B]">
                Ada isian yang belum sesuai. Periksa kembali kolom yang ditandai merah.
            </div>
        @endif

        {{-- ===== FORM ===== --}}
        <form action="{{ route('penyelenggara.kegiatan.simpan') }}" method="POST" enctype="multipart/form-data" id="formKegiatan"
              class="mt-6 rounded-3xl bg-white p-6 shadow-[0_10px_30px_rgba(114,0,17,0.06)] sm:p-10">
            @csrf

            <div class="space-y-7">

                {{-- 1. Judul --}}
                <div>
                    <div class="flex items-end justify-between gap-3">
                        <label for="judul" class="{{ $kelasLabel }} !mb-0">Judul Kegiatan <span>*</span></label>
                        <span class="text-[10px] text-[#720011]/80"><span id="hitungJudul">0</span> / 80 karakter</span>
                    </div>
                    <input type="text" id="judul" name="judul" maxlength="80" required
                           value="{{ old('judul') }}"
                           placeholder="Meetup Komunitas Kreatif: Sesi Kolaborasi & Portofolio Review"
                           class="{{ $kelasInput }} mt-1.5">
                    @error('judul') <p class="{{ $kelasError }}">{{ $message }}</p> @enderror
                </div>

                {{-- 2. Deskripsi --}}
                <div>
                    <div class="flex items-end justify-between gap-3">
                        <label for="deskripsi" class="{{ $kelasLabel }} !mb-0">Deskripsi Kegiatan <span>*</span></label>
                        <span class="hidden text-right text-[10px] text-[#720011]/80 sm:block">Jelaskan konsep, agenda, dan hal menarik dari kegiatanmu.</span>
                    </div>
                    <textarea id="deskripsi" name="deskripsi" rows="10" required
                              placeholder="Kumpul santai kolaborasi desainer, seniman, dan penggiat visual untuk berbagi proyek masa depan. Di sesi kali ini kita akan mengulas tren tipografi lokal, bedah portofolio bersama mentor industri, serta networking terbuka sambil menikmati sajian kopi dari barista lokal."
                              class="{{ $kelasInput }} mt-1.5 min-h-[250px] resize-y leading-relaxed">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi') <p class="{{ $kelasError }}">{{ $message }}</p> @enderror
                </div>

                {{-- 3. Foto banner --}}
                <div>
                    <label class="{{ $kelasLabel }}">Foto Banner Kegiatan <span>*</span></label>

                    <div id="dropzone"
                         class="flex min-h-[220px] flex-col items-center justify-center rounded-2xl border-2 border-dashed border-transparent bg-[#FFEDEE] px-6 py-8 text-center transition">

                        <img id="bannerPratinjau" src="" alt="Pratinjau banner"
                             class="mb-4 hidden max-h-[200px] w-full max-w-md rounded-xl object-cover">

                        <span id="bannerIkon" class="flex h-12 w-12 items-center justify-center rounded-full bg-[#FFD6DB]">
                            {!! $ikon('kamera', 'h-6 w-6') !!}
                        </span>

                        <p id="bannerJudul" class="mt-4 text-sm font-bold">Unggah Foto Kegiatan</p>
                        <p id="bannerKet" class="mt-1 text-[10px] text-[#720011]/80">Format PNG, JPG atau WEBP (Maksimal 5MB, rasio rekomendasi 16:9)</p>

                        <button type="button" id="btnBanner"
                                class="mt-4 inline-flex items-center gap-1.5 rounded-full bg-white px-4 py-2 text-[11px] font-semibold shadow-sm transition hover:bg-[#FFF8F7]">
                            {!! $ikon('unggah', 'h-3 w-3', '2') !!}
                            <span id="btnBannerTeks">Pilih Berkas</span>
                        </button>

                        <input type="file" id="inputBanner" name="banner" accept="image/png,image/jpeg,image/webp" class="sr-only" tabindex="-1">
                    </div>

                    <p id="pesanBanner" class="{{ $kelasError }} {{ $errors->has('banner') ? '' : 'hidden' }}">{{ $errors->first('banner') }}</p>
                </div>

                {{-- 4. Format kegiatan --}}
                <div>
                    <label class="{{ $kelasLabel }}">Format Kegiatan <span>*</span></label>

                    <div class="grid gap-3 sm:grid-cols-2">
                        <label class="relative cursor-pointer">
                            <input type="radio" name="format_kegiatan" value="offline" class="peer sr-only"
                                   {{ old('format_kegiatan', 'offline') === 'offline' ? 'checked' : '' }}>
                            <div class="flex items-center gap-3 rounded-xl border-2 border-transparent bg-[#FFEDEE] p-3.5 pr-10 transition peer-checked:border-[#720011] peer-checked:bg-white">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-white">
                                    {!! $ikon('pin', 'h-4 w-4') !!}
                                </span>
                                <span>
                                    <span class="block text-xs font-bold">Offline (Tatap Muka)</span>
                                    <span class="block text-[10px] text-[#720011]/80">Berkumpul di lokasi fisik bersama</span>
                                </span>
                            </div>
                            <span class="absolute right-3 top-1/2 hidden h-5 w-5 -translate-y-1/2 items-center justify-center rounded-full bg-[#720011] text-white peer-checked:flex">
                                {!! $ikon('cek', 'h-3 w-3', '3') !!}
                            </span>
                        </label>

                        <label class="relative cursor-pointer">
                            <input type="radio" name="format_kegiatan" value="online" class="peer sr-only"
                                   {{ old('format_kegiatan') === 'online' ? 'checked' : '' }}>
                            <div class="flex items-center gap-3 rounded-xl border-2 border-transparent bg-[#FFEDEE] p-3.5 pr-10 transition peer-checked:border-[#720011] peer-checked:bg-white">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-white">
                                    {!! $ikon('video', 'h-4 w-4') !!}
                                </span>
                                <span>
                                    <span class="block text-xs font-bold">Online (Virtual)</span>
                                    <span class="block text-[10px] text-[#720011]/80">Akses via Zoom, Meet, atau live stream</span>
                                </span>
                            </div>
                            <span class="absolute right-3 top-1/2 hidden h-5 w-5 -translate-y-1/2 items-center justify-center rounded-full bg-[#720011] text-white peer-checked:flex">
                                {!! $ikon('cek', 'h-3 w-3', '3') !!}
                            </span>
                        </label>
                    </div>
                    @error('format_kegiatan') <p class="{{ $kelasError }}">{{ $message }}</p> @enderror
                </div>

                {{-- 5. Lokasi / tautan --}}
                <div>
                    <label for="lokasi" id="labelLokasi" class="{{ $kelasLabel }}">Alamat Lokasi &amp; Nama Tempat <span>*</span></label>
                    <div class="relative">
                            <span id="ikonLokasi" class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-[#720011]">
                                {!! $ikon('pin', 'h-4 w-4') !!}
                            </span>
                            <input type="text" id="lokasi" name="lokasi" required autocomplete="off"
                                value="{{ old('lokasi') }}"
                                placeholder="Kroma Creative Hub, Jl. Panglima Polim No. 12, Melawai, Kebayoran Baru, Batam"
                                class="{{ $kelasInput }} pl-11">
                                
                            {{-- TAMBAHKAN INI UNTUK DROPDOWN SARAN --}}
                            <div id="saran-lokasi" class="absolute left-0 right-0 top-full z-50 mt-3 hidden max-h-72 overflow-y-auto rounded-2xl border border-[#F5C6D0] bg-white py-2 shadow-xl"></div>
                        </div>
                    </div>
                    @error('lokasi') <p class="{{ $kelasError }}">{{ $message }}</p> @enderror
                </div>

                {{-- 6. Jadwal --}}
                <div>
                    <label class="{{ $kelasLabel }}">Jadwal Pelaksanaan <span>*</span></label>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="relative">
                            <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-[#720011]">
                                {!! $ikon('kalender', 'h-4 w-4') !!}
                            </span>
                            <input type="text" name="tanggal" required value="{{ old('tanggal') }}" placeholder="Pilih tanggal"
                                onfocus="this.type='date'; try { this.showPicker(); } catch (e) {}"
                                onblur="if (!this.value) this.type='text'"
                                class="{{ $kelasInput }} pl-11 [&::-webkit-calendar-picker-indicator]:hidden">
                        </div>
                            @error('tanggal') <p class="{{ $kelasError }}">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <span class="{{ $kelasSub }}">Waktu Mulai &amp; Selesai</span>
                            <div class="flex items-center gap-2 rounded-xl border border-transparent bg-[#FFEDEE] px-4 py-2.5 transition focus-within:border-[#720011]/40 focus-within:bg-white">
                                <span class="text-[#720011]">{!! $ikon('jam', 'h-4 w-4') !!}</span>
                                <input type="time" name="waktu_mulai" required value="{{ old('waktu_mulai') }}" aria-label="Waktu mulai"
                                       class="min-w-0 flex-1 bg-transparent py-1 text-xs text-[#4A0510] outline-none">
                                <span class="text-xs text-[#720011]/60">-</span>
                                <input type="time" name="waktu_selesai" required value="{{ old('waktu_selesai') }}" aria-label="Waktu selesai"
                                       class="min-w-0 flex-1 bg-transparent py-1 text-xs text-[#4A0510] outline-none">
                                <span class="text-[10px] font-semibold text-[#720011]/70">WIB</span>
                            </div>
                            @error('waktu_mulai') <p class="{{ $kelasError }}">{{ $message }}</p> @enderror
                            @error('waktu_selesai') <p class="{{ $kelasError }}">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                {{-- 7. Visibilitas --}}
                <div>
                    <label class="{{ $kelasLabel }}">Visibilitas Kegiatan <span>*</span></label>

                    <div class="grid gap-3 sm:grid-cols-2">
                        <label class="relative cursor-pointer">
                            <input type="radio" name="visibilitas" value="publik" class="peer sr-only"
                                   {{ old('visibilitas', 'publik') === 'publik' ? 'checked' : '' }}>
                            <div class="h-full rounded-xl border-2 border-transparent bg-[#FFEDEE] p-3.5 pr-10 transition peer-checked:border-[#720011] peer-checked:bg-white">
                                <p class="flex items-center gap-2 text-xs font-bold">{!! $ikon('globe', 'h-3.5 w-3.5') !!} Publik</p>
                                <p class="mt-1.5 text-[10px] leading-relaxed text-[#720011]/80">Tampil di halaman Jelajah FOMO &amp; dapat dicari oleh siapa saja di direktori komunitas.</p>
                            </div>
                            <span class="absolute right-3 top-3.5 hidden h-5 w-5 items-center justify-center rounded-full bg-[#720011] text-white peer-checked:flex">
                                {!! $ikon('cek', 'h-3 w-3', '3') !!}
                            </span>
                        </label>

                        <label class="relative cursor-pointer">
                            <input type="radio" name="visibilitas" value="privat" class="peer sr-only"
                                   {{ old('visibilitas') === 'privat' ? 'checked' : '' }}>
                            <div class="h-full rounded-xl border-2 border-transparent bg-[#FFEDEE] p-3.5 pr-10 transition peer-checked:border-[#720011] peer-checked:bg-white">
                                <p class="flex items-center gap-2 text-xs font-bold">{!! $ikon('gembok', 'h-3.5 w-3.5') !!} Privat</p>
                                <p class="mt-1.5 text-[10px] leading-relaxed text-[#720011]/80">Hanya bisa diakses oleh orang yang memiliki tautan langsung (cocok untuk gathering internal).</p>
                            </div>
                            <span class="absolute right-3 top-3.5 hidden h-5 w-5 items-center justify-center rounded-full bg-[#720011] text-white peer-checked:flex">
                                {!! $ikon('cek', 'h-3 w-3', '3') !!}
                            </span>
                        </label>
                    </div>
                </div>

                {{-- 8. Biaya & tiket --}}
                <div>
                    <label class="{{ $kelasLabel }}">Biaya &amp; Tiket Masuk <span>*</span></label>

                    <div class="grid gap-3 sm:grid-cols-2">
                        <label class="cursor-pointer">
                            <input type="radio" name="biaya" value="gratis" class="peer sr-only"
                                   {{ old('biaya', 'gratis') === 'gratis' ? 'checked' : '' }}>
                            <div class="rounded-full border-2 border-[#720011] bg-white py-3 text-center text-xs font-bold text-[#720011] transition peer-checked:bg-[#720011] peer-checked:text-white">
                                Gratis (Rp 0)
                            </div>
                        </label>

                        <label class="cursor-pointer">
                            <input type="radio" name="biaya" value="berbayar" class="peer sr-only"
                                   {{ old('biaya') === 'berbayar' ? 'checked' : '' }}>
                            <div class="rounded-full border-2 border-[#720011] bg-white py-3 text-center text-xs font-bold text-[#720011] transition peer-checked:bg-[#720011] peer-checked:text-white">
                                Berbayar (Tiket FOMO Pay)
                            </div>
                        </label>
                    </div>

                  {{-- Pengaturan rekening & harga tiket (muncul kalau Berbayar) --}}
                  <div id="blokHarga" class="mt-4 hidden rounded-2xl bg-[#FFE9EB] p-5">
                    <p class="flex items-center gap-2 text-[13px] font-bold text-[#720011]">
                        {!! $ikon('uang', 'h-4 w-4') !!}
                        Pengaturan Rekening &amp; Harga Tiket
                    </p>
                    <label for="harga" class="{{ $kelasSub }} mt-4">Harga Tiket per Peserta <span>*</span></label>
                    <div class="flex items-center gap-3 rounded-xl bg-white px-4 py-3.5">
                        <span class="text-xs font-bold text-[#720011]">Rp</span>
                        <input type="number" id="harga" name="harga" min="1000" step="500"
                        value="{{ old('harga') }}" placeholder="50000"
                        class="min-w-0 flex-1 bg-transparent text-xs text-[#4A0510] outline-none placeholder:text-[#C98A95]">
                    </div>
                    @error('harga') <p class="{{ $kelasError }}">{{ $message }}</p> @enderror
                    <div class="mt-4 flex items-start gap-2.5 rounded-xl bg-[#FFE3E3] px-4 py-3 text-[11px] leading-relaxed text-[#720011]">
                        <span class="mt-0.5 shrink-0">{!! $ikon('info', 'h-3.5 w-3.5') !!}</span>
                        <p>Dana tiket akan ditampung sementara oleh sistem FOMO dan otomatis dicairkan ke rekening host H+1 setelah acara terlaksana.</p>
                    </div>
                </div>

                {{-- 9. Kuota --}}
                <div>
                    <label for="kuota" class="{{ $kelasLabel }}">Kuota Peserta <span>*</span></label>
                    <div class="flex items-center gap-3">
                        <div class="relative w-36">
                            <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-[#720011]">
                                {!! $ikon('peserta', 'h-4 w-4') !!}
                            </span>
                            <input type="number" id="kuota" name="kuota" min="1" required
                                   value="{{ old('kuota', 50) }}"
                                   class="{{ $kelasInput }} pl-11">
                        </div>
                        <span class="text-[11px] text-[#720011]/80">Orang</span>
                    </div>
                    <p class="mt-2 text-[10px] text-[#720011]/80">Batas maksimal peserta yang dapat mendaftar sebelum status registrasi otomatis berubah menjadi "Sold Out".</p>
                    @error('kuota') <p class="{{ $kelasError }}">{{ $message }}</p> @enderror
                </div>

                {{-- 10. Kategori --}}
                <div>
                    <label class="{{ $kelasLabel }}">Kategori Kegiatan</label>
                    <span class="{{ $kelasSub }}">Kategori</span>
                    <div class="relative">
                        <select name="kategori" required
                                class="{{ $kelasInput }} appearance-none pr-10">
                            @foreach ($daftarKategori as $kat)
                                <option value="{{ $kat }}" {{ old('kategori', 'Kreatif & Gaya Hidup') === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                            @endforeach
                        </select>
                        <span class="pointer-events-none absolute right-4 top-1/2 -translate-y-1/2">
                            <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6"/></svg>
                        </span>
                    </div>
                    <p class="mt-2 text-[10px] text-[#720011]/80">Label "Gratis" ditampilkan otomatis berdasarkan pilihan biaya tiket.</p>
                    @error('kategori') <p class="{{ $kelasError }}">{{ $message }}</p> @enderror
                </div>

                {{-- 11. Rundown agenda --}}
                <div>
                    <label class="{{ $kelasLabel }}">Rundown Agenda</label>
                    <div id="daftarAgenda" class="space-y-3"></div>
                    <button type="button" id="tambahAgenda"
                            class="mt-3 w-full rounded-xl bg-[#FFE3E3] py-3 text-[11px] font-semibold transition hover:bg-[#ffd3d3]">
                        + Tambah Agenda
                    </button>
                </div>

                {{-- 12. Pembicara & mentor --}}
                <div>
                    <label class="{{ $kelasLabel }}">Pembicara &amp; Mentor</label>
                    <div id="daftarPembicara" class="space-y-3"></div>
                    <button type="button" id="tambahPembicara"
                            class="mt-3 w-full rounded-xl bg-[#FFE3E3] py-3 text-[11px] font-semibold transition hover:bg-[#ffd3d3]">
                        + Tambah Pembicara
                    </button>
                </div>

                {{-- 13. Hal yang perlu disiapkan --}}
                <div>
                    <label class="{{ $kelasLabel }}">Hal yang Perlu Disiapkan</label>
                    <div id="daftarPerlengkapan" class="space-y-3"></div>
                    <button type="button" id="tambahPerlengkapan"
                            class="mt-3 w-full rounded-xl bg-[#FFE3E3] py-3 text-[11px] font-semibold transition hover:bg-[#ffd3d3]">
                        + Tambah Perlengkapan
                    </button>
                </div>

                {{-- 14. Penyelenggara --}}
                <div>
                    <label class="{{ $kelasLabel }}">Penyelenggara</label>

                    <span class="{{ $kelasSub }}">Nama Komunitas / Penyelenggara</span>
                    <input type="text" name="penyelenggara" required
                           value="{{ old('penyelenggara', $namaHost) }}"
                           placeholder="Komunitas Desain Grafis Jakarta"
                           class="{{ $kelasInput }}">
                    @error('penyelenggara') <p class="{{ $kelasError }}">{{ $message }}</p> @enderror

                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        <div>
                            <span class="{{ $kelasSub }}">No WhatsApp</span>
                            <input type="tel" name="whatsapp" required value="{{ old('whatsapp') }}" placeholder="08123456789"
                                   class="{{ $kelasInput }}">
                            @error('whatsapp') <p class="{{ $kelasError }}">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <span class="{{ $kelasSub }}">Link Instagram / Sosial media lainnya</span>
                            <input type="text" name="sosmed" value="{{ old('sosmed') }}" placeholder="instagram.com/namakomunitas"
                                   class="{{ $kelasInput }}">
                            @error('sosmed') <p class="{{ $kelasError }}">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                {{-- 15. Batas pendaftaran --}}
                <div>
                    <label class="{{ $kelasLabel }}">Batas Pendaftaran</label>
                    <span class="{{ $kelasSub }}">Tanggal Penutupan Pendaftaran</span>
                    <input type="date" name="tutup" required value="{{ old('tutup') }}" aria-label="Tanggal penutupan pendaftaran"
                           class="{{ $kelasInput }}">
                    <p class="mt-2 text-[10px] text-[#720011]/80">Jumlah peserta terdaftar, sisa slot, dan persentase terisi dihitung otomatis dari kuota peserta.</p>
                    @error('tutup') <p class="{{ $kelasError }}">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- Publish --}}
            <div class="mt-8 flex justify-end border-t border-[#FFE3E3] pt-6">
                <button type="submit"
                        class="inline-flex items-center gap-2 rounded-full bg-[#720011] px-6 py-3 text-xs font-semibold text-white shadow-[0_8px_20px_rgba(114,0,17,0.25)] transition hover:bg-[#5a000d]">
                    Publish Kegiatan
                    {!! $ikon('panah', 'h-3.5 w-3.5', '2') !!}
                </button>
            </div>
        </form>
    </main>

    {{-- ===== FOOTER ===== --}}
    <footer class="bg-[#720011] text-white">
        <div class="mx-auto flex max-w-[1280px] flex-col gap-6 px-6 py-10 md:flex-row md:items-start md:justify-between lg:px-12">
            <div>
                <img src="{{ asset('images/logo-fomo.png') }}" alt="FOMO" class="h-6 w-auto brightness-0 invert">
                <p class="mt-2 text-[10px] text-white/70">Platform Kegiatan Komunitas</p>
            </div>
            <nav class="flex flex-wrap gap-8 text-[11px] text-white/80">
                <a href="#" class="hover:text-white">Perusahaan</a>
                <a href="#" class="hover:text-white">Syarat &amp; Ketentuan</a>
                <a href="#" class="hover:text-white">Kebijakan Privasi</a>
            </nav>
        </div>

        <div class="mx-auto flex max-w-[1280px] flex-col gap-1 px-6 pb-6 text-[10px] text-white/60 sm:flex-row sm:justify-between lg:px-12">
            <p>© {{ date('Y') }} FOMO Inc. Hak cipta dilindungi.</p>
            <p class="inline-flex items-center gap-1.5">
                <span class="h-1.5 w-1.5 rounded-full bg-[#FFB3C6]"></span> Host Portal Terverifikasi
            </p>
        </div>
    </footer>

    <script>
        const kelasInput = @json($kelasInput);
        const kelasSub = @json($kelasSub);

        // Membuat elemen dari string HTML (isian pengguna TIDAK dimasukkan ke string, hanya lewat .value)
        function buatEl(html) {
            const t = document.createElement('template');
            t.innerHTML = html.trim();
            return t.content.firstElementChild;
        }

        // ===== Hitung karakter judul =====
        const judul = document.getElementById('judul');
        const hitungJudul = document.getElementById('hitungJudul');
        function perbaruiHitung() { hitungJudul.textContent = judul.value.length; }
        judul.addEventListener('input', perbaruiHitung);
        perbaruiHitung();

        // ===== Banner: pilih berkas, seret-lepas, pratinjau =====
        const inputBanner = document.getElementById('inputBanner');
        const dropzone = document.getElementById('dropzone');
        const pratinjau = document.getElementById('bannerPratinjau');
        const bannerIkon = document.getElementById('bannerIkon');
        const bannerJudul = document.getElementById('bannerJudul');
        const bannerKet = document.getElementById('bannerKet');
        const btnBannerTeks = document.getElementById('btnBannerTeks');
        const pesanBanner = document.getElementById('pesanBanner');
        const tipeBoleh = ['image/png', 'image/jpeg', 'image/webp'];
        const batasUkuran = 5 * 1024 * 1024;

        function tampilkanPesanBanner(teks) {
            pesanBanner.textContent = teks;
            pesanBanner.classList.toggle('hidden', teks === '');
        }

        function resetBanner() {
            inputBanner.value = '';
            pratinjau.classList.add('hidden');
            pratinjau.src = '';
            bannerIkon.classList.remove('hidden');
            bannerJudul.textContent = 'Unggah Foto Kegiatan';
            bannerKet.textContent = 'Format PNG, JPG atau WEBP (Maksimal 5MB, rasio rekomendasi 16:9)';
            btnBannerTeks.textContent = 'Pilih Berkas';
        }

        function pakaiBanner(berkas) {
            if (!berkas) return;

            if (!tipeBoleh.includes(berkas.type)) {
                resetBanner();
                tampilkanPesanBanner('Format file harus PNG, JPG, atau WEBP.');
                return;
            }

            if (berkas.size > batasUkuran) {
                resetBanner();
                tampilkanPesanBanner('Ukuran file maksimal 5MB.');
                return;
            }

            tampilkanPesanBanner('');
            pratinjau.src = URL.createObjectURL(berkas);
            pratinjau.classList.remove('hidden');
            bannerIkon.classList.add('hidden');
            bannerJudul.textContent = berkas.name;
            bannerKet.textContent = (berkas.size / 1024 / 1024).toFixed(2) + ' MB';
            btnBannerTeks.textContent = 'Ganti Berkas';
        }

        document.getElementById('btnBanner').addEventListener('click', () => inputBanner.click());
        inputBanner.addEventListener('change', () => pakaiBanner(inputBanner.files[0]));

        ['dragenter', 'dragover'].forEach(n => dropzone.addEventListener(n, e => {
            e.preventDefault();
            dropzone.classList.add('border-[#720011]/50');
        }));
        ['dragleave', 'drop'].forEach(n => dropzone.addEventListener(n, e => {
            e.preventDefault();
            dropzone.classList.remove('border-[#720011]/50');
        }));
        dropzone.addEventListener('drop', e => {
            const berkas = e.dataTransfer.files[0];
            if (!berkas) return;
            const dt = new DataTransfer();
            dt.items.add(berkas);
            inputBanner.files = dt.files;
            pakaiBanner(berkas);
        });

        // ===== Format kegiatan: ubah label lokasi =====
        const labelLokasi = document.getElementById('labelLokasi');
        const kolomLokasi = document.getElementById('lokasi');
        const ikonLokasi = document.getElementById('ikonLokasi');
        const svgPin = ikonLokasi.innerHTML;
        const svgVideo = '<svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>';

        function aturFormat() {
            const online = document.querySelector('input[name="format_kegiatan"]:checked').value === 'online';

            labelLokasi.innerHTML = (online ? 'Tautan Acara (Zoom / Meet / Live Stream)' : 'Alamat Lokasi &amp; Nama Tempat') + ' <span>*</span>';
            kolomLokasi.placeholder = online
                ? 'https://meet.google.com/xxx-xxxx-xxx'
                : 'Kroma Creative Hub, Jl. Panglima Polim No. 12, Melawai, Kebayoran Baru, Batam';
            ikonLokasi.innerHTML = online ? svgVideo : svgPin;
        }

        document.querySelectorAll('input[name="format_kegiatan"]').forEach(r => r.addEventListener('change', aturFormat));
        aturFormat();

        // ===== Biaya: tampilkan kolom harga bila Berbayar =====
        const blokHarga = document.getElementById('blokHarga');
        const kolomHarga = document.getElementById('harga');

        function aturBiaya() {
            const berbayar = document.querySelector('input[name="biaya"]:checked').value === 'berbayar';
            blokHarga.classList.toggle('hidden', !berbayar);
            kolomHarga.required = berbayar;
        }

        document.querySelectorAll('input[name="biaya"]').forEach(r => r.addEventListener('change', aturBiaya));
        aturBiaya();

        // ===== Daftar dinamis (Agenda, Pembicara, Perlengkapan) =====
        function aturDaftar({ wadah, tombolTambah, awal, buatItem, namaItem }) {
            let urut = 0;

            function nomori() {
                wadah.querySelectorAll('[data-item]').forEach((item, i) => {
                    item.querySelector('[data-nomor]').textContent = namaItem + ' ' + (i + 1);
                    item.querySelector('[data-hapus]').classList.toggle('hidden', wadah.children.length === 1);
                });
            }

            function tambah(data) {
                const item = buatItem(urut++, data || {});
                item.querySelector('[data-hapus]').addEventListener('click', () => {
                    item.remove();
                    nomori();
                });
                wadah.appendChild(item);
                nomori();
            }

            tombolTambah.addEventListener('click', () => tambah());
            (awal.length ? awal : [{}]).forEach(tambah);
        }

        const tombolHapus = '<button type="button" data-hapus class="text-[10px] font-semibold text-[#B4002B] hover:underline">Hapus</button>';

        // Agenda
        aturDaftar({
            wadah: document.getElementById('daftarAgenda'),
            tombolTambah: document.getElementById('tambahAgenda'),
            awal: @json(array_values(old('agenda', []))),
            namaItem: 'Agenda',
            buatItem: (i, d) => {
                const item = buatEl(
                    '<div data-item class="rounded-2xl border border-[#FFD6DB] bg-white p-4">'
                    + '<div class="flex items-center justify-between"><p data-nomor class="text-[11px] font-semibold"></p>' + tombolHapus + '</div>'
                    + '<div class="mt-2 grid gap-3 sm:grid-cols-2">'
                    + '<label><span class="' + kelasSub + '">Waktu Mulai - Selesai</span><input data-f="waktu" name="agenda[' + i + '][waktu]" type="text" placeholder="15:00 - 15:30" class="' + kelasInput + '"></label>'
                    + '<label><span class="' + kelasSub + '">Judul Sesi</span><input data-f="judul" name="agenda[' + i + '][judul]" type="text" placeholder="Welcoming, Registrasi &amp; Coffee Break" class="' + kelasInput + '"></label>'
                    + '</div>'
                    + '<label class="mt-3 block"><span class="' + kelasSub + '">Deskripsi Sesi</span><input data-f="deskripsi" name="agenda[' + i + '][deskripsi]" type="text" placeholder="Check-in e-tiket, pembagian name badge, dan sesi coffee tasting santai." class="' + kelasInput + '"></label>'
                    + '</div>'
                );
                item.querySelector('[data-f="waktu"]').value = d.waktu || '';
                item.querySelector('[data-f="judul"]').value = d.judul || '';
                item.querySelector('[data-f="deskripsi"]').value = d.deskripsi || '';
                return item;
            },
        });

        // Pembicara
        aturDaftar({
            wadah: document.getElementById('daftarPembicara'),
            tombolTambah: document.getElementById('tambahPembicara'),
            awal: @json(array_values(old('pembicara', []))),
            namaItem: 'Pembicara',
            buatItem: (i, d) => {
                const item = buatEl(
                    '<div data-item class="rounded-2xl border border-[#FFD6DB] bg-white p-4">'
                    + '<div class="flex items-center justify-between"><p data-nomor class="text-[11px] font-semibold"></p>' + tombolHapus + '</div>'
                    + '<div class="mt-2 grid gap-3 sm:grid-cols-2">'
                    + '<label><span class="' + kelasSub + '">Nama Lengkap</span><input data-f="nama" name="pembicara[' + i + '][nama]" type="text" placeholder="Ardiansyah Pratama" class="' + kelasInput + '"></label>'
                    + '<label><span class="' + kelasSub + '">Jabatan / Keahlian</span><input data-f="jabatan" name="pembicara[' + i + '][jabatan]" type="text" placeholder="Lead Brand Designer di Studio Kroma" class="' + kelasInput + '"></label>'
                    + '</div>'
                    + '<label class="mt-3 block"><span class="' + kelasSub + '">Bio Singkat</span><input data-f="bio" name="pembicara[' + i + '][bio]" type="text" placeholder="10+ tahun merancang identitas visual untuk brand global dan lokal." class="' + kelasInput + '"></label>'
                    + '<button type="button" data-foto class="mt-3 w-full rounded-xl bg-[#FFE3E3] py-3 text-[11px] font-semibold transition hover:bg-[#ffd3d3]">Unggah / Ganti Foto Pembicara</button>'
                    + '<input data-f="foto" name="pembicara[' + i + '][foto]" type="file" accept="image/png,image/jpeg,image/webp" class="sr-only" tabindex="-1">'
                    + '</div>'
                );
                item.querySelector('[data-f="nama"]').value = d.nama || '';
                item.querySelector('[data-f="jabatan"]').value = d.jabatan || '';
                item.querySelector('[data-f="bio"]').value = d.bio || '';

                const tombolFoto = item.querySelector('[data-foto]');
                const inputFoto = item.querySelector('[data-f="foto"]');
                tombolFoto.addEventListener('click', () => inputFoto.click());
                inputFoto.addEventListener('change', () => {
                    const berkas = inputFoto.files[0];
                    if (!berkas) return;

                    if (!tipeBoleh.includes(berkas.type) || berkas.size > batasUkuran) {
                        inputFoto.value = '';
                        tombolFoto.textContent = 'Foto harus PNG/JPG/WEBP maks. 5MB, coba lagi';
                        return;
                    }
                    tombolFoto.textContent = 'Foto: ' + berkas.name + ' (klik untuk ganti)';
                });
                return item;
            },
        });

        // Perlengkapan
        aturDaftar({
            wadah: document.getElementById('daftarPerlengkapan'),
            tombolTambah: document.getElementById('tambahPerlengkapan'),
            awal: @json(array_values(old('perlengkapan', []))),
            namaItem: 'Perlengkapan',
            buatItem: (i, d) => {
                const item = buatEl(
                    '<div data-item class="rounded-2xl border border-[#FFD6DB] bg-white p-4">'
                    + '<div class="flex items-center justify-between"><p data-nomor class="text-[11px] font-semibold"></p>' + tombolHapus + '</div>'
                    + '<div class="mt-2 grid gap-3 sm:grid-cols-2">'
                    + '<label><span class="' + kelasSub + '">Nama Perlengkapan</span><input data-f="nama" name="perlengkapan[' + i + '][nama]" type="text" placeholder="Laptop / Portofolio Fisik" class="' + kelasInput + '"></label>'
                    + '<label><span class="' + kelasSub + '">Keterangan</span><input data-f="ket" name="perlengkapan[' + i + '][ket]" type="text" placeholder="Bawa tablet, laptop, atau cetak karya terbaikmu untuk sesi review." class="' + kelasInput + '"></label>'
                    + '</div>'
                    + '</div>'
                );
                item.querySelector('[data-f="nama"]').value = d.nama || '';
                item.querySelector('[data-f="ket"]').value = d.ket || '';
                return item;
            },
        });

        // ===== Cek sebelum kirim: banner wajib =====
        document.getElementById('formKegiatan').addEventListener('submit', (e) => {
            if (!inputBanner.files.length) {
                e.preventDefault();
                tampilkanPesanBanner('Foto banner kegiatan wajib diunggah.');
                dropzone.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        });
    </script>
       {{-- SCRIPT AUTOCOMPLETE LOKASI (Pakai Nominatim / OpenStreetMap) --}}
<script>
document.addEventListener('DOMContentLoaded', () => {
    const input = document.getElementById('lokasi');
    const dropdown = document.getElementById('saran-lokasi');

    if (!input || !dropdown) return;

    let timer;
    let controller;

    input.addEventListener('input', () => {
        clearTimeout(timer);
        if (controller) controller.abort();

        const keyword = input.value.trim();

        if (keyword.length < 3) {
            dropdown.classList.add('hidden');
            dropdown.replaceChildren();
            return;
        }

        timer = setTimeout(async () => {
            controller = new AbortController();
            dropdown.replaceChildren();

            const loading = document.createElement('div');
            loading.className = 'px-4 py-3 text-sm text-[#720011]';
            loading.textContent = 'Mencari lokasi...';
            dropdown.appendChild(loading);
            dropdown.classList.remove('hidden');

            try {
                // Pakai Nominatim OpenStreetMap (Lebih kaya data POI seperti hotel)
                const url = new URL('https://nominatim.openstreetmap.org/search');
                url.searchParams.set('q', keyword);
                url.searchParams.set('format', 'json');
                url.searchParams.set('addressdetails', '1');
                url.searchParams.set('limit', '6');
                url.searchParams.set('countrycodes', 'id'); // Fokus Indonesia (opsional)

                const response = await fetch(url, { 
                    signal: controller.signal,
                    headers: {
                        'Accept-Language': 'id-ID,id;q=0.9' // Biar hasilnya bahasa Indonesia
                    }
                });
                
                if (!response.ok) throw new Error('Gagal mencari lokasi');

                const result = await response.json();
                dropdown.replaceChildren();

                result.forEach(item => {
                    // Ambil nama utama (bisa nama hotel, jalan, atau kota)
                    const name = item.name || item.display_name.split(',')[0];
                    
                    // Ambil detail alamat di bawahnya
                    const detail = item.display_name;

                    const button = document.createElement('button');
                    button.type = 'button';
                    button.className = 'block w-full px-4 py-3 text-left hover:bg-[#FFF0F2]';

                    const title = document.createElement('span');
                    title.className = 'block text-sm font-semibold text-[#4A0510]';
                    title.textContent = name;

                    const subtitle = document.createElement('span');
                    subtitle.className = 'mt-1 block text-xs text-[#720011]/80 line-clamp-1';
                    subtitle.textContent = detail;

                    button.append(title, subtitle);
                    button.addEventListener('click', () => {
                        // Kalau dipilih, isi dengan nama + alamat lengkap
                        input.value = item.display_name;
                        dropdown.classList.add('hidden');
                        dropdown.replaceChildren();
                    });

                    dropdown.appendChild(button);
                });

                if (!dropdown.children.length) {
                    const empty = document.createElement('div');
                    empty.className = 'px-4 py-3 text-sm text-[#720011]/80';
                    empty.textContent = 'Lokasi tidak ditemukan.';
                    dropdown.appendChild(empty);
                }
            } catch (error) {
                if (error.name === 'AbortError') return;
                dropdown.replaceChildren();
                const message = document.createElement('div');
                message.className = 'px-4 py-3 text-sm text-[#720011]/80';
                message.textContent = 'Saran lokasi tidak tersedia. Coba lagi.';
                dropdown.appendChild(message);
            }
        }, 800); // Delay 800ms biar nggak kena rate limit API gratisan
    });

    document.addEventListener('click', event => {
        if (!dropdown.contains(event.target) && event.target !== input) {
            dropdown.classList.add('hidden');
        }
    });

    input.addEventListener('keydown', event => {
        if (event.key === 'Escape') dropdown.classList.add('hidden');
    });
});
</script>
</body>
</html>