@php
    $adaNotifBaru = \App\Models\WebNotification::where('user_id', auth()->id())
        ->where('is_read', false)
        ->exists();
    $menuAktif = $menuAktif ?? match (true) {
        request()->routeIs('penyelenggara.akun') => 'akun',
        request()->routeIs('penyelenggara.notifikasi') => 'notifikasi',
        request()->routeIs('penyelenggara.pendapatan*') => 'pendapatan',
        request()->routeIs('penyelenggara.peserta') => 'kelola-peserta',
        request()->routeIs('penyelenggara.kegiatan') => 'kegiatan',
        default => 'beranda',
    };
    $adaKegiatanAktif = $adaKegiatanAktif ?? false;

    $userHost  = auth()->user();
    $organizer = $userHost->organizerProfile; // Ambil data komunitas
    
    // Prioritas nama: Nama Komunitas -> Nama User -> Default
    $namaHost  = $organizer->organization_name ?? $userHost->name ?? 'Penyelenggara';
    $emailHost = $userHost->email ?? '';
    
    $labelRole = in_array($userHost->role ?? '', ['organizer', 'penyelenggara'], true)
        ? 'Penyelenggara'
        : ucfirst($userHost->role ?? 'Penyelenggara');

    // Logika Inisial dari Nama Komunitas (Sama seperti di profil)
    $kata = array_values(array_filter(explode(' ', trim($namaHost))));
    if (count($kata) >= 2) {
        $inisialHost = mb_strtoupper(mb_substr($kata[0], 0, 1) . mb_substr($kata[1], 0, 1));
    } else {
        $inisialHost = mb_strtoupper(mb_substr($namaHost, 0, 2)) ?: 'P';
    }

    // Cek apakah punya Avatar
    $avatarHost = $userHost?->avatar_url;

    // Satu sumber data menu — dipakai desktop & mobile
    $menuNav = [
        ['kunci' => 'beranda',        'label' => 'Beranda',        'route' => route('penyelenggara.dashboard')],
        ['kunci' => 'kegiatan',       'label' => 'Kegiatan Saya',  'route' => route('penyelenggara.kegiatan')],
        ['kunci' => 'kelola-peserta', 'label' => 'Kelola Peserta', 'route' => route('penyelenggara.peserta')],
        ['kunci' => 'pendapatan',     'label' => 'Pendapatan',     'route' => route('penyelenggara.pendapatan')],
    ];

    $hostIcons = [
        'beranda' => 'M3 10l9-7 9 7v10H3zM9 20v-8h6v8',
        'kegiatan' => 'M5 5h14a1 1 0 011 1v14H4V6a1 1 0 011-1zM8 3v4m8-4v4M4 10h16',
        'kelola-peserta' => 'M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2M13 7a4 4 0 11-8 0 4 4 0 018 0zM22 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75',
        'pendapatan' => 'M3 7a2 2 0 012-2h14a2 2 0 012 2v2M3 7v10a2 2 0 002 2h14a2 2 0 002-2v-2m0-6h-5a2 2 0 100 4h5V9z',
        'akun' => 'M12 4a4 4 0 100 8 4 4 0 000-8zM4 21v-2a8 8 0 0116 0v2',
        'bell' => 'M18 8a6 6 0 00-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4',
        'logout' => 'M10 17l5-5-5-5m5 5H3m12-9h4a2 2 0 012 2v14a2 2 0 01-2 2h-4',
    ];
    $hostIcon = fn ($name, $class = 'h-5 w-5') =>
        '<svg class="'.$class.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="'.($hostIcons[$name] ?? '').'"/></svg>';
    $menuMobileHost = [...$menuNav, ['kunci' => 'akun', 'label' => 'Akun', 'route' => route('penyelenggara.akun')]];
@endphp

<style>
    /* Ruang untuk navbar fixed; tidak mengubah padding konten halaman. */
    #hostNavSpacer { height: 88px; }
    #hostNavbar { position: fixed; inset: 0 0 auto; z-index: 100; padding: 16px 3% 0; }
    #hostNavbar .host-nav-shell {
        display: grid; grid-template-columns: 1fr auto 1fr; align-items: center;
        max-width: 1800px; margin: auto; min-height: 60px; padding: 10px 40px;
        border: 1px solid rgba(255,255,255,.7); border-radius: 999px;
        background: rgba(255,255,255,.7); backdrop-filter: blur(20px);
        box-shadow: 0 8px 25px rgba(117,0,15,.10);
    }
    .host-nav-links { display: flex; align-items: center; gap: 40px; }
    .host-nav-link { position: relative; padding: 8px 0; color: #475569; font-size: 14px; font-weight: 600; white-space: nowrap; }
    .host-nav-link:hover, .host-nav-link.active { color: #75000F; }
    .host-nav-link::after { content: ''; position: absolute; bottom: 0; left: 50%; width: 0; height: 2px; transform: translateX(-50%); background: #75000F; border-radius: 5px; transition: width .2s; }
    .host-nav-link:hover::after, .host-nav-link.active::after { width: 100%; }
    #hostBottomNav { display: none; }
    @media (min-width: 1280px) { .host-nav-links { gap: 64px; } }
    @media (max-width: 1023px) {
        html, body { overflow-x: hidden; }
        #hostNavSpacer { height: 58px; }
        #hostNavbar { padding: 0; }
        #hostNavbar .host-nav-shell { display: flex; justify-content: space-between; min-height: 58px; padding: 0 16px; border: 0; border-bottom: 1px solid rgba(117,0,15,.06); border-radius: 0; background: rgba(255,245,245,.9); box-shadow: none; }
        .host-nav-links { display: none; }
        #hostBottomNav { position: fixed; inset: auto 0 0; z-index: 100; display: grid; grid-template-columns: repeat(5,minmax(0,1fr)); background: rgba(255,255,255,.96); backdrop-filter: blur(20px); box-shadow: 0 -5px 25px rgba(117,0,15,.07); padding-bottom: env(safe-area-inset-bottom,0px); }
        #hostBottomNav a { position: relative; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; min-height: 60px; gap: 3px; padding: 4px 2px; font-size: 9.5px; line-height: 1.15; font-weight: 500; color: #8C8C95; text-decoration: none; }
        #hostBottomNav svg { width: 20px; height: 20px; }
        #hostBottomNav a.active { color: #75000F; font-weight: 700; }
        #hostBottomNav a.active::before { content: ''; position: absolute; top: 0; left: 20%; width: 60%; height: 3px; border-radius: 0 0 5px 5px; background: #75000F; }
        body { padding-bottom: calc(68px + env(safe-area-inset-bottom,0px)); }
    }
    @media (prefers-reduced-motion: reduce) { .host-nav-link::after { transition: none; } }
</style>

<header id="hostNavbar" class="font-['Plus_Jakarta_Sans']">
    <div class="host-nav-shell">
        <a href="{{ route('penyelenggara.dashboard') }}" class="w-fit shrink-0">
            <img src="{{ asset('images/logo-fomo.png') }}" alt="FOMO" class="h-7 w-auto transition hover:scale-105">
        </a>
        <nav class="host-nav-links" aria-label="Navigasi penyelenggara">
            @foreach ($menuNav as $item)
                <a href="{{ $item['route'] }}" class="host-nav-link {{ $menuAktif === $item['kunci'] ? 'active' : '' }}" @if ($menuAktif === $item['kunci']) aria-current="page" @endif>{{ $item['label'] }}</a>
            @endforeach
        </nav>
        <div class="flex shrink-0 items-center justify-end gap-3 lg:gap-5">
            <a href="{{ route('penyelenggara.notifikasi') }}" aria-label="{{ $adaNotifBaru ? 'Notifikasi baru' : 'Notifikasi' }}" class="relative flex h-9 w-9 items-center justify-center rounded-full text-[#75000F] transition hover:bg-[#FFDEE2] {{ $menuAktif === 'notifikasi' ? 'bg-[#FFDEE2]' : '' }}">
                {!! $hostIcon('bell', 'h-6 w-6') !!}
                @if ($adaNotifBaru)
                    <span class="absolute right-1 top-1 h-2.5 w-2.5 rounded-full border border-white bg-[#E11D2E]"></span>
                @endif
            </a>
            <span class="hidden h-8 w-px bg-[#75000F]/15 lg:block"></span>
            <div class="relative">
                <button type="button" id="hostTombolAkun" aria-label="Menu akun" aria-expanded="false" aria-controls="hostPanelAkun" class="group flex shrink-0 cursor-pointer items-center gap-2 border-0 bg-transparent p-0 shadow-none focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#75000F] rounded-full">
                    <span class="relative flex h-10 w-10 shrink-0 items-center justify-center overflow-hidden rounded-full bg-[#75000F] text-sm font-bold text-white transition-colors duration-200 group-hover:bg-[#9B2C4A]">
                        {{ $inisialHost }}
                        @if ($avatarHost)
                            <img src="{{ $avatarHost }}" alt="" class="absolute inset-0 h-full w-full object-cover" onerror="this.remove()">
                        @endif
                    </span>
                    <span id="hostPanahAkun" class="text-[#75000F] transition-transform duration-200"><svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6"/></svg></span>
                </button>
                <div id="hostPanelAkun" class="absolute right-0 top-[calc(100%+12px)] z-50 hidden w-[255px] max-w-[calc(100vw-32px)] rounded-2xl border border-[#EBC7D0] bg-white p-4 text-[#75000F] shadow-[0_10px_30px_rgba(117,0,15,0.15)]">
                    <div class="flex items-center gap-3">
                        <span class="relative flex h-11 w-11 shrink-0 items-center justify-center overflow-hidden rounded-full bg-[#75000F] text-sm font-bold text-white">
                            {{ $inisialHost }}
                            @if ($avatarHost)<img src="{{ $avatarHost }}" alt="" class="absolute inset-0 h-full w-full object-cover" onerror="this.remove()">@endif
                        </span>
                        <div class="min-w-0"><p class="break-words text-sm font-extrabold">{{ $namaHost }}</p><p class="mt-1 break-all text-[11px] text-[#9B2C4A]">{{ $emailHost }}</p></div>
                    </div>
                    <span class="mt-3 inline-block rounded-full bg-[#FFDEE2] px-3 py-1 text-[10px] font-semibold">{{ $labelRole }}</span>
                    <div class="my-3 border-t border-[#EBC7D0]"></div>
                    <a href="{{ route('penyelenggara.akun') }}" class="mb-1 flex items-center gap-3 rounded-xl px-3 py-2.5 text-xs font-semibold transition hover:bg-[#FFF5F5]">{!! $hostIcon('akun') !!} Pengaturan Akun</a>
                    <form id="formKeluarHost" action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="button" data-keluar class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-left text-xs font-semibold text-[#E11D2E] transition hover:bg-red-50">{!! $hostIcon('logout') !!} Keluar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>
<div id="hostNavSpacer" aria-hidden="true"></div>
<nav id="hostBottomNav" aria-label="Navigasi mobile penyelenggara" class="font-['Plus_Jakarta_Sans']">
    @foreach ($menuMobileHost as $item)
        <a href="{{ $item['route'] }}" class="{{ $menuAktif === $item['kunci'] ? 'active' : '' }}" @if ($menuAktif === $item['kunci']) aria-current="page" @endif>
            {!! $hostIcon($item['kunci']) !!}
            <span>{{ $item['label'] }}</span>
        </a>
    @endforeach
</nav>

{{-- POP-UP: KONFIRMASI KELUAR --}}
<div id="hostModalKeluar" role="dialog" aria-modal="true" aria-labelledby="hostJudulKeluar"
     class="fixed inset-0 z-[200] hidden items-center justify-center bg-black/40 px-4 backdrop-blur-sm">
    <div class="relative w-full max-w-[400px] rounded-3xl bg-white px-6 pb-6 pt-8 text-center shadow-2xl">
        <button type="button" data-tutup-host aria-label="Tutup"
                class="absolute right-4 top-4 flex h-7 w-7 items-center justify-center rounded-full bg-[#FFE4E6] text-[#75000F] transition hover:bg-[#FBD5DD]">
            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
        <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-[#FFE4E6] text-[#75000F]">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
        </span>
        <h2 id="hostJudulKeluar" class="mt-4 text-base font-bold text-[#75000F]">Anda yakin keluar?</h2>
        <div class="mt-6 grid grid-cols-2 gap-3">
            <button type="button" data-tutup-host
                    class="rounded-full border border-[#E8B4BD] bg-white py-2.5 text-xs font-semibold text-[#75000F] transition hover:bg-[#FFF0F1]">Tidak</button>
            <button type="button" id="hostKonfirmasiKeluar"
                    class="rounded-full bg-[#75000F] py-2.5 text-xs font-semibold text-white transition hover:bg-[#5E000C]">Keluar</button>
        </div>
    </div>
</div>

{{-- POP-UP: TIDAK DAPAT KELUAR --}}
<div id="hostModalTolak" role="dialog" aria-modal="true" aria-labelledby="hostJudulTolak"
     class="fixed inset-0 z-[200] hidden items-center justify-center bg-black/40 px-4 backdrop-blur-sm">
    <div class="relative w-full max-w-[400px] rounded-3xl bg-white px-6 pb-6 pt-8 text-center shadow-2xl">
        <button type="button" data-tutup-host aria-label="Tutup"
                class="absolute right-4 top-4 flex h-7 w-7 items-center justify-center rounded-full bg-[#FFE4E6] text-[#75000F] transition hover:bg-[#FBD5DD]">
            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
        <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-[#FFE4E6] text-[#75000F]">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
        </span>
        <h2 id="hostJudulTolak" class="mt-4 text-base font-bold text-[#75000F]">Tidak dapat keluar!</h2>
        <p class="mt-2 text-[11px] leading-relaxed text-[#9B2C4A]">Kegiatan yang telah dibuat tetap aktif dan tidak dapat dibatalkan</p>
        <div class="mt-6 grid grid-cols-2 gap-3">
            <button type="button" data-tutup-host
                    class="rounded-full border border-[#E8B4BD] bg-white py-2.5 text-xs font-semibold text-[#75000F] transition hover:bg-[#FFF0F1]">Kembali</button>
            <button type="button" data-tutup-host
                    class="rounded-full bg-[#75000F] py-2.5 text-xs font-semibold text-white transition hover:bg-[#5E000C]">Mengerti</button>
        </div>
    </div>
</div>

<script>
    // Dropdown akun
    (function () {
        const tombol = document.getElementById('hostTombolAkun');
        const panel  = document.getElementById('hostPanelAkun');
        const panah  = document.getElementById('hostPanahAkun');

        if (!tombol || !panel) return;

        const tutup = () => {
            panel.classList.add('hidden');
            panah.classList.remove('rotate-180');
            tombol.setAttribute('aria-expanded', 'false');
        };

        tombol.addEventListener('click', (e) => {
            e.stopPropagation();
            const buka = panel.classList.toggle('hidden') === false;
            panah.classList.toggle('rotate-180', buka);
            tombol.setAttribute('aria-expanded', buka ? 'true' : 'false');
        });

        document.addEventListener('click', (e) => {
            if (!panel.contains(e.target) && !tombol.contains(e.target)) tutup();
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !panel.classList.contains('hidden')) { tutup(); tombol.focus(); }
        });
    })();

    (function () {
        const modalKeluar = document.getElementById('hostModalKeluar');
        const modalTolak  = document.getElementById('hostModalTolak');
        const formKeluar  = document.getElementById('formKeluarHost');
        const adaKegiatanAktif = @json($adaKegiatanAktif);

        if (!modalKeluar || !modalTolak || !formKeluar) return;

        let previousOverflow = '';
        const buka = (m) => {
            previousOverflow = document.body.style.overflow;
            m.classList.remove('hidden'); m.classList.add('flex');
            document.body.style.overflow = 'hidden';
            m.querySelector('[data-tutup-host]')?.focus();
        };
        const tutup = (m) => {
            if (m.classList.contains('hidden')) return;
            m.classList.add('hidden'); m.classList.remove('flex');
            document.body.style.overflow = previousOverflow;
            document.getElementById('hostTombolAkun')?.focus();
        };
        const tutupSemua = () => { tutup(modalKeluar); tutup(modalTolak); };

        document.addEventListener('click', (e) => {
            if (e.target.closest('#formKeluarHost [data-keluar]')) {
                document.getElementById('hostPanelAkun')?.classList.add('hidden');
                document.getElementById('hostPanahAkun')?.classList.remove('rotate-180');
                document.getElementById('hostTombolAkun')?.setAttribute('aria-expanded', 'false');
                buka(modalKeluar);
                return;
            }

            if (e.target.closest('#hostKonfirmasiKeluar')) {
                if (adaKegiatanAktif) { tutup(modalKeluar); buka(modalTolak); return; }
                formKeluar.submit();
                return;
            }

            if (e.target.closest('#hostModalKeluar [data-tutup-host], #hostModalTolak [data-tutup-host]') || e.target === modalKeluar || e.target === modalTolak) {
                tutupSemua();
            }
        });

        document.addEventListener('keydown', (e) => { if (e.key === 'Escape') tutupSemua(); });
    })();
</script>