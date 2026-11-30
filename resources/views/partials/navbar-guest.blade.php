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
        'login'   => 'M10 17l5-5-5-5m5 5H3m12-9h4a2 2 0 012 2v14a2 2 0 01-2 2h-4',
    ];

    $guestIcon = fn ($name, $class = 'h-5 w-5') =>
        '<svg class="' . $class . '" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">'
        . '<path stroke-linecap="round" stroke-linejoin="round" d="' . ($guestIcons[$name] ?? '') . '"/></svg>';

    /* Form search dipakai di desktop dan mobile (isi sama, hanya id berbeda) */
    $searchForm = fn ($formId, $inputId, $closeId) =>
        '<form id="' . $formId . '" action="' . route('jelajah') . '" method="GET" role="search" class="guest-search-bar">'
        . '<button type="submit" aria-label="Cari kegiatan">' . $guestIcon('search') . '</button>'
        . '<input id="' . $inputId . '" type="text" name="keyword" value="' . e(request('keyword')) . '"'
        . ' placeholder="Cari kegiatan..." aria-label="Cari kegiatan" autocomplete="off" enterkeyhint="search">'
        . '<button type="button" id="' . $closeId . '" aria-label="Tutup pencarian">' . $guestIcon('close') . '</button>'
        . '</form>';
@endphp

<style>
    /* ================= SEARCH ================= */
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

    /* ================= DESKTOP KECIL ================= */
    @media (min-width: 1024px) and (max-width: 1279px) {
        #searchPanelGuest {
            position: fixed; top: calc(100% + 12px); right: 16px; transform: none;
            width: min(230px, calc(100vw - 64px));
            background: rgba(255, 255, 255, .7) !important; backdrop-filter: blur(20px);
        }
    }

    /* ================= MOBILE ================= */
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

    @media (prefers-reduced-motion: reduce) {
        .guest-search-bar.active { animation: none; }
    }
</style>

{{-- ================= NAVBAR DESKTOP ================= --}}
<header id="navbarGuest" class="fixed inset-x-0 top-0 z-[100] hidden px-4 pt-4 lg:block lg:px-[3%]">

    <nav class="mx-auto grid max-w-[1800px] grid-cols-[1fr_auto_1fr] items-center rounded-full border border-white/50 bg-white/70 px-10 py-3 shadow-lg shadow-[#75000F]/10 backdrop-blur-xl">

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

        <div class="flex items-center justify-end gap-5">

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

            <span class="h-8 w-px shrink-0 bg-[#75000F]/15"></span>

            <a href="{{ route('login') }}"
               class="flex shrink-0 items-center justify-center gap-2 rounded-full bg-[#75000F] px-7 py-2.5 text-sm font-semibold text-white transition hover:bg-[#52000A]">
                {!! $guestIcon('login', 'h-4 w-4') !!}
                Masuk
            </a>

        </div>

    </nav>

</header>

{{-- ================= HEADER MOBILE ================= --}}
<header id="mobileHeaderGuest">

    <a href="{{ route('home') }}">
        <img src="{{ asset('images/logo-fomo.png') }}" alt="FOMO" class="h-7 w-auto">
    </a>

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

</header>

{{-- ================= BOTTOM NAVIGATION MOBILE ================= --}}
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

{{-- ================= JAVASCRIPT ================= --}}
<script>
    (() => {

        const $ = id => document.getElementById(id);

        function setupSearch({ wrapper, panel, button, input, close }) {

            [wrapper, panel, button, input, close] =
                [wrapper, panel, button, input, close].map($);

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

        /* Tutup search saat ukuran layar berpindah breakpoint */
        matchMedia('(min-width: 1024px)').addEventListener('change', () => {
            desktopSearch(false);
            mobileSearch(false);
        });

        matchMedia('(min-width: 1280px)').addEventListener('change', () => desktopSearch(false));

    })();
</script>