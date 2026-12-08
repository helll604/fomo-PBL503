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
    $bannerLama = ! empty($k['gambar'])
        ? (preg_match('~^https?://~i', $k['gambar']) ? $k['gambar'] : asset($k['gambar']))
        : '';

    $kelasLabel = 'mb-1.5 block text-[13px] font-semibold text-[#4A0510]';
    $kelasSub = 'mb-1 block text-[10px] font-medium text-[#79545C]';
    $kelasInput = 'w-full rounded-xl border border-[#EBC7D0] bg-white px-4 py-3 text-xs text-[#4A0510] outline-none transition placeholder:text-[#F0A9B8] focus:border-[#75000F] focus:ring-2 focus:ring-[#75000F]/15';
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
    <style>
        .host-card {
            background: #FFFFFF;
            border: 1px solid #EBC7D0;
            border-radius: 20px;
            box-shadow: 0 6px 20px rgba(117, 0, 15, .045);
        }
    </style>
</head>

<body class="flex min-h-screen flex-col bg-[#FFF5F5] font-['Plus_Jakarta_Sans'] text-[#4A0510] antialiased">

    @include('penyelenggara.navbar-penyelenggara', ['menuAktif' => 'kegiatan'])

    <main class="mx-auto w-full max-w-[832px] flex-1 px-4 py-5 sm:px-6 sm:py-8">

        <a href="{{ route('penyelenggara.kegiatan') }}" class="inline-flex items-center gap-2 text-xs font-semibold transition hover:underline">
            {!! $ikon('kembali', 'h-3.5 w-3.5', '2') !!} Kembali
        </a>

        <h1 class="mt-4 text-xl font-extrabold leading-tight tracking-tight text-[#75000F] sm:mt-5 sm:text-2xl">Edit Kegiatan</h1>
        <p class="mt-1.5 max-w-xl text-xs leading-relaxed text-[#79545C]">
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
              class="mt-5 host-card p-5 sm:mt-6 sm:p-8">
            @csrf
            @method('PUT')

            <div class="space-y-7">
                <div class="border-b border-[#F3E4E8] pb-4">
                    <span class="inline-flex items-center rounded-full bg-[#75000F] px-3 py-1 text-[10px] font-extrabold tracking-wider text-white">
                        INFORMASI WAJIB (*)
                    </span>
                    <p class="mt-1.5 text-[11px] text-[#79545C]">Perbarui informasi utama kegiatan di bawah ini.</p>
                </div>

                {{-- 1. Judul --}}
                <div>
                    <div class="flex items-end justify-between gap-3">
                        <label for="judul" class="{{ $kelasLabel }} !mb-0">Judul Kegiatan <span>*</span></label>
                        <span class="text-[10px] text-[#79545C]"><span id="hitungJudul">0</span> / 80 karakter</span>
                    </div>
                    <input type="text" id="judul" name="judul" maxlength="80" required value="{{ $nilai('judul') }}" placeholder="Meetup Komunitas Kreatif: Sesi Kolaborasi & Portofolio Review" class="{{ $kelasInput }} mt-1.5">
                    @error('judul') <p class="{{ $kelasError }}">{{ $message }}</p> @enderror
                </div>

                {{-- 2. Deskripsi --}}
                <div>
                    <div class="flex items-end justify-between gap-3">
                        <label for="deskripsi" class="{{ $kelasLabel }} !mb-0">Deskripsi Kegiatan <span>*</span></label>
                        <span class="hidden text-right text-[10px] text-[#79545C] sm:block">Jelaskan konsep, agenda, dan hal menarik dari kegiatanmu.</span>
                    </div>
                    <textarea id="deskripsi" name="deskripsi" rows="8" required placeholder="Kumpul santai kolaborasi desainer, seniman, dan penggiat visual untuk berbagi proyek masa depan." class="{{ $kelasInput }} mt-1.5 min-h-[160px] resize-y leading-relaxed sm:min-h-[250px]">{{ $nilai('deskripsi') }}</textarea>
                    @error('deskripsi') <p class="{{ $kelasError }}">{{ $message }}</p> @enderror
                </div>

                {{-- 3. Banner --}}
                <div>
                    <label class="{{ $kelasLabel }}">Foto Banner Kegiatan <span>*</span></label>
                    <div id="dropzone" class="flex min-h-[220px] cursor-pointer flex-col items-center justify-center rounded-2xl border-2 border-dashed border-[#EBC7D0] bg-[#FFF5F7]/70 px-6 py-8 text-center transition hover:border-[#75000F]/30">
                        <img id="bannerPratinjau" src="{{ $bannerLama }}" alt="Pratinjau banner" class="mb-4 {{ $bannerLama ? '' : 'hidden' }} max-h-[200px] w-full max-w-md rounded-xl object-cover">
                        <span id="bannerIkon" class="{{ $bannerLama ? 'hidden' : 'flex' }} h-12 w-12 items-center justify-center rounded-full bg-[#FFD6DB]">
                            {!! $ikon('kamera', 'h-6 w-6') !!}
                        </span>
                        <p id="bannerJudul" class="mt-4 text-sm font-bold">{{ $bannerLama ? 'Banner saat ini' : 'Unggah Foto Kegiatan' }}</p>
                        <p id="bannerKet" class="mt-1 text-[10px] text-[#79545C]">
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
                            <div class="flex items-center gap-3 rounded-xl border-2 border-[#EBC7D0] bg-white p-3.5 pr-10 transition peer-checked:border-[#75000F] peer-checked:bg-[#FFF5F7]/60">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-white">{!! $ikon('pin', 'h-4 w-4') !!}</span>
                                <span>
                                    <span class="block text-xs font-bold">Offline (Tatap Muka)</span>
                                    <span class="block text-[10px] text-[#79545C]">Berkumpul di lokasi fisik bersama</span>
                                </span>
                            </div>
                            <span class="absolute right-3 top-1/2 hidden h-5 w-5 -translate-y-1/2 items-center justify-center rounded-full bg-[#75000F] text-white peer-checked:flex">{!! $ikon('cek', 'h-3 w-3', '3') !!}</span>
                        </label>
                        <label class="relative cursor-pointer">
                            <input type="radio" name="format_kegiatan" value="online" class="peer sr-only" {{ $formatTersimpan === 'online' ? 'checked' : '' }}>
                            <div class="flex items-center gap-3 rounded-xl border-2 border-[#EBC7D0] bg-white p-3.5 pr-10 transition peer-checked:border-[#75000F] peer-checked:bg-[#FFF5F7]/60">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-white">{!! $ikon('video', 'h-4 w-4') !!}</span>
                                <span>
                                    <span class="block text-xs font-bold">Online (Virtual)</span>
                                    <span class="block text-[10px] text-[#79545C]">Akses via Zoom, Meet, atau live stream</span>
                                </span>
                            </div>
                            <span class="absolute right-3 top-1/2 hidden h-5 w-5 -translate-y-1/2 items-center justify-center rounded-full bg-[#75000F] text-white peer-checked:flex">{!! $ikon('cek', 'h-3 w-3', '3') !!}</span>
                        </label>
                    </div>
                    @error('format_kegiatan') <p class="{{ $kelasError }}">{{ $message }}</p> @enderror
                </div>

                {{-- 5. Lokasi + detail patokan --}}
                <div>
                    <label for="lokasi" id="labelLokasi" class="{{ $kelasLabel }}">Alamat Lokasi &amp; Nama Tempat <span>*</span></label>
                    <div class="relative">
                        <span id="ikonLokasi" class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-[#75000F]">{!! $ikon('pin', 'h-4 w-4') !!}</span>
                        <input type="text" id="lokasi" name="lokasi" required autocomplete="off" value="{{ $nilai('lokasi') }}" placeholder="Ketik nama tempat atau jalan (bisa diisi manual jika tidak muncul di peta)" class="{{ $kelasInput }} pl-11">
                        <div id="saran-lokasi" class="absolute left-0 right-0 top-full z-50 mt-2 hidden max-h-72 overflow-y-auto rounded-2xl border border-[#EBC7D0] bg-white py-2 shadow-xl"></div>
                    </div>
                    @error('lokasi') <p class="{{ $kelasError }}">{{ $message }}</p> @enderror

                    <div class="mt-3">
                        <label for="detail_lokasi" id="labelDetailLokasi" class="{{ $kelasSub }}">Detail Alamat / Patokan (Opsional)</label>
                        <input type="text" id="detail_lokasi" name="detail_lokasi" maxlength="255"
                               value="{{ $nilai('detail_lokasi') }}"
                               placeholder="Contoh: Lantai 2 Ruang Aula B, dekat pintu masuk utama"
                               class="{{ $kelasInput }}">
                        @error('detail_lokasi') <p class="{{ $kelasError }}">{{ $message }}</p> @enderror
                    </div>
                </div>

                {{-- 6. Jadwal (Custom Kalender) & Batas Pendaftaran --}}
                <div>
                    <label class="{{ $kelasLabel }}">Jadwal Pelaksanaan <span>*</span></label>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <span class="{{ $kelasSub }}">Tanggal Kegiatan</span>
                            @php
                                $tanggalAktif = old('tanggal', $k['tanggal_iso'] ?? '');
                            @endphp
                            <div class="relative" id="datePickerWrapper">
                                <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-[#75000F] z-20">{!! $ikon('kalender', 'h-4 w-4') !!}</span>
                                <input type="date" id="inputTanggal" name="tanggal" required value="{{ $tanggalAktif }}" aria-label="Tanggal kegiatan" class="{{ $kelasInput }} relative z-10 cursor-pointer pl-11 text-transparent [&::-webkit-calendar-picker-indicator]:hidden">
                                <div id="tampilanTanggal" class="pointer-events-none absolute left-11 top-1/2 z-20 -translate-y-1/2 text-xs text-[#4A0510]">{{ $tanggalAktif ? \Carbon\Carbon::parse($tanggalAktif)->format('d/m/Y') : 'Pilih tanggal' }}</div>
                                
                                <div id="panelKalender" class="anim-slide-down absolute left-0 top-[52px] z-50 hidden w-[264px] max-w-[calc(100vw-2rem)] rounded-2xl border border-[#75000F]/10 bg-white p-4 shadow-xl">
                                    <div class="flex items-center justify-between">
                                        <button type="button" id="bulanPrev" aria-label="Bulan sebelumnya" class="btn-press flex h-7 w-7 items-center justify-center rounded-full text-lg leading-none hover:bg-[#FFE3E3]">‹</button>
                                        <p id="judulBulan" class="text-xs font-bold"></p>
                                        <button type="button" id="bulanNext" aria-label="Bulan berikutnya" class="btn-press flex h-7 w-7 items-center justify-center rounded-full text-lg leading-none hover:bg-[#FFE3E3]">›</button>
                                    </div>
                                    <div class="mt-3 grid grid-cols-7 text-center text-[10px] font-semibold text-[#75000F]/60">
                                        <span>Sen</span><span>Sel</span><span>Rab</span><span>Kam</span><span>Jum</span><span>Sab</span><span>Min</span>
                                    </div>
                                    <div id="gridTanggal" class="mt-1 grid grid-cols-7 place-items-center gap-y-1 text-[11px]"></div>
                                </div>
                            </div>
                            @error('tanggal') <p class="{{ $kelasError }}">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <span class="{{ $kelasSub }}">Waktu Mulai &amp; Selesai</span>
                            <div class="flex flex-wrap items-center gap-2 rounded-xl border border-[#EBC7D0] bg-white px-3 py-2.5 transition focus-within:border-[#8B0A1F] focus-within:ring-2 focus-within:ring-[#8B0A1F]/20 sm:flex-nowrap sm:px-4">
                                <span class="text-[#75000F]">{!! $ikon('jam', 'h-4 w-4 shrink-0') !!}</span>
                                <input type="time" name="waktu_mulai" required value="{{ $nilai('waktu_mulai', '15:00') }}" aria-label="Waktu mulai" class="min-w-0 flex-1 bg-transparent py-1 text-xs text-[#4A0510] outline-none">
                                <span class="text-xs text-[#75000F]/60">-</span>
                                <input type="time" name="waktu_selesai" required value="{{ $nilai('waktu_selesai', '18:00') }}" aria-label="Waktu selesai" class="min-w-0 flex-1 bg-transparent py-1 text-xs text-[#4A0510] outline-none">
                                <span class="shrink-0 text-[10px] font-semibold text-[#75000F]/70">WIB</span>
                            </div>
                            @error('waktu_mulai') <p class="{{ $kelasError }}">{{ $message }}</p> @enderror
                            @error('waktu_selesai') <p class="{{ $kelasError }}">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    {{-- Batas pendaftaran tepat di bawah jadwal pelaksanaan --}}
                    <div class="mt-4 rounded-2xl border border-[#EBC7D0] bg-[#FFF5F7]/70 p-4">
                        <label for="inputTutup" class="{{ $kelasLabel }} !mb-1">Batas Pendaftaran <span>*</span></label>
                        <span class="{{ $kelasSub }}">Tanggal Penutupan Pendaftaran</span>
                        <input type="date" id="inputTutup" name="tutup" required value="{{ old('tutup', $k['tutup'] ?? ($k['tanggal_iso'] ?? '')) }}" aria-label="Tanggal penutupan pendaftaran"
                               class="{{ $kelasInput }} bg-white">
                        <p class="mt-2 text-[10px] text-[#79545C]">Setelah tanggal ini berakhir, peserta tidak dapat mendaftar lagi. Maksimal sama dengan tanggal jadwal pelaksanaan.</p>
                        @error('tutup') <p class="{{ $kelasError }}">{{ $message }}</p> @enderror
                    </div>
                </div>

                {{-- 7. Visibilitas --}}
                <div>
                    <label class="{{ $kelasLabel }}">Visibilitas Kegiatan <span>*</span></label>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <label class="relative cursor-pointer">
                            <input type="radio" name="visibilitas" value="publik" class="peer sr-only" {{ $visibilitasTersimpan === 'publik' ? 'checked' : '' }}>
                            <div class="h-full rounded-xl border-2 border-[#EBC7D0] bg-white p-3.5 pr-10 transition peer-checked:border-[#75000F] peer-checked:bg-[#FFF5F7]/60">
                                <p class="flex items-center gap-2 text-xs font-bold">{!! $ikon('globe', 'h-3.5 w-3.5') !!} Publik</p>
                                <p class="mt-1.5 text-[10px] leading-relaxed text-[#79545C]">Tampil di halaman Jelajah FOMO &amp; dapat dicari oleh siapa saja di direktori komunitas.</p>
                            </div>
                            <span class="absolute right-3 top-3.5 hidden h-5 w-5 items-center justify-center rounded-full bg-[#75000F] text-white peer-checked:flex">{!! $ikon('cek', 'h-3 w-3', '3') !!}</span>
                        </label>
                        <label class="relative cursor-pointer">
                            <input type="radio" name="visibilitas" value="privat" class="peer sr-only" {{ $visibilitasTersimpan === 'privat' ? 'checked' : '' }}>
                            <div class="h-full rounded-xl border-2 border-[#EBC7D0] bg-white p-3.5 pr-10 transition peer-checked:border-[#75000F] peer-checked:bg-[#FFF5F7]/60">
                                <p class="flex items-center gap-2 text-xs font-bold">{!! $ikon('gembok', 'h-3.5 w-3.5') !!} Privat</p>
                                <p class="mt-1.5 text-[10px] leading-relaxed text-[#79545C]">Hanya bisa diakses oleh orang yang memiliki tautan langsung (cocok untuk gathering internal).</p>
                            </div>
                            <span class="absolute right-3 top-3.5 hidden h-5 w-5 items-center justify-center rounded-full bg-[#75000F] text-white peer-checked:flex">{!! $ikon('cek', 'h-3 w-3', '3') !!}</span>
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
                            <div class="rounded-full border-2 border-[#75000F] bg-white py-3 text-center text-xs font-bold text-[#75000F] transition peer-checked:bg-[#75000F] peer-checked:text-white">
                                Gratis (Rp 0)
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="biaya" value="berbayar" class="peer sr-only" {{ $biayaTersimpan === 'berbayar' ? 'checked' : '' }}>
                            <div class="rounded-full border-2 border-[#75000F] bg-white py-3 text-center text-xs font-bold text-[#75000F] transition peer-checked:bg-[#75000F] peer-checked:text-white">
                                Berbayar (Tiket FOMO Pay)
                            </div>
                        </label>
                    </div>

                    <div id="blokHarga" class="mt-4 hidden rounded-2xl bg-[#FFE9EB] p-5">
                        <p class="flex items-center gap-2 text-[13px] font-bold text-[#75000F]">{!! $ikon('uang', 'h-4 w-4') !!} Pengaturan Rekening &amp; Harga Tiket</p>
                        <label for="harga" class="{{ $kelasSub }} mt-4">Harga Tiket per Peserta <span>*</span></label>
                        <div class="flex items-center gap-3 rounded-xl bg-white px-4 py-3.5">
                            <span class="text-xs font-bold text-[#75000F]">Rp</span>
                            <input type="number" id="harga" name="harga" min="1000" step="500" value="{{ old('harga', $hargaTersimpan > 0 ? $hargaTersimpan : '') }}" placeholder="50000" class="min-w-0 flex-1 bg-transparent text-xs text-[#4A0510] outline-none placeholder:text-[#C98A95]">
                        </div>
                        @error('harga') <p class="{{ $kelasError }}">{{ $message }}</p> @enderror
                        <div class="mt-4 flex items-start gap-2.5 rounded-xl bg-[#FFE3E3] px-4 py-3 text-[11px] leading-relaxed text-[#75000F]">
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
                            <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-[#75000F]">{!! $ikon('peserta', 'h-4 w-4') !!}</span>
                            <input type="number" id="kuota" name="kuota" min="1" required value="{{ $nilai('kuota', 50) }}" class="{{ $kelasInput }} pl-11">
                        </div>
                        <span class="text-[11px] text-[#79545C]">Orang</span>
                    </div>
                    <p class="mt-2 text-[10px] text-[#79545C]">Batas maksimal peserta yang dapat mendaftar sebelum status registrasi otomatis berubah menjadi "Sold Out".</p>
                    @error('kuota') <p class="{{ $kelasError }}">{{ $message }}</p> @enderror
                </div>

                {{-- 10. Kategori --}}
                <div>
                    <label class="{{ $kelasLabel }}">Kategori Kegiatan <span>*</span></label>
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
                    <p class="mt-2 text-[10px] text-[#79545C]">Label "Gratis" ditampilkan otomatis berdasarkan pilihan biaya tiket.</p>
                    @error('kategori') <p class="{{ $kelasError }}">{{ $message }}</p> @enderror
                </div>

                {{-- Bagian B: Detail Tambahan Opsional --}}
                @php
                    $speakersForForm = collect(old('pembicara', $k['speakers'] ?? []))->map(function ($sp) {
                        $sp['foto_url'] = !empty($sp['foto'])
                            ? (\App\Models\Event::resolveSpeakerPhotoUrl($sp['foto']) ?? '')
                            : '';
                        return $sp;
                    })->values()->all();
                @endphp
                @include('penyelenggara.partials.form-opsional-kegiatan', [
                    'initAgenda' => old('agenda', $k['agenda'] ?? []),
                    'initPembicara' => $speakersForForm,
                    'initPerlengkapan' => old('perlengkapan', $k['requirements'] ?? []),
                    'initLabels' => $k['section_labels'] ?? [],
                ])

                <div class="border-t border-[#F3E4E8] pt-6">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-end">
                        <a href="{{ route('penyelenggara.kegiatan') }}" class="rounded-full border border-[#75000F] px-6 py-3 text-center text-xs font-bold text-[#75000F] transition hover:bg-[#FFE3E3]">Batal</a>
                        <button type="submit" class="rounded-xl bg-gradient-to-r from-[#75000F] to-[#5E000C] px-8 py-3 text-center text-xs font-bold text-white shadow-lg shadow-[#75000F]/20 transition hover:opacity-95 btn-press">Simpan Perubahan</button>
                    </div>
                </div>
            </div>
        </form>
    </main>

    {{-- FOOTER --}}
    @include('penyelenggara.partials.footer-penyelenggara')

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // ===== Hitung karakter judul =====
            const judul = document.getElementById('judul');
            const hitungJudul = document.getElementById('hitungJudul');
            if (judul && hitungJudul) {
                const perbaruiHitung = () => { hitungJudul.textContent = judul.value.length; };
                judul.addEventListener('input', perbaruiHitung);
                perbaruiHitung();
            }

            // ===== Banner: pilih berkas, klik area dropzone, seret-lepas, pratinjau =====
            const inputBanner = document.getElementById('inputBanner');
            const dropzone = document.getElementById('dropzone');
            const pratinjau = document.getElementById('bannerPratinjau');
            const bannerIkon = document.getElementById('bannerIkon');
            const bannerJudul = document.getElementById('bannerJudul');
            const bannerKet = document.getElementById('bannerKet');
            const btnBanner = document.getElementById('btnBanner');
            const btnBannerTeks = document.getElementById('btnBannerTeks');
            const pesanBanner = document.getElementById('pesanBanner');
            const bannerAwal = @json($bannerLama);
            const tipeBoleh = ['image/png', 'image/jpeg', 'image/webp'];
            const batasUkuran = 5 * 1024 * 1024;
            let bannerObjectUrl = null;

            function tampilkanPesanBanner(teks) {
                if (!pesanBanner) return;
                pesanBanner.textContent = teks;
                pesanBanner.classList.toggle('hidden', teks === '');
            }

            function resetBanner() {
                if (bannerObjectUrl) {
                    URL.revokeObjectURL(bannerObjectUrl);
                    bannerObjectUrl = null;
                }
                inputBanner.value = '';
                if (bannerAwal) {
                    pratinjau.src = bannerAwal;
                    pratinjau.classList.remove('hidden');
                    bannerIkon.classList.add('hidden');
                    bannerJudul.textContent = 'Banner saat ini';
                    bannerKet.textContent = 'Kosongkan jika tidak ingin mengganti banner';
                    btnBannerTeks.textContent = 'Ganti Berkas';
                } else {
                    pratinjau.classList.add('hidden');
                    pratinjau.removeAttribute('src');
                    bannerIkon.classList.remove('hidden');
                    bannerJudul.textContent = 'Unggah Foto Kegiatan';
                    bannerKet.textContent = 'Format PNG, JPG atau WEBP (Maksimal 5MB, rasio rekomendasi 16:9)';
                    btnBannerTeks.textContent = 'Pilih Berkas';
                }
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

                if (bannerObjectUrl) {
                    URL.revokeObjectURL(bannerObjectUrl);
                }
                bannerObjectUrl = URL.createObjectURL(berkas);

                tampilkanPesanBanner('');
                pratinjau.src = bannerObjectUrl;
                pratinjau.classList.remove('hidden');
                bannerIkon.classList.add('hidden');
                bannerJudul.textContent = berkas.name;
                bannerKet.textContent = (berkas.size / 1024 / 1024).toFixed(2) + ' MB';
                btnBannerTeks.textContent = 'Ganti Berkas';
            }

            if (btnBanner && inputBanner) {
                btnBanner.addEventListener('click', e => {
                    e.stopPropagation();
                    inputBanner.click();
                });
            }

            if (dropzone && inputBanner) {
                dropzone.addEventListener('click', e => {
                    if (e.target !== inputBanner) {
                        inputBanner.click();
                    }
                });

                ['dragenter', 'dragover'].forEach(n => dropzone.addEventListener(n, e => {
                    e.preventDefault();
                    dropzone.classList.add('border-[#75000F]/50');
                }));
                ['dragleave', 'drop'].forEach(n => dropzone.addEventListener(n, e => {
                    e.preventDefault();
                    dropzone.classList.remove('border-[#75000F]/50');
                }));
                dropzone.addEventListener('drop', e => {
                    const berkas = e.dataTransfer.files[0];
                    if (!berkas) return;
                    const dt = new DataTransfer();
                    dt.items.add(berkas);
                    inputBanner.files = dt.files;
                    pakaiBanner(berkas);
                });
            }

            if (inputBanner) {
                inputBanner.addEventListener('change', () => pakaiBanner(inputBanner.files[0]));
            }

            // ===== Preview foto pembicara saat mengganti file =====
            const daftarPembicara = document.getElementById('daftarPembicara');
            if (daftarPembicara) {
                daftarPembicara.addEventListener('change', e => {
                    const input = e.target;
                    if (!input.matches('input[type="file"]')) return;
                    const file = input.files?.[0];
                    const card = input.closest('[id^="pembicara-"]');
                    const preview = card?.querySelector('[data-speaker-preview]');
                    const initials = card?.querySelector('[data-speaker-initials]');
                    if (!file || !preview) return;
                    preview.src = URL.createObjectURL(file);
                    preview.classList.remove('hidden', 'object-contain', 'p-2');
                    preview.classList.add('object-cover');
                    if (initials) initials.classList.add('hidden');
                });
            }

            // ===== Custom Kalender Tanggal Kegiatan =====
            const dateWrapper = document.getElementById('datePickerWrapper');
            const inputTanggal = document.getElementById('inputTanggal');
            const tampilanTanggal = document.getElementById('tampilanTanggal');
            const panelKalender = document.getElementById('panelKalender');
            const judulBulan = document.getElementById('judulBulan');
            const gridTanggal = document.getElementById('gridTanggal');
            const bulanPrev = document.getElementById('bulanPrev');
            const bulanNext = document.getElementById('bulanNext');

            if (inputTanggal && tampilanTanggal && panelKalender && judulBulan && gridTanggal) {
                const namaBulan = [
                    'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
                ];

                const parseIso = (iso) => {
                    if (!iso || !/^\d{4}-\d{2}-\d{2}$/.test(iso)) return null;
                    const [y, m, d] = iso.split('-').map(Number);
                    return new Date(y, m - 1, d);
                };

                const formatIso = (y, m, d) =>
                    `${y}-${String(m + 1).padStart(2, '0')}-${String(d).padStart(2, '0')}`;

                const formatDisplay = (iso) => {
                    const dt = parseIso(iso);
                    if (!dt) return 'Pilih tanggal';
                    return `${String(dt.getDate()).padStart(2, '0')}/${String(dt.getMonth() + 1).padStart(2, '0')}/${dt.getFullYear()}`;
                };

                const awal = parseIso(inputTanggal.value) || new Date();
                let viewYear = awal.getFullYear();
                let viewMonth = awal.getMonth();

                function renderKalender() {
                    judulBulan.textContent = `${namaBulan[viewMonth]} ${viewYear}`;
                    gridTanggal.replaceChildren();

                    const firstDay = new Date(viewYear, viewMonth, 1).getDay();
                    const offset = (firstDay + 6) % 7; // Senin = 0 .. Minggu = 6
                    const daysInMonth = new Date(viewYear, viewMonth + 1, 0).getDate();
                    const selectedIso = inputTanggal.value;

                    for (let i = 0; i < offset; i++) {
                        const empty = document.createElement('span');
                        empty.className = 'h-7 w-7';
                        gridTanggal.appendChild(empty);
                    }

                    for (let day = 1; day <= daysInMonth; day++) {
                        const iso = formatIso(viewYear, viewMonth, day);
                        const isSelected = iso === selectedIso;
                        const btn = document.createElement('button');
                        btn.type = 'button';
                        btn.textContent = String(day);
                        btn.dataset.date = iso;
                        btn.className = isSelected
                            ? 'flex h-7 w-7 items-center justify-center rounded-full bg-[#75000F] font-bold text-white'
                            : 'flex h-7 w-7 items-center justify-center rounded-full text-[#4A0510] transition hover:bg-[#FFE3E3]';
                        btn.addEventListener('click', e => {
                            e.stopPropagation();
                            inputTanggal.value = iso;
                            tampilanTanggal.textContent = formatDisplay(iso);
                            panelKalender.classList.add('hidden');
                        });
                        gridTanggal.appendChild(btn);
                    }
                }

                inputTanggal.addEventListener('click', e => {
                    e.preventDefault();
                    const current = parseIso(inputTanggal.value);
                    if (current) {
                        viewYear = current.getFullYear();
                        viewMonth = current.getMonth();
                    }
                    renderKalender();
                    panelKalender.classList.toggle('hidden');
                });

                inputTanggal.addEventListener('change', () => {
                    tampilanTanggal.textContent = formatDisplay(inputTanggal.value);
                    const current = parseIso(inputTanggal.value);
                    if (current) {
                        viewYear = current.getFullYear();
                        viewMonth = current.getMonth();
                        renderKalender();
                    }
                });

                bulanPrev?.addEventListener('click', e => {
                    e.stopPropagation();
                    viewMonth--;
                    if (viewMonth < 0) {
                        viewMonth = 11;
                        viewYear--;
                    }
                    renderKalender();
                });

                bulanNext?.addEventListener('click', e => {
                    e.stopPropagation();
                    viewMonth++;
                    if (viewMonth > 11) {
                        viewMonth = 0;
                        viewYear++;
                    }
                    renderKalender();
                });

                document.addEventListener('click', e => {
                    if (dateWrapper && !dateWrapper.contains(e.target)) {
                        panelKalender.classList.add('hidden');
                    }
                });

                document.addEventListener('keydown', e => {
                    if (e.key === 'Escape') {
                        panelKalender.classList.add('hidden');
                    }
                });

                renderKalender();
            }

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
    </script>
    @include('penyelenggara.partials.script-lokasi-kegiatan')
</body>
</html>