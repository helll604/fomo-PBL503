@php
    $total = count($peserta);
    $sudah = collect($peserta)->whereNotNull('hadir')->count();
    $belum = $total - $sudah;
    $persenHadir = $total ? round($sudah / $total * 100) : 0;
    $persenKapasitas = ($kegiatan['kuota'] ?? 0) > 0 ? round($total / $kegiatan['kuota'] * 100) : 0;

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
    <title>Kelola Peserta - FOMO</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#FFE8EB] font-['Plus_Jakarta_Sans'] text-[#4A0510] antialiased">

    @include('penyelenggara.navbar-penyelenggara', ['menuAktif' => 'kelola-peserta'])

    <main class="mx-auto w-full max-w-[1200px] px-4 pb-12 pt-8 sm:px-6 lg:px-0">
        {{-- JUDUL + KEGIATAN AKTIF --}}
        <section class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
            <div class="max-w-xl">
                <h1 class="text-2xl font-extrabold text-[#75000F] sm:text-3xl md:text-4xl">Peserta Kegiatan</h1>
                <p class="mt-2 text-xs leading-relaxed text-[#9B2C4A] sm:text-sm">
                    Cari peserta berdasarkan nama lengkap atau nomor registrasi tiket, lalu tandai kehadiran secara instan tanpa perlu kamera.
                </p>
            </div>

            <div class="flex flex-col gap-3 sm:flex-row sm:items-stretch">
                            <div class="relative min-w-0 flex-1 lg:w-[360px]">
                    {{-- Tombol Dropdown --}}
                    <button type="button" id="btnDropdownKegiatan" class="w-full rounded-2xl bg-white p-3 shadow-sm text-left transition hover:bg-gray-50 focus:outline-none">
                        <p class="text-[9px] font-bold tracking-widest text-[#9B2C4A]">KEGIATAN AKTIF TERPILIH</p>
                        <div class="mt-1 flex w-full items-center justify-between gap-2">
                            <span class="flex items-center gap-2 text-xs font-bold">
                                <span class="h-2 w-2 shrink-0 rounded-full bg-[#75000F]"></span>
                                {{ $kegiatan['judul'] }}
                            </span>
                            <span class="text-[#75000F]">{!! $icon('chevron', 'h-3.5 w-3.5') !!}</span>
                        </div>
                        <p class="mt-1 flex items-center gap-1.5 text-[11px] text-[#9B2C4A]">{!! $icon('cal', 'h-3 w-3') !!} {{ $kegiatan['waktu'] }}</p>
                    </button>

                    {{-- Menu Dropdown --}}
                    <div id="menuDropdownKegiatan" class="absolute left-0 right-0 top-full z-50 mt-2 hidden max-h-60 overflow-y-auto rounded-2xl border border-[#FBD5DD] bg-white p-2 shadow-xl">
                        @foreach($semuaEvent as $ev)
                            <a href="{{ route('penyelenggara.kegiatan.peserta', $ev->share_slug) }}" 
                               class="block rounded-lg px-3 py-2 text-xs transition hover:bg-[#FFF0F1] {{ $ev->share_slug === $event->share_slug ? 'bg-[#FFE4E6] font-bold text-[#75000F]' : 'text-gray-700' }}">
                                {{ $ev->title }}
                            </a>
                        @endforeach
                    </div>
                </div>

                <button type="button" id="sinkron"
                        class="inline-flex shrink-0 items-center justify-center gap-2 rounded-2xl bg-white px-4 py-3 text-xs font-semibold text-[#75000F] shadow-sm transition hover:bg-gray-50">
                    <span id="ikonSinkron">{!! $icon('refresh', 'h-3.5 w-3.5') !!}</span> Sinkron Data
                </button>
            </div>
        </section>

        {{-- PENGINGAT H-1 --}}
        <section class="mt-5 flex flex-col gap-4 rounded-2xl border border-[#FBD5DD] bg-white p-4 shadow-sm md:flex-row md:items-center md:justify-between">
            <div class="flex gap-3">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#75000F] text-white">{!! $icon('megaphone') !!}</span>
                <div>
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-[#FBD5DD] bg-[#FFF5F6] px-2.5 py-0.5 text-[9px] font-bold tracking-wide text-[#75000F]">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#75000F]"></span> H-1 ACARA: {{ strtoupper($kegiatan['tanggal']) }}
                    </span>
                    <h2 class="mt-1 text-sm font-bold">Kirim Pengingat H-1 (Broadcast Reminder)</h2>
                    <p class="mt-0.5 max-w-2xl text-xs leading-relaxed text-[#9B2C4A]">
                        Kirim pengingat Email &amp; Notifikasi Aplikasi otomatis ke {{ $total }} peserta terdaftar berisi tiket, rincian waktu, lokasi, dan persiapan acara.
                    </p>
                </div>
            </div>
            <button type="button" id="kirimPengingat" @disabled($total === 0)
                    class="inline-flex shrink-0 items-center justify-center gap-2 rounded-full bg-[#75000F] px-5 py-3 text-xs font-semibold text-white transition hover:bg-[#5E000C] disabled:opacity-70">
                {!! $icon('users', 'h-4 w-4') !!} <span id="labelPengingat">Kirim Pengingat H-1 ke Semua Peserta</span>
            </button>
        </section>

        {{-- KONTEN UTAMA --}}
        <div class="mt-5 grid gap-5 lg:grid-cols-[minmax(0,1fr)_340px]">

            {{-- KIRI --}}
            <div class="space-y-4">

                {{-- Pencarian + absen cepat --}}
                <div class="rounded-2xl bg-white p-4 shadow-sm">
                    <div class="flex flex-col gap-3 lg:flex-row lg:items-center">
                        <div class="relative flex-1">
                            <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-[#E58BA0]">{!! $icon('search', 'h-4 w-4') !!}</span>
                            <input id="cari" type="text" placeholder="Cari nama peserta atau nomor registrasi..."
                                   class="w-full rounded-full border border-[#FBD5DD] bg-[#FFF5F5] py-2.5 pl-10 pr-9 text-xs outline-none placeholder:text-[#E58BA0] focus:border-[#75000F]">
                            <button type="button" id="hapusCari" aria-label="Hapus pencarian"
                                    class="absolute right-3 top-1/2 hidden -translate-y-1/2 text-[#75000F]">{!! $icon('x', 'h-3.5 w-3.5') !!}</button>
                        </div>

                        <div id="absen" class="flex flex-col gap-2 sm:flex-row sm:items-center">
                            <div class="relative w-full sm:w-40">
                                <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-[#E58BA0]">{!! $icon('ticket', 'h-4 w-4') !!}</span>
                                <input id="kode" type="text" maxlength="11" placeholder="KODE TIKET..."
                                       class="w-full rounded-full border border-[#FBD5DD] bg-[#FFF5F5] py-2.5 pl-9 pr-3 text-xs uppercase outline-none placeholder:text-[#E58BA0] focus:border-[#75000F]">
                            </div>
                            <button type="button" id="absenkan"
                                    class="inline-flex w-full items-center justify-center gap-1.5 rounded-full bg-[#75000F] px-5 py-2.5 text-xs font-semibold text-white transition hover:bg-[#5E000C] sm:w-auto">
                                {!! $icon('check', 'h-3.5 w-3.5') !!} Absenkan
                            </button>
                        </div>
                    </div>

                    <p id="pesanKode" class="mt-2 hidden text-[11px] font-medium"></p>

                    <div class="mt-3 flex flex-col gap-2 sm:flex-row sm:flex-wrap sm:items-center sm:justify-between">
                        <div class="flex flex-wrap gap-2">
                            <button type="button" data-filter="semua" class="rounded-full bg-[#75000F] px-3.5 py-1.5 text-[11px] font-semibold text-white transition">Semua Peserta (<span data-count="semua">{{ $total }}</span>)</button>
                            <button type="button" data-filter="belum" class="rounded-full bg-[#FFE4E6] px-3.5 py-1.5 text-[11px] font-semibold text-[#75000F] transition">Belum Hadir (<span data-count="belum">{{ $belum }}</span>)</button>
                            <button type="button" data-filter="sudah" class="rounded-full bg-[#FFE4E6] px-3.5 py-1.5 text-[11px] font-semibold text-[#75000F] transition">Sudah Hadir (<span data-count="sudah">{{ $sudah }}</span>)</button>
                        </div>
                        <p class="text-[11px] text-[#4A0510]">Menampilkan <span id="tampil">{{ $total }}</span> peserta</p>
                    </div>
                </div>

                {{-- Daftar peserta --}}
                <div class="rounded-2xl bg-white p-4 shadow-sm">
                    <h2 class="flex items-center gap-2 text-sm font-bold text-[#75000F]">{!! $icon('users') !!} Daftar Peserta &amp; Presensi Cepat</h2>

                    <ul class="mt-3 space-y-2">
                        @foreach ($peserta as $p)
                            <li data-peserta data-id="{{ $p['id'] }}" data-hadir="{{ $p['hadir'] ? 1 : 0 }}"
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
                                            <span class="mt-1 inline-block rounded-full bg-white px-2 py-0.5 text-[9px] font-semibold text-[#75000F] ring-1 ring-[#FBD5DD]">{{ $p['tiket'] }}</span>
                                        @endif
                                        <p class="mt-1 truncate text-[11px] text-[#9B2C4A]">{{ $p['email'] }}@if ($p['catatan']) • {{ $p['catatan'] }}@endif</p>
                                    </div>
                                </div>

                                <div class="w-full sm:w-auto sm:shrink-0">
                                    {{-- belum hadir --}}
                                    <div class="flex items-center justify-between gap-3 group-data-[hadir=1]:hidden sm:justify-end">
                                        <span class="text-[11px] text-[#9B2C4A]">Belum Hadir</span>
                                        <button type="button" data-tandai
                                                class="inline-flex items-center gap-1.5 rounded-full border border-[#75000F] bg-white px-3.5 py-1.5 text-[11px] font-semibold text-[#75000F] transition hover:bg-[#FFE4E6]">
                                            {!! $icon('usercheck', 'h-3.5 w-3.5') !!} Tandai Hadir
                                        </button>
                                    </div>
                                    {{-- sudah hadir --}}
                                    <div class="hidden items-center justify-between gap-3 group-data-[hadir=1]:flex sm:justify-end">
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
                                </div>
                            </li>
                        @endforeach
                    </ul>

                    @if ($total === 0)
                        <p class="mt-4 text-center text-xs text-[#9B2C4A]">Belum ada peserta yang mendaftar di kegiatan ini.</p>
                    @endif

                    <p id="kosong" class="mt-4 hidden text-center text-xs text-[#9B2C4A]">Tidak ada peserta yang cocok.</p>

                    <div class="mt-4 flex flex-col items-center justify-between gap-3 text-[11px] text-[#9B2C4A] sm:flex-row">
                        <p>Menampilkan {{ $total }} dari {{ $total }} peserta terdaftar</p>
                        <div class="flex items-center gap-2">
                            <button type="button" class="rounded-full bg-[#FFE4E6] px-3 py-1 font-semibold text-[#75000F] opacity-60" disabled>Sebelumnya</button>
                            <span class="font-bold text-[#4A0510]">1</span>
                            <button type="button" class="rounded-full bg-[#FFE4E6] px-3 py-1 font-semibold text-[#75000F]">Berikutnya</button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- KANAN: RINGKASAN --}}
            <aside class="lg:sticky lg:top-6 lg:self-start">
                <div class="rounded-2xl bg-white p-4 shadow-sm">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <h2 class="text-sm font-bold">Ringkasan Presensi Kegiatan</h2>
                            <p class="mt-0.5 text-[11px] text-[#9B2C4A]">Data kehadiran tersinkron secara online</p>
                        </div>
                        <span class="shrink-0 rounded-full border border-[#FBD5DD] px-2 py-0.5 text-[9px] font-semibold text-[#75000F]">Update Real-time</span>
                    </div>

                    <div class="mt-4 grid grid-cols-1 gap-2 sm:grid-cols-3">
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
                            <p class="text-[10px] text-[#9B2C4A]">Sisa Belum Hadir</p>
                            <p id="nBelum" class="mt-1 text-2xl font-extrabold text-[#75000F]">{{ $belum }}</p>
                            <p class="mt-1 text-[9px] text-[#9B2C4A]">Menunggu Check-in</p>
                        </div>
                    </div>

                    <div class="mt-4">
                        <div class="flex flex-col gap-1 text-[11px] sm:flex-row sm:items-center sm:justify-between sm:gap-2">
                            <span class="text-[#4A0510]">Kapasitas Check-in ({{ $total }} dari {{ $kegiatan['kuota'] }} Peserta)</span>
                            <span class="font-bold text-[#75000F]">{{ $persenKapasitas }}%</span>
                        </div>
                        <div class="mt-1.5 h-2 overflow-hidden rounded-full bg-[#FBD5DD]">
                            <div class="h-full rounded-full bg-[#75000F]" style="width: {{ min($persenKapasitas, 100) }}%"></div>
                        </div>
                    </div>
                </div>
            </aside>
        </div>

        {{-- TIPS --}}
        <section class="mt-5 flex flex-col gap-3 rounded-2xl bg-white p-4 shadow-sm md:flex-row md:items-center md:justify-between">
            <div class="flex gap-3">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#FFE4E6] text-[#75000F]">{!! $icon('bulb') !!}</span>
                <div>
                    <h2 class="text-xs font-bold">Tips Presensi Cepat &amp; Akurat untuk Petugas Lapangan</h2>
                    <p class="mt-0.5 max-w-3xl text-[11px] leading-relaxed text-[#9B2C4A]">
                        Gunakan kolom pencarian cepat untuk mencari nama atau 4 digit akhir kode tiket. Tekan tombol "Tandai Hadir" untuk mencatat kehadiran secara seketika tanpa antre.
                    </p>
                </div>
            </div>
            <button type="button" id="unduh"
                    class="inline-flex w-full shrink-0 items-center justify-center gap-2 rounded-full bg-[#75000F] px-5 py-3 text-xs font-semibold text-white transition hover:bg-[#5E000C] sm:w-auto">
                {!! $icon('download') !!} Unduh Laporan Kehadiran Sementara (CSV)
            </button>
        </section>
    </main>

    {{-- FOOTER --}}
    <footer class="mt-8 bg-[#75000F] text-white">
        <div class="mx-auto flex w-full max-w-[1800px] flex-col gap-8 px-6 pt-10 md:flex-row md:justify-between md:px-[6%]">
            <div>
                <img src="{{ asset('images/logo-fomo.png') }}" alt="FOMO" class="h-6 w-auto brightness-0 invert">
                <p class="mt-2 text-xs text-[#FBD5DD]">Platform Kegiatan Komunitas</p>
            </div>
            <ul class="flex flex-wrap gap-x-8 gap-y-2 text-xs text-[#FBD5DD]">
                <li><a href="#" class="hover:text-white">Bantuan</a></li>
                <li><a href="#" class="hover:text-white">Syarat &amp; Ketentuan</a></li>
                <li><a href="#" class="hover:text-white">Kebijakan Privasi</a></li>
            </ul>
        </div>
        <div class="mx-auto flex w-full max-w-[1800px] flex-col gap-1 px-6 py-8 text-xs text-[#FBD5DD] md:flex-row md:justify-between md:px-[6%]">
            <p>© 2025 FOMO. Hak Cipta Dilindungi Undang-Undang.</p>
            <p>Dirancang untuk Pengelola &amp; Komunitas Kegiatan</p>
        </div>
    </footer>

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
                const cocokStatus = filter === 'semua' || (filter === 'sudah' && hadir) || (filter === 'belum' && !hadir);
                const cocokCari = !q || r.dataset.nama.includes(q) || r.dataset.kode.toLowerCase().includes(q) || r.dataset.email.includes(q);
                const terlihat = cocokStatus && cocokCari;
                r.hidden = !terlihat;
                if (terlihat) n++;
            });

            tampil.textContent = n;
            kosong.classList.toggle('hidden', n !== 0 || rows.length === 0);
            hapusCari.classList.toggle('hidden', !q);

            const total = rows.length;
            const sudah = rows.filter(r => r.dataset.hadir === '1').length;
            document.querySelector('[data-count="semua"]').textContent = total;
            document.querySelector('[data-count="sudah"]').textContent = sudah;
            document.querySelector('[data-count="belum"]').textContent = total - sudah;
            document.getElementById('nSudah').textContent = sudah;
            document.getElementById('nBelum').textContent = total - sudah;
            document.getElementById('pHadir').textContent = total ? Math.round(sudah / total * 100) : 0;
        }

        function tandai(r) {
            if (r.dataset.hadir === '1') return false;
            
            const id = r.dataset.id; 
            
            fetch(`/penyelenggara/kegiatan/absen/${id}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(res => {
                if (!res.ok) throw new Error('Gagal terhubung ke server');
                return res.json();
            })
            .then(data => {
                if (data.success) {
                    r.querySelector('[data-jam]').textContent = data.time;
                    r.dataset.hadir = '1';
                    segarkan();
                } else {
                    alert('Gagal mengabsen peserta.');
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
            .then(res => {
                if (!res.ok) throw new Error('Gagal terhubung ke server');
                return res.json();
            })
            .then(data => {
                if (data.success) {
                    r.querySelector('[data-jam]').textContent = '';
                    r.dataset.hadir = '0';
                    segarkan();
                } else {
                    alert('Gagal membatalkan absen.');
                }
            })
            .catch(err => {
                console.error(err);
                alert('Terjadi kesalahan sistem.');
            });
            
            return true;
        }

        function pesan(teks, jenis) {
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
            const kode = kodeInput.value.trim().toUpperCase();
            if (kode.length < 4) { pesan('Masukkan minimal 4 karakter terakhir kode tiket.', 'galat'); return; }

            const hasil = rows.filter(r => r.dataset.kode.endsWith(kode));
            if (hasil.length === 0) { pesan('Kode tiket tidak ditemukan.', 'galat'); return; }
            if (hasil.length > 1) { pesan('Ada lebih dari satu peserta yang cocok, masukkan kode lebih lengkap.', 'galat'); return; }

            const r = hasil[0];
            if (tandai(r)) { pesan(r.dataset.namaAsli + ' berhasil diabsen.', 'ok'); kodeInput.value = ''; }
            else { pesan(r.dataset.namaAsli + ' sudah tercatat hadir.', 'info'); }
            segarkan();
        }
        document.getElementById('absenkan').addEventListener('click', absenkan);
        kodeInput.addEventListener('keydown', e => { if (e.key === 'Enter') absenkan(); });

        const btnPengingat = document.getElementById('kirimPengingat');
        const labelPengingat = document.getElementById('labelPengingat');
        btnPengingat.addEventListener('click', () => {
            const awal = labelPengingat.textContent;
            btnPengingat.disabled = true;
            labelPengingat.textContent = 'Pengingat terkirim ✓';
            setTimeout(() => { labelPengingat.textContent = awal; btnPengingat.disabled = false; }, 2500);
        });

        document.getElementById('sinkron').addEventListener('click', () => {
            const ikon = document.getElementById('ikonSinkron');
            ikon.classList.add('animate-spin');
            setTimeout(() => ikon.classList.remove('animate-spin'), 1000);
        });

        document.getElementById('unduh').addEventListener('click', () => {
            const baris = [['Nama', 'Kode Tiket', 'Email', 'Status', 'Jam Hadir']];
            rows.forEach(r => {
                const hadir = r.dataset.hadir === '1';
                baris.push([
                    r.dataset.namaAsli,
                    r.dataset.kode,
                    r.dataset.email,
                    hadir ? 'Sudah Hadir' : 'Belum Hadir',
                    hadir ? r.querySelector('[data-jam]').textContent : ''
                ]);
            });
            const csv = baris.map(b => b.map(v => '"' + String(v).replace(/"/g, '""') + '"').join(',')).join('\n');
            const a = document.createElement('a');
            a.href = URL.createObjectURL(new Blob(['\ufeff' + csv], { type: 'text/csv;charset=utf-8;' }));
            a.download = 'kehadiran-sementara.csv';
            a.click();
            URL.revokeObjectURL(a.href);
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