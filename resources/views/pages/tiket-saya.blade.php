@php
    // Data $tiketAkanDatang dan $tiketRiwayat dikirim dari RegistrationController
    $daftarTab = [
        'akan' => $tiketAkanDatang,
        'riwayat' => $tiketRiwayat,
    ];

    $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tiket Saya - FOMO</title>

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
    <main class="flex-1 px-4 pb-20 pt-10">
        <div class="mx-auto w-full max-w-[976px]">

            {{-- Judul + ringkasan --}}
            <div class="flex flex-col gap-5 md:flex-row md:items-start md:justify-between">
                <div class="min-w-0">
                    <h1 class="text-4xl font-extrabold tracking-tight text-[#75000F]">Tiket Saya</h1>
                    <p class="mt-2 max-w-xl text-[13px] leading-relaxed text-[#9B2C4A]">
                        Kelola e-tiket, kode registrasi unik, dan status kehadiran partisipasi kegiatan komunitasmu.
                    </p>
                </div>

                {{-- Quick summary stats card --}}
                <div class="flex shrink-0 items-center gap-4 rounded-2xl border border-[#FFD9E0]/40 bg-white p-3 shadow-sm">
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#FFE4E6] text-[#75000F]">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z"/>
                            </svg>
                        </span>
                        <div>
                            <p class="text-base font-extrabold leading-none text-[#4A0510]">{{ $tiketAkanDatang->count() }}</p>
                            <p class="mt-1 text-[10px] text-[#9B2C4A]">Akan Datang</p>
                        </div>
                    </div>

                    <span class="h-8 w-px bg-[#FFD9E0]"></span>

                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#FFE4E6] text-[#75000F]">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3M3 12a9 9 0 109-9 9.75 9.75 0 00-6.74 2.74L3 8M3 3v5h5"/>
                            </svg>
                        </span>
                        <div>
                            <p class="text-base font-extrabold leading-none text-[#4A0510]">{{ $tiketRiwayat->count() }}</p>
                            <p class="mt-1 text-[10px] text-[#9B2C4A]">Riwayat Selesai</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tab --}}
            <div class="mt-7 inline-flex items-center gap-1 rounded-full bg-[#FFE4E6] p-1 text-xs font-semibold">
                <button type="button" data-tab="akan"
                        class="inline-flex items-center gap-2 rounded-full bg-[#75000F] px-5 py-2.5 text-white shadow-sm transition">
                    Akan Datang
                    <span data-badge class="flex h-5 min-w-5 items-center justify-center rounded-full bg-[#FFB3C6] px-1 text-[10px] font-bold text-[#75000F]">
                        {{ $tiketAkanDatang->count() }}
                    </span>
                </button>

                <button type="button" data-tab="riwayat"
                        class="inline-flex items-center gap-2 rounded-full px-5 py-2.5 text-[#75000F] transition">
                    Riwayat
                    <span data-badge class="flex h-5 min-w-5 items-center justify-center rounded-full bg-white/70 px-1 text-[10px] font-bold text-[#9B2C4A]">
                        {{ $tiketRiwayat->count() }}
                    </span>
                </button>
            </div>

            {{-- Daftar tiket --}}
            <div class="mt-6">
                @foreach ($daftarTab as $kunci => $daftar)
                    <div data-panel="{{ $kunci }}" class="{{ $kunci === 'akan' ? '' : 'hidden' }} flex flex-col gap-6">

                        @forelse ($daftar as $tiket)
                        @php
                            $gambarAcara = $tiket->event->image;

                            if ($gambarAcara && !preg_match('/^https?:\/\//i', $gambarAcara)) {
                                $gambarAcara = Storage::url(
                                    str_contains($gambarAcara, '/')
                                        ? $gambarAcara
                                        : 'events/' . $gambarAcara
                                );
                            }
                        @endphp
                            <article class="relative flex flex-col gap-5 rounded-3xl bg-white p-4 shadow-[0_10px_30px_rgba(117,0,15,0.06)] md:flex-row md:items-center md:gap-6">

                                {{-- Lekukan tiket kiri & kanan --}}
                                <span class="pointer-events-none absolute -left-2.5 top-1/2 hidden h-5 w-5 -translate-y-1/2 rounded-full bg-[#FFE9EB] md:block"></span>
                                <span class="pointer-events-none absolute -right-2.5 top-1/2 hidden h-5 w-5 -translate-y-1/2 rounded-full bg-[#FFE9EB] md:block"></span>

                                {{-- Gambar --}}
                                <div class="relative h-[130px] w-full shrink-0 overflow-hidden rounded-2xl bg-[#FBD5DD] md:h-[113px] md:w-[140px]">
                                        <img src="{{ $gambarAcara ?: asset('images/logo-fomo.png') }}"
                                            alt="{{ $tiket->event->title }}"
                                            class="h-full w-full object-cover"
                                            onerror="this.onerror=null;this.src='{{ asset('images/logo-fomo.png') }}';">

                                    <span class="absolute bottom-1.5 left-1.5 inline-flex items-center gap-1 rounded-full bg-black/55 px-2 py-1 text-[10px] font-semibold text-white backdrop-blur">
                                        {{ $tiket->event->categories->first()?->name ?? 'Lainnya' }}
                                    </span>
                                </div>

                                {{-- Info tiket --}}
                                <div class="min-w-0 flex-1">
                                    @if ($kunci === 'akan')
                                        <span class="inline-flex items-center gap-1 rounded-full bg-[#D9F7E6] px-2.5 py-1 text-[11px] font-semibold text-[#1E7A4C]">
                                            <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.7-9.3a1 1 0 00-1.4-1.4L9 10.58 7.7 9.3a1 1 0 00-1.4 1.4l2 2a1 1 0 001.4 0l4-4z" clip-rule="evenodd"/>
                                            </svg>
                                            Terdaftar
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 rounded-full bg-[#F3E3E6] px-2.5 py-1 text-[11px] font-semibold text-[#9B2C4A]">
                                            Selesai
                                        </span>
                                    @endif

                                    <h2 class="mt-2 max-w-[300px] text-[17px] font-bold leading-snug text-[#75000F]">
                                        {{ $tiket->event->title }}
                                    </h2>

                                    <ul class="mt-2.5 space-y-1.5 text-xs">
                                        <li class="flex items-center gap-2 text-[#4A0510]">
                                            <svg class="h-3.5 w-3.5 shrink-0 text-[#75000F]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z"/>
                                            </svg>
                                            <span>{{ $tiket->event->start_at->translatedFormat('l, d F Y') }}</span>
                                            <span class="text-[#E58BA0]">•</span>
                                            <span class="text-[#E58BA0]">{{ $tiket->event->start_at->format('H:i') }} WIB</span>
                                        </li>

                                        <li class="flex items-center gap-2 text-[#9B2C4A]">
                                            <svg class="h-3.5 w-3.5 shrink-0 text-[#75000F]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            </svg>
                                            {{ $tiket->event->location_detail }}
                                        </li>

                                        <li class="flex items-center gap-2 text-[#4A0510]">
                                            <svg class="h-3.5 w-3.5 shrink-0 text-[#75000F]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3zM6 6h.008v.008H6V6z"/>
                                            </svg>
                                            <span>1x Tiket <span class="text-[#E58BA0]">•</span> <span class="font-bold">{{ $tiket->event->ticket_type === 'gratis' ? 'Gratis' : $rp($tiket->event->price) }}</span></span>
                                        </li>
                                    </ul>
                                </div>

                                {{-- Kode registrasi + tombol --}}
                                <div class="flex w-full shrink-0 flex-col items-end gap-3 md:w-[240px]">
                                    <div class="flex w-full items-center justify-between rounded-xl border border-[#FFD9E0] bg-[#FFE9EB] p-3.5">
                                        <div class="min-w-0">
                                            <p class="text-[10px] font-bold tracking-widest text-[#9B2C4A]">KODE REGISTRASI</p>
                                            <p class="mt-1 font-mono text-[15px] font-bold tracking-wide text-[#75000F]">{{ $tiket->registration_code }}</p>                                        </div>

                                        <button type="button" data-salin="{{ $tiket->registration_code }}" aria-label="Salin kode registrasi"
                                                class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-white text-[#75000F] shadow-sm transition hover:bg-[#FFF0F1]">
                                            <svg data-ikon-salin class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                <rect x="9" y="9" width="11" height="11" rx="2"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 15V6a2 2 0 012-2h9"/>
                                            </svg>
                                            <svg data-ikon-ok class="hidden h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                            </svg>
                                        </button>
                                    </div>

                                    <a href="{{ route('tiket.detail', $tiket->registration_code) }}"
                                    class="inline-flex items-center justify-center rounded-full bg-[#75000F] px-5 py-2 text-xs font-semibold text-white transition hover:bg-[#5E000C]">
                                        Lihat Detail
                                    </a>
                                </div>
                            </article>
                        @empty
                            <div class="rounded-3xl bg-white p-10 text-center text-sm text-[#9B2C4A] shadow-sm">
                                Belum ada tiket di bagian ini.
                            </div>
                        @endforelse

                    </div>
                @endforeach
            </div>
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
        <p class="mx-auto w-full max-w-[1800px] px-6 py-8 text-xs text-[#FBD5DD] md:px-[6%]">
            © {{ date('Y') }} FOMO Inc. Hak cipta dilindungi.
        </p>
    </footer>

        <script>
        // ===== TAB AKAN DATANG / RIWAYAT =====
        const tabs = document.querySelectorAll('[data-tab]');
        const panels = document.querySelectorAll('[data-panel]');

        const kelasAktif = ['bg-[#75000F]', 'text-white', 'shadow-sm'];
        const kelasNonaktif = ['text-[#75000F]'];
        const badgeAktif = ['bg-[#FFB3C6]', 'text-[#75000F]'];
        const badgeNonaktif = ['bg-white/70', 'text-[#9B2C4A]'];

        tabs.forEach(tab => tab.addEventListener('click', () => {
            tabs.forEach(t => {
                const aktif = t === tab;
                const badge = t.querySelector('[data-badge]');

                t.classList.remove(...kelasAktif, ...kelasNonaktif);
                t.classList.add(...(aktif ? kelasAktif : kelasNonaktif));

                badge.classList.remove(...badgeAktif, ...badgeNonaktif);
                badge.classList.add(...(aktif ? badgeAktif : badgeNonaktif));
            });

            panels.forEach(p => p.classList.toggle('hidden', p.dataset.panel !== tab.dataset.tab));
        }));

        // ===== SALIN KODE REGISTRASI (VERSI FINAL) =====
        const tombolSalin = document.querySelectorAll('[data-salin]');
        
        tombolSalin.forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault(); // Mencegah reload halaman
                
                const textToCopy = this.getAttribute('data-salin');
                const ikonSalin = this.querySelector('[data-ikon-salin]');
                const ikonOk = this.querySelector('[data-ikon-ok]');

                // Gunakan API Clipboard modern
                if (navigator.clipboard && window.isSecureContext) {
                    navigator.clipboard.writeText(textToCopy).then(() => {
                        // Sukses
                        ikonSalin.classList.add('hidden');
                        ikonOk.classList.remove('hidden');
                        setTimeout(() => {
                            ikonSalin.classList.remove('hidden');
                            ikonOk.classList.add('hidden');
                        }, 2000);
                    }).catch(err => {
                        alert('Gagal menyalin. Silakan blok teks secara manual.');
                    });
                } else {
                    // Fallback untuk browser lama
                    const textArea = document.createElement("textarea");
                    textArea.value = textToCopy;
                    textArea.style.position = "fixed";
                    textArea.style.left = "-999999px";
                    textArea.style.top = "-999999px";
                    document.body.appendChild(textArea);
                    textArea.focus();
                    textArea.select();
                    try {
                        document.execCommand('copy');
                        ikonSalin.classList.add('hidden');
                        ikonOk.classList.remove('hidden');
                        setTimeout(() => {
                            ikonSalin.classList.remove('hidden');
                            ikonOk.classList.add('hidden');
                        }, 2000);
                    } catch (err) {
                        alert('Browser kamu tidak mendukung fitur salin otomatis.');
                    }
                    document.body.removeChild(textArea);
                }
            });
        });
    </script>
</body>
</html>