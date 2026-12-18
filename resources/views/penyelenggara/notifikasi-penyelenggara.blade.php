@php    
    // Ikon SVG 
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
    @include('partials.favicon')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FOMO - Notifikasi Host</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .host-card {
            background: #FFFFFF;
            border: 1px solid #EBC7D0;
            border-radius: 20px;
            box-shadow: 0 6px 20px rgba(117, 0, 15, .045);
        }
        /* Warna notifikasi mengikuti status baca dari database. */
        .fomo-notif-row {
            background: #FFFFFF;
            transition: background .2s ease;
            border-bottom: 1px solid #F1E3E6;
        }
        .fomo-notif-row[data-baru="1"] { background: #FFF1F3; }
        .fomo-notif-row[data-baru="0"]:hover { background: #FAF7F8; }
        .fomo-notif-row[data-baru="1"]:hover { background: #FCE9ED; }
        .fomo-notif-icon {
            background: #F5F3F4;
            color: #927D83;
            transition: background .2s ease, color .2s ease;
        }
        .fomo-notif-row[data-baru="1"] .fomo-notif-icon {
            background: #FCE1E7;
            color: #75000F;
        }
        .fomo-notif-title { color: #4A0510; font-weight: 500; }
        .fomo-notif-row[data-baru="1"] .fomo-notif-title {
            color: #75000F;
            font-weight: 700;
        }
        .fomo-notif-row.is-last-visible { border-bottom: 0; }
        @media (prefers-reduced-motion: reduce) {
            .fomo-notif-row, .fomo-notif-icon { transition: none; }
        }
    </style>
</head>

{{-- REVISI: Memperbaiki typo pada bg-[[#FFE8EB] menjadi bg-[#FFE8EB] --}}
<body class="flex min-h-screen flex-col bg-[#FFF5F5] font-['Plus_Jakarta_Sans'] text-[#4A0510] antialiased">

    @include('penyelenggara.navbar-penyelenggara', ['menuAktif' => 'notifikasi'])

    {{-- REVISI: Menyesuaikan lebar max-w, padding, dan jarak agar mirip dengan halaman Peserta Kegiatan --}}
    <main class="mx-auto w-full max-w-[1200px] px-4 pb-8 pt-5 sm:px-6 sm:pb-12 sm:pt-8 xl:px-0">

        {{-- Judul + tombol tandai semua --}}
        <section class="mb-6 flex flex-col gap-3 md:flex-row md:items-end md:justify-between sm:mb-8">
            <div class="max-w-xl">
                <h1 class="text-xl font-extrabold leading-tight tracking-tight text-[#75000F] sm:text-2xl">Notifikasi</h1>
                <p class="mt-2 text-xs leading-relaxed text-[#9B2C4A] sm:text-sm">
                    Pembaruan kegiatan, peserta, dan pencairan dana dalam satu tempat.
                </p>
            </div>

                </button>
            </div>
        </section>

        {{-- Filter + periode --}}
        <div class="mt-6 flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2">
                <button type="button" data-filter="semua"
                    class="rounded-full bg-[#75000F] px-3.5 py-1.5 text-[11px] font-semibold text-white transition">
                    Semua Notifikasi
                    <span id="badgeBaru" class="ml-1 rounded-full bg-[#FFC9CE] px-1.5 py-0.5 text-[9px] font-bold text-[#75000F]">{{ $jumlahBaru }} Baru</span>
                </button>

                <button type="button" data-filter="keuangan"
                    class="rounded-full border border-[#EBC7D0] bg-white px-3.5 py-1.5 text-[11px] font-semibold text-[#75000F] transition">
                    Keuangan &amp; Dana ({{ $hitung('keuangan') }})
                </button>

                <button type="button" data-filter="event"
                    class="rounded-full border border-[#EBC7D0] bg-white px-3.5 py-1.5 text-[11px] font-semibold text-[#75000F] transition">
                    Event &amp; Kegiatan ({{ $hitung('event') }})
                </button>

                <button type="button" data-filter="peserta"
                    class="rounded-full border border-[#EBC7D0] bg-white px-3.5 py-1.5 text-[11px] font-semibold text-[#75000F] transition">
                    Peserta &amp; Ekspor ({{ $hitung('peserta') }})
                </button>
            </div>
        </div>

        {{-- Daftar notifikasi --}}
        <div id="daftar" class="host-card mt-5 overflow-hidden">
            @foreach ($notifikasi as $n)
                <article data-notif
                    data-kategori="{{ $n['kategori'] }}"
                    data-menit="{{ $n['menit'] }}"
                    data-baru="{{ $n['baru'] ? 1 : 0 }}"
                    class="fomo-notif-row flex gap-3 p-4 sm:gap-4 sm:px-6 sm:py-5">

                    <span class="fomo-notif-icon flex h-10 w-10 shrink-0 items-center justify-center rounded-xl">
                        {!! $ikon($n['ikon'], 'h-5 w-5') !!}
                    </span>

                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-[11px] font-semibold text-[#79545C]">
                                    {{ $n['label'] }}
                                </span>
                                <span class="text-[10px] text-[#75000F]/60">{{ $n['waktu'] }}</span>
                            </div>

                            <span data-tanda-baru
                                class="{{ $n['baru'] ? '' : 'hidden' }} h-2 w-2 shrink-0 rounded-full bg-[#75000F]">
                                <span class="sr-only">Belum dibaca</span>
                            </span>
                        </div>

                        <h2 class="fomo-notif-title mt-2 text-sm leading-snug">{{ $n['judul'] }}</h2>

                        <p class="mt-1 text-xs leading-relaxed text-[#79545C]">{{ html_entity_decode(strip_tags($n['isi']), ENT_QUOTES, 'UTF-8') }}</p>

                        @if ($n['aksi'])
                            <a href="{{ $n['aksi']['url'] }}"
                                class="mt-3 inline-flex items-center gap-1.5 text-[11px] font-semibold text-[#75000F] transition hover:underline">
                                {!! $ikon('rekap', 'h-3.5 w-3.5') !!}
                                {{ $n['aksi']['teks'] }}
                            </a>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>

        <p id="kosong" class="mt-5 hidden host-card p-8 text-center text-sm text-[#79545C]">
            Tidak ada notifikasi pada kategori ini.
        </p>
    </main>

    {{-- Footer --}}
    @include('penyelenggara.partials.footer-penyelenggara')

    {{-- Toast --}}
    <div id="toast"
        class="pointer-events-none fixed bottom-20 left-1/2 z-[110] hidden max-w-[calc(100vw-2rem)] -translate-x-1/2 rounded-full bg-[#75000F] px-5 py-2.5 text-center text-xs font-semibold text-white shadow-lg lg:bottom-6">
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

            kartu.forEach(k => k.classList.remove('is-last-visible'));
            const terlihat = kartu.filter(k => !k.classList.contains('hidden'));
            terlihat[terlihat.length - 1]?.classList.add('is-last-visible');

            kosong.classList.toggle('hidden', tampil !== 0);
            daftar.classList.toggle('hidden', tampil === 0);
        }

        chips.forEach(chip => {
            chip.addEventListener('click', () => {
                filterAktif = chip.dataset.filter;

                chips.forEach(c => {
                    const aktif = c === chip;
                    c.classList.toggle('bg-[#75000F]', aktif);
                    c.classList.toggle('text-white', aktif);
                    c.classList.toggle('bg-white', !aktif);
                    c.classList.toggle('border', !aktif);
                    c.classList.toggle('border-[#EBC7D0]', !aktif);
                    c.classList.toggle('text-[#75000F]', !aktif);
                });

                terapkan();
            });
        });

        urutkan.addEventListener('change', terapkan);

               document.getElementById('tandaiSemua').addEventListener('click', () => {
            
            // Tembak API untuk update database
            fetch(`{{ route('penyelenggara.notifikasi.baca-semua') }}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(res => { if (!res.ok) throw new Error('Gagal memperbarui notifikasi'); return res.json(); })
            .then(data => {
                if (data.success) {
                    // Jika database sukses diupdate, baru sembunyikan di layar
                    kartu.forEach(k => {
                        k.dataset.baru = '0';
                        k.querySelector('[data-tanda-baru]')?.classList.add('hidden');
                    });

                    hitungBaru();
                    document.querySelectorAll('[data-host-notif-badge]').forEach(el => el.hidden = true);
                    tampilToast('Semua notifikasi ditandai sudah dibaca');
                }
            })
            .catch(() => tampilToast('Notifikasi gagal diperbarui. Coba lagi.'));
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