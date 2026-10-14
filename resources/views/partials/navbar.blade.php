@php
    $user = session('user');
    $inisial = $user
        ? collect(explode(' ', trim($user['name'])))->filter()->take(2)
            ->map(fn ($kata) => mb_strtoupper(mb_substr($kata, 0, 1)))->implode('')
        : null;
    $active = $active ?? '';
    $aktif = 'border-b-2 border-[#75000F] pb-1 font-semibold text-[#75000F]';
    $biasa = 'transition hover:text-[#75000F]';
@endphp

<header>
    <nav class="mx-auto flex w-full max-w-[1800px] items-center justify-between px-6 py-4 md:px-[6%]">
        <a href="{{ route('home') }}">
            <img src="{{ asset('images/logo-fomo.png') }}" alt="FOMO" class="h-6 w-auto">
        </a>

        <ul class="hidden items-center gap-8 text-sm font-medium text-[#9B2C4A] md:flex">
            <li><a href="{{ route('home') }}" class="{{ $active === 'beranda' ? $aktif : $biasa }}">Beranda</a></li>
            <li><a href="{{ route('jelajah') }}" class="{{ $active === 'jelajah' ? $aktif : $biasa }}">Jelajah</a></li>
            <li><a href="{{ $user ? '#' : route('login') }}" class="{{ $biasa }}">Tiket Saya</a></li>
        </ul>

        @if ($user)
            <div class="flex items-center gap-3">
                <button type="button" aria-label="Notifikasi" class="relative rounded-full p-2 text-[#75000F] transition hover:bg-[#FFE4E6]">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2a2 2 0 01-.6 1.4L4 17h5m6 0a3 3 0 11-6 0"/></svg>
                    <span class="absolute right-1.5 top-1.5 h-2 w-2 rounded-full bg-[#75000F]"></span>
                </button>

                <details class="relative">
                    <summary class="flex cursor-pointer list-none items-center gap-1">
                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-[#75000F] text-xs font-bold text-white">{{ $inisial }}</span>
                        <svg class="h-3 w-3 text-[#75000F]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                    </summary>
                    <div class="absolute right-0 z-20 mt-2 w-48 rounded-xl bg-white p-2 shadow-lg shadow-[#75000F]/15">
                        <p class="px-3 pt-1 text-sm font-semibold text-[#4A0510]">{{ $user['name'] }}</p>
                        <p class="truncate px-3 pb-2 text-xs text-[#9B2C4A]">{{ $user['email'] }}</p>
                        <form method="POST" action="{{ route('logout') }}" class="border-t border-[#FBD5DD] pt-1">
                            @csrf
                            <button type="submit" class="w-full rounded-lg px-3 py-2 text-left text-sm text-[#4A0510] hover:bg-[#FFF5F5]">Keluar</button>
                        </form>
                    </div>
                </details>
            </div>
        @else
            <a href="{{ route('login') }}"
               class="rounded-full bg-[#75000F] px-5 py-2 text-sm font-semibold text-white transition hover:bg-[#5E000C]">Masuk</a>
        @endif
    </nav>
</header>