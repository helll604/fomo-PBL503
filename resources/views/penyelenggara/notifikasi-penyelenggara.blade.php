@php
    $notifikasi = $notifikasi ?? [
        [
            'id' => 1,
            'kategori' => 'keuangan',
            'ikon' => 'cek',
            'warna_ikon' => 'bg-[#DDF5E3] text-[#1E9E4F]',
            'label' => 'Dana Cair',
            'warna_label' => 'bg-[#DDF5E3] text-[#1E7A4C]',
            'waktu' => '10 menit yang lalu',
            'menit' => 10,
            'baru' => true,
            'judul' => 'Pencairan Dana Event Meetup Komunitas Kreatif Berhasil Ditransfer! 💰',
            'isi' => 'Dana bersih sebesar <strong>Rp 2.850.000</strong> telah berhasil ditransfer ke rekening BCA PT Kreasi Bersama (No. Rek: <code class="rounded bg-[#FFE3E3] px-1.5 py-0.5 text-[10px]">**** 8821</code>). Silakan periksa mutasi rekening Anda.',
            'aksi' => null,
        ],
        [
            'id' => 2,
            'kategori' => 'keuangan',
            'ikon' => 'jam',
            'warna_ikon' => 'bg-[#FFF3D6] text-[#B7791F]',
            'label' => 'Dalam Proses Review',
            'warna_label' => 'bg-[#FFF3D6] text-[#9A6A14]',
            'waktu' => '2 jam yang lalu',
            'menit' => 120,
            'baru' => true,
            'judul' => 'Pengajuan Pencairan Dana Workshop Branding UMKM Sedang Diproses ⏳',
            'isi' => 'Pencairan dana tiket sebesar <strong>Rp 2.660.000</strong> sedang diverifikasi oleh sistem keuangan FOMO. Estimasi dana masuk ke rekening tujuan dalam waktu maksimal 1×24 jam kerja (H+1).',
            'aksi' => null,
        ],
        [
            'id' => 3,
            'kategori' => 'event',
            'ikon' => 'bendera',
            'warna_ikon' => 'bg-[#FFE3E3] text-[#720011]',
            'label' => 'Event Selesai',
            'warna_label' => 'bg-[#FFE3E3] text-[#720011]',
            'waktu' => 'Kemarin, 16:30 WIB',
            'menit' => 1590,
            'baru' => false,
            'judul' => 'Kegiatan Telah Ditandai Selesai: Meetup Komunitas Kreatif 🎉',
            'isi' => 'Status kegiatan telah berhasil diperbarui menjadi \'Selesai\'. Rekapitulasi kehadiran <strong>35/38 peserta (92%)</strong> telah tersimpan permanen. Survei kepuasan peserta dan e-sertifikat otomatis dikirimkan ke email peserta terdaftar.',
            'aksi' => [
                'teks' => 'Tinjau Rekap Presensi',
                'jenis' => 'link',
                'slug' => 'meetup-komunitas-kreatif-sesi-kolaborasi-portofolio-review',
            ],
        ],
        [
            'id' => 4,
            'kategori' => 'event',
            'ikon' => 'sampah-daftar',
            'warna_ikon' => 'bg-[#FFF1F0] text-[#E11D2E]',
            'label' => 'Event Dihapus',
            'warna_label' => 'bg-[#FFE3E3] text-[#720011]',
            'waktu' => '3 hari yang lalu',
            'menit' => 4320,
            'baru' => false,
            'judul' => 'Event \'Sesi Diskusi Desain Grafis Pra-Meetup\' Berhasil Dihapus',
            'isi' => 'Event dijadwalkan telah dihapus secara permanen dari sistem dasbor sesuai konfirmasi Anda. Tautan pendaftaran publik telah dinonaktifkan dan tidak dapat diakses kembali oleh pengguna.',
            'aksi' => null,
        ],
        [
            'id' => 5,
            'kategori' => 'peserta',
            'ikon' => 'tabel',
            'warna_ikon' => 'bg-[#FFE3E3] text-[#720011]',
            'label' => 'Ekspor Selesai',
            'warna_label' => 'bg-[#FFE3E3] text-[#720011]',
            'waktu' => '4 hari yang lalu',
            'menit' => 5760,
            'baru' => false,
            'judul' => 'Ekspor Data Peserta \'Meetup Komunitas Kreatif: Sesi Kolaborasi\' Siap Diunduh 📊',
            'isi' => 'File rekapitulasi data seluruh peserta (<strong>38 peserta</strong>) meliputi Nama Lengkap, Nomor Registrasi, Kontak WhatsApp, Status Kehadiran, dan Waktu Check-in telah dibuat dalam format <code class="rounded bg-[#FFE3E3] px-1.5 py-0.5 text-[10px]">.xlsx</code> (Excel) dan <code class="rounded bg-[#FFE3E3] px-1.5 py-0.5 text-[10px]">.csv</code>.',
            'aksi' => [
                'teks' => 'Unduh File (.xlsx)',
                'jenis' => 'unduh',
            ],
        ],
    ];

    $hitung = fn ($kat) => collect($notifikasi)->where('kategori', $kat)->count();
    $jumlahBaru = collect($notifikasi)->where('baru', true)->count();

    $ic = [
        'cek' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
        'jam' => 'M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z', 
        'bendera' => 'M4 21V4m0 0l5-1.5 5 2 6-1.5v9l-6 1.5-5-2L4 13',
        'tabel' => 'M3 10h18M3 14h18M10 4v16M5 4h14a2 2 0 012 2v12a2 2 0 01-2 2H5a2 2 0 01-2-2V6a2 2 0 012-2z',
        'panah-bawah' => 'M19 9l-7 7-7-7',
        'cek-semua' => 'M5 13l4 4L19 7',
        'unduh' => 'M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V4',
        'rekap' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4',
        'lonceng' => 'M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2a2 2 0 01-.6 1.4L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9',
        'sampah-daftar' => 'M3 7h11M5 7l.8 11a2 2 0 002 1.9h2.4a2 2 0 002-1.9L13 7M7 7V5a1 1 0 011-1h2a1 1 0 011 1v2M16 9h5M16 13h5M16 17h4',
        'cek-ganda' => 'M18 6L7 17l-5-5M22 10l-7.5 7.5L13 16',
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
    <title>FOMO - Notifikasi Host</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

{{-- REVISI: Memperbaiki typo pada bg-[[#FFE8EB] menjadi bg-[#FFE8EB] --}}
<body class="flex min-h-screen flex-col bg-[#FFE8EB] font-['Plus_Jakarta_Sans'] text-[#720011] antialiased">

    @include('penyelenggara.navbar-penyelenggara', ['menuAktif' => 'notifikasi'])

    {{-- REVISI: Menyesuaikan lebar max-w, padding, dan jarak agar mirip dengan halaman Peserta Kegiatan --}}
    <main class="mx-auto w-full max-w-[1200px] px-4 pb-12 pt-8 sm:px-6 lg:px-0">

        {{-- Judul + tombol tandai semua --}}
        <section class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between mb-8">
            <div class="max-w-xl">
                <h1 class="text-2xl font-extrabold text-[#75000F] sm:text-3xl md:text-4xl">Notifikasi</h1>
                <p class="mt-2 text-xs leading-relaxed text-[#9B2C4A] sm:text-sm">
                    Pantau pembaruan status pencairan dana, progres event, aktivitas peserta, dan aksi operasional komunitasmu secara real-time.
                </p>
            </div>

            <div class="flex flex-col gap-3 sm:flex-row sm:items-stretch">
                <button type="button" id="tandaiSemua"
                    class="inline-flex shrink-0 items-center justify-center gap-2 rounded-2xl border border-[#FFD0D5] bg-white px-5 py-3 text-sm font-semibold text-[#720011] shadow-sm transition hover:bg-[#FFF8F7]">
                    {!! $ikon('cek-ganda', 'h-4 w-4', '2') !!}
                    Tandai Semua Dibaca
                </button>
            </div>
        </section>

        {{-- Filter + periode --}}
        <div class="mt-6 flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2">
                <button type="button" data-filter="semua"
                    class="rounded-full bg-[#720011] px-3.5 py-1.5 text-[11px] font-semibold text-white transition">
                    Semua Notifikasi
                    <span id="badgeBaru" class="ml-1 rounded-full bg-[#FFC9CE] px-1.5 py-0.5 text-[9px] font-bold text-[#720011]">{{ $jumlahBaru }} Baru</span>
                </button>

                <button type="button" data-filter="keuangan"
                    class="rounded-full border border-[#F5C6D0] bg-white px-3.5 py-1.5 text-[11px] font-semibold text-[#720011] transition">
                    Keuangan &amp; Dana ({{ $hitung('keuangan') }})
                </button>

                <button type="button" data-filter="event"
                    class="rounded-full border border-[#F5C6D0] bg-white px-3.5 py-1.5 text-[11px] font-semibold text-[#720011] transition">
                    Event &amp; Kegiatan ({{ $hitung('event') }})
                </button>

                <button type="button" data-filter="peserta"
                    class="rounded-full border border-[#F5C6D0] bg-white px-3.5 py-1.5 text-[11px] font-semibold text-[#720011] transition">
                    Peserta &amp; Ekspor ({{ $hitung('peserta') }})
                </button>
            </div>

            <label class="relative flex items-center gap-2 text-[11px]">
                <span class="text-[#720011]/70">Periode:</span>
                <span class="relative">
                    <select id="urutkan"
                        class="appearance-none rounded-full border border-[#F5C6D0] bg-white py-1.5 pl-3.5 pr-8 text-[11px] font-semibold text-[#720011] outline-none focus:border-[#720011]/40">
                        <option value="terbaru">Terbaru</option>
                        <option value="terlama">Terlama</option>
                    </select>
                    <span class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2">
                        {!! $ikon('panah-bawah', 'h-3 w-3', '2.4') !!}
                    </span>
                </span>
            </label>
        </div>

        {{-- Daftar notifikasi --}}
        <div id="daftar" class="mt-5 space-y-3">
            @foreach ($notifikasi as $n)
                <article data-notif
                    data-kategori="{{ $n['kategori'] }}"
                    data-menit="{{ $n['menit'] }}"
                    data-baru="{{ $n['baru'] ? 1 : 0 }}"
                    class="flex gap-4 rounded-2xl border border-[#FBE3E6] bg-white p-5 shadow-[0_1px_2px_rgba(0,0,0,0.04)]">

                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $n['warna_ikon'] }}">
                        {!! $ikon($n['ikon'], 'h-5 w-5') !!}
                    </span>

                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="rounded-full px-2.5 py-0.5 text-[10px] font-bold {{ $n['warna_label'] }}">
                                    {{ $n['label'] }}
                                </span>
                                <span class="text-[10px] text-[#720011]/60">{{ $n['waktu'] }}</span>
                            </div>

                            <span data-tanda-baru
                                class="{{ $n['baru'] ? '' : 'hidden' }} rounded-full bg-[#FFE3E3] px-2.5 py-0.5 text-[10px] font-bold text-[#C4161C]">
                                Baru
                            </span>
                        </div>

                        <h2 class="mt-2 text-sm font-bold leading-snug">{{ $n['judul'] }}</h2>

                        <p class="mt-1 text-xs leading-relaxed text-[#720011]/75">{!! $n['isi'] !!}</p>

                        @if ($n['aksi'])
                            @if ($n['aksi']['jenis'] === 'link')
                                <a href="{{ route('penyelenggara.kegiatan.peserta', $n['aksi']['slug']) }}"
                                    class="mt-3 inline-flex items-center gap-1.5 rounded-full bg-[#720011] px-4 py-2 text-[11px] font-semibold text-white transition hover:bg-[#5a000d]">
                                    {!! $ikon('rekap', 'h-3.5 w-3.5') !!}
                                    {{ $n['aksi']['teks'] }}
                                </a>
                            @else
                                <button type="button" data-unduh
                                    class="mt-3 inline-flex items-center gap-1.5 rounded-full bg-[#720011] px-4 py-2 text-[11px] font-semibold text-white transition hover:bg-[#5a000d]">
                                    {!! $ikon('unduh', 'h-3.5 w-3.5') !!}
                                    {{ $n['aksi']['teks'] }}
                                </button>
                            @endif
                        @endif
                    </div>
                </article>
            @endforeach
        </div>

        <p id="kosong" class="mt-5 hidden rounded-2xl bg-white p-8 text-center text-sm text-[#720011]/70 shadow-sm">
            Tidak ada notifikasi pada kategori ini.
        </p>
    </main>

    {{-- Footer --}}
    <footer class="bg-[#720011] text-white">
        <div class="mx-auto flex max-w-[1280px] flex-wrap items-start justify-between gap-6 px-6 py-10 sm:px-8 lg:px-12">
            <div>
                <img src="{{ asset('images/logo-fomo.png') }}" alt="FOMO" class="h-6 w-auto brightness-0 invert">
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

    {{-- Toast --}}
    <div id="toast"
        class="pointer-events-none fixed bottom-6 left-1/2 z-[70] hidden -translate-x-1/2 rounded-full bg-[#720011] px-5 py-2.5 text-xs font-semibold text-white shadow-lg">
    </div>

    <script>
        const daftar = document.getElementById('daftar');
        const kartu = Array.from(document.querySelectorAll('[data-notif]'));
        const chips = document.querySelectorAll('[data-filter]');
        const urutkan = document.getElementById('urutkan');
        const kosong = document.getElementById('kosong');
        const badgeBaru = document.getElementById('badgeBaru');
        const toast = document.getElementById('toast');

        let filterAktif = 'semua';
        let waktuToast;

        function tampilToast(teks) {
            toast.textContent = teks;
            toast.classList.remove('hidden');
            clearTimeout(waktuToast);
            waktuToast = setTimeout(() => toast.classList.add('hidden'), 2500);
        }

        function hitungBaru() {
            const jumlah = kartu.filter(k => k.dataset.baru === '1').length;
            badgeBaru.textContent = jumlah + ' Baru';
            badgeBaru.classList.toggle('hidden', jumlah === 0);
        }

        function terapkan() {
            const mode = urutkan.value;

            kartu.sort((a, b) => {
                const selisih = Number(a.dataset.menit) - Number(b.dataset.menit);
                return mode === 'terbaru' ? selisih : -selisih;
            });

            let tampil = 0;

            kartu.forEach(k => {
                const cocok = filterAktif === 'semua' || k.dataset.kategori === filterAktif;
                k.classList.toggle('hidden', !cocok);
                if (cocok) tampil++;
                daftar.appendChild(k);
            });

            kosong.classList.toggle('hidden', tampil !== 0);
        }

        chips.forEach(chip => {
            chip.addEventListener('click', () => {
                filterAktif = chip.dataset.filter;

                chips.forEach(c => {
                    const aktif = c === chip;
                    c.classList.toggle('bg-[#720011]', aktif);
                    c.classList.toggle('text-white', aktif);
                    c.classList.toggle('bg-white', !aktif);
                    c.classList.toggle('border', !aktif);
                    c.classList.toggle('border-[#F5C6D0]', !aktif);
                    c.classList.toggle('text-[#720011]', !aktif);
                });

                terapkan();
            });
        });

        urutkan.addEventListener('change', terapkan);

        document.getElementById('tandaiSemua').addEventListener('click', () => {
            kartu.forEach(k => {
                k.dataset.baru = '0';
                k.querySelector('[data-tanda-baru]').classList.add('hidden');
            });

            hitungBaru();
            tampilToast('Semua notifikasi ditandai sudah dibaca');
        });

        document.querySelectorAll('[data-unduh]').forEach(btn => {
            btn.addEventListener('click', () => {
                tampilToast('Unduhan file belum disambungkan ke database');
            });
        });

        hitungBaru();
        terapkan();
    </script>
</body>
</html>