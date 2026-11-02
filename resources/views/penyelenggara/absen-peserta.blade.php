@php
    // Data dummy peserta untuk keperluan tampilan (Nanti bisa diganti dengan data dari database/controller)
    $peserta = $peserta ?? [
        ['inisial' => 'DA', 'nama' => 'Dimas Anggara', 'tiket' => 'FOMO-7K2P3Q', 'email' => 'dimas.anggara@mail.com', 'waktu' => 'Hadir: 15:12 WIB', 'status' => 'hadir'],
        ['inisial' => 'BS', 'nama' => 'Bagas Samudra', 'tiket' => 'FOMO-3XJ8QZ', 'email' => 'bagas.samudra@mail.com', 'waktu' => 'Belum Hadir', 'status' => 'belum'],
        ['inisial' => 'SN', 'nama' => 'Siti Nurhaliza', 'tiket' => 'FOMO-7WQ1A4', 'email' => 'siti.nurhaliza@mail.com', 'waktu' => 'Hadir: 15:09 WIB', 'status' => 'hadir'],
        ['inisial' => 'DK', 'nama' => 'Dinda Kirana', 'tiket' => 'FOMO-5P1L2N', 'email' => 'dinda.kirana@mail.com', 'waktu' => 'Hadir: 15:02 WIB', 'status' => 'hadir'],
        ['inisial' => 'AR', 'nama' => 'Anindya Razanati', 'tiket' => 'FOMO-8T3X4K', 'email' => 'anindya.razanati@mail.com', 'waktu' => 'Hadir: 14:58 WIB', 'status' => 'hadir'],
    ];
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FOMO - Absen Peserta (Host)</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="flex min-h-screen flex-col bg-[#F8F9FA] font-['Plus_Jakarta_Sans'] text-[#333] antialiased">
    
    {{-- NAVBAR --}}
    @include('penyelenggara.navbar-penyelenggara', ['menuAktif' => 'peserta'])

    <main class="mx-auto w-full max-w-[1280px] flex-1 px-4 py-8 sm:px-8">
        
        {{-- HEADER HALAMAN --}}
        <div class="mb-6 flex flex-col justify-between gap-4 md:flex-row md:items-start">
            <div>
                <h1 class="text-[28px] font-extrabold tracking-tight text-[#1A1A1A]">Peserta Kegiatan</h1>
                <p class="mt-1 text-sm text-gray-500">Cari peserta berdasarkan nama lengkap atau nomor registrasi tiket, lalu tandai kehadiran secara instan tanpa antre.</p>
            </div>

            {{-- KARTU INFO KEGIATAN --}}
            <div class="flex items-center gap-4 rounded-xl border border-gray-200 bg-white p-3 pr-5 shadow-sm">
                <div class="flex flex-col">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-gray-400">Kegiatan Aktif Terpilih</span>
                    {{-- Mengambil data dari $kegiatan yang dikirim via Route --}}
                    <span class="text-sm font-bold text-[#1A1A1A]">{{ $kegiatan['judul'] ?? 'Judul Kegiatan' }}</span>
                    <span class="text-xs text-gray-500">📍 {{ $kegiatan['tanggal'] ?? 'Tanggal' }} • {{ $kegiatan['lokasi'] ?? 'Lokasi' }}</span>
                </div>
                <a href="{{ route('penyelenggara.kegiatan') }}" class="ml-4 flex items-center gap-1 rounded-lg bg-gray-100 px-3 py-2 text-xs font-semibold text-gray-700 hover:bg-gray-200">
                    🔄 Ganti Kegiatan
                </a>
            </div>
        </div>

        {{-- BANNER PENGINGAT --}}
        <div class="mb-8 flex flex-col items-start justify-between gap-4 rounded-2xl border border-[#FCE1E4] bg-[#FFF0F1] p-5 sm:flex-row sm:items-center">
            <div class="flex items-start gap-4">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-white shadow-sm">
                    <span class="text-lg">📢</span>
                </div>
                <div>
                    <p class="text-sm font-bold text-[#720011]">Kirim Pengingat H-1 (Broadcast Reminder)</p>
                    <p class="mt-1 text-xs text-[#720011]/80 max-w-2xl">Kirim pengingat Email & Notifikasi Aplikasi otomatis ke peserta terdaftar. Isi email: waktu, lokasi, dan persiapannya.</p>
                </div>
            </div>
            <button type="button" class="whitespace-nowrap rounded-lg bg-[#720011] px-4 py-2.5 text-xs font-semibold text-white hover:bg-[#5a000d]">
                ✉️ Kirim Pengingat H-1 ke Semua Peserta
            </button>
        </div>

        {{-- KONTEN UTAMA (KIRI & KANAN) --}}
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            
            {{-- KOLOM KIRI (2/3) --}}
            <div class="space-y-6 lg:col-span-2">
                
                {{-- PENCARIAN & FILTER --}}
                <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                    <div class="relative">
                        <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">🔍</span>
                        <input type="text" id="inputCari" placeholder="Cari nama peserta atau nomor registrasi..." class="w-full rounded-xl border border-gray-200 bg-gray-50 py-3 pl-10 pr-4 text-sm outline-none focus:border-[#720011] focus:bg-white">
                    </div>
                    
                    <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
                        <div class="flex flex-wrap gap-2">
                            <button class="rounded-full bg-[#720011] px-4 py-1.5 text-xs font-semibold text-white">Semua Peserta ({{ count($peserta) }})</button>
                            <button class="rounded-full border border-gray-200 px-4 py-1.5 text-xs font-semibold text-gray-600 hover:bg-gray-50">Belum Hadir</button>
                            <button class="rounded-full border border-gray-200 px-4 py-1.5 text-xs font-semibold text-gray-600 hover:bg-gray-50">Sudah Hadir</button>
                        </div>
                        <span class="text-xs font-medium text-gray-400">Menampilkan {{ count($peserta) }} peserta terdaftar</span>
                    </div>
                </div>

                {{-- DAFTAR PESERTA --}}
                <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                    <h2 class="mb-4 flex items-center gap-2 text-base font-bold text-[#1A1A1A]">👥 Daftar Peserta & Presensi Cepat</h2>
                    
                    <div class="space-y-3" id="daftarPeserta">
                        @forelse ($peserta as $p)
                            <div class="peserta-item flex flex-col items-start justify-between gap-3 rounded-xl border border-gray-100 bg-[#F8F9FA] p-4 sm:flex-row sm:items-center" data-nama="{{ strtolower($p['nama']) }}" data-tiket="{{ strtolower($p['tiket']) }}">
                                <div class="flex items-center gap-4">
                                    <div class="flex h-10 w-10 items-center justify-center rounded-full font-bold {{ $p['status'] === 'hadir' ? 'bg-[#FCE1E4] text-[#720011]' : 'bg-[#E5E7EB] text-gray-600' }}">
                                        {{ $p['inisial'] }}
                                    </div>
                                    <div>
                                        <p class="text-sm font-bold text-[#1A1A1A]">{{ $p['nama'] }}</p>
                                        <p class="text-xs text-gray-500">{{ $p['tiket'] }}</p>
                                        <p class="text-[10px] text-gray-400">{{ $p['email'] }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-4 self-end sm:self-auto">
                                    <span class="waktu-kehadiran text-xs {{ $p['status'] === 'hadir' ? 'font-semibold text-[#1A1A1A]' : 'text-gray-400' }}">{{ $p['waktu'] }}</span>
                                    
                                    @if($p['status'] === 'hadir')
                                        <button type="button" class="btn-status flex items-center gap-1 rounded-full border border-green-200 bg-green-50 px-3 py-1.5 text-[11px] font-bold text-green-700 cursor-default">
                                            ✓ Sudah Hadir
                                        </button>
                                    @else
                                        <button type="button" onclick="tandaiHadir(this)" class="btn-status flex items-center gap-1 rounded-full border border-gray-300 bg-white px-3 py-1.5 text-[11px] font-bold text-gray-600 hover:bg-gray-50 transition-colors">
                                            ✓ Tandai Hadir
                                        </button>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="py-8 text-center text-sm text-gray-500">
                                Belum ada peserta yang terdaftar di kegiatan ini.
                            </div>
                        @endforelse
                    </div>

                    {{-- PAGINATION --}}
                    <div class="mt-6 flex items-center justify-between border-t border-gray-100 pt-4">
                        <span class="text-xs text-gray-500">Menampilkan {{ count($peserta) }} dari {{ count($peserta) }} peserta terdaftar</span>
                        <div class="flex items-center gap-3">
                            <button class="text-xs font-semibold text-gray-400 hover:text-gray-600">Sebelumnya</button>
                            <span class="flex h-6 w-6 items-center justify-center rounded bg-gray-100 text-xs font-bold text-gray-700">1</span>
                            <button class="text-xs font-semibold text-[#720011] hover:underline">Berikutnya</button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- KOLOM KANAN (1/3) --}}
            <div class="space-y-6 lg:col-span-1">
                
                {{-- RINGKASAN PRESENSI --}}
                <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                    <div class="mb-4 flex items-center justify-between">
                        <h2 class="text-base font-bold text-[#1A1A1A]">Ringkasan Presensi Kegiatan</h2>
                        <span class="text-[10px] font-semibold text-gray-400">Update Real-time</span>
                    </div>
                    <p class="mb-4 text-xs text-gray-500">Data kehadiran langsung terisi secara otomatis.</p>

                    <div class="grid grid-cols-3 gap-2 text-center">
                        <div class="rounded-xl bg-gray-50 p-3">
                            <p class="text-[10px] font-semibold text-gray-500">Total Terdaftar</p>
                            <p class="mt-1 text-xl font-extrabold text-[#1A1A1A]">{{ count($peserta) }}</p>
                            <p class="text-[9px] text-gray-400">Kuota {{ $kegiatan['kuota'] ?? 50 }} Peserta</p>
                        </div>
                        <div class="rounded-xl bg-[#FFF0F1] p-3">
                            <p class="text-[10px] font-semibold text-[#720011]">Sudah Hadir</p>
                            <p class="mt-1 text-xl font-extrabold text-[#720011]">{{ collect($peserta)->where('status', 'hadir')->count() }}</p>
                            <p class="text-[9px] text-[#720011]/70">Peserta Hadir</p>
                        </div>
                        <div class="rounded-xl bg-gray-50 p-3">
                            <p class="text-[10px] font-semibold text-gray-500">Sisa Belum Hadir</p>
                            <p class="mt-1 text-xl font-extrabold text-[#1A1A1A]">{{ collect($peserta)->where('status', 'belum')->count() }}</p>
                            <p class="text-[9px] text-gray-400">Menunggu Check-in</p>
                        </div>
                    </div>

                    <div class="mt-6">
                        <div class="mb-2 flex justify-between text-xs font-semibold text-[#1A1A1A]">
                            <span>Kapasitas Check-in</span>
                            <span>
                                @php
                                    $total = count($peserta);
                                    $hadir = collect($peserta)->where('status', 'hadir')->count();
                                    $persen = $total > 0 ? round(($hadir / $total) * 100, 2) : 0;
                                @endphp
                                {{ $persen }}%
                            </span>
                        </div>
                        <div class="h-2 w-full overflow-hidden rounded-full bg-gray-100">
                            <div class="h-full rounded-full bg-[#720011]" style="width: {{ $persen }}%"></div>
                        </div>
                    </div>
                </div>

                {{-- TIPS / INFORMASI --}}
                <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                    <div class="flex items-start gap-3">
                        <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-blue-50 text-blue-600">
                            💡
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-[#1A1A1A]">Tips Presensi Cepat & Akurat untuk Petugas Lapangan</h3>
                            <p class="mt-2 text-xs leading-relaxed text-gray-500">
                                Gunakan kolom pencarian cepat untuk mencari nama atau 4 digit kode tiket. Tekan tombol "Tandai Hadir" untuk mencatat kehadiran secara sekaligus tanpa antre.
                            </p>
                            <button type="button" class="mt-4 w-full rounded-xl border border-gray-200 py-2.5 text-xs font-semibold text-gray-700 hover:bg-gray-50">
                                📥 Unduh Laporan Kehadiran Sementara (CSV)
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    {{-- FOOTER --}}
    <footer class="mt-10 bg-[#720011] py-10 text-white">
        <div class="mx-auto flex max-w-[1280px] flex-col justify-between gap-6 px-6 sm:px-8 md:flex-row md:items-center">
            <div>
                <img src="{{ asset('images/logo-fomo.png') }}" alt="FOMO" class="h-6 w-auto brightness-0 invert">
                <p class="mt-2 text-[10px] text-white/70">Platform Kegiatan Komunitas</p>
            </div>
            <nav class="flex flex-wrap gap-6 text-[11px] text-white/80">
                <a href="#" class="hover:text-white">Bantuan</a>
                <a href="#" class="hover:text-white">Syarat &amp; Ketentuan</a>
                <a href="#" class="hover:text-white">Kebijakan Privasi</a>
            </nav>
        </div>
        <div class="mx-auto mt-8 flex max-w-[1280px] flex-col justify-between gap-4 border-t border-white/10 px-6 pt-6 text-[10px] text-white/60 sm:flex-row sm:px-8">
            <p>© {{ date('Y') }} FOMO Inc. Hak cipta dilindungi.</p>
            <p class="inline-flex items-center gap-1.5">
                Dirancang untuk Penyelenggara &amp; Komunitas Kegiatan
            </p>
        </div>
    </footer>

    <script>
        // Fungsi untuk mengubah tombol "Tandai Hadir" menjadi "Sudah Hadir"
        function tandaiHadir(btn) {
            // Ubah class tombol
            btn.className = 'btn-status flex items-center gap-1 rounded-full border border-green-200 bg-green-50 px-3 py-1.5 text-[11px] font-bold text-green-700 cursor-default';
            btn.innerHTML = '✓ Sudah Hadir';
            btn.removeAttribute('onclick');

            // Ubah teks waktu kehadiran di sebelah kirinya
            const container = btn.closest('.peserta-item');
            const waktu = container.querySelector('.waktu-kehadiran');
            
            const now = new Date();
            const jam = String(now.getHours()).padStart(2, '0');
            const menit = String(now.getMinutes()).padStart(2, '0');
            
            waktu.textContent = `Hadir: ${jam}:${menit} WIB`;
            waktu.classList.remove('text-gray-400');
            waktu.classList.add('font-semibold', 'text-[#1A1A1A]');

            // Ubah warna avatar/inisial
            const avatar = container.querySelector('.flex.h-10.w-10');
            avatar.classList.remove('bg-[#E5E7EB]', 'text-gray-600');
            avatar.classList.add('bg-[#FCE1E4]', 'text-[#720011]');
        }

        // Fitur Pencarian Cepat
        document.getElementById('inputCari').addEventListener('input', function(e) {
            const kataKunci = e.target.value.toLowerCase();
            const items = document.querySelectorAll('.peserta-item');
            
            items.forEach(item => {
                const nama = item.dataset.nama;
                const tiket = item.dataset.tiket;
                
                if (nama.includes(kataKunci) || tiket.includes(kataKunci)) {
                    item.style.display = 'flex';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    </script>
</body>
</html>