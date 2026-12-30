@php
    $menus = [
        ['label' => 'Beranda',    'url' => route('home'),   'active' => request()->routeIs('home'),                  'icon' => 'home'],
        ['label' => 'Jelajah',    'url' => route('jelajah'), 'active' => request()->routeIs('jelajah', 'event.detail'), 'icon' => 'compass'],
        ['label' => 'Tiket Saya', 'url' => route('login'),  'active' => false,                                      'icon' => 'ticket'],
    ];

    $guestIcons = [
        'home'    => 'M3 10l9-7 9 7v10a1 1 0 01-1 1H4a1 1 0 01-1-1zM9 21v-8h6v8',
        'compass' => 'M12 2a10 10 0 100 20 10 10 0 000-20zM16 8l-2.5 5.5L8 16l2.5-5.5z',
        'ticket'  => 'M3 6h18v4a2 2 0 000 4v4H3v-4a2 2 0 000-4zM15 6v3m0 3v1m0 3v2',
        'user'    => 'M12 4a4 4 0 100 8 4 4 0 000-8zM4 21v-2a8 8 0 0116 0v2',
        'search'  => 'M11 4a7 7 0 100 14 7 7 0 000-14zM16 16l4 4',
        'close'   => 'M6 6l12 12M18 6L6 18',
        'filter'  => 'M4 6h7m4 0h5M4 12h3m4 0h9M4 18h11m4 0h1M11 4v4m-4 2v4m8 2v4',
        'check'   => 'M5 12l4 4L19 6',
        'login'   => 'M10 17l5-5-5-5m5 5H3m12-9h4a2 2 0 012 2v14a2 2 0 01-2 2h-4',
    ];

    $guestIcon = fn ($name, $class = 'h-5 w-5') =>
        '<svg class="' . $class . '" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">'
        . '<path stroke-linecap="round" stroke-linejoin="round" d="' . ($guestIcons[$name] ?? '') . '"/></svg>';


    $guestIsJelajah = request()->routeIs('jelajah');
    $guestFilterGroups = [
        'ticket_type' => [
            'label' => 'Biaya Tiket',
            'options' => ['gratis' => 'Gratis', 'berbayar' => 'Berbayar'],
        ],
        'kategori' => [
            'label' => 'Kategori Kegiatan',
            'options' => [
                'teknologi-teknik' => 'Teknologi & Teknik',
                'karier-bisnis' => 'Karier & Bisnis',
                'kreatif-gaya-hidup' => 'Kreatif & Gaya Hidup',
                'edukasi-soft-skills' => 'Edukasi & Soft Skills',
                'lainnya' => 'Lainnya',
            ],
        ],

    ];

    $guestKeyword = request()->query('keyword', '');
    $guestKeyword = is_string($guestKeyword) ? $guestKeyword : '';
    $guestActiveFilters = [];

    foreach ($guestFilterGroups as $key => $group) {
        $value = request()->query($key, '');
        $guestActiveFilters[$key] = $guestIsJelajah
            && is_string($value) && array_key_exists($value, $group['options'])
            ? $value : '';
    }

    $guestFilterCount = count(array_filter($guestActiveFilters));
    $guestHiddenFilters = '';

    foreach ($guestActiveFilters as $key => $value) {
        if ($value !== '') {
            $guestHiddenFilters .= '<input type="hidden" name="' . e($key) . '" value="' . e($value) . '">';
        }
    }

    /* Search tetap dropdown lama pada halaman selain Jelajah. */

    $searchForm = fn ($formId, $inputId, $closeId) =>
        '<form id="' . $formId . '" action="' . route('jelajah') . '" method="GET" role="search" class="guest-search-bar">'
        . '<button type="submit" aria-label="Cari kegiatan">' . $guestIcon('search') . '</button>'
        . '<input id="' . $inputId . '" type="text" name="keyword" value="' . e($guestKeyword) . '"'
        . ' placeholder="Cari kegiatan..." aria-label="Cari kegiatan" autocomplete="off" enterkeyhint="search">'
        . '<button type="button" id="' . $closeId . '" aria-label="Tutup pencarian">' . $guestIcon('close') . '</button>'
        . '</form>';

    $exploreSearchForm = fn ($formId, $inputId, $filterId) =>
        '<form id="' . $formId . '" action="' . e(route('jelajah')) . '" method="GET" role="search" class="guest-explore-search">'
        . $guestHiddenFilters
        . '<button type="submit" class="guest-explore-search-submit" aria-label="Cari kegiatan">' . $guestIcon('search') . '</button>'
        . '<input id="' . $inputId . '" type="search" name="keyword" value="' . e($guestKeyword) . '" placeholder="Cari kegiatan..."'
        . ' aria-label="Cari kegiatan" autocomplete="off" enterkeyhint="search">'
        . '<button type="button" class="guest-filter-trigger" id="' . $filterId . '" aria-label="Filter kegiatan' . ($guestFilterCount ? ', ' . $guestFilterCount . ' aktif' : '') . '" aria-haspopup="dialog"'
        . ' aria-controls="guestFilterPanel" aria-expanded="false">'
        . $guestIcon('filter')
        . ($guestFilterCount > 0 ? '<span class="guest-filter-count">' . $guestFilterCount . '</span>' : '')
        . '</button></form>';
@endphp

<style>
    
    #searchWrapperGuest { position: relative; width: 36px; height: 36px; flex-shrink: 0; }

    #searchPanelGuest, #mobileSearchGuest {
        position: absolute; top: 50%; right: 0; transform: translateY(-50%);
    }
    #searchPanelGuest { width: 210px; height: 40px; z-index: 20; }

    #searchWrapperGuest.search-open #searchButtonGuest,
    #mobileSearchWrapperGuest.search-open #mobileSearchButtonGuest { visibility: hidden; }

    .guest-search-bar {
        display: none; flex-direction: row; flex-wrap: nowrap; align-items: center;
        gap: 10px; padding: 0 12px; margin: 0; box-sizing: border-box;
        background: transparent !important; border: 1px solid rgba(117, 0, 15, .18);
        border-radius: 999px; box-shadow: none !important;
    }
    .guest-search-bar.active { display: flex !important; animation: searchFadeGuest .2s ease; }
    .guest-search-bar input {
        display: block; flex: 1 1 0%; width: 0; min-width: 0; height: 100%; padding: 0; margin: 0;
        border: none !important; background: transparent !important; outline: none !important;
        box-shadow: none !important; font-family: inherit; font-size: 12px; color: #75000F;
    }
    .guest-search-bar input::placeholder { color: #9B2C4A; opacity: .7; }
    .guest-search-bar button {
        display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        width: 18px; height: 24px; padding: 0; margin: 0; border: none;
        background: transparent; color: #75000F; cursor: pointer;
    }
    .guest-search-bar button:hover { color: #C04F70; }
    .guest-search-bar svg { display: block; width: 16px; height: 16px; flex-shrink: 0; }

    @keyframes searchFadeGuest { from { opacity: 0; } to { opacity: 1; } }

    #mobileHeaderGuest, #bottomNavGuest { display: none; }

    @media (min-width: 1024px) and (max-width: 1279px) {
        #searchPanelGuest {
            position: fixed; top: calc(100% + 12px); right: 16px; transform: none;
            width: min(230px, calc(100vw - 64px));
            background: rgba(255, 255, 255, .7) !important; backdrop-filter: blur(20px);
        }
    }

       @media (max-width: 1023px) {
        #navbarGuest { display: none !important; }
        body { padding-bottom: calc(76px + env(safe-area-inset-bottom, 0px)); }

        #mobileHeaderGuest {
            display: flex; position: fixed; inset: 0 0 auto; z-index: 100;
            height: 64px; padding: 0 20px; align-items: center; justify-content: space-between; gap: 15px;
            background: rgba(255, 245, 245, .85); backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(117, 0, 15, .06);
        }
        #mobileHeaderGuest > a { flex-shrink: 0; }

        #mobileSearchWrapperGuest {
            position: relative; display: flex; align-items: center; justify-content: flex-end;
            flex: 1; min-width: 0; height: 40px;
        }
        #mobileSearchGuest { width: min(210px, 100%); height: 38px; }

        #bottomNavGuest {
            display: grid; grid-template-columns: repeat(4, minmax(0, 1fr));
            position: fixed; inset: auto 0 0; z-index: 100;
            background: rgba(255, 255, 255, .95); backdrop-filter: blur(20px);
            box-shadow: 0 -5px 25px rgba(117, 0, 15, .07);
            padding-bottom: env(safe-area-inset-bottom, 0px);
        }
        #bottomNavGuest a {
            position: relative; display: flex; flex-direction: column; align-items: center; justify-content: center;
            gap: 5px; min-height: 68px; color: #8C8C95; font-size: 10px; font-weight: 500; text-decoration: none;
        }
        #bottomNavGuest svg { width: 23px; height: 23px; }
        #bottomNavGuest a.active { color: #75000F; font-weight: 700; }
        #bottomNavGuest a.active::before {
            content: ''; position: absolute; top: 0; left: 20%; width: 60%; height: 3px;
            background: #75000F; border-radius: 0 0 5px 5px;
        }
    }

    /* ================= MOBILE KECIL ================= */
    @media (max-width: 375px) {
        #mobileHeaderGuest { padding: 0 16px; gap: 12px; }
        #mobileSearchGuest { height: 36px; padding: 0 10px; gap: 7px; }
        #mobileSearchGuest input { font-size: 11px; }
    }


    /* =============== SEARCH + FILTER JELAJAH =============== */
    .guest-explore-search {
        display: flex; align-items: center; gap: 7px; box-sizing: border-box;
        width: 210px; height: 40px; padding: 4px 5px 4px 12px;
        border: 1px solid rgba(117,0,15,.18); border-radius: 999px;
        background: rgba(255,255,255,.8); min-width: 0; margin: 0;
    }
    .guest-explore-search input[type="search"] {
        display: block; flex: 1 1 0%; min-width: 0; width: 0; height: 100%;
        padding: 0; margin: 0; border: 0 !important; outline: 0 !important;
        box-shadow: none !important; background: transparent !important;
        color: #75000F; font: inherit; font-size: 12px;
    }
    .guest-explore-search input::placeholder { color: #9B2C4A; opacity: .75; }
    .guest-explore-search-submit, .guest-filter-trigger {
        display: inline-flex; align-items: center; justify-content: center;
        flex-shrink: 0; padding: 0; border: 0; cursor: pointer;
    }
    .guest-explore-search-submit { width: 21px; height: 28px; color: #75000F; background: transparent; }
    .guest-explore-search-submit svg { width: 17px; height: 17px; }
    .guest-filter-trigger {
        position: relative; width: 32px; height: 32px; border-radius: 50%;
        background: #75000F; color: #FFF; transition: background .2s;
    }
    .guest-filter-trigger:hover, .guest-filter-trigger[aria-expanded="true"] { background: #52000A; }
    .guest-filter-trigger svg { width: 17px; height: 17px; }
    .guest-filter-count {
        position: absolute; inset: -5px -4px auto auto; display: grid; place-items: center;
        width: 16px; height: 16px; background: #D45378; color: #FFF;
        border-radius: 50%; border: 1px solid #FFF; font-size: 10px; font-weight: 700;
    }
    #jelajahActiveFilters { display: flex; align-items: center; flex-wrap: wrap; gap: 8px; margin-bottom: 22px; }
    #jelajahActiveFilters:empty, #jelajahActiveFilters[hidden] { display: none; margin: 0; }
    .guest-active-filter {
        display: inline-flex; align-items: center; gap: 7px; padding: 7px 12px;
        color: #75000F; background: #F5D8DF; border-radius: 999px; text-decoration: none;
        font-size: 12px; font-weight: 600;
    }
    .guest-active-filter:hover { background: #EEC5D0; }
    .guest-active-filter:focus-visible { outline: 2px solid #D45378; outline-offset: 2px; }
    .guest-active-filter span:last-child { font-size: 16px; line-height: 1; }

    .guest-filter-panel[hidden] { display: none !important; }
    .guest-filter-panel {
        position: fixed; z-index: 120; box-sizing: border-box;
        width: 400px; max-width: calc(100vw - 32px);
        max-height: min(580px, calc(100dvh - 80px)); overflow-y: auto; overscroll-behavior: contain;
        padding: 22px; background: #FFF; color: #75000F;
        border: 1px solid #F1D9DE; border-radius: 18px;
        box-shadow: 0 14px 42px rgba(117,0,15,.16);
    }
    .guest-filter-panel form { margin: 0; }
    .guest-filter-header {
        display: flex; align-items: center; justify-content: space-between; gap: 14px;
        padding-bottom: 14px; border-bottom: 1px solid #F0DCE1; margin-bottom: 17px;
    }
    .guest-filter-header h2 { margin: 0; font-size: 17px; line-height: 1.4; font-weight: 700; }
    .guest-filter-close {
        display: grid; place-items: center; width: 32px; height: 32px;
        color: #75000F; background: #FFF5F5; border: 0; border-radius: 50%; cursor: pointer;
    }
    .guest-filter-group { margin: 0 0 16px; min-width: 0; padding: 0; border: 0; }
    .guest-filter-group legend { margin: 0 0 9px; font-size: 13px; font-weight: 700; }
    .guest-filter-options { display: flex; flex-wrap: wrap; gap: 7px; }
    .guest-filter-chip {
        display: inline-flex; align-items: center; justify-content: center; gap: 5px;
        padding: 8px 13px; border: 1px solid #F0D9DE; border-radius: 999px;
        background: #FFF5F5; color: #75000F; font: inherit; font-size: 12px;
        line-height: 1.35; text-align: center; cursor: pointer; transition: background .15s, color .15s, border-color .15s;
    }
    .guest-filter-chip:hover { border-color: #75000F; }
    .guest-filter-chip[aria-pressed="true"] { background: #75000F; color: #FFF; border-color: #75000F; }
    .guest-filter-chip svg { display: none; width: 14px; height: 14px; }
    .guest-filter-chip[aria-pressed="true"] svg { display: block; }
    .guest-filter-footer {
        display: flex; align-items: center; justify-content: space-between; gap: 12px;
        border-top: 1px solid #F0DCE1; padding-top: 15px;
    }
    .guest-filter-reset, .guest-filter-apply {
        border: 0; cursor: pointer; border-radius: 999px; padding: 10px 16px;
        font: inherit; font-size: 12px; font-weight: 700;
    }
    .guest-filter-reset { color: #75000F; background: transparent; }
    .guest-filter-reset:hover { background: #FFF5F5; }
    .guest-filter-apply { color: #FFF; background: #75000F; }
    .guest-filter-apply:hover { background: #52000A; }
    .guest-filter-trigger:focus-visible, .guest-filter-chip:focus-visible, .guest-filter-close:focus-visible,
    .guest-filter-apply:focus-visible, .guest-filter-reset:focus-visible, .guest-explore-search-submit:focus-visible {
        outline: 2px solid #D45378; outline-offset: 2px;
    }
    .guest-explore-search:focus-within { border-color: #B5576B; }
    @media (min-width: 1024px) and (max-width: 1279px) {
        #navbarGuest .guest-explore-nav { display: flex; justify-content: space-between; gap: 18px; padding-inline: 24px; }
        #navbarGuest .guest-explore-nav ul { gap: 24px; }
        #navbarGuest .guest-explore-actions { gap: 10px; }
        #navbarGuest .guest-explore-actions .guest-login-link { padding-inline: 18px; }
    }
    @media (min-width: 1280px) {
        #navbarGuest .guest-explore-nav { grid-template-columns: minmax(100px, 1fr) auto minmax(max-content, 1fr); }
        #navbarGuest .guest-explore-actions { gap: 20px; }
        #navbarGuest .guest-explore-nav ul { gap: 64px; }
    }
    @media (max-width: 1023px) {
        #mobileHeaderGuest .guest-explore-search { width: min(210px, 100%); height: 38px; margin-left: auto; }
        #mobileHeaderGuest .guest-filter-trigger { width: 30px; height: 30px; }
        .guest-filter-panel { max-width: calc(100vw - 24px); padding: 18px; }
    }
    @media (max-width: 375px) {
        #mobileHeaderGuest .guest-explore-search { gap: 4px; padding-left: 8px; height: 36px; }
        #mobileHeaderGuest .guest-explore-search input[type="search"] { font-size: 11px; }
        #mobileHeaderGuest .guest-filter-trigger { width: 28px; height: 28px; }
        .guest-filter-chip { padding: 7px 11px; }
    }

    @media (prefers-reduced-motion: reduce) {
        .guest-search-bar.active { animation: none; }
    }
</style>

<header id="navbarGuest" class="fixed inset-x-0 top-0 z-[100] hidden px-4 pt-4 lg:block lg:px-[3%]">

    <nav class="mx-auto grid max-w-[1800px] grid-cols-[1fr_auto_1fr] items-center rounded-full border border-white/50 bg-white/70 px-10 py-3 shadow-lg shadow-[#75000F]/10 backdrop-blur-xl {{ $guestIsJelajah ? 'guest-explore-nav' : '' }}">

        <a href="{{ route('home') }}" class="w-fit">
            <img src="{{ asset('images/logo-fomo.png') }}" alt="FOMO" class="h-7 w-auto transition hover:scale-105">
        </a>

        <ul class="flex items-center gap-10 whitespace-nowrap text-sm font-semibold xl:gap-16">
            @foreach ($menus as $menu)
                <li>
                    <a href="{{ $menu['url'] }}"
                       @if ($menu['active']) aria-current="page" @endif
                       class="group relative block py-2 transition-colors {{ $menu['active'] ? 'text-[#75000F]' : 'text-slate-600 hover:text-[#75000F]' }}">
                        {{ $menu['label'] }}
                        <span class="absolute bottom-0 left-1/2 h-0.5 w-0 -translate-x-1/2 rounded-full bg-[#75000F] transition-all duration-300 group-hover:w-full"></span>
                    </a>
                </li>
            @endforeach
        </ul>

        <div class="flex items-center justify-end gap-5 {{ $guestIsJelajah ? 'guest-explore-actions' : '' }}">

            @if ($guestIsJelajah)
                {!! $exploreSearchForm('exploreSearchDesk', 'exploreKeywordDesk', 'guestFilterDesk') !!}
            @else
            <div id="searchWrapperGuest">
                <button type="button"
                        id="searchButtonGuest"
                        aria-label="Buka pencarian"
                        aria-expanded="false"
                        aria-controls="searchPanelGuest"
                        class="flex h-9 w-9 items-center justify-center rounded-full text-[#75000F] transition hover:bg-[#FFDEE2]">
                    {!! $guestIcon('search') !!}
                </button>

                {!! $searchForm('searchPanelGuest', 'searchInputGuest', 'closeSearchGuest') !!}
            </div>
            @endif

            <span class="h-8 w-px shrink-0 bg-[#75000F]/15"></span>

            <a href="{{ route('login') }}"
               class="guest-login-link flex shrink-0 items-center justify-center gap-2 rounded-full bg-[#75000F] px-7 py-2.5 text-sm font-semibold text-white transition hover:bg-[#52000A]">
                {!! $guestIcon('login', 'h-4 w-4') !!}
                Masuk
            </a>
        </div>
    </nav>
</header>

<header id="mobileHeaderGuest">

    <a href="{{ route('home') }}">
        <img src="{{ asset('images/logo-fomo.png') }}" alt="FOMO" class="h-7 w-auto">
    </a>

    @if ($guestIsJelajah)
        {!! $exploreSearchForm('exploreSearchMobile', 'exploreKeywordMobile', 'guestFilterMobile') !!}
    @else
    <div id="mobileSearchWrapperGuest">
        <button type="button"
                id="mobileSearchButtonGuest"
                aria-label="Buka pencarian"
                aria-expanded="false"
                aria-controls="mobileSearchGuest"
                class="flex h-10 w-10 items-center justify-center rounded-full text-[#75000F] transition hover:bg-[#FFDEE2]">
            {!! $guestIcon('search', 'h-6 w-6') !!}
        </button>

        {!! $searchForm('mobileSearchGuest', 'mobileSearchInputGuest', 'mobileCloseSearchGuest') !!}
    </div>
    @endif

</header>

<nav id="bottomNavGuest" aria-label="Navigasi mobile">

    @foreach ($menus as $menu)
        <a href="{{ $menu['url'] }}"
           class="{{ $menu['active'] ? 'active' : '' }}"
           @if ($menu['active']) aria-current="page" @endif>
            {!! $guestIcon($menu['icon']) !!}
            <span>{{ $menu['label'] }}</span>
        </a>
    @endforeach

    <a href="{{ route('login') }}" class="{{ request()->routeIs('login') ? 'active' : '' }}">
        {!! $guestIcon('user') !!}
        <span>Masuk</span>
    </a>

</nav>

@if ($guestIsJelajah)
    <div id="guestFilterPanel" class="guest-filter-panel" role="dialog" aria-label="Filter kegiatan" hidden>
        <form id="guestFilterForm" action="{{ route('jelajah') }}" method="GET">
            <input type="hidden" name="keyword" id="guestFilterKeyword" value="{{ $guestKeyword }}" @disabled($guestKeyword === '')>

            <div class="guest-filter-header">
                <h2>Filter Kegiatan</h2>
                <button type="button" class="guest-filter-close" id="guestFilterClose" aria-label="Tutup filter">
                    {!! $guestIcon('close', 'h-4 w-4') !!}
                </button>
            </div>

            @foreach ($guestFilterGroups as $key => $group)
                <fieldset class="guest-filter-group" data-filter-group="{{ $key }}">
                    <legend>{{ $group['label'] }}</legend>
                    <input type="hidden" name="{{ $key }}" value="{{ $guestActiveFilters[$key] }}" @disabled($guestActiveFilters[$key] === '')>
                    <div class="guest-filter-options">
                        @foreach ($group['options'] as $value => $label)
                            <button type="button" class="guest-filter-chip" data-filter-value="{{ $value }}"
                                    aria-pressed="{{ $guestActiveFilters[$key] === $value ? 'true' : 'false' }}">
                                {!! $guestIcon('check', 'h-3.5 w-3.5') !!}
                                <span>{{ $label }}</span>
                            </button>
                        @endforeach
                    </div>
                </fieldset>
            @endforeach

            <div class="guest-filter-footer">
                <button type="button" class="guest-filter-reset" id="guestFilterReset">Reset Filter</button>
                <button type="submit" class="guest-filter-apply">Terapkan Filter <span id="guestFilterApplyCount">({{ $guestFilterCount }})</span></button>
            </div>
        </form>
    </div>
@endif

{{-- ================= JAVASCRIPT ================= --}}
<script>
    (() => {

        const $ = id => document.getElementById(id);

        function setupSearch({ wrapper, panel, button, input, close }) {

            [wrapper, panel, button, input, close] =
                [wrapper, panel, button, input, close].map($);

            // Pada Jelajah, search menggunakan form compact, bukan dropdown lama.
            if (![wrapper, panel, button, input, close].every(Boolean)) return () => {};

            const toggleSearch = (open = false) => {

                panel.classList.toggle('active', open);
                wrapper.classList.toggle('search-open', open);
                button.setAttribute('aria-expanded', String(open));

                if (open) input.focus();
            };

            button.addEventListener('click', () =>
                toggleSearch(!panel.classList.contains('active'))
            );

            close.addEventListener('click', () => {
                toggleSearch(false);
                button.focus();
            });

            document.addEventListener('click', e => {
                if (!wrapper.contains(e.target)) toggleSearch(false);
            });

            document.addEventListener('keydown', e => {
                if (e.key === 'Escape' && panel.classList.contains('active')) {
                    toggleSearch(false);
                    button.focus();
                }
            });

            return toggleSearch;
        }

        const desktopSearch = setupSearch({
            wrapper: 'searchWrapperGuest',
            panel: 'searchPanelGuest',
            button: 'searchButtonGuest',
            input: 'searchInputGuest',
            close: 'closeSearchGuest',
        });

        const mobileSearch = setupSearch({
            wrapper: 'mobileSearchWrapperGuest',
            panel: 'mobileSearchGuest',
            button: 'mobileSearchButtonGuest',
            input: 'mobileSearchInputGuest',
            close: 'mobileCloseSearchGuest',
        });

        matchMedia('(min-width: 1024px)').addEventListener('change', () => {
            desktopSearch(false);
            mobileSearch(false);
        });

        matchMedia('(min-width: 1280px)').addEventListener('change', () => desktopSearch(false));

        const filterPanel = $('guestFilterPanel');
        if (!filterPanel) return;

        const filterForm = $('guestFilterForm');
        const filterClose = $('guestFilterClose');
        const filterReset = $('guestFilterReset');
        const filterKeyword = $('guestFilterKeyword');
        const applyCount = $('guestFilterApplyCount');
        const filterTriggers = [$('guestFilterDesk'), $('guestFilterMobile')].filter(Boolean);
        const groups = [...filterPanel.querySelectorAll('[data-filter-group]')];
        const compactForms = filterTriggers.map(trigger => trigger.closest('form'));
        const breakpoint = matchMedia('(min-width: 1024px)');

        let activeTrigger = null;

        const appliedFilters = groups.map(group => {
            const hidden = group.querySelector('input[type="hidden"]');
            const chip = [...group.querySelectorAll('[data-filter-value]')]
                .find(item => item.dataset.filterValue === hidden.value);
            return chip ? { key: hidden.name, label: chip.querySelector('span').textContent.trim() } : null;
        }).filter(Boolean);

        const renderAppliedFilters = () => {
            const container = $('jelajahActiveFilters');
            if (!container) return;
            container.replaceChildren();
            appliedFilters.forEach(filter => {
                const url = new URL(window.location.href);
                url.searchParams.delete(filter.key);
                url.searchParams.delete('page');

                const link = document.createElement('a');
                link.className = 'guest-active-filter';
                link.href = url.toString();
                link.setAttribute('aria-label', 'Hapus filter ' + filter.label);
                const label = document.createElement('span');
                label.textContent = filter.label;
                const close = document.createElement('span');
                close.setAttribute('aria-hidden', 'true');
                close.textContent = '×';
                link.append(label, close);
                container.append(link);
            });
        };

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', renderAppliedFilters, { once: true });
        } else {
            renderAppliedFilters();
        }

        const setGroupValue = (group, value) => {
            const hidden = group.querySelector('input[type="hidden"]');
            hidden.value = value;
            hidden.disabled = !value;
            group.querySelectorAll('[data-filter-value]').forEach(chip => {
                chip.setAttribute('aria-pressed', String(!!value && chip.dataset.filterValue === value));
            });
        };

        const refreshCount = () => {
            const count = groups.filter(group => !!group.querySelector('input[type="hidden"]').value).length;
            applyCount.textContent = '(' + count + ')';
        };

        groups.forEach(group => {
            group.addEventListener('click', e => {
                const chip = e.target.closest('[data-filter-value]');
                if (!chip || !group.contains(chip)) return;
                const hidden = group.querySelector('input[type="hidden"]');
                setGroupValue(group, hidden.value === chip.dataset.filterValue ? '' : chip.dataset.filterValue);
                refreshCount();
            });
        });

        filterReset.addEventListener('click', () => {
            groups.forEach(group => setGroupValue(group, ''));
            refreshCount();
        });

        const positionFilter = () => {
            if (!activeTrigger || filterPanel.hidden) return;
            const rect = activeTrigger.getBoundingClientRect();
            const margin = 12;
            // Beri ruang untuk bottom navigation pada mobile.
            const bottomReserve = breakpoint.matches ? margin : 80;
            const top = rect.bottom + 10;
            filterPanel.style.maxHeight = Math.max(80, window.innerHeight - top - bottomReserve) + 'px';
            const width = filterPanel.offsetWidth;
            const left = Math.max(margin, Math.min(rect.right - width, window.innerWidth - width - margin));
            filterPanel.style.left = left + 'px';
            filterPanel.style.top = top + 'px';
        };

        const closeFilter = (restoreFocus = false) => {
            const previous = activeTrigger;
            filterPanel.hidden = true;
            filterTriggers.forEach(trigger => trigger.setAttribute('aria-expanded', 'false'));
            activeTrigger = null;
            if (restoreFocus && previous) previous.focus();
        };

        filterTriggers.forEach(trigger => {
            trigger.addEventListener('click', () => {
                if (!filterPanel.hidden && activeTrigger === trigger) {
                    closeFilter(true);
                    return;
                }
                activeTrigger = trigger;
                filterPanel.hidden = false;
                filterTriggers.forEach(item => item.setAttribute('aria-expanded', String(item === trigger)));
                positionFilter();
                filterClose.focus();
            });
        });

        filterClose.addEventListener('click', () => closeFilter(true));

        document.addEventListener('click', e => {
            if (!filterPanel.hidden && !filterPanel.contains(e.target)
                && !filterTriggers.some(trigger => trigger.contains(e.target))) {
                closeFilter();
            }
        });

        document.addEventListener('keydown', e => {
            if (e.key === 'Escape' && !filterPanel.hidden) {
                e.preventDefault();
                closeFilter(true);
            }
        });

        window.addEventListener('resize', positionFilter);
        breakpoint.addEventListener('change', () => closeFilter());

        filterForm.addEventListener('submit', () => {
            const search = activeTrigger?.closest('form')?.querySelector('input[name="keyword"]');
            filterKeyword.value = (search?.value ?? filterKeyword.value).trim();
            filterKeyword.disabled = !filterKeyword.value;
        });
     
        compactForms.forEach(form => {
            const keyword = form.querySelector('input[name="keyword"]');
            keyword.addEventListener('input', () => {
                compactForms.forEach(other => {
                    if (other !== form) other.querySelector('input[name="keyword"]').value = keyword.value;
                });
            });
            form.addEventListener('submit', () => {
                keyword.value = keyword.value.trim();
            });
        });
        refreshCount();


    })();
</script>