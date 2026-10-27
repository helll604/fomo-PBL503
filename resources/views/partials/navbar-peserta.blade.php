
@php
    /*
    |--------------------------------------------------------------------------
    | MENU AKTIF
    |--------------------------------------------------------------------------
    */

    $dariNotifikasi = request()->query('sumber') === 'notifikasi';

    $menuAktif = $menuAktif ?? ($dariNotifikasi ? 'notifikasi' : null);

    $jelajahAktif = $menuAktif === 'jelajah'
        || (
            $menuAktif !== 'notifikasi'
            && (
                request()->routeIs('jelajah')
                || request()->routeIs('event.detail')
            )
        );

    $notifikasiAktif = $menuAktif === 'notifikasi'
        || request()->routeIs('notifikasi');

    $akunAktif = request()->routeIs('akun');

    /*
    |--------------------------------------------------------------------------
    | DATA PROFIL
    |--------------------------------------------------------------------------
    */

    $user = Auth::user();
    $namaPengguna = $user ? trim($user->name) : 'Peserta';
    $kataNama = preg_split('/\s+/', $namaPengguna);
    $inisial = '';

    foreach (array_slice($kataNama, 0, 2) as $kata) {
        if ($kata !== '') {
            $inisial .= strtoupper(substr($kata, 0, 1));
        }
    }

    if ($inisial === '') {
        $inisial = 'P';
    }
@endphp

<header class="relative z-50 bg-[#FFF5F5]">
    <nav class="mx-auto flex w-full max-w-[1800px] items-center justify-between px-4 py-3 sm:px-6 md:px-[6%]">

        {{-- Logo FOMO --}}
        <a href="{{ route('home') }}" class="w-fit shrink-0">
            <img
                src="{{ asset('images/logo-fomo.png') }}"
                alt="FOMO"
                class="h-6 w-auto"
            >
        </a>

        {{-- Menu Desktop --}}
        <ul class="hidden items-center gap-8 text-sm font-medium md:flex">
            <li>
                <a
                    href="{{ route('home') }}"
                    class="{{ request()->routeIs('home') ? 'border-b-2 border-[#75000F] pb-1 font-semibold text-[#75000F]' : 'text-[#9B2C4A]' }} transition hover:text-[#75000F]"
                >
                    Beranda
                </a>
            </li>

            <li>
                <a
                    href="{{ route('jelajah') }}"
                    class="{{ $jelajahAktif ? 'border-b-2 border-[#75000F] pb-1 font-semibold text-[#75000F]' : 'text-[#9B2C4A]' }} transition hover:text-[#75000F]"
                >
                    Jelajah
                </a>
            </li>

            <li>
                <a
                    href="{{ route('tiket.saya') }}"
                    class="{{ request()->routeIs('tiket.saya') ? 'border-b-2 border-[#75000F] pb-1 font-semibold text-[#75000F]' : 'text-[#9B2C4A]' }} transition hover:text-[#75000F]"
                >
                    Tiket Saya
                </a>
            </li>
        </ul>

        {{-- Bagian Kanan --}}
        <div class="flex items-center justify-end gap-2 sm:gap-3">

            {{-- Ikon Notifikasi tanpa lingkaran --}}
            <a
                href="{{ route('notifikasi') }}"
                aria-label="Buka halaman notifikasi"
                aria-current="{{ $notifikasiAktif ? 'page' : 'false' }}"
                title="Notifikasi"
                class="relative flex h-9 w-9 shrink-0 items-center justify-center rounded-lg text-[#75000F] transition hover:bg-[#FFE4E6]"
            >
                <svg
                    class="h-5 w-5"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M18 8a6 6 0 00-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4"
                    />
                </svg>

                {{-- Indikator notifikasi --}}
@php
    $adaNotifBaru = false;
    if (Auth::check()) {
        $adaNotifBaru = \App\Models\Notification::where('user_id', Auth::id())
            ->where('status', 'queued')
            ->exists();
    }
@endphp

@if ($adaNotifBaru)
    <span class="absolute right-1.5 top-1.5 h-2 w-2 rounded-full bg-red-500"></span>
@endif
            </a>

            {{-- Profil Peserta --}}
            <div class="relative">
                <button
                    type="button"
                    id="tombolProfil"
                    aria-label="Menu profil"
                    aria-expanded="false"
                    aria-controls="panelProfil"
                    class="flex items-center gap-1.5 rounded-full border border-[#FBD5DD] bg-white py-1 pl-1 pr-2 transition hover:bg-[#FFE4E6] {{ $akunAktif ? 'border-[#75000F]' : '' }}"
                >
                    <span class="flex h-7 w-7 items-center justify-center rounded-full bg-[#75000F] text-[10px] font-bold text-white">
                        {{ $inisial }}
                    </span>

                    <svg
                        class="h-3.5 w-3.5 text-[#75000F]"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M6 9l6 6 6-6"
                        />
                    </svg>
                </button>

                {{-- Dropdown Profil --}}
                <div
                    id="panelProfil"
                    class="absolute right-0 top-11 hidden w-[min(256px,calc(100vw-2rem))] rounded-2xl border border-[#FBD5DD] bg-white p-4 shadow-xl"
                >
                    <p class="font-bold text-[#75000F]">
                        {{ $namaPengguna }}
                    </p>

                    <p class="mt-1 break-all text-xs text-[#9B2C4A]">
                        {{ $user->email ?? '' }}
                    </p>

                    <span class="mt-2 inline-block rounded-full bg-[#FFE4E6] px-3 py-1 text-[10px] font-semibold capitalize text-[#75000F]">
                        {{ $user->role ?? 'peserta' }}
                    </span>

                    <div class="my-3 border-t border-[#FBD5DD]"></div>

                    {{-- Pengaturan Akun --}}
                    <a
                        href="{{ route('akun') }}"
                        class="block rounded-xl px-3 py-2 text-sm font-semibold text-[#75000F] transition hover:bg-[#FFE4E6] {{ $akunAktif ? 'bg-[#FFE4E6]' : '' }}"
                    >
                        Pengaturan Akun
                    </a>

                    {{-- Logout --}}
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf

                        <button
                            type="submit"
                            class="w-full rounded-xl px-3 py-2 text-left text-sm font-semibold text-red-600 transition hover:bg-red-50"
                        >
                            Keluar
                        </button>
                    </form>
                </div>
            </div>

            {{-- Hamburger Mobile --}}
            <button
                type="button"
                id="tombolHamburger"
                aria-label="Buka menu navigasi"
                aria-expanded="false"
                aria-controls="menuMobile"
                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border border-[#FBD5DD] bg-white text-[#75000F] transition hover:bg-[#FFE4E6] md:hidden"
            >
                <svg
                    id="ikonHamburger"
                    class="h-5 w-5"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M4 6h16M4 12h16M4 18h16"
                    />
                </svg>

                <svg
                    id="ikonTutup"
                    class="hidden h-5 w-5"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M6 6l12 12M18 6L6 18"
                    />
                </svg>
            </button>
        </div>
    </nav>

    {{-- Menu Mobile --}}
    <div
        id="menuMobile"
        class="hidden border-t border-[#FBD5DD] bg-[#FFF5F5] px-4 pb-4 pt-2 shadow-md md:hidden"
    >
        <ul class="space-y-1 text-sm font-medium">
            <li>
                <a
                    href="{{ route('home') }}"
                    class="block rounded-xl px-4 py-3 transition hover:bg-[#FFE4E6] {{ request()->routeIs('home') ? 'bg-[#FFE4E6] font-bold text-[#75000F]' : 'text-[#9B2C4A]' }}"
                >
                    Beranda
                </a>
            </li>

            <li>
                <a
                    href="{{ route('jelajah') }}"
                    class="block rounded-xl px-4 py-3 transition hover:bg-[#FFE4E6] {{ $jelajahAktif ? 'bg-[#FFE4E6] font-bold text-[#75000F]' : 'text-[#9B2C4A]' }}"
                >
                    Jelajah
                </a>
            </li>

            <li>
                <a
                    href="{{ route('tiket.saya') }}"
                    class="block rounded-xl px-4 py-3 transition hover:bg-[#FFE4E6] {{ request()->routeIs('tiket.saya') ? 'bg-[#FFE4E6] font-bold text-[#75000F]' : 'text-[#9B2C4A]' }}"
                >
                    Tiket Saya
                </a>
            </li>

            <li>
                <a
                    href="{{ route('notifikasi') }}"
                    class="flex items-center gap-2 rounded-xl px-4 py-3 transition hover:bg-[#FFE4E6] {{ $notifikasiAktif ? 'bg-[#FFE4E6] font-bold text-[#75000F]' : 'text-[#9B2C4A]' }}"
                >
                    Notifikasi
                    <span class="h-2 w-2 rounded-full bg-red-500"></span>
                </a>
            </li>

            <li>
                <a
                    href="{{ route('akun') }}"
                    class="block rounded-xl px-4 py-3 transition hover:bg-[#FFE4E6] {{ $akunAktif ? 'bg-[#FFE4E6] font-bold text-[#75000F]' : 'text-[#9B2C4A]' }}"
                >
                    Pengaturan Akun
                </a>
            </li>
        </ul>
    </div>
</header>

{{-- Interaksi Navbar --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const btnProfil = document.getElementById('tombolProfil');
    const panelProfil = document.getElementById('panelProfil');

    const btnHamburger = document.getElementById('tombolHamburger');
    const menuMobile = document.getElementById('menuMobile');

    const ikonHamburger = document.getElementById('ikonHamburger');
    const ikonTutup = document.getElementById('ikonTutup');

    if (
        !btnProfil || !panelProfil ||
        !btnHamburger || !menuMobile ||
        !ikonHamburger || !ikonTutup
    ) {
        return;
    }

    function tutupProfil() {
        panelProfil.classList.add('hidden');
        btnProfil.setAttribute('aria-expanded', 'false');
    }

    function tutupMenuMobile() {
        menuMobile.classList.add('hidden');
        btnHamburger.setAttribute('aria-expanded', 'false');
        btnHamburger.setAttribute('aria-label', 'Buka menu navigasi');

        ikonHamburger.classList.remove('hidden');
        ikonTutup.classList.add('hidden');
    }

    function bukaMenuMobile() {
        menuMobile.classList.remove('hidden');
        btnHamburger.setAttribute('aria-expanded', 'true');
        btnHamburger.setAttribute('aria-label', 'Tutup menu navigasi');

        ikonHamburger.classList.add('hidden');
        ikonTutup.classList.remove('hidden');

        tutupProfil();
    }

    btnHamburger.addEventListener('click', function (event) {
        event.stopPropagation();

        if (menuMobile.classList.contains('hidden')) {
            bukaMenuMobile();
        } else {
            tutupMenuMobile();
        }
    });

    btnProfil.addEventListener('click', function (event) {
        event.stopPropagation();

        const akanDibuka = panelProfil.classList.contains('hidden');

        tutupMenuMobile();

        if (akanDibuka) {
            panelProfil.classList.remove('hidden');
            btnProfil.setAttribute('aria-expanded', 'true');
        } else {
            tutupProfil();
        }
    });

    document.addEventListener('click', function (event) {
        if (
            !panelProfil.contains(event.target) &&
            !btnProfil.contains(event.target)
        ) {
            tutupProfil();
        }

        if (
            !menuMobile.contains(event.target) &&
            !btnHamburger.contains(event.target)
        ) {
            tutupMenuMobile();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            tutupProfil();
            tutupMenuMobile();
        }
    });

    window.addEventListener('resize', function () {
        if (window.innerWidth >= 768) {
            tutupMenuMobile();
        }
    });
});
</script>
