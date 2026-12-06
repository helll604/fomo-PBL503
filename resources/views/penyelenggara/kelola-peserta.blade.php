@php
    $isSelesai = ($kegiatan['status'] ?? 'aktif') === 'selesai';
    $total = $ringkasan['total_terdaftar'] ?? collect($peserta)->whereIn('status', ['terdaftar', 'hadir', 'menunggu_pembayaran'])->count();
    $sudah = $ringkasan['hadir'] ?? collect($peserta)->where('status', 'hadir')->count();
    $belum = $ringkasan['tidak_hadir'] ?? max(0, $total - $sudah);
    $waitinglist = $ringkasan['waitinglist'] ?? collect($peserta)->where('status', 'waitinglist')->count();
    $semuaCount = count($peserta);
    $persenHadir = $ringkasan['persen_hadir'] ?? ($total ? round($sudah / $total * 100) : 0);
    $persenKapasitas = $ringkasan['persen_kapasitas'] ?? (($kegiatan['kuota'] ?? 0) > 0 ? round($total / $kegiatan['kuota'] * 100) : 0);

    $ic = [
        'search' => 'M21 21l-4.35-4.35M17 10a7 7 0 11-14 0 7 7 0 0114 0z',
        'x' => 'M6 18L18 6M6 6l12 12',
        'ticket' => 'M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z',
        'check' => 'M5 13l4 4L19 7',
        'usercheck' => 'M9 12a4 4 0 100-8 4 4 0 000 8zM3 20a6 6 0 0112 0M16 11l2 2 4-4',
        'users' => 'M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-4.13a4 4 0 11-8 0 4 4 0 018 0zm6 0a3 3 0 11-6 0 3 3 0 016 0z',
        'refresh' => 'M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15',
        'cal' => 'M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z',
        'bulb' => 'M9 18h6m-5 3h4M12 3a6 6 0 00-3.5 10.9c.6.5 1 1.2 1 2V16h5v-.1c0-.8.4-1.5 1-2A6 6 0 0012 3z',
        'download' => 'M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V4',
        'chevron' => 'M19 9l-7 7-7-7',
        'megaphone' => 'M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z',
    ];
    $icon = fn ($n, $c = 'h-4 w-4') => '<svg class="' . $c . '" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="' . $ic[$n] . '"/></svg>';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kelola Peserta &amp; Presensi - {{ $kegiatan['judul'] }} | FOMO</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#FFF5F5] font-['Plus_Jakarta_Sans'] text-[#3B0A12] antialiased">

    @include('penyelenggara.navbar-penyelenggara', ['menuAktif' => 'kelola-peserta'])

    <main class="mx-auto w-full max-w-[1200px] px-4 pb-8 pt-5 sm:px-6 sm:pb-12 sm:pt-8 xl:px-0">
        {{-- JUDUL + PEMILIH KEGIATAN + EKSPOR --}}
        <section class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
            <div class="max-w-xl">
                <div class="mb-2 flex flex-wrap items-center gap-2">
                    <span class="rounded-full px-3 py-1 text-[10px] font-bold {{ $isSelesai ? 'bg-[#75000F] text-white' : 'bg-green-100 text-green-700' }}">
                        {{ $isSelesai ? 'Kegiatan Selesai · Mode Rekap' : 'Kegiatan Aktif · Presensi Terbuka' }}
                    </span>
                </div>
                <h1 class="text-xl font-extrabold text-[#75000F] sm:text-2xl md:text-3xl">
                    Kelola Peserta &amp; Presensi
                </h1>
                <p class="mt-2 text-xs leading-relaxed text-[#9B2C4A] sm:text-sm">
                    @if ($isSelesai)
                        Kegiatan ini telah selesai. Pantau hasil akhir kehadiran, antrean waiting list, dan unduh laporan CSV dalam satu halaman.
                    @else
                        Pilih kegiatan di kanan, catat kehadiran peserta lewat tombol atau kode tiket, lalu pantau rekap &amp; unduh CSV di sini.
                    @endif
                </p>
            </div>

            <div class="flex flex-col gap-3 sm:flex-row sm:items-stretch">
                <div class="relative min-w-0 flex-1 lg:w-[340px]">
                    {{-- Tombol Dropdown --}}
                    <button type="button" id="btnDropdownKegiatan" class="w-full rounded-2xl bg-white p-3 text-left shadow-sm transition hover:bg-gray-50 focus:outline-none">
                        <p class="text-[9px] font-bold tracking-widest text-[#9B2C4A]">
                            1. PILIH KEGIATAN
                        </p>
                        <div class="mt-1 flex w-full items-center justify-between gap-2">
                            <span class="flex items-center gap-2 truncate text-xs font-bold">
                                <span class="h-2 w-2 shrink-0 rounded-full {{ $isSelesai ? 'bg-[#9B2C4A]' : 'bg-green-500' }}"></span>
                                {{ $kegiatan['judul'] }}
                            </span>
                            <span class="shrink-0 text-[#75000F]">{!! $icon('chevron', 'h-3.5 w-3.5') !!}</span>
                        </div>
                        <p class="mt-1 flex items-center gap-1.5 text-[11px] text-[#9B2C4A]">{!! $icon('cal', 'h-3 w-3') !!} {{ $kegiatan['waktu'] }}</p>
                    </button>

                    {{-- Menu Dropdown --}}
                    <div id="menuDropdownKegiatan" class="absolute left-0 right-0 top-full z-50 mt-2 hidden max-h-60 overflow-y-auto rounded-2xl border border-[#FBD5DD] bg-white p-2 shadow-xl">
                        @foreach($semuaEvent as $ev)
                            <a href="{{ route('penyelenggara.kegiatan.peserta', $ev->share_slug) }}"
                               class="block rounded-lg px-3 py-2 text-xs transition hover:bg-[#FFF0F1] {{ $ev->share_slug === $event->share_slug ? 'bg-[#FFE4E6] font-bold text-[#75000F]' : 'text-gray-700' }}">
                                <span class="block truncate">{{ $ev->title }}</span>
                                <span class="text-[10px] text-[#9B2C4A]">{{ $ev->start_at->translatedFormat('d M Y') }} · {{ $ev->isEnded() ? 'Selesai' : 'Aktif' }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>

                <a href="{{ route('penyelenggara.kegiatan.rekap.ekspor', $event->share_slug) }}" id="unduh"
                   class="inline-flex shrink-0 items-center justify-center gap-2 rounded-2xl bg-[#75000F] px-5 py-3 text-xs font-semibold text-white shadow-sm transition hover:bg-[#5E000C]">
                    {!! $icon('download', 'h-3.5 w-3.5') !!} Unduh Rekap CSV
                </a>

                <button type="button" id="sinkron"
                        class="inline-flex shrink-0 items-center justify-center gap-2 rounded-2xl bg-white px-4 py-3 text-xs font-semibold text-[#75000F] shadow-sm transition hover:bg-gray-50">
                    <span id="ikonSinkron">{!! $icon('refresh', 'h-3.5 w-3.5') !!}</span> Sinkron
                </button>
            </div>
        </section>

        {{-- KONTEN UTAMA --}}
        <div class="mt-6 grid gap-5 lg:grid-cols-[minmax(0,1fr)_340px]">

            {{-- KIRI: PENCARIAN, PRESENSI, & DAFTAR PESERTA --}}
            <div class="space-y-4">

                {{-- Pencarian + absen cepat (mode aktif) / info selesai (mode selesai) --}}
                <div class="rounded-2xl bg-white p-4 shadow-sm">
                    <div class="flex flex-col gap-3 lg:flex-row lg:items-center">
                        <div class="relative flex-1">
                            <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-[#E58BA0]">{!! $icon('search', 'h-4 w-4') !!}</span>
                            <input id="cari" type="text" placeholder="Cari nama peserta, email, atau kode tiket..."
                                   class="w-full rounded-xl border border-[#FBD5DD] bg-white py-2.5 pl-10 pr-9 text-xs text-[#3B0A12] outline-none placeholder:text-[#F0A9B8] focus:border-[#8B0A1F] focus:ring-2 focus:ring-[#8B0A1F]/20">
                            <button type="button" id="hapusCari" aria-label="Hapus pencarian"
                                    class="absolute right-3 top-1/2 hidden -translate-y-1/2 text-[#75000F]">{!! $icon('x', 'h-3.5 w-3.5') !!}</button>
                        </div>

                        @if ($isSelesai)
                            <span class="inline-flex shrink-0 items-center justify-center rounded-full bg-[#FFF5F5] px-4 py-2 text-[11px] font-semibold text-[#9B2C4A] ring-1 ring-[#FBD5DD]">
                                Presensi Ditutup · Mode Rekap Akhir
                            </span>
                        @else
                            <div id="absen" class="flex flex-col gap-2 sm:flex-row sm:items-center">
                                <div class="relative w-full sm:w-40">
                                    <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-[#E58BA0]">{!! $icon('ticket', 'h-4 w-4') !!}</span>
                                    <input id="kode" type="text" maxlength="11" placeholder="KODE TIKET..."
                                           class="w-full rounded-xl border border-[#FBD5DD] bg-white py-2.5 pl-9 pr-3 text-xs uppercase text-[#3B0A12] outline-none placeholder:text-[#F0A9B8] focus:border-[#8B0A1F] focus:ring-2 focus:ring-[#8B0A1F]/20">
                                </div>
                                <button type="button" id="absenkan"
                                        class="inline-flex w-full items-center justify-center gap-1.5 rounded-xl bg-gradient-to-r from-[#8B0A1F] to-[#6B0716] px-5 py-2.5 text-xs font-semibold text-white shadow-sm transition hover:opacity-95 sm:w-auto">
                                    {!! $icon('check', 'h-3.5 w-3.5') !!} Absenkan
                                </button>
                            </div>
                        @endif
                    </div>

                    <p id="pesanKode" class="mt-2 hidden text-[11px] font-medium"></p>

                    <div class="mt-3 flex flex-col gap-2 sm:flex-row sm:flex-wrap sm:items-center sm:justify-between">
                        <div class="flex flex-wrap gap-2">
                            <button type="button" data-filter="semua" class="rounded-full bg-[#75000F] px-3.5 py-1.5 text-[11px] font-semibold text-white transition">
                                Semua (<span data-count="semua">{{ $semuaCount }}</span>)
                            </button>
                            <button type="button" data-filter="belum" class="rounded-full bg-[#FFE4E6] px-3.5 py-1.5 text-[11px] font-semibold text-[#75000F] transition">
                                {{ $isSelesai ? 'Tidak Hadir' : 'Belum Hadir' }} (<span data-count="belum">{{ $belum }}</span>)
                            </button>
                            <button type="button" data-filter="sudah" class="rounded-full bg-[#FFE4E6] px-3.5 py-1.5 text-[11px] font-semibold text-[#75000F] transition">
                                Hadir (<span data-count="sudah">{{ $sudah }}</span>)
                            </button>
                            <button type="button" data-filter="waitinglist" class="rounded-full bg-[#FFE4E6] px-3.5 py-1.5 text-[11px] font-semibold text-[#75000F] transition">
                                Waiting List (<span data-count="waitinglist">{{ $waitinglist }}</span>)
                            </button>
                        </div>
                        <p class="text-[11px] text-[#4A0510]">Menampilkan <span id="tampil">{{ $semuaCount }}</span> peserta</p>
                    </div>
                </div>

                {{-- Daftar peserta --}}
                <div class="rounded-2xl bg-white p-4 shadow-sm">
                    <h2 class="flex items-center gap-2 text-sm font-bold text-[#75000F]">
                        {!! $icon('users') !!}
                        2. Daftar Peserta &amp; Status Kehadiran
                    </h2>

                    <ul class="mt-3 space-y-2">
                        @foreach ($peserta as $p)
                            <li data-peserta data-id="{{ $p['id'] }}" data-status="{{ $p['status'] ?? 'terdaftar' }}" data-hadir="{{ $p['hadir'] ? 1 : 0 }}"
                                data-nama-asli="{{ $p['nama'] }}" data-nama="{{ strtolower($p['nama']) }}"
                                data-kode="{{ strtoupper($p['kode']) }}" data-email="{{ strtolower($p['email']) }}"
                                class="group flex flex-col gap-3 rounded-xl border border-[#FBD5DD] bg-white p-3 transition data-[hadir=1]:border-l-4 data-[hadir=1]:border-l-green-500 data-[hadir=1]:bg-green-50/30 sm:flex-row sm:items-center sm:justify-between">

                                <div class="flex min-w-0 items-center gap-3">
                                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full text-xs font-bold {{ $p['warna'] }}">{{ $p['inisial'] }}</span>
                                    <div class="min-w-0">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <p class="text-xs font-bold">{{ $p['nama'] }}</p>
                                            <span class="rounded bg-[#FFE4E6] px-1.5 py-0.5 text-[9px] font-bold tracking-wide text-[#75000F]">{{ $p['kode'] }}</span>
                                        </div>
                                        @if ($p['tiket'])
                                            <span class="mt-1 inline-block rounded-full px-2 py-0.5 text-[9px] font-semibold ring-1 {{ ($p['status'] ?? '') === 'waitinglist' ? 'bg-amber-50 text-amber-800 ring-amber-200' : 'bg-white text-[#75000F] ring-[#FBD5DD]' }}">{{ $p['tiket'] }}</span>
                                        @endif
                                        <p class="mt-1 truncate text-[11px] text-[#9B2C4A]">{{ $p['email'] }}@if ($p['catatan']) • {{ $p['catatan'] }}@endif</p>
                                    </div>
                                </div>

                                <div class="w-full sm:w-auto sm:shrink-0">
                                    @if (($p['status'] ?? 'terdaftar') === 'waitinglist')
                                        <div class="flex items-center justify-end">
                                            <span class="inline-flex items-center rounded-full bg-amber-100 px-3 py-1.5 text-[11px] font-semibold text-amber-800">
                                                Antrean Waiting List
                                            </span>
                                        </div>
                                    @elseif ($isSelesai)
                                        <div class="flex items-center justify-end gap-2">
                                            @if (($p['status'] ?? '') === 'hadir')
                                                <span class="inline-flex items-center gap-1.5 rounded-full bg-green-100 px-3.5 py-1.5 text-[11px] font-semibold text-green-700">
                                                    {!! $icon('check', 'h-3.5 w-3.5') !!} Hadir · {{ $p['hadir'] }} WIB
                                                </span>
                                            @else
                                                <span class="inline-flex items-center rounded-full bg-[#FFE4E6] px-3.5 py-1.5 text-[11px] font-semibold text-[#9B2C4A]">
                                                    Tidak Hadir
                                                </span>
                                            @endif
                                        </div>
                                    @else
                                        {{-- belum hadir --}}
                                        <div class="flex flex-wrap items-center justify-between gap-2 sm:gap-3 group-data-[hadir=1]:hidden sm:justify-end">
                                            <span class="text-[11px] text-[#9B2C4A]">Belum Hadir</span>
                                            <button type="button" data-tandai
                                                    class="inline-flex items-center gap-1.5 rounded-full border border-[#75000F] bg-white px-3.5 py-1.5 text-[11px] font-semibold text-[#75000F] transition hover:bg-[#FFE4E6]">
                                                {!! $icon('usercheck', 'h-3.5 w-3.5') !!} Tandai Hadir
                                            </button>
                                        </div>
                                        {{-- sudah hadir --}}
                                        <div class="hidden flex-wrap items-center justify-between gap-2 sm:gap-3 group-data-[hadir=1]:flex sm:justify-end">
                                            <span class="text-[11px] text-[#4A0510]">Hadir: <span data-jam>{{ $p['hadir'] }}</span> WIB</span>
                                            <div class="flex items-center gap-2">
                                                {{-- Tombol Batal Absen --}}
                                                <button type="button" data-batal
                                                        class="text-[10px] font-semibold text-red-500 hover:underline">
                                                    Batal
                                                </button>
                                                <span class="inline-flex items-center gap-1.5 rounded-full bg-[#75000F] px-3.5 py-1.5 text-[11px] font-semibold text-white">
                                                    {!! $icon('check', 'h-3.5 w-3.5') !!} Sudah Hadir
                                                </span>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ul>

                    @if ($semuaCount === 0)
                        <p class="mt-4 text-center text-xs text-[#9B2C4A]">Belum ada peserta yang mendaftar di kegiatan ini.</p>
                    @endif

                    <p id="kosong" class="mt-4 hidden text-center text-xs text-[#9B2C4A]">Tidak ada peserta yang cocok.</p>

                    <div class="mt-4 flex flex-col items-center justify-between gap-3 text-[11px] text-[#9B2C4A] sm:flex-row">
                        <p>Menampilkan {{ $total }} peserta terkonfirmasi @if ($waitinglist > 0) · {{ $waitinglist }} waiting list @endif</p>
                    </div>
                </div>
            </div>

            {{-- KANAN: REKAP PRESENSI & PANDUAN ALUR --}}
            <aside class="space-y-4 lg:sticky lg:top-6 lg:self-start">
                <div class="rounded-2xl bg-white p-4 shadow-sm">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <h2 class="text-sm font-bold">3. Rekap Presensi</h2>
                            <p class="mt-0.5 text-[11px] text-[#9B2C4A]">Ringkasan kehadiran tersinkron dengan database</p>
                        </div>
                        <span class="shrink-0 rounded-full border border-[#FBD5DD] px-2 py-0.5 text-[9px] font-semibold text-[#75000F]">
                            {{ $isSelesai ? 'Final' : 'Real-time' }}
                        </span>
                    </div>

                    <div class="mt-4 grid grid-cols-2 gap-2">
                        <div class="rounded-xl bg-[#FFF5F5] p-3">
                            <p class="text-[10px] text-[#9B2C4A]">Total Terdaftar</p>
                            <p class="mt-1 text-2xl font-extrabold">{{ $total }}</p>
                            <p class="mt-1 text-[9px] text-[#9B2C4A]">Kuota: {{ $kegiatan['kuota'] }} Peserta</p>
                        </div>
                        <div class="rounded-xl bg-[#FFE4E6] p-3">
                            <p class="text-[10px] text-[#9B2C4A]">Sudah Hadir</p>
                            <p class="mt-1 text-2xl font-extrabold"><span id="nSudah">{{ $sudah }}</span> <span class="text-xs font-semibold text-[#9B2C4A]">/ {{ $total }}</span></p>
                            <p class="mt-1 text-[9px] text-[#9B2C4A]"><span id="pHadir">{{ $persenHadir }}</span>% Kehadiran</p>
                        </div>
                        <div class="rounded-xl bg-[#FFF5F5] p-3">
                            <p class="text-[10px] text-[#9B2C4A]">{{ $isSelesai ? 'Tidak Hadir' : 'Belum Hadir' }}</p>
                            <p id="nBelum" class="mt-1 text-2xl font-extrabold text-[#75000F]">{{ $belum }}</p>
                            <p class="mt-1 text-[9px] text-[#9B2C4A]">{{ $isSelesai ? 'Tidak check-in' : 'Menunggu Check-in' }}</p>
                        </div>
                        <div class="rounded-xl bg-amber-50 p-3">
                            <p class="text-[10px] text-amber-800">Waiting List</p>
                            <p id="nWaiting" class="mt-1 text-2xl font-extrabold text-amber-700">{{ $waitinglist }}</p>
                            <p class="mt-1 text-[9px] text-amber-700">Antrean kuota penuh</p>
                        </div>
                    </div>

                    <div class="mt-4">
                        <div class="flex flex-col gap-1 text-[11px] sm:flex-row sm:items-center sm:justify-between sm:gap-2">
                            <span class="text-[#4A0510]">{{ $isSelesai ? 'Tingkat Kehadiran' : 'Kapasitas Terisi' }} ({{ $isSelesai ? $sudah : $total }} dari {{ $isSelesai ? $total : $kegiatan['kuota'] }} Peserta)</span>
                            <span class="font-bold text-[#75000F]">{{ $isSelesai ? $persenHadir : $persenKapasitas }}%</span>
                        </div>
                        <div class="mt-1.5 h-2 overflow-hidden rounded-full bg-[#FBD5DD]">
                            <div class="h-full rounded-full bg-[#75000F]" style="width: {{ min($isSelesai ? $persenHadir : $persenKapasitas, 100) }}%"></div>
                        </div>
                    </div>

                    @unless ($isSelesai)
                        <div class="mt-4 rounded-xl border border-[#FBD5DD] bg-[#FFF5F7]/70 p-3">
                            <p class="text-[11px] font-bold text-[#8B0A1F]">Ingatkan Peserta (Web &amp; Email)</p>
                            <p class="mt-0.5 text-[10px] leading-relaxed text-[#B5546A]">
                                Kirim pengingat acara langsung ke notifikasi website dan email {{ $total }} peserta terdaftar.
                            </p>
                            <input type="text" id="pesanPengingat" maxlength="500"
                                   placeholder="Catatan tambahan (opsional)..."
                                   class="mt-2 w-full rounded-xl border border-[#FBD5DD] bg-white px-3 py-2 text-[11px] text-[#3B0A12] outline-none placeholder:text-[#F0A9B8] focus:border-[#8B0A1F] focus:ring-2 focus:ring-[#8B0A1F]/20">
                            <button type="button" id="btnIngatkanPeserta" @disabled($total === 0)
                                    class="mt-2 inline-flex w-full items-center justify-center gap-1.5 rounded-xl bg-gradient-to-r from-[#8B0A1F] to-[#6B0716] px-4 py-2.5 text-[11px] font-semibold text-white shadow-sm transition hover:opacity-95 disabled:opacity-60">
                                {!! $icon('megaphone', 'h-3.5 w-3.5') !!}
                                <span id="labelIngatkanPeserta">Kirim Pengingat ke Semua Peserta</span>
                            </button>
                            <p id="statusIngatkan" class="mt-1.5 hidden text-[10px] font-semibold"></p>
                        </div>
                    @endunless

                    <div class="mt-4 rounded-xl border border-[#FBD5DD] bg-[#FFF8F8] p-3 text-[11px] text-[#9B2C4A]">
                        <p class="font-bold text-[#75000F]">Alur Mulai:</p>
                        <ol class="mt-1.5 list-inside list-decimal space-y-1">
                            <li>Pilih kegiatan pada kolom <strong class="text-[#75000F]">1. Pilih Kegiatan</strong> di atas.</li>
                            <li>{{ $isSelesai ? 'Filter atau cari peserta di daftar sebelah kiri.' : 'Cari nama atau masukkan kode tiket lalu klik Tandai Hadir.' }}</li>
                            <li>Klik <strong class="text-[#75000F]">Unduh Rekap CSV</strong> di atas kapan saja untuk laporan.</li>
                        </ol>
                    </div>
                </div>
            </aside>
        </div>
    </main>

    {{-- FOOTER --}}
    @include('penyelenggara.partials.footer-penyelenggara')

    {{-- Script JS --}}
    <script>
        const rows = [...document.querySelectorAll('[data-peserta]')];
        const chips = document.querySelectorAll('[data-filter]');
        const cari = document.getElementById('cari');
        const hapusCari = document.getElementById('hapusCari');
        const kodeInput = document.getElementById('kode');
        const pesanKode = document.getElementById('pesanKode');
        const tampil = document.getElementById('tampil');
        const kosong = document.getElementById('kosong');
        let filter = 'semua';

        function segarkan() {
            const q = cari.value.trim().toLowerCase();
            let n = 0;

            rows.forEach(r => {
                const hadir = r.dataset.hadir === '1';
                const status = r.dataset.status || 'terdaftar';
                const isWaiting = status === 'waitinglist';
                const isConfirmed = status !== 'waitinglist' && status !== 'dibatalkan';
                const cocokStatus =
                    filter === 'semua' ||
                    (filter === 'sudah' && isConfirmed && hadir) ||
                    (filter === 'belum' && isConfirmed && !hadir) ||
                    (filter === 'waitinglist' && isWaiting);
                const cocokCari = !q || r.dataset.nama.includes(q) || r.dataset.kode.toLowerCase().includes(q) || r.dataset.email.includes(q);
                const terlihat = cocokStatus && cocokCari;
                r.hidden = !terlihat;
                if (terlihat) n++;
            });

            tampil.textContent = n;
            kosong.classList.toggle('hidden', n !== 0 || rows.length === 0);
            hapusCari.classList.toggle('hidden', !q);

            const confirmedRows = rows.filter(r => r.dataset.status !== 'waitinglist' && r.dataset.status !== 'dibatalkan');
            const waitingRows = rows.filter(r => r.dataset.status === 'waitinglist');
            const total = confirmedRows.length;
            const sudah = confirmedRows.filter(r => r.dataset.hadir === '1').length;
            document.querySelector('[data-count="semua"]').textContent = rows.length;
            document.querySelector('[data-count="sudah"]').textContent = sudah;
            document.querySelector('[data-count="belum"]').textContent = total - sudah;
            document.querySelector('[data-count="waitinglist"]').textContent = waitingRows.length;
            document.getElementById('nSudah').textContent = sudah;
            document.getElementById('nBelum').textContent = total - sudah;
            document.getElementById('nWaiting').textContent = waitingRows.length;
            document.getElementById('pHadir').textContent = total ? Math.round(sudah / total * 100) : 0;
        }

        function tandai(r) {
            if (r.dataset.hadir === '1' || r.dataset.status === 'waitinglist' || r.dataset.status === 'dibatalkan') return false;

            const id = r.dataset.id;

            fetch(`/penyelenggara/kegiatan/absen/${id}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(res => res.json().then(data => ({ ok: res.ok, data })))
            .then(({ ok, data }) => {
                if (ok && data.success) {
                    const jamEl = r.querySelector('[data-jam]');
                    if (jamEl) jamEl.textContent = data.time;
                    r.dataset.hadir = '1';
                    r.dataset.status = 'hadir';
                    segarkan();
                } else {
                    alert(data.message || 'Gagal mengabsen peserta.');
                }
            })
            .catch(err => {
                console.error(err);
                alert('Terjadi kesalahan sistem.');
            });

            return true;
        }

        // FUNGSI BATAL ABSEN
        function batalkanHadir(r) {
            if (r.dataset.hadir === '0') return false;

            const id = r.dataset.id;

            fetch(`/penyelenggara/kegiatan/batal-absen/${id}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(res => res.json().then(data => ({ ok: res.ok, data })))
            .then(({ ok, data }) => {
                if (ok && data.success) {
                    const jamEl = r.querySelector('[data-jam]');
                    if (jamEl) jamEl.textContent = '';
                    r.dataset.hadir = '0';
                    r.dataset.status = 'terdaftar';
                    segarkan();
                } else {
                    alert(data.message || 'Gagal membatalkan absen.');
                }
            })
            .catch(err => {
                console.error(err);
                alert('Terjadi kesalahan sistem.');
            });

            return true;
        }

        function pesan(teks, jenis) {
            if (!pesanKode) return;
            pesanKode.textContent = teks;
            pesanKode.className = 'mt-2 text-[11px] font-medium ' +
                (jenis === 'ok' ? 'text-[#2E7D32]' : jenis === 'info' ? 'text-[#9B2C4A]' : 'text-[#B3261E]');
        }

        chips.forEach(c => c.addEventListener('click', () => {
            filter = c.dataset.filter;
            chips.forEach(x => {
                const aktif = x === c;
                x.classList.toggle('bg-[#75000F]', aktif);
                x.classList.toggle('text-white', aktif);
                x.classList.toggle('bg-[#FFE4E6]', !aktif);
                x.classList.toggle('text-[#75000F]', !aktif);
            });
            segarkan();
        }));

        cari.addEventListener('input', segarkan);
        hapusCari.addEventListener('click', () => { cari.value = ''; segarkan(); cari.focus(); });

        // Pasang event listener ke tombol batal & tandai
        rows.forEach(r => {
            const btnTandai = r.querySelector('[data-tandai]');
            if (btnTandai) btnTandai.addEventListener('click', () => { tandai(r); });

            const btnBatal = r.querySelector('[data-batal]');
            if (btnBatal) btnBatal.addEventListener('click', () => { batalkanHadir(r); });
        });

        function absenkan() {
            if (!kodeInput) return;
            const kode = kodeInput.value.trim().toUpperCase();
            if (kode.length < 4) { pesan('Masukkan minimal 4 karakter terakhir kode tiket.', 'galat'); return; }

            const hasil = rows.filter(r => r.dataset.kode.endsWith(kode));
            if (hasil.length === 0) { pesan('Kode tiket tidak ditemukan.', 'galat'); return; }
            if (hasil.length > 1) { pesan('Ada lebih dari satu peserta yang cocok, masukkan kode lebih lengkap.', 'galat'); return; }

            const r = hasil[0];
            if (r.dataset.status === 'waitinglist') { pesan(r.dataset.namaAsli + ' berada di antrean Waiting List.', 'galat'); return; }
            if (tandai(r)) { pesan(r.dataset.namaAsli + ' berhasil diabsen.', 'ok'); kodeInput.value = ''; }
            else { pesan(r.dataset.namaAsli + ' sudah tercatat hadir.', 'info'); }
            segarkan();
        }
        document.getElementById('absenkan')?.addEventListener('click', absenkan);
        kodeInput?.addEventListener('keydown', e => { if (e.key === 'Enter') absenkan(); });

        document.getElementById('sinkron').addEventListener('click', () => {
            const ikon = document.getElementById('ikonSinkron');
            ikon.classList.add('animate-spin');
            window.location.reload();
        });

        const btnIngatkan = document.getElementById('btnIngatkanPeserta');
        const labelIngatkan = document.getElementById('labelIngatkanPeserta');
        const statusIngatkan = document.getElementById('statusIngatkan');
        const inputPesanPengingat = document.getElementById('pesanPengingat');

        btnIngatkan?.addEventListener('click', async () => {
            const labelAwal = labelIngatkan.textContent;
            btnIngatkan.disabled = true;
            labelIngatkan.textContent = 'Mengirim pengingat...';
            statusIngatkan.classList.add('hidden');

            try {
                const res = await fetch('{{ route('penyelenggara.kegiatan.ingatkan', $event->share_slug) }}', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    },
                    body: JSON.stringify({
                        pesan: inputPesanPengingat ? inputPesanPengingat.value.trim() : '',
                    }),
                });
                const data = await res.json().catch(() => ({}));
                statusIngatkan.textContent = data.message || (res.ok ? 'Pengingat berhasil dikirim.' : 'Gagal mengirim pengingat.');
                statusIngatkan.className = 'mt-1.5 text-[10px] font-semibold ' + (res.ok && data.success ? 'text-green-700' : 'text-red-600');
                if (res.ok && data.success && inputPesanPengingat) {
                    inputPesanPengingat.value = '';
                }
            } catch (err) {
                statusIngatkan.textContent = 'Terjadi gangguan koneksi.';
                statusIngatkan.className = 'mt-1.5 text-[10px] font-semibold text-red-600';
            } finally {
                btnIngatkan.disabled = false;
                labelIngatkan.textContent = labelAwal;
            }
        });

        segarkan();

        // LOGIKA DROPDOWN KEGIATAN
        const btnDropdown = document.getElementById('btnDropdownKegiatan');
        const menuDropdown = document.getElementById('menuDropdownKegiatan');

        if (btnDropdown && menuDropdown) {
            btnDropdown.addEventListener('click', (e) => {
                e.stopPropagation();
                menuDropdown.classList.toggle('hidden');
            });

            document.addEventListener('click', (e) => {
                if (!menuDropdown.contains(e.target) && !btnDropdown.contains(e.target)) {
                    menuDropdown.classList.add('hidden');
                }
            });
        }
    </script>
</body>
</html>
