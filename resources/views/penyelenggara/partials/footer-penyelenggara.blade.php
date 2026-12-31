<style>
    #footerFomo { background: #FFF5F5; font-family: 'Plus Jakarta Sans', sans-serif; }
    #footerFomo .footer-title { margin-bottom: 12px; color: #75000F; font-size: 14px; font-weight: 700; }
    #footerFomo .footer-links { display: flex; flex-direction: column; gap: 8px; }
    #footerFomo .footer-links a, #footerFomo .footer-links span { color: #9B2C4A; font-size: 12px; line-height: 1.7; transition: color .2s; }
    #footerFomo .footer-links a:hover { color: #75000F; text-decoration: underline; }
    @media (max-width: 767px) {
        #footerFomo .footer-title { margin-bottom: 10px; font-size: 12.5px; }
        #footerFomo .footer-links { gap: 8px; }
        #footerFomo .footer-links a, #footerFomo .footer-links span { font-size: 11px; }
    }
</style>

<footer id="footerFomo" class="mt-8 border-t border-[#EBC7D0] bg-[#FFF5F5]">
    <div class="mx-auto max-w-[1800px] px-5 py-6 md:px-[7.5%] lg:py-10">
        <div class="grid grid-cols-2 gap-x-5 gap-y-5 lg:grid-cols-[2fr_1fr_1fr] lg:gap-12">
            <div class="col-span-2 lg:col-span-1">
                <a href="{{ route('penyelenggara.dashboard') }}">
                    <img src="{{ asset('images/logo-fomo.png') }}" alt="FOMO" class="h-7 w-auto sm:h-8">
                </a>

                <p class="mt-2.5 text-xs font-bold text-[#75000F]">Explore. Connect. Experience.</p>

                <p class="mt-1.5 max-w-[320px] text-[11px] leading-relaxed text-[#9B2C4A] sm:text-xs">
                    Temukan pengalaman baru dan terhubung
                    dengan komunitas favoritmu bersama FOMO.
                </p>

                @include('partials.footer-socials', [
                    'wrapperClass' => 'mt-3.5 flex items-center gap-4 text-[#75000F]',
                    'iconClass' => 'h-[17px] w-[17px]',
                ])
            </div>

            <div>
                <h3 class="footer-title">Navigasi</h3>
                <ul class="footer-links">
                    <li><a href="{{ route('penyelenggara.dashboard') }}">Beranda</a></li>
                    <li><a href="{{ route('penyelenggara.kegiatan') }}">Kegiatan Saya</a></li>
                    <li><a href="{{ route('penyelenggara.peserta') }}">Kelola Peserta</a></li>
                    <li><a href="{{ route('penyelenggara.pendapatan') }}">Pendapatan</a></li>
                </ul>
            </div>

            <div>
                <h3 class="footer-title">Informasi</h3>
                <ul class="footer-links">
                    <li><a href="{{ route('faq') }}">Bantuan / FAQ</a></li>
                    <li><a href="{{ route('penyelenggara.dashboard') }}#section-membership">Membership Penyelenggara</a></li>
                    <li><a href="{{ route('privacy') }}">Kebijakan Privasi</a></li>
                    <li><a href="{{ route('terms') }}">Syarat &amp; Ketentuan</a></li>
                </ul>
            </div>
        </div>
    </div>

    <div class="bg-[#75000F]">
        <div class="mx-auto flex max-w-[1800px] flex-col items-center justify-between gap-1 px-5 py-3 text-center md:flex-row md:px-[7.5%]">
            <p class="text-[10px] text-[#FFF5F5]">&copy; {{ date('Y') }} FOMO. All rights reserved.</p>
            <p class="text-[10px] text-[#FFF5F5]">Made with ♡ by FOMO Team</p>
        </div>
    </div>
</footer>

@include('partials.faq')
