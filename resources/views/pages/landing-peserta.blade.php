
@php
    $namaPeserta = Auth::user()->name ?? 'Peserta';

    /* ================= BANNER ================= */

    $banners = collect([
        'benner1.png',
        'benner2.png',
        'benner3.png'
    ])->map(fn ($b) =>
        file_exists(public_path('images/benners/' . $b))
            ? $b : 'benner1.png'
    )->all();

    $slides = [end($banners), ...$banners, reset($banners)];

    /* ================= KATEGORI ================= */

    $categories = [
        [
            'name' => 'Olahraga',
            'slug' => 'olahraga',
            'desc' => 'Temukan berbagai aktivitas olahraga dan kebugaran yang seru.',
            'icon' => 'M6 4v16M3 8v8M18 4v16M21 8v8M6 12h12',
        ],
        [
            'name' => 'Kreatif',
            'slug' => 'kreatif',
            'desc' => 'Eksplorasi kreativitas melalui workshop seni dan keterampilan.',
            'icon' => 'M12 3a9 9 0 100 18h1.5a1.5 1.5 0 001-2.6 1.5 1.5 0 011-2.6H18a3 3 0 003-3 10 10 0 00-9-9.8ZM7.5 12h.01M9 7.5h.01M14 7h.01M17 11h.01',
        ],
        [
            'name' => 'Musik',
            'slug' => 'musik',
            'desc' => 'Nikmati konser, festival, dan berbagai kegiatan musik favoritmu.',
            'icon' => 'M9 18V5l12-2v13M9 18a3 3 0 11-3-3h3M21 16a3 3 0 11-3-3h3M9 9l12-2',
        ],
        [
            'name' => 'Teknologi',
            'slug' => 'teknologi',
            'desc' => 'Tingkatkan wawasan melalui seminar dan workshop teknologi.',
            'icon' => 'M4 4h16v13H4zM4 17l-2 4h20l-2-4M9 8l-2 3 2 3M15 8l2 3-2 3',
        ],
        [
            'name' => 'Komunitas',
            'slug' => 'komunitas',
            'desc' => 'Bertemu teman baru dan berbagi pengalaman bersama komunitas.',
            'icon' => 'M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2M13 7a4 4 0 11-8 0 4 4 0 018 0zM22 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75',
        ],
    ];

    /* ================= DATA EVENT ================= */

    $featuredEvents = collect($events ?? [])->take(3);

    $recommendedEvents = collect($rekomendasi ?? [])
        ->reject(fn ($event) =>
            $featuredEvents->contains('share_slug', $event->share_slug)
        )
        ->take(3);

    $upcomingTickets = collect($upcomingTickets ?? [])
        ->filter(fn ($ticket) =>
            $ticket->event
            && $ticket->event->start_at
            && \Carbon\Carbon::parse($ticket->event->start_at)->isFuture()
        )
        ->sortBy(fn ($ticket) => $ticket->event->start_at)
        ->take(2);

    $eventSections = [
        [
            'id' => 'kegiatanPilihan',
            'title' => 'Kegiatan Pilihan Minggu Ini',
            'description' => 'Temukan kegiatan menarik dan ciptakan pengalaman baru bersama FOMO.',
            'items' => $featuredEvents,
            'empty' => 'Belum Ada Kegiatan Pilihan',
        ],
        [
            'id' => 'rekomendasiUntukmu',
            'title' => 'Rekomendasi Untukmu',
            'description' => 'Jelajahi kegiatan menarik yang mungkin kamu sukai.',
            'items' => $recommendedEvents,
            'empty' => 'Jelajahi Lebih Banyak Kegiatan',
        ],
    ];

    /* ================= ICON ================= */

    $icons = [
        'calendar' => 'M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z',
        'pin' => 'M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z',
        'arrow' => 'M5 12h14m-7-7 7 7-7 7',
        'ticket' => 'M3 6h18v4a2 2 0 000 4v4H3v-4a2 2 0 000-4zM15 6v3m0 3v1m0 3v2',
        'crown' => 'M2 6l5 5 5-8 5 8 5-5-3 14H5z',
        'check' => 'M12 3a9 9 0 100 18 9 9 0 000-18zM8 12l3 3 5-6',
        'sparkles' => 'M12 3l2.5 6.5L21 12l-6.5 2.5L12 21l-2.5-6.5L3 12l6.5-2.5L12 3z',
    ];

    $landingIcon = fn ($name) =>
        '<svg viewBox="0 0 24 24" fill="none"
              stroke="currentColor" stroke-width="1.8"
              aria-hidden="true">
            <path stroke-linecap="round"
                  stroke-linejoin="round"
                  d="'.($icons[$name] ?? '').'"/>
        </svg>';

    /* ================= PREMIUM ================= */

    $benefits = [
        'Akses kegiatan eksklusif',
        'Prioritas informasi event terbaru',
        'Penawaran khusus member',
        'Kesempatan memperluas koneksi',
    ];

    /* ================= FOOTER ================= */

    $socials = [
        'Instagram' => 'M7 3h10a4 4 0 014 4v10a4 4 0 01-4 4H7a4 4 0 01-4-4V7a4 4 0 014-4zM16 12a4 4 0 11-8 0 4 4 0 018 0zM17.5 6.5h.01',
        'TikTok' => 'M14 3v13a4 4 0 11-4-4M14 3c0 4 3 6 7 6',
        'Email' => 'M3 5h18v14H3zM3 6l9 7 9-7',
    ];
@endphp

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1, viewport-fit=cover">

    <title>Beranda - FOMO</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>

        /* ================= SAPAAN PESERTA ================= */

        .participant-welcome {
            max-width: 1800px;
            margin: 0 auto;
            padding: 125px 7.5% 28px;
        }

        .welcome-eyebrow {
            margin-bottom: 9px;
            color: #9B2C4A;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .16em;
        }

        .welcome-title {
            color: #75000F;
            font-size: clamp(25px, 3vw, 42px);
            font-weight: 800;
            line-height: 1.3;
            letter-spacing: -.035em;
            overflow-wrap: anywhere;
        }

        .welcome-description {
            margin-top: 9px;
            color: #9B2C4A;
            font-size: 14px;
            line-height: 1.8;
        }

        /* ================= BANNER ================= */

        .banner-slide {
            width: 84vw;
            aspect-ratio: 10 / 3;
            flex-shrink: 0;
            overflow: hidden;
            border-radius: 18px;
        }

        .banner-slide img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .banner-dot {
            width: 9px;
            height: 9px;
            border-radius: 20px;
            background: #D6A5AE;
            transition: all .3s ease;
        }

        .banner-dot.active {
            width: 26px;
            background: #75000F;
        }

        /* ================= KATEGORI ================= */

        .category-card {
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 300px;
            padding: 36px 20px 28px;
            background: #FFFFFF;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 12px 35px rgba(117, 0, 15, .12);
            transition: transform .3s, box-shadow .3s;
        }

        .category-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(117, 0, 15, .20);
        }

        .category-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 76px;
            height: 76px;
            flex-shrink: 0;
            margin-bottom: 24px;
            border-radius: 50%;
            background: linear-gradient(135deg, #75000F, #D45378);
            color: #FFFFFF;
        }

        .category-icon svg {
            width: 32px;
            height: 32px;
        }

        .category-card h3 {
            margin-bottom: 18px;
            color: #75000F;
            font-size: 20px;
            font-weight: 700;
        }

        .category-card p {
            flex: 1;
            color: #9B2C4A;
            font-size: 14px;
            line-height: 1.8;
        }

        .category-line {
            width: 40px;
            height: 3px;
            margin-top: 28px;
            border-radius: 10px;
            background: #F5C6D0;
        }

        /* ================= SECTION UMUM ================= */

        .participant-section,
        .featured-section {
            width: 100%;
            padding: 35px 0 55px;
            background: #FFF5F5;
        }

        .participant-container,
        .featured-container {
            width: 100%;
            max-width: 1800px;
            margin: 0 auto;
            padding: 0 7.5%;
        }

        .featured-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 24px;
            margin-bottom: 28px;
        }

        .featured-heading {
            color: #75000F;
            font-size: clamp(26px, 2.5vw, 36px);
            font-weight: 800;
            line-height: 1.3;
            letter-spacing: -.025em;
        }

        .featured-description {
            margin-top: 10px;
            color: #9B2C4A;
            font-size: 13px;
            line-height: 1.8;
        }

        .featured-view-all {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            flex-shrink: 0;
            padding: 12px 21px;
            border: 1px solid #75000F;
            border-radius: 999px;
            color: #75000F;
            font-size: 12px;
            font-weight: 700;
            transition: background .25s, color .25s;
        }

        .featured-view-all svg {
            width: 16px;
            height: 16px;
        }

        .featured-view-all:hover {
            background: #75000F;
            color: #FFFFFF;
        }

        .featured-view-mobile {
            display: none;
        }

        /* ================= EVENT MENDATANG ================= */

        .upcoming-list {
            display: grid;
            gap: 16px;
        }

        .upcoming-card {
            display: flex;
            align-items: center;
            gap: 25px;
            min-width: 0;
            padding: 20px;
            background: #FFFFFF;
            border: 1px solid #F1DFE3;
            border-radius: 18px;
            box-shadow: 0 8px 25px rgba(117, 0, 15, .06);
        }

        .upcoming-poster {
            width: 180px;
            aspect-ratio: 16 / 10;
            flex-shrink: 0;
            overflow: hidden;
            border-radius: 12px;
            background: #FFDEE2;
        }

        .upcoming-poster img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .upcoming-info {
            flex: 1;
            min-width: 0;
        }

        .upcoming-label {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 9px;
            padding: 5px 10px;
            border-radius: 999px;
            background: #FFF0F2;
            color: #75000F;
            font-size: 10px;
            font-weight: 700;
        }

        .upcoming-label svg {
            width: 13px;
            height: 13px;
        }

        .upcoming-title {
            color: #4A0510;
            font-size: 19px;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .upcoming-meta {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 8px;
            color: #9B2C4A;
            font-size: 12px;
        }

        .upcoming-meta svg {
            width: 15px;
            height: 15px;
            flex-shrink: 0;
        }

        .upcoming-meta span {
            min-width: 0;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .upcoming-action {
            flex-shrink: 0;
        }

        /* ================= EMPTY STATE ================= */

        .participant-empty {
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 28px;
            background: #FFFFFF;
            border: 1px dashed #EBC7D0;
            border-radius: 18px;
        }

        .participant-empty-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 65px;
            height: 65px;
            flex-shrink: 0;
            border-radius: 50%;
            background: #FFF0F2;
            color: #75000F;
        }

        .participant-empty-icon svg {
            width: 28px;
            height: 28px;
        }

        .participant-empty-info {
            flex: 1;
        }

        .participant-empty h3 {
            color: #75000F;
            font-size: 16px;
            font-weight: 800;
        }

        .participant-empty p {
            margin-top: 7px;
            color: #9B2C4A;
            font-size: 12px;
            line-height: 1.8;
        }

        /* ================= CARD EVENT ================= */

        .featured-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 25px;
        }

        .featured-card {
            display: flex;
            flex-direction: column;
            min-width: 0;
            height: 100%;
            overflow: hidden;
            border: 1px solid #F1DFE3;
            border-radius: 18px;
            background: #FFFFFF;
            box-shadow: 0 8px 25px rgba(117, 0, 15, .07);
            transition: transform .3s, box-shadow .3s;
        }

        .featured-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 14px 35px rgba(117, 0, 15, .13);
        }

        .featured-poster {
            position: relative;
            display: block;
            width: 100%;
            aspect-ratio: 16 / 9;
            overflow: hidden;
            background: #FBD5DD;
        }

        .featured-poster img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .4s ease;
        }

        .featured-card:hover .featured-poster img {
            transform: scale(1.045);
        }

        .featured-category {
            position: absolute;
            top: 12px;
            left: 12px;
            max-width: calc(100% - 24px);
            overflow: hidden;
            white-space: nowrap;
            text-overflow: ellipsis;
            padding: 7px 12px;
            border-radius: 999px;
            background: rgba(255, 245, 245, .96);
            color: #75000F;
            font-size: 11px;
            font-weight: 700;
            box-shadow: 0 3px 10px rgba(74, 5, 16, .08);
        }

        .featured-content {
            display: flex;
            flex-direction: column;
            flex: 1;
            padding: 22px;
        }

        .featured-info {
            flex: 1;
            min-width: 0;
        }

        .featured-event-title {
            display: -webkit-box;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 2;
            overflow: hidden;
            min-height: 48px;
            margin-bottom: 15px;
            color: #4A0510;
            font-size: 17px;
            font-weight: 800;
            line-height: 1.45;
        }

        .featured-event-title a:hover {
            color: #75000F;
        }

        .featured-meta {
            display: flex;
            align-items: center;
            gap: 8px;
            min-width: 0;
            margin-top: 8px;
            color: #9B2C4A;
            font-size: 12px;
            line-height: 1.6;
        }

        .featured-meta svg {
            width: 15px;
            height: 15px;
            flex-shrink: 0;
        }

        .featured-meta span {
            min-width: 0;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .featured-bottom {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 10px;
            margin-top: 20px;
            padding-top: 17px;
            border-top: 1px solid #F1DFE3;
        }

        .featured-price p {
            margin-bottom: 4px;
            color: #9B2C4A;
            font-size: 11px;
        }

        .featured-price strong {
            color: #75000F;
            font-size: 18px;
            font-weight: 800;
        }

        .featured-detail-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            flex-shrink: 0;
            padding: 11px 18px;
            border-radius: 999px;
            background: #75000F;
            color: #FFFFFF;
            font-size: 12px;
            font-weight: 700;
            transition: background .2s;
        }

        .featured-detail-button svg {
            width: 14px;
            height: 14px;
        }

        .featured-detail-button:hover {
            background: #52000A;
        }

        .featured-empty {
            grid-column: 1 / -1;
            padding: 35px 20px;
            border: 1px dashed #EBC7D0;
            border-radius: 18px;
            background: #FFFFFF;
            text-align: center;
        }

        .featured-empty svg {
            width: 35px;
            height: 35px;
            margin: 0 auto 12px;
            color: #9B2C4A;
        }

        .featured-empty h3 {
            color: #75000F;
            font-size: 16px;
            font-weight: 700;
        }

        .featured-empty p {
            margin-top: 8px;
            color: #9B2C4A;
            font-size: 12px;
        }

        /* ================= PREMIUM MEMBERSHIP ================= */

        .premium-section {
            width: 100%;
            padding: 50px 0 65px;
            background: #FFF5F5;
        }

        .premium-container {
            width: 100%;
            max-width: 1800px;
            margin: 0 auto;
            padding: 0 7.5%;
        }

        .premium-header {
            margin-bottom: 30px;
            text-align: center;
        }

        .premium-header h2 {
            color: #75000F;
            font-size: clamp(26px, 2.8vw, 38px);
            font-weight: 800;
            line-height: 1.3;
            letter-spacing: -.025em;
        }

        .premium-header span {
            display: block;
            margin-top: 10px;
            color: #9B2C4A;
            font-size: 13px;
            line-height: 1.8;
        }

        .premium-banner {
            position: relative;
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
            align-items: center;
            gap: 30px;
            min-height: 450px;
            padding: 55px 6%;
            overflow: hidden;
            isolation: isolate;
            border-radius: 26px;
            background: linear-gradient(
                120deg,
                #52000A 0%,
                #75000F 48%,
                #9B2C4A 100%
            );
            box-shadow: 0 15px 40px rgba(117, 0, 15, .15);
        }

        .premium-decoration {
            position: absolute;
            z-index: -1;
            top: -180px;
            right: -100px;
            width: 550px;
            height: 550px;
            border: 1px solid rgba(255, 255, 255, .1);
            border-radius: 50%;
            background: radial-gradient(
                circle,
                rgba(255, 174, 196, .13),
                transparent 70%
            );
            pointer-events: none;
        }

        .premium-content {
            position: relative;
            z-index: 2;
            min-width: 0;
        }

        .premium-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            margin-bottom: 23px;
            border: 1px solid rgba(255, 255, 255, .25);
            border-radius: 999px;
            background: rgba(255, 255, 255, .09);
            color: #FFDEE2;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .12em;
        }

        .premium-label svg {
            width: 17px;
            height: 17px;
        }

        .premium-content h3 {
            color: #FFFFFF;
            font-size: clamp(32px, 3.4vw, 52px);
            line-height: 1.18;
            font-weight: 800;
            letter-spacing: -.035em;
        }

        .premium-description {
            max-width: 430px;
            margin-top: 18px;
            color: #FFDEE2;
            font-size: 14px;
            line-height: 1.85;
        }

        .premium-benefits {
            display: grid;
            gap: 12px;
            margin-top: 25px;
        }

        .premium-benefit {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #FFF5F5;
            font-size: 13px;
            font-weight: 500;
        }

        .premium-benefit svg {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
            color: #F6BACB;
        }

        .premium-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            margin-top: 30px;
            padding: 14px 27px;
            border-radius: 999px;
            background: #FFFFFF;
            color: #75000F;
            font-size: 13px;
            font-weight: 800;
            box-shadow: 0 5px 15px rgba(0, 0, 0, .08);
            transition: background .25s, transform .25s;
        }

        .premium-button svg {
            width: 17px;
            height: 17px;
        }

        .premium-button:hover {
            transform: translateY(-3px);
            background: #FFDEE2;
        }

        /* ================= VISUAL MEMBERSHIP ================= */

        .premium-visual {
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
            min-width: 0;
            min-height: 370px;
            perspective: 1000px;
        }

        .premium-ring {
            position: absolute;
            border: 1px solid rgba(255, 255, 255, .12);
            border-radius: 50%;
            pointer-events: none;
        }

        .ring-one {
            width: 330px;
            height: 330px;
        }

        .ring-two {
            width: 410px;
            height: 410px;
        }

        .membership-card {
            position: absolute;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            width: min(78%, 365px);
            aspect-ratio: 1.586 / 1;
            overflow: hidden;
            border-radius: 18px;
            padding: 25px;
            box-shadow: 0 20px 40px rgba(40, 0, 6, .25);
            transition: transform .4s ease;
        }

        .membership-back {
            border: 1px solid rgba(255, 255, 255, .35);
            background: linear-gradient(135deg, #D45378, #9B2C4A);
            color: #FFDEE2;
            transform: translate(-20px, -30px) rotate(-13deg);
        }

        .membership-back .membership-logo {
            filter: brightness(0) invert(1);
        }

        .membership-back span {
            font-size: 11px;
            letter-spacing: .3em;
            font-weight: 600;
        }

        .membership-front {
            border: 1px solid rgba(255, 255, 255, .65);
            background: linear-gradient(
                135deg,
                #FFF5F5 0%,
                #F6C5D2 45%,
                #DC859F 100%
            );
            color: #75000F;
            transform: translate(12px, 22px) rotate(9deg);
        }

        .membership-front::before {
            content: '';
            position: absolute;
            top: -110px;
            right: -120px;
            width: 330px;
            height: 330px;
            border: 2px solid rgba(255, 255, 255, .35);
            border-radius: 50%;
            box-shadow:
                0 0 0 20px rgba(255, 255, 255, .10),
                0 0 0 40px rgba(255, 255, 255, .07);
            pointer-events: none;
        }

        .membership-top {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .membership-logo {
            display: block;
            width: 100px;
            height: auto;
            object-fit: contain;
        }

        .membership-top svg {
            width: 30px;
            height: 30px;
        }

        .membership-title {
            position: relative;
            color: #75000F;
            font-size: 22px;
            font-weight: 800;
            letter-spacing: .22em;
        }

        .membership-chip {
            position: relative;
            width: 40px;
            height: 30px;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, .8);
            border-radius: 7px;
            background: linear-gradient(135deg, #EBC0CA, #AA5C72);
        }

        .membership-chip::before,
        .membership-chip::after {
            content: '';
            position: absolute;
            left: 0;
            width: 100%;
            height: 1px;
            background: rgba(255, 255, 255, .6);
        }

        .membership-chip::before { top: 10px; }
        .membership-chip::after { top: 20px; }

        .membership-chip span {
            position: absolute;
            top: 0;
            bottom: 0;
            width: 1px;
            background: rgba(255, 255, 255, .6);
        }

        .membership-chip span:first-child { left: 12px; }
        .membership-chip span:last-child { right: 12px; }

        .membership-bottom {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: .13em;
        }

        .premium-visual:hover .membership-front {
            transform: translate(12px, 10px) rotate(5deg);
        }

        .premium-visual:hover .membership-back {
            transform: translate(-25px, -40px) rotate(-16deg);
        }

        .premium-sparkle {
            position: absolute;
            color: #FFDEE2;
            pointer-events: none;
        }

        .sparkle-one {
            top: 20px;
            right: 20px;
            font-size: 34px;
        }

        .sparkle-two {
            bottom: 30px;
            left: 0;
            font-size: 30px;
        }

        .sparkle-three {
            right: 12px;
            bottom: 45px;
            font-size: 15px;
        }

        /* ================= FOOTER ================= */

        #footerFomo {
            background: #FFF5F5;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .footer-title {
            margin-bottom: 12px;
            color: #75000F;
            font-size: 14px;
            font-weight: 700;
        }

        .footer-links {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .footer-links a,
        .footer-links span {
            color: #9B2C4A;
            font-size: 12px;
            line-height: 1.7;
            transition: color .2s;
        }

        .footer-links a:hover {
            color: #75000F;
            text-decoration: underline;
        }

        #eventMendatang,
        #kegiatanPilihan,
        #rekomendasiUntukmu,
        #premiumMembership {
            scroll-margin-top: 110px;
        }

        /* ================= TABLET ================= */

        @media (max-width: 1023px) {

            .participant-welcome {
                padding: 90px 5% 22px;
            }

            .participant-section,
            .featured-section {
                padding: 30px 0 45px;
            }

            .participant-container,
            .featured-container {
                padding: 0 5%;
            }

            .featured-grid {
                gap: 14px;
            }

            .featured-content {
                padding: 15px;
            }

            .featured-event-title {
                font-size: 14px;
                min-height: 42px;
            }

            .featured-price strong {
                font-size: 14px;
            }

            .featured-detail-button {
                padding: 9px 12px;
                font-size: 11px;
            }

            .featured-detail-button svg {
                display: none;
            }

            .upcoming-poster {
                width: 140px;
            }

            .upcoming-title {
                font-size: 16px;
            }

            .premium-section {
                padding: 40px 0 55px;
            }

            .premium-container {
                padding: 0 5%;
            }

            .premium-banner {
                min-height: 380px;
                gap: 18px;
                padding: 35px;
            }

            .premium-content h3 {
                font-size: 32px;
            }

            .premium-description {
                font-size: 12px;
            }

            .premium-benefit {
                font-size: 11px;
            }

            .premium-visual {
                min-height: 300px;
            }

            .membership-card {
                padding: 18px;
                border-radius: 14px;
            }

            .membership-logo { width: 80px; }
            .membership-title { font-size: 17px; }
            .membership-bottom { font-size: 7px; }
            .ring-one { width: 230px; height: 230px; }
            .ring-two { width: 290px; height: 290px; }
        }

        /* ================= MOBILE ================= */

        @media (max-width: 767px) {

            /* SAPAAN */

            .participant-welcome {
                padding: 82px 16px 20px;
            }

            .welcome-eyebrow {
                margin-bottom: 6px;
                font-size: 9px;
            }

            .welcome-title {
                font-size: 23px;
            }

            .welcome-description {
                margin-top: 6px;
                font-size: 11px;
            }

            /* BANNER */

            .banner-slide {
                width: 92vw;
                border-radius: 12px;
            }

            #fomoCarousel .banner-dot {
                width: 6px;
                height: 6px;
            }

            #fomoCarousel .banner-dot.active {
                width: 18px;
            }

            /* KATEGORI */

            #kategoriKegiatan {
                padding: 30px 16px 30px;
            }

            #kategoriKegiatan h2 {
                margin-bottom: 20px;
                font-size: 18px;
                text-align: left;
            }

            .category-grid {
                grid-template-columns: repeat(5, minmax(0, 1fr));
                gap: 7px;
            }

            .category-card {
                min-width: 0;
                min-height: 90px;
                padding: 12px 2px;
                border-radius: 10px;
                box-shadow: 0 4px 15px rgba(117, 0, 15, .08);
            }

            .category-card:hover {
                transform: none;
            }

            .category-icon {
                width: 40px;
                height: 40px;
                margin-bottom: 9px;
            }

            .category-icon svg {
                width: 20px;
                height: 20px;
            }

            .category-card h3 {
                margin-bottom: 0;
                font-size: 9px;
                line-height: 1.4;
                overflow-wrap: anywhere;
            }

            .category-card p,
            .category-line {
                display: none;
            }

            /* SECTION UMUM */

            .participant-section,
            .featured-section {
                padding: 22px 0 30px;
            }

            .participant-container,
            .featured-container {
                padding: 0 16px;
            }

            .featured-header {
                display: block;
                margin-bottom: 18px;
            }

            .featured-heading {
                font-size: 20px;
                line-height: 1.4;
            }

            .featured-description {
                margin-top: 7px;
                font-size: 11px;
            }

            .featured-view-desktop {
                display: none;
            }

            .featured-view-mobile {
                display: flex;
                width: 100%;
                margin-top: 18px;
                padding: 11px 16px;
                font-size: 11px;
            }

            /* EVENT MENDATANG */

            .upcoming-card {
                display: grid;
                grid-template-columns: 90px minmax(0, 1fr);
                gap: 12px;
                padding: 12px;
                border-radius: 12px;
            }

            .upcoming-poster {
                width: 90px;
                aspect-ratio: 1 / 1;
                border-radius: 9px;
            }

            .upcoming-title {
                font-size: 12px;
                line-height: 1.5;
            }

            .upcoming-label {
                margin-bottom: 5px;
                padding: 4px 7px;
                font-size: 8px;
            }

            .upcoming-meta {
                gap: 5px;
                margin-top: 5px;
                font-size: 10px;
            }

            .upcoming-meta svg {
                width: 12px;
                height: 12px;
            }

            .upcoming-action {
                grid-column: 1 / -1;
                padding-top: 10px;
                border-top: 1px solid #F1DFE3;
            }

            .upcoming-action a {
                width: 100%;
            }

            /* EMPTY STATE */

            .participant-empty {
                flex-direction: column;
                gap: 12px;
                padding: 22px 15px;
                text-align: center;
                border-radius: 12px;
            }

            .participant-empty-icon {
                width: 48px;
                height: 48px;
            }

            .participant-empty-icon svg {
                width: 22px;
                height: 22px;
            }

            .participant-empty h3 {
                font-size: 13px;
            }

            .participant-empty p {
                font-size: 11px;
            }

            /* CARD EVENT */

            .featured-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 12px;
            }

            .featured-card {
                border-radius: 12px;
                box-shadow: 0 4px 14px rgba(117, 0, 15, .07);
            }

            .featured-card:hover,
            .featured-card:hover .featured-poster img {
                transform: none;
            }

            .featured-category {
                top: 6px;
                left: 6px;
                max-width: calc(100% - 12px);
                padding: 4px 7px;
                font-size: 8px;
            }

            .featured-content {
                padding: 10px;
            }

            .featured-event-title {
                min-height: 36px;
                margin-bottom: 10px;
                font-size: 12px;
                line-height: 1.5;
            }

            .featured-meta {
                gap: 5px;
                margin-top: 5px;
                font-size: 10px;
            }

            .featured-meta svg {
                width: 12px;
                height: 12px;
            }

            .featured-bottom {
                flex-wrap: wrap;
                gap: 6px;
                margin-top: 12px;
                padding-top: 10px;
            }

            .featured-price p {
                font-size: 9px;
            }

            .featured-price strong {
                font-size: 12px;
            }

            .featured-detail-button {
                padding: 8px 10px;
                border-radius: 7px;
                font-size: 10px;
            }

            .featured-empty {
                padding: 25px 15px;
            }

            .featured-empty h3 {
                font-size: 13px;
            }

            .featured-empty p {
                font-size: 11px;
            }

            /* PREMIUM */

            .premium-section {
                padding: 30px 0 40px;
            }

            .premium-container {
                padding: 0 16px;
            }

            .premium-header {
                margin-bottom: 20px;
            }

            .premium-header h2 {
                font-size: 22px;
                line-height: 1.4;
            }

            .premium-header span {
                margin-top: 7px;
                font-size: 11px;
            }

            .premium-banner {
                display: flex;
                flex-direction: column;
                gap: 12px;
                padding: 20px;
                border-radius: 18px;
                min-height: 0;
            }

            .premium-visual {
                order: -1;
                width: 100%;
                min-height: 205px;
            }

            .premium-content {
                width: 100%;
            }

            .premium-label {
                padding: 6px 12px;
                margin-bottom: 15px;
                font-size: 9px;
            }

            .premium-label svg {
                width: 14px;
                height: 14px;
            }

            .premium-content h3 {
                font-size: 29px;
                line-height: 1.25;
            }

            .premium-description {
                margin-top: 13px;
                font-size: 12px;
                line-height: 1.8;
            }

            .premium-benefits {
                gap: 10px;
                margin-top: 20px;
            }

            .premium-benefit {
                gap: 8px;
                font-size: 11px;
            }

            .premium-benefit svg {
                width: 16px;
                height: 16px;
            }

            .premium-button {
                width: 100%;
                margin-top: 24px;
                padding: 13px 20px;
                font-size: 12px;
            }

            .membership-card {
                width: min(75%, 230px);
                padding: 15px;
                border-radius: 12px;
            }

            .membership-logo { width: 72px; }
            .membership-top svg { width: 23px; height: 23px; }
            .membership-title { font-size: 15px; }

            .membership-chip {
                width: 30px;
                height: 22px;
                border-radius: 4px;
            }

            .membership-chip::before { top: 7px; }
            .membership-chip::after { top: 14px; }
            .membership-chip span:first-child { left: 9px; }
            .membership-chip span:last-child { right: 9px; }

            .membership-bottom {
                font-size: 6px;
                letter-spacing: .1em;
            }

            .membership-back,
            .premium-visual:hover .membership-back {
                transform: translate(-12px, -15px) rotate(-13deg);
            }

            .membership-front,
            .premium-visual:hover .membership-front {
                transform: translate(7px, 15px) rotate(9deg);
            }

            .ring-one { width: 175px; height: 175px; }
            .ring-two { width: 220px; height: 220px; }

            .sparkle-one {
                top: 10px;
                right: 5px;
                font-size: 25px;
            }

            .sparkle-two {
                bottom: 15px;
                font-size: 22px;
            }

            .sparkle-three {
                bottom: 10px;
                font-size: 12px;
            }

            /* FOOTER */

            .footer-title {
                margin-bottom: 10px;
                font-size: 12px;
            }

            .footer-links {
                gap: 6px;
            }

            .footer-links a,
            .footer-links span {
                font-size: 11px;
            }

            #eventMendatang,
            #kegiatanPilihan,
            #rekomendasiUntukmu,
            #premiumMembership {
                scroll-margin-top: 80px;
            }
        }

        /* ================= MOBILE KECIL ================= */

        @media (max-width: 360px) {

            .participant-container,
            .featured-container {
                padding: 0 12px;
            }

            .featured-grid {
                gap: 9px;
            }

            .featured-content {
                padding: 8px;
            }

            .featured-price strong {
                font-size: 11px;
            }

            .featured-detail-button {
                padding: 7px 9px;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            .category-card,
            .banner-dot,
            .featured-card,
            .featured-poster img,
            .featured-view-all,
            .membership-card,
            .premium-button {
                transition: none;
            }
        }

    </style>
</head>

<body class="bg-[#FFF5F5] font-['Plus_Jakarta_Sans'] text-[#4A0510] antialiased">

    {{-- ================= NAVBAR PESERTA ================= --}}

    @include('partials.navbar-peserta')

    {{-- ================= SAPAAN PESERTA ================= --}}

    <section class="participant-welcome">
        <h1 class="welcome-title">

            Halo, {{ $namaPeserta }}! 👋

        </h1>

        <p class="welcome-description">

            Siap menemukan pengalaman baru hari ini?
            Yuk, jelajahi kegiatan menarik bersama FOMO.

        </p>

    </section>

    {{-- ================= BANNER CAROUSEL ================= --}}

    <section id="fomoCarousel"
             aria-label="Banner promosi FOMO"
             class="overflow-hidden">

        <div id="bannerTrack"
             class="flex gap-[3vw] transition-transform duration-700 ease-in-out">

            @foreach ($slides as $banner)

                <div class="banner-slide"
                     @if ($loop->first || $loop->last)
                         aria-hidden="true"
                     @endif>

                    <img src="{{ asset('images/benners/' . $banner) }}"
                         alt="Banner promosi FOMO"
                         width="1200"
                         height="360">

                </div>

            @endforeach

        </div>

        {{-- INDIKATOR BANNER --}}

        <div class="mt-4 flex items-center justify-center gap-4 md:mt-6">

            @foreach ($banners as $index => $banner)

                <button type="button"
                        aria-label="Tampilkan banner {{ $index + 1 }}"
                        class="banner-dot {{ $loop->first ? 'active' : '' }}">
                </button>

            @endforeach

        </div>

    </section>

    {{-- ================= KATEGORI KEGIATAN ================= --}}

    <section id="kategoriKegiatan"
             class="mx-auto max-w-[1800px] px-6 pb-12 pt-12 md:px-[7.5%] md:pt-16">

        <h2 class="mb-10 text-center text-2xl font-bold text-[#75000F] md:text-3xl">
            Kategori Kegiatan
        </h2>

        <div class="category-grid grid grid-cols-2 gap-5 sm:grid-cols-3 lg:grid-cols-5 lg:gap-7">

            @foreach ($categories as $category)

                <a href="{{ route('jelajah', ['kategori' => $category['slug']]) }}"
                   class="category-card">

                    <div class="category-icon">

                        <svg viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.8"
                             stroke-linecap="round"
                             stroke-linejoin="round">

                            <path d="{{ $category['icon'] }}"/>

                        </svg>

                    </div>

                    <h3>{{ $category['name'] }}</h3>

                    <p>{{ $category['desc'] }}</p>

                    <div class="category-line"></div>

                </a>

            @endforeach

        </div>

    </section>

    {{-- ================= EVENT MENDATANG SAYA ================= --}}

    <section id="eventMendatang"
             class="participant-section">

        <div class="participant-container">

            <div class="featured-header">

                <div>

                    <h2 class="featured-heading">
                        Event Mendatang Saya
                    </h2>

                    <p class="featured-description">

                        Jangan lewatkan kegiatan yang sudah kamu daftarkan.

                    </p>

                </div>
            </div>

            <div class="upcoming-list">

                @forelse ($upcomingTickets as $ticket)

                    @php
                        $upcomingEvent = $ticket->event;
                    @endphp

                    <article class="upcoming-card">

                        {{-- POSTER EVENT --}}

                        <div class="upcoming-poster">

                            <img src="{{ asset('images/events/' . $upcomingEvent->image) }}"
                                 alt="{{ $upcomingEvent->title }}"
                                 loading="lazy"
                                 onerror="this.onerror=null;this.src='{{ asset('images/logo-fomo.png') }}';">

                        </div>

                        {{-- INFORMASI EVENT --}}

                        <div class="upcoming-info">

                            <div class="upcoming-label">

                                {!! $landingIcon('ticket') !!}

                                E-Tiket

                            </div>

                            <h3 class="upcoming-title">

                                {{ $upcomingEvent->title }}

                            </h3>

                            <p class="upcoming-meta">

                                {!! $landingIcon('calendar') !!}

                                <span>

                                    {{ \Carbon\Carbon::parse(
                                        $upcomingEvent->start_at
                                    )->translatedFormat('d M Y') }}

                                </span>

                            </p>

                            <p class="upcoming-meta">

                                {!! $landingIcon('pin') !!}

                                <span>

                                    {{ $upcomingEvent->location_detail
                                        ?? 'Lokasi belum tersedia' }}

                                </span>

                            </p>

                        </div>

                        {{-- LIHAT TIKET --}}

                        <div class="upcoming-action">


                        </div>

                    </article>

                @empty

                    <div class="participant-empty">

                        <div class="participant-empty-icon">

                            {!! $landingIcon('ticket') !!}

                        </div>

                        <div class="participant-empty-info">

                            <h3>Siap untuk Event Berikutnya?</h3>

                            <p>

                                Cek jadwal kegiatan dan tiket yang kamu miliki,
                                atau temukan pengalaman baru bersama FOMO.

                            </p>

                        </div>

                        <a href="{{ route('tiket.saya') }}"
                           class="featured-detail-button">

                            Cek Tiket Saya

                            {!! $landingIcon('arrow') !!}

                        </a>

                    </div>

                @endforelse

            </div>

            <a href="{{ route('tiket.saya') }}"
               class="featured-view-all featured-view-mobile">

                Semua Tiket

                {!! $landingIcon('arrow') !!}

            </a>

        </div>

    </section>

    {{-- ================= KEGIATAN PILIHAN & REKOMENDASI ================= --}}

    @foreach ($eventSections as $section)

        <section id="{{ $section['id'] }}"
                 class="featured-section">

            <div class="featured-container">

                {{-- HEADING --}}

                <div class="featured-header">

                    <div>

                        <h2 class="featured-heading">

                            {{ $section['title'] }}

                        </h2>

                        <p class="featured-description">

                            {{ $section['description'] }}

                        </p>

                    </div>

                    <a href="{{ route('jelajah') }}"
                       class="featured-view-all featured-view-desktop">

                        Lihat Semua Event

                        {!! $landingIcon('arrow') !!}

                    </a>

                </div>

                {{-- GRID CARD EVENT --}}

                <div class="featured-grid">

                    @forelse ($section['items'] as $event)

                        @php
                            $kategoriEvent =
                                collect($event->categories ?? [])
                                    ->first()->name ?? 'Umum';

                            $hargaEvent =
                                $event->ticket_type === 'gratis'
                                ? 'Gratis'
                                : 'Rp ' . number_format(
                                    $event->price, 0, ',', '.'
                                );

                            $detailUrl = route('event.detail', [
                                'slug' => $event->share_slug
                            ]);
                        @endphp

                        <article class="featured-card">

                            {{-- POSTER --}}

                            <a href="{{ $detailUrl }}"
                               class="featured-poster">

                                <img src="{{ asset('images/events/' . $event->image) }}"
                                     alt="{{ $event->title }}"
                                     loading="lazy"
                                     onerror="this.onerror=null;this.src='{{ asset('images/logo-fomo.png') }}';">

                                <span class="featured-category">

                                    {{ $kategoriEvent }}

                                </span>

                            </a>

                            {{-- INFORMASI EVENT --}}

                            <div class="featured-content">

                                <div class="featured-info">

                                    <h3 class="featured-event-title">

                                        <a href="{{ $detailUrl }}">

                                            {{ $event->title }}

                                        </a>

                                    </h3>

                                    <p class="featured-meta">

                                        {!! $landingIcon('calendar') !!}

                                        <span>

                                            {{ $event->start_at
                                                ? \Carbon\Carbon::parse(
                                                    $event->start_at
                                                )->translatedFormat('d M Y')
                                                : 'Tanggal belum tersedia' }}

                                        </span>

                                    </p>

                                    <p class="featured-meta">

                                        {!! $landingIcon('pin') !!}

                                        <span>

                                            {{ $event->location_detail
                                                ?? 'Lokasi belum tersedia' }}

                                        </span>

                                    </p>

                                </div>

                                {{-- HARGA DAN DETAIL --}}

                                <div class="featured-bottom">

                                    <div class="featured-price">

                                        <p>Biaya Tiket</p>

                                        <strong>

                                            {{ $hargaEvent }}

                                        </strong>

                                    </div>

                                    <a href="{{ $detailUrl }}"
                                       class="featured-detail-button">

                                        Detail

                                        {!! $landingIcon('arrow') !!}

                                    </a>

                                </div>

                            </div>

                        </article>

                    @empty

                        <div class="featured-empty">

                            {!! $landingIcon(
                                $section['id'] === 'rekomendasiUntukmu'
                                    ? 'sparkles'
                                    : 'calendar'
                            ) !!}

                            <h3>{{ $section['empty'] }}</h3>

                            <p>

                                Temukan berbagai kegiatan menarik lainnya
                                di halaman Jelajah FOMO.

                            </p>

                        </div>

                    @endforelse

                </div>

                {{-- LIHAT SEMUA MOBILE --}}

                <a href="{{ route('jelajah') }}"
                   class="featured-view-all featured-view-mobile">

                    Lihat Semua Event

                    {!! $landingIcon('arrow') !!}

                </a>

            </div>

        </section>

    @endforeach

    {{-- ================= PREMIUM MEMBERSHIP ================= --}}

    <section id="premiumMembership"
             class="premium-section">

        <div class="premium-container">

            <div class="premium-header">

                <h2>Upgrade ke FOMO Premium</h2>

                <span>

                    Tingkatkan pengalamanmu dengan berbagai keuntungan eksklusif.

                </span>

            </div>

            <div class="premium-banner">

                <div class="premium-decoration"></div>

                {{-- KOLOM KIRI --}}

                <div class="premium-content">

                    <div class="premium-label">

                        {!! $landingIcon('crown') !!}

                        FOMO PREMIUM

                    </div>

                    <h3>

                        Upgrade Your<br>
                        Experience.

                    </h3>

                    <p class="premium-description">

                        Dapatkan lebih banyak kesempatan untuk menikmati
                        berbagai kegiatan dan pengalaman istimewa
                        bersama FOMO Premium.

                    </p>

                    <div class="premium-benefits">

                        @foreach ($benefits as $benefit)

                            <div class="premium-benefit">

                                {!! $landingIcon('check') !!}

                                <span>{{ $benefit }}</span>

                            </div>

                        @endforeach

                    </div>

                    {{-- SEMENTARA MENGARAH KE AKUN --}}

                    <a href="{{ route('akun') }}"
                       class="premium-button">

                        Upgrade Premium

                        {!! $landingIcon('arrow') !!}

                    </a>

                </div>

                {{-- KOLOM KANAN --}}

                <div class="premium-visual" aria-hidden="true">

                    <div class="premium-ring ring-one"></div>

                    <div class="premium-ring ring-two"></div>

                    {{-- KARTU BELAKANG --}}

                    <div class="membership-card membership-back">

                        <img src="{{ asset('images/logo-fomo.png') }}"
                             alt=""
                             class="membership-logo">

                        <span>MEMBERSHIP</span>

                    </div>

                    {{-- KARTU DEPAN --}}

                    <div class="membership-card membership-front">

                        <div class="membership-top">

                            <img src="{{ asset('images/logo-fomo.png') }}"
                                 alt=""
                                 class="membership-logo">

                            {!! $landingIcon('crown') !!}

                        </div>

                        <div class="membership-title">

                            PREMIUM

                        </div>

                        <div class="membership-chip">

                            <span></span>

                            <span></span>

                        </div>

                        <div class="membership-bottom">

                            <span>EXCLUSIVE MEMBER</span>

                            <span>FOMO CLUB</span>

                        </div>

                    </div>

                    <span class="premium-sparkle sparkle-one">✦</span>

                    <span class="premium-sparkle sparkle-two">✧</span>

                    <span class="premium-sparkle sparkle-three">✦</span>

                </div>

            </div>

        </div>

    </section>

    {{-- ================= FOOTER ================= --}}

    <footer id="footerFomo"
            class="border-t border-[#EBC7D0] bg-[#FFF5F5]">

        <div class="mx-auto max-w-[1800px] px-5 py-7 md:px-[7.5%] lg:py-10">

            <div class="grid grid-cols-2 gap-x-5 gap-y-6 lg:grid-cols-[2fr_1fr_1fr] lg:gap-12">

                {{-- BRAND FOMO --}}

                <div class="col-span-2 lg:col-span-1">

                    <a href="{{ route('home') }}">

                        <img src="{{ asset('images/logo-fomo.png') }}"
                             alt="FOMO"
                             class="h-8 w-auto">

                    </a>

                    <p class="mt-3 text-xs font-bold text-[#75000F]">

                        Explore. Connect. Experience.

                    </p>

                    <p class="mt-2 max-w-[320px] text-xs leading-relaxed text-[#9B2C4A]">

                        Temukan pengalaman baru dan terhubung
                        dengan komunitas favoritmu bersama FOMO.

                    </p>

                    <div class="mt-4 flex items-center gap-4 text-[#75000F]">

                        @foreach ($socials as $name => $path)

                            <span title="{{ $name }}"
                                  aria-label="{{ $name }}">

                                <svg viewBox="0 0 24 24"
                                     class="h-[18px] w-[18px]"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="1.7"
                                     stroke-linecap="round"
                                     stroke-linejoin="round">

                                    <path d="{{ $path }}"/>

                                </svg>

                            </span>

                        @endforeach

                    </div>

                </div>

                {{-- NAVIGASI --}}

                <div>

                    <h3 class="footer-title">

                        Navigasi

                    </h3>

                    <ul class="footer-links">

                        <li>
                            <a href="{{ route('home') }}">
                                Beranda
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('jelajah') }}">
                                Jelajah Event
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('tiket.saya') }}">
                                Tiket Saya
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('akun') }}">
                                Pengaturan Akun
                            </a>
                        </li>

                    </ul>

                </div>

                {{-- INFORMASI --}}

                <div>

                    <h3 class="footer-title">

                        Informasi

                    </h3>

                    <ul class="footer-links">

                        <li>
                            <a href="#eventMendatang">
                                Event Mendatang
                            </a>
                        </li>

                        <li>
                            <a href="#premiumMembership">
                                Premium Membership
                            </a>
                        </li>

                        <li>
                            <span>Kebijakan Privasi</span>
                        </li>

                        <li>
                            <span>Syarat &amp; Ketentuan</span>
                        </li>

                    </ul>

                </div>

            </div>

        </div>

        {{-- COPYRIGHT --}}

        <div class="bg-[#75000F]">

            <div class="mx-auto flex max-w-[1800px] flex-col items-center justify-between gap-1.5 px-5 py-3 text-center md:flex-row md:px-[7.5%]">

                <p class="text-[10px] text-[#FFF5F5]">

                    &copy; {{ date('Y') }} FOMO. All rights reserved.

                </p>

                <p class="text-[10px] text-[#FFF5F5]">

                    Made with ♡ by FOMO Team

                </p>

            </div>

        </div>

    </footer>

    {{-- ================= JAVASCRIPT BANNER ================= --}}

    <script>
        (() => {

            const reduced = matchMedia(
                '(prefers-reduced-motion: reduce)'
            );

            const carousel =
                document.getElementById('fomoCarousel');

            const track =
                document.getElementById('bannerTrack');

            const dots =
                carousel.querySelectorAll('.banner-dot');

            const total = dots.length;

            let current = 1;
            let moving = false;
            let timer, transitionTimer;

            function render(animate = true) {

                track.style.transitionDuration =
                    animate && !reduced.matches
                        ? '700ms'
                        : '0ms';

                const width =
                    track.children[0]
                        .getBoundingClientRect().width;

                const gap =
                    parseFloat(
                        getComputedStyle(track).columnGap
                    ) || 0;

                const offset =
                    (carousel.clientWidth - width) / 2
                    - current * (width + gap);

                track.style.transform =
                    `translateX(${offset}px)`;

                dots.forEach((dot, i) => {

                    const active =
                        i === (current - 1 + total) % total;

                    dot.classList.toggle('active', active);

                    dot.setAttribute(
                        'aria-pressed',
                        String(active)
                    );

                });
            }

            function finish() {

                clearTimeout(transitionTimer);

                if (current > total) {
                    current = 1;
                }

                render(false);

                moving = false;
            }

            function move(index) {

                if (moving || current === index) return;

                moving = true;

                current = index;

                render();

                if (reduced.matches) {

                    finish();

                } else {

                    transitionTimer =
                        setTimeout(finish, 750);

                }
            }

            function autoplay() {

                clearInterval(timer);

                if (!reduced.matches
                    && !document.hidden
                    && !carousel.matches(':hover')
                    && !carousel.contains(document.activeElement)) {

                    timer = setInterval(() => {

                        move(current + 1);

                    }, 5000);
                }
            }

            dots.forEach((dot, i) => {

                dot.addEventListener('click', () => {

                    move(i + 1);

                    autoplay();

                });

            });

            ['mouseenter', 'mouseleave', 'focusin']
                .forEach(evt => {

                    carousel.addEventListener(
                        evt,
                        autoplay
                    );

                });

            carousel.addEventListener('focusout', () => {

                setTimeout(autoplay, 0);

            });

            document.addEventListener(
                'visibilitychange',
                autoplay
            );

            window.addEventListener('resize', finish);

            reduced.addEventListener('change', autoplay);

            render(false);

            autoplay();

        })();
    </script>

</body>
</html>
