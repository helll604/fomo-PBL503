@php
    $topClass = $topClass ?? '';
    $mobileCompact = $mobileCompact ?? false;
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

    #fomoCarousel {
        position: relative;
        overscroll-behavior-x: contain;
    }

    #bannerTrack {
        cursor: grab;
        will-change: transform;
    }

    #bannerTrack.is-dragging {
        cursor: grabbing;
    }

    #bannerTrack.is-dragging .sl {
        cursor: grabbing;
    }

    #fomoCarousel .banner-controls {
        position: relative;
        z-index: 5;
    }

    #fomoCarousel .banner-arrow {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        border-radius: 999px;
        border: 1px solid rgba(117, 0, 15, .18);
        background: rgba(255, 255, 255, .92);
        color: #75000F;
        box-shadow: 0 6px 18px rgba(117, 0, 15, .14);
        backdrop-filter: blur(8px);
        cursor: pointer;
        transition: transform .2s ease, background-color .2s ease, color .2s ease, opacity .2s ease;
    }

    #fomoCarousel .banner-arrow:hover {
        background: #75000F;
        color: #fff;
        transform: scale(1.06);
    }

    #fomoCarousel .banner-arrow svg {
        width: 16px;
        height: 16px;
    }

    @media (min-width: 768px) {
        #fomoCarousel .banner-arrow-edge {
            position: absolute;
            top: 45%;
            z-index: 10;
            transform: translateY(-50%);
            width: 42px;
            height: 42px;
        }
        #fomoCarousel .banner-arrow-edge:hover {
            transform: translateY(-50%) scale(1.06);
        }
        #fomoCarousel .banner-arrow-edge.prev { left: max(12px, calc(8vw - 22px)); }
        #fomoCarousel .banner-arrow-edge.next { right: max(12px, calc(8vw - 22px)); }
        #fomoCarousel .banner-arrow-inline { display: none; }
    }

    @media (max-width: 767px) {
        #fomoCarousel .banner-arrow-edge { display: none; }
        #fomoCarousel .banner-arrow-inline {
            width: 28px;
            height: 28px;
        }
        #fomoCarousel .banner-arrow-inline svg {
            width: 14px;
            height: 14px;
        }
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
            padding: calc(var(--u) * 3.4) calc(var(--u) * 2.5) calc(var(--u) * 1.0);
        }
        #fomoCarousel .sl.ig-slide .h { font-size: calc(var(--u) * 3.0); max-width: 96%; }
        #fomoCarousel .sl.ig-slide .sb { font-size: max(10px, calc(var(--u) * 1.4)); max-width: 92%; margin-top: calc(var(--u) * .45); }
        #fomoCarousel .sl.ig-slide .cta { margin-top: calc(var(--u) * .65); padding: calc(var(--u) * .55) calc(var(--u) * 1.35); }
        #fomoCarousel .mockup-wrap { left: calc((100% - var(--sw)) / 2); top: 72%; height: 37%; aspect-ratio: 1 / 1.85; }

        /* Varian mobile ringkas (persegi panjang kecil, proporsi tiket) */
        #fomoCarousel.is-mobile-compact .banner-slide.vp {
            --sw: 11%;
            --u: 1.15cqw;
            width: 92vw;
            aspect-ratio: 12 / 5;
            border-radius: 12px;
            -webkit-mask-image:
                radial-gradient(circle at 0 50%, #0000 12px, #000 13px),
                radial-gradient(circle at calc(100% - var(--sw)) 0, #0000 8px, #000 9px),
                radial-gradient(circle at calc(100% - var(--sw)) 100%, #0000 8px, #000 9px);
            mask-image:
                radial-gradient(circle at 0 50%, #0000 12px, #000 13px),
                radial-gradient(circle at calc(100% - var(--sw)) 0, #0000 8px, #000 9px),
                radial-gradient(circle at calc(100% - var(--sw)) 100%, #0000 8px, #000 9px);
        }
        #fomoCarousel.is-mobile-compact .stub { padding: calc(var(--u) * 2.0) 0; }
        #fomoCarousel.is-mobile-compact .stub .tx { font-size: 7.5px; letter-spacing: .24em; }
        #fomoCarousel.is-mobile-compact .stub .brc { width: 52%; height: calc(var(--u) * 9.5); }
        #fomoCarousel.is-mobile-compact .bt { inset: 0 var(--sw) 0 0; padding: calc(var(--u) * 1.8) calc(var(--u) * 3.0) calc(var(--u) * 5.0); }
        #fomoCarousel.is-mobile-compact .host-badge { font-size: 7px; padding: 2px 7px; margin-bottom: calc(var(--u) * .7); }
        #fomoCarousel.is-mobile-compact .h { font-size: max(10.5px, calc(var(--u) * 3.0)); max-width: 96%; }
        #fomoCarousel.is-mobile-compact .sl.hero .h { font-size: max(10px, calc(var(--u) * 2.55)); }
        #fomoCarousel.is-mobile-compact .hs { font-size: max(8.5px, calc(var(--u) * 1.8)); margin-top: calc(var(--u) * .2); }
        #fomoCarousel.is-mobile-compact .fw { margin: calc(var(--u) * .6) 0; }
        #fomoCarousel.is-mobile-compact .fm { font-size: calc(var(--u) * 8.6); }
        #fomoCarousel.is-mobile-compact .sb { font-size: max(7.5px, calc(var(--u) * 1.35)); line-height: 1.35; max-width: 92%; margin-top: calc(var(--u) * .5); }
        #fomoCarousel.is-mobile-compact .bnd { height: calc(var(--u) * 3.2); bottom: calc(var(--u) * 1.0); }
        #fomoCarousel.is-mobile-compact .tk { font-size: max(7px, calc(var(--u) * 1.1)); }

        #fomoCarousel.is-mobile-compact .sl.ig-slide .bt {
            inset: 0 var(--sw) calc(var(--u) * 4.2) 0;
            justify-content: center;
            align-items: flex-start;
            text-align: left;
            padding: calc(var(--u) * 1.8) calc(var(--u) * 28) calc(var(--u) * .8) calc(var(--u) * 5.2);
        }
        #fomoCarousel.is-mobile-compact .sl.ig-slide .h { font-size: max(10px, calc(var(--u) * 2.55)); max-width: 100%; }
        #fomoCarousel.is-mobile-compact .sl.ig-slide .sb { font-size: max(7.5px, calc(var(--u) * 1.3)); max-width: 100%; margin-top: calc(var(--u) * .45); }
        #fomoCarousel.is-mobile-compact .sl.ig-slide .cta { margin-top: calc(var(--u) * .7); padding: 4px 10px; font-size: 8px; }
        #fomoCarousel.is-mobile-compact .mockup-wrap { left: 71%; top: 50%; height: 78%; aspect-ratio: 1 / 1.85; }
        #fomoCarousel.is-mobile-compact .banner-controls { margin-top: 10px; }
    }
</style>

<section id="fomoCarousel"
         aria-label="Banner promosi FOMO"
         class="overflow-hidden {{ $mobileCompact ? 'is-mobile-compact ' : '' }}{{ $topClass }}">

    <div id="bannerTrack" class="flex gap-[3vw] transition-transform duration-700 ease-in-out">
        @foreach ($trackSlides as $slideItem)
            <div class="banner-slide vp {{ $loop->index === 1 ? 'on' : '' }}"
                 data-slide-key="{{ $slideItem['key'] }}"
                 @if ($slideItem['clone']) aria-hidden="true" @endif>

                @if ($slideItem['key'] === 'goers')
                    <a class="sl hero" href="#" draggable="false" data-fg="#FFF8F0" data-ink="#70020F"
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
                    <a class="sl" href="#" draggable="false" data-fg="#70020F" data-ink="#fff"
                       style="--fg:#70020F;--ac:#D1122B;--wf:#fff;--ws:#D1122B;--hs:#70020F;--c1:#D1122B;--c2:#70020F;--bb:#70020F;--bc:#fff;--stb:#EFEFEF;--br:1.4deg;background:radial-gradient(circle at 50% 52%,#fff 0,#F2F2F2 100%);box-shadow:inset 0 0 0 1px #E4E4E4">
                        <div class="bt">
                            <span class="host-badge">Solusi Event Kamu</span>
                            <h2 class="h">Bikin acara? *Manajemen pesertanya* serahkan ke kami.</h2>
                            <p class="sb">Urusan pendaftaran, kelola peserta, dan pantau penjualan dalam <b>satu sistem</b>. <br>Fokus urus acaranya!</p>
                        </div>
                        <div class="bnd" data-t="PENDAFTARAN • KELOLA PESERTA • PANTAU PENJUALAN • "></div>
                    </a>
                @else
                    <a class="sl ig-slide" href="https://instagram.com/fomo.event_" draggable="false" target="_blank" rel="noopener" data-fg="#fff" data-ink="#C8102E"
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

    <button type="button"
            class="banner-arrow banner-arrow-edge prev"
            data-banner-prev
            aria-label="Banner sebelumnya">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 18l-6-6 6-6"/>
        </svg>
    </button>
    <button type="button"
            class="banner-arrow banner-arrow-edge next"
            data-banner-next
            aria-label="Banner berikutnya">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 18l6-6-6-6"/>
        </svg>
    </button>

    <div class="banner-controls mt-4 flex items-center justify-center gap-3 md:mt-6 md:gap-4">
        <button type="button"
                class="banner-arrow banner-arrow-inline prev"
                data-banner-prev
                aria-label="Banner sebelumnya">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 18l-6-6 6-6"/>
            </svg>
        </button>

        <div class="flex items-center justify-center gap-3 md:gap-4">
            @for ($idx = 0; $idx < 3; $idx++)
                <button type="button"
                        aria-label="Tampilkan banner {{ $idx + 1 }}"
                        class="banner-dot {{ $idx === 0 ? 'active' : '' }}"></button>
            @endfor
        </div>

        <button type="button"
                class="banner-arrow banner-arrow-inline next"
                data-banner-next
                aria-label="Banner berikutnya">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 18l6-6-6-6"/>
            </svg>
        </button>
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

        function getBaseOffset(index = current) {
            const width = track.children[0].getBoundingClientRect().width;
            const gap = parseFloat(getComputedStyle(track).columnGap) || 0;
            return (carousel.clientWidth - width) / 2 - index * (width + gap);
        }

        function render(animate = true, extraDelta = 0) {
            track.style.transitionDuration = animate && !reduced.matches ? '700ms' : '0ms';
            const offset = getBaseOffset(current) + extraDelta;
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

        carousel.querySelectorAll('[data-banner-prev]').forEach(btn => {
            btn.addEventListener('click', () => {
                move(current - 1);
                autoplay();
            });
        });

        carousel.querySelectorAll('[data-banner-next]').forEach(btn => {
            btn.addEventListener('click', () => {
                move(current + 1);
                autoplay();
            });
        });

        // Cegah browser menarik <a> saat drag mouse di desktop
        track.addEventListener('dragstart', e => e.preventDefault());

        // Dukungan geser / swipe ke samping (sentuhan HP, mouse drag, & trackpad)
        let activePointerId = null;
        let startX = 0;
        let startY = 0;
        let dragDelta = 0;
        let dragTime = 0;
        let dragAxis = null; // 'x' | 'y' | null

        function endDrag(clientX) {
            if (activePointerId === null) return;
            const dx = typeof clientX === 'number' ? (clientX - startX) : dragDelta;
            const elapsed = Date.now() - dragTime;
            const isHorizontal = dragAxis === 'x' || Math.abs(dx) > 36;

            track.classList.remove('is-dragging');
            activePointerId = null;
            dragAxis = null;
            dragDelta = 0;

            if (isHorizontal && (Math.abs(dx) > 40 || (Math.abs(dx) > 18 && elapsed < 260))) {
                dragMoved = true;
                move(dx < 0 ? current + 1 : current - 1);
                autoplay();
                setTimeout(() => { dragMoved = false; }, 120);
            } else {
                render(true, 0);
                setTimeout(() => { dragMoved = false; }, 60);
            }
        }

        track.addEventListener('pointerdown', e => {
            if (e.button !== undefined && e.button !== 0 && e.pointerType === 'mouse') return;
            if (e.target.closest('button')) return;
            if (moving) return;
            activePointerId = e.pointerId;
            startX = e.clientX;
            startY = e.clientY;
            dragDelta = 0;
            dragTime = Date.now();
            dragAxis = null;
            dragMoved = false;
            clearInterval(timer);
        });

        window.addEventListener('pointermove', e => {
            if (activePointerId === null || e.pointerId !== activePointerId) return;
            const dx = e.clientX - startX;
            const dy = e.clientY - startY;

            if (!dragAxis) {
                if (Math.abs(dx) < 6 && Math.abs(dy) < 6) return;
                dragAxis = Math.abs(dx) >= Math.abs(dy) ? 'x' : 'y';
                if (dragAxis === 'y') {
                    activePointerId = null;
                    dragAxis = null;
                    autoplay();
                    return;
                }
                track.classList.add('is-dragging');
            }

            if (dragAxis === 'x') {
                dragMoved = true;
                dragDelta = dx;
                render(false, dx);
            }
        });

        window.addEventListener('pointerup', e => {
            if (activePointerId === null || e.pointerId !== activePointerId) return;
            endDrag(e.clientX);
        });

        window.addEventListener('pointercancel', e => {
            if (activePointerId === null || e.pointerId !== activePointerId) return;
            endDrag(e.clientX);
        });

        // Scroll menyamping lewat trackpad (two-finger swipe) atau Shift + scroll roda mouse
        let wheelAccum = 0;
        let wheelCooldown = false;
        let wheelResetTimer;
        carousel.addEventListener('wheel', e => {
            const absX = Math.abs(e.deltaX);
            const absY = Math.abs(e.deltaY);
            const delta = (absX > absY && absX > 2) ? e.deltaX : (e.shiftKey && absY > 2 ? e.deltaY : 0);
            if (!delta) return;

            e.preventDefault();
            if (wheelCooldown || moving) return;

            wheelAccum += delta;
            clearTimeout(wheelResetTimer);
            wheelResetTimer = setTimeout(() => { wheelAccum = 0; }, 160);

            if (Math.abs(wheelAccum) >= 32) {
                const dir = wheelAccum > 0 ? 1 : -1;
                wheelAccum = 0;
                wheelCooldown = true;
                move(current + dir);
                autoplay();
                setTimeout(() => { wheelCooldown = false; }, 550);
            }
        }, { passive: false });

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
