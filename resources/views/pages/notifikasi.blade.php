@php
    /*
    |--------------------------------------------------------------------------
    | DATA DUMMY NOTIFIKASI
    |--------------------------------------------------------------------------
    | Data ini masih dummy. Untuk produksi, ambil dari database.
    */

    $namaPeserta = data_get(session('user'), 'nama', 'Peserta');

    $notifikasi = [
        [
            'id' => 'notif-1',
            'kelompok' => 'hari_ini',
            'tab' => 'tiket',
            'kategori' => 'Tiket & Registrasi',
            'ikon' => 'tiket',
            'waktu' => '10 menit yang lalu',
            'judul' => 'E-Tiket Kamu Sudah Terbit! (#FOMO-7K3QX9)',
            'isi' => 'Pendaftaran untuk kegiatan Meetup Komunitas Kreatif telah dikonfirmasi.',
            'dibaca' => false,
            'aksi' => [
                [
                    'gaya' => 'primer',
                    'label' => 'Lihat E-Tiket',
                    'ikon' => 'qr',
                    'href' => route('tiket.detail', [
                        'kode' => 'FOMO-7K3QX9',
                    ]),
                ],
                [
                    'gaya' => 'tautan',
                    'label' => 'Detail Acara',
                    'ikon' => 'panah',
                    // "sumber" menandai bahwa peserta datang dari notifikasi,
                    // "tiket" membawa kode tiket agar halaman detail bisa menampilkan statusnya.
                    'href' => route('event.detail', [
                        'slug' => 'meetup-komunitas-kreatif',
                        'sumber' => 'notifikasi',
                        'tiket' => 'FOMO-7K3QX9',
                    ]),
                ],
            ],
        ],
        [
            'id' => 'notif-2',
            'kelompok' => 'hari_ini',
            'tab' => 'pengingat',
            'kategori' => 'Pengingat Acara',
            'ikon' => 'alarm',
            'waktu' => '2 jam yang lalu',
            'judul' => 'Acara Dimulai Besok: Workshop Branding UMKM',
            'isi' => 'Halo ' . $namaPeserta .
                '! Acara "Workshop Branding & Penataan Display Visual UMKM" ' .
                'akan dimulai besok, Sabtu, 5 Oktober 2025 pukul 10:00 WIB ' .
                'di Kroma Creative Hub. Jangan lupa bawa perlengkapan ya!',
            'dibaca' => false,
            'aksi' => [
                [
                    'gaya' => 'lembut',
                    'label' => 'Buka Petunjuk Lokasi',
                    'ikon' => 'navigasi',
                    'href' => 'https://maps.google.com/?q=Kroma+Creative+Hub',
                ],
            ],
        ],
        [
            'id' => 'notif-3',
            'kelompok' => 'sebelumnya',
            'tab' => 'tiket',
            'kategori' => 'Pembayaran',
            'ikon' => 'verifikasi',
            'waktu' => 'Kemarin, 14:20 WIB',
            'judul' => 'Pembayaran Tiket Berhasil Diverifikasi',
            'isi' => 'Pembayaran sebesar Rp 52.000 via QRIS untuk tiket Meetup Komunitas Kreatif telah sukses diverifikasi.',
            'dibaca' => true,
            'aksi' => [],
        ],
        [
            'id' => 'notif-4',
            'kelompok' => 'sebelumnya',
            'tab' => null,
            'kategori' => 'Kegiatan',
            'ikon' => 'kompas',
            'waktu' => '3 hari yang lalu',
            'judul' => 'Kegiatan Baru Sesuai Minat Desain & Kreatif Kamu!',
            'isi' => 'Komunitas Desain Jakarta baru saja merilis kegiatan "Figma to Code: Membangun Komponen Web". Kuota tersisa 15 kursi lagi.',
            'dibaca' => true,
            'aksi' => [
                [
                    'gaya' => 'lembut',
                    'label' => 'Lihat Kegiatan',
                    'ikon' => 'chevron',
                    'href' => route('jelajah'),
                ],
            ],
        ],
    ];

    /*
    |--------------------------------------------------------------------------
    | STATUS NOTIFIKASI
    |--------------------------------------------------------------------------
    | Implementasi sementara memakai session.
    */

    if (session('notifikasi_dibaca_semua', false)) {
        foreach ($notifikasi as &$item) {
            $item['dibaca'] = true;
        }

        unset($item);
    }

    /*
    |--------------------------------------------------------------------------
    | FILTER TAB
    |--------------------------------------------------------------------------
    */

    $filter = request()->query('filter', 'semua');

    if (!in_array($filter, ['semua', 'tiket', 'pengingat'], true)) {
        $filter = 'semua';
    }

    $koleksiNotifikasi = collect($notifikasi);

    $tab = [
        [
            'kunci' => 'semua',
            'label' => 'Semua',
            'jumlah' => $koleksiNotifikasi->count(),
        ],
        [
            'kunci' => 'tiket',
            'label' => 'Tiket & Registrasi',
            'jumlah' => $koleksiNotifikasi->where('tab', 'tiket')->count(),
        ],
        [
            'kunci' => 'pengingat',
            'label' => 'Pengingat Acara',
            'jumlah' => $koleksiNotifikasi->where('tab', 'pengingat')->count(),
        ],
    ];

    $notifikasiTampil = $koleksiNotifikasi->filter(function ($item) use ($filter) {
        return $filter === 'semua' || $item['tab'] === $filter;
    });

    $kelompok = [
        'hari_ini' => [
            'label' => 'HARI INI',
            'kanan' => null,
        ],
        'sebelumnya' => [
            'label' => 'SEBELUMNYA',
            'kanan' => 'Riwayat',
        ],
    ];

    $belumDibaca = $koleksiNotifikasi
        ->where('dibaca', false)
        ->count();

    /*
    |--------------------------------------------------------------------------
    | IKON SVG
    |--------------------------------------------------------------------------
    */

    $ic = [
        'tiket' => 'M4 5h16v4a3 3 0 000 6v4H4v-4a3 3 0 000-6V5z',
        'alarm' => 'M12 8v5l3 2M5 3L2 6M22 6l-3-3M12 21a8 8 0 100-16 8 8 0 000 16z',
        'verifikasi' => 'M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z',
        'kompas' => 'M12 21a9 9 0 100-18 9 9 0 000 18zM15.5 8.5l-2 5-5 2 2-5 5-2z',
        'qr' => 'M3 3h7v7H3V3zm11 0h7v7h-7V3zM3 14h7v7H3v-7zm11 3h3m1 0h3m-7 4h3m1-4v4',
        'panah' => 'M5 12h14m0 0l-6-6m6 6l-6 6',
        'navigasi' => 'M21 3L3 10.5l7 3 3 7L21 3z',
        'chevron' => 'M9 5l7 7-7 7',
        'headset' => 'M4 13v-1a8 8 0 0116 0v1M4 13a2 2 0 012-2h1v6H6a2 2 0 01-2-2v-2zm16 0a2 2 0 00-2-2h-1v6h1a2 2 0 002-2v-2zM18 19c0 1.5-2.5 2-6 2',
        'chat' => 'M4 5h16a1 1 0 011 1v10a1 1 0 01-1 1h-9l-5 4v-4H4a1 1 0 01-1-1V6a1 1 0 011-1z',
        'cek2' => 'M1.5 12.5l4.5 4.5L15 8M9 15l2 2L21 7',
        'atur' => 'M4 7h9m4 0h3M4 17h3m4 0h9M15 5v4M9 15v4',
    ];

    $ikon = function ($nama, $kelas = 'h-4 w-4', $tebal = '1.8') use ($ic) {
        if (!isset($ic[$nama])) {
            return '';
        }

        return '<svg class="' . $kelas .
            '" fill="none" stroke="currentColor" stroke-width="' . $tebal .
            '" viewBox="0 0 24 24" aria-hidden="true">' .
            '<path stroke-linecap="round" stroke-linejoin="round" d="' .
            $ic[$nama] . '"/>' .
            '</svg>';
    };
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Notifikasi - FOMO</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="flex min-h-screen flex-col bg-[#FFE9EB] font-['Plus_Jakarta_Sans'] text-[#4A0510] antialiased">

    {{-- NAVBAR --}}
    <header class="bg-[#FFF0F1]">
        @include('partials.navbar-peserta')
    </header>

    <main class="flex-1 px-4 py-5 sm:px-6">
        <div class="mx-auto flex w-full max-w-[1040px] flex-col gap-3">

            {{-- JUDUL DAN AKSI --}}
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex flex-wrap items-center gap-3">
                    <h1 class="text-[28px] font-extrabold leading-tight tracking-tight text-[#75000F] sm:text-[32px]">
                        Notifikasi
                    </h1>

                    <span class="inline-flex items-center gap-1.5 rounded-full bg-white px-3 py-1 text-[10px] font-semibold text-[#75000F] shadow-sm">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#75000F]"></span>
                        {{ $belumDibaca > 0
                            ? $belumDibaca . ' Belum Dibaca'
                            : 'Semua sudah dibaca' }}
                    </span>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <form action="{{ route('notifikasi.tandai-semua') }}" method="POST">
                        @csrf
                        <input type="hidden" name="filter" value="{{ $filter }}">

                        <button
                            type="submit"
                            {{ $belumDibaca === 0 ? 'disabled' : '' }}
                            class="inline-flex items-center gap-1.5 rounded-full bg-white px-4 py-2 text-[11px] font-semibold text-[#75000F] shadow-sm transition hover:bg-[#FFF0F1] disabled:cursor-not-allowed disabled:opacity-50"
                        >
                            {!! $ikon('cek2', 'h-3.5 w-3.5', '2') !!}
                            Tandai semua telah dibaca
                        </button>
                    </form>

                    {{-- Sementara menuju halaman notifikasi karena halaman pengaturan belum tersedia --}}
                    <a
                        href="{{ route('notifikasi') }}"
                        class="inline-flex items-center gap-1.5 rounded-full bg-[#FFE4E6] px-4 py-2 text-[11px] font-semibold text-[#75000F] transition hover:bg-[#FBD5DD]"
                    >
                        {!! $ikon('atur', 'h-3.5 w-3.5') !!}
                        Pengaturan
                    </a>
                </div>
            </div>

            {{-- TAB FILTER --}}
            <div class="inline-flex w-fit max-w-full flex-wrap items-center gap-1 rounded-full bg-white p-1 shadow-sm">
                @foreach ($tab as $t)
                    <a
                        href="{{ route('notifikasi', $t['kunci'] === 'semua' ? [] : ['filter' => $t['kunci']]) }}"
                        aria-current="{{ $filter === $t['kunci'] ? 'page' : 'false' }}"
                        class="inline-flex items-center gap-2 rounded-full px-4 py-1.5 text-xs font-semibold transition
                        {{ $filter === $t['kunci']
                            ? 'bg-[#75000F] text-white'
                            : 'text-[#9B2C4A] hover:bg-[#FFF0F1]' }}"
                    >
                        {{ $t['label'] }}

                        <span class="flex h-4 min-w-4 items-center justify-center rounded-full px-1 text-[9px] font-bold
                            {{ $filter === $t['kunci']
                                ? 'bg-white/20 text-white'
                                : 'bg-[#FFE4E6] text-[#75000F]' }}">
                            {{ $t['jumlah'] }}
                        </span>
                    </a>
                @endforeach
            </div>

            {{-- KOLOM NOTIFIKASI DAN BANTUAN --}}
            <div class="mt-3 grid grid-cols-1 gap-6 lg:grid-cols-12">

                {{-- KOLOM NOTIFIKASI --}}
                <div class="flex flex-col gap-6 lg:col-span-8">

                    @foreach ($kelompok as $kunciKelompok => $info)
                        @php
                            $daftar = $notifikasiTampil->where('kelompok', $kunciKelompok);
                        @endphp

                        @if ($daftar->isNotEmpty())
                            <section class="flex flex-col gap-3">
                                <div class="flex items-center justify-between text-[10px] font-bold tracking-widest text-[#75000F]">
                                    <p>{{ $info['label'] }}</p>
                                    <p class="font-medium tracking-normal text-[#9B2C4A]">
                                        {{ $info['kanan'] ?? $daftar->count() . ' Pembaruan' }}
                                    </p>
                                </div>

                                @foreach ($daftar as $n)
                                    <article class="relative flex gap-3 rounded-xl border-l-4 bg-white p-4 shadow-sm
                                        {{ $n['dibaca'] ? 'border-transparent' : 'border-[#75000F]' }}">

                                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#FFE4E6] text-[#75000F]">
                                            {!! $ikon($n['ikon'], 'h-[18px] w-[18px]') !!}
                                        </span>

                                        <div class="min-w-0 flex-1 pr-4">
                                            <div class="flex flex-wrap items-center gap-2">
                                                <span class="rounded-full bg-[#FFE4E6] px-2.5 py-0.5 text-[10px] font-semibold text-[#75000F]">
                                                    {{ $n['kategori'] }}
                                                </span>

                                                <span class="text-[11px] text-[#9B2C4A]">
                                                    {{ $n['waktu'] }}
                                                </span>
                                            </div>

                                            <h2 class="mt-1.5 text-base font-bold leading-snug text-[#4A0510]">
                                                {{ $n['judul'] }}
                                            </h2>

                                            <p class="mt-1 text-xs leading-relaxed text-[#7A3B46]">
                                                {{ $n['isi'] }}
                                            </p>

                                            @if (count($n['aksi']) > 0)
                                                <div class="mt-3 flex flex-wrap items-center gap-3">
                                                    @foreach ($n['aksi'] as $a)
                                                        @if ($a['gaya'] === 'primer')
                                                            <a
                                                                href="{{ $a['href'] }}"
                                                                class="inline-flex items-center gap-1.5 rounded-full bg-[#75000F] px-4 py-1.5 text-[11px] font-semibold text-white transition hover:bg-[#5E000C]"
                                                            >
                                                                {!! $ikon($a['ikon'], 'h-3 w-3') !!}
                                                                {{ $a['label'] }}
                                                            </a>

                                                        @elseif ($a['gaya'] === 'tautan')
                                                            <a
                                                                href="{{ $a['href'] }}"
                                                                class="inline-flex items-center gap-1 text-[11px] font-semibold text-[#75000F] hover:underline"
                                                            >
                                                                {{ $a['label'] }}
                                                                {!! $ikon($a['ikon'], 'h-3 w-3', '2') !!}
                                                            </a>

                                                        @else
                                                            <a
                                                                href="{{ $a['href'] }}"
                                                                @if (str_starts_with($a['href'], 'https://'))
                                                                    target="_blank"
                                                                    rel="noopener noreferrer"
                                                                @endif
                                                                class="inline-flex items-center gap-1.5 rounded-full bg-[#FFE4E6] px-4 py-1.5 text-[11px] font-semibold text-[#75000F] transition hover:bg-[#FBD5DD]"
                                                            >
                                                                @if ($a['ikon'] !== 'chevron')
                                                                    {!! $ikon($a['ikon'], 'h-3 w-3') !!}
                                                                @endif

                                                                {{ $a['label'] }}

                                                                @if ($a['ikon'] === 'chevron')
                                                                    {!! $ikon('chevron', 'h-3 w-3', '2') !!}
                                                                @endif
                                                            </a>
                                                        @endif
                                                    @endforeach
                                                </div>
                                            @endif
                                        </div>

                                        @unless ($n['dibaca'])
                                            <span class="absolute right-4 top-4 h-2 w-2 rounded-full bg-[#75000F]"></span>
                                        @endunless
                                    </article>
                                @endforeach
                            </section>
                        @endif
                    @endforeach

                    {{-- NOTIFIKASI KOSONG --}}
                    @if ($notifikasiTampil->isEmpty())
                        <div class="rounded-2xl bg-white px-6 py-12 text-center shadow-sm">
                            <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-[#FFE4E6] text-[#75000F]">
                                {!! $ikon('alarm', 'h-6 w-6') !!}
                            </span>

                            <h2 class="mt-4 text-sm font-bold text-[#75000F]">
                                Belum Ada Notifikasi
                            </h2>

                            <p class="mt-1 text-xs leading-relaxed text-[#9B2C4A]">
                                Belum ada notifikasi di kategori ini.
                                Coba periksa kembali nanti.
                            </p>

                            @if ($filter !== 'semua')
                                <a
                                    href="{{ route('notifikasi') }}"
                                    class="mt-4 inline-flex items-center rounded-full bg-[#75000F] px-4 py-2 text-xs font-semibold text-white transition hover:bg-[#5E000C]"
                                >
                                    Lihat Semua Notifikasi
                                </a>
                            @endif
                        </div>
                    @endif
                </div>

                {{-- KOLOM BANTUAN --}}
                <aside class="lg:col-span-4">
                    <div class="rounded-2xl bg-white/60 p-4 lg:sticky lg:top-6">
                        <span class="flex h-9 w-9 items-center justify-center rounded-full bg-[#FFE4E6] text-[#75000F]">
                            {!! $ikon('headset', 'h-[18px] w-[18px]') !!}
                        </span>

                        <p class="mt-3 text-[13px] font-bold text-[#75000F]">
                            Pusat Bantuan FOMO
                        </p>

                        <p class="mt-1 text-[11px] leading-relaxed text-[#7A3B46]">
                            Mengalami kendala saat check-in atau tiket belum terbit di email?
                            Tim dukungan kami siap membantu.
                        </p>

                        <a
                            href="https://wa.me/6281234567890"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="mt-3 flex w-full items-center justify-center gap-2 rounded-full bg-white px-4 py-2 text-[11px] font-semibold text-[#75000F] shadow-sm transition hover:bg-[#FFF0F1]"
                        >
                            {!! $ikon('chat', 'h-3.5 w-3.5') !!}
                            Hubungi Dukungan
                        </a>
                    </div>
                </aside>
            </div>
        </div>
    </main>

    {{-- FOOTER --}}
    <footer class="bg-[#75000F] text-white">
        <div class="mx-auto flex w-full max-w-[1800px] flex-col gap-8 px-6 pt-10 md:flex-row md:justify-between md:px-[6%]">
            <div>
                <img
                    src="{{ asset('images/logo-fomo.png') }}"
                    alt="FOMO"
                    class="h-6 w-auto brightness-0 invert"
                >

                <p class="mt-3 max-w-sm text-xs leading-relaxed text-[#FBD5DD]">
                    Platform kegiatan komunitas untuk menemukan pengalaman,
                    pertemanan, dan kolaborasi kreatif terbaik.
                </p>
            </div>

            <div class="text-xs">
                <p class="font-bold tracking-widest">NAVIGASI</p>

                <ul class="mt-3 space-y-2 text-[#FBD5DD]">
                    <li><a href="{{ route('home') }}" class="hover:text-white">Beranda</a></li>
                    <li><a href="{{ route('jelajah') }}" class="hover:text-white">Jelajah Acara</a></li>
                    <li><a href="#" class="hover:text-white">Syarat &amp; Ketentuan</a></li>
                    <li><a href="#" class="hover:text-white">Kebijakan Privasi</a></li>
                </ul>
            </div>
        </div>

        <div class="mx-auto flex w-full max-w-[1800px] flex-col gap-1 px-6 py-8 text-xs text-[#FBD5DD] sm:flex-row sm:justify-between md:px-[6%]">
            <p>© {{ date('Y') }} FOMO Inc. Hak cipta dilindungi.</p>
            <p>Jakarta, Indonesia</p>
        </div>
    </footer>
</body>
</html>