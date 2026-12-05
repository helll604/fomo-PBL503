@php
    $gambarAcara = $event->gambar_url;
    $gratis = $event->ticket_type === 'gratis';
    $hargaTeks = $gratis ? 'Gratis' : 'Rp ' . number_format($event->price, 0, ',', '.');
    $isPeserta = session('user.role') === 'peserta';
    $isEnded = $isEnded ?? $event->isEnded();
    $isDeadlinePassed = $isDeadlinePassed ?? $event->isDeadlinePassed();
    $isFull = $isFull ?? $event->isQuotaFull();
    $waitinglistCount = $waitinglistCount ?? $event->waitinglistCount();
    $statusPendaftaran = $statusPendaftaran ?? null;
    $sudahDaftar = $isPeserta && ($sudahDaftar ?? false);
    $daftarUrl = $isPeserta ? route('event.daftar', ['slug' => $slug]) : route('login');
    $mapsUrl = 'https://www.google.com/maps/search/?api=1&query=' . urlencode($event->location_detail ?? '');
    $shareUrl = url()->current();
    $waUrl = 'https://wa.me/?text=' . urlencode('Yuk hadiri ' . $event->title . ' di FOMO! ' . $shareUrl);
    $bantuan = match (true) {
        $isEnded => 'Kegiatan ini telah berakhir.',
        $isDeadlinePassed => 'Batas waktu pendaftaran telah berakhir.',
        $isFull => 'Kuota penuh. Kamu tetap dapat mendaftar melalui Waiting List.',
        $isPeserta => 'E-tiket tersedia setelah pendaftaran berhasil.',
        default => 'Masuk ke akun FOMO untuk mengikuti kegiatan ini.',
    };

    // ---------- Kelas yang dipakai berulang ----------
    $card  = 'rounded-[15px] border border-[#F4E3E6] bg-white shadow-[0_5px_25px_rgba(117,0,15,.045)] md:rounded-[20px]';
    $sec   = "$card p-5 sm:p-7";
    $jdl   = 'mb-3.5 text-base font-extrabold text-[#75000F] md:mb-[18px] md:text-[19px]';
    $ico   = 'flex size-9 shrink-0 items-center justify-center rounded-[10px] bg-[#FFF0F2] text-[#75000F] md:size-[42px] md:rounded-xl [&_svg]:size-[18px] md:[&_svg]:size-5';
    $btn   = 'flex min-h-[46px] w-full items-center justify-center gap-2 rounded-xl bg-[#75000F] px-5 py-3 text-[13px] font-bold text-white transition-colors hover:bg-[#52000A] disabled:cursor-not-allowed disabled:bg-gray-200 disabled:text-gray-400';
    $kecil = 'flex items-center justify-center gap-2 rounded-xl bg-[#FFF0F2] px-2 py-3 text-xs font-semibold text-[#75000F]';

    // ---------- Data statis (idealnya dipindah ke controller / database) ----------
    $judulAgenda = $event->sectionLabel('agenda', 'Rundown Acara');
    $judulPembicara = $event->sectionLabel('speakers', 'Pembicara & Mentor');
    $judulPersiapan = $event->sectionLabel('requirements', 'Hal yang Perlu Disiapkan');

    $agenda = collect($event->agenda ?? [])->map(fn ($a) => [
        $a['waktu'] ?? $a['jam'] ?? '-',
        $a['judul'] ?? '',
        $a['deskripsi'] ?? $a['desc'] ?? '',
    ])->all();

    $pembicara = collect($event->speakers ?? [])->map(fn ($s) => [
        $s['nama'] ?? 'Pembicara',
        $s['foto'] ?? null,
        $s['jabatan'] ?? '',
        $s['bio'] ?? '',
        $s['peran'] ?? '',
    ])->all();
    $persiapan = collect($event->requirements ?? [])
        ->map(function ($item) {
            $nama = is_array($item) ? ($item['nama'] ?? '') : (string) $item;
            $ket = is_array($item) ? ($item['ket'] ?? '') : '';
            return $nama !== '' ? ['laptop', $nama, $ket] : null;
        })
        ->filter()
        ->values()
        ->all();

    $batasDaftarText = $event->registration_deadline
        ? $event->registration_deadline->translatedFormat('l, d F Y')
        : $event->start_at->translatedFormat('l, d F Y');

    $informasi = [
        ['calendar', 'Tanggal & Waktu', $event->start_at->translatedFormat('l, d F Y'), $event->start_at->format('H:i') . ' WIB'],
        ['clock', 'Batas Pendaftaran', $batasDaftarText, $event->isDeadlinePassed() ? 'Pendaftaran telah ditutup' : 'Daftar sebelum pukul 23:59 WIB'],
        ['pin', 'Lokasi Acara', $event->location_detail, $event->location_type === 'online' ? 'Acara Online' : 'Lokasi pertemuan'],
        ['ticket', 'Jenis Tiket', $gratis ? 'Tiket Gratis' : 'Tiket Berbayar', $gratis ? 'Gratis untuk peserta' : 'Rp ' . number_format((int) $event->price, 0, ',', '.')],
    ];

    // ---------- Ikon & komponen kecil ----------
    $paths = [
        'calendar' => 'M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z',
        'clock' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z',
        'pin' => 'M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1116 0zM14.5 10a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z',
        'ticket' => 'M4 5h16v4a3 3 0 000 6v4H4v-4a3 3 0 000-6V5zM13 5v3m0 3v2m0 3v3',
        'users' => 'M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2M13 7a4 4 0 11-8 0 4 4 0 018 0M22 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75',
        'check' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
        'back' => 'M10 19l-7-7m0 0l7-7m-7 7h18',
        'arrow' => 'M5 12h14m0 0l-6-6m6 6l-6 6',
        'laptop' => 'M5 4h14a1 1 0 011 1v12H4V5a1 1 0 011-1zM4 17l-2 4h20l-2-4',
        'mail' => 'M3 8l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z',
        'share' => 'M9 12l6-5M9 12l6 5M9 12a3 3 0 11-6 0 3 3 0 016 0M21 5a3 3 0 11-6 0 3 3 0 016 0M21 19a3 3 0 11-6 0 3 3 0 016 0',
        'link' => 'M10 13a4 4 0 005 0l4-4a4 4 0 00-6-6l-2 2M14 11a4 4 0 00-5 0l-4 4a4 4 0 006 6l2-2',
        'chat' => 'M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8zM8 12h.01M12 12h.01M16 12h.01',
    ];
    $icon = fn ($n, $c = 'h-5 w-5') => '<svg class="' . $c . '" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="' . ($paths[$n] ?? '') . '"/></svg>';

    $bar = fn ($kelas) => '<div class="h-2 overflow-hidden rounded-full ' . $kelas . '"><div class="h-full rounded-full bg-[#75000F]" style="width: ' . max(0, min(100, $persentase)) . '%"></div></div>';

    // Tombol daftar (dipakai di card mobile & desktop)
    $tombol = fn ($ikon = false) => match (true) {
        $isEnded => '<button type="button" disabled class="' . $btn . '">Event Berakhir</button>',
        $sudahDaftar => '<a href="' . route('tiket.saya') . '" class="' . $btn . '">' . ($ikon ? $icon('ticket', 'h-4 w-4') : '') . 'Lihat Tiket Saya</a>',
        $isDeadlinePassed => '<button type="button" disabled class="' . $btn . '">Pendaftaran Ditutup</button>',
        $isFull => '<a href="' . e($daftarUrl) . '" class="' . $btn . '">Daftar Waiting List ' . $icon('arrow', 'h-4 w-4') . '</a>',
        default => '<a href="' . e($daftarUrl) . '" class="' . $btn . '">Daftar Sekarang ' . $icon('arrow', 'h-4 w-4') . '</a>',
    };
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>{{ $event->title }} - FOMO</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#FFF5F5] font-['Plus_Jakarta_Sans'] text-[#4A0510] antialiased">

    @if ($isPeserta)
        @include('partials.navbar-peserta', ['menuAktif' => request()->query('sumber') === 'notifikasi' ? 'notifikasi' : 'jelajah'])
    @else
        @include('partials.navbar-guest')
    @endif

    <main class="mx-auto w-full max-w-[1500px] px-[15px] pb-8 pt-[82px] md:px-5 md:pb-16 lg:px-[6%] lg:pt-28">

        {{-- KEMBALI & SHARE --}}
        <div class="mb-5 flex items-center justify-between">
            <a href="{{ route('jelajah') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-[#75000F] hover:underline">
                {!! $icon('back', 'h-4 w-4') !!} Kembali ke Jelajah
            </a>
        </div>

        @if (session('error'))
            <div role="alert" class="mb-5 rounded-xl border border-[#F5CDD4] bg-[#FFF0F2] px-4 py-3 text-xs font-semibold text-[#B42335] md:text-sm">
                {{ session('error') }}
            </div>
        @endif
        @if (session('info'))
            <div role="status" class="mb-5 rounded-xl border border-[#EBC7D0] bg-white px-4 py-3 text-xs font-semibold text-[#75000F] md:text-sm">
                {{ session('info') }}
            </div>
        @endif

        <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-[minmax(0,1fr)_340px] xl:grid-cols-[minmax(0,1fr)_380px]">

            {{-- ================= KOLOM KIRI ================= --}}
            <div class="min-w-0 space-y-5">

                {{-- POSTER & INFO UTAMA --}}
                <section class="{{ $card }} overflow-hidden">
                    <div class="relative overflow-hidden bg-[#FBD5DD]">
                        <img src="{{ $gambarAcara ?: asset('images/logo-fomo.png') }}"
                             alt="{{ $event->title }}"
                             class="aspect-[16/9] w-full object-cover"
                             onerror="this.onerror=null;this.src='{{ asset('images/logo-fomo.png') }}';this.classList.remove('object-cover');this.classList.add('object-contain','p-8');">

                        @if ($isEnded)
                            <div class="absolute inset-0 z-10 flex items-center justify-center bg-black/45">
                                <span class="rounded-full bg-[#FFF7EC] px-5 py-2 text-xs font-bold text-[#4A0510] shadow-md sm:text-sm">
                                    Event Berakhir
                                </span>
                            </div>
                        @endif

                        <div class="absolute left-3 top-3 z-20 flex flex-wrap gap-2 sm:left-5 sm:top-5">
                            <span class="rounded-full bg-white/95 px-3 py-1.5 text-[10px] font-bold text-[#75000F] shadow-sm sm:text-xs">
                                {{ $event->categories->first()->name ?? 'Lainnya' }}
                            </span>
                            @if ($gratis)
                                <span class="rounded-full bg-[#75000F] px-3 py-1.5 text-[10px] font-bold text-white sm:text-xs">Gratis</span>
                            @endif
                        </div>
                    </div>

                    <div class="p-4 sm:p-7">
                        <p class="text-[10px] font-bold tracking-[.15em] text-[#9B2C4A]">FOMO EVENT</p>

                        <h1 class="mt-2 break-words text-[23px] font-extrabold leading-tight tracking-tight text-[#75000F] md:text-3xl xl:text-4xl">
                            {{ $event->title }}
                        </h1>

                        <div class="mt-5 flex items-center gap-3 border-b border-[#F3E2E6] pb-5">
                            @php
                                $orgName = $event->organizer?->organizerProfile?->organization_name ?? $event->organizer?->name ?? 'Organizer FOMO';
                                $orgInit = mb_strtoupper(mb_substr($orgName, 0, 2));
                            @endphp
                            <span class="relative flex size-11 shrink-0 items-center justify-center overflow-hidden rounded-full bg-gradient-to-br from-[#75000F] to-[#D45378] text-xs font-bold text-white">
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
                                <p class="text-sm font-bold">
                                    {{ $orgName }}
                                </p>
                            </div>
                        </div>

                        <div class="mt-5 grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                            @foreach ($informasi as [$ic, $label, $nilai, $sub])
                                <div class="flex min-w-0 items-start gap-3">
                                    <span class="{{ $ico }}">{!! $icon($ic) !!}</span>
                                    <div class="min-w-0">
                                        <p class="text-[11px] text-[#9B2C4A]">{{ $label }}</p>
                                        <p class="mt-1 break-words text-xs font-bold leading-relaxed">{{ $nilai }}</p>
                                        <p class="mt-0.5 text-[10px] text-[#9B2C4A]">{{ $sub }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </section>

                {{-- PENDAFTARAN (MOBILE) --}}
                <section class="{{ $card }} p-4 lg:hidden">
                    <div class="mb-4 flex items-center justify-between gap-3">
                        <div>
                            <p class="text-[11px] text-[#9B2C4A]">Harga Tiket</p>
                            <p class="mt-1 text-2xl font-extrabold text-[#75000F]">{{ $hargaTeks }}</p>
                        </div>
                        <span class="rounded-full bg-[#FFF0F2] px-3 py-2 text-[10px] font-semibold text-[#75000F]">
                            @if ($isEnded)
                                Event Berakhir
                            @elseif ($isDeadlinePassed)
                                Pendaftaran Ditutup
                            @elseif ($isFull)
                                Kuota Penuh
                            @else
                                Tersisa {{ $sisa_slot }} slot
                            @endif
                        </span>
                    </div>

                    <div class="mb-4">
                        <div class="mb-2 flex justify-between text-[10px] text-[#9B2C4A]">
                            <span>{{ $terdaftar }} peserta terdaftar</span>
                            <span>{{ $persentase }}% terisi</span>
                        </div>
                        {!! $bar('bg-[#FCE4E8]') !!}
                    </div>

                    {!! $tombol(true) !!}

                    <p class="mt-3 text-center text-[10px] leading-relaxed text-[#9B2C4A]">
                        @if ($sudahDaftar)
                            {{ $statusPendaftaran === 'waitinglist' ? 'Kamu sudah terdaftar di Waiting List acara ini.' : 'Kamu sudah terdaftar di acara ini.' }}
                        @else
                            {{ $bantuan }}
                        @endif
                    </p>
                </section>

                {{-- TENTANG --}}
                <section class="{{ $sec }}">
                    <h2 class="{{ $jdl }}">Tentang Acara</h2>
                    <p class="whitespace-pre-line break-words text-[13px] leading-[1.9] text-[#67434C] md:text-sm">{{ $event->description }}</p>
                </section>

                {{-- RUNDOWN (hanya tampil jika diisi penyelenggara) --}}
                @if (count($agenda) > 0)
                    <section class="{{ $sec }}">
                        <h2 class="{{ $jdl }}">{{ $judulAgenda }}</h2>
                        <div class="mt-6">
                            @foreach ($agenda as [$jam, $topik, $ket])
                                <div class="relative ml-[7px] border-l border-[#EBC7D0] pb-[25px] pl-[23px] before:absolute before:-left-1.5 before:top-[3px] before:size-[11px] before:rounded-full before:bg-[#75000F] before:shadow-[0_0_0_4px_#FFF0F2] last:border-l-transparent last:pb-0">
                                    <p class="text-[11px] font-bold tracking-wide text-[#9B2C4A]">{{ $jam }}</p>
                                    <h3 class="mt-1 text-sm font-bold text-[#4A0510]">{{ $topik }}</h3>
                                    @if ($ket !== '')
                                        <p class="mt-1.5 text-xs leading-relaxed text-[#9B2C4A]">{{ $ket }}</p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endif

                {{-- PEMBICARA / GUEST STAR (hanya tampil jika diisi penyelenggara) --}}
                @if (count($pembicara) > 0)
                    <section class="{{ $sec }}">
                        <h2 class="{{ $jdl }}">{{ $judulPembicara }}</h2>
                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                            @foreach ($pembicara as [$nama, $foto, $jabatan, $ket, $peranItem])
                                @php
                                    $fotoPembicara = \App\Models\Event::resolveSpeakerPhotoUrl($foto);
                                @endphp
                                <div class="flex items-center gap-4 rounded-2xl border border-[#F3DFE4] bg-[#FFF8F9] p-4 sm:flex-col sm:text-center">
                                    <img src="{{ $fotoPembicara ?: asset('images/logo-fomo.png') }}"
                                         alt="{{ $nama }}"
                                         class="size-16 shrink-0 rounded-full object-cover sm:size-20"
                                         onerror="this.onerror=null;this.src='{{ asset('images/logo-fomo.png') }}';this.classList.remove('object-cover');this.classList.add('object-contain','p-2');">
                                    <div class="min-w-0">
                                        @if ($peranItem !== '')
                                            <span class="mb-1 inline-block rounded-full bg-[#FFE4E6] px-2.5 py-0.5 text-[10px] font-bold text-[#75000F]">{{ $peranItem }}</span>
                                        @endif
                                        <h3 class="text-xs font-bold text-[#4A0510] sm:text-sm">{{ $nama }}</h3>
                                        @if ($jabatan !== '')
                                            <p class="mt-1 text-[11px] font-semibold text-[#9B2C4A]">{{ $jabatan }}</p>
                                        @endif
                                        @if ($ket !== '')
                                            <p class="mt-2 text-[11px] leading-relaxed text-[#9B2C4A]">{{ $ket }}</p>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endif

                {{-- PERSIAPAN (hanya tampil jika diisi penyelenggara) --}}
                @if (count($persiapan) > 0)
                    <section class="{{ $sec }}">
                        <h2 class="{{ $jdl }}">{{ $judulPersiapan }}</h2>
                        <div class="grid gap-3 sm:grid-cols-2">
                            @foreach ($persiapan as [$ic, $topik, $ket])
                                <div class="flex items-start gap-3 rounded-xl bg-[#FFF5F5] p-4">
                                    <span class="{{ $ico }}">{!! $icon($ic) !!}</span>
                                    <div>
                                        <h3 class="text-xs font-bold">{{ $topik }}</h3>
                                        @if ($ket !== '')
                                            <p class="mt-1.5 text-[11px] leading-relaxed text-[#9B2C4A]">{{ $ket }}</p>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endif

                {{-- PESERTA --}}
                <section class="{{ $sec }}">
                    <h2 class="{{ $jdl }}">Peserta yang Akan Hadir</h2>
                    <div class="flex items-center gap-3">
                        <span class="{{ $ico }}">{!! $icon('users') !!}</span>
                        <div>
                            <p class="text-sm font-bold text-[#75000F]">{{ $terdaftar }} peserta terdaftar</p>
                            <p class="mt-1 text-xs text-[#9B2C4A]">Temukan pengalaman dan relasi baru.</p>
                        </div>
                    </div>
                </section>
            </div>

            {{-- ================= SIDEBAR ================= --}}
            <aside class="min-w-0 space-y-5 lg:sticky lg:top-28">

                {{-- PENDAFTARAN (DESKTOP) --}}
                <section class="{{ $card }} p-6 max-lg:hidden">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-[#9B2C4A]">Harga Tiket</span>
                        <span class="rounded-full bg-[#FFF0F2] px-3 py-1.5 text-[10px] font-bold text-[#75000F]">{{ $gratis ? 'Gratis' : 'Reguler' }}</span>
                    </div>

                    <p class="mt-3 text-3xl font-extrabold tracking-tight text-[#75000F]">{{ $hargaTeks }}</p>
                    <p class="mt-2 text-xs text-[#9B2C4A]">
                        {{ $gratis ? 'Ikuti kegiatan tanpa biaya pendaftaran.' : 'Harga tiket kegiatan per peserta.' }}
                    </p>

                    <div class="my-5 border-t border-[#F2DEE3]"></div>

                    <div class="rounded-xl bg-[#FFF5F5] p-4">
                        <div class="flex items-center justify-between gap-2 text-xs font-bold text-[#75000F]">
                            <span class="flex items-center gap-2">{!! $icon('users', 'h-4 w-4') !!} Ketersediaan Tiket</span>
                            @if ($isFull && !$isEnded)
                                <span class="rounded-full bg-[#FFE4E6] px-2.5 py-0.5 text-[10px] font-bold text-[#B42335]">Kuota Penuh</span>
                            @endif
                        </div>
                        <p class="mt-3 text-xl font-extrabold text-[#75000F]">
                            @if ($isFull)
                                Kuota Penuh <span class="text-xs font-medium text-[#9B2C4A]">({{ $kuota }}/{{ $kuota }} terisi)</span>
                            @else
                                {{ $sisa_slot }} <span class="text-xs font-medium text-[#9B2C4A]">/ {{ $kuota }} slot</span>
                            @endif
                        </p>
                        {!! $bar('mt-3 bg-[#F3DCE1]') !!}
                        <div class="mt-2 flex justify-between gap-2 text-[10px] text-[#9B2C4A]">
                            <span>{{ $terdaftar }} terdaftar</span>
                            <span>{{ $isFull && $waitinglistCount > 0 ? $waitinglistCount . ' waiting list' : $persentase . '% terisi' }}</span>
                        </div>
                    </div>

                    <div class="mt-5">
                        @if ($sudahDaftar)
                            <div class="mb-3 flex items-center gap-2 rounded-xl bg-[#F1FBF4] p-3 text-xs font-semibold text-[#237744]">
                                {!! $icon('check', 'h-4 w-4') !!} {{ $statusPendaftaran === 'waitinglist' ? 'Kamu terdaftar di Waiting List' : 'Kamu sudah terdaftar' }}
                            </div>
                        @endif
                        {!! $tombol() !!}
                    </div>

                    <p class="mt-3 text-center text-[11px] leading-relaxed text-[#9B2C4A]">{{ $bantuan }}</p>
                </section>

                {{-- LOKASI --}}
                <section class="{{ $card }} p-5">
                    <h2 class="{{ $jdl }}">Lokasi Acara</h2>

                    <div class="flex min-h-32 flex-col items-center justify-center gap-3 rounded-xl bg-[#FFF0F2] p-4 text-center">
                        <span class="flex size-12 items-center justify-center rounded-full bg-white text-[#75000F] shadow-sm">{!! $icon('pin', 'h-6 w-6') !!}</span>
                        <p class="break-words text-xs font-semibold text-[#75000F]">{{ $event->location_detail }}</p>
                    </div>

                    <a href="{{ $mapsUrl }}" target="_blank" rel="noopener noreferrer"
                       class="mt-4 flex items-center justify-center gap-2 rounded-xl border border-[#E9C6CE] py-3 text-xs font-semibold text-[#75000F] transition hover:bg-[#FFF0F2]">
                        {!! $icon('pin', 'h-4 w-4') !!} Buka di Google Maps
                    </a>
                </section>

                {{-- BAGIKAN --}}
                <section class="{{ $card }} p-5">
                    <h2 class="{{ $jdl }}">Bagikan Acara</h2>
                    <p class="text-xs leading-relaxed text-[#9B2C4A]">Ajak temanmu dan nikmati pengalaman seru bersama!</p>

                    <div class="mt-4 grid grid-cols-2 gap-2">
                        <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" class="{{ $kecil }}">
                            {!! $icon('chat', 'h-4 w-4') !!} WhatsApp
                        </a>
                        <button type="button" id="salin" class="{{ $kecil }}">
                            {!! $icon('link', 'h-4 w-4') !!} <span id="salinTeks">Salin Tautan</span>
                        </button>
                    </div>
                </section>
            </aside>
        </div>
    </main>

    {{-- FOOTER --}}
    <footer class="bg-[#75000F] text-white">
        <div class="mx-auto flex w-full max-w-[1800px] flex-col gap-8 px-6 pt-10 md:flex-row md:justify-between md:px-[6%]">
            <div>
                <img src="{{ asset('images/logo-fomo.png') }}" alt="FOMO" class="h-7 w-auto brightness-0 invert">
                <p class="mt-3 text-xs text-[#FBD5DD]">Platform Event Komunitas</p>
            </div>

            <div class="flex flex-wrap gap-10 text-xs sm:gap-16">
                <div>
                    <p class="font-bold tracking-widest">NAVIGASI</p>
                    <ul class="mt-3 space-y-2 text-[#FBD5DD]">
                        <li><a href="{{ route('home') }}" class="hover:text-white">Beranda</a></li>
                        <li><a href="{{ route('jelajah') }}" class="hover:text-white">Jelajah Acara</a></li>
                        <li><a href="#" class="hover:text-white">Tentang Kami</a></li>
                    </ul>
                </div>
                <div>
                    <p class="font-bold tracking-widest">LEGAL</p>
                    <ul class="mt-3 space-y-2 text-[#FBD5DD]">
                        <li><a href="#" class="hover:text-white">Syarat &amp; Ketentuan</a></li>
                        <li><a href="#" class="hover:text-white">Kebijakan Privasi</a></li>
                    </ul>
                </div>
            </div>
        </div>

        <p class="mx-auto w-full max-w-[1800px] px-6 py-8 text-xs text-[#FBD5DD] md:px-[6%]">© {{ date('Y') }} FOMO. Hak cipta dilindungi.</p>
    </footer>

    <script>
        (() => {
            const url = @json($shareUrl), title = @json($event->title);

            const copy = async el => {
                const old = el.textContent;
                try { await navigator.clipboard.writeText(url); el.textContent = 'Tersalin!'; }
                catch { el.textContent = 'Gagal menyalin'; }
                setTimeout(() => el.textContent = old, 1500);
            };

            document.getElementById('salin').onclick = () => copy(document.getElementById('salinTeks'));

            document.getElementById('shareEvent')?.addEventListener('click', async () => {                try {
                    if (!navigator.share) throw 0;
                    await navigator.share({ title, url });
                } catch (e) {
                    if (e?.name !== 'AbortError') copy(document.getElementById('shareText'));
                }
            };
        })();
    </script>

</body>
</html>