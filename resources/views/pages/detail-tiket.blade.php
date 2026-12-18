@php
    $event = $tiket->event;
    $gambarAcara = $event->gambar_url;
    $gratis = $event->ticket_type === 'gratis';
    $lokasi = $event->location_detail ?? 'Lokasi belum tersedia';
    $linkMaps = 'https://www.google.com/maps/search/?api=1&query=' . urlencode($event->location_detail ?? '');

    // ---------- Kelas yang dipakai berulang ----------
    $ico = 'flex size-9 shrink-0 items-center justify-center rounded-[9px] bg-[#FFF0F2] text-[#75000F] md:size-10 md:rounded-[11px] [&_svg]:size-[18px] md:[&_svg]:size-5';
    $btn = 'flex min-h-11 w-full items-center justify-center gap-2 rounded-[10px] px-[15px] py-[11px] text-xs font-bold transition-colors md:min-h-[43px]';
    $primary = "$btn bg-[#75000F] text-white hover:bg-[#52000A]";
    $outline = "$btn border border-[#DDBBC4] bg-white text-[#75000F] hover:bg-[#FFE4E6]";
    $pill = 'rounded-full bg-[#FFF0F2] text-[#75000F]';

    // ---------- Data ----------
    $informasi = [
        ['calendar', 'Tanggal & Waktu', $event->start_at->translatedFormat('l, d F Y'), $event->start_at->format('H:i') . ' WIB'],
        ['pin', 'Lokasi Acara', $lokasi, ''],
        ['user', 'Pemegang Tiket', $user->name ?? 'Peserta FOMO', $user->email ?? '-'],
        ['ticket', 'Jenis & Tarif', $gratis ? 'Tiket Gratis' : 'Tiket Reguler', $gratis ? 'Gratis' : 'Rp ' . number_format($event->price, 0, ',', '.')],
    ];

    // [ikon, judul, teks, kelas teks, rata, url tombol, ikon tombol, label tombol, kelas tombol]
    // Ganti nomor WhatsApp organizer dengan yang valid
    $bantuan = [
        ['pin', 'Lokasi Acara', $lokasi, 'mt-1.5 text-xs leading-relaxed text-[#4A0510]', 'items-start',
            $event->location_detail ? $linkMaps : null, 'map', 'Buka Google Maps', $primary],
        ['chat', 'Butuh Bantuan?', 'Hubungi penyelenggara acara.', 'mt-1 text-[11px] text-[#9B2C4A]', 'items-center',
            'https://wa.me/6281234567890', 'chat', 'Hubungi Penyelenggara', $outline],
    ];

    $paths = [
        'back' => 'M10 19l-7-7m0 0l7-7m-7 7h18',
        'calendar' => 'M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z',
        'pin' => 'M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z',
        'user' => 'M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.118a7.5 7.5 0 0115 0',
        'ticket' => 'M4 5h16v4a3 3 0 000 6v4H4v-4a3 3 0 000-6V5zM13 5v3m0 3v2m0 3v3',
        'copy' => 'M8 8h11a1 1 0 011 1v11H8zM4 16V4h12',
        'check' => 'M5 13l4 4L19 7',
        'map' => 'M9 20l-6-3V4l6 3 6-3 6 3v13l-6-3-6 3zM9 7v13M15 4v13',
        'chat' => 'M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8zM8 12h.01M12 12h.01M16 12h.01',
    ];
    $icon = fn ($n, $c = 'h-5 w-5') => '<svg class="' . $c . '" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="' . ($paths[$n] ?? '') . '"/></svg>';
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.favicon')
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Detail Tiket - FOMO</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="flex min-h-screen flex-col bg-[#FFF5F5] font-['Plus_Jakarta_Sans'] text-[#4A0510] antialiased">

    @include('partials.navbar-peserta', ['active' => 'tiket'])

    <main class="mx-auto w-full max-w-[680px] flex-1 px-[15px] pb-8 pt-20 max-[360px]:px-2.5 md:px-5 md:pb-20 md:pt-[90px] lg:max-w-[1150px] lg:px-8 lg:pt-28">

        <a href="{{ route('tiket.saya') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-[#75000F] transition hover:underline">
            {!! $icon('back', 'h-4 w-4') !!} Kembali ke Tiket Saya
        </a>

        {{-- JUDUL HALAMAN --}}
        <div class="mb-6 mt-5 sm:mb-8">
            <h1 class="mt-2 text-[25px] font-extrabold leading-9 tracking-tight text-[#75000F] md:text-3xl lg:text-4xl lg:leading-10">Detail Tiket</h1>
            <p class="mt-2 text-xs leading-[1.7] text-[#9B2C4A] md:text-sm md:leading-5">
                Tunjukkan kode registrasi unik kepada panitia saat check-in acara.
            </p>
        </div>

        {{-- ================= KARTU TIKET ================= --}}
        <section class="relative overflow-hidden rounded-[18px] border border-[#F1DFE3] bg-white shadow-[0_8px_30px_rgba(117,0,15,.06)] md:rounded-3xl">

            <div class="h-1.5 bg-gradient-to-r from-[#75000F] via-[#A43B60] to-[#F47CA0]"></div>

            {{-- Desktop: 2 kolom + lekukan tiket. Mobile/tablet: 1 kolom --}}
            <div class="relative grid grid-cols-1 lg:grid-cols-[minmax(0,3fr)_minmax(0,2fr)] lg:grid-rows-[auto_auto_1fr]
                        lg:before:pointer-events-none lg:before:absolute lg:before:-top-2.5 lg:before:left-[60%] lg:before:z-[2] lg:before:size-5 lg:before:-translate-x-1/2 lg:before:rounded-full lg:before:bg-[#FFF5F5]
                        lg:after:pointer-events-none lg:after:absolute lg:after:-bottom-2.5 lg:after:left-[60%] lg:after:z-[2] lg:after:size-5 lg:after:-translate-x-1/2 lg:after:rounded-full lg:after:bg-[#FFF5F5]">

                {{-- POSTER & JUDUL --}}
                <div class="min-w-0 p-3.5 pb-5 md:p-[22px] lg:col-start-1 lg:row-start-1 lg:px-7 lg:pb-5 lg:pt-7">
                <img src="{{ $gambarAcara ?: asset('images/logo-fomo.png') }}"
                         alt="{{ $event->title }}"
                         class="aspect-[16/9] w-full rounded-[11px] bg-[#FBD5DD] object-cover md:aspect-[16/8] md:rounded-[15px]"
                         onerror="this.onerror=null;this.src='{{ asset('images/logo-fomo.png') }}';this.classList.remove('object-cover');this.classList.add('object-contain','p-6');">

                    <div class="mt-4 flex flex-wrap items-center gap-2">
                        <span class="{{ $pill }} px-3 py-1.5 text-[10px] font-semibold">{{ $event->categories->first()->name ?? 'Umum' }}</span>
                        <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-[10px] font-semibold {{ $tiket->status === 'waitinglist' ? 'bg-amber-100 text-amber-800' : $pill }}">
                            {!! $icon('ticket', 'h-3 w-3') !!} {{ $tiket->status === 'waitinglist' ? 'Waiting List' : 'E-Tiket' }}
                        </span>
                    </div>

                    <h2 class="mt-3 break-words text-xl font-extrabold leading-[1.4] tracking-tight text-[#75000F] max-[360px]:text-lg md:text-2xl md:leading-tight lg:text-[28px]">
                        {{ $event->title }}
                    </h2>

                    @php
                        $orgName = $event->organizer?->organizerProfile?->organization_name ?? $event->organizer?->name ?? 'Organizer FOMO';
                        $orgInit = mb_strtoupper(mb_substr($orgName, 0, 2));
                    @endphp
                    <div class="mt-4 flex items-center gap-3">
                        <span class="relative flex size-9 shrink-0 items-center justify-center overflow-hidden rounded-full bg-gradient-to-br from-[#75000F] to-[#BF5270] text-[11px] font-bold text-white">
                            {{ $orgInit }}
                            @if ($event->organizer?->avatar_url)
                                <img src="{{ $event->organizer->avatar_url }}"
                                     alt="{{ $orgName }}"
                                     class="absolute inset-0 size-full object-cover"
                                     onerror="this.remove()">
                            @endif
                        </span>
                        <div class="min-w-0">
                            <p class="text-[10px] text-[#9B2C4A]">Diselenggarakan oleh</p>
                            <p class="mt-0.5 text-xs font-bold text-[#4A0510]">{{ $orgName }}</p>
                        </div>
                    </div>
                </div>

                {{-- KODE REGISTRASI --}}
                <div class="relative min-w-0 px-3.5 pb-5 pt-[23px] md:px-[22px] md:pt-6 lg:col-start-2 lg:row-span-2 lg:row-start-1 lg:border-l lg:border-dashed lg:border-[#E2BBC4] lg:px-6 lg:pb-4 lg:pt-7">

                    {{-- Garis putus-putus tiket (mobile/tablet) --}}
                    <div class="absolute inset-x-3 top-0 border-t border-dashed border-[#DDBBC4] before:absolute before:-left-[22px] before:-top-2.5 before:size-5 before:rounded-full before:bg-[#FFF5F5] after:absolute after:-right-[22px] after:-top-2.5 after:size-5 after:rounded-full after:bg-[#FFF5F5] lg:hidden"></div>

                    <section class="rounded-2xl border border-[#F2DFE4] bg-[#FFF5F5] p-5 text-center sm:p-6">
                        <div class="mx-auto flex size-14 items-center justify-center rounded-full {{ $tiket->status === 'waitinglist' ? 'bg-amber-100 text-amber-800' : 'bg-[#FFE4E6] text-[#75000F]' }}">
                            {!! $icon('ticket', 'h-7 w-7') !!}
                        </div>

                        @if ($tiket->status === 'waitinglist')
                            <p class="mt-4 text-[10px] font-bold tracking-[.15em] text-amber-800">WAITING LIST</p>

                            <div class="mt-3 rounded-xl border border-dashed border-amber-300 bg-white px-4 py-5">
                                <p class="text-sm font-bold text-[#4A0510]">Menunggu Slot Tersedia</p>
                                <p class="mt-1.5 text-xs leading-relaxed text-[#79545C]">
                                    Kode registrasi resmi belum diterbitkan karena kamu masih berada dalam daftar tunggu.
                                </p>
                            </div>

                            <p class="mt-4 text-[11px] leading-relaxed text-[#9B2C4A]">
                                Kode registrasi akan muncul otomatis setelah slot tersedia dan pendaftaranmu dikonfirmasi.
                            </p>
                        @else
                            <p class="mt-4 text-[10px] font-bold tracking-[.15em] text-[#9B2C4A]">KODE REGISTRASI UNIK</p>

                            <div class="mt-3 rounded-xl border border-dashed border-[#DFB7C1] bg-white px-3 py-5">
                                <p class="text-[25px] font-extrabold tracking-[.06em] text-[#75000F] [overflow-wrap:anywhere] max-[360px]:text-[21px] max-[360px]:tracking-[.04em] md:text-[27px] lg:text-[length:clamp(18px,2vw,27px)]">
                                    {{ $tiket->registration_code }}
                                </p>
                            </div>

                            <button type="button" id="btnSalin" class="{{ $outline }} mt-3" aria-label="Salin kode registrasi">
                                <span id="ikonSalin">{!! $icon('copy', 'h-4 w-4') !!}</span>
                                <span id="ikonBerhasil" class="hidden">{!! $icon('check', 'h-4 w-4') !!}</span>
                                <span id="teksSalin" aria-live="polite">Salin Kode</span>
                            </button>

                            <p class="mt-4 text-[11px] leading-relaxed text-[#9B2C4A]">
                                Simpan kode ini dan tunjukkan kepada panitia saat memasuki acara.
                            </p>
                        @endif
                    </section>
                </div>

                {{-- INFORMASI TIKET --}}
                <div class="min-w-0 px-3.5 pb-5 md:px-[22px] md:pb-6 lg:col-start-1 lg:row-span-2 lg:row-start-2 lg:px-7 lg:pb-7">
                    <div class="border-t border-[#F1DFE3] pt-5">
                        <h3 class="mb-5 text-sm font-extrabold text-[#75000F]">Informasi Tiket</h3>

                        <dl class="grid grid-cols-1 gap-[18px] md:grid-cols-2 md:gap-x-5 md:gap-y-6">
                            @foreach ($informasi as [$ic, $label, $nilai, $sub])
                                <div class="flex min-w-0 items-start gap-3">
                                    <span class="{{ $ico }}">{!! $icon($ic) !!}</span>
                                    <div class="min-w-0">
                                        <dt class="text-[10px] font-medium text-[#9B2C4A]">{{ $label }}</dt>
                                        <dd class="mt-1 break-words text-xs font-bold leading-relaxed text-[#4A0510] sm:text-sm">{{ $nilai }}</dd>
                                        @if ($sub)
                                            <dd class="mt-1 break-words text-[11px] leading-relaxed text-[#9B2C4A]">{{ $sub }}</dd>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </dl>
                    </div>

                    <div class="mt-6 border-t border-[#F1DFE3] pt-4">
                        <p class="mb-3 text-xs font-semibold text-[#9B2C4A]">Fasilitas Tiket</p>
                        <div class="flex flex-wrap gap-2">
                            @foreach (['Akses Acara', 'E-Tiket'] as $fasilitas)
                                <span class="{{ $pill }} inline-flex items-center gap-1.5 px-3 py-2 text-[11px] font-semibold">
                                    {!! $icon('check', 'h-3.5 w-3.5') !!} {{ $fasilitas }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- LOKASI & BANTUAN --}}
                <aside class="min-w-0 space-y-3 px-3.5 pb-3.5 md:px-[22px] md:pb-[22px] lg:col-start-2 lg:row-start-3 lg:border-l lg:border-dashed lg:border-[#E2BBC4] lg:px-6 lg:pb-7">
                    @foreach ($bantuan as [$ic, $judul, $teks, $kelasTeks, $rata, $url, $icBtn, $labelBtn, $kelasBtn])
                        <section class="rounded-2xl border border-[#F1DFE3] bg-white p-4">
                            <div class="flex gap-3 {{ $rata }}">
                                <span class="{{ $ico }}">{!! $icon($ic) !!}</span>
                                <div class="min-w-0 flex-1">
                                    <h3 class="text-xs font-bold text-[#75000F]">{{ $judul }}</h3>
                                    <p class="break-words {{ $kelasTeks }}">{{ $teks }}</p>
                                </div>
                            </div>

                            @if ($url)
                                <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" class="{{ $kelasBtn }} mt-4">
                                    {!! $icon($icBtn, 'h-4 w-4') !!} {{ $labelBtn }}
                                </a>
                            @endif
                        </section>
                    @endforeach
                </aside>
            </div>
        </section>

        {{-- INFORMASI PENTING --}}
        <div class="mt-5 flex items-start gap-3 rounded-2xl border border-[#F1DFE3] bg-white/70 p-4">
            <span class="{{ $ico }}">{!! $icon('ticket') !!}</span>
            <div>
                <p class="text-xs font-bold text-[#75000F]">Informasi Penting</p>
                <p class="mt-1.5 text-[11px] leading-relaxed text-[#9B2C4A]">
                    Jaga kerahasiaan kode registrasimu dan jangan membagikannya kepada orang lain.
                    Gunakan kode tersebut untuk keperluan check-in acara.
                </p>
            </div>
        </div>
    </main>

    {{-- FOOTER --}}
    @include('partials.footer-tamu')

    <script>
        (() => {
            const teks = document.getElementById('teksSalin');
            const ikonSalin = document.getElementById('ikonSalin');
            const ikonBerhasil = document.getElementById('ikonBerhasil');
            let timer;

            const tampil = (pesan, berhasil) => {
                teks.textContent = pesan;
                ikonSalin.classList.toggle('hidden', berhasil);
                ikonBerhasil.classList.toggle('hidden', !berhasil);
            };

            document.getElementById('btnSalin').onclick = async () => {
                clearTimeout(timer);
                try {
                    await navigator.clipboard.writeText(@json($tiket->registration_code));
                    tampil('Kode Berhasil Disalin!', true);
                } catch {
                    tampil('Gagal menyalin kode', false);
                }
                timer = setTimeout(() => tampil('Salin Kode', false), 2000);
            };
        })();
    </script>

</body>
</html>