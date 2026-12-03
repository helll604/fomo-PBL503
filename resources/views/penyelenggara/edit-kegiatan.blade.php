@php
    $k = $kegiatan ?? [];
    $nilai = fn ($kunci, $bawaan = '') => old($kunci, $k[$kunci] ?? $bawaan);

    $daftarKategori = ['Teknologi & Teknik', 'Karier & Bisnis', 'Kreatif & Gaya Hidup', 'Edukasi & Soft Skills', 'Lainnya'];
    $kategoriTersimpan = $nilai('kategori', 'Kreatif & Gaya Hidup');
    if (! in_array($kategoriTersimpan, $daftarKategori, true)) {
        array_unshift($daftarKategori, $kategoriTersimpan);
    }

    $hargaTersimpan = (int) ($k['harga'] ?? 0);
    $formatTersimpan = $nilai('format_kegiatan', $k['format'] ?? 'offline');
    $visibilitasTersimpan = $nilai('visibilitas', 'publik');
    $biayaTersimpan = $nilai('biaya', $hargaTersimpan > 0 ? 'berbayar' : 'gratis');
    $bannerLama = ! empty($k['gambar']) ? asset($k['gambar']) : '';

    $kelasLabel = 'mb-1.5 block text-[13px] font-semibold text-[#720011]';
    $kelasSub = 'mb-1 block text-[10px] text-[#720011]/80';
    $kelasInput = 'w-full rounded-xl border border-transparent bg-[#FFEDEE] px-4 py-3.5 text-xs text-[#4A0510] outline-none transition placeholder:text-[#C98A95] focus:border-[#720011]/40 focus:bg-white';
    $kelasError = 'mt-1.5 text-[11px] font-semibold text-[#B4002B]';

    $ic = [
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
        'panah-kanan' => 'M14 5l7 7m0 0l-7 7m7-7H3',
        'uang' => 'M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z',
        'info' => 'M12 21a9 9 0 100-18 9 9 0 000 18zM12 8v.01M11 12h1v4h1',
    ];

    $ikon = function ($nama, $kelas = 'h-4 w-4', $tebal = '1.8') use ($ic) {
        if (! isset($ic[$nama])) return '';
        return '<svg class="' . $kelas . '" fill="none" stroke="currentColor" stroke-width="' . $tebal . '" viewBox="0 0 24 24">'
            . '<path stroke-linecap="round" stroke-linejoin="round" d="' . $ic[$nama] . '"/></svg>';
    };
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FOMO - Edit Kegiatan</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        input[type="date"]::-webkit-calendar-picker-indicator {
            background: transparent;
            bottom: 0; color: transparent; cursor: pointer;
            height: auto; left: 0; position: absolute;
            right: 0; top: 0; width: auto;
        }
        @keyframes slideDown { from { opacity:0; transform:translateY(-8px); } to { opacity:1; transform:translateY(0); } }
        .anim-slide-down { animation: slideDown .22s cubic-bezier(.22,1,.36,1) both; }
        .btn-press:active { transform: scale(.96); }
    </style>
</head>

<body class="flex min-h-screen flex-col bg-[#FFE9EB] font-['Plus_Jakarta_Sans'] text-[#720011] antialiased">

    @include('penyelenggara.navbar-penyelenggara', ['menuAktif' => 'kegiatan'])

    <main class="mx-auto w-full max-w-[832px] flex-1 px-4 py-8 sm:px-6">

        <a href="{{ route('penyelenggara.kegiatan') }}" class="inline-flex items-center gap-2 text-xs font-semibold transition hover:underline">
            {!! $ikon('kembali', 'h-3.5 w-3.5', '2') !!} Kembali
        </a>

        <h1 class="mt-5 text-[32px] font-extrabold leading-tight tracking-tight">Edit Kegiatan</h1>
        <p class="mt-1.5 max-w-xl text-xs leading-relaxed text-[#720011]/80">
            Lengkapi detail informasi acara, kuota peserta, dan tiket untuk mulai mengundang komunitasmu.
        </p>

        @if (session('error'))
            <div class="mt-5 rounded-xl bg-[#FFE3E3] px-4 py-3 text-xs font-semibold text-[#B4002B]">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div class="mt-5 rounded-xl bg-[#FFE3E3] px-4 py-3 text-xs font-semibold text-[#B4002B]">
                Ada isian yang belum sesuai. Periksa kembali kolom yang ditandai merah.
            </div>
        @endif

        <form action="{{ route('penyelenggara.kegiatan.update', $k['slug'] ?? '') }}" method="POST" enctype="multipart/form-data" id="formKegiatan"
              class="mt-6 rounded-3xl bg-white p-6 shadow-[0_10px_30px_rgba(114,0,17,0.06)] sm:p-10">
            @csrf
            @method('PUT')

            <div class="space-y-7">
                {{-- 1. Judul --}}
                <div>
                    <div class="flex items-end justify-between gap-3">
                        <label for="judul" class="{{ $kelasLabel }} !mb-0">Judul Kegiatan <span>*</span></label>
                        <span class="text-[10px] text-[#720011]/80"><span id="hitungJudul">0</span> / 80 karakter</span>
                    </div>
                    <input type="text" id="judul" name="judul" maxlength="80" required value="{{ $nilai('judul') }}" placeholder="Meetup Komunitas Kreatif: Sesi Kolaborasi & Portofolio Review" class="{{ $kelasInput }} mt-1.5">
                    @error('judul') <p class="{{ $kelasError }}">{{ $message }}</p> @enderror
                </div>

                {{-- 2. Deskripsi --}}
                <div>
                    <div class="flex items-end justify-between gap-3">
                        <label for="deskripsi" class="{{ $kelasLabel }} !mb-0">Deskripsi Kegiatan <span>*</span></label>
                        <span class="hidden text-right text-[10px] text-[#720011]/80 sm:block">Jelaskan konsep, agenda, dan hal menarik dari kegiatanmu.</span>
                    </div>
                    <textarea id="deskripsi" name="deskripsi" rows="10" required placeholder="Kumpul santai kolaborasi desainer, seniman, dan penggiat visual untuk berbagi proyek masa depan." class="{{ $kelasInput }} mt-1.5 min-h-[250px] resize-y leading-relaxed">{{ $nilai('deskripsi') }}</textarea>
                    @error('deskripsi') <p class="{{ $kelasError }}">{{ $message }}</p> @enderror
                </div>

                {{-- 3. Banner --}}
                <div>
                    <label class="{{ $kelasLabel }}">Foto Banner Kegiatan <span>*</span></label>
                    <div id="dropzone" class="flex min-h-[220px] flex-col items-center justify-center rounded-2xl border-2 border-dashed border-transparent bg-[#FFEDEE] px-6 py-8 text-center transition">
                        <img id="bannerPratinjau" src="{{ $bannerLama }}" alt="Pratinjau banner" class="mb-4 {{ $bannerLama ? '' : 'hidden' }} max-h-[200px] w-full max-w-md rounded-xl object-cover">
                        <span id="bannerIkon" class="{{ $bannerLama ? 'hidden' : 'flex' }} h-12 w-12 items-center justify-center rounded-full bg-[#FFD6DB]">
                            {!! $ikon('kamera', 'h-6 w-6') !!}
                        </span>
                        <p id="bannerJudul" class="mt-4 text-sm font-bold">{{ $bannerLama ? 'Banner saat ini' : 'Unggah Foto Kegiatan' }}</p>
                        <p id="bannerKet" class="mt-1 text-[10px] text-[#720011]/80">
                            {{ $bannerLama ? 'Kosongkan jika tidak ingin mengganti banner' : 'Format PNG, JPG atau WEBP (Maksimal 5MB, rasio rekomendasi 16:9)' }}
                        </p>
                        <button type="button" id="btnBanner" class="mt-4 inline-flex items-center gap-1.5 rounded-full bg-white px-4 py-2 text-[11px] font-semibold shadow-sm transition hover:bg-[#FFF8F7]">
                            {!! $ikon('unggah', 'h-3 w-3', '2') !!}
                            <span id="btnBannerTeks">{{ $bannerLama ? 'Ganti Berkas' : 'Pilih Berkas' }}</span>
                        </button>
                        <input type="file" id="inputBanner" name="banner" accept="image/png,image/jpeg,image/webp" class="sr-only" tabindex="-1">
                    </div>
                    <p id="pesanBanner" class="{{ $kelasError }} {{ $errors->has('banner') ? '' : 'hidden' }}">{{ $errors->first('banner') }}</p>
                </div>

                {{-- 4. Format --}}
                <div>
                    <label class="{{ $kelasLabel }}">Format Kegiatan <span>*</span></label>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <label class="relative cursor-pointer">
                            <input type="radio" name="format_kegiatan" value="offline" class="peer sr-only" {{ $formatTersimpan === 'offline' ? 'checked' : '' }}>
                            <div class="flex items-center gap-3 rounded-xl border-2 border-transparent bg-[#FFEDEE] p-3.5 pr-10 transition peer-checked:border-[#720011] peer-checked:bg-white">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-white">{!! $ikon('pin', 'h-4 w-4') !!}</span>
                                <span>
                                    <span class="block text-xs font-bold">Offline (Tatap Muka)</span>
                                    <span class="block text-[10px] text-[#720011]/80">Berkumpul di lokasi fisik bersama</span>
                                </span>
                            </div>
                            <span class="absolute right-3 top-1/2 hidden h-5 w-5 -translate-y-1/2 items-center justify-center rounded-full bg-[#720011] text-white peer-checked:flex">{!! $ikon('cek', 'h-3 w-3', '3') !!}</span>
                        </label>
                        <label class="relative cursor-pointer">
                            <input type="radio" name="format_kegiatan" value="online" class="peer sr-only" {{ $formatTersimpan === 'online' ? 'checked' : '' }}>
                            <div class="flex items-center gap-3 rounded-xl border-2 border-transparent bg-[#FFEDEE] p-3.5 pr-10 transition peer-checked:border-[#720011] peer-checked:bg-white">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-white">{!! $ikon('video', 'h-4 w-4') !!}</span>
                                <span>
                                    <span class="block text-xs font-bold">Online (Virtual)</span>
                                    <span class="block text-[10px] text-[#720011]/80">Akses via Zoom, Meet, atau live stream</span>
                                </span>
                            </div>
                            <span class="absolute right-3 top-1/2 hidden h-5 w-5 -translate-y-1/2 items-center justify-center rounded-full bg-[#720011] text-white peer-checked:flex">{!! $ikon('cek', 'h-3 w-3', '3') !!}</span>
                        </label>
                    </div>
                    @error('format_kegiatan') <p class="{{ $kelasError }}">{{ $message }}</p> @enderror
                </div>

                {{-- 5. Lokasi --}}
                <div>
                    <label for="lokasi" id="labelLokasi" class="{{ $kelasLabel }}">Alamat Lokasi &amp; Nama Tempat <span>*</span></label>
                    <div class="relative">
                        <span id="ikonLokasi" class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-[#720011]">{!! $ikon('pin', 'h-4 w-4') !!}</span>
                        <input type="text" id="lokasi" name="lokasi" required value="{{ $nilai('lokasi') }}" placeholder="Kroma Creative Hub, Jl. Panglima Polim No. 12, Melawai, Kebayoran Baru, Batam" class="{{ $kelasInput }} pl-11">
                    </div>
                    @error('lokasi') <p class="{{ $kelasError }}">{{ $message }}</p> @enderror
                </div>

                {{-- 6. Jadwal (Custom Kalender) --}}
                <div>
                    <label class="{{ $kelasLabel }}">Jadwal Pelaksanaan <span>*</span></label>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <span class="{{ $kelasSub }}">Tanggal Kegiatan</span>
                            <div class="relative">
                                <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-[#720011] z-20">{!! $ikon('kalender', 'h-4 w-4') !!}</span>
                                <input type="date" id="inputTanggal" name="tanggal" required value="{{ old('tanggal', $k['tanggal_iso'] ?? '') }}" aria-label="Tanggal kegiatan" class="{{ $kelasInput }} relative z-10 cursor-pointer pl-11 text-transparent">
                                <div id="tampilanTanggal" class="pointer-events-none absolute left-11 top-1/2 z-20 -translate-y-1/2 text-xs text-[#4A0510]">{{ $k['tanggal_iso'] ? \Carbon\Carbon::parse($k['tanggal_iso'])->format('d/m/Y') : '10/04/2025' }}</div>
                                
                                <div id="panelKalender" class="anim-slide-down absolute left-0 top-[52px] z-50 hidden w-[264px] max-w-[calc(100vw-2rem)] rounded-2xl border border-[#720011]/10 bg-white p-4 shadow-xl">
                                    <div class="flex items-center justify-between">
                                        <button type="button" id="bulanPrev" class="btn-press flex h-7 w-7 items-center justify-center rounded-full text-lg leading-none hover:bg-[#FFE3E3]">‹</button>
                                        <p id="judulBulan" class="text-xs font-bold"></p>
                                        <button type="button" id="bulanNext" class="btn-press flex h-7 w-7 items-center justify-center rounded-full text-lg leading-none hover:bg-[#FFE3E3]">›</button>
                                    </div>
                                    <div class="mt-3 grid grid-cols-7 text-center text-[10px] font-semibold text-[#720011]/60">
                                        <span>Sen</span><span>Sel</span><span>Rab</span><span>Kam</span><span>Jum</span><span>Sab</span><span>Min</span>
                                    </div>
                                    <div id="gridTanggal" class="mt-1 grid grid-cols-7 place-items-center gap-y-1 text-[11px]"></div>
                                </div>
                            </div>
                            @error('tanggal') <p class="{{ $kelasError }}">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <span class="{{ $kelasSub }}">Waktu Mulai &amp; Selesai</span>
                            <div class="flex items-center gap-2 rounded-xl border border-transparent bg-[#FFEDEE] px-4 py-2.5 transition focus-within:border-[#720011]/40 focus-within:bg-white">
                                <span class="text-[#720011]">{!! $ikon('jam', 'h-4 w-4') !!}</span>
                                <input type="time" name="waktu_mulai" required value="{{ $nilai('waktu_mulai', '15:00') }}" aria-label="Waktu mulai" class="min-w-0 flex-1 bg-transparent py-1 text-xs text-[#4A0510] outline-none">
                                <span class="text-xs text-[#720011]/60">-</span>
                                <input type="time" name="waktu_selesai" required value="{{ $nilai('waktu_selesai', '18:00') }}" aria-label="Waktu selesai" class="min-w-0 flex-1 bg-transparent py-1 text-xs text-[#4A0510] outline-none">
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
                            <input type="radio" name="visibilitas" value="publik" class="peer sr-only" {{ $visibilitasTersimpan === 'publik' ? 'checked' : '' }}>
                            <div class="h-full rounded-xl border-2 border-transparent bg-[#FFEDEE] p-3.5 pr-10 transition peer-checked:border-[#720011] peer-checked:bg-white">
                                <p class="flex items-center gap-2 text-xs font-bold">{!! $ikon('globe', 'h-3.5 w-3.5') !!} Publik</p>
                                <p class="mt-1.5 text-[10px] leading-relaxed text-[#720011]/80">Tampil di halaman Jelajah FOMO &amp; dapat dicari oleh siapa saja di direktori komunitas.</p>
                            </div>
                            <span class="absolute right-3 top-3.5 hidden h-5 w-5 items-center justify-center rounded-full bg-[#720011] text-white peer-checked:flex">{!! $ikon('cek', 'h-3 w-3', '3') !!}</span>
                        </label>
                        <label class="relative cursor-pointer">
                            <input type="radio" name="visibilitas" value="privat" class="peer sr-only" {{ $visibilitasTersimpan === 'privat' ? 'checked' : '' }}>
                            <div class="h-full rounded-xl border-2 border-transparent bg-[#FFEDEE] p-3.5 pr-10 transition peer-checked:border-[#720011] peer-checked:bg-white">
                                <p class="flex items-center gap-2 text-xs font-bold">{!! $ikon('gembok', 'h-3.5 w-3.5') !!} Privat</p>
                                <p class="mt-1.5 text-[10px] leading-relaxed text-[#720011]/80">Hanya bisa diakses oleh orang yang memiliki tautan langsung (cocok untuk gathering internal).</p>
                            </div>
                            <span class="absolute right-3 top-3.5 hidden h-5 w-5 items-center justify-center rounded-full bg-[#720011] text-white peer-checked:flex">{!! $ikon('cek', 'h-3 w-3', '3') !!}</span>
                        </label>
                    </div>
                    @error('visibilitas') <p class="{{ $kelasError }}">{{ $message }}</p> @enderror
                </div>

                {{-- 8. Biaya --}}
                <div>
                    <label class="{{ $kelasLabel }}">Biaya &amp; Tiket Masuk <span>*</span></label>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <label class="cursor-pointer">
                            <input type="radio" name="biaya" value="gratis" class="peer sr-only" {{ $biayaTersimpan === 'gratis' ? 'checked' : '' }}>
                            <div class="rounded-full border-2 border-[#720011] bg-white py-3 text-center text-xs font-bold text-[#720011] transition peer-checked:bg-[#720011] peer-checked:text-white">
                                Gratis (Rp 0)
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="biaya" value="berbayar" class="peer sr-only" {{ $biayaTersimpan === 'berbayar' ? 'checked' : '' }}>
                            <div class="rounded-full border-2 border-[#720011] bg-white py-3 text-center text-xs font-bold text-[#720011] transition peer-checked:bg-[#720011] peer-checked:text-white">
                                Berbayar (Tiket FOMO Pay)
                            </div>
                        </label>
                    </div>

                    <div id="blokHarga" class="mt-4 hidden rounded-2xl bg-[#FFE9EB] p-5">
                        <p class="flex items-center gap-2 text-[13px] font-bold text-[#720011]">{!! $ikon('uang', 'h-4 w-4') !!} Pengaturan Rekening &amp; Harga Tiket</p>
                        <label for="harga" class="{{ $kelasSub }} mt-4">Harga Tiket per Peserta <span>*</span></label>
                        <div class="flex items-center gap-3 rounded-xl bg-white px-4 py-3.5">
                            <span class="text-xs font-bold text-[#720011]">Rp</span>
                            <input type="number" id="harga" name="harga" min="1000" step="500" value="{{ old('harga', $hargaTersimpan > 0 ? $hargaTersimpan : '') }}" placeholder="50000" class="min-w-0 flex-1 bg-transparent text-xs text-[#4A0510] outline-none placeholder:text-[#C98A95]">
                        </div>
                        @error('harga') <p class="{{ $kelasError }}">{{ $message }}</p> @enderror
                        <div class="mt-4 flex items-start gap-2.5 rounded-xl bg-[#FFE3E3] px-4 py-3 text-[11px] leading-relaxed text-[#720011]">
                            <span class="mt-0.5 shrink-0">{!! $ikon('info', 'h-3.5 w-3.5') !!}</span>
                            <p>Dana tiket akan ditampung sementara oleh sistem FOMO dan otomatis dicairkan ke rekening host H+1 setelah acara terlaksana.</p>
                        </div>
                    </div>
                </div>

                {{-- 9. Kuota --}}
                <div>
                    <label for="kuota" class="{{ $kelasLabel }}">Kuota Peserta <span>*</span></label>
                    <div class="flex items-center gap-3">
                        <div class="relative w-36">
                            <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-[#720011]">{!! $ikon('peserta', 'h-4 w-4') !!}</span>
                            <input type="number" id="kuota" name="kuota" min="1" required value="{{ $nilai('kuota', 50) }}" class="{{ $kelasInput }} pl-11">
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
                        <select name="kategori" required class="{{ $kelasInput }} appearance-none pr-10">
                            @foreach ($daftarKategori as $kat)
                                <option value="{{ $kat }}" {{ $kategoriTersimpan === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                            @endforeach
                        </select>
                        <span class="pointer-events-none absolute right-4 top-1/2 -translate-y-1/2">
                            <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6"/></svg>
                        </span>
                    </div>
                    <p class="mt-2 text-[10px] text-[#720011]/80">Label "Gratis" ditampilkan otomatis berdasarkan pilihan biaya tiket.</p>
                    @error('kategori') <p class="{{ $kelasError }}">{{ $message }}</p> @enderror
                </div>

                {{-- 11. Rundown Agenda --}}
                <div>
                    <label class="{{ $kelasLabel }}">Rundown Agenda</label>
                    <div id="daftarAgenda" class="space-y-3">
                        @if(!empty($k['agenda']))
                            @foreach($k['agenda'] as $i => $ag)
                                <div class="rounded-xl border border-[#FFE3E3] bg-[#FFF0F1] p-3" id="agenda-lama-{{ $i }}">
                                    <div class="flex justify-between items-center mb-2">
                                        <span class="text-[10px] font-bold text-[#720011]">Agenda #{{ $i + 1 }}</span>
                                        <button type="button" onclick="document.getElementById('agenda-lama-{{ $i }}').remove()" class="text-[10px] font-bold text-[#B4002B] hover:underline">Hapus</button>
                                    </div>
                                    <input type="text" name="agenda[{{ $i }}][jam]" value="{{ $ag['jam'] ?? '' }}" placeholder="15:00 - 15:30" class="w-full rounded-lg border-transparent bg-white px-3 py-2 text-xs mb-2 outline-none focus:ring-1 focus:ring-[#720011]">
                                    <input type="text" name="agenda[{{ $i }}][judul]" value="{{ $ag['judul'] ?? '' }}" placeholder="Judul Agenda" class="w-full rounded-lg border-transparent bg-white px-3 py-2 text-xs mb-2 outline-none focus:ring-1 focus:ring-[#720011]">
                                    <input type="text" name="agenda[{{ $i }}][deskripsi]" value="{{ $ag['deskripsi'] ?? '' }}" placeholder="Deskripsi singkat..." class="w-full rounded-lg border-transparent bg-white px-3 py-2 text-xs outline-none focus:ring-1 focus:ring-[#720011]">
                                </div>
                            @endforeach
                        @endif
                    </div>
                    <button type="button" id="tambahAgenda" class="mt-3 w-full rounded-xl bg-[#FFE3E3] py-3 text-[11px] font-semibold transition hover:bg-[#ffd3d3]">+ Tambah Agenda</button>
                </div>

                                {{-- 12. Pembicara --}}
                <div>
                    <label class="{{ $kelasLabel }}">Pembicara &amp; Mentor</label>
                    <div id="daftarPembicara" class="space-y-3">
                        @if(!empty($k['speakers']))
                            @foreach($k['speakers'] as $i => $sp)
                                <div class="rounded-xl border border-[#FFE3E3] bg-[#FFF0F1] p-4" id="pembicara-lama-{{ $i }}">
                                    <div class="flex justify-between items-center mb-3">
                                        <span class="text-[11px] font-bold text-[#720011]">Pembicara #{{ $i + 1 }}</span>
                                        <button type="button" onclick="document.getElementById('pembicara-lama-{{ $i }}').remove()" class="text-[10px] font-bold text-[#B4002B] hover:underline">Hapus</button>
                                    </div>
                                    
                                    {{-- Preview Foto Pembicara Lama --}}
                                    <div class="mb-3">
                                        @if(!empty($sp['foto']))
                                            <img src="{{ asset('storage/' . $sp['foto']) }}" alt="Foto {{ $sp['nama'] }}" class="h-16 w-16 object-cover rounded-full border border-[#FBD5DD]">
                                        @else
                                            <div class="flex h-16 w-16 items-center justify-center rounded-full bg-[#FFE4E6] text-[#75000F] font-bold text-lg">
                                                {{ strtoupper(substr($sp['nama'] ?? 'P', 0, 2)) }}
                                            </div>
                                        @endif
                                    </div>

                                    <div class="grid gap-3 sm:grid-cols-2 mb-3">
                                        <input type="text" name="pembicara[{{ $i }}][nama]" value="{{ $sp['nama'] ?? '' }}" placeholder="Nama Pembicara" class="w-full rounded-lg border-transparent bg-white px-3 py-2 text-xs outline-none focus:ring-1 focus:ring-[#720011]">
                                        <input type="text" name="pembicara[{{ $i }}][jabatan]" value="{{ $sp['jabatan'] ?? '' }}" placeholder="Jabatan / Spesialisasi" class="w-full rounded-lg border-transparent bg-white px-3 py-2 text-xs outline-none focus:ring-1 focus:ring-[#720011]">
                                    </div>
                                    <input type="text" name="pembicara[{{ $i }}][bio]" value="{{ $sp['bio'] ?? '' }}" placeholder="Bio singkat" class="w-full rounded-lg border-transparent bg-white px-3 py-2 text-xs mb-3 outline-none focus:ring-1 focus:ring-[#720011]">
                                    
                                    {{-- Input Ganti Foto --}}
                                    <div>
                                        <label class="text-[10px] text-[#720011]/70 block mb-1">Ganti Foto Pembicara (Opsional)</label>
                                        <input type="file" name="pembicara[{{ $i }}][foto]" accept="image/png,image/jpeg,image/webp" class="w-full text-xs file:mr-3 file:rounded-full file:border-0 file:bg-[#FFE3E3] file:px-3 file:py-1.5 file:text-[10px] file:font-semibold file:text-[#720011] hover:file:bg-[#ffd3d3]">
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </div>
                    <button type="button" id="tambahPembicara" class="mt-3 w-full rounded-xl bg-[#FFE3E3] py-3 text-[11px] font-semibold transition hover:bg-[#ffd3d3]">+ Tambah Pembicara</button>
                </div>

                {{-- 13. Perlengkapan --}}
                <div>
                    <label class="{{ $kelasLabel }}">Hal yang Perlu Disiapkan</label>
                    <div id="daftarPerlengkapan" class="space-y-3">
                        @if(!empty($k['requirements']))
                            @foreach($k['requirements'] as $i => $req)
                                <div class="rounded-xl border border-[#FFE3E3] bg-[#FFF0F1] p-3" id="perlengkapan-lama-{{ $i }}">
                                    <div class="flex justify-between items-center mb-2">
                                        <span class="text-[10px] font-bold text-[#720011]">Perlengkapan #{{ $i + 1 }}</span>
                                        <button type="button" onclick="document.getElementById('perlengkapan-lama-{{ $i }}').remove()" class="text-[10px] font-bold text-[#B4002B] hover:underline">Hapus</button>
                                    </div>
                                    {{-- PERBAIKAN: $req diubah jadi String jika bentuknya Array --}}
                                    <input type="text" name="perlengkapan[{{ $i }}]" value="{{ is_array($req) ? implode(', ', $req) : $req }}" placeholder="Contoh: Laptop & Alat Tulis" class="w-full rounded-lg border-transparent bg-white px-3 py-2 text-xs outline-none focus:ring-1 focus:ring-[#720011]">
                                </div>
                            @endforeach
                        @endif
                    </div>
                    <button type="button" id="tambahPerlengkapan" class="mt-3 w-full rounded-xl bg-[#FFE3E3] py-3 text-[11px] font-semibold transition hover:bg-[#ffd3d3]">+ Tambah Perlengkapan</button>
                </div>

                <div class="border-t border-[#FFE3E3] pt-6">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-end">
                        <a href="{{ route('penyelenggara.kegiatan') }}" class="rounded-full border border-[#720011] px-6 py-3 text-center text-xs font-bold text-[#720011] transition hover:bg-[#FFE3E3]">Batal</a>
                        <button type="submit" class="rounded-full bg-[#720011] px-8 py-3 text-center text-xs font-bold text-white transition hover:bg-[#5E000C] btn-press">Simpan Perubahan</button>
                    </div>
                </div>
            </div>
        </form>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const radiosBiaya = document.querySelectorAll('input[name="biaya"]');
            const blokHarga = document.getElementById('blokHarga');
            
            const toggleHarga = () => {
                const checked = document.querySelector('input[name="biaya"]:checked').value;
                if(checked === 'berbayar') {
                    blokHarga.classList.remove('hidden');
                } else {
                    blokHarga.classList.add('hidden');
                }
            };
            radiosBiaya.forEach(r => r.addEventListener('change', toggleHarga));
            toggleHarga();
        });

        let countAgenda = {{ count($k['agenda'] ?? []) }};
        document.getElementById('tambahAgenda').addEventListener('click', () => {
            const html = `
                <div class="rounded-xl border border-[#FFE3E3] bg-[#FFF0F1] p-3" id="agenda-${countAgenda}">
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-[10px] font-bold text-[#720011]">Agenda #${countAgenda + 1}</span>
                        <button type="button" onclick="document.getElementById('agenda-${countAgenda}').remove()" class="text-[10px] font-bold text-[#B4002B] hover:underline">Hapus</button>
                    </div>
                    <input type="text" name="agenda[${countAgenda}][jam]" placeholder="15:00 - 15:30" class="w-full rounded-lg border-transparent bg-white px-3 py-2 text-xs mb-2 outline-none focus:ring-1 focus:ring-[#720011]">
                    <input type="text" name="agenda[${countAgenda}][judul]" placeholder="Judul Agenda" class="w-full rounded-lg border-transparent bg-white px-3 py-2 text-xs mb-2 outline-none focus:ring-1 focus:ring-[#720011]">
                    <input type="text" name="agenda[${countAgenda}][deskripsi]" placeholder="Deskripsi singkat..." class="w-full rounded-lg border-transparent bg-white px-3 py-2 text-xs outline-none focus:ring-1 focus:ring-[#720011]">
                </div>`;
            document.getElementById('daftarAgenda').insertAdjacentHTML('beforeend', html);
            countAgenda++;
        });

                let countPembicara = {{ count($k['speakers'] ?? []) }};
        document.getElementById('tambahPembicara').addEventListener('click', () => {
            const html = `
                <div class="rounded-xl border border-[#FFE3E3] bg-[#FFF0F1] p-4" id="pembicara-${countPembicara}">
                    <div class="flex justify-between items-center mb-3">
                        <span class="text-[11px] font-bold text-[#720011]">Pembicara #${countPembicara + 1}</span>
                        <button type="button" onclick="document.getElementById('pembicara-${countPembicara}').remove()" class="text-[10px] font-bold text-[#B4002B] hover:underline">Hapus</button>
                    </div>
                    <div class="grid gap-3 sm:grid-cols-2 mb-3">
                        <input type="text" name="pembicara[${countPembicara}][nama]" placeholder="Nama Pembicara" class="w-full rounded-lg border-transparent bg-white px-3 py-2 text-xs outline-none focus:ring-1 focus:ring-[#720011]">
                        <input type="text" name="pembicara[${countPembicara}][jabatan]" placeholder="Jabatan / Spesialisasi" class="w-full rounded-lg border-transparent bg-white px-3 py-2 text-xs outline-none focus:ring-1 focus:ring-[#720011]">
                    </div>
                    <input type="text" name="pembicara[${countPembicara}][bio]" placeholder="Bio singkat" class="w-full rounded-lg border-transparent bg-white px-3 py-2 text-xs mb-3 outline-none focus:ring-1 focus:ring-[#720011]">
                    <div>
                        <label class="text-[10px] text-[#720011]/70 block mb-1">Upload Foto Pembicara</label>
                        <input type="file" name="pembicara[${countPembicara}][foto]" accept="image/png,image/jpeg,image/webp" class="w-full text-xs file:mr-3 file:rounded-full file:border-0 file:bg-[#FFE3E3] file:px-3 file:py-1.5 file:text-[10px] file:font-semibold file:text-[#720011] hover:file:bg-[#ffd3d3]">
                    </div>
                </div>`;
            document.getElementById('daftarPembicara').insertAdjacentHTML('beforeend', html);
            countPembicara++;
        });
        
        let countPerlengkapan = {{ count($k['requirements'] ?? []) }};
        document.getElementById('tambahPerlengkapan').addEventListener('click', () => {
            const html = `
                <div class="rounded-xl border border-[#FFE3E3] bg-[#FFF0F1] p-3" id="perlengkapan-${countPerlengkapan}">
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-[10px] font-bold text-[#720011]">Perlengkapan #${countPerlengkapan + 1}</span>
                        <button type="button" onclick="document.getElementById('perlengkapan-${countPerlengkapan}').remove()" class="text-[10px] font-bold text-[#B4002B] hover:underline">Hapus</button>
                    </div>
                    <input type="text" name="perlengkapan[${countPerlengkapan}]" placeholder="Contoh: Laptop & Alat Tulis" class="w-full rounded-lg border-transparent bg-white px-3 py-2 text-xs outline-none focus:ring-1 focus:ring-[#720011]">
                </div>`;
            document.getElementById('daftarPerlengkapan').insertAdjacentHTML('beforeend', html);
            countPerlengkapan++;
        });
    </script>
</body>
</html>