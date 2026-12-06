@php
    $footerLogin = Auth::check() || session('user.role') === 'peserta';
    $footerIsHome = request()->routeIs('home');

    $footerSocials = [
        'Instagram' => 'M7 3h10a4 4 0 014 4v10a4 4 0 01-4 4H7a4 4 0 01-4-4V7a4 4 0 014-4zM16 12a4 4 0 11-8 0 4 4 0 018 0zM17.5 6.5h.01',
        'TikTok'    => 'M14 3v13a4 4 0 11-4-4M14 3c0 4 3 6 7 6',
        'Email'     => 'M3 5h18v14H3zM3 6l9 7 9-7',
    ];
@endphp

<style>
    #footerFomo { background: #FFF5F5; font-family: 'Plus Jakarta Sans', sans-serif; }
    #footerFomo .footer-title { margin-bottom: 12px; color: #75000F; font-size: 14px; font-weight: 700; }
    #footerFomo .footer-links { display: flex; flex-direction: column; gap: 8px; }
    #footerFomo .footer-links a,
    #footerFomo .footer-links span { color: #9B2C4A; font-size: 12px; line-height: 1.7; transition: color .2s; }
    #footerFomo .footer-links a:hover { color: #75000F; text-decoration: underline; }
    @media (max-width: 767px) {
        #footerFomo .footer-title { margin-bottom: 15px; font-size: 13px; }
        #footerFomo .footer-links { gap: 11px; }
        #footerFomo .footer-links a,
        #footerFomo .footer-links span { font-size: 11px; }
    }
</style>

<footer id="footerFomo" class="border-t border-[#EBC7D0] bg-[#FFF5F5]">
    <div class="mx-auto max-w-[1800px] px-5 py-7 md:px-[7.5%] lg:py-10">
        <div class="grid grid-cols-2 gap-x-5 gap-y-6 lg:grid-cols-[2fr_1fr_1fr] lg:gap-12">

            <div class="col-span-2 lg:col-span-1">
                <a href="{{ route('home') }}">
                    <img src="{{ asset('images/logo-fomo.png') }}" alt="FOMO" class="h-8 w-auto">
                </a>

                <p class="mt-3 text-xs font-bold text-[#75000F]">Explore. Connect. Experience.</p>

                <p class="mt-2 max-w-[320px] text-xs leading-relaxed text-[#9B2C4A]">
                    Temukan pengalaman baru dan terhubung
                    dengan komunitas favoritmu bersama FOMO.
                </p>

                <div class="mt-4 flex items-center gap-4 text-[#75000F]">
                    @foreach ($footerSocials as $name => $path)
                        <span title="{{ $name }}" aria-label="{{ $name }}">
                            <svg viewBox="0 0 24 24" class="h-[18px] w-[18px]" fill="none" stroke="currentColor"
                                 stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                <path d="{{ $path }}"/>
                            </svg>
                        </span>
                    @endforeach
                </div>
            </div>

            <div>
                <h3 class="footer-title">Navigasi</h3>
                <ul class="footer-links">
                    <li><a href="{{ route('home') }}">Beranda</a></li>
                    <li><a href="{{ route('jelajah') }}">Jelajah Event</a></li>
                    <li><a href="{{ $footerLogin ? route('tiket.saya') : route('login') }}">Tiket Saya</a></li>
                    @if ($footerLogin)
                        <li><a href="{{ route('akun') }}">Pengaturan Akun</a></li>
                    @endif
                </ul>
            </div>

            <div>
                <h3 class="footer-title">Informasi</h3>
                <ul class="footer-links">
                    <li><a href="{{ $footerIsHome ? '#cara-kerja' : route('home') . '#cara-kerja' }}">Cara Kerja FOMO</a></li>
                    <li><a href="{{ $footerIsHome ? '#premiumMembership' : route('home') . '#premiumMembership' }}">Premium Membership</a></li>
                    <li><span>Kebijakan Privasi</span></li>
                    <li><span>Syarat &amp; Ketentuan</span></li>
                </ul>
            </div>

        </div>
    </div>

    <div class="bg-[#75000F]">
        <div class="mx-auto flex max-w-[1800px] flex-col items-center justify-between gap-1.5 px-5 py-3 text-center md:flex-row md:px-[7.5%]">
            <p class="text-[10px] text-[#FFF5F5]">&copy; {{ date('Y') }} FOMO. All rights reserved.</p>
            <p class="text-[10px] text-[#FFF5F5]">Made with ♡ by FOMO Team</p>
        </div>
    </div>
</footer>
