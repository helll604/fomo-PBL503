@php
    $aktif = $aktif ?? [
        [
            'slug' => 'meetup-komunitas-kreatif-sesi-kolaborasi-portofolio-review',
            'judul' => 'Meetup Komunitas Kreatif: Sesi Kolaborasi & Portofolio Review',
            'kategori' => 'Kreatif & Desain',
            'harga_teks' => 'Rp 75.000 / tiket',
            'harga' => 75000,
            'tanggal_iso' => '2025-10-04',
            'tanggal' => 'Sabtu, 4 Oktober 2025',
            'jam' => '15:00 WIB',
            'lokasi' => 'Kroma Creative Hub, Panglima Polim, Jaksel',
            'terdaftar' => 38, 'kuota' => 50, 'hadir' => 26,
            'avatar' => ['AR', 'DK', 'SP'], 'lainnya' => 35,
            'gambar' => 'images/events/meetup-komunitas-kreatif.png',
        ],
        [
            'slug' => 'malam-musik-komunitas-intimate-acoustic-session',
            'judul' => 'Malam Musik Komunitas: Intimate Acoustic Session',
            'kategori' => 'Musik & Seni',
            'harga_teks' => 'Rp 120.000 / tiket',
            'harga' => 120000,
            'tanggal_iso' => '2025-10-10',
            'tanggal' => 'Jumat, 10 Oktober 2025',
            'jam' => '19:30 WIB',
            'lokasi' => 'The Hearthside Space, Senopati, Jaksel',
            'terdaftar' => 45, 'kuota' => 50, 'hadir' => 38,
            'avatar' => ['MF', 'FA', 'TN'], 'lainnya' => 42,
            'gambar' => 'images/events/malam-musik-komunitas.png',
        ],
        [
            'slug' => 'festival-kopi-sesi-diskusi-desain-grafis-senja',
            'judul' => 'Festival Kopi & Sesi Diskusi Desain Grafis Senja',
            'kategori' => 'Komunitas & Kuliner',
            'harga_teks' => 'Gratis (RSVP)',
            'harga' => 0,
            'tanggal_iso' => '2025-10-26',
            'tanggal' => 'Minggu, 26 Oktober 2025',
            'jam' => '16:00 WIB',
            'lokasi' => 'Taman Literasi Martha Christina Tiahahu, Blok M',
            'terdaftar' => 24, 'kuota' => 40, 'hadir' => 18,
            'avatar' => ['BC', 'LK', 'WP'], 'lainnya' => 21,
            'gambar' => 'images/events/festival-kuliner.png',
        ],
    ];

    $selesai = $selesai ?? [
        [
            'slug' => 'workshop-umkm-digital-strategi-pemasaran',
            'judul' => 'Workshop UMKM Digital: Strategi Pemasaran',
            'kategori' => 'Bisnis & Karier',
            'harga_teks' => 'Rp 75.000 / tiket',
            'harga' => 75000,
            'tanggal_iso' => '2025-09-14',
            'tanggal' => 'Minggu, 14 September 2025',
            'jam' => '09:30 WIB',
            'lokasi' => 'Co-Working Space Hub, Jakarta Selatan',
            'terdaftar' => 50, 'kuota' => 50, 'hadir' => 46,
            'avatar' => ['NA', 'RP', 'HS'], 'lainnya' => 47,
            'gambar' => 'images/events/workshop-umkm-digital.png',
        ],
        [
            'slug' => 'sesi-berbagi-desain-kopi',
            'judul' => 'Sesi Berbagi Desain & Kopi',
            'kategori' => 'Edukasi & Soft Skills',
            'harga_teks' => 'Gratis (RSVP)',
            'harga' => 0,
            'tanggal_iso' => '2025-09-06',
            'tanggal' => 'Sabtu, 6 September 2025',
            'jam' => '10:00 WIB',
            'lokasi' => 'Kopi Senja, Kemang, Jakarta Selatan',
            'terdaftar' => 32, 'kuota' => 40, 'hadir' => 29,
            'avatar' => ['DM', 'YS', 'KT'], 'lainnya' => 29,
            'gambar' => 'images/events/sesi-desain-kopi.png',
        ],
    ];
    $kegiatanBaru = array_reverse(session('kegiatan_baru', []));
    $aktif = array_merge($kegiatanBaru, $aktif);
    $daftarTab = ['aktif' => $aktif, 'selesai' => $selesai];

    $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
    $persen = fn ($a, $b) => $b > 0 ? min(100, round($a / $b * 100)) : 0;

    // Mengubah path gambar menjadi URL (kegiatan baru ada di storage, dummy ada di public)
    $urlGambar = fn ($path) => str_starts_with($path ?? '', 'kegiatan/')
        ? asset('storage/' . $path)
        : asset($path ?? 'images/logo-fomo.png');

    $ic = [
        'kalender' => 'M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z',
        'pin' => 'M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z',
        'cari' => 'M21 21l-4.35-4.35M17 10a7 7 0 11-14 0 7 7 0 0114 0z',
        'panah-bawah' => 'M6 9l6 6 6-6',
        'chevron' => 'M9 5l7 7-7 7',
        'plus' => 'M12 5v14M5 12h14',
        'tutup' => 'M6 18L18 6M6 6l12 12',
        'atur' => 'M4 7h9m4 0h3M4 17h3m4 0h9M15 5v4M9 15v4',
        'edit' => 'M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z',
        'peserta' => 'M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2M9 11a4 4 0 100-8 4 4 0 000 8zM23 21v-2a4 4 0 00-3-3.9M16 3.1a4 4 0 010 7.8',
        'bagikan' => 'M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z',
        'sampah' => 'M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16',
        'roda' => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065zM15 12a3 3 0 11-6 0 3 3 0 016 0z',
        'salin' => 'M9 9h11v11H9zM5 15V6a2 2 0 012-2h9',
        'cek-bulat' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
        'sampah-x' => 'M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m10 0V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16M10 11l4 4m0-4l-4 4',
        'peringatan' => 'M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.008v.008H12v-.008z',
    ];

    $ikon = function ($nama, $kelas = 'h-4 w-4', $tebal = '1.8') use ($ic) {
        if (!isset($ic[$nama])) return '';

        return '<svg class="' . $kelas . '" fill="none" stroke="currentColor" stroke-width="' . $tebal . '" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="' . $ic[$nama] . '"/></svg>';
    };
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FOMO - Kegiatan Saya</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        @keyframes modalMasuk {
            from { opacity: 0; transform: translateY(12px) scale(.97); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
    </style>
</head>

<body class="flex min-h-screen flex-col bg-[#FFE8EB] font-['Plus_Jakarta_Sans'] text-[#720011] antialiased">

    @include('penyelenggara.navbar-penyelenggara', ['menuAktif' => 'kegiatan'])

    <main class="mx-auto w-full max-w-[1280px] flex-1 px-6 py-8 sm:px-8 lg:px-12">

        @if (session('sukses'))
            <div class="mb-6 rounded-xl bg-[#D9F7E6] px-4 py-3 text-xs font-semibold text-[#1E7A4C]">
                {{ session('sukses') }}
            </div>
        @endif

        {{-- Judul halaman --}}
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <h1 class="text-[32px] font-extrabold leading-tight tracking-tight">Kegiatan Saya</h1>
                <p class="mt-1.5 max-w-lg text-xs leading-relaxed text-[#720011]/70">
                    Kelola jadwal, penjualan tiket, kuota peserta, dan laporan analitik komunitasmu dalam satu dasbor terpadu.
                </p>
            </div>

            <a href="{{ route('penyelenggara.kegiatan-baru') }}"
               class="inline-flex items-center gap-2 rounded-full bg-[#720011] px-5 py-2.5 text-xs font-semibold text-white transition hover:bg-[#5a000d]">
                {!! $ikon('plus', 'h-3.5 w-3.5', '2.4') !!}
                Buat Kegiatan Baru
            </a>
        </div>

        {{-- Tab, pencarian, dan pengurutan --}}
        <div class="mt-8 flex flex-wrap items-center justify-between gap-4">
            <div class="inline-flex w-fit items-center gap-1 rounded-full bg-[#FFF8F7] p-1 shadow-sm">
                <button type="button" data-tab="aktif"
                    class="inline-flex items-center gap-1.5 rounded-full bg-[#720011] px-4 py-2 text-xs font-semibold text-white transition">
                    Aktif ({{ count($aktif) }})
                </button>

                <button type="button" data-tab="selesai"
                    class="inline-flex items-center gap-1.5 rounded-full px-4 py-2 text-xs font-semibold text-[#720011] transition">
                    Selesai ({{ count($selesai) }})
                </button>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <label class="relative block">
                    <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-[#720011]/50">
                        {!! $ikon('cari', 'h-3.5 w-3.5', '2') !!}
                    </span>
                    <input type="text" id="kolomCari" placeholder="Cari nama kegiatan..."
                        class="w-[240px] max-w-full rounded-full border border-transparent bg-white py-2 pl-9 pr-4 text-[11px] text-[#720011] outline-none transition placeholder:text-[#720011]/50 focus:border-[#720011]/40">
                </label>

                <label class="relative block">
                    <select id="urutkan"
                        class="appearance-none rounded-full border border-transparent bg-white py-2 pl-4 pr-9 text-[11px] font-semibold text-[#720011] outline-none transition focus:border-[#720011]/40">
                        <option value="tanggal">Tanggal Terdekat</option>
                        <option value="peserta">Peserta Terbanyak</option>
                        <option value="nama">Nama (A–Z)</option>
                    </select>
                    <span class="pointer-events-none absolute right-3.5 top-1/2 -translate-y-1/2">
                        {!! $ikon('panah-bawah', 'h-3 w-3', '2.4') !!}
                    </span>
                </label>
            </div>
        </div>

        {{-- Daftar card kegiatan --}}
        @foreach ($daftarTab as $kunciTab => $daftar)
            <div data-panel="{{ $kunciTab }}" class="mt-6 {{ $kunciTab === 'aktif' ? '' : 'hidden' }}">
                <div data-daftar class="grid grid-cols-1 gap-6 md:grid-cols-2">

                    @foreach ($daftar as $e)
                        @php
                            $e['avatar'] = $e['avatar'] ?? [];
                            $e['lainnya'] = $e['lainnya'] ?? 0;
                            $e['hadir'] = $e['hadir'] ?? 0;

                            $sisa = max(0, $e['kuota'] - $e['terdaftar']);
                            $hampirPenuh = $persen($e['terdaftar'], $e['kuota']) >= 90;
                            $isKegiatanBaru = collect(session('kegiatan_baru', []))
                                ->contains('slug', $e['slug']);
                            $urlEvent = $isKegiatanBaru
                                ? route('penyelenggara.kegiatan.detail', ['slug' => $e['slug']])
                                : route('event.detail', ['slug' => $e['slug']]);
                            $gambarUrl = $urlGambar($e['gambar'] ?? null);
                        @endphp

                        <article data-kartu
                            data-cari="{{ mb_strtolower($e['judul'] . ' ' . $e['lokasi']) }}"
                            data-nama="{{ mb_strtolower($e['judul']) }}"
                            data-tanggal="{{ $e['tanggal_iso'] }}"
                            data-terdaftar="{{ $e['terdaftar'] }}"
                            class="overflow-hidden rounded-2xl bg-white shadow-[0_1px_2px_rgba(0,0,0,0.05)]">

                            {{-- Gambar dan label --}}
                            <div class="relative h-[200px] w-full overflow-hidden bg-[#FFE3E3]">
                                <img
                                    src="{{ $gambarUrl }}"
                                    alt="{{ $e['judul'] }}"
                                    class="h-full w-full object-cover"
                                    onerror="this.onerror=null;this.src='{{ asset('images/logo-fomo.png') }}';">

                                <div class="absolute inset-0 bg-gradient-to-t from-black/25 via-transparent to-transparent"></div>

                                <span class="absolute left-3 top-3 rounded-full bg-white/95 px-3 py-1 text-[10px] font-semibold text-[#720011] shadow-sm">
                                    {{ $e['kategori'] }}
                                </span>

                                <span class="absolute bottom-3 left-3 rounded-full bg-[#720011] px-3 py-1 text-[10px] font-bold text-white">
                                    {{ $e['harga_teks'] }}
                                </span>

                                @if ($kunciTab === 'selesai')
                                    <span class="absolute right-3 top-3 rounded-full bg-black/55 px-3 py-1 text-[10px] font-semibold text-white backdrop-blur">
                                        Selesai
                                    </span>
                                @endif
                            </div>

                            {{-- Isi card --}}
                            <div class="p-5">
                                <h2 class="text-[15px] font-bold leading-snug">
                                    {{ $e['judul'] }}
                                </h2>

                                <ul class="mt-3 space-y-1.5 text-xs text-[#720011]/80">
                                    <li class="flex items-center gap-2">
                                        {!! $ikon('kalender', 'h-3.5 w-3.5 shrink-0') !!}
                                        {{ $e['tanggal'] }} • {{ $e['jam'] }}
                                    </li>
                                    <li class="flex items-center gap-2">
                                        {!! $ikon('pin', 'h-3.5 w-3.5 shrink-0') !!}
                                        {{ $e['lokasi'] }}
                                    </li>
                                </ul>

                                {{-- Progres kuota --}}
                                <div class="mt-4">
                                    <div class="flex items-center justify-between gap-3 text-[11px]">
                                        <span class="font-bold">{{ $e['terdaftar'] }} terdaftar</span>

                                        <span class="text-right text-[#720011]/70">
                                            @if ($kunciTab === 'selesai')
                                                {{ $e['hadir'] }} hadir (Total {{ $e['kuota'] }})
                                            @elseif ($hampirPenuh)
                                                {{ $sisa }} slot tersisa (Hampir Penuh!)
                                            @else
                                                {{ $sisa }} slot tersisa (Total {{ $e['kuota'] }})
                                            @endif
                                        </span>
                                    </div>

                                    <div class="mt-1.5 h-1.5 w-full overflow-hidden rounded-full bg-[#FFE3E3]">
                                        <div class="h-full rounded-full {{ $hampirPenuh ? 'bg-[#A43B60]' : 'bg-[#720011]' }}"
                                            style="width: {{ $persen($e['terdaftar'], $e['kuota']) }}%">
                                        </div>
                                    </div>
                                </div>

                                {{-- Avatar dan tombol aksi --}}
                                <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
                                    <div class="flex min-w-0 items-center">
                                        @foreach ($e['avatar'] as $i => $huruf)
                                            <span class="{{ $i ? '-ml-2' : '' }} flex h-7 w-7 shrink-0 items-center justify-center rounded-full border-2 border-white bg-[#FFC9CE] text-[9px] font-bold">
                                                {{ $huruf }}
                                            </span>
                                        @endforeach

                                        <span class="ml-2 whitespace-nowrap text-[10px] text-[#720011]/70">
                                            +{{ $e['lainnya'] }} lainnya
                                        </span>
                                    </div>

                                    @if ($kunciTab === 'aktif')
                                        {{-- Tombol kegiatan aktif --}}
                                        <button type="button" data-kelola
                                            data-judul="{{ $e['judul'] }}"
                                            data-gambar="{{ $gambarUrl }}"
                                            data-tanggal="{{ $e['tanggal'] }}"
                                            data-jam="{{ $e['jam'] }}"
                                            data-terdaftar="{{ $e['terdaftar'] }}"
                                            data-hadir="{{ $e['hadir'] }}"
                                            data-penjualan="{{ $rp($e['terdaftar'] * $e['harga']) }}"
                                            data-url="{{ $urlEvent }}"
                                            data-url-edit="{{ route('penyelenggara.kegiatan.edit', $e['slug']) }}"
                                            data-url-peserta="{{ route('penyelenggara.kegiatan.peserta', $e['slug']) }}"
                                            class="inline-flex items-center gap-1.5 rounded-full bg-[#720011] px-4 py-2 text-[11px] font-semibold text-white transition hover:bg-[#5a000d]">
                                            {!! $ikon('roda', 'h-3.5 w-3.5') !!}
                                            Kelola Kegiatan
                                        </button>
                                    @else
                                        {{-- Tombol khusus kegiatan selesai --}}
                                        <div class="flex shrink-0 items-center gap-2">

                                            {{-- Tombol Rekap Presensi --}}
                                            <a href="#"
                                                data-aksi="rekap"
                                                data-slug="{{ $e['slug'] }}"
                                                data-judul="{{ $e['judul'] }}"
                                                class="inline-flex items-center justify-center whitespace-nowrap rounded-full bg-[#FFE3E3] px-3 py-2 text-[11px] font-semibold text-[#720011] transition hover:bg-[#FFD3D3]">
                                                Rekap Presensi
                                            </a>

                                            {{-- Tombol Pencairan hanya untuk event berbayar --}}
                                            @if ($e['harga'] > 0)
                                                <a href="#"
                                                    data-aksi="pencairan"
                                                    data-slug="{{ $e['slug'] }}"
                                                    data-judul="{{ $e['judul'] }}"
                                                    data-penjualan="{{ $rp($e['terdaftar'] * $e['harga']) }}"
                                                    class="inline-flex items-center justify-center whitespace-nowrap rounded-full bg-[#720011] px-3 py-2 text-[10px] font-semibold text-white transition hover:bg-[#5a000d]">
                                                    Pencairan
                                                </a>
                                            @endif

                                        </div>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <p data-kosong class="hidden rounded-2xl bg-white p-8 text-center text-sm text-[#720011]/70 shadow-sm">
                    Tidak ada kegiatan yang sesuai dengan pencarianmu.
                </p>
            </div>
        @endforeach
    </main>

    {{-- Footer --}}
    <footer class="bg-[#720011] text-white">
        <div class="mx-auto flex max-w-[1280px] flex-wrap items-start justify-between gap-6 px-6 py-10 sm:px-8 lg:px-12">
            <div>
                <img src="{{ asset('images/logo-fomo.png') }}" alt="FOMO"
                    class="h-6 w-auto brightness-0 invert">
                <p class="mt-2 text-[10px] text-white/70">Platform Kegiatan Komunitas</p>
            </div>

            <nav class="flex flex-wrap gap-5 text-[11px] text-white/80">
                <a href="#" class="hover:text-white">Perusahaan</a>
                <a href="#" class="hover:text-white">Syarat &amp; Ketentuan</a>
                <a href="#" class="hover:text-white">Kebijakan Privasi</a>
            </nav>
        </div>

        <div class="mx-auto flex max-w-[1280px] flex-wrap justify-between gap-3 px-6 pb-6 text-[10px] text-white/60 sm:px-8 lg:px-12">
            <p>© {{ date('Y') }} FOMO Inc. Hak cipta dilindungi.</p>
            <p class="inline-flex items-center gap-1.5">
                <span class="h-1.5 w-1.5 rounded-full bg-[#FFB3C6]"></span>
                Host Portal Terverifikasi
            </p>
        </div>
    </footer>

    {{-- Modal Kelola Kegiatan --}}
    <div id="modalKelola"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-[#2B0007]/60 px-4 py-6 backdrop-blur-[2px]"
        role="dialog" aria-modal="true" aria-labelledby="judulKelola">

        <div class="relative flex h-[720px] max-h-[92vh] w-[620px] max-w-full animate-[modalMasuk_0.2s_ease-out] flex-col overflow-hidden rounded-3xl bg-white shadow-2xl">

            <div class="flex items-center justify-between px-8 pb-4 pt-7">
                <div class="flex items-center gap-3">
                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-[#FFE3E3]">
                        {!! $ikon('atur', 'h-[18px] w-[18px]') !!}
                    </span>
                    <h2 id="judulKelola" class="text-xl font-extrabold tracking-tight">Kelola Kegiatan</h2>
                </div>

                <button type="button" data-tutup-kelola aria-label="Tutup"
                    class="flex h-9 w-9 items-center justify-center rounded-full bg-[#FFE3E3] transition hover:bg-[#FFD3D3]">
                    {!! $ikon('tutup', 'h-4 w-4', '2') !!}
                </button>
            </div>

            <div class="flex-1 overflow-y-auto px-8 pb-8">
                <div class="flex min-h-full flex-col">

                    <div class="flex items-center gap-4 rounded-2xl bg-[#FFF1F0] p-4">
                        <img id="kelolaGambar" src="" alt=""
                            class="h-20 w-20 shrink-0 rounded-xl bg-[#FFE3E3] object-cover"
                            onerror="this.onerror=null;this.src='{{ asset('images/logo-fomo.png') }}';">

                        <div class="min-w-0">
                            <p id="kelolaJudul" class="text-base font-bold leading-snug"></p>
                            <p class="mt-1.5 flex items-center gap-1.5 text-xs text-[#720011]/80">
                                {!! $ikon('kalender', 'h-3.5 w-3.5 shrink-0') !!}
                                <span id="kelolaWaktu"></span>
                            </p>
                        </div>
                    </div>

                    <p class="mb-3 mt-6 text-[11px] font-bold uppercase tracking-widest text-[#720011]/70">
                        Tindakan cepat
                    </p>

                    <div class="space-y-3">
                        <a href="#" id="btnEditKegiatan"
                            class="flex items-center gap-4 rounded-2xl bg-[#FFF1F0] px-5 py-4 transition hover:bg-[#FFE9E8]">
                            {!! $ikon('edit', 'h-5 w-5 shrink-0') !!}
                            <span class="min-w-0 flex-1">
                                <span class="block text-sm font-bold">Edit Detail Kegiatan</span>
                                <span class="mt-0.5 block text-xs text-[#720011]/70">
                                    Ubah detail kegiatan jika belum ada yang mendaftar di kegiatan tersebut
                                </span>
                            </span>
                            {!! $ikon('chevron', 'h-4 w-4 shrink-0', '2') !!}
                        </a>

                        <a href="#" id="btnLihatPeserta"
                            class="flex items-center gap-4 rounded-2xl bg-[#FFF1F0] px-5 py-4 transition hover:bg-[#FFE9E8]">
                            {!! $ikon('peserta', 'h-5 w-5 shrink-0') !!}
                            <span class="min-w-0 flex-1">
                                <span class="flex items-center gap-2 text-sm font-bold">
                                    Lihat Daftar Peserta
                                    <span id="kelolaTerdaftar" class="rounded-full bg-[#FFE3E3] px-2.5 py-0.5 text-[10px] font-semibold"></span>
                                </span>
                                <span class="mt-0.5 block text-xs text-[#720011]/70">
                                    Kelola absen, check-in dan ekspor data CSV
                                </span>
                            </span>
                            {!! $ikon('chevron', 'h-4 w-4 shrink-0', '2') !!}
                        </a>

                        <button type="button" id="btnSalinTautan"
                            class="flex w-full items-center gap-4 rounded-2xl bg-[#FFF1F0] px-5 py-4 text-left transition hover:bg-[#FFE9E8]">
                            {!! $ikon('bagikan', 'h-5 w-5 shrink-0') !!}
                            <span class="min-w-0 flex-1">
                                <span class="block text-sm font-bold">Salin Tautan Kegiatan</span>
                                <span class="mt-0.5 block text-xs text-[#720011]/70">
                                    Bagikan tautan pendaftaran langsung ke calon peserta
                                </span>
                            </span>
                            {!! $ikon('salin', 'h-4 w-4 shrink-0', '2') !!}
                        </button>
                    </div>

                    <p class="mb-3 mt-6 flex items-center gap-2 text-[11px] font-bold uppercase tracking-widest text-[#720011]/70">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#E11D2E]"></span>
                        Zona bahaya &amp; status kegiatan
                    </p>

                    <button type="button" id="btnHapus"
                        class="flex w-full items-center gap-4 rounded-2xl bg-[#FFE3E3] px-5 py-4 text-left transition hover:bg-[#FFD3D3]">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#720011] text-white">
                            {!! $ikon('sampah', 'h-[18px] w-[18px]') !!}
                        </span>
                        <span class="min-w-0 flex-1">
                            <span class="block text-sm font-bold text-[#B4002B]">Hapus Kegiatan Secara Permanen</span>
                            <span class="mt-0.5 block text-xs text-[#720011]/70">
                                Hapus kegiatan dan seluruh riwayat presensi selamanya. Tindakan ini tidak dapat dibatalkan.
                            </span>
                        </span>
                    </button>

                    <div class="mt-auto pt-6">
                        <button type="button" id="btnSelesaikan"
                            class="w-full rounded-full bg-[#720011] py-3.5 text-sm font-semibold text-white shadow-[0_8px_20px_rgba(114,0,17,0.25)] transition hover:bg-[#5a000d]">
                            Selesaikan Kegiatan
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Hapus Kegiatan --}}
    <div id="modalHapus"
        class="fixed inset-0 z-[60] hidden items-center justify-center bg-[#2B0007]/60 px-4 py-6 backdrop-blur-[2px]"
        role="dialog" aria-modal="true" aria-labelledby="judulHapus">

        <div class="relative w-full max-w-[480px] animate-[modalMasuk_0.2s_ease-out] rounded-3xl bg-white px-8 pb-8 pt-9 shadow-2xl">
            <span class="mx-auto flex h-[72px] w-[72px] items-center justify-center rounded-full bg-[#FFF1F0]">
                <span class="flex h-14 w-14 items-center justify-center rounded-full bg-[#FFE3E3] text-[#E11D2E]">
                    {!! $ikon('sampah-x', 'h-6 w-6', '1.8') !!}
                </span>
            </span>

            <h2 id="judulHapus" class="mt-5 text-center text-xl font-extrabold tracking-tight">
                Hapus Kegiatan Secara Permanen?
            </h2>

            <p class="mx-auto mt-3 max-w-sm text-center text-xs leading-relaxed text-[#720011]/70">
                Tindakan ini tidak dapat dibatalkan. Kegiatan
                “<strong id="hapusJudul" class="text-[#720011]"></strong>”
                akan dihapus selamanya dari platform FOMO.
            </p>

            <div class="mt-5 flex items-start gap-3 rounded-xl border border-[#FFD0D5] bg-[#FFF1F0] px-4 py-3">
                <span class="mt-0.5 shrink-0 text-[#E11D2E]">
                    {!! $ikon('peringatan', 'h-4 w-4', '2') !!}
                </span>
                <p class="text-xs leading-relaxed text-[#720011]/80">
                    Jika kegiatan ini telah ada peserta terdaftar, hapus kegiatan tidak dapat dilakukan.
                </p>
            </div>

            <div class="mt-6 grid grid-cols-2 gap-3">
                <button type="button" data-tutup-hapus
                    class="rounded-full border border-[#F5C6D0] bg-white py-3 text-xs font-semibold transition hover:bg-[#FFF1F0]">
                    Batal
                </button>
                <button type="button" id="btnYaHapus"
                    class="inline-flex items-center justify-center gap-2 rounded-full bg-[#C4161C] py-3 text-xs font-semibold text-white shadow-[0_8px_20px_rgba(196,22,28,0.25)] transition hover:bg-[#A31217]">
                    {!! $ikon('sampah', 'h-3.5 w-3.5', '2') !!}
                    Ya, Hapus Permanen
                </button>
            </div>
        </div>
    </div>

    {{-- Modal Tandai Selesai --}}
    <div id="modalSelesai"
        class="fixed inset-0 z-[60] hidden items-center justify-center bg-[#2B0007]/60 px-4 py-6 backdrop-blur-[2px]"
        role="dialog" aria-modal="true" aria-labelledby="judulSelesai">

        <div class="relative w-full max-w-[520px] animate-[modalMasuk_0.2s_ease-out] rounded-3xl bg-white px-8 pb-8 pt-9 shadow-2xl">
            <button type="button" data-tutup-selesai aria-label="Tutup"
                class="absolute right-5 top-5 flex h-8 w-8 items-center justify-center rounded-full bg-[#FFE3E3] transition hover:bg-[#FFD3D3]">
                {!! $ikon('tutup', 'h-4 w-4', '2') !!}
            </button>

            <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-[#DDF5E3] text-[#1E9E4F]">
                {!! $ikon('cek-bulat', 'h-7 w-7', '1.8') !!}
            </span>

            <h2 id="judulSelesai" class="mt-4 text-center text-lg font-extrabold tracking-tight">
                Tandai Kegiatan Telah Selesai?
            </h2>

            <p class="mx-auto mt-3 max-w-md text-center text-xs leading-relaxed text-[#720011]/70">
                Apakah kegiatan <strong id="selesaiJudul" class="text-[#720011]"></strong> telah berakhir?
                Status event akan ditutup menjadi <strong class="text-[#720011]">“Selesai”</strong>,
                presensi ditutup, dan rekapitulasi data kehadiran otomatis dikirim.
            </p>

            <dl class="mt-5 divide-y divide-[#FFD0D5] overflow-hidden rounded-2xl border border-[#FFD0D5] bg-[#FFF1F0] text-xs">
                <div class="flex items-start justify-between gap-6 px-4 py-3">
                    <dt class="shrink-0 text-[#720011]/70">Event</dt>
                    <dd id="selesaiEvent" class="text-right font-bold"></dd>
                </div>
                <div class="flex items-start justify-between gap-6 px-4 py-3">
                    <dt class="shrink-0 text-[#720011]/70">Tanggal Pelaksanaan</dt>
                    <dd id="selesaiTanggal" class="text-right font-bold"></dd>
                </div>
                <div class="flex items-start justify-between gap-6 px-4 py-3">
                    <dt class="shrink-0 text-[#720011]/70">Total Peserta Hadir</dt>
                    <dd id="selesaiHadir" class="text-right font-bold text-[#1E8A4C]"></dd>
                </div>
                <div class="flex items-start justify-between gap-6 px-4 py-3">
                    <dt class="shrink-0 text-[#720011]/70">Total Penjualan Tiket</dt>
                    <dd class="text-right">
                        <span id="selesaiPenjualan" class="block font-bold"></span>
                        <span id="selesaiCatatan" class="mt-0.5 block text-[10px] text-[#720011]/60">
                            (Siap dicairkan H+1)
                        </span>
                    </dd>
                </div>
            </dl>

            <div class="mt-6 grid grid-cols-2 gap-3">
                <button type="button" data-tutup-selesai
                    class="rounded-full border border-[#F5C6D0] bg-white py-3 text-xs font-semibold transition hover:bg-[#FFF1F0]">
                    Batal
                </button>
                <button type="button" id="btnYaSelesai"
                    class="rounded-full bg-[#720011] py-3 text-xs font-semibold text-white shadow-[0_8px_20px_rgba(114,0,17,0.25)] transition hover:bg-[#5a000d]">
                    Ya, Selesaikan Kegiatan
                </button>
            </div>
        </div>
    </div>

    {{-- Toast --}}
    <div id="toast"
        class="pointer-events-none fixed bottom-6 left-1/2 z-[70] hidden -translate-x-1/2 rounded-full bg-[#720011] px-5 py-2.5 text-xs font-semibold text-white shadow-lg">
    </div>

    <script>
        // Elemen utama
        const tabs = document.querySelectorAll('[data-tab]');
        const panels = document.querySelectorAll('[data-panel]');
        const kolomCari = document.getElementById('kolomCari');
        const urutkan = document.getElementById('urutkan');

        const kelasTabAktif = ['bg-[#720011]', 'text-white', 'shadow-sm'];
        const kelasTabNonaktif = ['text-[#720011]'];

        let tabAktif = 'aktif';

        // Tab Aktif dan Selesai
        tabs.forEach(tab => {
            tab.addEventListener('click', () => {
                tabAktif = tab.dataset.tab;

                tabs.forEach(t => {
                    const aktif = t === tab;
                    t.classList.remove(...kelasTabAktif, ...kelasTabNonaktif);
                    t.classList.add(...(aktif ? kelasTabAktif : kelasTabNonaktif));
                });

                panels.forEach(panel => {
                    panel.classList.toggle('hidden', panel.dataset.panel !== tabAktif);
                });

                terapkan();
            });
        });

        // Pencarian dan pengurutan
        function terapkan() {
            const kata = kolomCari.value.trim().toLowerCase();
            const mode = urutkan.value;

            panels.forEach(panel => {
                const wadah = panel.querySelector('[data-daftar]');
                const kartu = Array.from(panel.querySelectorAll('[data-kartu]'));

                kartu.sort((a, b) => {
                    if (mode === 'peserta') {
                        return Number(b.dataset.terdaftar) - Number(a.dataset.terdaftar);
                    }

                    if (mode === 'nama') {
                        return a.dataset.nama.localeCompare(b.dataset.nama);
                    }

                    return panel.dataset.panel === 'selesai'
                        ? b.dataset.tanggal.localeCompare(a.dataset.tanggal)
                        : a.dataset.tanggal.localeCompare(b.dataset.tanggal);
                });

                let tampil = 0;

                kartu.forEach(kartuItem => {
                    const cocok = kata === '' || kartuItem.dataset.cari.includes(kata);
                    kartuItem.classList.toggle('hidden', !cocok);

                    if (cocok) tampil++;

                    wadah.appendChild(kartuItem);
                });

                panel.querySelector('[data-kosong]').classList.toggle('hidden', tampil !== 0);
            });
        }

        kolomCari.addEventListener('input', terapkan);
        urutkan.addEventListener('change', terapkan);
        terapkan();

        // Toast
        const toast = document.getElementById('toast');
        let waktuToast;

        function tampilToast(teks) {
            toast.textContent = teks;
            toast.classList.remove('hidden');
            clearTimeout(waktuToast);

            waktuToast = setTimeout(() => {
                toast.classList.add('hidden');
            }, 2500);
        }

        // Modal
        const modalKelola = document.getElementById('modalKelola');
        const modalSelesai = document.getElementById('modalSelesai');
        const modalHapus = document.getElementById('modalHapus');

        let kegiatanDipilih = null;

        // Demo: kegiatan dengan peserta tidak boleh dihapus.
        const blokirHapusJikaAdaPeserta = true;

        function bukaModal(modal) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.classList.add('overflow-hidden');
        }

        function tutupModal(modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');

            const adaTerbuka = [modalKelola, modalSelesai, modalHapus]
                .some(item => !item.classList.contains('hidden'));

            if (!adaTerbuka) {
                document.body.classList.remove('overflow-hidden');
            }
        }

        // Buka modal kelola
        document.querySelectorAll('[data-kelola]').forEach(btn => {
            btn.addEventListener('click', () => {
                kegiatanDipilih = btn.dataset;

                document.getElementById('kelolaGambar').src = kegiatanDipilih.gambar;
                document.getElementById('kelolaJudul').textContent = kegiatanDipilih.judul;
                document.getElementById('kelolaWaktu').textContent =
                    kegiatanDipilih.tanggal + ' • ' + kegiatanDipilih.jam;
                document.getElementById('kelolaTerdaftar').textContent =
                    kegiatanDipilih.terdaftar + ' Terdaftar';
                document.getElementById('btnEditKegiatan').href = kegiatanDipilih.urlEdit;
                document.getElementById('btnLihatPeserta').href = kegiatanDipilih.urlPeserta;
                bukaModal(modalKelola);
            });
        });

        document.querySelectorAll('[data-tutup-kelola]').forEach(btn => {
            btn.addEventListener('click', () => tutupModal(modalKelola));
        });

        modalKelola.addEventListener('click', event => {
            if (event.target === modalKelola) tutupModal(modalKelola);
        });

        // Salin tautan kegiatan
        document.getElementById('btnSalinTautan').addEventListener('click', async () => {
            if (!kegiatanDipilih) return;

            try {
                await navigator.clipboard.writeText(
                    new URL(kegiatanDipilih.url, window.location.origin).href
                );

                tampilToast('Tautan kegiatan berhasil disalin');
            } catch (error) {
                tampilToast('Tautan gagal disalin');
            }
        });

        // Modal hapus
        document.getElementById('btnHapus').addEventListener('click', () => {
            if (!kegiatanDipilih) return;

            document.getElementById('hapusJudul').textContent = kegiatanDipilih.judul;

            tutupModal(modalKelola);
            bukaModal(modalHapus);
        });

        document.querySelectorAll('[data-tutup-hapus]').forEach(btn => {
            btn.addEventListener('click', () => tutupModal(modalHapus));
        });

        modalHapus.addEventListener('click', event => {
            if (event.target === modalHapus) tutupModal(modalHapus);
        });

        document.getElementById('btnYaHapus').addEventListener('click', () => {
            if (!kegiatanDipilih) return;

            if (
                blokirHapusJikaAdaPeserta &&
                Number(kegiatanDipilih.terdaftar) > 0
            ) {
                tutupModal(modalHapus);
                tampilToast('Tidak dapat dihapus: sudah ada peserta terdaftar');
                return;
            }

            tutupModal(modalHapus);
            tampilToast('Simulasi hapus: belum tersambung database');
        });

        // Modal konfirmasi penyelesaian kegiatan
        document.getElementById('btnSelesaikan').addEventListener('click', () => {
            if (!kegiatanDipilih) return;

            const hadir = Number(kegiatanDipilih.hadir);
            const total = Number(kegiatanDipilih.terdaftar);
            const persenHadir = total > 0 ? Math.round(hadir / total * 100) : 0;

            document.getElementById('selesaiJudul').textContent = kegiatanDipilih.judul;
            document.getElementById('selesaiEvent').textContent = kegiatanDipilih.judul;
            document.getElementById('selesaiTanggal').textContent = kegiatanDipilih.tanggal;
            document.getElementById('selesaiHadir').textContent =
                hadir + ' / ' + total + ' Peserta (' + persenHadir + '%)';
            document.getElementById('selesaiPenjualan').textContent =
                kegiatanDipilih.penjualan;

            document.getElementById('selesaiCatatan').classList.toggle(
                'hidden',
                kegiatanDipilih.penjualan === 'Rp 0'
            );

            tutupModal(modalKelola);
            bukaModal(modalSelesai);
        });

        document.querySelectorAll('[data-tutup-selesai]').forEach(btn => {
            btn.addEventListener('click', () => tutupModal(modalSelesai));
        });

        modalSelesai.addEventListener('click', event => {
            if (event.target === modalSelesai) tutupModal(modalSelesai);
        });

        document.getElementById('btnYaSelesai').addEventListener('click', () => {
            tutupModal(modalSelesai);
            tampilToast('Simulasi selesai: belum tersambung database');
        });

        // Aksi tombol Rekap Presensi dan Pencairan masih placeholder.
        document.querySelectorAll('[data-aksi]').forEach(btn => {
            btn.addEventListener('click', event => {
                event.preventDefault();

                const aksi = btn.dataset.aksi;

                if (aksi === 'rekap') {
                    tampilToast('Halaman rekap presensi belum disambungkan');
                } else if (aksi === 'pencairan') {
                    tampilToast('Halaman pencairan belum disambungkan');
                }
            });
        });

        // Tutup modal dengan tombol Escape
        document.addEventListener('keydown', event => {
            if (event.key !== 'Escape') return;

            [modalHapus, modalSelesai, modalKelola].forEach(modal => {
                tutupModal(modal);
            });
        });
    </script>
</body>
</html>