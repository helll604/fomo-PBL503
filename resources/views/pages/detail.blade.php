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
    @include('partials.favicon')
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>{{ $event->title }} - FOMO</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="overflow-x-clip bg-[#FFF5F5] font-['Plus_Jakarta_Sans'] text-[#4A0510] antialiased">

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
                            @if ($event->visibility === 'privat')
                                <span class="rounded-full bg-[#4A0510]/90 px-3 py-1.5 text-[10px] font-bold text-white shadow-sm sm:text-xs">Event Privat · Khusus Undangan</span>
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
                                $orgProfile = $event->organizer?->organizerProfile;
                                $orgName = $orgProfile?->organization_name ?? $event->organizer?->name ?? 'Organizer FOMO';
                                $orgInit = mb_strtoupper(mb_substr($orgName, 0, 2));
                                $orgVerified = ($orgProfile?->verification_status ?? '') === 'terverifikasi';
                                $orgBio = trim((string) ($orgProfile?->bio ?? ''));
                                $orgIgRaw = trim((string) ($orgProfile?->instagram ?? ''));
                                $orgWebRaw = trim((string) ($orgProfile?->website ?? ''));
                                $orgIgUrl = $orgIgRaw !== ''
                                    ? (preg_match('/^https?:\/\//i', $orgIgRaw) ? $orgIgRaw : 'https://instagram.com/' . ltrim($orgIgRaw, '@/'))
                                    : null;
                                $orgWebUrl = $orgWebRaw !== ''
                                    ? (preg_match('/^https?:\/\//i', $orgWebRaw) ? $orgWebRaw : 'https://' . $orgWebRaw)
                                    : null;
                            @endphp
                            @if ($event->organizer)
                                <a href="{{ route('organizer.profile', ['id' => $event->organizer->id]) }}"
                                   title="Lihat profil {{ $orgName }}"
                                   class="relative flex size-11 shrink-0 items-center justify-center overflow-hidden rounded-full bg-gradient-to-br from-[#75000F] to-[#D45378] text-xs font-bold text-white transition hover:opacity-90">
                                    {{ $orgInit }}
                                    @if ($event->organizer?->avatar_url)
                                        <img src="{{ $event->organizer->avatar_url }}"
                                            alt="{{ $orgName }}"
                                            class="absolute inset-0 size-full object-cover"
                                            onerror="this.remove()">
                                    @endif
                                </a>
                            @else
                                <span class="relative flex size-11 shrink-0 items-center justify-center overflow-hidden rounded-full bg-gradient-to-br from-[#75000F] to-[#D45378] text-xs font-bold text-white">
                                    {{ $orgInit }}
                                </span>
                            @endif
                            <div class="min-w-0">
                                <p class="text-[10px] text-[#9B2C4A]">Diselenggarakan oleh</p>
                                <div class="flex flex-wrap items-center gap-1.5">
                                    @if ($event->organizer)
                                        <a href="{{ route('organizer.profile', ['id' => $event->organizer->id]) }}"
                                           class="truncate text-sm font-bold text-[#4A0510] transition hover:text-[#75000F] hover:underline">
                                            {{ $orgName }}
                                        </a>
                                    @else
                                        <p class="text-sm font-bold">{{ $orgName }}</p>
                                    @endif
                                    @if ($orgVerified)
                                        <span class="inline-flex items-center gap-1 rounded-full bg-[#E9F9EE] px-2 py-0.5 text-[10px] font-bold text-[#1E8A4C]">
                                            Terverifikasi
                                        </span>
                                    @endif
                                </div>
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
                        <button type="button" onclick="bukaModalShare()" class="{{ $kecil }}">
                            {!! $icon('share', 'h-4 w-4') !!} Lainnya
                        </button>
                    </div>
                </section>
    {{-- MODAL BAGIKAN ACARA --}}
    <div id="shareModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 px-4 backdrop-blur-sm transition-opacity">
        <!-- Kotak Modal -->
        <div class="w-full max-w-sm rounded-3xl bg-[#FFF8F8] p-6 shadow-2xl transition-transform scale-95" id="shareModalContent" style="max-height: 90vh; overflow-y: auto;">
            
            <!-- Header Modal -->
            <div class="mb-5 flex items-start justify-between">
                <div class="flex items-center gap-3">
                    <div class="flex size-10 items-center justify-center rounded-full bg-[#75000F]/10 text-[#75000F]">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/></svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-extrabold text-[#75000F]">Bagikan Acara</h3>
                        <p class="text-[11px] font-medium text-[#9B2C4A]">Pilih platform untuk membagikan acara ini</p>
                    </div>
                </div>
                <button onclick="tutupModalShare()" class="text-gray-400 hover:text-gray-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- Grid Media Sosial (PAKSA 3 KOLOM DENGAN INLINE CSS) -->
            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; text-align: center;">
                
                <!-- WhatsApp -->
                <a href="{{ $waUrl }}" target="_blank" style="text-decoration: none;">
                    <div style="display: flex; flex-direction: column; align-items: center; gap: 8px;">
                        <div style="display: flex; width: 56px; height: 56px; align-items: center; justify-content: center; border-radius: 50%; background-color: #E8F7EC;">
                            <svg style="width: 28px; height: 28px; color: #25D366;" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                        </div>
                        <span style="font-size: 11px; font-weight: bold; color: #4A0510;">WhatsApp</span>
                    </div>
                </a>

                <!-- Instagram -->
                <a href="https://www.instagram.com/" target="_blank" style="text-decoration: none;">
                    <div style="display: flex; flex-direction: column; align-items: center; gap: 8px;">
                        <div style="display: flex; width: 56px; height: 56px; align-items: center; justify-content: center; border-radius: 50%; background-color: #FCE8F0;">
                            <svg style="width: 28px; height: 28px; color: #E1306C;" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                        </div>
                        <span style="font-size: 11px; font-weight: bold; color: #4A0510;">Instagram</span>
                    </div>
                </a>

                <!-- Facebook -->
                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($shareUrl) }}" target="_blank" style="text-decoration: none;">
                    <div style="display: flex; flex-direction: column; align-items: center; gap: 8px;">
                        <div style="display: flex; width: 56px; height: 56px; align-items: center; justify-content: center; border-radius: 50%; background-color: #E7F0FF;">
                            <svg style="width: 28px; height: 28px; color: #1877F2;" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        </div>
                        <span style="font-size: 11px; font-weight: bold; color: #4A0510;">Facebook</span>
                    </div>
                </a>

                <!-- Telegram -->
                <a href="https://t.me/share/url?url={{ urlencode($shareUrl) }}&text={{ urlencode($event->title) }}" target="_blank" style="text-decoration: none;">
                    <div style="display: flex; flex-direction: column; align-items: center; gap: 8px;">
                        <div style="display: flex; width: 56px; height: 56px; align-items: center; justify-content: center; border-radius: 50%; background-color: #E5F3FA;">
                            <svg style="width: 28px; height: 28px; color: #229ED9;" fill="currentColor" viewBox="0 0 24 24"><path d="M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z"/></svg>
                        </div>
                        <span style="font-size: 11px; font-weight: bold; color: #4A0510;">Telegram</span>
                    </div>
                </a>

                <!-- X / Twitter -->
                <a href="https://twitter.com/intent/tweet?url={{ urlencode($shareUrl) }}&text={{ urlencode($event->title) }}" target="_blank" style="text-decoration: none;">
                    <div style="display: flex; flex-direction: column; align-items: center; gap: 8px;">
                        <div style="display: flex; width: 56px; height: 56px; align-items: center; justify-content: center; border-radius: 50%; background-color: #F2F2F2;">
                            <svg style="width: 24px; height: 24px; color: #000;" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                        </div>
                        <span style="font-size: 11px; font-weight: bold; color: #4A0510;">X</span>
                    </div>
                </a>

                <!-- Lainnya (Native Share API) -->
                <button onclick="shareNative()" style="background: none; border: none; padding: 0; cursor: pointer;">
                    <div style="display: flex; flex-direction: column; align-items: center; gap: 8px;">
                        <div style="display: flex; width: 56px; height: 56px; align-items: center; justify-content: center; border-radius: 50%; background-color: #F2E4E6;">
                            <svg style="width: 28px; height: 28px; color: #75000F;" fill="currentColor" viewBox="0 0 24 24"><path d="M6 10c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zm12 0c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zm-6 0c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2z"/></svg>
                        </div>
                        <span style="font-size: 11px; font-weight: bold; color: #4A0510;">Lainnya</span>
                    </div>
                </button>
            </div>

            <!-- Tombol Salin Tautan -->
            <div style="margin-top: 24px; border-top: 1px solid #F2DEE3; padding-top: 20px;">
                <button type="button" onclick="copyLink()" style="display: flex; width: 100%; align-items: center; justify-content: center; gap: 8px; border-radius: 12px; background-color: #FFF0F2; padding: 14px 0; font-size: 14px; font-weight: bold; color: #75000F; border: none; cursor: pointer; transition: background-color 0.2s;">
                    <svg style="width: 20px; height: 20px;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                    <span id="copyText">Salin Tautan</span>
                </button>
            </div>
        </div>
    </div>    
            </aside>
        </div>
    </main>

    {{-- FOOTER --}}
    @include('partials.footer-tamu')

        <script>
        // Data dari Laravel (Pastikan variabel $shareUrl dan $event->title ada di file Anda)
        const shareUrl = @json($shareUrl);
        const shareTitle = @json($event->title);

        // Elemen Modal
        const modal = document.getElementById('shareModal');
        const modalContent = document.getElementById('shareModalContent');

        // 1. Fungsi Buka Modal
        function bukaModalShare() {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            // Animasi scale up (membesar perlahan)
            setTimeout(() => {
                modalContent.classList.remove('scale-95');
                modalContent.classList.add('scale-100');
            }, 10);
        }

        // 2. Fungsi Tutup Modal
        function tutupModalShare() {
            modalContent.classList.remove('scale-100');
            modalContent.classList.add('scale-95');
            // Tunggu animasi selesai baru disembunyikan
            setTimeout(() => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }, 150);
        }

        // 3. Tutup modal jika area gelap di luar kotak diklik
        modal.addEventListener('click', (e) => {
            if (e.target === modal) tutupModalShare();
        });

                // 4. Fungsi Salin Tautan (Copy Link) - Versi Anti Gagal
        async function copyLink() {
            const btnText = document.getElementById('copyText');
            const originalText = 'Salin Tautan';
            
            const showFeedback = (text, isError = false) => {
                btnText.textContent = text;
                if (isError) btnText.classList.add('text-red-500');
                setTimeout(() => {
                    btnText.textContent = originalText;
                    btnText.classList.remove('text-red-500');
                }, 2000);
            };

            try {
                // 1. Coba cara modern (HTTPS)
                if (navigator.clipboard && window.isSecureContext) {
                    await navigator.clipboard.writeText(shareUrl);
                    showFeedback('✅ Tautan Tersalin!');
                } else {
                    // 2. Cara cadangan (HTTP / Browser jadul)
                    const textArea = document.createElement("textarea");
                    textArea.value = shareUrl;
                    textArea.style.position = "absolute";
                    textArea.style.left = "-999999px";
                    document.body.appendChild(textArea);
                    textArea.select();
                    document.execCommand('copy');
                    textArea.remove();
                    showFeedback('✅ Tautan Tersalin!');
                }
            } catch (err) {
                showFeedback('❌ Gagal menyalin', true);
            }
        }

        // 5. Fungsi Share Native (Menu Share Bawaan HP)
        async function shareNative() {
            if (navigator.share) {
                try {
                    await navigator.share({
                        title: shareTitle,
                        url: shareUrl
                    });
                    tutupModalShare(); // Tutup modal setelah berhasil share
                } catch (err) {
                    console.log('Batal membagikan');
                }
            } else {
                // Jika dibuka di PC/Laptop yang tidak support, otomatis salin link
                copyLink();
            }
        }
    </script>