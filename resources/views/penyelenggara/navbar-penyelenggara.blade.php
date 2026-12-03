@php
    $adaNotifBaru = \App\Models\WebNotification::where('user_id', auth()->id())
        ->where('is_read', false)
        ->exists();
    $menuAktif = $menuAktif ?? 'beranda';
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
    $avatarHost = !empty($userHost->avatar) ? asset('storage/' . $userHost->avatar) : null;

    // Satu sumber data menu — dipakai desktop & mobile
    $menuNav = [
        ['kunci' => 'beranda',        'label' => 'Beranda',        'route' => route('penyelenggara.dashboard')],
        ['kunci' => 'kegiatan',       'label' => 'Kegiatan Saya',  'route' => route('penyelenggara.kegiatan')],
        ['kunci' => 'kelola-peserta', 'label' => 'Kelola Peserta', 'route' => route('penyelenggara.peserta')],
    ];

    $kelasMenu = fn ($kunci) => $menuAktif === $kunci
        ? 'border-[#720011] text-[#720011]'
        : 'border-transparent text-[#584140] hover:text-[#720011]';

    $kelasMenuMobile = fn ($kunci) => $menuAktif === $kunci
        ? 'bg-[#FFF1F0] font-semibold'
        : 'font-medium text-[#584140] hover:bg-[#FFF1F0]';
@endphp

<header class="relative z-40 border-b border-[#720011]/10 bg-[#FFF6F7]">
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
                <a href="{{ route('penyelenggara.notifikasi') }}" aria-label="Notifikasi" class="relative text-[#720011]">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 8a6 6 0 00-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4"/>
                    </svg>
                    
                    {{-- HANYA TAMPILKAN TITIK MERAH JIKA ADA NOTIF BARU --}}
                    @if($adaNotifBaru)
                        <span class="absolute -right-1 -top-1 h-2.5 w-2.5 rounded-full bg-[#FF3B3B]"></span>
                    @endif
                </a>


            {{-- Akun + dropdown --}}
            <div class="relative">
                <button type="button" id="hostTombolAkun" aria-label="Menu akun" aria-expanded="false"
                        class="flex items-center gap-1 rounded-full border border-[#720011]/10 bg-white py-0.5 pl-0.5 pr-2 shadow-sm transition hover:shadow">
                    <span class="flex h-7 w-7 shrink-0 items-center justify-center overflow-hidden rounded-full bg-[#720011] text-[10px] font-bold text-white">
                        @if($avatarHost)
                            <img src="{{ $avatarHost }}" alt="Profil" class="h-full w-full object-cover">
                        @else
                            {{ $inisialHost }}
                        @endif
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

                    <a href="{{ route('penyelenggara.akun') }}" class="mb-1 block rounded-lg bg-[#FFF1F0] px-3 py-2 text-xs font-bold text-[#75000F] transition hover:bg-[#FFE4E6]">
                        Pengaturan Akun
                    </a>

                    <form id="formKeluarHost" action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="button" data-keluar
                                class="block w-full rounded-lg px-2 py-1.5 text-left text-xs font-medium text-[#E11D2E] transition hover:bg-red-50">
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>

{{-- POP-UP: KONFIRMASI KELUAR --}}
<div id="hostModalKeluar" role="dialog" aria-modal="true" aria-labelledby="hostJudulKeluar"
     class="fixed inset-0 z-[100] hidden items-center justify-center bg-black/40 px-4 backdrop-blur-sm">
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
     class="fixed inset-0 z-[100] hidden items-center justify-center bg-black/40 px-4 backdrop-blur-sm">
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
            if (!panel.contains(e.target)) tutup();
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') tutup();
        });
    })();

    (function () {
        const modalKeluar = document.getElementById('hostModalKeluar');
        const modalTolak  = document.getElementById('hostModalTolak');
        const formKeluar  = document.getElementById('formKeluarHost');
        const adaKegiatanAktif = @json($adaKegiatanAktif);

        if (!modalKeluar || !modalTolak || !formKeluar) return;

        const buka  = (m) => { m.classList.remove('hidden'); m.classList.add('flex'); document.body.style.overflow = 'hidden'; };
        const tutup = (m) => { m.classList.add('hidden'); m.classList.remove('flex'); document.body.style.overflow = ''; };
        const tutupSemua = () => { tutup(modalKeluar); tutup(modalTolak); };

        document.addEventListener('click', (e) => {
            if (e.target.closest('[data-keluar]')) {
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

            if (e.target.closest('[data-tutup-host]') || e.target === modalKeluar || e.target === modalTolak) {
                tutupSemua();
            }
        });

        document.addEventListener('keydown', (e) => { if (e.key === 'Escape') tutupSemua(); });
    })();
</script>