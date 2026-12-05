@php
    $user  = Auth::user();
    $nama  = $user->name ?? 'Peserta';
    $role  = $user->role ?? 'peserta';
    $email = $user->email ?? '';

    $inisial = collect(preg_split('/\s+/', trim($nama)))
        ->filter()->take(2)
        ->map(fn ($kata) => mb_strtoupper(mb_substr($kata, 0, 1)))
        ->implode('');

    $menuAktif = $menuAktif ?? $active ?? (request('sumber') === 'notifikasi' ? 'notifikasi' : null);

    $menus = [
        ['Beranda', route('home'), request()->routeIs('home'), 'home'],
        ['Jelajah', route('jelajah'),
            $menuAktif === 'jelajah' || ($menuAktif !== 'notifikasi' && request()->routeIs('jelajah', 'event.detail')),
            'compass'],
        ['Tiket Saya', route('tiket.saya'), $menuAktif === 'tiket' || request()->routeIs('tiket.saya'), 'ticket'],
    ];

    /* ================= ICON SVG ================= */
    $paths = [
        'home'    => 'M3 10l9-7 9 7v10a1 1 0 01-1 1H4a1 1 0 01-1-1zM9 21v-8h6v8',
        'compass' => 'M12 2a10 10 0 100 20 10 10 0 000-20zM16 8l-2.5 5.5L8 16l2.5-5.5z',
        'ticket'  => 'M3 6h18v4a2 2 0 000 4v4H3v-4a2 2 0 000-4zM15 6v3m0 3v1m0 3v2',
        'user'    => 'M12 4a4 4 0 100 8 4 4 0 000-8zM4 21v-2a8 8 0 0116 0v2',
        'search'  => 'M11 4a7 7 0 100 14 7 7 0 000-14zM16 16l4 4',
        'bell'    => 'M18 8a6 6 0 00-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4',
        'close'   => 'M6 6l12 12M18 6L6 18',
        'chevron' => 'M6 9l6 6 6-6',
        'logout'  => 'M10 17l5-5-5-5m5 5H3m12-9h4a2 2 0 012 2v14a2 2 0 01-2 2h-4',
        'filter'  => 'M4 6h5m4 0h7M9 3v6M4 12h10m4 0h2M14 9v6M4 18h3m4 0h9M7 15v6',
    ];

    $navIcon = fn ($n, $c = 'h-5 w-5') =>
        '<svg class="' . $c . '" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">'
        . '<path stroke-linecap="round" stroke-linejoin="round" d="' . ($paths[$n] ?? '') . '"/></svg>';

    $filterAktif = request()->filled('lokasi') || request()->filled('tanggal') || request()->filled('tiket');
    $notifAktif  = $menuAktif === 'notifikasi' || request()->routeIs('notifikasi');

    /* ================= AVATAR ================= */
    $avatarUrl = $user?->avatar_url;
    $avatar = fn ($ukuran, $teks) =>
        '<span class="relative flex ' . $ukuran . ' shrink-0 items-center justify-center overflow-hidden rounded-full bg-[#75000F] font-bold text-white ' . $teks . '">'
        . e($inisial ?: 'P')
        . ($avatarUrl
            ? '<img src="' . e($avatarUrl) . '" alt="Foto profil" class="absolute inset-0 h-full w-full object-cover" onerror="this.remove()">'
            : '')
        . '</span>';

    /* ================= NOTIFIKASI ================= */
    $adaNotifBaru = $adaNotifBaru ?? (
        Auth::check() && \Illuminate\Support\Facades\Schema::hasTable('notifications')
            ? \App\Models\Notification::where('user_id', Auth::id())
                ->where('channel', 'app')
                ->where('status', 'queued')
                ->exists()
            : false
    );

    $notif = fn ($kelas, $ikon, $titik) =>
        '<a href="' . route('notifikasi') . '" aria-label="Notifikasi" class="relative text-[#75000F] ' . $kelas . ($notifAktif ? ' bg-[#FFDEE2]' : '') . '">'
        . $navIcon('bell', $ikon)
        . (($adaNotifBaru ?? false) ? '<span class="absolute right-1 top-1 rounded-full bg-red-500 ring-2 ring-white ' . $titik . '"></span>' : '')
        . '</a>';

    /* ================= BOTTOM NAVIGATION ================= */
    $bn = fn ($aktif) =>
        'relative flex min-h-[68px] flex-col items-center justify-center gap-[5px] border-0 bg-transparent px-1 py-2 text-[10px] [&_svg]:size-[23px] '
        . ($aktif
            ? 'font-bold text-[#75000F] before:absolute before:left-[20%] before:top-0 before:h-[3px] before:w-[60%] before:rounded-b-[5px] before:bg-[#75000F]'
            : 'font-medium text-[#8C8C95]');
@endphp

{{-- ================= FORM SEARCH & FILTER (dipakai desktop & mobile) ================= --}}
<?php
    $formSearch = function ($mode) use ($navIcon, $filterAktif) {

        $m = $mode === 'mobile';

        [$formId, $inputId, $closeId, $panelId] = $m
            ? ['mobileSearchPeserta', 'mobileSearchInputPeserta', 'mobileCloseSearchPeserta', 'filterMobilePeserta']
            : ['searchPanelPeserta', 'searchInputPeserta', 'closeSearchPeserta', 'filterDesktopPeserta'];

        $formCls = $m
            ? 'absolute right-0 top-px z-20 w-full max-w-[230px]'
            : 'absolute right-0 top-1/2 z-20 w-[250px] -translate-y-1/2 max-[1439px]:top-[calc(100%+20px)] max-[1439px]:translate-y-0';

        $barCls = $m
            ? 'h-[38px] border-[#75000F]/[.18] bg-transparent shadow-none'
            : 'h-10 border-[#75000F]/[.18] max-[1439px]:bg-white/[.96] max-[1439px]:shadow-[0_6px_20px_rgba(117,0,15,.08)] max-[1439px]:backdrop-blur-xl';

        $panelCls = $m
            ? 'fixed inset-x-4 top-[74px] ml-auto max-h-[calc(100dvh-160px)] w-auto max-w-[300px] overflow-y-auto rounded-[15px] p-[17px]'
            : 'absolute right-0 top-[calc(100%+15px)] w-[300px] rounded-[18px] p-5';

        $btn   = 'relative flex h-6 w-[18px] shrink-0 cursor-pointer items-center justify-center border-0 bg-transparent p-0 text-[#75000F] hover:text-[#C04F70] aria-expanded:text-[#C04F70] [&_svg]:shrink-0 [&_svg]:size-4';
        $label = 'flex flex-col gap-[7px] text-xs font-semibold text-[#75000F]';
        $field = 'min-h-[42px] w-full min-w-0 rounded-[9px] border border-[#EBC7D0] bg-[#FFF5F5] px-3 py-2.5 text-[#75000F] shadow-none outline-none placeholder:text-[#AD7685] focus:border-[#75000F] focus:shadow-[0_0_0_2px_rgba(117,0,15,.06)] focus:ring-0 '
            . ($m ? 'text-base' : 'text-xs');
        $aksi  = 'flex min-h-[42px] items-center justify-center rounded-[10px] px-4 py-2.5 text-xs font-bold transition-colors';

        ob_start();
?>
<form id="{{ $formId }}"
      action="{{ route('jelajah') }}"
      method="GET"
      role="search"
      class="m-0 min-w-0 {{ $formCls }}"
      hidden>

    {{-- SEARCH BAR --}}
    <div class="box-border flex w-full items-center rounded-full border {{ $m ? 'gap-1.5 px-2.5' : 'gap-2.5 px-3' }} {{ $barCls }}">

        <button type="submit" aria-label="Cari kegiatan" class="{{ $btn }}">
            {!! $navIcon('search') !!}
        </button>

        <input id="{{ $inputId }}"
               type="text"
               name="keyword"
               value="{{ request('keyword') }}"
               placeholder="Cari kegiatan..."
               aria-label="Cari kegiatan"
               autocomplete="off"
               enterkeyhint="search"
               class="m-0 h-full w-0 min-w-0 flex-1 basis-0 p-0 text-[#75000F] placeholder:text-[#9B2C4A]/70 {{ $m ? 'text-[11px]' : 'text-xs' }} !border-0 !bg-transparent !shadow-none !outline-none focus:!ring-0">

        <button type="button"
                data-toggle-filter
                aria-label="Buka filter"
                aria-expanded="false"
                aria-controls="{{ $panelId }}"
                class="{{ $btn }}">
            {!! $navIcon('filter') !!}
            @if ($filterAktif)
                <span class="absolute -right-0.5 top-0 size-1.5 rounded-full bg-[#C04F70]"></span>
            @endif
        </button>

        <button type="button" id="{{ $closeId }}" aria-label="Tutup pencarian" class="{{ $btn }}">
            {!! $navIcon('close') !!}
        </button>

    </div>

    {{-- PERTAHANKAN KATEGORI --}}
    <input type="hidden" name="kategori" value="{{ request('kategori') }}">

    {{-- PANEL FILTER --}}
    <div id="{{ $panelId }}"
         data-filter-panel
         hidden
         class="z-[130] flex animate-[panelFade_.2s_ease-out] flex-col gap-3.5 border border-[#F1DFE3] bg-white shadow-[0_12px_35px_rgba(117,0,15,.12)] motion-reduce:animate-none [&[hidden]]:hidden {{ $panelCls }}">

        <div class="flex items-center justify-between gap-2.5 border-b border-[#F1DFE3] pb-3">
            <h3 class="text-[15px] font-extrabold text-[#75000F]">Filter Kegiatan</h3>

            <button type="button"
                    data-close-filter
                    aria-label="Tutup filter"
                    class="flex size-7 items-center justify-center rounded-full bg-[#FFF0F2] text-[#75000F]">
                {!! $navIcon('close', 'h-4 w-4') !!}
            </button>
        </div>

        <label class="{{ $label }}">
            Lokasi
            <input type="text" name="lokasi" value="{{ request('lokasi') }}" placeholder="Kota atau lokasi" class="{{ $field }}">
        </label>

        <label class="{{ $label }}">
            Tanggal
            <input type="date" name="tanggal" value="{{ request('tanggal') }}" class="{{ $field }}">
        </label>

        <label class="{{ $label }}">
            Jenis Tiket
            <select name="tiket" class="{{ $field }}">
                <option value="">Semua Tiket</option>
                <option value="gratis" @selected(request('tiket') === 'gratis')>Gratis</option>
                <option value="berbayar" @selected(request('tiket') === 'berbayar')>Berbayar</option>
            </select>
        </label>

        <div class="mt-1.5 flex gap-2.5">
            <a href="{{ route('jelajah', request()->only(['keyword', 'kategori'])) }}"
               class="{{ $aksi }} border border-[#EBC7D0] text-[#75000F] hover:bg-[#FFF5F5]">
                Reset
            </a>

            <button type="submit" class="{{ $aksi }} flex-1 bg-[#75000F] text-white hover:bg-[#52000A]">
                Terapkan Filter
            </button>
        </div>

    </div>

</form>
<?php
        return ob_get_clean();
    };
?>

<style>
    @keyframes panelFade {
        from { opacity: 0; transform: translateY(-5px); }
        to { opacity: 1; transform: none; }
    }

    @keyframes profileSlide {
        from { opacity: 0; transform: translateY(100%); }
        to { opacity: 1; transform: none; }
    }

    @media (max-width: 1023px) {
        body { padding-bottom: calc(76px + env(safe-area-inset-bottom, 0px)); }
    }

    @media (max-width: 375px) {
        #mobileHeaderPeserta { padding-left: 12px; padding-right: 12px; gap: 7px; }
        #mobileHeaderPeserta > a:first-child img { height: 24px; }
        #mobileSearchPeserta > div:first-child { gap: 4px; padding-left: 8px; padding-right: 8px; }
        #mobileSearchPeserta input[name="keyword"] { font-size: 10px; }
        #mobileSearchPeserta > div:first-child > button { width: 15px; }
    }
</style>

{{-- ================= NAVBAR DESKTOP ================= --}}
<header id="navbarPeserta" class="fixed inset-x-0 top-0 z-[100] hidden px-4 pt-4 lg:block lg:px-[3%]">

    <nav class="mx-auto grid max-w-[1800px] grid-cols-[1fr_auto_1fr] items-center rounded-full border border-white/50 bg-white/70 px-10 py-3 shadow-lg shadow-[#75000F]/10 backdrop-blur-xl">

        <a href="{{ route('home') }}" class="w-fit">
            <img src="{{ asset('images/logo-fomo.png') }}" alt="FOMO" class="h-7 w-auto transition hover:scale-105">
        </a>

        <ul class="flex items-center gap-10 whitespace-nowrap text-sm font-semibold xl:gap-16">
            @foreach ($menus as [$label, $url, $aktif])
                <li>
                    <a href="{{ $url }}"
                       @if ($aktif) aria-current="page" @endif
                       class="group relative block py-2 transition-colors {{ $aktif ? 'text-[#75000F]' : 'text-slate-600 hover:text-[#75000F]' }}">
                        {{ $label }}
                        <span class="absolute bottom-0 left-1/2 h-0.5 w-0 -translate-x-1/2 rounded-full bg-[#75000F] transition-all duration-300 group-hover:w-full"></span>
                    </a>
                </li>
            @endforeach
        </ul>

        <div class="flex items-center justify-end gap-5">

            {{-- SEARCH DESKTOP --}}
            <div id="searchWrapperPeserta" class="relative size-9 shrink-0">
                <button type="button"
                        id="searchButtonPeserta"
                        aria-label="Buka pencarian"
                        aria-expanded="false"
                        aria-controls="searchPanelPeserta"
                        class="flex size-9 items-center justify-center rounded-full text-[#75000F] transition hover:bg-[#FFDEE2] min-[1440px]:[.search-open_&]:invisible">
                    {!! $navIcon('search') !!}
                </button>

                {!! $formSearch('desktop') !!}
            </div>

            <span class="h-8 w-px shrink-0 bg-[#75000F]/15"></span>

            {!! $notif('shrink-0 rounded-full p-2 transition hover:bg-[#FFDEE2]', 'h-5 w-5', 'size-2') !!}

            {{-- PROFIL DESKTOP --}}
            <details id="profilPeserta" class="group relative shrink-0">

                <summary class="flex cursor-pointer list-none items-center gap-1 rounded-full p-0.5 transition hover:bg-[#FFDEE2] [&::-webkit-details-marker]:hidden"
                         aria-label="Menu akun">
                    {!! $avatar('h-9 w-9', 'text-xs') !!}
                    {!! $navIcon('chevron', 'h-4 w-4 text-[#75000F] transition-transform group-open:rotate-180') !!}
                </summary>

                <div class="absolute right-0 top-full mt-5 w-60 rounded-2xl border border-[#75000F]/10 bg-white p-4 shadow-xl">

                    <div class="border-b border-[#75000F]/10 pb-3">
                        <p class="break-words font-bold text-[#75000F]">{{ $nama }}</p>
                        <p class="mt-1 break-all text-xs text-slate-500">{{ $email }}</p>
                        <span class="mt-2 inline-block rounded-full bg-[#FFDEE2] px-3 py-1 text-xs font-semibold capitalize text-[#75000F]">
                            {{ $role }}
                        </span>
                    </div>

                    <a href="{{ route('akun') }}"
                       class="mt-2 flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium text-slate-700 transition hover:bg-[#FFF0F2] hover:text-[#75000F]">
                        {!! $navIcon('user') !!}
                        Pengaturan Akun
                    </a>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="flex w-full items-center gap-3 rounded-xl px-3 py-3 text-left text-sm font-semibold text-red-600 transition hover:bg-red-50">
                            {!! $navIcon('logout') !!}
                            Keluar
                        </button>
                    </form>

                </div>

            </details>

        </div>

    </nav>

</header>

{{-- ================= HEADER MOBILE ================= --}}
<header id="mobileHeaderPeserta"
        class="fixed inset-x-0 top-0 z-[100] flex h-16 items-center justify-between gap-2.5 border-b border-[#75000F]/[.06] bg-[#FFF5F5]/[.85] px-4 backdrop-blur-xl lg:hidden">

    <a href="{{ route('home') }}" class="shrink-0">
        <img src="{{ asset('images/logo-fomo.png') }}" alt="FOMO" class="h-7 w-auto">
    </a>

    <div id="mobileSearchWrapperPeserta" class="relative flex h-10 min-w-0 flex-1 items-center justify-end">
        <button type="button"
                id="mobileSearchButtonPeserta"
                aria-label="Buka pencarian"
                aria-expanded="false"
                aria-controls="mobileSearchPeserta"
                class="flex size-9 shrink-0 items-center justify-center rounded-full text-[#75000F] transition hover:bg-[#FFDEE2] [.search-open_&]:invisible">
            {!! $navIcon('search', 'h-6 w-6') !!}
        </button>

        {!! $formSearch('mobile') !!}
    </div>

    {!! $notif('flex size-9 shrink-0 items-center justify-center rounded-full', 'h-6 w-6', 'size-2.5') !!}

</header>

{{-- ================= BOTTOM NAVIGATION ================= --}}
<nav id="bottomNavPeserta"
     aria-label="Navigasi mobile"
     class="fixed inset-x-0 bottom-0 z-[100] grid grid-cols-4 border-t border-[#F4E3E6] bg-white/[.96] pb-[env(safe-area-inset-bottom,0px)] shadow-[0_-5px_25px_rgba(117,0,15,.07)] backdrop-blur-xl lg:hidden">

    @foreach ($menus as [$label, $url, $aktif, $ic])
        <a href="{{ $url }}" class="{{ $bn($aktif) }}" @if ($aktif) aria-current="page" @endif>
            {!! $navIcon($ic) !!}
            <span>{{ $label }}</span>
        </a>
    @endforeach

    <button type="button"
            id="mobileProfileButtonPeserta"
            aria-label="Buka menu akun"
            aria-expanded="false"
            aria-controls="mobileProfilePeserta"
            class="{{ $bn(request()->routeIs('akun', 'akun.*')) }}">
        {!! $navIcon('user') !!}
        <span>Akun</span>
    </button>

</nav>

{{-- ================= BOTTOM SHEET AKUN ================= --}}
<div id="mobileProfilePeserta"
     role="dialog"
     aria-modal="true"
     aria-labelledby="mobileProfileTitle"
     hidden
     class="fixed inset-0 z-[150] hidden items-end justify-center bg-[#4A0510]/25 backdrop-blur-[3px] max-lg:flex max-lg:[&[hidden]]:hidden">

    <div class="max-h-[85dvh] w-full max-w-[520px] animate-[profileSlide_.25s_ease-out] overflow-y-auto rounded-t-3xl bg-white px-5 pb-[calc(24px+env(safe-area-inset-bottom,0px))] pt-6 shadow-[0_-10px_40px_rgba(117,0,15,.12)] motion-reduce:animate-none">

        <div class="mx-auto mb-5 h-1 w-10 rounded-full bg-[#E4C8CE]"></div>

        <div class="mb-5 flex items-center justify-between">
            <h2 id="mobileProfileTitle" class="text-lg font-extrabold text-[#75000F]">Akun Saya</h2>

            <button type="button"
                    id="mobileCloseProfilePeserta"
                    aria-label="Tutup menu akun"
                    class="flex size-8 items-center justify-center rounded-full bg-[#FFF0F2] text-[#75000F]">
                {!! $navIcon('close', 'h-4 w-4') !!}
            </button>
        </div>

        <div class="flex items-center gap-4 rounded-2xl bg-[#FFF5F5] p-4">

            {!! $avatar('h-14 w-14', 'text-lg') !!}

            <div class="min-w-0 flex-1">
                <p class="break-words text-sm font-extrabold text-[#75000F]">{{ $nama }}</p>
                <p class="mt-1 break-all text-xs text-[#9B2C4A]">{{ $email }}</p>
                <span class="mt-2 inline-block rounded-full bg-[#FFE4E6] px-3 py-1 text-[10px] font-semibold capitalize text-[#75000F]">
                    {{ $role }}
                </span>
            </div>

        </div>

        <div class="mt-4 space-y-2">

            <a href="{{ route('akun') }}"
               class="flex items-center gap-3 rounded-xl border border-[#F1DFE3] px-4 py-4 text-sm font-semibold text-[#75000F] transition hover:bg-[#FFF5F5]">
                {!! $navIcon('user') !!}
                <span class="flex-1">Pengaturan Akun</span>
                <span class="-rotate-90">{!! $navIcon('chevron', 'h-4 w-4') !!}</span>
            </a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                        class="flex w-full items-center gap-3 rounded-xl bg-red-50 px-4 py-4 text-left text-sm font-semibold text-red-600 transition hover:bg-red-100">
                    {!! $navIcon('logout') !!}
                    Keluar dari Akun
                </button>
            </form>

        </div>

    </div>

</div>

{{-- ================= JAVASCRIPT ================= --}}
<script>
    (() => {

        const $ = id => document.getElementById(id);

        const profil = $('profilPeserta');
        const mobileProfile = $('mobileProfilePeserta');
        const profileButton = $('mobileProfileButtonPeserta');
        const closeProfile = $('mobileCloseProfilePeserta');

        /* ================= SEARCH & FILTER ================= */
        function setupSearch(ids) {

            const [form, wrapper, button, input, close] =
                ['form', 'wrapper', 'button', 'input', 'close'].map(k => $(ids[k]));

            const filter = form.querySelector('[data-filter-panel]');
            const filterButton = form.querySelector('[data-toggle-filter]');
            const closeFilter = form.querySelector('[data-close-filter]');

            function toggleFilter(open = false) {
                filter.hidden = !open;
                filterButton.setAttribute('aria-expanded', String(open));
                filterButton.setAttribute('aria-label', open ? 'Tutup filter' : 'Buka filter');
            }

            function toggleSearch(open = false) {

                form.hidden = !open;
                wrapper.classList.toggle('search-open', open);
                button.setAttribute('aria-expanded', String(open));

                if (!open) {
                    toggleFilter(false);
                } else {
                    profil.open = false;
                    toggleMobileProfile(false);
                    input.focus();
                }
            }

            button.addEventListener('click', () => toggleSearch(form.hidden));

            close.addEventListener('click', () => {
                toggleSearch(false);
                button.focus();
            });

            filterButton.addEventListener('click', () => {
                const open = filter.hidden;

                toggleFilter(open);

                if (open && document.activeElement === input) input.blur();
            });

            closeFilter.addEventListener('click', () => {
                toggleFilter(false);
                filterButton.focus();
            });

            document.addEventListener('click', e => {
                if (!wrapper.contains(e.target)) toggleSearch(false);
            });

            return { form, filter, button, filterButton, toggleSearch, toggleFilter };
        }

        const desktop = setupSearch({
            form: 'searchPanelPeserta',
            wrapper: 'searchWrapperPeserta',
            button: 'searchButtonPeserta',
            input: 'searchInputPeserta',
            close: 'closeSearchPeserta',
        });

        const mobile = setupSearch({
            form: 'mobileSearchPeserta',
            wrapper: 'mobileSearchWrapperPeserta',
            button: 'mobileSearchButtonPeserta',
            input: 'mobileSearchInputPeserta',
            close: 'mobileCloseSearchPeserta',
        });

        /* ================= PROFIL DESKTOP ================= */
        profil.addEventListener('toggle', () => {
            if (profil.open) desktop.toggleSearch(false);
        });

        document.addEventListener('click', e => {
            if (!profil.contains(e.target)) profil.open = false;
        });

        /* ================= PROFIL MOBILE ================= */
        let bodyWasLocked = false;

        function toggleMobileProfile(open = false) {

            const wasOpen = !mobileProfile.hidden;

            mobileProfile.hidden = !open;
            profileButton.setAttribute('aria-expanded', String(open));

            if (open && !wasOpen) {

                bodyWasLocked = document.body.classList.contains('overflow-hidden');
                document.body.classList.add('overflow-hidden');

                mobile.toggleSearch(false);
                closeProfile.focus();

            } else if (!open && wasOpen) {

                if (!bodyWasLocked) document.body.classList.remove('overflow-hidden');

                profileButton.focus();
            }
        }

        profileButton.addEventListener('click', () => toggleMobileProfile(mobileProfile.hidden));
        closeProfile.addEventListener('click', () => toggleMobileProfile(false));

        mobileProfile.addEventListener('click', e => {
            if (e.target === mobileProfile) toggleMobileProfile(false);
        });

        /* ================= ESCAPE & FOCUS TRAP ================= */
        document.addEventListener('keydown', e => {

            if (!mobileProfile.hidden && e.key === 'Tab') {

                const items = [...mobileProfile.querySelectorAll('button, a[href]')];
                const first = items[0];
                const last = items[items.length - 1];

                if (e.shiftKey && document.activeElement === first) {
                    e.preventDefault();
                    last.focus();
                } else if (!e.shiftKey && document.activeElement === last) {
                    e.preventDefault();
                    first.focus();
                }
            }

            if (e.key !== 'Escape') return;

            if (!mobileProfile.hidden) {
                toggleMobileProfile(false);
                return;
            }

            const search = !mobile.form.hidden ? mobile : !desktop.form.hidden ? desktop : null;

            if (!search) {
                profil.open = false;
            } else if (!search.filter.hidden) {
                search.toggleFilter(false);
                search.filterButton.focus();
            } else {
                search.toggleSearch(false);
                search.button.focus();
            }
        });

        /* ================= RESPONSIVE ================= */
        matchMedia('(min-width: 1024px)').addEventListener('change', () => {
            desktop.toggleSearch(false);
            mobile.toggleSearch(false);
            toggleMobileProfile(false);
            profil.open = false;
        });

        matchMedia('(min-width: 1440px)').addEventListener('change', () => desktop.toggleSearch(false));

    })();
</script>