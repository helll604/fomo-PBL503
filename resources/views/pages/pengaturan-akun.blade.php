@php
    // Data akun dari session login (sesuaikan key dengan isi session('user') milikmu)
    $user = session('user');
    $nama = data_get($user, 'nama') ?? data_get($user, 'name') ?? 'Peserta FOMO';
    $email = data_get($user, 'email') ?? '-';
    $telepon = data_get($user, 'telepon') ?? '';
    $domisili = data_get($user, 'domisili') ?? '';

    $inisial = collect(explode(' ', trim($nama)))
        ->filter()
        ->take(2)
        ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))
        ->implode('');

    // Kumpulan path ikon (SVG outline)
    $ic = [
        'user' => 'M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.118a7.5 7.5 0 0115 0',
        'keluar' => 'M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75',
        'kamera' => 'M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316zM16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0z',
        'identitas' => 'M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5zm6-10.125a1.875 1.875 0 11-3.75 0 1.875 1.875 0 013.75 0zm1.294 6.336a6.721 6.721 0 01-3.17.789 6.721 6.721 0 01-3.168-.789 3.376 3.376 0 016.338 0z',
        'gembok' => 'M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z',
        'telepon' => 'M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z',
        'tautan' => 'M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244',
        'peringatan' => 'M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.008v.008H12v-.008z',
        'tutup' => 'M6 18L18 6M6 6l12 12',
    ];

    $ikon = function ($nama, $kelas = 'h-4 w-4', $tebal = '1.8') use ($ic) {
        if (! isset($ic[$nama])) {
            return '';
        }

        return '<svg class="' . $kelas . '" fill="none" stroke="currentColor" stroke-width="' . $tebal . '" viewBox="0 0 24 24">'
            . '<path stroke-linecap="round" stroke-linejoin="round" d="' . $ic[$nama] . '"/></svg>';
    };

    // Kelas bersama untuk kolom isian
    $kelasInput = 'w-full rounded-lg border border-[#F8DDE1] bg-white px-3.5 py-2.5 text-sm text-[#4A0510] outline-none transition placeholder:text-[#E3A3B0] focus:border-[#75000F] focus:ring-2 focus:ring-[#75000F]/15';
    $kelasLabel = 'mb-1.5 block text-xs font-semibold text-[#4A0510]';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pengaturan Akun - FOMO</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        @keyframes modalMasuk {
            from { opacity: 0; transform: translateY(12px) scale(0.96); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }
    </style>
</head>
<body class="flex min-h-screen flex-col bg-[#FFE9EB] font-['Plus_Jakarta_Sans'] text-[#4A0510] antialiased">

    {{-- NAVBAR --}}
    <header class="bg-[#FFF0F1]">
        @include('partials.navbar-peserta')
    </header>

    {{-- KONTEN --}}
    <main class="flex-1 px-4 py-10">
        <div class="mx-auto flex w-full max-w-[992px] flex-col gap-6">

            {{-- Judul halaman --}}
            <div>
                <h1 class="text-[32px] font-extrabold leading-tight tracking-tight text-[#75000F]">Pengaturan Akun</h1>
                <p class="mt-1.5 text-[13px] text-[#9B2C4A]">
                    Kelola informasi profil pribadi, kontak, identitas, dan preferensi akunmu dalam satu tempat.
                </p>
            </div>

            @if (session('sukses'))
                <div class="rounded-xl bg-[#D9F7E6] px-4 py-3 text-xs font-semibold text-[#1E7A4C]">
                    {{ session('sukses') }}
                </div>
            @endif

            {{-- Dua kolom: menu navigasi + isi --}}
            <div class="grid grid-cols-1 gap-4 lg:grid-cols-12">

                {{-- ===== MENU NAVIGASI ===== --}}
                <aside class="lg:col-span-3">
                    <div class="rounded-2xl bg-white p-4 shadow-sm">
                        <p class="px-1 text-[9px] font-bold uppercase tracking-widest text-[#9B2C4A]">Menu navigasi</p>

                        <nav class="mt-3 space-y-2">
                            <a href="{{ route('akun') }}" aria-current="page"
                               class="flex items-center justify-between rounded-lg bg-[#FFE9EB] px-3 py-2.5 text-[13px] font-bold text-[#75000F]">
                                <span class="flex items-center gap-2.5">
                                    {!! $ikon('user', 'h-4 w-4', '2') !!}
                                    Profil
                                </span>
                                <span class="h-1.5 w-1.5 rounded-full bg-[#75000F]"></span>
                            </a>

                            <div class="border-t border-[#F7E4E7]"></div>

                            <button type="button" id="btnKeluar"
                                    class="flex w-full items-center gap-2.5 rounded-lg px-3 py-2.5 text-left text-[13px] font-semibold text-[#75000F] transition hover:bg-[#FFF0F1]">
                                {!! $ikon('keluar', 'h-4 w-4') !!}
                                Keluar
                            </button>
                        </nav>
                    </div>
                </aside>

                {{-- ===== INFORMASI PROFIL ===== --}}
                <section class="lg:col-span-9">
                    <form action="{{ route('akun.update') }}" method="POST" enctype="multipart/form-data"
                          class="rounded-2xl bg-[#FFF8F7] p-5 shadow-sm sm:p-6">
                        @csrf

                        <h2 class="text-lg font-extrabold text-[#75000F]">Informasi Profil</h2>

                        {{-- Foto profil --}}
                        <div class="mt-4 flex flex-col gap-4 rounded-xl bg-[#FFF0F1] p-3 sm:flex-row sm:items-center">
                            <div class="relative h-[84px] w-[84px] shrink-0">
                                <div id="avatarInisial"
                                     class="flex h-full w-full items-center justify-center rounded-full bg-[#75000F] text-2xl font-bold text-white">
                                    {{ $inisial }}
                                </div>
                                <img id="avatarFoto" src="" alt="Foto profil"
                                     class="hidden h-full w-full rounded-full object-cover">

                                <span class="absolute bottom-0 right-0 flex h-6 w-6 items-center justify-center rounded-full border-2 border-white bg-[#75000F] text-white">
                                    {!! $ikon('kamera', 'h-3 w-3') !!}
                                </span>
                            </div>

                            <div class="min-w-0">
                                <div class="flex items-center gap-3">
                                    <button type="button" id="btnGantiFoto"
                                            class="rounded-full bg-white px-4 py-1.5 text-[11px] font-semibold text-[#4A0510] shadow-sm transition hover:bg-[#FFF8F7]">
                                        Ganti Foto
                                    </button>
                                    <button type="button" id="btnHapusFoto"
                                            class="text-[11px] font-semibold text-[#75000F] transition hover:underline">
                                        Hapus Foto
                                    </button>
                                </div>

                                <p class="mt-2 text-[11px] leading-relaxed text-[#9B2C4A]">
                                    Format file didukung: JPG, PNG, atau GIF (Maks. 5MB). Dianjurkan resolusi minimal 400×400 piksel dengan rasio aspek 1:1.
                                </p>
                                <p id="pesanFoto" class="mt-1 hidden text-[11px] font-semibold text-[#B4002B]"></p>

                                <input type="file" id="inputFoto" name="foto" accept="image/jpeg,image/png,image/gif" class="hidden">
                            </div>
                        </div>

                        {{-- Isian --}}
                        <div class="mt-5 grid grid-cols-1 gap-x-4 gap-y-4 sm:grid-cols-2">

                            {{-- Nama lengkap --}}
                            <div>
                                <label for="nama" class="{{ $kelasLabel }}">Nama Lengkap</label>
                                <div class="relative">
                                    <input type="text" id="nama" name="nama" value="{{ old('nama', $nama) }}" class="{{ $kelasInput }} pr-10">
                                    <span class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-[#E58BA0]">
                                        {!! $ikon('identitas', 'h-4 w-4') !!}
                                    </span>
                                </div>
                            </div>

                            {{-- Email (hanya baca) --}}
                            <div>
                                <label for="email" class="{{ $kelasLabel }}">Alamat Email</label>
                                <div class="relative">
                                    <input type="email" id="email" value="{{ $email }}" readonly
                                           class="w-full cursor-not-allowed rounded-lg border border-transparent bg-[#FFE4E6]/60 px-3.5 py-2.5 pr-10 text-sm text-[#9B2C4A] outline-none">
                                    <span class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-[#E58BA0]">
                                        {!! $ikon('gembok', 'h-4 w-4') !!}
                                    </span>
                                </div>
                            </div>

                            {{-- Nomor handphone --}}
                            <div class="sm:col-span-2">
                                <label for="telepon" class="{{ $kelasLabel }}">Nomor Handphone (WhatsApp Aktif)</label>
                                <div class="flex gap-2">
                                    <span class="flex shrink-0 items-center rounded-lg border border-[#F8DDE1] bg-white px-3.5 text-sm font-semibold text-[#4A0510]">+62</span>
                                    <div class="relative flex-1">
                                        <input type="tel" id="telepon" name="telepon" value="{{ old('telepon', $telepon) }}"
                                               placeholder="812-3456-7890" inputmode="numeric"
                                               class="{{ $kelasInput }} pr-10">
                                        <span class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-[#E58BA0]">
                                            {!! $ikon('telepon', 'h-4 w-4') !!}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            {{-- Kata sandi --}}
                            <div>
                                <label for="sandi" class="{{ $kelasLabel }}">Kata Sandi</label>
                                <input type="password" id="sandi" name="sandi" placeholder="••••••••" autocomplete="current-password" class="{{ $kelasInput }}">
                            </div>

                            <div>
                                <label for="sandi_baru" class="{{ $kelasLabel }}">Kata Sandi baru</label>
                                <input type="password" id="sandi_baru" name="sandi_baru" placeholder="Minimal 8 karakter" autocomplete="new-password" class="{{ $kelasInput }}">
                            </div>

                          
                            {{-- Domisili --}}
                            <div class="sm:col-span-2">
                                <label for="domisili" class="{{ $kelasLabel }}">
                                    Domisili
                                </label>
                                 <div class="relative">
                                    <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-[#E58BA0]">
                                        {!! $ikon('identitas', 'h-4 w-4') !!}
                                    </span>
                                    <input
                                     type="text"
                                     id="domisili"
                                     name="domisili"
                                     value="{{ old('domisili', $domisili) }}"
                                     placeholder="Masukkan kota atau kabupaten domisili"
                                     class="{{ $kelasInput }} pl-10"
                                     >
                                    </div>
                                     @error('domisili')
                                     <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                     @enderror
                                    </div>

                        {{-- Aksi --}}
                        <div class="mt-6 flex items-center justify-end gap-4">
                            <button type="reset" id="btnBatal"
                                    class="text-xs font-semibold text-[#75000F] transition hover:underline">
                                Batal
                            </button>
                            <button type="submit"
                                    class="rounded-full bg-[#75000F] px-6 py-2.5 text-xs font-semibold text-white shadow-[0_8px_20px_rgba(117,0,15,0.25)] transition hover:bg-[#5E000C]">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </section>
            </div>
        </div>
    </main>

    {{-- FOOTER --}}
    <footer class="bg-[#75000F] text-white">
        <div class="mx-auto grid w-full max-w-[1800px] grid-cols-1 gap-8 px-6 pt-12 md:grid-cols-[1.4fr_1fr_1fr] md:px-[6%]">
            <div>
                <p class="text-2xl font-extrabold tracking-tight">FOMO</p>
                <p class="mt-3 max-w-xs text-xs leading-relaxed text-[#FBD5DD]">
                    Platform pengalaman komunitas, perjumpaan sosial, dan agenda acara terkurasi untuk menghubungkan kreator dan audiens.
                </p>
            </div>

            <div class="text-xs">
                <p class="font-bold">Navigasi</p>
                <ul class="mt-3 space-y-2 text-[#FBD5DD]">
                    <li><a href="{{ route('home') }}" class="hover:text-white">Beranda</a></li>
                    <li><a href="{{ route('jelajah') }}" class="hover:text-white">Jelajah Kegiatan</a></li>
                    <li><a href="#" class="hover:text-white">Direktori Komunitas</a></li>
                    <li><a href="{{ route('tiket.saya') }}" class="hover:text-white">Kegiatan Saya</a></li>
                </ul>
            </div>

            <div class="text-xs">
                <p class="font-bold">Pusat Bantuan</p>
                <ul class="mt-3 space-y-2 text-[#FBD5DD]">
                    <li><a href="#" class="hover:text-white">Panduan Host</a></li>
                    <li><a href="#" class="hover:text-white">Kebijakan Privasi</a></li>
                    <li><a href="#" class="hover:text-white">Syarat &amp; Ketentuan</a></li>
                    <li><a href="#" class="hover:text-white">Hubungi Kami</a></li>
                </ul>
            </div>
        </div>

        <div class="mx-auto flex w-full max-w-[1800px] flex-col gap-1 px-6 py-8 text-[11px] text-[#FBD5DD] sm:flex-row sm:justify-between md:px-[6%]">
            <p>© {{ date('Y') }} FOMO Platform. Seluruh hak cipta dilindungi.</p>
            <p>Dibuat untuk ekosistem komunitas dan sosial.</p>
        </div>
    </footer>

    {{-- ===== MODAL KONFIRMASI KELUAR ===== --}}
    <div id="modalKeluar"
         class="fixed inset-0 z-50 hidden items-center justify-center bg-[#4A0510]/60 px-4 backdrop-blur-sm"
         role="dialog" aria-modal="true" aria-labelledby="judulKeluar">

        <div class="relative w-full max-w-[380px] animate-[modalMasuk_0.2s_ease-out] rounded-2xl bg-white px-6 pb-6 pt-8 text-center shadow-2xl">

            <button type="button" data-tutup-modal aria-label="Tutup"
                    class="absolute right-3 top-3 flex h-7 w-7 items-center justify-center rounded-full bg-[#FFE4E6] text-[#75000F] transition hover:bg-[#FBD5DD]">
                {!! $ikon('tutup', 'h-3.5 w-3.5', '2') !!}
            </button>

            <span class="mx-auto flex h-11 w-11 items-center justify-center rounded-full bg-[#FFE4E6] text-[#75000F]">
                {!! $ikon('peringatan', 'h-5 w-5') !!}
            </span>

            <h2 id="judulKeluar" class="mt-3 text-base font-semibold text-[#4A0510]">Anda yakin keluar?</h2>
            <p class="mx-auto mt-1.5 max-w-[260px] text-[11px] leading-relaxed text-[#9B2C4A]">
                Kegiatan yang telah di daftarkan tetap aktif dan tidak dapat dibatalkan
            </p>

            <div class="mt-5 grid grid-cols-2 gap-3">
                <button type="button" data-tutup-modal
                        class="rounded-full border border-[#F5C6D0] bg-white py-2.5 text-xs font-semibold text-[#75000F] transition hover:bg-[#FFF0F1]">
                    Tidak
                </button>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="w-full rounded-full bg-[#75000F] py-2.5 text-xs font-semibold text-white transition hover:bg-[#5E000C]">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        // ===== MODAL KELUAR =====
        const modalKeluar = document.getElementById('modalKeluar');

        function bukaModal() {
            modalKeluar.classList.remove('hidden');
            modalKeluar.classList.add('flex');
            document.body.classList.add('overflow-hidden');
        }

        function tutupModal() {
            modalKeluar.classList.add('hidden');
            modalKeluar.classList.remove('flex');
            document.body.classList.remove('overflow-hidden');
        }

        document.getElementById('btnKeluar').addEventListener('click', bukaModal);
        document.querySelectorAll('[data-tutup-modal]').forEach(el => el.addEventListener('click', tutupModal));
        modalKeluar.addEventListener('click', e => { if (e.target === modalKeluar) tutupModal(); });
        document.addEventListener('keydown', e => { if (e.key === 'Escape') tutupModal(); });

        // ===== FOTO PROFIL (pratinjau) =====
        const inputFoto = document.getElementById('inputFoto');
        const avatarFoto = document.getElementById('avatarFoto');
        const avatarInisial = document.getElementById('avatarInisial');
        const pesanFoto = document.getElementById('pesanFoto');
        const tipeBoleh = ['image/jpeg', 'image/png', 'image/gif'];
        const batasUkuran = 5 * 1024 * 1024; // 5 MB

        function tampilkanInisial() {
            avatarFoto.classList.add('hidden');
            avatarFoto.src = '';
            avatarInisial.classList.remove('hidden');
        }

        function tampilkanPesan(teks) {
            pesanFoto.textContent = teks;
            pesanFoto.classList.toggle('hidden', teks === '');
        }

        document.getElementById('btnGantiFoto').addEventListener('click', () => inputFoto.click());

        inputFoto.addEventListener('change', () => {
            const berkas = inputFoto.files[0];
            if (!berkas) return;

            if (!tipeBoleh.includes(berkas.type)) {
                inputFoto.value = '';
                tampilkanPesan('Format file harus JPG, PNG, atau GIF.');
                return;
            }

            if (berkas.size > batasUkuran) {
                inputFoto.value = '';
                tampilkanPesan('Ukuran file maksimal 5MB.');
                return;
            }

            tampilkanPesan('');
            avatarFoto.src = URL.createObjectURL(berkas);
            avatarFoto.classList.remove('hidden');
            avatarInisial.classList.add('hidden');
        });

        document.getElementById('btnHapusFoto').addEventListener('click', () => {
            inputFoto.value = '';
            tampilkanPesan('');
            tampilkanInisial();
        });

        // Batal = kembalikan form & foto ke kondisi awal
        document.getElementById('btnBatal').addEventListener('click', () => {
            tampilkanPesan('');
            tampilkanInisial();
        });
    </script>
</body>
</html>