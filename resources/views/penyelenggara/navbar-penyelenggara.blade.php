{{--
    Cara pakai:
    @include('penyelenggara.navbar-penyelenggara', ['menuAktif' => 'kegiatan'])

    Nilai $menuAktif: 'beranda' | 'kegiatan' | 'peserta'
--}}
@php
    $menuAktif = $menuAktif ?? 'beranda';

    $userHost  = auth()->user();
    $namaHost  = $userHost->name ?? 'Penyelenggara';
    $labelRole = in_array($userHost->role ?? '', ['organizer', 'penyelenggara'], true)
        ? 'Penyelenggara'
        : ucfirst($userHost->role ?? 'Penyelenggara');

    $inisialHost = collect(explode(' ', trim($namaHost)))
        ->filter()
        ->take(2)
        ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))
        ->implode('') ?: 'P';

    // Satu sumber data menu — dipakai desktop & mobile
    $menuNav = [
        ['kunci' => 'beranda',  'label' => 'Beranda',       'route' => route('penyelenggara.dashboard')],
        ['kunci' => 'kegiatan', 'label' => 'Kegiatan Saya', 'route' => route('penyelenggara.kegiatan')],
        ['kunci' => 'peserta',  'label' => 'Kelola Peserta','route' => '#'],
    ];

    $kelasMenu = fn ($kunci) => $menuAktif === $kunci
        ? 'border-[#720011] text-[#720011]'
        : 'border-transparent text-[#584140] hover:text-[#720011]';

    $kelasMenuMobile = fn ($kunci) => $menuAktif === $kunci
        ? 'bg-[#FFF1F0] font-semibold'
        : 'font-medium text-[#584140] hover:bg-[#FFF1F0]';
@endphp

<header class="relative z-40 border-b border-[#720011]/10 bg-[#FFF8F7]">
    {{-- PERUBAHAN: Gunakan flex & justify-between agar item kanan selalu mentok ke kanan --}}
    <div class="mx-auto flex h-16 w-full max-w-[1280px] items-center justify-between gap-3 px-4 sm:px-6 lg:px-12">

        {{-- Logo --}}
        <a href="{{ route('penyelenggara.dashboard') }}" class="w-fit shrink-0">
            <img src="{{ asset('images/logo-fomo.png') }}" alt="FOMO" class="h-6 w-auto">
        </a>

        {{-- Menu tengah (layar lebar) --}}
        <nav class="hidden flex-1 items-center justify-center gap-8 md:flex">
            @foreach ($menuNav as $item)
                <a href="{{ $item['route'] }}"
                   class="border-b-2 pb-1 text-[14px] font-semibold leading-[18px] tracking-[0.14px] transition {{ $kelasMenu($item['kunci']) }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        {{-- Kanan: lonceng + akun --}}
        <div class="flex shrink-0 items-center justify-end gap-2 sm:gap-3">

            <a href="#" aria-label="Notifikasi" class="relative text-[#720011]">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 8a6 6 0 00-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4"/>
                </svg>
                <span class="absolute -right-1 -top-1 h-2.5 w-2.5 rounded-full bg-[#FF3B3B]"></span>
            </a>

            {{-- Akun + dropdown --}}
            <div class="relative">
                <button type="button" id="hostTombolAkun" aria-label="Menu akun" aria-expanded="false"
                        class="flex items-center gap-1 rounded-full border border-[#720011]/10 bg-white py-0.5 pl-0.5 pr-2 shadow-sm transition hover:shadow">
                    <span class="flex h-7 w-7 items-center justify-center rounded-full bg-[#720011] text-[10px] font-bold text-white">
                        {{ $inisialHost }}
                    </span>
                    <span id="hostPanahAkun" class="text-[#720011] transition-transform duration-200">
                        <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6"/>
                        </svg>
                    </span>
                </button>

                <div id="hostPanelAkun"
                     class="absolute right-0 top-11 z-50 hidden w-[216px] max-w-[calc(100vw-2rem)] rounded-2xl border border-[#720011]/5 bg-white p-3.5 text-[#70020F] shadow-[0_10px_30px_rgba(114,0,17,0.15)]">

                    <p class="text-sm font-extrabold leading-tight">{{ $namaHost }}</p>
                    <p class="mt-0.5 break-all text-[11px] text-[#720011]/60">{{ $userHost->email ?? '' }}</p>

                    <span class="mt-2 inline-block rounded-full bg-[#FFE3E3] px-2.5 py-0.5 text-[10px] font-semibold">
                        {{ $labelRole }}
                    </span>

                    <div class="my-2.5 border-t border-[#FFD0D5]"></div>

                    {{-- Menu navigasi (hanya tampil di layar sempit) --}}
                    <div class="md:hidden">
                        @foreach ($menuNav as $item)
                            <a href="{{ $item['route'] }}"
                               class="block rounded-lg px-2 py-1.5 text-xs transition {{ $kelasMenuMobile($item['kunci']) }}">
                                {{ $item['label'] }}
                            </a>
                        @endforeach
                        <div class="my-2.5 border-t border-[#FFD0D5]"></div>
                    </div>

                    <a href="{{ route('akun') }}"
                       class="block rounded-lg px-2 py-1.5 text-xs font-medium transition hover:bg-[#FFF1F0]">
                        Pengaturan Akun
                    </a>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="block w-full rounded-lg px-2 py-1.5 text-left text-xs font-medium text-[#E11D2E] transition hover:bg-red-50">
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>

<script>
    // Dropdown akun penyelenggara (IIFE supaya tidak bentrok dengan script halaman)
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
            if (!panel.contains(e.target)) tutup();
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') tutup();
        });
    })();
</script>