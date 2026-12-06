@php
    $k = $kegiatan ?? [];
    $isModel = $k instanceof \App\Models\Event;

    $judul = $isModel ? $k->title : data_get($k, 'judul', 'Tanpa Judul');
    $deskripsi = $isModel ? $k->description : data_get($k, 'deskripsi', '-');
    $kategori = $isModel ? ($k->categories->first()->name ?? 'Lainnya') : data_get($k, 'kategori', 'Lainnya');
    $banner = $isModel ? $k->image : (data_get($k, 'gambar') ?? data_get($k, 'image'));
    $format = $isModel ? $k->location_type : data_get($k, 'format_kegiatan', 'offline');
    $visibilitas = $isModel ? $k->visibility : data_get($k, 'visibilitas', 'publik');
    $lokasi = $isModel ? $k->location_detail : data_get($k, 'lokasi', '-');
    $tanggal = $isModel && $k->start_at ? $k->start_at->translatedFormat('l, d F Y') : data_get($k, 'tanggal', '-');
    $jam = $isModel && $k->start_at ? $k->start_at->format('H:i') : data_get($k, 'jam', '-');
    $waktuSelesai = $isModel && $k->end_at ? $k->end_at->format('H:i') : data_get($k, 'waktu_selesai', '');

    $biaya = $isModel ? $k->ticket_type : data_get($k, 'biaya', 'gratis');
    $harga = (int) ($isModel ? $k->price : data_get($k, 'harga', 0));

    $hargaTeks = $biaya === 'gratis'
        ? 'Gratis'
        : 'Rp ' . number_format($harga, 0, ',', '.');

    $kuota = (int) ($isModel ? $k->quota : data_get($k, 'kuota', 0));
    $terdaftar = (int) ($isModel ? $k->confirmedRegistrationsCount() : data_get($k, 'terdaftar', 0));
    $sisaSlot = max(0, $kuota - $terdaftar);

    $persentase = $kuota > 0
        ? min(100, round(($terdaftar / $kuota) * 100))
        : 0;

    $penyelenggara = $isModel
        ? ($k->organizer?->organizerProfile?->organization_name ?? $k->organizer?->name ?? 'Penyelenggara FOMO')
        : data_get($k, 'penyelenggara', 'Penyelenggara FOMO');
    $whatsapp = $isModel ? ($k->organizer?->organizerProfile?->whatsapp ?? '') : data_get($k, 'whatsapp', '');
    $sosmed = $isModel ? ($k->organizer?->organizerProfile?->instagram ?? '') : data_get($k, 'sosmed', '');

    $agenda = $agenda ?? data_get($k, 'agenda', []);
    $pembicara = $pembicara ?? data_get($k, 'pembicara', data_get($k, 'speakers', []));
    $perlengkapan = collect(data_get($k, 'perlengkapan', data_get($k, 'requirements', [])))
        ->map(fn ($r) => is_array($r) ? ['nama' => $r['nama'] ?? '-', 'ket' => $r['ket'] ?? ''] : ['nama' => (string) $r, 'ket' => ''])
        ->all();

    $slug = data_get($k, 'slug', data_get($k, 'share_slug', ''));

    $bannerUrl = ($isModel ? $k->gambar_url : \App\Models\Event::resolveImageUrl($banner))
        ?: asset('images/logo-fomo.png');

    $mapsUrl = 'https://www.google.com/maps/search/?api=1&query='
        . urlencode($lokasi);

    $status = $isModel ? ($k->isEnded() ? 'selesai' : 'aktif') : data_get($k, 'status', 'aktif');

    $tanggalPenutupan = $isModel
        ? ($k->registration_deadline?->translatedFormat('l, d F Y') ?? '-')
        : data_get($k, 'tutup', '-');

    $ikon = [
        'panah' => 'M15 18l-6-6 6-6',
        'kalender' => 'M8 2v4m8-4v4M3 10h18M5 4h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V6a2 2 0 012-2z',
        'jam' => 'M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z',
        'lokasi' => 'M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1116 0z M12 10a2 2 0 100-4 2 2 0 000 4z',
        'orang' => 'M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m16 0v-2a4 4 0 00-3-3.87M10 11a4 4 0 100-8 4 4 0 000 8zm7-7.87a4 4 0 010 7.75',
        'tiket' => 'M2 9a2 2 0 010-4h20a2 2 0 010 4v6a2 2 0 010 4H2a2 2 0 010-4V9zm13-4v14',
        'panah-kanan' => 'M5 12h14m-7-7l7 7-7 7',
        'cek' => 'M5 13l4 4L19 7',
        'jamur' => 'M12 2v20m-7-7l7 7 7-7',
    ];

    $svg = function ($nama, $kelas = 'h-4 w-4') use ($ikon) {
        if (!isset($ikon[$nama])) {
            return '';
        }

        return '<svg class="' . $kelas . '" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="' . $ikon[$nama] . '"/></svg>';
    };
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $judul }} - Detail Kegiatan | FOMO</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#FFF5F5] font-['Plus_Jakarta_Sans'] text-[#3B0A12] antialiased">

    {{-- NAVBAR PENYELENGGARA --}}
    @include('penyelenggara.navbar-penyelenggara', [
        'menuAktif' => 'kegiatan'
    ])

    <main class="mx-auto w-full max-w-[1280px] px-4 pb-10 pt-5 sm:px-6 sm:pb-14 sm:pt-8 lg:px-12">
        <a href="{{ route('penyelenggara.kegiatan') }}"
           class="inline-flex items-center gap-2 text-xs font-semibold text-[#75000F] transition hover:underline">

            <svg class="h-4 w-4" fill="none" stroke="currentColor"
                 stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M15 18l-6-6 6-6"/>
            </svg>
            Kembali ke Kegiatan Saya
        </a>

        {{-- JUDUL HALAMAN --}}
        <div class="mt-6 flex flex-wrap items-start justify-between gap-4">

            <div>
                <div class="flex flex-wrap items-center gap-2">

                    <span class="rounded-full bg-[#FBD5DD] px-3 py-1 text-[10px] font-bold text-[#75000F]">
                        {{ $kategori }}
                    </span>

                    <span class="rounded-full px-3 py-1 text-[10px] font-bold
                        {{ $status === 'aktif'
                            ? 'bg-green-100 text-green-700'
                            : 'bg-gray-100 text-gray-600' }}">
                        {{ ucfirst($status) }}
                    </span>

                    <span class="rounded-full bg-white px-3 py-1 text-[10px] font-semibold text-[#75000F]">
                        {{ $visibilitas === 'publik' ? 'Publik' : 'Privat / Link' }}
                    </span>

                </div>

                <h1 class="mt-3 text-2xl font-extrabold leading-tight tracking-tight text-[#75000F] sm:text-3xl">
                    {{ $judul }}
                </h1>

                <p class="mt-2 text-xs text-[#9B2C4A]">
                    Pratinjau detail kegiatan yang telah dipublikasikan.
                </p>
            </div>

            <a href="{{ route('penyelenggara.kegiatan') }}"
               class="inline-flex items-center gap-2 rounded-full border border-[#75000F]/20 bg-white px-5 py-2.5 text-xs font-bold text-[#75000F] transition hover:bg-[#FFF0F1]">
                Kegiatan Saya
                {!! $svg('panah-kanan', 'h-3.5 w-3.5') !!}
            </a>

        </div>

        {{-- BANNER KEGIATAN --}}
        <section class="relative mt-7 overflow-hidden rounded-3xl bg-[#FBD5DD] shadow-sm">

            <img
                src="{{ $bannerUrl }}"
                alt="{{ $judul }}"
                class="h-64 w-full object-cover sm:h-[360px] lg:h-[420px]"
                onerror="this.onerror=null;this.src='{{ asset('images/logo-fomo.png') }}';"
            >

            <div class="absolute inset-0 bg-gradient-to-t from-[#4A0510]/75 via-transparent to-transparent"></div>

            <div class="absolute bottom-5 left-5 right-5 sm:bottom-8 sm:left-8">

                <span class="inline-flex rounded-full bg-white/95 px-3 py-1.5 text-[10px] font-bold text-[#75000F]">
                    {{ $format === 'online' ? 'Online Event' : 'Offline Event' }}
                </span>

                <h2 class="mt-3 max-w-3xl text-xl font-extrabold leading-tight text-white sm:text-3xl">
                    {{ $judul }}
                </h2>

                <p class="mt-2 text-xs font-medium text-white/90">
                    Diselenggarakan oleh {{ $penyelenggara }}
                </p>

            </div>
        </section>

        {{-- INFORMASI UTAMA --}}
        <section class="mt-6 grid gap-4 md:grid-cols-3">

            {{-- TANGGAL --}}
            <div class="flex items-start gap-3 rounded-2xl border border-[#FBD5DD] bg-white p-5">

                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#FFE1E4] text-[#75000F]">
                    {!! $svg('kalender', 'h-5 w-5') !!}
                </div>

                <div class="min-w-0">
                    <p class="text-[10px] font-semibold text-[#9B2C4A]">
                        Tanggal Kegiatan
                    </p>

                    <p class="mt-1 text-sm font-bold text-[#4A0510]">
                        {{ $tanggal }}
                    </p>
                </div>

            </div>

            {{-- WAKTU --}}
            <div class="flex items-start gap-3 rounded-2xl border border-[#FBD5DD] bg-white p-5">

                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#FFE1E4] text-[#75000F]">
                    {!! $svg('jam', 'h-5 w-5') !!}
                </div>

                <div class="min-w-0">
                    <p class="text-[10px] font-semibold text-[#9B2C4A]">
                        Waktu Kegiatan
                    </p>

                    <p class="mt-1 text-sm font-bold text-[#4A0510]">
                        {{ $jam }}
                        @if($waktuSelesai)
                            – {{ $waktuSelesai }} WIB
                        @endif
                    </p>
                </div>

            </div>

            {{-- LOKASI --}}
            <div class="flex items-start gap-3 rounded-2xl border border-[#FBD5DD] bg-white p-5">

                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#FFE1E4] text-[#75000F]">
                    {!! $svg('lokasi', 'h-5 w-5') !!}
                </div>

                <div class="min-w-0">
                    <p class="text-[10px] font-semibold text-[#9B2C4A]">
                        {{ $format === 'online' ? 'Tautan Acara' : 'Lokasi Kegiatan' }}
                    </p>

                    <p class="mt-1 break-words text-sm font-bold text-[#4A0510]">
                        {{ $lokasi }}
                    </p>
                </div>

            </div>

        </section>

        {{-- KONTEN DETAIL --}}
        <div class="mt-7 grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_350px]">

            {{-- KOLOM KIRI --}}
            <div class="space-y-6">

                {{-- TENTANG ACARA --}}
                <section class="rounded-2xl border border-[#FBD5DD] bg-white p-5 sm:p-7">

                    <h2 class="flex items-center gap-2 text-base font-extrabold text-[#75000F]">
                        Tentang Kegiatan
                    </h2>

                    <div class="mt-4 whitespace-pre-line text-sm leading-7 text-[#720011]/80">
                        {{ $deskripsi }}
                    </div>

                </section>

                {{-- RUNDOWN AGENDA --}}
                @if (count($agenda) > 0)
                <section class="rounded-2xl border border-[#FBD5DD] bg-white p-5 sm:p-7">

                    <h2 class="text-base font-extrabold text-[#75000F]">
                        {{ $k instanceof \App\Models\Event ? $k->sectionLabel('agenda', 'Rundown Agenda Acara') : 'Rundown Agenda Acara' }}
                    </h2>
                    <p class="mt-1 text-xs text-[#9B2C4A]">
                        Susunan kegiatan selama acara berlangsung.
                    </p>
                    <div class="mt-5 space-y-3">

                        @forelse($agenda as $index => $item)

                            <div class="flex flex-col gap-3 rounded-xl bg-[#FFF0F1] p-4 sm:flex-row">

                                <div class="shrink-0 sm:w-36">

                                    <span class="inline-flex rounded-lg bg-white px-3 py-2 text-xs font-bold text-[#75000F]">
                                        {{ $item['jam'] ?? $item['waktu'] ?? '-' }}
                                    </span>

                                </div>

                                <div class="min-w-0">

                                    <p class="text-sm font-bold text-[#4A0510]">
                                        {{ $item['judul'] ?? 'Agenda ' . ($index + 1) }}
                                    </p>

                                    <p class="mt-1 text-xs leading-relaxed text-[#9B2C4A]">
                                        {{ $item['desc'] ?? $item['deskripsi'] ?? '' }}
                                    </p>

                                </div>

                            </div>

                        @empty

                            <div class="rounded-xl bg-[#FFF0F1] p-5 text-center text-xs text-[#9B2C4A]">
                                Belum ada rundown agenda yang ditambahkan.
                            </div>

                        @endforelse

                    </div>

                </section>
                @endif

                {{-- PEMBICARA --}}
                @if (count($pembicara) > 0)
                <section class="rounded-2xl border border-[#FBD5DD] bg-white p-5 sm:p-7">

                    <h2 class="text-base font-extrabold text-[#75000F]">
                        {{ $k instanceof \App\Models\Event ? $k->sectionLabel('speakers', 'Pembicara & Mentor') : 'Pembicara & Mentor' }}
                    </h2>

                    <p class="mt-1 text-xs text-[#9B2C4A]">
                        Orang-orang yang akan berbagi ilmu dalam kegiatan ini.
                    </p>

                    <div class="mt-5 grid gap-4 sm:grid-cols-2">

                        @forelse($pembicara as $item)

                            <div class="flex items-start gap-3 rounded-xl bg-[#FFF0F1] p-4">

                                @if(!empty($item['foto']))

                                    <img
                                        src="{{ \App\Models\Event::resolveSpeakerPhotoUrl($item['foto']) ?: asset('images/logo-fomo.png') }}"
                                        alt="{{ $item['nama'] ?? 'Pembicara' }}"
                                        class="h-14 w-14 shrink-0 rounded-full bg-[#FBD5DD] object-cover"
                                        onerror="this.onerror=null;this.src='{{ asset('images/logo-fomo.png') }}';this.classList.remove('object-cover');this.classList.add('object-contain','p-2');"
                                    >

                                @else

                                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-[#FBD5DD] text-lg font-bold text-[#75000F]">
                                        {{ strtoupper(substr($item['nama'] ?? 'P', 0, 1)) }}
                                    </div>

                                @endif

                                <div class="min-w-0">

                                    <p class="text-sm font-bold text-[#4A0510]">
                                        {{ $item['nama'] ?? '-' }}
                                    </p>

                                    <p class="mt-1 text-[11px] font-semibold text-[#75000F]">
                                        {{ $item['peran'] ?? $item['jabatan'] ?? '' }}
                                    </p>

                                    <p class="mt-2 text-[11px] leading-relaxed text-[#9B2C4A]">
                                        {{ $item['desc'] ?? $item['bio'] ?? '' }}
                                    </p>

                                </div>

                            </div>

                        @empty

                            <div class="rounded-xl bg-[#FFF0F1] p-5 text-center text-xs text-[#9B2C4A] sm:col-span-2">
                                Belum ada pembicara yang ditambahkan.
                            </div>

                        @endforelse

                    </div>

                </section>
                @endif

                {{-- PERLENGKAPAN --}}
                @if (count($perlengkapan) > 0)
                <section class="rounded-2xl border border-[#FBD5DD] bg-white p-5 sm:p-7">

                    <h2 class="text-base font-extrabold text-[#75000F]">
                        {{ $k instanceof \App\Models\Event ? $k->sectionLabel('requirements', 'Hal yang Perlu Disiapkan') : 'Perlengkapan & Persiapan' }}
                    </h2>

                    <p class="mt-1 text-xs text-[#9B2C4A]">
                        Hal-hal yang perlu dipersiapkan peserta sebelum mengikuti kegiatan.
                    </p>

                    <div class="mt-5 space-y-3">

                        @forelse($perlengkapan as $item)

                            <div class="flex items-start gap-3 rounded-xl bg-[#FFF0F1] p-4">

                                <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#FBD5DD] text-[#75000F]">
                                    {!! $svg('cek', 'h-3.5 w-3.5') !!}
                                </span>

                                <div>
                                    <p class="text-xs font-bold text-[#4A0510]">
                                        {{ $item['nama'] ?? '-' }}
                                    </p>

                                    <p class="mt-1 text-[11px] leading-relaxed text-[#9B2C4A]">
                                        {{ $item['ket'] ?? '' }}
                                    </p>
                                </div>

                            </div>

                        @empty

                            <div class="rounded-xl bg-[#FFF0F1] p-5 text-center text-xs text-[#9B2C4A]">
                                Tidak ada perlengkapan khusus yang ditambahkan.
                            </div>

                        @endforelse

                    </div>

                </section>
                @endif

            </div>

            {{-- KOLOM KANAN --}}
            <aside class="space-y-5 lg:sticky lg:top-6">

                {{-- TIKET DAN KUOTA --}}
                <section class="overflow-hidden rounded-2xl border border-[#FBD5DD] bg-white shadow-sm">

                    <div class="bg-[#75000F] p-5 text-white">

                        <p class="text-[10px] font-semibold text-white/75">
                            Harga Tiket
                        </p>

                        <p class="mt-1 text-2xl font-extrabold">
                            {{ $hargaTeks }}
                        </p>

                        <p class="mt-1 text-[10px] text-white/70">
                            {{ $biaya === 'gratis' ? 'Tidak dipungut biaya pendaftaran' : 'Harga per tiket' }}
                        </p>

                    </div>

                    <div class="space-y-5 p-5">

                        <div>
                            <div class="flex items-center justify-between gap-3">

                                <p class="text-xs font-bold text-[#4A0510]">
                                    Kuota Peserta
                                </p>

                                <p class="text-xs font-extrabold text-[#75000F]">
                                    {{ $terdaftar }} / {{ $kuota }}
                                </p>

                            </div>

                            <div class="mt-3 h-2 overflow-hidden rounded-full bg-[#FFE1E4]">
                                <div
                                    class="h-full rounded-full bg-[#75000F] transition-all"
                                    style="width: {{ $persentase }}%">
                                </div>
                            </div>

                            <div class="mt-2 flex justify-between text-[10px] text-[#9B2C4A]">
                                <span>{{ $persentase }}% terisi</span>
                                <span>{{ $sisaSlot }} slot tersisa</span>
                            </div>
                        </div>

                        <div class="space-y-3 border-t border-[#FBD5DD] pt-4">

                            <div class="flex items-center justify-between text-xs">
                                <span class="text-[#9B2C4A]">Format kegiatan</span>
                                <span class="font-bold text-[#4A0510]">
                                    {{ ucfirst($format) }}
                                </span>
                            </div>

                            <div class="flex items-center justify-between text-xs">
                                <span class="text-[#9B2C4A]">Visibilitas</span>
                                <span class="font-bold text-[#4A0510]">
                                    {{ $visibilitas === 'publik' ? 'Publik' : 'Privat' }}
                                </span>
                            </div>

                            <div class="flex items-center justify-between text-xs">
                                <span class="text-[#9B2C4A]">Pendaftaran ditutup</span>
                                <span class="font-bold text-[#4A0510]">
                                    {{ $tanggalPenutupan }}
                                </span>
                            </div>

                        </div>

                    </div>

                </section>

                {{-- LOKASI --}}
                <section class="rounded-2xl border border-[#FBD5DD] bg-white p-5">

                    <h2 class="text-sm font-extrabold text-[#75000F]">
                        {{ $format === 'online' ? 'Tautan Acara' : 'Lokasi Kegiatan' }}
                    </h2>

                    <div class="mt-4 flex h-32 items-center justify-center rounded-xl bg-[#FFF0F1] p-4 text-center">

                        <div>
                            <div class="mx-auto flex h-10 w-10 items-center justify-center rounded-full bg-[#FBD5DD] text-[#75000F]">
                                {!! $svg('lokasi', 'h-5 w-5') !!}
                            </div>

                            <p class="mt-3 break-all text-xs font-bold text-[#75000F]">
                                {{ $lokasi }}
                            </p>
                        </div>

                    </div>

                    @if($format === 'offline')

                        <a href="{{ $mapsUrl }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="mt-4 flex w-full items-center justify-center gap-2 rounded-xl border border-[#FBD5DD] py-3 text-xs font-bold text-[#75000F] transition hover:bg-[#FFF0F1]">
                            Buka Google Maps
                            {!! $svg('panah-kanan', 'h-3.5 w-3.5') !!}
                        </a>

                    @else

                        <a href="{{ $lokasi }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="mt-4 flex w-full items-center justify-center gap-2 rounded-xl bg-[#75000F] py-3 text-xs font-bold text-white transition hover:bg-[#5A000B]">
                            Buka Tautan Acara
                            {!! $svg('panah-kanan', 'h-3.5 w-3.5') !!}
                        </a>

                    @endif

                </section>

                {{-- KONTAK PENYELENGGARA --}}
                <section class="rounded-2xl border border-[#FBD5DD] bg-white p-5">

                    <h2 class="text-sm font-extrabold text-[#75000F]">
                        Penyelenggara
                    </h2>

                    <p class="mt-3 text-sm font-bold text-[#4A0510]">
                        {{ $penyelenggara }}
                    </p>

                    <p class="mt-1 text-[11px] text-[#9B2C4A]">
                        Penyelenggara kegiatan FOMO
                    </p>

                    @if($whatsapp)
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $whatsapp) }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="mt-4 flex w-full items-center justify-center gap-2 rounded-xl bg-[#FFF0F1] py-3 text-xs font-bold text-[#75000F] transition hover:bg-[#FFE1E4]">
                            Hubungi WhatsApp
                        </a>
                    @endif

                    @if($sosmed)
                        <p class="mt-3 break-all text-center text-[11px] text-[#9B2C4A]">
                            {{ $sosmed }}
                        </p>
                    @endif

                </section>

                {{-- AKSI PENYELENGGARA --}}
                <a href="{{ route('penyelenggara.kegiatan') }}"
                   class="flex w-full items-center justify-center gap-2 rounded-xl bg-[#75000F] py-3.5 text-xs font-bold text-white shadow-sm transition hover:bg-[#5A000B]">
                    {!! $svg('panah', 'h-4 w-4 rotate-180') !!}
                    Kembali ke Kegiatan Saya
                </a>

            </aside>

        </div>

    </main>

    {{-- FOOTER --}}
    @include('penyelenggara.partials.footer-penyelenggara')

</body>
</html>
