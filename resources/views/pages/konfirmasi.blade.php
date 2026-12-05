@php
    $gambarAcara = $event->gambar_url;
    $isWaitlist = $isWaitlist ?? $event->isQuotaFull();
    $mulai   = \Carbon\Carbon::parse($event->start_at);
    $tanggal = $mulai->translatedFormat('l, d M Y');
    $jam     = $mulai->format('H:i') . ' WIB';
    $lokasi  = $event->location_detail ?? 'Lokasi belum ditentukan';

    $gratis       = $event->ticket_type === 'gratis';
    $harga        = $gratis ? 0 : $event->price;
    $biayaLayanan = $gratis ? 0 : 2000;
    $total        = $harga + $biayaLayanan;

    $rp        = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
    $hargaTeks = $gratis ? 'Gratis' : $rp($harga);

    $nama     = auth()->user()->name ?? 'Peserta FOMO';
    $email    = auth()->user()->email ?? '-';
    $kategori = $event->categories->first()->name ?? 'Event';

    $inisial = collect(explode(' ', trim($nama)))
        ->filter()->take(2)
        ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))
        ->implode('');

    $icons = [
        'back'     => 'M10 19l-7-7m0 0l7-7m-7 7h18',
        'arrow'    => 'M5 12h14m0 0l-6-6m6 6l-6 6',
        'calendar' => 'M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z',
        'pin'      => 'M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z',
        'ticket'   => 'M4 5h16v4a3 3 0 000 6v4H4v-4a3 3 0 000-6V5zM13 5v3m0 3v2m0 3v3',
        'clock'    => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z',
        'lock'     => 'M5 10h14a1 1 0 011 1v9a1 1 0 01-1 1H5a1 1 0 01-1-1v-9a1 1 0 011-1zM8 10V7a4 4 0 018 0v3',
        'check'    => 'M5 13l4 4L19 7',
        'close'    => 'M6 18L18 6M6 6l12 12',
        'mail'     => 'M3 8l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z',
        'warning'  => 'M12 9v4m0 3h.01M10.3 4.5L2.8 18a1.7 1.7 0 001.5 2.5h15.4a1.7 1.7 0 001.5-2.5L13.7 4.5a2 2 0 00-3.4 0z',
    ];

    $icon = fn ($name, $class = 'h-5 w-5') =>
        '<svg class="' . $class . '" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">'
        . '<path stroke-linecap="round" stroke-linejoin="round" d="' . ($icons[$name] ?? '') . '"/></svg>';

    $infoEvent = [['calendar', $tanggal], ['clock', $jam], ['pin', $lokasi]];

    $rincianBiaya = [['Tiket Reguler (1x)', $harga], ['Biaya Layanan', $biayaLayanan]];

    $linkFooter = [
        ['Beranda', route('home')],
        ['Syarat & Ketentuan', '#'],
        ['Kebijakan Privasi', '#'],
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">

    <title>Konfirmasi Pendaftaran - FOMO</title>

    {{-- MIDTRANS --}}
    @unless ($gratis || $isWaitlist)
        <script src="https://app.sandbox.midtrans.com/snap/snap.js"
                data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script>
    @endunless

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* ================= DESKTOP ================= */
        .checkout-card {
            min-width: 0; padding: 26px; background: #FFFFFF;
            border: 1px solid #F1DFE3; border-radius: 20px;
            box-shadow: 0 5px 25px rgba(117, 0, 15, .045);
        }
        .checkout-title { margin-bottom: 20px; font-size: 17px; font-weight: 800; color: #75000F; }
        .checkout-icon {
            display: flex; align-items: center; justify-content: center; flex-shrink: 0;
            width: 38px; height: 38px; color: #75000F; background: #FFF0F2; border-radius: 11px;
        }
        .checkout-button {
            display: flex; align-items: center; justify-content: center; gap: 10px;
            width: 100%; min-height: 48px; padding: 13px 18px;
            background: #75000F; color: #FFFFFF; border-radius: 12px;
            font-size: 13px; font-weight: 700; transition: background .2s, transform .2s;
        }
        .checkout-button:hover { background: #52000A; }
        .checkout-button:active { transform: scale(.98); }
        .checkout-button:disabled { opacity: .55; cursor: not-allowed; }

        .event-summary { display: flex; align-items: flex-start; gap: 20px; }
        .event-poster {
            width: 180px; aspect-ratio: 4 / 3; flex-shrink: 0;
            border-radius: 13px; object-fit: cover; background: #FBD5DD;
        }
        .checkout-info { display: flex; align-items: center; gap: 9px; color: #9B2C4A; font-size: 12px; line-height: 1.7; }
        .checkout-info svg { width: 16px; height: 16px; flex-shrink: 0; color: #75000F; }

        .price-row { display: flex; justify-content: space-between; align-items: center; gap: 12px; font-size: 13px; color: #67434C; }
        .price-row span:last-child { flex-shrink: 0; font-weight: 600; color: #4A0510; }

        @keyframes modalMasuk {
            from { opacity: 0; transform: translateY(12px) scale(.97); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        .modal-content { animation: modalMasuk .2s ease-out; }

        /* ================= TABLET ================= */
        @media (max-width: 1023px) {
            .checkout-main { max-width: 720px; padding-top: 90px; }
        }

        /* ================= MOBILE ================= */
        @media (max-width: 767px) {
            .checkout-main { padding: 80px 15px 32px; }
            .checkout-heading { font-size: 23px; line-height: 1.35; }
            .checkout-subtitle { font-size: 12px; line-height: 1.8; }
            .checkout-card { padding: 16px; border-radius: 15px; }
            .checkout-title { font-size: 15px; margin-bottom: 15px; }
            .event-summary { gap: 12px; }
            .event-poster { width: 92px; aspect-ratio: 1 / 1; border-radius: 10px; }
            .event-title { font-size: 14px; line-height: 1.5; }
            .checkout-info { font-size: 11px; gap: 7px; }
            .checkout-info svg { width: 14px; height: 14px; }
            .checkout-icon { width: 34px; height: 34px; }
            .price-row { font-size: 12px; }
            .checkout-button { min-height: 46px; font-size: 12px; border-radius: 10px; }
            .checkout-total { font-size: 23px; }
            .checkout-grid, .checkout-left { gap: 14px; }
            .modal-content { padding: 25px 20px; border-radius: 20px; }
        }

        /* ================= HP LAYAR KECIL ================= */
        @media (max-width: 360px) {
            .checkout-main { padding-left: 10px; padding-right: 10px; }
            .checkout-card { padding: 13px; }
            .event-poster { width: 75px; }
            .checkout-heading { font-size: 21px; }
            .event-title { font-size: 13px; }
        }
    </style>
</head>

<body class="flex min-h-screen flex-col bg-[#FFF5F5] font-['Plus_Jakarta_Sans'] text-[#4A0510] antialiased">

    @include('partials.navbar-peserta')

    {{-- ================= KONTEN UTAMA ================= --}}
    <main class="checkout-main mx-auto w-full max-w-[1200px] flex-1 px-5 pb-20 pt-28 lg:px-8">

        <button type="button" id="btnKembali"
                class="inline-flex items-center gap-2 text-xs font-semibold text-[#75000F] transition hover:underline">
            {!! $icon('back', 'h-4 w-4') !!}
            Kembali ke Detail Event
        </button>

        <div class="mb-6 mt-5 sm:mb-8">
            <h1 class="checkout-heading mt-2 text-3xl font-extrabold tracking-tight text-[#75000F] lg:text-4xl">
                Konfirmasi Pendaftaran
            </h1>

            <p class="checkout-subtitle mt-2 text-sm text-[#9B2C4A]">
                Periksa kembali detail pesananmu sebelum melanjutkan pendaftaran.
            </p>
        </div>

        <div class="checkout-grid grid grid-cols-1 items-start gap-6 lg:grid-cols-[minmax(0,1fr)_370px]">

            {{-- ================= KOLOM KIRI ================= --}}
            <div class="checkout-left flex min-w-0 flex-col gap-5">

                {{-- DETAIL EVENT --}}
                <section class="checkout-card">

                    <div class="mb-5 flex items-center justify-between gap-3">
                        <h2 class="text-base font-extrabold text-[#75000F]">Detail Event</h2>

                        <span class="shrink-0 rounded-full bg-[#FFF0F2] px-3 py-1.5 text-[10px] font-semibold text-[#75000F]">
                            {{ $gratis ? 'Event Gratis' : 'Event Berbayar' }}
                        </span>
                    </div>

                    <div class="event-summary">

                        <img src="{{ $gambarAcara ?: asset('images/logo-fomo.png') }}"
                            alt="{{ $event->title }}"
                            class="event-poster"
                            onerror="this.onerror=null;this.src='{{ asset('images/logo-fomo.png') }}';this.style.objectFit='contain';this.style.padding='12px';">

                        <div class="min-w-0 flex-1">

                            <p class="text-[10px] font-semibold uppercase tracking-wide text-[#9B2C4A]">{{ $kategori }}</p>

                            <h2 class="event-title mt-2 break-words text-xl font-extrabold leading-snug text-[#4A0510]">
                                {{ $event->title }}
                            </h2>

                            <div class="mt-3 space-y-2">
                                @foreach ($infoEvent as [$ic, $teks])
                                    <p class="checkout-info">
                                        {!! $icon($ic) !!}
                                        <span class="min-w-0 break-words">{{ $teks }}</span>
                                    </p>
                                @endforeach
                            </div>

                        </div>

                    </div>

                    {{-- JENIS TIKET --}}
                    <div class="mt-5 flex items-center justify-between gap-3 border-t border-[#F2E0E4] pt-5">

                        <div class="flex items-center gap-3">
                            <span class="checkout-icon">{!! $icon('ticket') !!}</span>

                            <div>
                                <p class="text-xs font-bold text-[#4A0510]">Tiket Reguler</p>
                                <p class="mt-1 text-[11px] text-[#9B2C4A]">1 Tiket · 1 Peserta</p>
                            </div>
                        </div>

                        <p class="shrink-0 text-sm font-extrabold text-[#75000F]">{{ $hargaTeks }}</p>

                    </div>

                </section>

                {{-- DATA PESERTA --}}
                <section class="checkout-card">

                    <h2 class="checkout-title">Data Peserta</h2>

                    <div class="flex items-center gap-4 rounded-xl bg-[#FFF5F5] p-4">

                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-[#75000F] to-[#BF5270] text-sm font-bold text-white">
                            {{ $inisial }}
                        </span>

                        <div class="min-w-0 flex-1">
                            <p class="break-words text-sm font-bold text-[#4A0510]">{{ $nama }}</p>
                            <p class="mt-1 break-all text-xs text-[#9B2C4A]">{{ $email }}</p>
                        </div>

                    </div>

                    <div class="mt-4 flex items-start gap-2 text-[11px] leading-relaxed text-[#9B2C4A]">
                        {!! $icon('mail', 'mt-0.5 h-4 w-4 shrink-0') !!}

                        <p>
                            Pastikan informasi akunmu sudah benar.
                            E-tiket dan kode registrasi akan dikirimkan ke email setelah pendaftaran berhasil.
                        </p>
                    </div>

                </section>

                {{-- INFORMASI PENDAFTARAN / PEMBAYARAN --}}
                <section class="checkout-card">

                    @if ($isWaitlist)

                        <div class="flex items-start gap-3">
                            <span class="checkout-icon">{!! $icon('clock') !!}</span>

                            <div>
                                <h2 class="text-sm font-bold text-[#75000F]">Kuota Penuh · Pendaftaran Waiting List</h2>

                                <p class="mt-1.5 text-xs leading-relaxed text-[#9B2C4A]">
                                    Slot reguler event ini sudah penuh. Kamu akan masuk ke daftar tunggu (Waiting List) tanpa biaya terlebih dahulu dan akan diinformasikan jika slot tersedia.
                                </p>
                            </div>
                        </div>

                    @elseif ($gratis)

                        <div class="flex items-start gap-3">
                            <span class="checkout-icon">{!! $icon('check') !!}</span>

                            <div>
                                <h2 class="text-sm font-bold text-[#75000F]">Pendaftaran Gratis</h2>

                                <p class="mt-1.5 text-xs leading-relaxed text-[#9B2C4A]">
                                    Kamu tidak perlu melakukan pembayaran untuk mengikuti event ini.
                                    Cukup konfirmasi pendaftaran dan tiketmu akan diproses.
                                </p>
                            </div>
                        </div>

                    @else

                        <h2 class="checkout-title">Metode Pembayaran</h2>

                        <div class="flex items-start gap-3 rounded-xl bg-[#FFF5F5] p-4">
                            <span class="checkout-icon">{!! $icon('lock') !!}</span>

                            <div>
                                <p class="text-sm font-bold text-[#75000F]">Pembayaran melalui Midtrans</p>

                                <p class="mt-1.5 text-xs leading-relaxed text-[#9B2C4A]">
                                    Pilih metode pembayaran yang tersedia setelah menekan tombol Bayar Sekarang.
                                </p>
                            </div>
                        </div>

                        <div class="mt-4 flex flex-wrap gap-2">
                            @foreach (['QRIS', 'E-Wallet', 'Transfer Bank'] as $metode)
                                <span class="rounded-lg border border-[#F0DCE1] bg-white px-3 py-2 text-[11px] font-semibold text-[#75000F]">
                                    {{ $metode }}
                                </span>
                            @endforeach
                        </div>

                        <p class="mt-3 text-[11px] leading-relaxed text-[#9B2C4A]">
                            Ketersediaan metode mengikuti pengaturan pembayaran Midtrans.
                        </p>

                    @endif

                </section>

            </div>

            {{-- ================= KOLOM KANAN ================= --}}
            <aside class="min-w-0 lg:sticky lg:top-28">

                <section class="checkout-card">

                    <h2 class="checkout-title">Ringkasan Pesanan</h2>

                    <div class="space-y-4">
                        @foreach ($rincianBiaya as [$label, $nilai])
                            <div class="price-row">
                                <span>{{ $label }}</span>
                                <span>{{ $rp($nilai) }}</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="my-6 border-t border-dashed border-[#DDBFC7]"></div>

                    <div class="rounded-xl bg-[#FFF5F5] p-4">

                        <p class="text-xs font-medium text-[#9B2C4A]">Total Pembayaran</p>

                        <p class="checkout-total mt-2 text-3xl font-extrabold tracking-tight text-[#75000F]">
                            {{ $rp($total) }}
                        </p>

                        @if ($gratis)
                            <span class="mt-2 inline-flex items-center gap-1.5 text-[11px] font-semibold text-[#75000F]">
                                {!! $icon('check', 'h-3.5 w-3.5') !!}
                                Bebas Biaya
                            </span>
                        @else
                            <p class="mt-2 text-[11px] text-[#9B2C4A]">Termasuk biaya layanan.</p>
                        @endif

                    </div>

                    <div class="mt-5">

                        @if ($gratis || $isWaitlist)

                            <form id="formGratis"
                                  action="{{ route('event.daftar.proses', ['slug' => $event->share_slug]) }}"
                                  method="POST">
                                @csrf

                                <button type="submit" id="btnKonfirmasi" class="checkout-button">
                                    {{ $isWaitlist ? 'Daftar Waiting List' : 'Konfirmasi Pendaftaran' }}
                                    {!! $icon('arrow', 'h-4 w-4') !!}
                                </button>
                            </form>

                        @else

                            <button type="button" id="pay-button" class="checkout-button">
                                Bayar Sekarang
                                {!! $icon('arrow', 'h-4 w-4') !!}
                            </button>

                        @endif

                    </div>

                    <div class="mt-4 flex items-center justify-center gap-2 text-[11px] text-[#9B2C4A]">
                        {!! $icon('lock', 'h-3.5 w-3.5 shrink-0') !!}

                        <span>{{ $gratis ? 'Konfirmasi pendaftaran FOMO' : 'Pembayaran melalui Midtrans' }}</span>
                    </div>

                    <p class="mt-4 text-center text-[11px] leading-relaxed text-[#9B2C4A]">
                        {{ $gratis
                            ? 'E-tiket tersedia setelah pendaftaran berhasil.'
                            : 'E-tiket tersedia setelah pembayaran berhasil dikonfirmasi.' }}
                    </p>

                </section>

            </aside>

        </div>
    </main>

    {{-- ================= FOOTER ================= --}}
    <footer class="bg-[#75000F] text-white">

        <div class="mx-auto flex w-full max-w-[1800px] flex-col gap-6 px-6 py-8 md:flex-row md:items-center md:justify-between md:px-[6%]">

            <div>
                <img src="{{ asset('images/logo-fomo.png') }}" alt="FOMO" class="h-7 w-auto brightness-0 invert">
                <p class="mt-3 text-xs text-[#FBD5DD]">Platform Kegiatan Komunitas</p>
            </div>

            <div class="flex flex-wrap gap-x-6 gap-y-3 text-xs text-[#FBD5DD]">
                @foreach ($linkFooter as [$label, $url])
                    <a href="{{ $url }}" class="hover:text-white">{{ $label }}</a>
                @endforeach
            </div>

        </div>

        <div class="border-t border-white/10">
            <p class="mx-auto max-w-[1800px] px-6 py-5 text-[11px] text-[#FBD5DD] md:px-[6%]">
                © {{ date('Y') }} FOMO. Hak cipta dilindungi.
            </p>
        </div>

    </footer>

    {{-- ================= MODAL PEMBATALAN ================= --}}
    <div id="modalBatal"
         hidden
         class="fixed inset-0 z-[200] flex items-center justify-center bg-[#4A0510]/30 p-4 backdrop-blur-sm [&[hidden]]:hidden"
         role="dialog"
         aria-modal="true"
         aria-labelledby="judulBatal">

        <div class="modal-content relative w-full max-w-[420px] rounded-3xl bg-white p-8 text-center shadow-2xl">

            <button type="button"
                    data-tutup-modal
                    aria-label="Tutup"
                    class="absolute right-4 top-4 flex h-8 w-8 items-center justify-center rounded-full bg-[#FFF0F2] text-[#75000F] transition hover:bg-[#FFE4E6]">
                {!! $icon('close', 'h-4 w-4') !!}
            </button>

            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-[#FFF0F2] text-[#75000F]">
                {!! $icon('warning', 'h-8 w-8') !!}
            </div>

            <h2 id="judulBatal" class="mt-5 text-xl font-extrabold text-[#75000F]">Batalkan Pendaftaran?</h2>

            <p class="mt-3 text-xs leading-relaxed text-[#9B2C4A]">
                Kamu akan kembali ke halaman detail event.
                Pendaftaran yang belum diselesaikan tidak akan dilanjutkan dari halaman ini.
            </p>

            <div class="mt-6 flex flex-col gap-3">

                <button type="button" data-tutup-modal class="checkout-button">
                    Lanjutkan Pendaftaran
                </button>

                <a href="{{ route('event.detail', ['slug' => $event->share_slug]) }}"
                   class="flex min-h-[44px] items-center justify-center rounded-xl border border-[#EBC7D0] px-4 text-xs font-semibold text-[#75000F] transition hover:bg-[#FFF5F5]">
                    Ya, Kembali ke Event
                </a>

            </div>

        </div>

    </div>

    {{-- ================= JAVASCRIPT ================= --}}
    <script>
        (() => {

            const $ = id => document.getElementById(id);

            /* ================= MODAL PEMBATALAN ================= */
            const modal = $('modalBatal');
            const kembali = $('btnKembali');

            function bukaModal() {
                modal.hidden = false;
                document.body.classList.add('overflow-hidden');
                modal.querySelector('[data-tutup-modal]').focus();
            }

            function tutupModal() {
                modal.hidden = true;
                document.body.classList.remove('overflow-hidden');
                kembali.focus();
            }

            kembali.addEventListener('click', bukaModal);

            document.querySelectorAll('[data-tutup-modal]')
                .forEach(button => button.addEventListener('click', tutupModal));

            modal.addEventListener('click', e => {
                if (e.target === modal) tutupModal();
            });

            document.addEventListener('keydown', e => {
                if (e.key === 'Escape' && !modal.hidden) tutupModal();
            });

            /* ================= KONFIRMASI EVENT GRATIS ================= */
            const btnKonfirmasi = $('btnKonfirmasi');

            $('formGratis')?.addEventListener('submit', () => {
                btnKonfirmasi.disabled = true;
                btnKonfirmasi.textContent = 'Memproses pendaftaran...';
            });

            /* ================= PEMBAYARAN MIDTRANS ================= */
            const payButton = $('pay-button');
            const snapToken = @json($snapToken ?? '');

            if (payButton) {

                const originalText = payButton.innerHTML;

                const resetButton = () => {
                    payButton.disabled = false;
                    payButton.innerHTML = originalText;
                };

                const gagal = pesan => {
                    alert(pesan);
                    resetButton();
                };

                payButton.addEventListener('click', () => {

                    if (!snapToken || typeof window.snap?.pay !== 'function') {
                        alert('Pembayaran belum tersedia. Silakan muat ulang halaman.');
                        return;
                    }

                    payButton.disabled = true;
                    payButton.textContent = 'Membuka pembayaran...';

                    try {
                        window.snap.pay(snapToken, {
                            onSuccess: () => { window.location.href = @json(route('tiket.saya')); },
                            onPending: () => gagal('Pembayaran sedang menunggu konfirmasi.'),
                            onError: () => gagal('Pembayaran gagal. Silakan coba kembali.'),
                            onClose: resetButton,
                        });
                    } catch (error) {
                        gagal('Pembayaran tidak dapat dibuka.');
                    }
                });
            }

        })();
    </script>

</body>
</html>