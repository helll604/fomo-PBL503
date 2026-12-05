@php
    /* ================= DATA ================= */
    $filter = request()->query('filter', 'semua');
    $user = Auth::user();
    $namaUser = $user->name ?? 'Peserta';

    $belumDibaca = $notifications->where('status', 'queued')->count();
    $notifikasiTampil = $filter === 'semua' ? $notifications : $notifications->where('type', $filter);

    // Satu sumber data untuk tab, kategori, judul, pesan, dan ikon
    $jenis = [
        'konfirmasi' => [
            'label' => 'Tiket & Registrasi',
            'ikon'  => 'tiket',
            'judul' => 'E-Tiket Kamu Sudah Terbit!',
            'pesan' => 'Pendaftaran untuk kegiatan telah dikonfirmasi. Silakan cek tiketmu.',
        ],
        'pengingat' => [
            'label' => 'Pengingat Acara',
            'ikon'  => 'alarm',
            'judul' => 'Pengingat Acara',
            'pesan' => 'Jangan lupa, acara yang kamu ikuti akan segera dimulai.',
        ],
    ];

    $tab = ['semua' => 'Semua'] + collect($jenis)->map(fn ($item) => $item['label'])->all();
    $hitung = $notifications->countBy('type')->put('semua', $notifications->count());

    /* ================= PUSAT BANTUAN ================= */
    $subjekUrl = urlencode("Pengaduan FOMO - $namaUser");
    $bodyUrl = urlencode(
        "Halo Tim Admin FOMO,\n\n"
        . "Saya ingin mengajukan kendala dengan detail sebagai berikut:\n\n"
        . "Nama Pengguna : $namaUser\n"
        . "Email : " . ($user->email ?? '-') . "\n"
        . "Kategori : [Pembayaran / Tiket / Akun / Event]\n"
        . "Detail Aduan : [Tulis detail kendala Anda di sini...]\n\n"
        . "Terima kasih."
    );

    /* ================= IKON ================= */
    $ic = [
        'tiket'   => 'M4 5h16v4a3 3 0 000 6v4H4v-4a3 3 0 000-6V5z',
        'alarm'   => 'M12 8v5l3 2M5 3L2 6M22 6l-3-3M12 21a8 8 0 100-16 8 8 0 000 16z',
        'headset' => 'M4 13v-1a8 8 0 0116 0v1M4 13a2 2 0 012-2h1v6H6a2 2 0 01-2-2v-2zm16 0a2 2 0 00-2-2h-1v6h1a2 2 0 002-2v-2zM18 19c0 1.5-2.5 2-6 2',
        'cek2'    => 'M1.5 12.5l4.5 4.5L15 8M9 15l2 2L21 7',
        'mail'    => 'M3 5h18v14H3zM3 6l9 7 9-7',
        'arrow'   => 'M5 12h14m-7-7 7 7-7 7',
        'bell'    => 'M18 8a6 6 0 00-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4',
    ];

    $ikon = fn ($nama, $kelas = 'h-4 w-4', $tebal = '1.8') =>
        '<svg class="'.$kelas.'" fill="none" stroke="currentColor" stroke-width="'.$tebal.'" viewBox="0 0 24 24" aria-hidden="true">'
        . '<path stroke-linecap="round" stroke-linejoin="round" d="'.$ic[$nama].'"/></svg>';

    /* ================= LINK FOOTER ================= */
    $footer = [
        'Navigasi' => [
            ['Beranda', route('home')],
            ['Jelajah Event', route('jelajah')],
            ['Tiket Saya', route('tiket.saya')],
            ['Pengaturan Akun', route('akun')],
        ],
        'Informasi' => [
            ['Premium Membership', route('home') . '#premiumMembership'],
            ['Kebijakan Privasi', null],
            ['Syarat & Ketentuan', null],
        ],
    ];
@endphp

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Notifikasi - FOMO</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { background: #FFF5F5; font-family: 'Plus Jakarta Sans', sans-serif; }

        /* ===== FILTER ===== */
        .notification-tabs {
            display: flex; align-items: center; gap: 8px;
            max-width: 100%; overflow-x: auto; scrollbar-width: none; padding: 2px 0;
        }
        .notification-tabs::-webkit-scrollbar { display: none; }

        .notification-tab {
            display: inline-flex; align-items: center; justify-content: center; gap: 8px;
            flex-shrink: 0; padding: 10px 17px;
            border: 1px solid #F1DFE3; border-radius: 999px;
            background: #FFFFFF; color: #75000F;
            font-size: 12px; font-weight: 700; white-space: nowrap;
            transition: background .2s, color .2s;
        }
        .notification-tab:hover { background: #FFE4E6; }
        .notification-tab.active { background: #75000F; border-color: #75000F; color: #FFFFFF; }

        .notification-count {
            display: flex; align-items: center; justify-content: center;
            min-width: 20px; height: 20px; padding: 0 5px; border-radius: 999px;
            background: #FFF0F2; color: #75000F; font-size: 10px; font-weight: 800;
        }
        .notification-tab.active .notification-count { background: rgba(255, 255, 255, .18); color: #FFFFFF; }

        /* ===== CARD ===== */
        .notification-card, .support-card {
            border: 1px solid #F1DFE3; background: #FFFFFF;
            box-shadow: 0 5px 20px rgba(117, 0, 15, .045);
        }
        .notification-card {
            position: relative; display: flex; align-items: flex-start; gap: 16px;
            min-width: 0; padding: 21px; overflow: hidden; border-radius: 17px;
            transition: box-shadow .2s;
        }
        .notification-card:hover { box-shadow: 0 8px 25px rgba(117, 0, 15, .09); }
        .notification-card.unread::before {
            content: ''; position: absolute; top: 0; bottom: 0; left: 0; width: 4px; background: #75000F;
        }

        .notification-icon, .support-icon {
            display: flex; align-items: center; justify-content: center; flex-shrink: 0;
            width: 48px; height: 48px; border-radius: 13px; background: #FFF0F2; color: #75000F;
        }
        .notification-icon svg { width: 23px; height: 23px; }

        .notification-content { flex: 1; min-width: 0; }
        .notification-meta { display: flex; align-items: center; flex-wrap: wrap; gap: 8px; }
        .notification-category, .notification-time { color: #9B2C4A; font-size: 10px; }
        .notification-category { font-weight: 700; }

        .notification-title {
            margin-top: 8px; color: #75000F; font-size: 16px; font-weight: 800;
            line-height: 1.5; overflow-wrap: anywhere;
        }
        .notification-message { margin-top: 5px; color: #9B2C4A; font-size: 12px; line-height: 1.8; }
        .notification-dot { width: 8px; height: 8px; flex-shrink: 0; border-radius: 50%; background: #75000F; }

        /* ===== TOMBOL ===== */
        .notification-action, .support-button {
            align-items: center; justify-content: center;
            background: #75000F; color: #FFFFFF; font-weight: 700; transition: background .2s;
        }
        .notification-action:hover, .support-button:hover { background: #52000A; }

        .notification-action {
            display: inline-flex; gap: 8px; margin-top: 14px;
            padding: 9px 16px; border-radius: 9px; font-size: 11px;
        }

        /* ===== PUSAT BANTUAN ===== */
        .support-card { padding: 23px; border-radius: 18px; }
        .support-button {
            display: flex; gap: 9px; width: 100%; margin-top: 20px;
            padding: 12px 16px; border-radius: 10px; font-size: 12px;
        }

        /* ===== MOBILE ===== */
        @media (max-width: 767px) {
            .notification-tabs { gap: 6px; }
            .notification-tab { gap: 5px; padding: 8px 11px; font-size: 10px; }
            .notification-count { min-width: 17px; height: 17px; font-size: 9px; }

            .notification-card { gap: 11px; padding: 15px 13px; border-radius: 13px; }
            .notification-card.unread::before { width: 3px; }

            .notification-icon, .support-icon { border-radius: 10px; }
            .notification-icon { width: 37px; height: 37px; }
            .support-icon { width: 38px; height: 38px; }
            .notification-icon svg { width: 18px; height: 18px; }

            .notification-meta { gap: 6px; }
            .notification-category, .notification-time { font-size: 9px; }
            .notification-title { margin-top: 6px; font-size: 13px; }
            .notification-message { font-size: 11px; line-height: 1.7; }
            .notification-dot { width: 6px; height: 6px; }

            .notification-action { gap: 6px; margin-top: 10px; padding: 8px 12px; font-size: 10px; border-radius: 7px; }

            .support-card { padding: 17px; border-radius: 14px; }
            .support-button { margin-top: 15px; padding: 11px 14px; font-size: 11px; }
        }

        @media (prefers-reduced-motion: reduce) {
            .notification-tab, .notification-card, .notification-action, .support-button { transition: none; }
        }
    </style>
</head>

<body class="flex min-h-screen flex-col text-[#4A0510] antialiased">

    @include('partials.navbar-peserta', ['active' => 'notifikasi'])

    <main class="flex-1 px-4 pb-12 pt-[85px] md:px-[6%] lg:pb-20 lg:pt-32">
        <div class="mx-auto w-full max-w-[1150px]">

            {{-- ================= HEADING ================= --}}
            <div class="flex flex-col gap-5 md:flex-row md:items-center md:justify-between">
                <div class="min-w-0">
                    <h1 class="text-2xl font-extrabold tracking-tight text-[#75000F] md:text-4xl">Notifikasi</h1>
                    <p class="mt-2 text-xs leading-relaxed text-[#9B2C4A] md:text-sm">
                        Tetap terhubung dengan informasi terbaru dan kegiatanmu bersama FOMO.
                    </p>
                </div>

                <form action="{{ route('notifikasi.tandai-semua') }}" method="POST" class="shrink-0">
                    @csrf
                    <input type="hidden" name="filter" value="{{ $filter }}">

                    <button type="submit"
                            @disabled($belumDibaca === 0)
                            class="inline-flex items-center justify-center gap-2 rounded-full border border-[#EBC7D0] bg-white px-4 py-2.5 text-[11px] font-bold text-[#75000F] transition hover:border-[#75000F] hover:bg-[#FFF0F2] disabled:cursor-not-allowed disabled:opacity-50 md:px-5 md:py-3 md:text-xs">
                        {!! $ikon('cek2', 'h-4 w-4', '2') !!}
                        Tandai semua telah dibaca
                    </button>
                </form>
            </div>

            {{-- ================= STATUS ================= --}}
            <div class="mt-5 flex items-center gap-2.5">
                @if ($belumDibaca > 0)
                    <span class="h-2 w-2 rounded-full bg-[#75000F]"></span>
                    <p class="text-xs font-semibold text-[#75000F]">{{ $belumDibaca }} notifikasi belum dibaca</p>
                @else
                    <span class="text-[#9B2C4A]">{!! $ikon('cek2') !!}</span>
                    <p class="text-xs font-medium text-[#9B2C4A]">Semua notifikasi sudah dibaca</p>
                @endif
            </div>

            {{-- ================= FILTER ================= --}}
            <nav class="notification-tabs mt-5 md:mt-7" aria-label="Filter notifikasi">
                @foreach ($tab as $kunci => $label)
                    @php $aktif = $filter === $kunci; @endphp

                    <a href="{{ route('notifikasi', $kunci === 'semua' ? [] : ['filter' => $kunci]) }}"
                       class="notification-tab {{ $aktif ? 'active' : '' }}"
                       {!! $aktif ? 'aria-current="page"' : '' !!}>
                        {{ $label }}
                        <span class="notification-count">{{ $hitung[$kunci] ?? 0 }}</span>
                    </a>
                @endforeach
            </nav>

            {{-- ================= LAYOUT ================= --}}
            <div class="mt-5 grid grid-cols-1 items-start gap-6 md:mt-7 lg:grid-cols-12">

                {{-- ===== DAFTAR NOTIFIKASI ===== --}}
                <div class="flex min-w-0 flex-col gap-3 md:gap-4 lg:col-span-8">

                    @forelse ($notifikasiTampil as $n)
                        @php
                            $konfirmasi = $n->type === 'konfirmasi';
                            $j = $konfirmasi ? $jenis['konfirmasi'] : $jenis['pengingat'];
                            $dibaca = $n->status !== 'queued';
                            $reg = $n->registration;
                            $ev = $reg?->event;
                            $judulNotif = $j['judul'] . ($ev ? ' — ' . $ev->title : '');
                            if ($konfirmasi && $ev) {
                                $pesanNotif = ($reg->status === 'waitinglist'
                                    ? 'Kamu masuk dalam antrean Waiting List untuk ' . $ev->title . '.'
                                    : 'Pendaftaran untuk ' . $ev->title . ' telah dikonfirmasi (Kode: ' . $reg->registration_code . ').')
                                    . ' Notifikasi e-tiket juga dikirim ke emailmu.';
                            } elseif (!$konfirmasi && $ev) {
                                $waktuAcara = $ev->start_at ? $ev->start_at->translatedFormat('d M Y, H:i') . ' WIB' : '';
                                $pesanNotif = 'Pengingat dari penyelenggara untuk ' . $ev->title . ($waktuAcara ? ' pada ' . $waktuAcara : '') . '. Siapkan kode tiket ' . ($reg->registration_code ?? '') . '.';
                            } else {
                                $pesanNotif = $j['pesan'];
                            }
                            $waktu = $n->sent_at
                                ? \Carbon\Carbon::parse($n->sent_at)->locale('id')->diffForHumans()
                                : 'Baru saja';
                        @endphp

                        <article class="notification-card {{ $dibaca ? '' : 'unread' }}">
                            <div class="notification-icon">{!! $ikon($j['ikon']) !!}</div>

                            <div class="notification-content">
                                <div class="notification-meta">
                                    <span class="notification-category">{{ $j['label'] }}</span>
                                    <span class="text-[10px] text-[#D9A3B1]">·</span>
                                    <span class="notification-time">{{ $waktu }}</span>

                                    @unless ($dibaca)
                                        <span class="notification-dot ml-auto" title="Belum dibaca" aria-label="Belum dibaca"></span>
                                    @endunless
                                </div>

                                <h2 class="notification-title">{{ $judulNotif }}</h2>
                                <p class="notification-message">{{ $pesanNotif }}</p>

                                @if ($reg)
                                    <a href="{{ route('tiket.detail', $reg->registration_code) }}" class="notification-action">
                                        Lihat E-Tiket
                                        {!! $ikon('arrow', 'h-3.5 w-3.5') !!}
                                    </a>
                                @elseif ($konfirmasi)
                                    <a href="{{ route('tiket.saya') }}" class="notification-action">
                                        Lihat E-Tiket
                                        {!! $ikon('arrow', 'h-3.5 w-3.5') !!}
                                    </a>
                                @endif
                            </div>
                        </article>

                    @empty
                        {{-- ===== EMPTY STATE ===== --}}
                        <div class="flex flex-col items-center rounded-2xl border border-dashed border-[#EBC7D0] bg-white px-5 py-12 text-center md:py-16">
                            <div class="flex h-16 w-16 items-center justify-center rounded-full bg-[#FFF0F2] text-[#75000F]">
                                {!! $ikon('bell', 'h-8 w-8') !!}
                            </div>

                            <h2 class="mt-5 text-base font-extrabold text-[#75000F] md:text-lg">Belum Ada Notifikasi</h2>

                            <p class="mt-2 max-w-sm text-xs leading-relaxed text-[#9B2C4A] md:text-sm">
                                {{ $filter === 'semua'
                                    ? 'Informasi mengenai kegiatan dan tiketmu akan muncul di sini.'
                                    : 'Belum ada notifikasi pada kategori ini.' }}
                            </p>

                            @if ($filter !== 'semua')
                                <a href="{{ route('notifikasi') }}"
                                   class="mt-5 inline-flex items-center gap-2 rounded-full border border-[#EBC7D0] px-5 py-2.5 text-xs font-bold text-[#75000F] transition hover:bg-[#FFF0F2]">
                                    Lihat Semua Notifikasi
                                    {!! $ikon('arrow') !!}
                                </a>
                            @endif
                        </div>
                    @endforelse
                </div>

                {{-- ===== PUSAT BANTUAN ===== --}}
                <aside class="min-w-0 lg:sticky lg:top-28 lg:col-span-4">
                    <div class="support-card">
                        <div class="support-icon">{!! $ikon('headset', 'h-6 w-6') !!}</div>

                        <h2 class="mt-4 text-sm font-extrabold text-[#75000F] md:text-base">Pusat Bantuan FOMO</h2>

                        <p class="mt-2 text-xs leading-[1.9] text-[#9B2C4A]">
                            Mengalami kendala terkait tiket, pembayaran, akun, atau check-in kegiatan?
                            Tim dukungan kami siap membantu.
                        </p>

                        <div class="mt-4 border-t border-[#F1DFE3] pt-4">
                            <p class="text-[11px] leading-relaxed text-[#9B2C4A]">
                                Sampaikan kendalamu melalui email agar tim FOMO dapat membantu.
                            </p>

                            <a href="https://mail.google.com/mail/?view=cm&amp;fs=1&amp;to=admin@gmail.com&amp;su={{ $subjekUrl }}&amp;body={{ $bodyUrl }}"
                               target="_blank" rel="noopener noreferrer" class="support-button">
                                {!! $ikon('mail') !!}
                                Hubungi Dukungan
                                {!! $ikon('arrow') !!}
                            </a>
                        </div>
                    </div>
                </aside>

            </div>
        </div>
    </main>

    {{-- ================= FOOTER ================= --}}
    <footer class="border-t border-[#EBC7D0] bg-[#FFF5F5]">
        <div class="mx-auto max-w-[1800px] px-5 py-7 md:px-[7.5%] lg:py-9">
            <div class="grid grid-cols-2 gap-x-5 gap-y-6 lg:grid-cols-[2fr_1fr_1fr] lg:gap-12">

                <div class="col-span-2 lg:col-span-1">
                    <a href="{{ route('home') }}">
                        <img src="{{ asset('images/logo-fomo.png') }}" alt="FOMO" class="h-8 w-auto">
                    </a>
                    <p class="mt-3 text-xs font-bold text-[#75000F]">Explore. Connect. Experience.</p>
                    <p class="mt-2 max-w-[320px] text-xs leading-relaxed text-[#9B2C4A]">
                        Temukan pengalaman baru dan terhubung dengan komunitas favoritmu bersama FOMO.
                    </p>
                </div>

                @foreach ($footer as $judulKolom => $menu)
                    <div>
                        <h3 class="mb-3 text-xs font-bold text-[#75000F] md:text-sm">{{ $judulKolom }}</h3>

                        <ul class="space-y-2 text-[11px] text-[#9B2C4A] md:text-xs">
                            @foreach ($menu as [$teks, $url])
                                <li>
                                    @if ($url)
                                        <a href="{{ $url }}" class="hover:text-[#75000F] hover:underline">{{ $teks }}</a>
                                    @else
                                        <span>{{ $teks }}</span>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach

            </div>
        </div>

        <div class="bg-[#75000F]">
            <div class="mx-auto flex max-w-[1800px] flex-col items-center justify-between gap-1.5 px-5 py-3 text-center md:flex-row md:px-[7.5%]">
                <p class="text-[10px] text-[#FFF5F5]">&copy; {{ date('Y') }} FOMO. All rights reserved.</p>
                <p class="text-[10px] text-[#FFF5F5]">Made with ♡ by FOMO Team</p>
            </div>
        </div>
    </footer>

</body>
</html>