<header class="relative z-50 bg-[#FFF5F5]">
    <nav class="mx-auto flex w-full max-w-[1800px] items-center justify-between px-4 py-4 sm:px-6 md:px-[6%]">

        {{-- Logo FOMO --}}
        <a href="{{ route('home') }}" class="shrink-0">
            <img
                src="{{ asset('images/logo-fomo.png') }}"
                alt="FOMO"
                class="h-6 w-auto"
            >
        </a>

        {{-- Menu Desktop --}}
        <ul class="hidden items-center gap-8 text-sm font-medium md:flex">
            <li>
                <a href="{{ route('home') }}"
                   class="{{ request()->routeIs('home') ? 'border-b-2 border-[#75000F] pb-1 font-semibold text-[#75000F]' : 'text-[#9B2C4A]' }} transition hover:text-[#75000F]">
                    Beranda
                </a>
            </li>

            <li>
                <a href="{{ route('jelajah') }}"
                   class="{{ request()->routeIs('jelajah') || request()->routeIs('event.detail') ? 'border-b-2 border-[#75000F] pb-1 font-semibold text-[#75000F]' : 'text-[#9B2C4A]' }} transition hover:text-[#75000F]">
                    Jelajah
                </a>
            </li>

            <li>
                <a href="{{ route('login') }}"
                   class="text-[#9B2C4A] transition hover:text-[#75000F]">
                    Tiket Saya
                </a>
            </li>
        </ul>

        {{-- Tombol Masuk Desktop --}}
        <a href="{{ route('login') }}"
           class="hidden rounded-full bg-[#75000F] px-5 py-2 text-sm font-semibold text-white transition hover:bg-[#5E000C] md:inline-flex">
            Masuk
        </a>

        {{-- Tombol Hamburger Mobile --}}
        <button
            type="button"
            id="hamburgerGuest"
            aria-label="Buka menu navigasi"
            aria-expanded="false"
            aria-controls="menuGuestMobile"
            class="flex h-10 w-10 items-center justify-center rounded-xl border border-[#FBD5DD] bg-white text-[#75000F] transition hover:bg-[#FFE4E6] md:hidden"
        >
            {{-- Ikon hamburger --}}
            <svg
                id="ikonBukaGuest"
                class="h-6 w-6"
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

            {{-- Ikon tutup --}}
            <svg
                id="ikonTutupGuest"
                class="hidden h-6 w-6"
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
    </nav>

    {{-- Menu Mobile --}}
    <div
        id="menuGuestMobile"
        class="hidden border-t border-[#FBD5DD] bg-[#FFF5F5] px-4 pb-5 pt-3 shadow-md md:hidden"
    >
        <ul class="space-y-1 text-sm font-medium">

            {{-- Beranda --}}
            <li>
                <a href="{{ route('home') }}"
                   class="block rounded-xl px-4 py-3 transition hover:bg-[#FFE4E6] {{ request()->routeIs('home') ? 'bg-[#FFE4E6] font-bold text-[#75000F]' : 'text-[#9B2C4A]' }}">
                    Beranda
                </a>
            </li>

            {{-- Jelajah --}}
            <li>
                <a href="{{ route('jelajah') }}"
                   class="block rounded-xl px-4 py-3 transition hover:bg-[#FFE4E6] {{ request()->routeIs('jelajah') || request()->routeIs('event.detail') ? 'bg-[#FFE4E6] font-bold text-[#75000F]' : 'text-[#9B2C4A]' }}">
                    Jelajah
                </a>
            </li>

            {{-- Tiket Saya --}}
            <li>
                <a href="{{ route('login') }}"
                   class="block rounded-xl px-4 py-3 text-[#9B2C4A] transition hover:bg-[#FFE4E6] hover:text-[#75000F]">
                    Tiket Saya
                </a>
            </li>

            {{-- Tombol Masuk Mobile --}}
            <li class="pt-3">
                <a href="{{ route('login') }}"
                   class="flex w-full items-center justify-center rounded-xl bg-[#75000F] px-5 py-3 font-semibold text-white transition hover:bg-[#5E000C]">
                    Masuk
                </a>
            </li>

        </ul>
    </div>
</header>

{{-- Interaksi Hamburger --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const tombol = document.getElementById('hamburgerGuest');
    const menu = document.getElementById('menuGuestMobile');
    const ikonBuka = document.getElementById('ikonBukaGuest');
    const ikonTutup = document.getElementById('ikonTutupGuest');

    if (!tombol || !menu || !ikonBuka || !ikonTutup) {
        return;
    }

    function bukaMenu() {
        menu.classList.remove('hidden');
        tombol.setAttribute('aria-expanded', 'true');
        tombol.setAttribute('aria-label', 'Tutup menu navigasi');

        ikonBuka.classList.add('hidden');
        ikonTutup.classList.remove('hidden');
    }

    function tutupMenu() {
        menu.classList.add('hidden');
        tombol.setAttribute('aria-expanded', 'false');
        tombol.setAttribute('aria-label', 'Buka menu navigasi');

        ikonBuka.classList.remove('hidden');
        ikonTutup.classList.add('hidden');
    }

    tombol.addEventListener('click', function (event) {
        event.stopPropagation();

        if (menu.classList.contains('hidden')) {
            bukaMenu();
        } else {
            tutupMenu();
        }
    });

    // Tutup menu jika pengguna mengklik area di luar navbar.
    document.addEventListener('click', function (event) {
        if (!menu.contains(event.target) && !tombol.contains(event.target)) {
            tutupMenu();
        }
    });

    // Tutup menu menggunakan tombol Escape.
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            tutupMenu();
        }
    });

    // Tutup menu jika ukuran layar berubah ke desktop.
    window.addEventListener('resize', function () {
        if (window.innerWidth >= 768) {
            tutupMenu();
        }
    });
});
</script>