@php
    // Data contoh. Kalau controller mengirim $tiket, data ini otomatis tidak dipakai.
    $tiket = $tiket ?? [
        'kode'          => 'FOMO - 7K3QX9',
        'kategori'      => 'Desain & Kopi',
        'penyelenggara' => 'Kroma Creative Circle',
        'judul'         => 'Meetup Komunitas Kreatif: Sesi Kolaborasi & Portofolio Review',
        'gambar'        => 'images/events/meetup-komunitas-kreatif.png',
        'tanggal'       => 'Sabtu, 4 Oktober 2025',
        'jam'           => '15:00 - 18:30 WIB',
        'venue'         => 'Kroma Creative Hub',
        'alamat'        => 'Panglima Polim, Jakarta Selatan (Lantai 2 - Amphitheater Room)',
        'alamat_navigasi' => 'Panglima Polim V No. 25, Melawai, Kebayoran Baru',
        'link_maps'     => 'https://maps.google.com/?q=Kroma+Creative+Hub',
        'pemegang'      => 'Dimas Anggara',
        'email'         => 'dimas.kreatif@gmail.com',
        'jenis'         => '1x Tiket Reguler',
        'harga'         => 'Rp 50.000 · Lunas (QRIS)',
        'fasilitas'     => ['Workshop Akses', 'Sesi Networking', 'Welcome Drink'],
        'link_bantuan'  => 'https://wa.me/6281234567890',
    ];

    $inisial = auth()->check()
        ? collect(explode(' ', auth()->user()->name))->map(fn ($n) => strtoupper(mb_substr($n, 0, 1)))->take(2)->implode('')
        : 'DA';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Tiket | FOMO</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-fomo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="flex min-h-screen flex-col bg-[#FFE9EB] font-['Plus_Jakarta_Sans',sans-serif] text-[#3A0710] antialiased">

    {{-- ========== NAVBAR ========== --}}
    <header class="bg-[#FFF8F7]">
        <div class="mx-auto flex h-24 w-full max-w-[1280px] items-center justify-between px-6 lg:px-[88px]">
            <a href="{{ url('/') }}" aria-label="FOMO">
                <img src="{{ asset('images/logo-fomo.png') }}" alt="FOMO" class="h-7 w-auto">
            </a>

            <nav aria-label="Menu utama" class="hidden items-center gap-8 text-xs font-medium text-[#70020F] md:flex">
                <a href="{{ url('/') }}" class="hover:underline">Beranda</a>
                <a href="{{ url('/jelajah') }}" class="hover:underline">Jelajah</a>
                <a href="{{ url('/tiket-saya') }}" aria-current="page"
                   class="border-b border-[#70020F] pb-0.5 font-bold">Tiket Saya</a>
            </nav>

            <div class="flex items-center gap-4">
                <button type="button" aria-label="Notifikasi" class="relative text-[#70020F]">
                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 8a5 5 0 0110 0c0 4 1.5 5.5 1.5 5.5h-13S5 12 5 8zM8.5 16.5a1.6 1.6 0 003 0"/></svg>
                    <span class="absolute -right-0.5 -top-0.5 h-1.5 w-1.5 rounded-full bg-[#E5334B]"></span>
                </button>
                <button type="button" class="flex items-center gap-1" aria-label="Menu akun">
                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-[#70020F] text-[10px] font-bold text-white">{{ $inisial }}</span>
                    <svg class="h-3 w-3 text-[#70020F]" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 8l5 5 5-5"/></svg>
                </button>
            </div>
        </div>
    </header>

    {{-- ========== KONTEN ========== --}}
    <main class="flex-1 bg-[radial-gradient(60%_45%_at_50%_35%,rgba(255,255,255,0.65),transparent)]">
        <div class="mx-auto flex w-full max-w-[1040px] flex-col gap-8 px-6 py-10">

            <div class="flex flex-col gap-5">
                <a href="{{ url('/tiket-saya') }}" 
                class="inline-flex w-fit items-center gap-1.5 text-xs font-semibold text-[#70020F] hover:underline focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#70020F]">
                <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 10H4M9 5l-5 5 5 5"/></svg>
                Kembali
            </a>
                <div>
                    <h1 class="text-[28px] font-extrabold leading-9 text-[#70020F]">Detail Tiket</h1>
                    <p class="mt-1 text-xs text-[#7A5A5F]">Tunjukkan kode registrasi unik ini kepada panitia saat check-in di pintu masuk acara.</p>
                </div>
            </div>

            {{-- Main Boarding Pass / E-Ticket Card --}}
            <section class="relative overflow-hidden rounded-[28px] bg-white shadow-[0_16px_40px_-8px_rgba(112,2,15,0.08)]">
                <div class="h-2 bg-gradient-to-r from-[#70020F] to-[#F29AA6]"></div>

                <div class="grid lg:grid-cols-[651px_1fr]">

                    {{-- KIRI: info event --}}
                    <div class="flex flex-col gap-6 p-6 sm:p-10">

                        {{-- Gambar event --}}
                        <div class="relative overflow-hidden rounded-2xl">
                            <img src="{{ asset($tiket['gambar']) }}" alt="{{ $tiket['judul'] }}"
                                 class="h-52 w-full object-cover sm:h-64">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#3A0710]/80 via-transparent to-transparent"></div>

                            <span class="absolute left-3 top-3 inline-flex items-center gap-1.5 rounded-full bg-white/95 px-2.5 py-1 text-[10px] font-semibold text-[#70020F]">
                                <svg class="h-3 w-3" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M10 2.5a7.5 7.5 0 000 15c1.2 0 1.8-.8 1.8-1.7 0-1.3-1-1.5-1-2.6 0-.9.7-1.5 1.7-1.5h1.6a3.4 3.4 0 003.4-3.4C17.5 5.5 14.2 2.5 10 2.5z"/><circle cx="6.5" cy="9" r=".6" fill="currentColor"/><circle cx="9" cy="6" r=".6" fill="currentColor"/><circle cx="12.5" cy="6.5" r=".6" fill="currentColor"/></svg>
                                {{ $tiket['kategori'] }}
                            </span>

                            <div class="absolute bottom-3 left-3 flex items-center gap-2 text-[11px] text-white">
                                <span class="flex h-5 w-5 items-center justify-center rounded-full bg-white/25 text-[8px] font-bold backdrop-blur">KC</span>
                                <span>Diselenggarakan oleh <strong class="font-semibold">{{ $tiket['penyelenggara'] }}</strong></span>
                            </div>
                        </div>

                        {{-- Judul --}}
                        <h2 class="text-2xl font-bold leading-8 text-[#70020F]">{{ $tiket['judul'] }}</h2>

                        {{-- Event Details Grid --}}
                        <dl class="grid gap-x-6 gap-y-5 rounded-2xl bg-[#FFF0F1] p-5 sm:grid-cols-2">
                            <div class="flex gap-3">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-[#FFDDE0] text-[#70020F]">
                                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="14" height="13" rx="2"/><path d="M3 8h14M7 2v4M13 2v4"/></svg>
                                </span>
                                <div>
                                    <dt class="text-[9px] font-semibold uppercase tracking-wider text-[#7A5A5F]">Tanggal &amp; waktu</dt>
                                    <dd class="mt-0.5 text-base font-bold leading-5 text-[#3A0710]">{{ $tiket['tanggal'] }}</dd>
                                    <dd class="text-[11px] text-[#7A5A5F]">{{ $tiket['jam'] }}</dd>
                                </div>
                            </div>

                            <div class="flex gap-3">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-[#FFDDE0] text-[#70020F]">
                                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M10 18s6-5.2 6-10a6 6 0 10-12 0c0 4.8 6 10 6 10z"/><circle cx="10" cy="8" r="2"/></svg>
                                </span>
                                <div>
                                    <dt class="text-[9px] font-semibold uppercase tracking-wider text-[#7A5A5F]">Lokasi / venue</dt>
                                    <dd class="mt-0.5 text-base font-bold leading-5 text-[#3A0710]">{{ $tiket['venue'] }}</dd>
                                    <dd class="text-[11px] leading-4 text-[#7A5A5F]">{{ $tiket['alamat'] }}</dd>
                                </div>
                            </div>

                            <div class="flex gap-3">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-[#FFDDE0] text-[#70020F]">
                                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="10" cy="7" r="3.2"/><path d="M3.5 17c.8-3 3.3-4.5 6.5-4.5s5.7 1.5 6.5 4.5"/></svg>
                                </span>
                                <div>
                                    <dt class="text-[9px] font-semibold uppercase tracking-wider text-[#7A5A5F]">Pemegang tiket</dt>
                                    <dd class="mt-0.5 text-base font-bold leading-5 text-[#3A0710]">{{ $tiket['pemegang'] }}</dd>
                                    <dd class="break-all text-[11px] text-[#7A5A5F]">{{ $tiket['email'] }}</dd>
                                </div>
                            </div>

                            <div class="flex gap-3">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-[#FFDDE0] text-[#70020F]">
                                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7a2 2 0 012-2h10a2 2 0 012 2v1.5a1.5 1.5 0 000 3V13a2 2 0 01-2 2H5a2 2 0 01-2-2v-1.5a1.5 1.5 0 000-3V7z"/><path d="M8 8.5h4M8 11.5h4"/></svg>
                                </span>
                                <div>
                                    <dt class="text-[9px] font-semibold uppercase tracking-wider text-[#7A5A5F]">Jenis &amp; tarif</dt>
                                    <dd class="mt-0.5 text-base font-bold leading-5 text-[#3A0710]">{{ $tiket['jenis'] }}</dd>
                                    <dd class="text-[11px] text-[#7A5A5F]">{{ $tiket['harga'] }}</dd>
                                </div>
                            </div>
                        </dl>

                        {{-- Fasilitas --}}
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-[9px] font-semibold uppercase tracking-wider text-[#7A5A5F]">Fasilitas tiket:</span>
                            @foreach ($tiket['fasilitas'] as $f)
                                <span class="inline-flex items-center gap-1 rounded-full bg-[#FFDDE0] px-2.5 py-1 text-[10px] font-semibold text-[#70020F]">
                                    <svg class="h-2.5 w-2.5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M4 10.5l4 4 8-9"/></svg>
                                    {{ $f }}
                                </span>
                            @endforeach
                        </div>
                    </div>

                    {{-- KANAN: stub tiket --}}
                    <aside class="relative flex flex-col gap-5 border-t border-dashed border-[#EBC3C8] p-6 sm:p-10 lg:border-l lg:border-t-0">
                        {{-- lekukan tiket --}}
                        <span class="absolute -left-[11px] -top-[11px] h-[22px] w-[22px] rounded-full bg-[#FFE9EB]"></span>
                        <span class="absolute -right-[11px] -top-[11px] h-[22px] w-[22px] rounded-full bg-[#FFE9EB] lg:hidden"></span>
                        <span class="absolute -bottom-[11px] -left-[11px] hidden h-[22px] w-[22px] rounded-full bg-[#FFE9EB] lg:block"></span>

                        {{-- Kode registrasi --}}
                        <div class="text-center">
                            <p class="text-[9px] font-semibold uppercase tracking-wider text-[#7A5A5F]">Kode registrasi unik</p>

                            <div class="relative mt-2 rounded-xl bg-[#FFD9DD] px-11 py-3">
                                <span class="block text-xl font-extrabold leading-7 tracking-[0.12em] text-[#70020F]">{{ $tiket['kode'] }}</span>
                                <button type="button" data-salin="{{ $tiket['kode'] }}" aria-label="Salin kode registrasi"
                                        class="absolute right-3 top-1/2 flex h-7 w-7 -translate-y-1/2 items-center justify-center rounded-md text-[#70020F] transition hover:bg-white/60 focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#70020F]">
                                    <svg data-ikon-salin class="h-4 w-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="7" y="7" width="9" height="9" rx="1.5"/><path d="M13 7V5.5A1.5 1.5 0 0011.5 4h-6A1.5 1.5 0 004 5.5v6A1.5 1.5 0 005.5 13H7"/></svg>
                                    <svg data-ikon-ok class="hidden h-4 w-4 text-green-700" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M4 10.5l4 4 8-9"/></svg>
                                </button>
                            </div>
                        </div>

                        {{-- Navigasi lokasi --}}
                        <div class="rounded-2xl border border-[#FBE3E5] p-4 shadow-[0_2px_8px_-4px_rgba(112,2,15,0.10)]">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <p class="text-[9px] font-semibold uppercase tracking-wider text-[#7A5A5F]">Navigasi lokasi</p>
                                    <p class="mt-1.5 text-[15px] font-bold leading-5 text-[#3A0710]">{{ $tiket['venue'] }}</p>
                                    <p class="mt-0.5 text-[11px] leading-4 text-[#7A5A5F]">{{ $tiket['alamat_navigasi'] }}</p>
                                </div>
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#FFDDE0] text-[#70020F]">
                                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3L3 9l6 2 2 6 6-14z"/></svg>
                                </span>
                            </div>

                            <a href="{{ $tiket['link_maps'] }}" target="_blank" rel="noopener"
                               class="mt-3 flex w-full items-center justify-center gap-2 rounded-full bg-[#FFDDE0] px-4 py-2 text-[11px] font-semibold text-[#70020F] transition hover:bg-[#FFCDD2] focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#70020F]">
                                <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M2.5 5l5-2 5 2 5-2v12l-5 2-5-2-5 2V5zM7.5 3v12M12.5 5v12"/></svg>
                                Petunjuk Arah (Google Maps)
                            </a>
                        </div>

                        {{-- Bantuan penyelenggara --}}
                        <div class="rounded-2xl border border-[#FBE3E5] p-4 shadow-[0_2px_8px_-4px_rgba(112,2,15,0.10)]">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <p class="text-[9px] font-semibold uppercase tracking-wider text-[#7A5A5F]">Bantuan penyelenggara</p>
                                    <p class="mt-1.5 text-[15px] font-bold leading-5 text-[#3A0710]">{{ $tiket['penyelenggara'] }}</p>
                                    <p class="mt-0.5 text-[11px] leading-4 text-[#7A5A5F]">Respon cepat via WhatsApp &amp; Email panitia</p>
                                </div>
                                <a href="{{ $tiket['link_bantuan'] }}" target="_blank" rel="noopener" aria-label="Hubungi penyelenggara"
                                   class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#FFDDE0] text-[#70020F] transition hover:bg-[#FFCDD2] focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#70020F]">
                                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h12a1 1 0 011 1v8a1 1 0 01-1 1H9l-4 3v-3H4a1 1 0 01-1-1V5a1 1 0 011-1z"/><path d="M7 8h6M7 11h4"/></svg>
                                </a>
                            </div>
                        </div>
                    </aside>
                </div>
            </section>
        </div>
    </main>

    {{-- ========== FOOTER ========== --}}
    <footer class="bg-[#70020F] text-white">
        <div class="mx-auto flex w-full max-w-[1280px] flex-col gap-10 px-6 pb-8 pt-12 lg:px-[88px]">
            <div class="flex flex-col gap-8 sm:flex-row sm:justify-between">
                <div class="max-w-sm">
                    <p class="text-lg font-extrabold">FOMO</p>
                    <p class="mt-2 text-[11px] leading-relaxed text-white/80">
                        Platform Kegiatan Komunitas untuk menemukan pengalaman, pertemanan, dan kolaborasi kreatif terbaik.
                    </p>
                </div>

                <nav aria-label="Navigasi footer" class="text-[11px]">
                    <p class="text-[9px] font-semibold uppercase tracking-wider text-white/70">Navigasi</p>
                    <ul class="mt-3 space-y-2 text-white/85">
                        <li><a href="#" class="hover:text-white hover:underline">Perusahaan</a></li>
                        <li><a href="#" class="hover:text-white hover:underline">Syarat &amp; Ketentuan</a></li>
                        <li><a href="#" class="hover:text-white hover:underline">Kebijakan Privasi</a></li>
                    </ul>
                </nav>
            </div>

            <div class="flex flex-col gap-1 text-[10px] text-white/60 sm:flex-row sm:justify-between">
                <span>&copy; {{ date('Y') }} FOMO Inc. Hak cipta dilindungi.</span>
                <span>Jakarta, Indonesia</span>
            </div>
        </div>
    </footer>

    <script>
        // ===== SALIN KODE REGISTRASI =====
        document.querySelectorAll('[data-salin]').forEach(btn => btn.addEventListener('click', async () => {
            try {
                await navigator.clipboard.writeText(btn.dataset.salin);
            } catch (e) {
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
        }));
    </script>
</body>
</html>