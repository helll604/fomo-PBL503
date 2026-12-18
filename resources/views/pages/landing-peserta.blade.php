
@php
    $namaPeserta = Auth::user()->name ?? 'Peserta';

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
            && in_array($ticket->status, ['terdaftar', 'waitinglist', 'hadir'], true)
            && !$ticket->event->isEnded()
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

    $freeFeatures = [
        'Menjelajahi semua event',
        'Mencari dan memfilter event',
        'Mendaftar event',
        'Melihat Tiket Saya',
        'Mendapatkan kode registrasi',
        'Notifikasi informasi event',
        'Pengingat jadwal event',
    ];

    $proFeatures = [
        'Diskon Khusus Event',
        'Gratis Biaya Admin',
        'Priority Waitlist',
        'Notifikasi Personalisasi',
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
    @include('partials.favicon')
    <meta charset="utf-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1, viewport-fit=cover">

    <title>Beranda - FOMO</title>

    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,800&family=Instrument+Serif:ital@1&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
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
            position: relative;
            width: 180px;
            aspect-ratio: 16 / 10;
            flex-shrink: 0;
            overflow: hidden;
            isolation: isolate;
            transform: translateZ(0);
            -webkit-mask-image: -webkit-radial-gradient(white, black);
            border-radius: 12px;
            background: #FFDEE2;
        }

        .upcoming-poster img {
            position: absolute;
            inset: 0;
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
            isolation: isolate;
            transform: translateZ(0);
            background: #FBD5DD;
        }

        .featured-poster img {
            position: absolute;
            inset: 0;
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

        /* ================= UPGRADE PLAN PESERTA ================= */
        .fomo-plan-section {
            position: relative;
            z-index: 0;
            max-width: 1800px;
            margin: 0 auto;
            padding: 50px 7.5% 65px;
        }
        .fomo-plan-header {
            max-width: 620px;
            margin: 0 auto 28px;
            text-align: center;
        }
        .fomo-plan-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 12px;
            border-radius: 999px;
            background: #FFDEE2;
            border: 1px solid #EBC7D0;
            color: #75000F;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .12em;
            text-transform: uppercase;
        }
        .fomo-plan-header h2 {
            margin-top: 10px;
            font-size: clamp(22px, 2.3vw, 28px);
            font-weight: 800;
            letter-spacing: -.03em;
            color: #75000F;
        }
        .fomo-plan-header p {
            margin-top: 6px;
            font-size: 12px;
            line-height: 1.7;
            color: #79545C;
        }
        .fomo-plan-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 22px;
            max-width: 880px;
            margin: 0 auto;
            align-items: stretch;
        }
        .fomo-plan-card {
            position: relative;
            display: flex;
            flex-direction: column;
            border-radius: 24px;
            padding: 26px;
            transition: transform .25s cubic-bezier(.22, 1, .36, 1), box-shadow .25s ease, border-color .25s ease;
        }
        .fomo-plan-free {
            background: #FFFFFF;
            border: 1px solid #EBC7D0;
            color: #4A0510;
            box-shadow: 0 8px 24px rgba(117, 0, 15, .05);
        }
        .fomo-plan-free:hover {
            transform: translateY(-4px);
            border-color: #D9A0AD;
            box-shadow: 0 14px 30px rgba(117, 0, 15, .09);
        }
        .fomo-plan-pro {
            overflow: hidden;
            background: linear-gradient(145deg, #4A0510 0%, #75000F 52%, #9B2C4A 100%);
            border: 1px solid rgba(255, 222, 226, .28);
            color: #FFFFFF;
            box-shadow: 0 14px 34px rgba(117, 0, 15, .2);
        }
        .fomo-plan-pro::before {
            content: "";
            position: absolute;
            top: -75px;
            right: -65px;
            width: 210px;
            height: 210px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255, 222, 226, .22) 0%, rgba(255, 222, 226, 0) 72%);
            pointer-events: none;
        }
        .fomo-plan-pro:hover {
            transform: translateY(-4px);
            box-shadow: 0 18px 40px rgba(117, 0, 15, .26);
        }
        .fomo-plan-top {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }
        .fomo-plan-name {
            font-size: 18px;
            font-weight: 800;
            letter-spacing: -.02em;
        }
        .fomo-plan-free .fomo-plan-name { color: #75000F; }
        .fomo-plan-pro .fomo-plan-name { color: #FFFFFF; }
        .fomo-plan-badge-free {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 12px;
            border-radius: 999px;
            background: #FFF0F2;
            border: 1px solid #EBC7D0;
            color: #75000F;
            font-size: 10px;
            font-weight: 700;
        }
        .fomo-plan-badge-pro {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 12px;
            border-radius: 999px;
            background: rgba(255, 245, 245, .16);
            border: 1px solid rgba(255, 222, 226, .35);
            color: #FFDEE2;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .08em;
        }
        .fomo-plan-price-box {
            position: relative;
            z-index: 1;
            margin-top: 18px;
            padding: 14px 16px;
            border-radius: 16px;
        }
        .fomo-plan-free .fomo-plan-price-box {
            background: #FFF5F5;
            border: 1px solid #F1DFE3;
        }
        .fomo-plan-pro .fomo-plan-price-box {
            background: rgba(255, 255, 255, .09);
            border: 1px solid rgba(255, 222, 226, .2);
        }
        .fomo-plan-price {
            font-size: 32px;
            font-weight: 800;
            line-height: 1.1;
            letter-spacing: -.035em;
        }
        .fomo-plan-free .fomo-plan-price { color: #75000F; }
        .fomo-plan-pro .fomo-plan-price { color: #FFFFFF; }
        .fomo-plan-period { font-size: 12px; font-weight: 600; }
        .fomo-plan-free .fomo-plan-period { color: #9B2C4A; }
        .fomo-plan-pro .fomo-plan-period { color: #FFDEE2; }
        .fomo-plan-desc {
            position: relative;
            z-index: 1;
            margin-top: 14px;
            font-size: 12px;
            line-height: 1.65;
        }
        .fomo-plan-free .fomo-plan-desc { color: #79545C; }
        .fomo-plan-pro .fomo-plan-desc { color: #FFDEE2; }
        .fomo-plan-divider {
            position: relative;
            z-index: 1;
            margin: 18px 0;
            height: 1px;
        }
        .fomo-plan-free .fomo-plan-divider { background: #F1DFE3; }
        .fomo-plan-pro .fomo-plan-divider { background: rgba(255, 222, 226, .2); }
        .fomo-plan-list {
            position: relative;
            z-index: 1;
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 11px;
        }
        .fomo-plan-item {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            font-size: 12px;
            line-height: 1.5;
        }
        .fomo-plan-check {
            display: grid;
            place-items: center;
            width: 18px;
            height: 18px;
            margin-top: 1px;
            flex-shrink: 0;
            border-radius: 999px;
        }
        .fomo-plan-free .fomo-plan-check { background: #FFDEE2; color: #75000F; }
        .fomo-plan-pro .fomo-plan-check { background: rgba(255, 245, 245, .18); color: #FFDEE2; }
        .fomo-plan-btn {
            position: relative;
            z-index: 1;
            margin-top: 24px;
            width: 100%;
            padding: 12px 18px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 800;
            cursor: not-allowed;
        }
        .fomo-plan-btn-free {
            background: #FFF5F5;
            border: 1px solid #EBC7D0;
            color: #9B2C4A;
        }
        .fomo-plan-btn-pro {
            background: #FFF5F5;
            border: 1px solid #FFFFFF;
            color: #75000F;
            box-shadow: 0 6px 16px rgba(35, 0, 8, .22);
        }

        .fomo-plan-top { flex-wrap: wrap; }
        a.fomo-plan-btn { display: block; text-align: center; cursor: pointer; }
        a.fomo-plan-btn:hover { background: #FFDEE2; }
        @media (max-width: 1023px) {
            .fomo-plan-section { padding: 40px 5% 55px; }
        }
        @media (max-width: 767px) {
            .fomo-plan-section { padding: 24px 16px 32px; }
            .fomo-plan-grid { grid-template-columns: minmax(0, 1fr); gap: 16px; }
            .fomo-plan-card { padding: 20px; border-radius: 20px; }
            .fomo-plan-price { font-size: 28px; }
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

            /* KATEGORI */

            #kategoriKegiatan {
                padding: 26px 16px 26px;
            }

            #kategoriKegiatan h2 {
                margin-bottom: 16px;
                font-size: 20px;
                text-align: center;
            }

            .category-grid {
                display: flex;
                flex-wrap: nowrap;
                gap: 14px;
                overflow-x: auto;
                overflow-y: visible;
                scroll-snap-type: x proximity;
                -webkit-overflow-scrolling: touch;
                overscroll-behavior-x: contain;
                scrollbar-width: none;
                margin: 0 -16px;
                padding: 6px 16px 20px;
            }

            .category-grid::-webkit-scrollbar {
                display: none;
            }

            .category-card {
                flex: 0 0 185px;
                min-width: 185px;
                min-height: 245px;
                padding: 24px 16px 20px;
                border-radius: 12px;
                box-shadow: 0 10px 26px rgba(117, 0, 15, .12);
                scroll-snap-align: start;
            }

            .category-card:hover {
                transform: none;
            }

            .category-icon {
                width: 60px;
                height: 60px;
                margin-bottom: 18px;
            }

            .category-icon svg {
                width: 26px;
                height: 26px;
            }

            .category-card h3 {
                margin-bottom: 12px;
                font-size: 17px;
                line-height: 1.3;
                overflow-wrap: normal;
            }

            .category-card p {
                display: block;
                flex: 1;
                font-size: 12px;
                line-height: 1.65;
            }

            .category-line {
                display: block;
                width: 34px;
                height: 3px;
                margin-top: 20px;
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
            .featured-card,
            .featured-poster img,
            .featured-view-all,
            .fomo-plan-card {
                transition: none;
            }
        }

    </style>
</head>

<body class="overflow-x-clip bg-[#FFF5F5] font-['Plus_Jakarta_Sans'] text-[#4A0510] antialiased">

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
    @include('partials.banner-fomo', ['topClass' => 'pt-2', 'mobileCompact' => true])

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

                        <div class="upcoming-poster relative">

                            <img src="{{ $upcomingEvent->gambar_url ?: asset('images/logo-fomo.png') }}"
                                 alt="{{ $upcomingEvent->title }}"
                                 loading="lazy"
                                 onerror="this.onerror=null;this.src='{{ asset('images/logo-fomo.png') }}';this.style.objectFit='contain';this.style.padding='12px';">

                            @if ($upcomingEvent->isEnded())
                                <div class="absolute inset-0 z-10 flex items-center justify-center bg-black/45">
                                    <span class="rounded-full bg-[#FFF7EC] px-3 py-1 text-[10px] font-bold text-[#4A0510] shadow-md">
                                        Event Berakhir
                                    </span>
                                </div>
                            @endif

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

                                <img src="{{ $event->gambar_url ?: asset('images/logo-fomo.png') }}"
                                     alt="{{ $event->title }}"
                                     loading="lazy"
                                     onerror="this.onerror=null;this.src='{{ asset('images/logo-fomo.png') }}';this.style.objectFit='contain';this.style.padding='24px';">

                                @if ($event->isEnded())
                                    <div class="absolute inset-0 z-10 flex items-center justify-center bg-black/45">
                                        <span class="rounded-full bg-[#FFF7EC] px-4 py-1.5 text-xs font-bold text-[#4A0510] shadow-md">
                                            Event Berakhir
                                        </span>
                                    </div>
                                @endif

                                <span class="featured-category z-20">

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

    {{-- MEMBERSHIP PESERTA --}}
    <section id="premiumMembership" class="fomo-plan-section">
        <div class="fomo-plan-header">
            <span class="fomo-plan-eyebrow">Paket Peserta</span>
            <h2>Upgrade Plan Peserta</h2>
            <p>Pilih paket yang sesuai untuk menikmati pengalaman event bersama FOMO.</p>
        </div>

        <div class="fomo-plan-grid">
            {{-- ================= CARD FREE ================= --}}
            <div class="fomo-plan-card fomo-plan-free">
                <div class="fomo-plan-top">
                    <div>
                        <h3 class="fomo-plan-name">FREE</h3>
                        <span class="fomo-plan-period">Gratis</span>
                    </div>
                    <span class="fomo-plan-badge-free">Paket Gratis</span>
                </div>

                <div class="fomo-plan-price-box">
                    <span class="fomo-plan-price">Rp0</span>
                </div>

                <p class="fomo-plan-desc">
                    Untuk peserta yang ingin menjelajahi dan mengikuti event.
                </p>

                <div class="fomo-plan-divider"></div>

                <ul class="fomo-plan-list">
                    @foreach ($freeFeatures as $feature)
                        <li class="fomo-plan-item text-[#4A0510]">
                            <span class="fomo-plan-check" aria-hidden="true">
                                <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                            </span>
                            <span>{{ $feature }}</span>
                        </li>
                    @endforeach
                </ul>

                <button type="button" disabled class="fomo-plan-btn fomo-plan-btn-free">
                    Paket Gratis
                </button>
            </div>

            {{-- ================= CARD PRO ================= --}}
            <div class="fomo-plan-card fomo-plan-pro">
                <div class="fomo-plan-top">
                    <div>
                        <h3 class="fomo-plan-name">FOMO Pro – Peserta</h3>
                        <span class="fomo-plan-period">Premium</span>
                    </div>
                    <span class="fomo-plan-badge-pro">✦ PREMIUM</span>
                </div>

                <div class="fomo-plan-price-box">
                    <div class="flex flex-wrap items-baseline gap-1.5">
                        <span class="fomo-plan-price">Rp19.000</span>
                        <span class="fomo-plan-period">/ bulan</span>
                    </div>
                </div>

                <p class="fomo-plan-desc">
                    Untuk peserta yang ingin menikmati keuntungan eksklusif.
                </p>

                <div class="fomo-plan-divider"></div>

                <ul class="fomo-plan-list">
                    @foreach ($proFeatures as $feature)
                        <li class="fomo-plan-item text-white">
                            <span class="fomo-plan-check" aria-hidden="true">
                                <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                            </span>
                            <span>{{ $feature }}</span>
                        </li>
                    @endforeach
                </ul>

                <a href="{{ route('akun') }}" class="fomo-plan-btn fomo-plan-btn-pro">
                    Upgrade ke FOMO Pro
                </a>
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

</body>
</html>