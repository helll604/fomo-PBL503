@php
    $topClass = $topClass ?? '';
    $hasIgImage = file_exists(public_path('images/ig-fomo.jpeg'));

    // Urutan track infinite loop: [clone akhir, slide 1, slide 2, slide 3, clone awal]
    $trackSlides = [
        ['key' => 'ig', 'clone' => true],
        ['key' => 'goers', 'clone' => false],
        ['key' => 'host', 'clone' => false],
        ['key' => 'ig', 'clone' => false],
        ['key' => 'goers', 'clone' => true],
    ];
@endphp

<style>
    /* ================= BANNER TRACK (SAMA SEPERTI BANNER LAMA) ================= */
    #fomoCarousel .banner-slide.vp {
        --sw: 10.5%;
        --u: 1cqw;
        container-type: inline-size;
        position: relative;
        width: 84vw;
        aspect-ratio: 10 / 3;
        flex-shrink: 0;
        border-radius: 18px;
        overflow: hidden;
        background: #70020F;
        -webkit-mask-image:
            radial-gradient(circle at 0 50%, #0000 18px, #000 19px),
            radial-gradient(circle at calc(100% - var(--sw)) 0, #0000 12px, #000 13px),
            radial-gradient(circle at calc(100% - var(--sw)) 100%, #0000 12px, #000 13px);
        -webkit-mask-composite: source-in;
        mask-image:
            radial-gradient(circle at 0 50%, #0000 18px, #000 19px),
            radial-gradient(circle at calc(100% - var(--sw)) 0, #0000 12px, #000 13px),
            radial-gradient(circle at calc(100% - var(--sw)) 100%, #0000 12px, #000 13px);
        mask-composite: intersect;
        color: var(--fg, #fff);
        touch-action: pan-y;
        -webkit-user-select: none;
        user-select: none;
    }

    #fomoCarousel .banner-dot {
        width: 9px;
        height: 9px;
        border-radius: 20px;
        background: #D6A5AE;
        transition: all .3s ease;
    }

    #fomoCarousel .banner-dot.active {
        width: 26px;
        background: #75000F;
    }

    /* ================= ISI SLIDE ================= */
    #fomoCarousel .sl {
        position: relative;
        display: block;
        width: 100%;
        height: 100%;
        color: var(--fg);
        text-decoration: none;
        overflow: hidden;
        cursor: pointer;
    }

    #fomoCarousel .rg {
        position: absolute;
        left: calc(50% - var(--sw) / 2);
        top: 50%;
        border-radius: 50%;
        border: 1px solid currentColor;
        opacity: .16;
        transform: translate(-50%, -50%);
        animation: fomoRp 7s ease-in-out infinite alternate;
        pointer-events: none;
    }

    #fomoCarousel .sh {
        position: absolute;
        left: var(--x);
        top: var(--y);
        width: calc(var(--u) * var(--s));
        height: calc(var(--u) * var(--s));
        transform: translate(-50%, -50%) translate(calc(var(--px, 0) * var(--d) * 1px), calc(var(--py, 0) * var(--d) * .7px));
        transition: transform .5s ease-out;
        pointer-events: none;
    }

    #fomoCarousel .sh i {
        display: block;
        width: 100%;
        height: 100%;
        background: var(--sc);
        animation: fomoFl 4.5s ease-in-out infinite alternate;
        animation-delay: var(--dl);
    }

    #fomoCarousel .sh.star i {
        clip-path: polygon(50% 0, 62% 38%, 100% 50%, 62% 62%, 50% 100%, 38% 62%, 0 50%, 38% 38%);
        animation-name: fomoTw;
    }

    #fomoCarousel .sh.circle i { border-radius: 50%; }
    #fomoCarousel .sh.tri i { clip-path: polygon(50% 0, 100% 100%, 0 100%); }
    #fomoCarousel .sh.sq i { border-radius: 22%; transform: rotate(var(--r)); }

    #fomoCarousel .bt {
        position: absolute;
        z-index: 2;
        inset: 0 var(--sw) 0 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: calc(var(--u) * 2.2) calc(var(--u) * 4) calc(var(--u) * 6.2);
        transform: translate(calc(var(--px, 0) * 8px), calc(var(--py, 0) * 5px));
        transition: transform .4s ease-out;
    }

    #fomoCarousel .h {
        margin: 0;
        max-width: calc(var(--u) * 74);
        font-weight: 800;
        font-size: calc(var(--u) * 3.1);
        line-height: 1.12;
        letter-spacing: -.035em;
    }

    #fomoCarousel .sl.hero .h {
        max-width: calc(var(--u) * 84);
        font-size: calc(var(--u) * 2.55);
    }

    #fomoCarousel .hs {
        margin: calc(var(--u) * .35) 0 0;
        font-size: calc(var(--u) * 1.75);
        font-weight: 700;
        letter-spacing: -.02em;
    }

    #fomoCarousel .h em,
    #fomoCarousel .hs em {
        font-family: 'Instrument Serif', Georgia, serif;
        font-style: italic;
        font-weight: 400;
        font-size: 1.18em;
        letter-spacing: -.01em;
        color: var(--ac);
    }

    #fomoCarousel .w {
        display: inline-block;
        overflow: hidden;
        vertical-align: top;
        padding: .04em .12em .14em .02em;
        margin: -.04em -.12em -.14em -.02em;
    }

    #fomoCarousel .w i {
        display: inline-block;
        font-style: normal;
        transform: translateY(115%);
        transition: transform .8s cubic-bezier(.2, .8, .2, 1);
        transition-delay: calc(var(--i) * 45ms + 120ms);
    }

    #fomoCarousel .banner-slide.on .w i { transform: none; }

    /* Badge Slide 2 */
    #fomoCarousel .host-badge {
        display: inline-block;
        background: #D1122B;
        color: #fff;
        font-size: max(9px, calc(var(--u) * 1.05));
        font-weight: 800;
        letter-spacing: .1em;
        text-transform: uppercase;
        padding: calc(var(--u) * .45) calc(var(--u) * 1.45);
        border-radius: 99px;
        margin-bottom: calc(var(--u) * 1.2);
        transform: rotate(-3deg);
        box-shadow: 0 4px 10px rgba(209, 18, 43, .3);
    }

    /* Logo FOMO (Slide 1) */
    #fomoCarousel .fw {
        position: relative;
        margin: calc(var(--u) * 1.1) 0 calc(var(--u) * 1.0);
        transform: scale(.6) rotate(-8deg);
        opacity: 0;
        transition: transform .9s cubic-bezier(.3, 1.5, .5, 1) .25s, opacity .4s .25s;
    }

    #fomoCarousel .banner-slide.on .fw {
        transform: none;
        opacity: 1;
    }

    #fomoCarousel .fm {
        --r: calc(var(--u) * .85);
        position: relative;
        isolation: isolate;
        display: block;
        font-family: 'Bricolage Grotesque', 'Plus Jakarta Sans', sans-serif;
        font-weight: 800;
        font-size: calc(var(--u) * 10.2);
        line-height: 1;
        letter-spacing: -.04em;
        color: var(--wf);
        padding: 0 .05em;
        animation: fomoBob 4.5s ease-in-out infinite alternate;
    }

    #fomoCarousel .fm::before,
    #fomoCarousel .fm::after {
        content: attr(data-t);
        position: absolute;
        left: .05em;
        top: 0;
        letter-spacing: inherit;
        -webkit-text-stroke: calc(var(--r) * 1.7) var(--ws);
        color: var(--ws);
        z-index: -1;
        text-shadow:
            var(--r) 0 var(--ws),
            calc(var(--r) * -1) 0 var(--ws),
            0 var(--r) var(--ws),
            0 calc(var(--r) * -1) var(--ws),
            calc(var(--r) * .7) calc(var(--r) * .7) var(--ws),
            calc(var(--r) * -.7) calc(var(--r) * .7) var(--ws),
            calc(var(--r) * .7) calc(var(--r) * -.7) var(--ws),
            calc(var(--r) * -.7) calc(var(--r) * -.7) var(--ws);
    }

    #fomoCarousel .fm::after {
        z-index: -2;
        -webkit-text-stroke-color: var(--hs);
        color: var(--hs);
        transform: translate(calc(var(--u) * .85), calc(var(--u) * 1.25));
        text-shadow:
            var(--r) 0 var(--hs),
            calc(var(--r) * -1) 0 var(--hs),
            0 var(--r) var(--hs),
            0 calc(var(--r) * -1) var(--hs),
            calc(var(--r) * .7) calc(var(--r) * .7) var(--hs),
            calc(var(--r) * -.7) calc(var(--r) * .7) var(--hs),
            calc(var(--r) * .7) calc(var(--r) * -.7) var(--hs),
            calc(var(--r) * -.7) calc(var(--r) * -.7) var(--hs);
    }

    #fomoCarousel .sb {
        margin: calc(var(--u) * 1.0) 0 0;
        max-width: calc(var(--u) * 58);
        font-size: max(11px, calc(var(--u) * 1.32));
        font-weight: 500;
        line-height: 1.45;
        opacity: 0;
        transform: translateY(8px);
        transition: opacity .6s .55s, transform .6s .55s;
    }

    #fomoCarousel .sl.hero .sb {
        margin-top: 0;
        max-width: none;
        transition-delay: .65s;
    }

    #fomoCarousel .banner-slide.on .sb {
        opacity: .92;
        transform: none;
    }

    #fomoCarousel .cta {
        display: inline-flex;
        align-items: center;
        gap: calc(var(--u) * .5);
        margin-top: calc(var(--u) * 1.25);
        padding: calc(var(--u) * .68) calc(var(--u) * 1.6);
        border-radius: 999px;
        background: var(--bb);
        color: var(--bc);
        font-size: max(10px, calc(var(--u) * 1.15));
        font-weight: 800;
        opacity: 0;
        transform: translateY(8px);
        transition: opacity .6s .7s, transform .6s .7s, filter .2s;
    }

    #fomoCarousel .banner-slide.on .cta {
        opacity: 1;
        transform: none;
    }

    #fomoCarousel .sl:hover .cta {
        transform: translateY(-2px);
        filter: brightness(1.06);
    }

    #fomoCarousel .bnd {
        position: absolute;
        z-index: 3;
        left: -5%;
        right: -5%;
        bottom: calc(var(--u) * 1.5);
        height: calc(var(--u) * 3.3);
        background: var(--bb);
        color: var(--bc);
        display: flex;
        align-items: center;
        overflow: hidden;
        transform: rotate(var(--br, -1.4deg));
    }

    #fomoCarousel .tk {
        display: flex;
        white-space: nowrap;
        animation: fomoMq 28s linear infinite;
        font-weight: 800;
        font-size: max(10px, calc(var(--u) * 1.15));
        letter-spacing: .16em;
    }

    #fomoCarousel .tk span {
        flex: none;
        padding-right: .6em;
    }

    #fomoCarousel .sl:hover .tk { animation-play-state: paused; }

    /* Sobekan tiket kanan */
    #fomoCarousel .stub {
        position: absolute;
        z-index: 4;
        right: 0;
        top: 0;
        bottom: 0;
        width: var(--sw);
        background: var(--stb);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: space-evenly;
        padding: calc(var(--u) * 2.4) 0;
    }

    #fomoCarousel .stub::before {
        content: "";
        position: absolute;
        left: -1px;
        top: calc(var(--u) * 1.6);
        bottom: calc(var(--u) * 1.6);
        width: 2px;
        background: repeating-linear-gradient(to bottom, currentColor 0 5px, transparent 5px 10px);
        opacity: .45;
    }

    #fomoCarousel .stub .tx {
        writing-mode: vertical-rl;
        transform: rotate(180deg);
        font-size: max(10px, calc(var(--u) * 1.05));
        font-weight: 800;
        letter-spacing: .32em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    #fomoCarousel .stub .brc {
        width: 52%;
        height: calc(var(--u) * 10.5);
        opacity: .9;
    }

    #fomoCarousel .stub .brc svg {
        display: block;
        width: 100%;
        height: 100%;
    }

    /* --- MOCKUP HP & INSTAGRAM (Slide 3) --- */
    #fomoCarousel .sl.ig-slide .bt {
        inset: 0 var(--sw) calc(var(--u) * 5) 0;
        align-items: flex-start;
        text-align: left;
        padding: calc(var(--u) * 2.6) calc(var(--u) * 32) calc(var(--u) * 1.0) calc(var(--u) * 7.5);
    }

    #fomoCarousel .sl.ig-slide .h { max-width: calc(var(--u) * 42); }
    #fomoCarousel .sl.ig-slide .sb { max-width: calc(var(--u) * 40); }

    #fomoCarousel .mockup-wrap {
        position: absolute;
        left: 68%;
        top: 52%;
        transform: translate(-50%, -50%) rotate(3deg);
        width: auto;
        height: 82%;
        aspect-ratio: 1 / 1.85;
        z-index: 2;
        filter: drop-shadow(0 14px 24px rgba(0, 0, 0, .42));
        animation: fomoFloatPhone 6s ease-in-out infinite;
        pointer-events: none;
    }

    #fomoCarousel .phone {
        width: 100%;
        height: 100%;
        background: #141414;
        border-radius: 14% / 7%;
        border: 2.5px solid #444;
        padding: 4% 2.5%;
        position: relative;
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }

    #fomoCarousel .phone-notch {
        position: absolute;
        top: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 44%;
        height: 3.4%;
        background: #141414;
        border-bottom-left-radius: 8px;
        border-bottom-right-radius: 8px;
        z-index: 10;
    }

    #fomoCarousel .phone-screen {
        width: 100%;
        height: 100%;
        border-radius: 9% / 5%;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        background: #fff;
        color: #1E1E1E;
    }

    #fomoCarousel .phone-screen img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: top;
        display: block;
    }

    /* Tampilan IG @fomo.event_ bawaan (single bezel rapi) jika ig-fomo.jpeg belum ada */
    #fomoCarousel .ig-ui {
        display: flex;
        flex-direction: column;
        height: 100%;
        padding: 11% 8% 6%;
        background: #fff;
        font-family: 'Plus Jakarta Sans', sans-serif;
        text-align: left;
    }
    #fomoCarousel .ig-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: calc(var(--u) * .82);
        font-weight: 800;
        color: #1A1A1A;
        padding-bottom: 5%;
        border-bottom: 1px solid #F2E4E6;
    }
    #fomoCarousel .ig-prof {
        display: flex;
        align-items: center;
        gap: 7%;
        margin-top: 7%;
    }
    #fomoCarousel .ig-ava {
        width: 26%;
        aspect-ratio: 1;
        border-radius: 50%;
        background: radial-gradient(circle at 30% 30%, #FF586E, #75000F);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: calc(var(--u) * .72);
        flex-shrink: 0;
        border: 2px solid #FFE4E6;
    }
    #fomoCarousel .ig-stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 4px;
        flex: 1;
        text-align: center;
        font-size: calc(var(--u) * .56);
        color: #6B7280;
        line-height: 1.25;
    }
    #fomoCarousel .ig-stats strong {
        display: block;
        color: #111;
        font-size: calc(var(--u) * .74);
        font-weight: 800;
    }
    #fomoCarousel .ig-bio {
        margin-top: 6%;
        font-size: calc(var(--u) * .56);
        line-height: 1.35;
        color: #4A0510;
    }
    #fomoCarousel .ig-bio b { display: block; font-size: calc(var(--u) * .64); color: #75000F; }
    #fomoCarousel .ig-follow-pill {
        margin-top: 6%;
        border-radius: 6px;
        background: #75000F;
        color: #fff;
        text-align: center;
        font-size: calc(var(--u) * .62);
        font-weight: 700;
        padding: 4% 0;
    }
    #fomoCarousel .ig-grid {
        margin-top: 7%;
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 3px;
        flex: 1;
    }
    #fomoCarousel .ig-tile {
        border-radius: 4px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: calc(var(--u) * .48);
        font-weight: 800;
        color: #fff;
        text-align: center;
        padding: 2px;
    }

    @keyframes fomoMq { to { transform: translateX(-50%); } }
    @keyframes fomoBob { from { transform: rotate(-4deg); } to { transform: rotate(-1.5deg) translateY(calc(var(--u) * -.6)); } }
    @keyframes fomoFl { to { transform: translateY(calc(var(--u) * -1)); } }
    @keyframes fomoTw { 50% { transform: scale(.55) rotate(25deg); opacity: .7; } }
    @keyframes fomoRp { to { transform: translate(-50%, -50%) scale(1.06); } }
    @keyframes fomoFloatPhone {
        0%, 100% { transform: translate(-50%, -50%) rotate(3deg) translateY(0); }
        50% { transform: translate(-50%, -50%) rotate(3deg) translateY(-8px); }
    }

    @media (prefers-reduced-motion: reduce) {
        #fomoCarousel .fm,
        #fomoCarousel .rg,
        #fomoCarousel .sh i,
        #fomoCarousel .tk,
        #fomoCarousel .mockup-wrap { animation: none; }
        #fomoCarousel .w i { transform: none; }
        #fomoCarousel .fw,
        #fomoCarousel .cta { transform: none; opacity: 1; transition: none; }
        #fomoCarousel .sb { opacity: .92; transform: none; }
        #fomoCarousel .banner-dot { transition: none; }
    }

    @media (max-width: 767px) {
        #fomoCarousel .banner-slide.vp {
            --sw: 12%;
            --u: 1.9cqw;
            width: 92vw;
            aspect-ratio: 4 / 3;
            border-radius: 12px;
        }
        #fomoCarousel .banner-dot { width: 6px; height: 6px; }
        #fomoCarousel .banner-dot.active { width: 18px; }
        #fomoCarousel .stub { padding: calc(var(--u) * 3.6) 0; }
        #fomoCarousel .stub .tx { font-size: max(9px, calc(var(--u) * 1.15)); }
        #fomoCarousel .stub .brc { width: 56%; height: calc(var(--u) * 13); }

        #fomoCarousel .bt { inset: 0 var(--sw) 0 0; padding: calc(var(--u) * 4.5) calc(var(--u) * 2.5) calc(var(--u) * 7.5); }
        #fomoCarousel .h { font-size: calc(var(--u) * 4.0); max-width: 100%; }
        #fomoCarousel .sl.hero .h { font-size: calc(var(--u) * 3.5); max-width: 100%; }
        #fomoCarousel .hs { font-size: calc(var(--u) * 2.4); }
        #fomoCarousel .fm { font-size: calc(var(--u) * 12.2); }
        #fomoCarousel .sb { font-size: max(10.5px, calc(var(--u) * 1.55)); max-width: 95%; }
        #fomoCarousel .bnd { height: calc(var(--u) * 3.8); bottom: calc(var(--u) * 1.8); }

        #fomoCarousel .sl.ig-slide .bt {
            justify-content: flex-start;
            align-items: center;
            text-align: center;
            padding: calc(var(--u) * 4.2) calc(var(--u) * 2.5) calc(var(--u) * 1.2);
        }
        #fomoCarousel .sl.ig-slide .h { font-size: calc(var(--u) * 3.15); max-width: 96%; }
        #fomoCarousel .sl.ig-slide .sb { font-size: max(10px, calc(var(--u) * 1.45)); max-width: 92%; margin-top: calc(var(--u) * .6); }
        #fomoCarousel .sl.ig-slide .cta { margin-top: calc(var(--u) * .85); padding: calc(var(--u) * .6) calc(var(--u) * 1.4); }
        #fomoCarousel .mockup-wrap { left: calc((100% - var(--sw)) / 2); top: 69%; height: 42%; aspect-ratio: 1 / 1.85; }
    }
</style>

<section id="fomoCarousel"
         aria-label="Banner promosi FOMO"
         class="overflow-hidden {{ $topClass }}">

    <div id="bannerTrack" class="flex gap-[3vw] transition-transform duration-700 ease-in-out">
        @foreach ($trackSlides as $slideItem)
            <div class="banner-slide vp {{ $loop->index === 1 ? 'on' : '' }}"
                 data-slide-key="{{ $slideItem['key'] }}"
                 @if ($slideItem['clone']) aria-hidden="true" @endif>

                @if ($slideItem['key'] === 'goers')
                    <a class="sl hero" href="#" data-fg="#FFF8F0" data-ink="#70020F"
                       style="--fg:#FFF8F0;--ac:#FFE0B0;--wf:#E01A33;--ws:#FFF8F0;--hs:#2A0006;--c1:#FFE0B0;--c2:#E01A33;--bb:#FFF8F0;--bc:#70020F;--stb:#5C0210;--br:-1.4deg;background:radial-gradient(circle at 50% 52%,#A8102A 0,#70020F 48%,#2A0006 100%)">
                        <div class="bt">
                            <h2 class="h">Jangan cuma *nonton* story.</h2>
                            <h3 class="hs">Yuk datang ke *event nya!*</h3>
                            <div class="fw"><div class="fm" data-t="FOMO">FOMO</div></div>
                            <p class="sb">Temukan keseruan minggu ini. Ajak teman, daftarkan dirimu, langsung gas.</p>
                        </div>
                        <div class="bnd" data-t="WORKSHOP • KOMUNITAS • SEMINAR • FESTIVAL • "></div>
                    </a>
                @elseif ($slideItem['key'] === 'host')
                    <a class="sl" href="#" data-fg="#70020F" data-ink="#fff"
                       style="--fg:#70020F;--ac:#D1122B;--wf:#fff;--ws:#D1122B;--hs:#70020F;--c1:#D1122B;--c2:#70020F;--bb:#70020F;--bc:#fff;--stb:#EFEFEF;--br:1.4deg;background:radial-gradient(circle at 50% 52%,#fff 0,#F2F2F2 100%);box-shadow:inset 0 0 0 1px #E4E4E4">
                        <div class="bt">
                            <span class="host-badge">Solusi Event Kamu</span>
                            <h2 class="h">Bikin acara? *Manajemen pesertanya* serahkan ke kami.</h2>
                            <p class="sb">Urusan pendaftaran, kelola peserta, dan pantau penjualan dalam <b>satu sistem</b>. <br>Fokus urus acaranya!</p>
                        </div>
                        <div class="bnd" data-t="PENDAFTARAN • KELOLA PESERTA • PANTAU PENJUALAN • "></div>
                    </a>
                @else
                    <a class="sl ig-slide" href="https://instagram.com/fomo.event_" target="_blank" rel="noopener" data-fg="#fff" data-ink="#C8102E"
                       style="--fg:#fff;--ac:#FFE0B0;--wf:#FFF8F0;--ws:#70020F;--hs:#2A0006;--c1:#FFE0B0;--c2:#fff;--bb:#70020F;--bc:#fff;--stb:#B30D27;--br:-1.4deg;background:radial-gradient(circle at 50% 52%,#E0182F 0,#C8102E 50%,#8E0A1F 100%)">
                        <div class="bt">
                            <h2 class="h">Jangan sampai *ketinggalan* info seru!</h2>
                            <p class="sb">Jadi yang pertama tahu soal event terbaru dan promo. Cek IG kami sekarang.</p>
                            <span class="cta">Follow @fomo.event_</span>
                        </div>

                        <div class="mockup-wrap">
                            <div class="phone">
                                <div class="phone-notch"></div>
                                <div class="phone-screen">
                                    @if ($hasIgImage)
                                        <img src="{{ asset('images/ig-fomo.jpeg') }}" alt="Instagram Fomo Event">
                                    @else
                                        <div class="ig-ui" aria-hidden="true">
                                            <div class="ig-top">
                                                <span>@fomo.event_</span>
                                                <span>•••</span>
                                            </div>
                                            <div class="ig-prof">
                                                <div class="ig-ava">FOMO</div>
                                                <div class="ig-stats">
                                                    <div><strong>48</strong>Event</div>
                                                    <div><strong>12K</strong>Pengikut</div>
                                                    <div><strong>120</strong>Komunitas</div>
                                                </div>
                                            </div>
                                            <div class="ig-bio">
                                                <b>FOMO Event</b>
                                                Info workshop, musik, &amp; acara komunitas seru tiap minggu!
                                            </div>
                                            <div class="ig-follow-pill">Mengikuti</div>
                                            <div class="ig-grid">
                                                <div class="ig-tile" style="background:linear-gradient(135deg,#A8102A,#5C0210)">WORKSHOP</div>
                                                <div class="ig-tile" style="background:linear-gradient(135deg,#E01A33,#8E0A1F)">FESTIVAL</div>
                                                <div class="ig-tile" style="background:linear-gradient(135deg,#75000F,#2A0006)">SEMINAR</div>
                                                <div class="ig-tile" style="background:linear-gradient(135deg,#D1122B,#75000F)">MUSIK</div>
                                                <div class="ig-tile" style="background:linear-gradient(135deg,#9B2C4A,#4A0510)">KOMUNITAS</div>
                                                <div class="ig-tile" style="background:linear-gradient(135deg,#C8102E,#70020F)">PROMO</div>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="bnd" data-t="FOLLOW KAMI • @FOMO.EVENT_ • INFO TERBARU • "></div>
                    </a>
                @endif

            </div>
        @endforeach
    </div>

    <div class="mt-4 flex items-center justify-center gap-4 md:mt-6">
        @for ($idx = 0; $idx < 3; $idx++)
            <button type="button"
                    aria-label="Tampilkan banner {{ $idx + 1 }}"
                    class="banner-dot {{ $idx === 0 ? 'active' : '' }}"></button>
        @endfor
    </div>

</section>

<script>
    (() => {
        const reduced = matchMedia('(prefers-reduced-motion: reduce)');
        const carousel = document.getElementById('fomoCarousel');
        const track = document.getElementById('bannerTrack');
        if (!carousel || !track) return;

        const slideCards = [...track.querySelectorAll('.banner-slide')];
        const dots = carousel.querySelectorAll('.banner-dot');
        const total = dots.length;

        const S = [
            [8, 26, 3.4, 'star', 0, 1, 26],
            [78, 20, 4.2, 'star', 0, 1, -30],
            [15, 72, 2.2, 'circle', 0, 2, 18],
            [72, 68, 3, 'tri', 20, 2, -22],
            [4, 52, 1.7, 'sq', '25deg', 1, 12],
            [82, 46, 2, 'circle', 0, 1, -16],
            [24, 12, 1.5, 'star', 0, 2, 10],
            [68, 82, 1.8, 'sq', '-15deg', 1, -14]
        ];

        const BARS = [
            [0, 3], [5, 2], [9, 5], [17, 2], [21, 4], [28, 2], [32, 6], [41, 2], [45, 3], [51, 5],
            [59, 2], [63, 4], [70, 2], [74, 6], [83, 2], [87, 3], [93, 2], [97, 5], [105, 2], [109, 4],
            [116, 2], [120, 5], [128, 2], [132, 3], [137, 3]
        ];
        const barcodeSvg = '<svg viewBox="0 0 60 140" preserveAspectRatio="none" aria-hidden="true">' +
            BARS.map(b => '<rect x="0" y="' + b[0] + '" width="60" height="' + b[1] + '" fill="currentColor"/>').join('') +
            '</svg>';

        function animateText(el, startIdx) {
            let idx = startIdx;
            const raw = el.textContent.trim();
            const parts = raw.split(/(\*[^*]+\*)/g);
            const html = [];
            parts.forEach(part => {
                if (!part) return;
                const isEm = part.length > 2 && part.charAt(0) === '*' && part.charAt(part.length - 1) === '*';
                const clean = isEm ? part.slice(1, -1) : part;
                clean.trim().split(/\s+/).forEach(word => {
                    if (!word) return;
                    html.push('<span class="w"><i style="--i:' + (idx++) + '">' + (isEm ? '<em>' + word + '</em>' : word) + '</i></span>');
                });
            });
            el.innerHTML = html.join(' ');
            return idx;
        }

        // Dekorasi masing-masing slide dalam track
        slideCards.forEach(card => {
            const s = card.querySelector('.sl');
            if (!s) return;

            card.style.setProperty('--fg', s.dataset.fg || '#fff');
            card.style.setProperty('--ink', s.dataset.ink || '#70020F');

            let idx = 0;
            s.querySelectorAll('.h, .hs').forEach(el => { idx = animateText(el, idx); });

            const b = s.querySelector('.bnd');
            if (b) {
                const t = b.dataset.t || '';
                const r = t + t + t + t;
                b.innerHTML = '<div class="tk"><span>' + r + '</span><span>' + r + '</span></div>';
            }

            let g = '<div class="rg" style="width:calc(var(--u)*58);height:calc(var(--u)*58)"></div>' +
                    '<div class="rg" style="width:calc(var(--u)*84);height:calc(var(--u)*84);animation-delay:-2s"></div>' +
                    '<div class="rg" style="width:calc(var(--u)*112);height:calc(var(--u)*112);animation-delay:-4s"></div>';
            g += S.map((o, k) => '<div class="sh ' + o[3] + '" style="--x:' + o[0] + '%;--y:' + o[1] + '%;--s:' + o[2] + ';--d:' + o[6] + ';--r:' + (o[4] || 0) + ';--sc:var(--c' + o[5] + ');--dl:-' + (k * .7) + 's"><i></i></div>').join('');
            s.insertAdjacentHTML('afterbegin', g);
            s.insertAdjacentHTML('beforeend', '<div class="stub"><span class="tx">FOMO</span><span class="brc">' + barcodeSvg + '</span></div>');

            s.addEventListener('click', e => {
                if (dragMoved) {
                    e.preventDefault();
                    return;
                }
                const href = s.getAttribute('href');
                if (!href || href === '#') e.preventDefault();
            });

            card.addEventListener('mousemove', e => {
                const r = card.getBoundingClientRect();
                card.style.setProperty('--px', ((e.clientX - r.left) / r.width - .5).toFixed(3));
                card.style.setProperty('--py', ((e.clientY - r.top) / r.height - .5).toFixed(3));
            });
            card.addEventListener('mouseleave', () => {
                card.style.setProperty('--px', 0);
                card.style.setProperty('--py', 0);
            });
        });

        let current = 1;
        let moving = false;
        let timer, transitionTimer;
        let dragMoved = false;

        function render(animate = true) {
            track.style.transitionDuration = animate && !reduced.matches ? '700ms' : '0ms';

            const width = track.children[0].getBoundingClientRect().width;
            const gap = parseFloat(getComputedStyle(track).columnGap) || 0;
            const offset = (carousel.clientWidth - width) / 2 - current * (width + gap);

            track.style.transform = `translateX(${offset}px)`;

            slideCards.forEach((card, i) => {
                card.classList.toggle('on', i === current);
            });

            const activeDot = (current - 1 + total) % total;
            dots.forEach((dot, i) => {
                const active = i === activeDot;
                dot.classList.toggle('active', active);
                dot.setAttribute('aria-pressed', String(active));
            });
        }

        function finish() {
            clearTimeout(transitionTimer);
            if (current > total) current = 1;
            if (current < 1) current = total;
            render(false);
            moving = false;
        }

        function move(index) {
            if (moving || current === index) return;
            moving = true;
            current = index;
            render(true);

            if (reduced.matches) finish();
            else transitionTimer = setTimeout(finish, 750);
        }

        function autoplay() {
            clearInterval(timer);
            if (!reduced.matches
                && !document.hidden
                && !carousel.matches(':hover')
                && !carousel.contains(document.activeElement)) {
                timer = setInterval(() => move(current + 1), 5000);
            }
        }

        dots.forEach((dot, i) => dot.addEventListener('click', () => {
            move(i + 1);
            autoplay();
        }));

        // Dukungan geser / swipe ke samping (HP maupun trackpad/mouse drag)
        let startX = null;
        track.addEventListener('pointerdown', e => {
            if (e.target.closest('button')) return;
            startX = e.clientX;
            dragMoved = false;
        });
        track.addEventListener('pointerup', e => {
            if (startX !== null && Math.abs(e.clientX - startX) > 45) {
                dragMoved = true;
                move(e.clientX < startX ? current + 1 : current - 1);
                autoplay();
                setTimeout(() => { dragMoved = false; }, 100);
            }
            startX = null;
        });
        track.addEventListener('pointercancel', () => { startX = null; });

        carousel.setAttribute('tabindex', '0');
        carousel.addEventListener('keydown', e => {
            if (e.key === 'ArrowRight') { move(current + 1); autoplay(); }
            if (e.key === 'ArrowLeft') { move(current - 1); autoplay(); }
        });

        ['mouseenter', 'mouseleave', 'focusin'].forEach(evt => carousel.addEventListener(evt, autoplay));
        carousel.addEventListener('focusout', () => setTimeout(autoplay, 0));
        document.addEventListener('visibilitychange', autoplay);
        window.addEventListener('resize', finish);
        reduced.addEventListener('change', autoplay);

        render(false);
        autoplay();
    })();
</script>
