@php
    $filter = request()->query('filter', 'semua');
    
    // Data dummy pengganti Auth
    $namaUser = 'Alya Putri';
    $emailUser = 'alya@demo.com';
    
    // Format isi pesan
    $subjek = "Pengaduan FOMO - " . $namaUser;
    $bodyPesan = "Halo Tim Admin FOMO,\n\nSaya ingin mengajukan kendala dengan detail sebagai berikut:\n\n" .
                 "Nama Pengguna : " . $namaUser . "\n" .
                 "Email         : " . $emailUser . "\n" .
                 "Kategori      : [Tulis kategori: Pembayaran / Tiket / Akun / Event]\n" .
                 "Detail Aduan  : [Tulis detail kendala Anda di sini...]\n\n" .
                 "Terima kasih.";
    
    $subjekUrl = urlencode($subjek);
    $bodyUrl = urlencode($bodyPesan);

    // Filter notifikasi
    $notifikasiTampil = $notifications;
    if ($filter !== 'semua') {
        $notifikasiTampil = $notifications->filter(function ($item) use ($filter) {
            return $item->type === $filter;
        });
    }

    $belumDibaca = $notifications->where('status', 'unread')->count();

    $tab = [
        ['kunci' => 'semua', 'label' => 'Semua', 'jumlah' => $notifications->count()],
        ['kunci' => 'konfirmasi', 'label' => 'Tiket & Registrasi', 'jumlah' => $notifications->where('type', 'konfirmasi')->count()],
        ['kunci' => 'pengingat', 'label' => 'Pengingat Acara', 'jumlah' => $notifications->where('type', 'pengingat')->count()],
    ];

    // Ikon SVG
    $ic = [
        'tiket' => 'M4 5h16v4a3 3 0 000 6v4H4v-4a3 3 0 000-6V5z',
        'alarm' => 'M12 8v5l3 2M5 3L2 6M22 6l-3-3M12 21a8 8 0 100-16 8 8 0 000 16z',
        'headset' => 'M4 13v-1a8 8 0 0116 0v1M4 13a2 2 0 012-2h1v6H6a2 2 0 01-2-2v-2zm16 0a2 2 0 00-2-2h-1v6h1a2 2 0 002-2v-2zM18 19c0 1.5-2.5 2-6 2',
        'chat' => 'M4 5h16a1 1 0 011 1v10a1 1 0 01-1 1h-9l-5 4v-4H4a1 1 0 01-1-1V6a1 1 0 011-1z',
        'cek2' => 'M1.5 12.5l4.5 4.5L15 8M9 15l2 2L21 7',
        'mail' => 'M3 8l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z',
    ];

    $ikon = function ($nama, $kelas = 'h-4 w-4', $tebal = '1.8') use ($ic) {
        if (!isset($ic[$nama])) return '';
        return '<svg class="' . $kelas . '" fill="none" stroke="currentColor" stroke-width="' . $tebal . '" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="' . $ic[$nama] . '"/></svg>';
    };
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Notifikasi - FOMO (Demo)</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="flex min-h-screen flex-col bg-[#FFE9EB] font-['Plus_Jakarta_Sans'] text-[#4A0510] antialiased">

    {{-- NAVBAR DEMO --}}
    <header class="bg-[#FFF0F1]">
        @include('prototype.partials.navbar-peserta-demo', ['menuAktif' => 'notifikasi'])
    </header>

    <main class="flex-1 px-4 py-5 sm:px-6">
        <div class="mx-auto flex w-full max-w-[1040px] flex-col gap-3">

            {{-- JUDUL DAN AKSI --}}
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex flex-wrap items-center gap-3">
                    <h1 class="text-[28px] font-extrabold leading-tight tracking-tight text-[#75000F] sm:text-[32px]">
                        Notifikasi
                    </h1>
                    <span id="badge-belum-dibaca" class="inline-flex items-center gap-1.5 rounded-full bg-white px-3 py-1 text-[10px] font-semibold text-[#75000F] shadow-sm">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#75000F]"></span>
                        {{ $belumDibaca > 0 ? $belumDibaca . ' Belum Dibaca' : 'Semua sudah dibaca' }}
                    </span>
                </div>

                <button type="button" id="btn-tandai-semua" {{ $belumDibaca === 0 ? 'disabled' : '' }}
                        class="inline-flex items-center gap-1.5 rounded-full bg-white px-4 py-2 text-[11px] font-semibold text-[#75000F] shadow-sm transition hover:bg-[#FFF0F1] disabled:cursor-not-allowed disabled:opacity-50">
                    {!! $ikon('cek2', 'h-3.5 w-3.5', '2') !!}
                    Tandai semua telah dibaca
                </button>
            </div>

            {{-- TAB FILTER --}}
            <div class="inline-flex w-fit max-w-full flex-wrap items-center gap-1 rounded-full bg-white p-1 shadow-sm">
                @foreach ($tab as $t)
                    <a href="{{ route('demo.peserta.notifikasi', $t['kunci'] === 'semua' ? [] : ['filter' => $t['kunci']]) }}"
                       class="inline-flex items-center gap-2 rounded-full px-4 py-1.5 text-xs font-semibold transition
                       {{ $filter === $t['kunci'] ? 'bg-[#75000F] text-white' : 'text-[#9B2C4A] hover:bg-[#FFF0F1]' }}">
                        {{ $t['label'] }}
                        <span class="flex h-4 min-w-4 items-center justify-center rounded-full px-1 text-[9px] font-bold
                            {{ $filter === $t['kunci'] ? 'bg-white/20 text-white' : 'bg-[#FFE4E6] text-[#75000F]' }}">
                            {{ $t['jumlah'] }}
                        </span>
                    </a>
                @endforeach
            </div>

            {{-- DAFTAR NOTIFIKASI --}}
            <div class="mt-3 grid grid-cols-1 gap-6 lg:grid-cols-12">
                <div class="flex flex-col gap-4 lg:col-span-8">
                    
                    @forelse ($notifikasiTampil as $n)
                        @php
                            $judul = $n->type === 'konfirmasi' ? 'E-Tiket Kamu Sudah Terbit!' : 'Pengingat Acara';
                            $pesan = $n->type === 'konfirmasi' 
                                ? 'Pendaftaran untuk kegiatan telah dikonfirmasi. Silakan cek tiketmu.' 
                                : 'Jangan lupa, acara yang kamu ikuti akan segera dimulai.';
                            $kategori = $n->type === 'konfirmasi' ? 'Tiket & Registrasi' : 'Pengingat Acara';
                            $ikonNama = $n->type === 'konfirmasi' ? 'tiket' : 'alarm';
                            $waktu = $n->sent_at ? \Carbon\Carbon::parse($n->sent_at)->diffForHumans() : 'Baru saja';
                            $dibaca = $n->status === 'sent';
                        @endphp

                        <article data-notif data-baru="{{ $dibaca ? '0' : '1' }}" class="relative flex gap-3 rounded-xl border-l-4 bg-white p-4 shadow-sm {{ $dibaca ? 'border-transparent' : 'border-[#75000F]' }}">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#FFE4E6] text-[#75000F]">
                                {!! $ikon($ikonNama, 'h-[18px] w-[18px]') !!}
                            </span>

                            <div class="min-w-0 flex-1 pr-4">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="rounded-full bg-[#FFE4E6] px-2.5 py-0.5 text-[10px] font-semibold text-[#75000F]">
                                        {{ $kategori }}
                                    </span>
                                    <span class="text-[11px] text-[#9B2C4A]">{{ $waktu }}</span>
                                </div>
                                <h2 class="mt-1.5 text-base font-bold leading-snug text-[#4A0510]">{{ $judul }}</h2>
                                <p class="mt-1 text-xs leading-relaxed text-[#7A3B46]">{{ $pesan }}</p>
                                
                                @if ($n->type === 'konfirmasi')
                                    <div class="mt-3">
                                        <a href="{{ route('demo.peserta.tiket-saya') }}" class="inline-flex items-center gap-1.5 rounded-full bg-[#75000F] px-4 py-1.5 text-[11px] font-semibold text-white transition hover:bg-[#5E000C]">
                                            Lihat E-Tiket
                                        </a>
                                    </div>
                                @endif
                            </div>

                            @unless ($dibaca)
                                <span data-titik-baru class="absolute right-4 top-4 h-2 w-2 rounded-full bg-[#75000F]"></span>
                            @endunless
                        </article>
                    @empty
                        <div class="rounded-2xl bg-white px-6 py-12 text-center shadow-sm">
                            <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-[#FFE4E6] text-[#75000F]">
                                {!! $ikon('alarm', 'h-6 w-6') !!}
                            </span>
                            <h2 class="mt-4 text-sm font-bold text-[#75000F]">Belum Ada Notifikasi</h2>
                            <p class="mt-1 text-xs leading-relaxed text-[#9B2C4A]">Belum ada notifikasi di kategori ini. Coba periksa kembali nanti.</p>
                        </div>
                    @endforelse

                </div>

                {{-- KOLOM BANTUAN --}}
                <aside class="lg:col-span-4">
                    <div class="rounded-2xl bg-white/60 p-4 lg:sticky lg:top-6">
                        <span class="flex h-9 w-9 items-center justify-center rounded-full bg-[#FFE4E6] text-[#75000F]">
                            {!! $ikon('headset', 'h-[18px] w-[18px]') !!}
                        </span>
                        <p class="mt-3 text-[13px] font-bold text-[#75000F]">Pusat Bantuan FOMO</p>
                        <p class="mt-1 text-[11px] leading-relaxed text-[#7A3B46]">Mengalami kendala saat check-in atau tiket belum terbit di email? Tim dukungan kami siap membantu.</p>
                        <a href="https://mail.google.com/mail/?view=cm&fs=1&to=admin@gmail.com&su={{ $subjekUrl }}&body={{ $bodyUrl }}"
                           target="_blank" rel="noopener noreferrer"
                           class="mt-3 flex w-full items-center justify-center gap-2 rounded-full bg-white px-4 py-2 text-[11px] font-semibold text-[#75000F] shadow-sm transition hover:bg-[#FFF0F1]">
                            {!! $ikon('mail', 'h-3.5 w-3.5') !!}
                            Hubungi Dukungan
                        </a>
                    </div>
                </aside>
            </div>
        </div>
    </main>

    <footer class="bg-[#75000F] text-white">
        <div class="mx-auto flex w-full max-w-[1800px] flex-col gap-8 px-6 pt-10 md:flex-row md:justify-between md:px-[6%]">
            <div>
                <img src="{{ asset('images/logo-fomo.png') }}" alt="FOMO" class="h-6 w-auto brightness-0 invert">
                <p class="mt-3 max-w-sm text-xs leading-relaxed text-[#FBD5DD]">Platform kegiatan komunitas untuk menemukan pengalaman, pertemanan, dan kolaborasi kreatif terbaik.</p>
            </div>
            <div class="text-xs">
                <p class="font-bold tracking-widest">NAVIGASI</p>
                <ul class="mt-3 space-y-2 text-[#FBD5DD]">
                    <li><a href="{{ route('demo.peserta.beranda') }}" class="hover:text-white">Beranda</a></li>
                    <li><a href="{{ route('demo.peserta.jelajah') }}" class="hover:text-white">Jelajah Acara</a></li>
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

    {{-- SCRIPT SIMULASI TANDAI DIBACA --}}
    <script>
        document.getElementById('btn-tandai-semua')?.addEventListener('click', function() {
            // Hilangkan titik biru & garis kiri
            document.querySelectorAll('[data-notif]').forEach(card => {
                card.dataset.baru = '0';
                card.classList.remove('border-[#75000F]');
                card.classList.add('border-transparent');
                card.querySelector('[data-titik-baru]')?.remove();
            });

            // Ubah badge jadi "Semua sudah dibaca"
            const badge = document.getElementById('badge-belum-dibaca');
            if (badge) {
                badge.innerHTML = '<span class="h-1.5 w-1.5 rounded-full bg-[#75000F]"></span> Semua sudah dibaca';
            }

            // Disable tombol
            this.disabled = true;
            this.classList.add('opacity-50', 'cursor-not-allowed');
        });
    </script>
</body>
</html>