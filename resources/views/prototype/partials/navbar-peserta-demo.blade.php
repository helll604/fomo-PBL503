@php
    // Data dummy pengganti Auth
    $namaPengguna = 'Alya Putri';
    $emailPengguna = 'alya@demo.com';
    $inisial = 'AP';
    $adaNotifBaru = true;

    // Menu aktif
    $menuAktif = $menuAktif ?? 'beranda';
    $jelajahAktif = $menuAktif === 'jelajah';
    $notifikasiAktif = $menuAktif === 'notifikasi';
    $akunAktif = $menuAktif === 'akun';
@endphp

<header class="relative z-50 bg-[#FFF5F5]">
    <nav class="mx-auto flex w-full max-w-[1800px] items-center justify-between px-4 py-3 sm:px-6 md:px-[6%]">
        {{-- Logo FOMO --}}
        <a href="{{ route('demo.peserta.beranda') }}" class="w-fit shrink-0">
            <img src="{{ asset('images/logo-fomo.png') }}" alt="FOMO" class="h-6 w-auto">
        </a>

        {{-- Menu Desktop --}}
        <ul class="hidden items-center gap-8 text-sm font-medium md:flex">
            <li>
                <a href="{{ route('demo.peserta.beranda') }}"
                   class="{{ $menuAktif === 'beranda' ? 'border-b-2 border-[#75000F] pb-1 font-semibold text-[#75000F]' : 'text-[#9B2C4A]' }} transition hover:text-[#75000F]">
                    Beranda
                </a>
            </li>
            <li>
                <a href="{{ route('demo.peserta.jelajah') }}"
                   class="{{ $jelajahAktif ? 'border-b-2 border-[#75000F] pb-1 font-semibold text-[#75000F]' : 'text-[#9B2C4A]' }} transition hover:text-[#75000F]">
                    Jelajah
                </a>
            </li>
            <li>
                <a href="{{ route('demo.peserta.tiket-saya') }}"
                   class="{{ $menuAktif === 'tiket' ? 'border-b-2 border-[#75000F] pb-1 font-semibold text-[#75000F]' : 'text-[#9B2C4A]' }} transition hover:text-[#75000F]">
                    Tiket Saya
                </a>
            </li>
        </ul>

        {{-- Bagian Kanan --}}
        <div class="flex items-center justify-end gap-2 sm:gap-3">
            {{-- Tombol Menu (HP) --}}
            <button type="button" id="tombolMenu" class="flex h-9 w-9 items-center justify-center rounded-lg text-[#75000F] transition hover:bg-[#FFE4E6] md:hidden" aria-label="Menu">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
            {{-- Notifikasi --}}
            <a href="{{ route('demo.peserta.notifikasi') }}" title="Notifikasi"
               class="relative flex h-9 w-9 shrink-0 items-center justify-center rounded-lg text-[#75000F] transition hover:bg-[#FFE4E6]">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 8a6 6 0 00-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4"/>
                </svg>
                @if ($adaNotifBaru)
                    <span class="absolute right-1.5 top-1.5 h-2 w-2 rounded-full bg-red-500"></span>
                @endif
            </a>

            {{-- Profil --}}
            <div class="relative">
                <button type="button" id="tombolProfil" class="flex items-center gap-1 rounded-full p-0.5">
                    <span class="flex h-7 w-7 items-center justify-center rounded-full bg-[#75000F] text-[10px] font-bold text-white">
                        {{ $inisial }}
                    </span>
                    <svg class="h-3.5 w-3.5 text-[#75000F]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6"/>
                    </svg>
                </button>

                {{-- Dropdown Profil --}}
                <div id="panelProfil" class="absolute right-0 top-11 hidden w-[min(256px,calc(100vw-2rem))] rounded-2xl border border-[#FBD5DD] bg-white p-4 shadow-xl">
                    <p class="font-bold text-[#75000F]">{{ $namaPengguna }}</p>
                    <p class="mt-1 break-all text-xs text-[#9B2C4A]">{{ $emailPengguna }}</p>
                    <span class="mt-2 inline-block rounded-full bg-[#FFE4E6] px-3 py-1 text-[10px] font-semibold capitalize text-[#75000F]">
                        peserta
                    </span>
                    <div class="my-3 border-t border-[#FBD5DD]"></div>
                    <a href="{{ route('demo.peserta.akun') }}"
                       class="block rounded-xl px-3 py-2 text-sm font-semibold text-[#75000F] transition hover:bg-[#FFE4E6] {{ $akunAktif ? 'bg-[#FFE4E6]' : '' }}">
                        Pengaturan Akun
                    </a>
                    <a href="{{ route('demo.index') }}"
                       class="mt-1 block w-full rounded-xl px-3 py-2 text-left text-sm font-semibold text-red-600 transition hover:bg-red-50">
                        Keluar Mode Demo
                    </a>
                </div>
            </div>
        </div>
        {{-- Menu HP --}}
        <div id="panelMenu" class="absolute left-0 right-0 top-full hidden border-t border-[#FBD5DD] bg-[#FFF5F5] px-4 py-3 shadow-md md:hidden">
            <a href="{{ route('demo.peserta.beranda') }}"
            class="block rounded-xl px-3 py-2 text-sm font-semibold {{ $menuAktif === 'beranda' ? 'bg-[#FFE4E6] text-[#75000F]' : 'text-[#9B2C4A]' }}">
                Beranda
            </a>
            <a href="{{ route('demo.peserta.jelajah') }}"
            class="block rounded-xl px-3 py-2 text-sm font-semibold {{ $jelajahAktif ? 'bg-[#FFE4E6] text-[#75000F]' : 'text-[#9B2C4A]' }}">
                Jelajah
            </a>
            <a href="{{ route('demo.peserta.tiket-saya') }}"
            class="block rounded-xl px-3 py-2 text-sm font-semibold {{ $menuAktif === 'tiket' ? 'bg-[#FFE4E6] text-[#75000F]' : 'text-[#9B2C4A]' }}">
                Tiket Saya
            </a>
        </div>
    </nav>
</header>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const btnMenu = document.getElementById('tombolMenu');
    const panelMenu = document.getElementById('panelMenu');
    if (btnMenu && panelMenu) {
    btnMenu.addEventListener('click', function (event) {
        event.stopPropagation();
        panelMenu.classList.toggle('hidden');
    });
    document.addEventListener('click', function (event) {
        if (!panelMenu.contains(event.target) && !btnMenu.contains(event.target)) {
            panelMenu.classList.add('hidden');
        }
    });
}
    const btnProfil = document.getElementById('tombolProfil');
    const panelProfil = document.getElementById('panelProfil');
    if (!btnProfil || !panelProfil) return;

    btnProfil.addEventListener('click', function (event) {
        event.stopPropagation();
        panelProfil.classList.toggle('hidden');
    });

    document.addEventListener('click', function (event) {
        if (!panelProfil.contains(event.target) && !btnProfil.contains(event.target)) {
            panelProfil.classList.add('hidden');
        }
    });
});
</script>