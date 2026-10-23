@php
    // ===== DATA DUMMY TIKET (nanti diganti data pendaftaran dari database) =====
    $daftarTiket = [
        'FOMO-7K3QX9' => [
            'kode' => 'FOMO-7K3QX9',
            'kategori' => 'Desain & Kopi',
            'penyelenggara' => 'Kroma Creative Circle',
            'judul' => 'Meetup Komunitas Kreatif: Sesi Kolaborasi & Portofolio Review',
            'gambar' => 'images/events/meetup-komunitas-kreatif.png',
            'tanggal' => 'Sabtu, 4 Oktober 2025',
            'jam' => '15:00 - 18:30 WIB',
            'venue' => 'Kroma Creative Hub',
            'alamat' => 'Panglima Polim, Jakarta Selatan (Lantai 2 - Amphitheater Room)',
            'alamat_navigasi' => 'Panglima Polim V No. 25, Melawai, Kebayoran Baru',
            'link_maps' => 'https://maps.google.com/?q=Kroma+Creative+Hub',
            'jenis' => '1x Tiket Reguler',
            'harga' => 'Rp 50.000 · Lunas (QRIS)',
            'fasilitas' => ['Workshop Akses', 'Sesi Networking', 'Welcome Drink'],
            'link_bantuan' => 'https://wa.me/6281234567890',
        ],
        'FOMO-8B2NL4' => [
            'kode' => 'FOMO-8B2NL4',
            'kategori' => 'Live Session',
            'penyelenggara' => 'Kroma Cafe Space',
            'judul' => 'Malam Musik Komunitas: Intimate Acoustic Session',
            'gambar' => 'images/events/malam-musik-komunitas.png',
            'tanggal' => 'Jumat, 10 Oktober 2025',
            'jam' => '19:30 - 22:00 WIB',
            'venue' => 'Kroma Cafe Space',
            'alamat' => 'Kebayoran Baru, Jakarta Selatan (Stage Utama)',
            'alamat_navigasi' => 'Jl. Kebayoran Baru No. 8, Jakarta Selatan',
            'link_maps' => 'https://maps.google.com/?q=Kroma+Cafe+Space',
            'jenis' => '1x Tiket Masuk',
            'harga' => 'Rp 50.000 · Lunas (QRIS)',
            'fasilitas' => ['Live Music', 'Welcome Drink'],
            'link_bantuan' => 'https://wa.me/6281234567890',
        ],
        'FOMO-3C9PD2' => [
            'kode' => 'FOMO-3C9PD2',
            'kategori' => 'Kuliner & Budaya',
            'penyelenggara' => 'Komunitas Kuliner Nusantara',
            'judul' => 'Festival Kuliner & Budaya Lokal',
            'gambar' => 'images/events/festival-kuliner.png',
            'tanggal' => 'Sabtu, 20 September 2025',
            'jam' => '11:00 - 20:00 WIB',
            'venue' => 'Lapangan Merdeka',
            'alamat' => 'Jakarta Pusat (Area Panggung Utama)',
            'alamat_navigasi' => 'Lapangan Merdeka, Gambir, Jakarta Pusat',
            'link_maps' => 'https://maps.google.com/?q=Lapangan+Merdeka',
            'jenis' => '1x Tiket Reguler',
            'harga' => 'Rp 25.000 · Lunas (QRIS)',
            'fasilitas' => ['Akses Festival', 'Voucher Kuliner'],
            'link_bantuan' => 'https://wa.me/6281234567890',
        ],
        'FOMO-5H1WQ8' => [
            'kode' => 'FOMO-5H1WQ8',
            'kategori' => 'Bisnis & Karier',
            'penyelenggara' => 'Hub UMKM Digital',
            'judul' => 'Workshop UMKM Digital: Strategi Pemasaran',
            'gambar' => 'images/events/workshop-umkm-digital.png',
            'tanggal' => 'Minggu, 14 September 2025',
            'jam' => '09:30 - 15:00 WIB',
            'venue' => 'Co-Working Space Hub',
            'alamat' => 'Jakarta Selatan (Ruang Workshop A)',
            'alamat_navigasi' => 'Jl. Gatot Subroto No. 12, Jakarta Selatan',
            'link_maps' => 'https://maps.google.com/?q=Co-Working+Space+Hub',
            'jenis' => '1x Tiket Reguler',
            'harga' => 'Rp 75.000 · Lunas (QRIS)',
            'fasilitas' => ['Materi Workshop', 'Sertifikat', 'Coffee Break'],
            'link_bantuan' => 'https://wa.me/6281234567890',
        ],
    ];

    // Pilih tiket dari ?kode=... (kalau kosong, tampilkan tiket pertama)
    $kodeDipilih = strtoupper(request('kode', ''));

    abort_if(request()->filled('kode') && ! isset($daftarTiket[$kodeDipilih]), 404);

    $tiket = $daftarTiket[$kodeDipilih] ?? reset($daftarTiket);

    // Data pemegang tiket dari session login
    $user = session('user');
    $tiket['pemegang'] = data_get($user, 'nama') ?? 'Peserta FOMO';
    $tiket['email'] = data_get($user, 'email') ?? '-';

    // Tampilan kode: "FOMO-7K3QX9" → "FOMO - 7K3QX9" (yang disalin tetap tanpa spasi)
    $kodeTampil = str_replace('FOMO-', 'FOMO - ', $tiket['kode']);
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Tiket - FOMO</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-[#FFE9EB] font-['Plus_Jakarta_Sans'] text-[#4A0510] antialiased">

    {{-- NAVBAR --}}
    <header class="bg-[#FFF0F1]">
        @include('partials.navbar-peserta', ['active' => 'tiket'])
    </header>

    {{-- KONTEN --}}
    <main class="flex-1 px-4 pb-16 pt-10">
        <div class="mx-auto w-full max-w-[992px]">

            {{-- Kembali + judul --}}
            <a href="{{ route('tiket.saya') }}"
               class="inline-flex items-center gap-2 text-[13px] font-semibold text-[#75000F] transition hover:underline">
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Kembali
            </a>

            <h1 class="mt-6 text-[32px] font-extrabold leading-tight tracking-tight text-[#75000F]">Detail Tiket</h1>
            <p class="mt-1.5 text-[13px] text-[#9B2C4A]">
                Tunjukkan kode registrasi unik ini kepada panitia saat check-in di pintu masuk acara.
            </p>

            {{-- ===== KARTU TIKET (boarding pass) ===== --}}
            <section class="relative mt-8 overflow-hidden rounded-[28px] bg-white shadow-[0_16px_40px_-8px_rgba(112,2,15,0.08)]">

                {{-- Aksen gradasi atas --}}
                <div class="h-2 bg-gradient-to-r from-[#75000F] via-[#A43B60] to-[#F47CA0]"></div>

                <div class="grid grid-cols-1 lg:grid-cols-[650px_minmax(0,1fr)]">

                    {{-- ===== KOLOM KIRI ===== --}}
                    <div class="min-w-0 p-6 sm:p-10">

                        {{-- Gambar event --}}
                        <div class="relative overflow-hidden rounded-2xl bg-[#FBD5DD]">
                            <img src="{{ asset($tiket['gambar']) }}"
                                 alt="{{ $tiket['judul'] }}"
                                 class="h-[200px] w-full object-cover sm:h-[256px]"
                                 onerror="this.onerror=null;this.src='{{ asset('images/logo-fomo.png') }}';">

                            <div class="absolute inset-0 bg-gradient-to-t from-[#4A0510]/70 via-transparent to-transparent"></div>

                            <span class="absolute left-3 top-3 inline-flex items-center gap-1.5 rounded-full bg-[#FFF8F7] px-3 py-1.5 text-[11px] font-semibold text-[#75000F]">
                                <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3a9 9 0 100 18c1.1 0 1.5-.8 1.2-1.6-.4-1 .2-2.1 1.3-2.1H17a4 4 0 004-4c0-5-4-10.3-9-10.3z"/>
                                    <circle cx="8" cy="11" r="1"/><circle cx="12" cy="8" r="1"/><circle cx="16" cy="11" r="1"/>
                                </svg>
                                {{ $tiket['kategori'] }}
                            </span>

                            <div class="absolute bottom-3 left-3 flex items-center gap-2 text-xs text-white">
                                <span class="flex h-7 w-7 items-center justify-center rounded-full bg-white/25 text-[10px] font-bold backdrop-blur">
                                    {{ collect(explode(' ', $tiket['penyelenggara']))->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->take(2)->implode('') }}
                                </span>
                                <span>Diselenggarakan oleh <strong class="font-bold">{{ $tiket['penyelenggara'] }}</strong></span>
                            </div>
                        </div>

                        {{-- Judul event --}}
                        <h2 class="mt-6 text-2xl font-extrabold leading-tight tracking-tight text-[#75000F] sm:text-[26px]">
                            {{ $tiket['judul'] }}
                        </h2>

                        {{-- Event details grid (2 x 2) --}}
                        <dl class="mt-6 grid grid-cols-1 gap-x-6 gap-y-5 rounded-2xl bg-[#FFF0F1] p-5 sm:grid-cols-2">

                            {{-- Tanggal & waktu --}}
                            <div class="flex min-w-0 items-start gap-3">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#FFE4E6] text-[#75000F]">
                                    <svg class="h-[18px] w-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z"/>
                                    </svg>
                                </span>
                                <div class="min-w-0">
                                    <dt class="text-[10px] font-semibold uppercase tracking-wider text-[#9B2C4A]">Tanggal &amp; waktu</dt>
                                    <dd class="mt-0.5 text-base font-bold leading-snug text-[#4A0510]">{{ $tiket['tanggal'] }}</dd>
                                    <dd class="text-xs text-[#9B2C4A]">{{ $tiket['jam'] }}</dd>
                                </div>
                            </div>

                            {{-- Lokasi / venue --}}
                            <div class="flex min-w-0 items-start gap-3">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#FFE4E6] text-[#75000F]">
                                    <svg class="h-[18px] w-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                </span>
                                <div class="min-w-0">
                                    <dt class="text-[10px] font-semibold uppercase tracking-wider text-[#9B2C4A]">Lokasi / venue</dt>
                                    <dd class="mt-0.5 text-base font-bold leading-snug text-[#4A0510]">{{ $tiket['venue'] }}</dd>
                                    <dd class="text-xs leading-snug text-[#9B2C4A]">{{ $tiket['alamat'] }}</dd>
                                </div>
                            </div>

                            {{-- Pemegang tiket --}}
                            <div class="flex min-w-0 items-start gap-3">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#FFE4E6] text-[#75000F]">
                                    <svg class="h-[18px] w-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <circle cx="12" cy="8" r="3.5"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 20c.9-3.6 3.8-5.5 7-5.5s6.1 1.9 7 5.5"/>
                                    </svg>
                                </span>
                                <div class="min-w-0">
                                    <dt class="text-[10px] font-semibold uppercase tracking-wider text-[#9B2C4A]">Pemegang tiket</dt>
                                    <dd class="mt-0.5 text-base font-bold leading-snug text-[#4A0510]">{{ $tiket['pemegang'] }}</dd>
                                    <dd class="break-all text-xs text-[#9B2C4A]">{{ $tiket['email'] }}</dd>
                                </div>
                            </div>

                            {{-- Jenis & tarif --}}
                            <div class="flex min-w-0 items-start gap-3">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#FFE4E6] text-[#75000F]">
                                    <svg class="h-[18px] w-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 5h16v4a3 3 0 000 6v4H4v-4a3 3 0 000-6V5z"/>
                                        <path stroke-linecap="round" d="M9.5 10h5M9.5 14h5"/>
                                    </svg>
                                </span>
                                <div class="min-w-0">
                                    <dt class="text-[10px] font-semibold uppercase tracking-wider text-[#9B2C4A]">Jenis &amp; tarif</dt>
                                    <dd class="mt-0.5 text-base font-bold leading-snug text-[#4A0510]">{{ $tiket['jenis'] }}</dd>
                                    <dd class="text-xs text-[#9B2C4A]">{{ $tiket['harga'] }}</dd>
                                </div>
                            </div>
                        </dl>

                        {{-- Fasilitas tiket --}}
                        <div class="mt-4 flex flex-wrap items-center gap-2">
                            <span class="text-[10px] font-semibold uppercase tracking-wider text-[#9B2C4A]">Fasilitas tiket:</span>

                            @foreach ($tiket['fasilitas'] as $f)
                                <span class="inline-flex items-center gap-1 rounded-full bg-[#FFE4E6] px-3 py-1 text-[11px] font-semibold text-[#75000F]">
                                    <svg class="h-3 w-3 shrink-0" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    {{ $f }}
                                </span>
                            @endforeach
                        </div>
                    </div>

                    {{-- ===== KOLOM KANAN ===== --}}
                    <aside class="min-w-0 border-t border-dashed border-[#E8C8CD] p-4 sm:p-5 lg:border-l lg:border-t-0">

                        {{-- Kode registrasi unik --}}
                        <div class="px-0 pb-1 pt-2 text-center lg:px-5 lg:pt-8">
                            <p class="text-[10px] font-semibold uppercase tracking-[0.14em] text-[#75000F]">Kode registrasi unik</p>

                            <div class="mt-3 flex items-center justify-between gap-2 rounded-2xl bg-[#FFE4E6] px-4 py-3">
                                <span id="kodeTiket" class="mx-auto block max-w-[9.5rem] text-xl font-extrabold leading-tight tracking-[0.15em] text-[#75000F]">
                                    {{ $kodeTampil }}
                                </span>

                                <button type="button" data-salin="{{ $tiket['kode'] }}" aria-label="Salin kode registrasi"
                                        class="flex h-7 w-7 shrink-0 items-center justify-center rounded-md text-[#75000F] transition hover:bg-white/70">
                                    <svg data-ikon-salin class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <rect x="9" y="9" width="11" height="11" rx="2"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 15V6a2 2 0 012-2h9"/>
                                    </svg>
                                    <svg data-ikon-ok class="hidden h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        {{-- Navigasi lokasi --}}
                        <div class="mt-5 rounded-2xl border border-[#F3DDE0] bg-white p-4 shadow-sm">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="text-[9px] font-semibold uppercase tracking-wider text-[#9B2C4A]">Navigasi lokasi</p>
                                    <p class="mt-1.5 text-[15px] font-bold leading-snug text-[#4A0510]">{{ $tiket['venue'] }}</p>
                                    <p class="mt-1 text-[11px] leading-relaxed text-[#9B2C4A]">{{ $tiket['alamat_navigasi'] }}</p>
                                </div>

                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#FFE4E6] text-[#75000F]">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 3L3 10.5l7 3 3 7L21 3z"/>
                                    </svg>
                                </span>
                            </div>

                            <a href="{{ $tiket['link_maps'] }}" target="_blank" rel="noopener noreferrer"
                               class="mt-3 flex w-full items-center justify-center gap-2 rounded-full bg-[#FFE4E6] px-3 py-2.5 text-xs font-semibold text-[#75000F] transition hover:bg-[#FBD5DD]">
                                <svg class="h-3.5 w-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                                </svg>
                                Petunjuk Arah (Google Maps)
                            </a>
                        </div>

                        {{-- Bantuan penyelenggara --}}
                        <div class="mt-5 rounded-2xl border border-[#F3DDE0] bg-white p-4 shadow-sm">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="text-[9px] font-semibold uppercase tracking-wider text-[#9B2C4A]">Bantuan penyelenggara</p>
                                    <p class="mt-1.5 text-[15px] font-bold leading-snug text-[#4A0510]">{{ $tiket['penyelenggara'] }}</p>
                                    <p class="mt-1 text-[11px] leading-relaxed text-[#9B2C4A]">Respon cepat via WhatsApp &amp; Email panitia</p>
                                </div>

                                <a href="{{ $tiket['link_bantuan'] }}" target="_blank" rel="noopener noreferrer"
                                   aria-label="Hubungi penyelenggara"
                                   class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#FFE4E6] text-[#75000F] transition hover:bg-[#FBD5DD]">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 5h16a1 1 0 011 1v10a1 1 0 01-1 1h-9l-5 4v-4H4a1 1 0 01-1-1V6a1 1 0 011-1z"/>
                                        <path stroke-linecap="round" d="M8 9.5h8M8 13h5"/>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </aside>
                </div>

                {{-- Lekukan tiket di atas & bawah garis putus-putus --}}
                <span class="pointer-events-none absolute left-[650px] top-0 z-10 hidden h-5 w-5 -translate-x-1/2 -translate-y-1/2 rounded-full bg-[#FFE9EB] lg:block"></span>
                <span class="pointer-events-none absolute bottom-0 left-[650px] z-10 hidden h-5 w-5 -translate-x-1/2 translate-y-1/2 rounded-full bg-[#FFE9EB] lg:block"></span>
            </section>
        </div>
    </main>

    {{-- FOOTER --}}
    <footer class="bg-[#75000F] text-white">
        <div class="mx-auto flex w-full max-w-[1800px] flex-col gap-8 px-6 pt-10 md:flex-row md:justify-between md:px-[6%]">
            <div>
                <img src="{{ asset('images/logo-fomo.png') }}" alt="FOMO" class="h-6 w-auto brightness-0 invert">
                <p class="mt-3 max-w-sm text-xs leading-relaxed text-[#FBD5DD]">
                    Platform kegiatan komunitas untuk menemukan pengalaman, pertemanan, dan kolaborasi kreatif terbaik.
                </p>
            </div>

            <div class="text-xs">
                <p class="font-bold tracking-widest">NAVIGASI</p>
                <ul class="mt-3 space-y-2 text-[#FBD5DD]">
                    <li><a href="#" class="hover:text-white">Perusahaan</a></li>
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

    {{-- SALIN KODE REGISTRASI --}}
    <script>
        document.querySelectorAll('[data-salin]').forEach((btn) => {
            btn.addEventListener('click', async () => {
                try {
                    await navigator.clipboard.writeText(btn.dataset.salin);
                } catch (error) {
                    return;
                }

                const ikon = btn.querySelector('[data-ikon-salin]');
                const ok = btn.querySelector('[data-ikon-ok]');

                ikon.classList.add('hidden');
                ok.classList.remove('hidden');

                setTimeout(() => {
                    ikon.classList.remove('hidden');
                    ok.classList.add('hidden');
                }, 1500);
            });
        });
    </script>
</body>
</html>