@php
    $nama = Auth::user()->name;
    $email = Auth::user()->email;
    $telepon = Auth::user()->phone;
    $domisili = Auth::user()->address;
    $fotoProfil = Auth::user()->avatar;

    $kata = explode(' ', trim($nama));
        if (count($kata) >= 2) {
            $inisial = mb_strtoupper(mb_substr($kata[0], 0, 1) . mb_substr(end($kata), 0, 1));
        } else {
            $inisial = mb_strtoupper(mb_substr($nama, 0, 2));
        }

    $ic = [
        'user' => 'M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.118a7.5 7.5 0 0115 0',
        'keluar' => 'M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75',
        'galeri' => 'M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z',
        'tempat-sampah' => 'M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0',
    ];

    $ikon = function ($nama, $kelas = 'h-4 w-4', $tebal = '1.8') use ($ic) {
        if (! isset($ic[$nama])) return '';
        return '<svg class="' . $kelas . '" fill="none" stroke="currentColor" stroke-width="' . $tebal . '" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="' . $ic[$nama] . '"/></svg>';
    };

    $kelasInput = 'w-full rounded-lg border border-[#F8DDE1] bg-white px-3.5 py-2.5 text-sm text-[#4A0510] outline-none transition-all duration-300 placeholder:text-[#E3A3B0] hover:border-[#E58BA0] focus:border-[#75000F] focus:ring-4 focus:ring-[#75000F]/10 focus:-translate-y-0.5';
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
        @keyframes slideUp { from { transform: translateY(100%); } to { transform: translateY(0); } }
        .animate-slide-up { animation: slideUp 0.3s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
    </style>
</head>
<body class="flex min-h-screen flex-col bg-[#FFE9EB] font-['Plus_Jakarta_Sans'] text-[#4A0510] antialiased">

    <header class="bg-[#FFF0F1]">
        @include('partials.navbar-peserta')
    </header>

    <main class="flex-1 px-4 py-10">
        <div class="mx-auto flex w-full max-w-[992px] flex-col gap-6">
            <div>
                <h1 class="text-[32px] font-extrabold leading-tight tracking-tight text-[#75000F]">Pengaturan Akun</h1>
                <p class="mt-1.5 text-[13px] text-[#9B2C4A]">Kelola informasi profil pribadi, kontak, identitas, dan preferensi akunmu dalam satu tempat.</p>
            </div>

            @if (session('sukses'))
                <div class="rounded-xl bg-[#D9F7E6] px-4 py-3 text-xs font-semibold text-[#1E7A4C] shadow-sm">{{ session('sukses') }}</div>
            @endif
            @if ($errors->any())
                <div class="rounded-xl bg-[#FDE8E8] px-4 py-3 text-xs font-semibold text-[#B4002B] shadow-sm">
                    <ul class="list-disc pl-4">
                        @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 gap-4 lg:grid-cols-12">
                <aside class="lg:col-span-3">
                    <div class="rounded-2xl bg-white p-4 shadow-sm">
                        <p class="px-1 text-[9px] font-bold uppercase tracking-widest text-[#9B2C4A]">Menu navigasi</p>
                        <nav class="mt-3 space-y-2">
                            <a href="{{ route('akun') }}" class="flex items-center justify-between rounded-lg bg-[#FFE9EB] px-3 py-2.5 text-[13px] font-bold text-[#75000F]">
                                <span class="flex items-center gap-2.5">{!! $ikon('user', 'h-4 w-4', '2') !!} Profil</span>
                                <span class="h-1.5 w-1.5 rounded-full bg-[#75000F]"></span>
                            </a>
                            <div class="border-t border-[#F7E4E7]"></div>
                            <button type="button" id="btnKeluar" class="flex w-full items-center gap-2.5 rounded-lg px-3 py-2.5 text-left text-[13px] font-semibold text-[#75000F] transition hover:bg-[#FFF0F1]">
                                {!! $ikon('keluar', 'h-4 w-4') !!} Keluar
                            </button>
                        </nav>
                    </div>
                </aside>

                <section class="lg:col-span-9">
                    <form id="formProfil" action="{{ route('akun.update') }}" method="POST" enctype="multipart/form-data" class="rounded-2xl bg-[#FFF8F7] p-5 shadow-sm sm:p-6">
                        @csrf
                        {{-- Flag penanda hapus foto --}}
                        <input type="hidden" id="hapusFoto" name="hapus_foto" value="0">

                        <h2 class="text-lg font-extrabold text-[#75000F]">Informasi Profil</h2>

                        <div class="mt-8 flex flex-col items-center gap-6 sm:flex-row sm:items-center sm:gap-8 border-b border-gray-200 pb-8">
                            <div class="relative shrink-0 group cursor-pointer" id="avatarContainer">
                                <div class="h-[110px] w-[110px] overflow-hidden rounded-full border border-gray-200 bg-[#FFE9EB] sm:h-[130px] sm:w-[130px] transition duration-300 group-hover:opacity-80">
                                    @if($fotoProfil)
                                        <img id="avatarFoto" src="{{ asset('storage/avatars/' . $fotoProfil) }}" alt="Foto Profil" class="h-full w-full object-cover">
                                        <div id="avatarInisial" class="hidden h-full w-full items-center justify-center bg-[#75000F] text-3xl font-bold text-white">
                                            {{ $inisial }}
                                        </div>
                                    @else
                                        <img id="avatarFoto" src="" alt="Foto Profil" class="hidden h-full w-full object-cover">
                                        <div id="avatarInisial" class="flex h-full w-full items-center justify-center bg-[#75000F] text-3xl font-bold text-white">
                                            {{ $inisial }}
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="flex flex-col items-center sm:items-start text-center sm:text-left">
                                <h3 class="text-2xl font-bold text-[#4A0510]">{{ Str::before($email, '@') }}</h3>
                                <p class="text-sm text-[#9B2C4A] mt-1">{{ $email }}</p>
                                <button type="button" id="btnEditFoto" class="mt-2 text-sm font-semibold text-[#0095F6] hover:text-[#0077C5] transition">
                                    Edit Profil
                                </button>
                            </div>
                        </div>

                        <div class="mt-5 grid grid-cols-1 gap-x-4 gap-y-4 sm:grid-cols-2">
                            <div>
                                <label for="name" class="{{ $kelasLabel }}">Nama Lengkap</label>
                                <input type="text" id="name" name="name" value="{{ old('name', $nama) }}" class="{{ $kelasInput }}">
                            </div>
                            <div>
                                <label for="email" class="{{ $kelasLabel }}">Alamat Email</label>
                                <input type="email" id="email" value="{{ $email }}" readonly class="w-full cursor-not-allowed rounded-lg border border-transparent bg-[#FFE4E6]/60 px-3.5 py-2.5 text-sm text-[#9B2C4A] outline-none">
                            </div>
                            <div class="sm:col-span-2">
                                <label for="phone" class="{{ $kelasLabel }}">Nomor Handphone (WhatsApp Aktif)</label>
                                <div class="flex gap-2">
                                    <span class="flex shrink-0 items-center rounded-lg border border-[#F8DDE1] bg-white px-3.5 text-sm font-semibold text-[#4A0510]">+62</span>
                                    <input type="tel" id="phone" name="phone" value="{{ old('phone', $telepon) }}" placeholder="812-3456-7890" class="{{ $kelasInput }}">
                                </div>
                            </div>
                            <div>
                                <label for="password" class="{{ $kelasLabel }}">Kata Sandi Baru (Opsional)</label>
                                <input type="password" id="password" name="password" placeholder="Minimal 8 karakter" class="{{ $kelasInput }}">
                            </div>
                            <div>
                                <label for="password_confirmation" class="{{ $kelasLabel }}">Konfirmasi Kata Sandi</label>
                                <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ulangi kata sandi baru" class="{{ $kelasInput }}">
                            </div>
                            <div class="sm:col-span-2">
                                <label for="address" class="{{ $kelasLabel }}">Domisili</label>
                                <input type="text" id="address" name="address" value="{{ old('address', $domisili) }}" placeholder="Masukkan kota atau kabupaten domisili" class="{{ $kelasInput }}">
                            </div>
                        </div>

                        <div class="mt-8 flex items-center justify-end gap-4">
                            <button type="reset" id="btnBatal" class="text-xs font-semibold text-[#75000F] transition hover:underline">Batal</button>
                            <button type="submit" class="rounded-full bg-[#75000F] px-6 py-2.5 text-xs font-semibold text-white shadow-[0_8px_20px_rgba(117,0,15,0.25)] transition hover:bg-[#5E000C]">Simpan Perubahan</button>
                        </div>
                    </form>
                </section>
            </div>
        </div>
    </main>

    {{-- BOTTOM SHEET --}}
    <div id="bottomSheet" class="fixed inset-0 z-50 hidden items-end justify-center bg-black/60 backdrop-blur-sm sm:items-center">
        <div class="w-full max-w-[400px] rounded-t-3xl bg-white sm:rounded-2xl animate-slide-up overflow-hidden">
            <div class="flex justify-center pt-3 pb-2"><div class="h-1 w-10 rounded-full bg-gray-300"></div></div>
            <div class="flex flex-col px-4 pb-6">
                <button type="button" id="btnPilihGaleri" class="flex items-center gap-4 rounded-lg py-4 px-2 hover:bg-gray-50 transition text-left">
                    <span class="flex h-10 w-10 items-center justify-center rounded-full bg-gray-100 text-gray-700">{!! $ikon('galeri', 'h-5 w-5') !!}</span>
                    <span class="text-[15px] font-medium text-gray-800">Unggah Foto Baru</span>
                </button>

                <div class="my-1 border-t border-gray-100"></div>
                <button type="button" id="btnHapusFoto" class="flex items-center gap-4 rounded-lg py-4 px-2 hover:bg-red-50 transition text-left">
                    <span class="flex h-10 w-10 items-center justify-center rounded-full bg-red-100 text-red-500">{!! $ikon('tempat-sampah', 'h-5 w-5') !!}</span>
                    <span class="text-[15px] font-medium text-red-500">Hapus Foto</span>
                </button>
            </div>
        </div>
    </div>

    {{-- Input file tersembunyi, ada DI DALAM form --}}
    <template id="templateInputFile">
        <input type="file" name="avatar" accept="image/jpeg,image/png,image/jpg,image/gif" style="display:none;">
    </template>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const btnEditFoto      = document.getElementById('btnEditFoto');
            const avatarContainer  = document.getElementById('avatarContainer');
            const bottomSheet      = document.getElementById('bottomSheet');
            const btnPilihGaleri   = document.getElementById('btnPilihGaleri');
            const btnHapusFoto     = document.getElementById('btnHapusFoto');
            const btnBatal         = document.getElementById('btnBatal');

            const avatarFoto       = document.getElementById('avatarFoto');
            const avatarInisial    = document.getElementById('avatarInisial');
            const formProfil       = document.getElementById('formProfil');
            const hapusFotoInput   = document.getElementById('hapusFoto');
            const templateInput    = document.getElementById('templateInputFile');

            let inputFotoDinamis = null;

            const bukaSheet  = () => { bottomSheet.classList.remove('hidden'); bottomSheet.classList.add('flex'); };
            const tutupSheet = () => { bottomSheet.classList.add('hidden'); bottomSheet.classList.remove('flex'); };

            btnEditFoto.addEventListener('click', bukaSheet);
            avatarContainer.addEventListener('click', bukaSheet);
            bottomSheet.addEventListener('click', (e) => { if (e.target === bottomSheet) tutupSheet(); });

            // --- 1. PILIH DARI GALERI ---
            btnPilihGaleri.addEventListener('click', function () {
                tutupSheet();

                if (inputFotoDinamis) {
                    inputFotoDinamis.remove();
                    inputFotoDinamis = null;
                }

                inputFotoDinamis = templateInput.content.firstElementChild.cloneNode(true);
                formProfil.appendChild(inputFotoDinamis);

                inputFotoDinamis.addEventListener('change', function () {
                    const file = this.files[0];
                    if (!file) return;

                    hapusFotoInput.value = '0';

                    avatarFoto.src = URL.createObjectURL(file);
                    avatarFoto.classList.remove('hidden');
                    
                    avatarInisial.classList.add('hidden');
                    avatarInisial.classList.remove('flex'); // Pastikan flex dihapus saat foto muncul

                    tutupSheet();
                });

                inputFotoDinamis.click();
            });

            // --- 2. HAPUS FOTO ---
            btnHapusFoto.addEventListener('click', function (e) {
                e.stopPropagation();

                hapusFotoInput.value = '1';

                if (inputFotoDinamis) {
                    inputFotoDinamis.remove();
                    inputFotoDinamis = null;
                }

                avatarFoto.src = '';
                avatarFoto.classList.add('hidden');
                
                avatarInisial.classList.remove('hidden');
                avatarInisial.classList.add('flex'); // KUNCI UTAMANYA: Paksa jadi flex agar teks ke tengah

                tutupSheet();
            });

            // --- 3. BATAL / RESET ---
            btnBatal.addEventListener('click', function () {
                hapusFotoInput.value = '0';

                if (inputFotoDinamis) {
                    inputFotoDinamis.remove();
                    inputFotoDinamis = null;
                }

                @if($fotoProfil)
                    avatarFoto.src = "{{ asset('storage/avatars/' . $fotoProfil) }}";
                    avatarFoto.classList.remove('hidden');
                    avatarInisial.classList.add('hidden');
                    avatarInisial.classList.remove('flex');
                @else
                    avatarFoto.src = '';
                    avatarFoto.classList.add('hidden');
                    avatarInisial.classList.remove('hidden');
                    avatarInisial.classList.add('flex'); // Pastikan flex ditambahkan saat reset ke inisial
                @endif
            });
        });
    </script>
</body>
</html>