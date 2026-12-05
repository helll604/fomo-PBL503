@php
    $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');

    $icons = [
        'calendar' => 'M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z',
        'history'  => 'M12 8v4l3 3M3 12a9 9 0 109-9 9.75 9.75 0 00-6.74 2.74L3 8M3 3v5h5',
        'pin'      => 'M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z',
        'ticket'   => 'M3 6h18v4a2 2 0 000 4v4H3v-4a2 2 0 000-4zM15 6v3m0 3v1m0 3v2',
        'arrow'    => 'M5 12h14m-7-7 7 7-7 7',
        'check'    => 'M5 13l4 4L19 7',
        'copy'     => 'M9 9h11v11H9zM5 15H4V4h11v1',
    ];

    $ticketIcon = fn ($name, $class = 'h-5 w-5') =>
        '<svg class="' . $class . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">'
        . '<path stroke-linecap="round" stroke-linejoin="round" d="' . ($icons[$name] ?? '') . '"/></svg>';

    $tabs = [
        'akan' => [
            'list'       => $tiketAkanDatang,
            'tab'        => 'Akan Datang',
            'stat'       => 'Akan Datang',
            'icon'       => 'calendar',
            'badge'      => 'Terdaftar',
            'badgeClass' => 'bg-[#E5F6ED] text-[#26734D]',
            'emptyIcon'  => 'ticket',
            'emptyTitle' => 'Belum Ada Tiket Mendatang',
            'emptyText'  => 'Yuk, temukan kegiatan menarik dan mulai pengalaman barumu bersama FOMO!',
        ],
        'riwayat' => [
            'list'       => $tiketRiwayat,
            'tab'        => 'Riwayat',
            'stat'       => 'Riwayat Selesai',
            'icon'       => 'history',
            'badge'      => 'Selesai',
            'badgeClass' => 'bg-[#F3E3E6] text-[#9B2C4A]',
            'emptyIcon'  => 'history',
            'emptyTitle' => 'Belum Ada Riwayat Kegiatan',
            'emptyText'  => 'Riwayat kegiatan yang telah kamu selesaikan akan muncul di sini.',
        ],
    ];

    $footerLinks = [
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

    $heading = 'text-xs font-bold text-[#75000F] md:text-sm';
@endphp

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Tiket Saya - FOMO</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* ===== TAB ===== */
        .ticket-tab {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 22px;
            border-radius: 999px;
            color: #75000F;
            font-size: 12px;
            font-weight: 700;
            transition: background .2s, color .2s;
        }

        .ticket-tab.active {
            background: #75000F;
            color: #FFFFFF;
            box-shadow: 0 3px 10px rgba(117, 0, 15, .12);
        }

        .ticket-tab-count {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 21px;
            height: 21px;
            padding: 0 5px;
            border-radius: 999px;
            background: #FFFFFF;
            color: #9B2C4A;
            font-size: 10px;
            font-weight: 800;
        }

        .ticket-tab.active .ticket-tab-count {
            background: #FFDEE2;
            color: #75000F;
        }

        [data-panel][hidden] {
            display: none !important;
        }

        /* ===== CARD ===== */
        .ticket-card {
            position: relative;
            display: grid;
            grid-template-columns: 180px minmax(0, 1fr) 260px;
            align-items: center;
            gap: 24px;
            padding: 22px;
            border: 1px solid #F1DFE3;
            border-radius: 20px;
            background: #FFFFFF;
            box-shadow: 0 8px 25px rgba(117, 0, 15, .06);
            transition: box-shadow .25s;
        }

        .ticket-card:hover {
            box-shadow: 0 12px 30px rgba(117, 0, 15, .10);
        }

        /* ===== POSTER ===== */
        .ticket-poster {
            position: relative;
            width: 100%;
            aspect-ratio: 4 / 3;
            overflow: hidden;
            border-radius: 12px;
            background: #FFDEE2;
        }

        .ticket-poster img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .ticket-category {
            position: absolute;
            top: 8px;
            left: 8px;
            max-width: calc(100% - 16px);
            padding: 5px 8px;
            overflow: hidden;
            white-space: nowrap;
            text-overflow: ellipsis;
            border-radius: 999px;
            background: rgba(255, 245, 245, .96);
            color: #75000F;
            font-size: 9px;
            font-weight: 700;
        }

        /* ===== INFO ===== */
        .ticket-info {
            min-width: 0;
        }

        .ticket-title {
            margin-top: 10px;
            color: #75000F;
            font-size: 19px;
            font-weight: 800;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        .ticket-meta {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            margin-top: 9px;
            color: #9B2C4A;
            font-size: 12px;
            line-height: 1.7;
        }

        .ticket-meta svg {
            flex-shrink: 0;
            width: 15px;
            height: 15px;
            margin-top: 2px;
        }

        /* ===== REGISTRASI ===== */
        .ticket-registration {
            display: flex;
            flex-direction: column;
            gap: 12px;
            padding-left: 24px;
            border-left: 1px dashed #EBC7D0;
        }

        .registration-box {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 14px;
            border: 1px solid #F1DFE3;
            border-radius: 12px;
            background: #FFF5F5;
        }

        .registration-label {
            color: #9B2C4A;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: .12em;
        }

        .registration-code {
            margin-top: 6px;
            color: #75000F;
            font-size: 16px;
            font-weight: 800;
            letter-spacing: .035em;
            overflow-wrap: anywhere;
        }

        .copy-button {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            flex-shrink: 0;
            border: 1px solid #F1DFE3;
            border-radius: 9px;
            background: #FFFFFF;
            color: #75000F;
            cursor: pointer;
            transition: background .2s;
        }

        .copy-button:hover {
            background: #FFDEE2;
        }

        .ticket-detail-button {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            width: 100%;
            padding: 11px 15px;
            border-radius: 10px;
            background: #75000F;
            color: #FFFFFF;
            font-size: 12px;
            font-weight: 700;
            transition: background .2s;
        }

        .ticket-detail-button:hover {
            background: #52000A;
        }

        /* ===== LEKUKAN ===== */
        .ticket-notch {
            position: absolute;
            left: -11px;
            top: 50%;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: #FFF5F5;
            transform: translateY(-50%);
            pointer-events: none;
        }

        .ticket-notch.right {
            left: auto;
            right: -11px;
        }

        /* ===== TABLET ===== */
        @media (min-width: 768px) and (max-width: 1023px) {
            .ticket-card {
                grid-template-columns: 135px minmax(0, 1fr) 210px;
                gap: 16px;
                padding: 18px;
            }

            .ticket-registration { padding-left: 15px; }
            .ticket-title { font-size: 16px; }
            .ticket-meta { font-size: 11px; }
            .registration-code { font-size: 14px; }
            .registration-box { padding: 10px; }
        }

        /* ===== MOBILE ===== */
        @media (max-width: 767px) {
            .ticket-tab {
                flex: 1;
                gap: 6px;
                padding: 10px 12px;
                font-size: 11px;
            }

            .ticket-card {
                grid-template-columns: 100px minmax(0, 1fr);
                align-items: start;
                gap: 14px;
                padding: 14px;
                border-radius: 15px;
                box-shadow: 0 5px 18px rgba(117, 0, 15, .06);
            }

            .ticket-poster {
                aspect-ratio: 3 / 4;
                border-radius: 10px;
            }

            .ticket-category {
                top: 5px;
                left: 5px;
                max-width: calc(100% - 10px);
                padding: 4px 5px;
                font-size: 7px;
            }

            .ticket-title {
                margin-top: 7px;
                font-size: 13px;
            }

            .ticket-meta {
                gap: 5px;
                margin-top: 6px;
                font-size: 10px;
                line-height: 1.6;
            }

            .ticket-meta svg {
                width: 12px;
                height: 12px;
            }

            .ticket-registration {
                grid-column: 1 / -1;
                gap: 10px;
                padding-top: 14px;
                padding-left: 0;
                border-left: 0;
                border-top: 1px dashed #EBC7D0;
            }

            .registration-box {
                padding: 12px;
                border-radius: 10px;
            }

            .registration-code { font-size: 15px; }

            .ticket-detail-button {
                padding: 12px;
                font-size: 11px;
                border-radius: 9px;
            }

            .ticket-notch { display: none; }
        }

        /* ===== MOBILE KECIL ===== */
        @media (max-width: 360px) {
            .ticket-card {
                grid-template-columns: 80px minmax(0, 1fr);
                gap: 10px;
                padding: 12px;
            }

            .ticket-title { font-size: 12px; }
        }

        @media (prefers-reduced-motion: reduce) {
            .ticket-card,
            .ticket-tab,
            .copy-button,
            .ticket-detail-button {
                transition: none;
            }
        }
    </style>
</head>

<body class="flex min-h-screen flex-col bg-[#FFF5F5] font-['Plus_Jakarta_Sans'] text-[#4A0510] antialiased">

    @include('partials.navbar-peserta', ['active' => 'tiket'])

    <main class="flex-1 px-4 pb-12 pt-[85px] md:px-[6%] lg:pb-20 lg:pt-32">
        <div class="mx-auto w-full max-w-[1150px]">

            {{-- HEADING & RINGKASAN --}}
            <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
                <div class="min-w-0">
                    <h1 class="text-2xl font-extrabold tracking-tight text-[#75000F] md:text-4xl">Tiket Saya</h1>
                    <p class="mt-2 max-w-xl text-xs leading-relaxed text-[#9B2C4A] md:text-sm">
                        Kelola e-tiket, kode registrasi, dan pengalaman kegiatanmu bersama FOMO.
                    </p>
                </div>

                <div class="grid grid-cols-2 gap-3 lg:w-[330px] lg:shrink-0">
                    @foreach ($tabs as $t)
                        <div class="flex min-w-0 items-center gap-3 rounded-xl border border-[#F1DFE3] bg-white p-3 shadow-sm md:rounded-2xl md:p-4">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#FFF0F2] text-[#75000F] md:h-11 md:w-11">
                                {!! $ticketIcon($t['icon']) !!}
                            </span>
                            <div class="min-w-0">
                                <p class="text-lg font-extrabold leading-none text-[#75000F] md:text-xl">{{ $t['list']->count() }}</p>
                                <p class="mt-1.5 text-[10px] leading-snug text-[#9B2C4A]">{{ $t['stat'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- TAB --}}
            <div role="tablist"
                 aria-label="Daftar tiket"
                 class="mt-7 flex w-full items-center gap-1 rounded-full border border-[#F1DFE3] bg-[#FFE4E6]/70 p-1 md:mt-9 md:inline-flex md:w-auto">
                @foreach ($tabs as $kunci => $t)
                    <button type="button"
                            id="tab-{{ $kunci }}"
                            role="tab"
                            aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                            aria-controls="panel-{{ $kunci }}"
                            tabindex="{{ $loop->first ? 0 : -1 }}"
                            data-tab="{{ $kunci }}"
                            class="ticket-tab {{ $loop->first ? 'active' : '' }}">
                        {{ $t['tab'] }}
                        <span class="ticket-tab-count">{{ $t['list']->count() }}</span>
                    </button>
                @endforeach
            </div>

            {{-- DAFTAR TIKET --}}
            <div class="mt-5 md:mt-7">
                @foreach ($tabs as $kunci => $t)
                    <div id="panel-{{ $kunci }}"
                         role="tabpanel"
                         aria-labelledby="tab-{{ $kunci }}"
                         data-panel="{{ $kunci }}"
                         class="flex flex-col gap-4 md:gap-5"
                         @unless ($loop->first) hidden @endunless>

                        @forelse ($t['list'] as $tiket)
                            @php
                                $event    = $tiket->event;
                                $url      = route('tiket.detail', $tiket->registration_code);
                                $kategori = $event->categories->first()?->name ?? 'Lainnya';
                                $harga    = $event->ticket_type === 'gratis' ? 'Gratis' : $rp($event->price);

                                $gambarAcara = $event->gambar_url;
                            @endphp

                            <article class="ticket-card">
                                <span class="ticket-notch"></span>
                                <span class="ticket-notch right"></span>

                                {{-- POSTER --}}
                                <a href="{{ $url }}" class="ticket-poster">
                                <img src="{{ $gambarAcara ?: asset('images/logo-fomo.png') }}"
                                    alt="{{ $event->title }}"
                                    loading="lazy"
                                    onerror="this.onerror=null;this.src='{{ asset('images/logo-fomo.png') }}';this.style.objectFit='contain';this.style.padding='12px';">
                                    @if ($event->isEnded())
                                        <div class="absolute inset-0 z-10 flex items-center justify-center bg-black/45">
                                            <span class="rounded-full bg-[#FFF7EC] px-3 py-1 text-[10px] font-bold text-[#4A0510] shadow-md">
                                                Event Berakhir
                                            </span>
                                        </div>
                                    @endif
                                    <span class="ticket-category">{{ $kategori }}</span>
                                </a>

                                {{-- INFORMASI --}}
                                <div class="ticket-info">
                                    @php
                                        $isWaitlistTiket = $tiket->status === 'waitinglist';
                                        $isHadirAktif = $tiket->status === 'hadir' && !$event->isEnded();
                                        $badgeText = $isWaitlistTiket
                                            ? 'Waiting List'
                                            : ($isHadirAktif ? 'Sudah Hadir' : $t['badge']);
                                        $badgeStyle = $isWaitlistTiket
                                            ? 'bg-amber-100 text-amber-800'
                                            : ($isHadirAktif ? 'bg-green-100 text-green-700' : $t['badgeClass']);
                                    @endphp
                                    <span class="inline-flex items-center gap-1 rounded-full px-2.5 py-1 text-[9px] font-bold md:text-[11px] {{ $badgeStyle }}">
                                        {!! $ticketIcon('check', 'h-3 w-3') !!}
                                        {{ $badgeText }}
                                    </span>

                                    <h2 class="ticket-title">
                                        <a href="{{ $url }}">{{ $event->title }}</a>
                                    </h2>

                                    <div class="ticket-meta">
                                        {!! $ticketIcon('calendar') !!}
                                        <div class="min-w-0">
                                            @if ($event->start_at)
                                                <span>{{ $event->start_at->translatedFormat('l, d F Y') }}</span>
                                                <span class="mt-0.5 block text-[10px] text-[#9B2C4A] md:text-xs">
                                                    {{ $event->start_at->format('H:i') }} WIB
                                                </span>
                                            @else
                                                Tanggal belum tersedia
                                            @endif
                                        </div>
                                    </div>

                                    <div class="ticket-meta">
                                        {!! $ticketIcon('pin') !!}
                                        <span class="min-w-0 break-words">{{ $event->location_detail ?? 'Lokasi belum tersedia' }}</span>
                                    </div>

                                    <div class="ticket-meta">
                                        {!! $ticketIcon('ticket') !!}
                                        <span>
                                            1x Tiket
                                            <span class="mx-1 text-[#D9A3B1]">·</span>
                                            <strong class="font-bold text-[#75000F]">{{ $harga }}</strong>
                                        </span>
                                    </div>
                                </div>

                                {{-- REGISTRASI --}}
                                <div class="ticket-registration">
                                    <div class="registration-box">
                                        <div class="min-w-0">
                                            <p class="registration-label">KODE REGISTRASI</p>
                                            <p class="registration-code">{{ $tiket->registration_code }}</p>
                                        </div>

                                        <button type="button"
                                                data-salin="{{ $tiket->registration_code }}"
                                                aria-label="Salin kode registrasi"
                                                title="Salin kode"
                                                class="copy-button">
                                            <span data-ikon-salin>{!! $ticketIcon('copy', 'h-4 w-4') !!}</span>
                                            <span data-ikon-ok class="hidden text-[#26734D]">{!! $ticketIcon('check', 'h-4 w-4') !!}</span>
                                        </button>
                                    </div>

                                    <a href="{{ $url }}" class="ticket-detail-button">
                                        Lihat Detail Tiket
                                        {!! $ticketIcon('arrow', 'h-4 w-4') !!}
                                    </a>
                                </div>
                            </article>

                        @empty

                            {{-- EMPTY STATE --}}
                            <div class="flex flex-col items-center rounded-2xl border border-dashed border-[#EBC7D0] bg-white px-5 py-10 text-center md:rounded-3xl md:py-14">
                                <div class="flex h-16 w-16 items-center justify-center rounded-full bg-[#FFF0F2] text-[#75000F]">
                                    {!! $ticketIcon($t['emptyIcon'], 'h-8 w-8') !!}
                                </div>

                                <h3 class="mt-5 text-base font-extrabold text-[#75000F] md:text-lg">{{ $t['emptyTitle'] }}</h3>

                                <p class="mt-2 max-w-sm text-xs leading-relaxed text-[#9B2C4A] md:text-sm">{{ $t['emptyText'] }}</p>

                                @if ($kunci === 'akan')
                                    <a href="{{ route('jelajah') }}"
                                       class="mt-5 inline-flex items-center justify-center gap-2 rounded-full bg-[#75000F] px-6 py-3 text-xs font-bold text-white transition hover:bg-[#52000A]">
                                        Jelajahi Event
                                        {!! $ticketIcon('arrow', 'h-4 w-4') !!}
                                    </a>
                                @endif
                            </div>

                        @endforelse
                    </div>
                @endforeach
            </div>

        </div>
    </main>

    {{-- FOOTER --}}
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

                @foreach ($footerLinks as $judul => $links)
                    <div>
                        <h3 class="mb-3 {{ $heading }}">{{ $judul }}</h3>
                        <ul class="space-y-2 text-[11px] text-[#9B2C4A] md:text-xs">
                            @foreach ($links as [$label, $href])
                                <li>
                                    @if ($href)
                                        <a href="{{ $href }}" class="hover:text-[#75000F] hover:underline">{{ $label }}</a>
                                    @else
                                        <span>{{ $label }}</span>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach

            </div>
        </div>

        <div class="bg-[#75000F]">
            <div class="mx-auto flex max-w-[1800px] flex-col items-center justify-between gap-1.5 px-5 py-3 text-center text-[10px] text-[#FFF5F5] md:flex-row md:px-[7.5%]">
                <p>&copy; {{ date('Y') }} FOMO. All rights reserved.</p>
                <p>Made with ♡ by FOMO Team</p>
            </div>
        </div>
    </footer>

    <script>
        (() => {
            /* ===== TAB ===== */
            const tabs = [...document.querySelectorAll('[data-tab]')];
            const panels = document.querySelectorAll('[data-panel]');

            const activateTab = tab => {
                tabs.forEach(item => {
                    const active = item === tab;
                    item.classList.toggle('active', active);
                    item.setAttribute('aria-selected', String(active));
                    item.tabIndex = active ? 0 : -1;
                });

                panels.forEach(panel => {
                    panel.hidden = panel.dataset.panel !== tab.dataset.tab;
                });
            };

            tabs.forEach((tab, index) => {
                tab.addEventListener('click', () => activateTab(tab));

                tab.addEventListener('keydown', e => {
                    if (!['ArrowRight', 'ArrowLeft'].includes(e.key)) return;

                    e.preventDefault();

                    const step = e.key === 'ArrowRight' ? 1 : -1;
                    const next = tabs[(index + step + tabs.length) % tabs.length];

                    activateTab(next);
                    next.focus();
                });
            });

            /* ===== SALIN KODE ===== */
            async function copyText(text) {
                if (navigator.clipboard && window.isSecureContext) {
                    try {
                        await navigator.clipboard.writeText(text);
                        return;
                    } catch (error) {
                        // Gunakan fallback jika clipboard gagal.
                    }
                }

                const area = document.createElement('textarea');
                area.value = text;
                area.style.cssText = 'position:fixed;left:-9999px';
                document.body.appendChild(area);
                area.select();

                try {
                    if (!document.execCommand('copy')) throw new Error('Gagal menyalin');
                } finally {
                    area.remove();
                }
            }

            document.querySelectorAll('[data-salin]').forEach(button => {
                const iconCopy = button.querySelector('[data-ikon-salin]');
                const iconOk = button.querySelector('[data-ikon-ok]');
                let timer;

                const setCopied = copied => {
                    iconCopy.classList.toggle('hidden', copied);
                    iconOk.classList.toggle('hidden', !copied);
                    button.title = copied ? 'Kode berhasil disalin' : 'Salin kode';
                    button.setAttribute(
                        'aria-label',
                        copied ? 'Kode berhasil disalin' : 'Salin kode registrasi'
                    );
                };

                button.addEventListener('click', async () => {
                    try {
                        await copyText(button.dataset.salin);
                        clearTimeout(timer);
                        setCopied(true);
                        timer = setTimeout(() => setCopied(false), 2000);
                    } catch (error) {
                        alert('Gagal menyalin kode. Silakan salin secara manual.');
                    }
                });
            });
        })();
    </script>

</body>
</html>