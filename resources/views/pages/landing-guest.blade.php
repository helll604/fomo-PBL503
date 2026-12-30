@php
    $login = Auth::check();

   /* ===== KATEGORI ===== */
    $categoryStyles = [
    'Teknologi & Teknik' => [
        'desc' => 'Eksplorasi teknologi, inovasi, dan keterampilan teknik.',
        'icon' => 'M4 4h16v13H4zM4 17l-2 4h20l-2-4M9 8l-2 3 2 3M15 8l2 3-2 3',
    ],

    'Karier & Bisnis' => [
        'desc' => 'Kembangkan karier dan wawasan dalam dunia bisnis.',
        'icon' => 'M3 7h18v14H3zM8 7V3h8v4M3 12h18M10 12v3h4v-3',
    ],

    'Kreatif & Gaya Hidup' => [
        'desc' => 'Eksplorasi kreativitas, seni, dan gaya hidup.',
        'icon' => 'M12 3a9 9 0 100 18h1.5a1.5 1.5 0 001-2.6 1.5 1.5 0 011-2.6H18a3 3 0 003-3 10 10 0 00-9-9.8ZM7.5 12h.01M9 7.5h.01M14 7h.01M17 11h.01',
    ],

    'Edukasi & Soft Skills' => [
        'desc' => 'Tingkatkan pengetahuan dan keterampilan pengembangan diri.',
        'icon' => 'M2 10l10-5 10 5-10 5-10-5M6 12v5l6 3 6-3v-5M22 10v7',
    ],

    'Lainnya' => [
        'desc' => 'Temukan berbagai kegiatan menarik lainnya.',
        'icon' => 'M3 3h7v7H3zM14 3h7v7h-7zM3 14h7v7H3zM14 14h7v7h-7z',
    ],
];

$categories = $categories->map(function ($category) use ($categoryStyles) {
    $style = $categoryStyles[$category->name]
        ?? $categoryStyles['Lainnya'];

    return [
        'name' => $category->name,
        'slug' => $category->slug,
        'desc' => $style['desc'],
        'icon' => $style['icon'],
    ];
});

    /* ===== BAGAIMANA FOMO BEKERJA ===== */
    $langkahFomo = [
        ['nomor' => '01', 'judul' => 'Masuk ke FOMO',       'gambar' => 'login-mobile.png',
         'deskripsi' => 'Buat akun atau masuk untuk memulai pengalamanmu bersama FOMO.'],
        ['nomor' => '02', 'judul' => 'Jelajahi Event',      'gambar' => 'jelajah-mobile.png',
         'deskripsi' => 'Temukan berbagai kegiatan menarik sesuai dengan minatmu.'],
        ['nomor' => '03', 'judul' => 'Pilih Event Favorit', 'gambar' => 'detail-mobile.png',
         'deskripsi' => 'Lihat detail kegiatan dan daftar pada event yang kamu inginkan.'],
        ['nomor' => '04', 'judul' => 'Dapatkan E-Tiket',    'gambar' => 'tiket-mobile.png',
         'deskripsi' => 'Simpan tiket digitalmu dan tunjukkan kode registrasi saat check-in.'],
    ];

    $panah = [
        ['howPrev', 'Langkah sebelumnya', 'M19 12H5m7-7-7 7 7 7'],
        ['howNext', 'Langkah berikutnya', 'M5 12h14m-7-7 7 7-7 7'],
    ];

    /* ===== KEGIATAN PILIHAN ===== */
    $featuredEvents = collect($events ?? [])->take(3);

    $icons = [
        'calendar' => 'M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z',
        'pin'      => 'M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z',
        'arrow'    => 'M5 12h14m-7-7 7 7-7 7',
    ];

    $featuredIcon = fn ($name) =>
        '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">'
        . '<path stroke-linecap="round" stroke-linejoin="round" d="' . ($icons[$name] ?? '') . '"/></svg>';

    /* ===== PREMIUM & FOOTER ===== */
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

    $socials = [
        'Instagram' => 'M7 3h10a4 4 0 014 4v10a4 4 0 01-4 4H7a4 4 0 01-4-4V7a4 4 0 014-4zM16 12a4 4 0 11-8 0 4 4 0 018 0zM17.5 6.5h.01',
        'TikTok'    => 'M14 3v13a4 4 0 11-4-4M14 3c0 4 3 6 7 6',
        'Email'     => 'M3 5h18v14H3zM3 6l9 7 9-7',
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.favicon')
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>FOMO - Platform Kegiatan Komunitas</title>

    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,800&family=Instrument+Serif:ital@1&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>

        /* ================= KATEGORI ================= */
        .category-card {
            display: flex; flex-direction: column; align-items: center;
            min-height: 300px; padding: 36px 20px 28px;
            background: #FFFFFF; border-radius: 12px; text-align: center;
            box-shadow: 0 12px 35px rgba(117, 0, 15, .12);
            transition: transform .3s, box-shadow .3s;
        }
        .category-card:hover { transform: translateY(-8px); box-shadow: 0 20px 40px rgba(117, 0, 15, .20); }
        .category-icon {
            display: flex; align-items: center; justify-content: center;
            width: 76px; height: 76px; flex-shrink: 0; margin-bottom: 24px;
            border-radius: 50%; background: linear-gradient(135deg, #75000F, #D45378); color: white;
        }
        .category-icon svg { width: 32px; height: 32px; }
        .category-card h3 { margin-bottom: 18px; color: #75000F; font-size: 20px; font-weight: 700; }
        .category-card p { flex: 1; color: #9B2C4A; font-size: 14px; line-height: 1.8; }
        .category-line { width: 40px; height: 3px; margin-top: 28px; border-radius: 10px; background: #F5C6D0; }

        /* ================= BAGAIMANA FOMO BEKERJA ================= */
        .fomo-how-section { width: 100%; padding: 65px 0 85px; background: #FFF5F5; overflow: hidden; }
        .fomo-how-container {
            display: grid; grid-template-columns: minmax(0, .85fr) minmax(0, 1.65fr);
            align-items: center; gap: 55px;
            width: 100%; max-width: 1800px; margin: 0 auto; padding: 0 7.5%;
        }
        .fomo-how-intro, .fomo-how-gallery { min-width: 0; }
        .fomo-how-gallery { position: relative; }
        .fomo-how-eyebrow { margin-bottom: 15px; font-size: 11px; font-weight: 700; letter-spacing: .18em; color: #9B2C4A; }
        .fomo-how-heading {
            font-size: clamp(30px, 3.2vw, 49px); font-weight: 800;
            line-height: 1.2; letter-spacing: -.035em; color: #75000F;
        }
        .fomo-how-description { max-width: 390px; margin-top: 20px; font-size: 14px; line-height: 1.9; color: #9B2C4A; }
        .fomo-how-current { min-height: 145px; margin-top: 30px; padding-top: 25px; border-top: 1px solid #EBC7D0; }
        .how-step-number { display: block; margin-bottom: 9px; font-size: 12px; font-weight: 800; letter-spacing: .12em; color: #9B2C4A; }
        .fomo-how-current h3 { font-size: 21px; font-weight: 800; color: #75000F; }
        .fomo-how-current p { max-width: 340px; margin-top: 8px; font-size: 13px; line-height: 1.8; color: #9B2C4A; }
        .fomo-how-controls { display: flex; align-items: center; gap: 12px; margin-top: 20px; }
        .how-arrow {
            display: flex; align-items: center; justify-content: center;
            width: 43px; height: 43px; border: 1px solid #75000F; border-radius: 50%;
            background: transparent; color: #75000F; cursor: pointer;
            transition: background .2s, color .2s;
        }
        .how-arrow svg { width: 19px; height: 19px; }
        .how-arrow:hover, #howNext:not(:disabled) { background: #75000F; color: #FFFFFF; }
        .how-arrow:disabled { opacity: .3; cursor: not-allowed; }
        .how-counter { margin-left: 8px; font-size: 12px; font-weight: 600; color: #9B2C4A; }
        #howCounter { font-weight: 800; color: #75000F; }
        .fomo-how-track {
            position: relative; display: flex; align-items: stretch; gap: 20px;
            width: 100%; padding: 14px 0; overflow-x: auto;
            scroll-snap-type: x mandatory; scroll-behavior: smooth; scrollbar-width: none;
        }
        .fomo-how-track::-webkit-scrollbar { display: none; }
        .fomo-how-track::after { content: ''; flex: 0 0 calc((100% - 40px) / 3 * 2 + 20px); }
        .fomo-how-slide { flex: 0 0 calc((100% - 40px) / 3); min-width: 0; scroll-snap-align: start; }
        .fomo-phone-wrapper { display: flex; align-items: center; justify-content: center; padding: 12px 0; }

        /* Frame HP HTML/CSS */
        .fomo-phone-frame {
            position: relative;
            display: block;
            box-sizing: border-box;
            width: 100%;
            max-width: 235px;
            padding: 9px;
            border-radius: 36px;
            background: linear-gradient(145deg, #2b2b2f 0%, #141416 50%, #26262a 100%);
            box-shadow:
                0 0 0 1.5px #48484e,
                0 18px 34px -8px rgba(117, 0, 15, 0.22),
                0 6px 14px -4px rgba(0, 0, 0, 0.25);
            transition: transform .3s ease, box-shadow .3s ease;
            user-select: none;
        }
        .fomo-phone-frame::before,
        .fomo-phone-frame::after {
            content: '';
            position: absolute;
            background: #2b2b2f;
            border-radius: 2px;
        }
        .fomo-phone-frame::before {
            left: -2.5px;
            top: 82px;
            width: 2.5px;
            height: 26px;
            box-shadow: 0 36px 0 #2b2b2f;
        }
        .fomo-phone-frame::after {
            right: -2.5px;
            top: 96px;
            width: 2.5px;
            height: 40px;
        }
        .fomo-phone-screen {
            position: relative;
            width: 100%;
            aspect-ratio: 9 / 19.5;
            height: auto;
            overflow: hidden;
            isolation: isolate;
            transform: translateZ(0);
            border-radius: 28px;
            clip-path: inset(0 round 28px);
            -webkit-mask-image: -webkit-radial-gradient(white, black);
            background: #FFF5F5;
        }
        .fomo-phone-island {
            position: absolute;
            top: 8px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 2;
            width: 62px;
            height: 17px;
            border-radius: 999px;
            background: #0d0d0f;
            box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.08);
            pointer-events: none;
        }
        .fomo-phone-image {
            position: absolute;
            inset: 0;
            display: block;
            width: 100%;
            height: 100%;
            max-width: none;
            object-fit: cover;
            object-position: top center;
        }
        .fomo-how-slide.is-active .fomo-phone-frame {
            transform: translateY(-8px);
            box-shadow:
                0 0 0 1.5px #48484e,
                0 24px 40px -8px rgba(117, 0, 15, 0.28),
                0 10px 18px -4px rgba(0, 0, 0, 0.25);
        }

        .fomo-slide-caption { padding: 12px 5px 5px; text-align: center; }
        .fomo-slide-number { display: inline-block; margin-bottom: 7px; font-size: 12px; font-weight: 800; color: #9B2C4A; }
        .fomo-slide-caption h3 { font-size: 13px; font-weight: 700; color: #75000F; }
        .fomo-slide-caption p { display: none; margin-top: 6px; font-size: 11px; line-height: 1.7; color: #9B2C4A; }

        /* ================= KEGIATAN PILIHAN ================= */
        .featured-section { width: 100%; padding: 55px 0 85px; background: #FFF5F5; }
        .featured-container { width: 100%; max-width: 1800px; margin: 0 auto; padding: 0 7.5%; }
        .featured-header { display: flex; align-items: flex-end; justify-content: space-between; gap: 24px; margin-bottom: 35px; }
        .featured-eyebrow { margin-bottom: 10px; color: #9B2C4A; font-size: 11px; font-weight: 700; letter-spacing: .16em; }
        .featured-heading {
            color: #75000F; font-size: clamp(26px, 2.5vw, 36px);
            font-weight: 800; line-height: 1.3; letter-spacing: -.025em;
        }
        .featured-description { margin-top: 10px; color: #9B2C4A; font-size: 13px; line-height: 1.8; }
        .featured-view-all {
            display: inline-flex; align-items: center; justify-content: center; gap: 10px; flex-shrink: 0;
            padding: 12px 21px; border: 1px solid #75000F; border-radius: 999px;
            color: #75000F; font-size: 12px; font-weight: 700;
            transition: background .25s, color .25s;
        }
        .featured-view-all svg { width: 16px; height: 16px; }
        .featured-view-all:hover { background: #75000F; color: #FFFFFF; }
        .featured-view-mobile { display: none; }

        .featured-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 25px; }
        .featured-card {
            display: flex; flex-direction: column; min-width: 0; height: 100%; overflow: hidden;
            border: 1px solid #F1DFE3; border-radius: 18px; background: #FFFFFF;
            box-shadow: 0 8px 25px rgba(117, 0, 15, .07);
            transition: transform .3s, box-shadow .3s;
            text-decoration: none;
            color: inherit;
            cursor: pointer;
        }

        .featured-card:hover { transform: translateY(-6px); box-shadow: 0 14px 35px rgba(117, 0, 15, .13); }
        .featured-poster { position: relative; display: block; width: 100%; aspect-ratio: 16 / 9; overflow: hidden; isolation: isolate; transform: translateZ(0); background: #FBD5DD; }
        .featured-poster img { position: absolute; inset: 0; display: block; width: 100%; height: 100%; object-fit: cover; transition: transform .4s ease; }
        .featured-card:hover .featured-poster img { transform: scale(1.045); }
        .featured-category {
            position: absolute; top: 12px; left: 12px; max-width: calc(100% - 24px);
            overflow: hidden; white-space: nowrap; text-overflow: ellipsis;
            padding: 7px 12px; border-radius: 999px;
            background: rgba(255, 245, 245, .96); color: #75000F;
            font-size: 11px; font-weight: 700; box-shadow: 0 3px 10px rgba(74, 5, 16, .08);
        }
        .featured-content { display: flex; flex-direction: column; flex: 1; padding: 22px; }
        .featured-info { flex: 1; min-width: 0; }
        .featured-event-title {
            display: -webkit-box; -webkit-box-orient: vertical; -webkit-line-clamp: 2; overflow: hidden;
            min-height: 48px; margin-bottom: 15px; color: #4A0510;
            font-size: 17px; font-weight: 800; line-height: 1.45;
        }
        .featured-card:hover .featured-event-title { color: #75000F; }
        .featured-meta {
            display: flex; align-items: center; gap: 8px; min-width: 0; margin-top: 8px;
            color: #9B2C4A; font-size: 12px; line-height: 1.6;
        }
        .featured-meta svg { width: 15px; height: 15px; flex-shrink: 0; }
        .featured-meta span { min-width: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .featured-bottom {
            display: flex; align-items: flex-end; justify-content: space-between; gap: 10px;
            margin-top: 20px; padding-top: 17px; border-top: 1px solid #F1DFE3;
        }
        .featured-price p { margin-bottom: 4px; color: #9B2C4A; font-size: 11px; }
        .featured-price strong { color: #75000F; font-size: 18px; font-weight: 800; }
        .featured-detail-button {
            display: inline-flex; align-items: center; justify-content: center; gap: 8px; flex-shrink: 0;
            padding: 11px 18px; border-radius: 999px; background: #75000F;
            color: #FFFFFF; font-size: 12px; font-weight: 700; transition: background .2s;
        }
        .featured-detail-button svg { width: 14px; height: 14px; }
        .featured-detail-button:hover { background: #52000A; }
        .featured-empty {
            grid-column: 1 / -1; padding: 45px 20px; border: 1px dashed #EBC7D0;
            border-radius: 18px; background: #FFFFFF; text-align: center;
        }
        .featured-empty svg { width: 40px; height: 40px; margin: 0 auto 15px; color: #9B2C4A; }
        .featured-empty h3 { color: #75000F; font-size: 16px; font-weight: 700; }
        .featured-empty p { margin-top: 8px; color: #9B2C4A; font-size: 12px; }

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
            transition: background .25s, color .25s, border-color .25s;
        }
        .fomo-plan-btn-free {
            background: #FFF5F5;
            border: 1px solid #EBC7D0;
            color: #75000F;
        }
        .fomo-plan-btn-pro {
            background: #FFF5F5;
            border: 1px solid #FFFFFF;
            color: #75000F;
            box-shadow: 0 6px 16px rgba(35, 0, 8, .22);
        }

        .fomo-plan-top { flex-wrap: wrap; }
        a.fomo-plan-btn { display: block; text-align: center; cursor: pointer; }
        a.fomo-plan-btn:hover { background: #75000F; color: #FFFFFF; }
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
        #footerFomo { background: #FFF5F5; font-family: 'Plus Jakarta Sans', sans-serif; }
        .footer-title { margin-bottom: 12px; color: #75000F; font-size: 14px; font-weight: 700; }
        .footer-links { display: flex; flex-direction: column; gap: 8px; }
        .footer-links a, .footer-links span { color: #9B2C4A; font-size: 12px; line-height: 1.7; transition: color .2s; }
        .footer-links a:hover { color: #75000F; text-decoration: underline; }

        #cara-kerja, #premiumMembership, #kegiatanPilihan { scroll-margin-top: 110px; }

        /* ================= TABLET ================= */
        .fomo-claim-success { padding-top: 12px; text-align: center; }
        .fomo-claim-success[hidden] { display: none; }
        .fomo-claim-success-icon { display: grid; place-items: center; width: 72px; height: 72px; margin: 0 auto 20px; border-radius: 50%; background: linear-gradient(135deg, #75000F, #D45378); color: #fff; box-shadow: 0 10px 24px #75000F30; animation: fomoClaimPop .45s cubic-bezier(.2,1.4,.4,1); }
        .fomo-claim-success .fomo-claim-modal-title { font-size: 22px; }
        .fomo-claim-success .fomo-claim-submit { margin-top: 26px; }
        @keyframes fomoClaimPop { from { opacity: 0; transform: scale(.5); } to { opacity: 1; transform: scale(1); } }
        @media (prefers-reduced-motion: reduce) { .fomo-claim-success-icon { animation: none; } }
        @media (max-width: 1023px) {
            /* cara kerja */
            .fomo-how-section { padding: 45px 0 55px; }
            .fomo-how-container { grid-template-columns: minmax(0, 1fr); gap: 22px; padding: 0 5%; }
            .fomo-how-intro { text-align: center; }
            .fomo-how-heading { font-size: 34px; }
            .how-desktop-break { display: none; }
            .fomo-how-description { max-width: 520px; margin: 15px auto 0; }
            .fomo-how-current, .fomo-how-controls { display: none; }
            .fomo-phone-frame { max-width: 215px; width: min(100%, 215px); margin: 0 auto; border-radius: 32px; padding: 8px; }
            .fomo-phone-screen { border-radius: 25px; clip-path: inset(0 round 25px); }
            .fomo-slide-caption p { display: block; }

            /* kegiatan pilihan */
            .featured-section { padding: 45px 0 60px; }
            .featured-container { padding: 0 5%; }
            .featured-grid { gap: 14px; }
            .featured-content { padding: 15px; }
            .featured-event-title { font-size: 14px; min-height: 42px; }
            .featured-price strong { font-size: 14px; }
            .featured-detail-button { padding: 9px 12px; font-size: 11px; }
            .featured-detail-button svg { display: none; }

        }

        /* ================= MOBILE ================= */
        @media (max-width: 767px) {
            /* kategori */
            #kategoriKegiatan { padding: 26px 16px 26px; }
            #kategoriKegiatan h2 { margin-bottom: 16px; font-size: 20px; text-align: center; }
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
            .category-grid::-webkit-scrollbar { display: none; }
            .category-card {
                flex: 0 0 185px;
                min-width: 185px;
                min-height: 245px;
                padding: 24px 16px 20px;
                border-radius: 12px;
                box-shadow: 0 10px 26px rgba(117, 0, 15, .12);
                scroll-snap-align: start;
            }
            .category-card:hover { transform: none; }
            .category-icon { width: 60px; height: 60px; margin-bottom: 18px; }
            .category-icon svg { width: 26px; height: 26px; }
            .category-card h3 { margin-bottom: 12px; font-size: 17px; line-height: 1.3; overflow-wrap: normal; }
            .category-card p { display: block; flex: 1; font-size: 12px; line-height: 1.65; }
            .category-line { display: block; width: 34px; height: 3px; margin-top: 20px; }

            /* cara kerja */
            .fomo-how-section { padding: 25px 0 40px; }
            .fomo-how-container { gap: 14px; padding: 0 16px; }
            .fomo-how-eyebrow { margin-bottom: 8px; font-size: 9px; letter-spacing: .15em; }
            .fomo-how-heading { font-size: 25px; line-height: 1.3; }
            .fomo-how-description { max-width: 330px; margin-top: 10px; font-size: 12px; line-height: 1.8; }
            .fomo-how-track { gap: 14px; padding: 16px 0 5px; -webkit-overflow-scrolling: touch; overscroll-behavior-x: contain; }
            .fomo-how-slide { flex: 0 0 72%; min-width: 0; box-sizing: border-box; }
            .fomo-how-track::after { flex: 0 0 calc(28% - 14px); }
            .fomo-phone-wrapper { padding: 8px 0 5px; width: 100%; }
            .fomo-phone-frame { max-width: 220px; width: min(100%, 220px); margin: 0 auto; border-radius: 32px; padding: 8px; }
            .fomo-phone-screen { border-radius: 25px; clip-path: inset(0 round 25px); }
            .fomo-slide-caption { padding-top: 10px; }
            .fomo-slide-number { margin-bottom: 5px; font-size: 11px; }
            .fomo-slide-caption p { max-width: 230px; margin: 6px auto 0; }
            .fomo-how-dots { margin-top: 15px; }

            /* kegiatan pilihan */
            .featured-section { padding: 30px 0 45px; }
            .featured-container { padding: 0 16px; }
            .featured-header { display: block; margin-bottom: 20px; }
            .featured-eyebrow { margin-bottom: 7px; font-size: 9px; }
            .featured-heading { font-size: 21px; line-height: 1.4; }
            .featured-description { margin-top: 7px; font-size: 11px; }
            .featured-view-desktop { display: none; }
            .featured-view-mobile { display: flex; width: 100%; margin-top: 22px; padding: 11px 16px; font-size: 11px; }
            .featured-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
            .featured-card { border-radius: 12px; box-shadow: 0 4px 14px rgba(117, 0, 15, .07); }
            .featured-card:hover, .featured-card:hover .featured-poster img { transform: none; }
            .featured-category { top: 6px; left: 6px; max-width: calc(100% - 12px); padding: 4px 7px; font-size: 8px; }
            .featured-content { padding: 10px; }
            .featured-event-title { min-height: 36px; margin-bottom: 10px; font-size: 12px; line-height: 1.5; }
            .featured-meta { gap: 5px; margin-top: 5px; font-size: 10px; }
            .featured-meta svg { width: 12px; height: 12px; }
            .featured-bottom { flex-wrap: wrap; gap: 6px; margin-top: 12px; padding-top: 10px; }
            .featured-price p { font-size: 9px; }
            .featured-price strong { font-size: 12px; }
            .featured-detail-button { padding: 8px 10px; border-radius: 7px; font-size: 10px; }

            /* footer */
            .footer-title { margin-bottom: 15px; font-size: 13px; }
            .footer-links { gap: 11px; }
            .footer-links a, .footer-links span { font-size: 11px; }
            #cara-kerja, #premiumMembership, #kegiatanPilihan { scroll-margin-top: 80px; }
        }

        /* ================= MOBILE KECIL ================= */
        @media (max-width: 360px) {
            .featured-container { padding: 0 12px; }
            .featured-grid { gap: 9px; }
            .featured-content { padding: 8px; }
            .featured-price strong { font-size: 11px; }
            .featured-detail-button { padding: 7px 9px; }
        }

        @media (prefers-reduced-motion: reduce) {
            .category-card, .banner-dot, .fomo-phone-frame, .how-dot, .featured-card,
            .featured-poster img, .featured-view-all, .fomo-plan-card { transition: none; }
            .fomo-how-track { scroll-behavior: auto; }
        }
        /* ================= EARLY ACCESS FOMO ================= */
        .fomo-claim-section { max-width: 1800px; margin: 0 auto; padding: 0 7.5% 25px; }
        .fomo-claim-banner { display: grid; grid-template-columns: minmax(0, 1.65fr) minmax(0, 1fr); position: relative; isolation: isolate; overflow: hidden; border: 1px solid #EBC7D0; border-radius: 28px; background: linear-gradient(115deg,#FFF5F5 0%,#FFDEE2 58%,#F3BCCA 100%); box-shadow: 0 12px 32px rgba(117,0,15,.09); }
        .fomo-claim-content { position: relative; z-index: 1; padding: clamp(26px,3vw,42px); padding-right: 10px; min-width: 0; }
        .fomo-claim-logo { display: block; height: 26px; width: auto; }
        .fomo-claim-tag { display: inline-block; margin-top: 14px; border: 1px solid #75000F; border-radius: 999px; padding: 6px 12px; background: #75000F; color: #FFFFFF; font-size: 10px; font-weight: 700; letter-spacing: .1em; }
        .fomo-claim-title { margin-top: 14px; font-size: clamp(24px,2.5vw,36px); line-height: 1.25; font-weight: 800; letter-spacing: -.035em; color: #75000F; }
        .fomo-claim-title span { display: block; margin-top: 6px; color: #9B2C4A; }
        .fomo-claim-desc { max-width: 590px; margin-top: 12px; color: #9B2C4A; font-size: 13px; line-height: 1.8; }
        .fomo-claim-actions { display: flex; flex-wrap: wrap; align-items: center; gap: 12px; margin-top: 22px; }
        .fomo-claim-button { display: inline-flex; align-items: center; justify-content: center; gap: 10px; min-height: 52px; padding: 6px 19px 6px 6px; border: 0; border-radius: 999px; background: #75000F; color: #FFFFFF; font-size: 13px; font-weight: 800; cursor: pointer; box-shadow: 0 5px 18px #75000F26; transition: transform .2s,background .2s; }
        .fomo-claim-button:hover { transform: translateY(-2px); background: #52000A; }
        .fomo-claim-arrow { display: grid; place-items: center; width: 39px; height: 39px; flex-shrink: 0; border-radius: 50%; color: #75000F; background: #FFF5F5; }
        .fomo-claim-arrow svg { width: 19px; height: 19px; }
        .fomo-claim-social { display: flex; align-items: center; gap: 10px; min-height: 52px; max-width: 100%; padding: 8px 13px; border: 1px solid #D9A0AD; border-radius: 999px; background: #ffffffa6; backdrop-filter: blur(12px); }
        .fomo-claim-avatars { display: flex; align-items: center; flex-shrink: 0; }
        .fomo-claim-avatar { display: grid; place-items: center; width: 32px; height: 32px; margin-left: -8px; border: 2px solid white; border-radius: 50%; background: #9B2C4A; color: white; font-size: 11px; font-weight: 800; }
        .fomo-claim-avatar:first-child { margin-left: 0; background: #BF5270; }
        .fomo-claim-avatar:nth-child(2) { background: #C98397; color: #4A0510; }
        .fomo-claim-avatar:last-child { background: #FFF5F5; color: #75000F; }
        .fomo-claim-avatar svg { width: 15px; height: 15px; }
        .fomo-claim-count { font-size: 12px; font-weight: 700; color: #75000F; line-height: 1.35; }
        .fomo-claim-count strong { font-size: 17px; font-weight: 800; }
        .fomo-claim-status { display: flex; align-items: center; gap: 5px; color: #9B2C4A; font-size: 10px; line-height: 1.4; margin-top: 2px; }
        .fomo-claim-dot { width: 6px; height: 6px; flex-shrink: 0; border-radius: 50%; background: #39845A; }
        .fomo-claim-demo { color: #9B2C4A; font-size: 9px; }
        .fomo-claim-visual { display: grid; place-items: center; position: relative; min-width: 0; min-height: 290px; overflow: hidden; }
        .fomo-claim-visual::before { content: ''; position: absolute; inset: -20% -15% -20% 4%; border-left: 2px solid #ffffff80; border-radius: 48% 0 0 48%; background: linear-gradient(145deg,#FFDEE2,#F3BCCA); }
        .fomo-claim-circle { position: absolute; width: min(76%,290px); aspect-ratio: 1; border: 1px solid #ffffffb3; border-radius: 50%; background: #fff5f570; }
        .fomo-claim-art { position: relative; width: min(88%,350px); height: auto; filter: drop-shadow(0 10px 12px #75000F14); }
        /* ================= CLAIM MODAL ================= */
        #fomoClaimModal { position: fixed; inset: 0; margin: auto; width: calc(100% - 32px); max-width: 500px; max-height: 90dvh; overflow-y: auto; padding: 0; border: 1px solid #F1DFE3; border-radius: 28px; background: white; color: #4A0510; box-shadow: 0 25px 70px #4A051038; }
        #fomoClaimModal:not([open]) { display: none; }
        #fomoClaimModal[open] { animation: fomoClaimIn .25s ease-out; }
        #fomoClaimModal::backdrop { background: rgba(45,15,23,.58); backdrop-filter: blur(7px); }
        @keyframes fomoClaimIn { from { opacity: 0; transform: translateY(12px) scale(.96); } to { opacity: 1; transform: none; } }
        .fomo-claim-modal-content { padding: 32px; position: relative; }
        .fomo-claim-close { display: grid; place-items: center; position: absolute; top: 16px; right: 16px; width: 36px; height: 36px; border: 0; border-radius: 50%; background: #FFF0F2; color: #75000F; cursor: pointer; }
        .fomo-claim-close:hover { background: #FFDEE2; }
        .fomo-claim-modal-icon { display: grid; place-items: center; width: 48px; height: 48px; border-radius: 15px; background: #FFDEE2; color: #75000F; margin-bottom: 16px; }
        .fomo-claim-modal-title { font-size: 24px; font-weight: 800; line-height: 1.35; color: #75000F; }
        .fomo-claim-modal-desc { margin-top: 10px; color: #9B2C4A; font-size: 13px; line-height: 1.8; }
        .fomo-claim-form { margin-top: 24px; }
        .fomo-claim-label { display: block; margin-bottom: 8px; font-size: 13px; font-weight: 700; }
        .fomo-claim-input-wrap { position: relative; }
        .fomo-claim-input-wrap svg { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #B77A8B; pointer-events: none; }
        .fomo-claim-input { width: 100%; min-height: 52px; padding: 12px 15px 12px 44px; border: 1px solid #EBC7D0; border-radius: 13px; background: white; color: #4A0510; font-size: 14px; outline: none; }
        .fomo-claim-input::placeholder { color: #B77A8B; }
        .fomo-claim-input:focus { border-color: #75000F; box-shadow: 0 0 0 4px #75000F12; }
        .fomo-claim-consent { display: flex; align-items: flex-start; gap: 12px; margin-top: 20px; padding: 14px; border: 1px solid #EBC7D0; border-radius: 14px; background: #FFF5F5; color: #9B2C4A; font-size: 12px; line-height: 1.8; cursor: pointer; }
        .fomo-claim-consent input { width: 17px; height: 17px; flex-shrink: 0; margin-top: 3px; accent-color: #75000F; }
        .fomo-claim-submit { display: flex; align-items: center; justify-content: center; gap: 8px; width: 100%; min-height: 50px; margin-top: 22px; border: 0; border-radius: 999px; padding: 12px 18px; color: white; background: linear-gradient(100deg,#75000F,#9B2C4A,#BF5270); font-size: 13px; font-weight: 800; cursor: pointer; }
        .fomo-claim-submit:hover { background: linear-gradient(100deg,#52000A,#75000F,#9B2C4A); }
        .fomo-claim-submit:disabled { opacity: .7; cursor: wait; }
        .fomo-claim-feedback { margin-top: 15px; padding: 12px; border: 1px solid #EBC7D0; border-radius: 10px; background: #FFF5F5; color: #75000F; font-size: 12px; line-height: 1.7; }
        .fomo-claim-feedback.is-success { border-color: #BBF7D0; background: #F0FDF4; color: #166534; }
        .fomo-claim-feedback.is-error { border-color: #FECACA; background: #FEF2F2; color: #B91C1C; }
        .fomo-claim-feedback[hidden] { display: none; }
        .fomo-claim-button:focus-visible, .fomo-claim-close:focus-visible, .fomo-claim-submit:focus-visible { outline: 3px solid #D98A9E; outline-offset: 3px; }
        @media (max-width: 1023px) { .fomo-claim-section { padding: 0 5% 20px; } .fomo-claim-visual { min-height: 270px; } }
        @media (max-width: 767px) {
            .fomo-claim-section { padding: 0 16px 14px; }
            .fomo-claim-banner { grid-template-columns: minmax(0, 1.48fr) minmax(0, .72fr); align-items: stretch; border-radius: 16px; }
            .fomo-claim-content { padding: 13px 6px 13px 13px; }
            .fomo-claim-logo { height: 15px; }
            .fomo-claim-title { margin-top: 6px; font-size: 13.5px; line-height: 1.25; }
            .fomo-claim-title span { margin-top: 2px; }
            .fomo-claim-desc { margin-top: 5px; font-size: 9.5px; line-height: 1.45; }
            .fomo-claim-actions { flex-direction: row; flex-wrap: wrap; align-items: center; gap: 6px; margin-top: 10px; }
            .fomo-claim-button { min-height: 32px; padding: 3px 11px 3px 4px; gap: 6px; font-size: 10px; }
            .fomo-claim-arrow { width: 24px; height: 24px; }
            .fomo-claim-arrow svg { width: 12px; height: 12px; }
            .fomo-claim-social { min-height: 32px; padding: 4px 8px; gap: 6px; }
            .fomo-claim-avatar { width: 20px; height: 20px; margin-left: -6px; font-size: 7.5px; border-width: 1.5px; }
            .fomo-claim-avatar svg { width: 10px; height: 10px; }
            .fomo-claim-count { font-size: 9px; }
            .fomo-claim-count strong { font-size: 11px; }
            .fomo-claim-status { font-size: 7.5px; margin-top: 1px; }
            .fomo-claim-dot { width: 5px; height: 5px; }
            .fomo-claim-visual { min-height: 126px; }
            .fomo-claim-visual::before { inset: -20% -15% -20% 8%; border-left: 1.5px solid #ffffff80; border-top: 0; border-radius: 48% 0 0 48%; }
            .fomo-claim-circle { width: 82%; max-width: 106px; }
            .fomo-claim-art { width: 92%; max-width: 120px; }
            .fomo-claim-modal-content { padding: 25px 21px; }
            .fomo-claim-modal-title { font-size: 21px; }
            .fomo-claim-input { font-size: 16px; }
        }
        @media (max-width: 360px) {
            .fomo-claim-content { padding: 11px 4px 11px 11px; }
            .fomo-claim-title { font-size: 12.5px; }
            .fomo-claim-avatar { width: 18px; height: 18px; }
            .fomo-claim-status { font-size: 7px; }
        }
        @media (prefers-reduced-motion: reduce) { #fomoClaimModal[open] { animation: none; } .fomo-claim-button { transition: none; } }

        /* ================= ANIMASI MOCKUP HP ================= */
        @media (prefers-reduced-motion: no-preference) {
            #cara-kerja .fomo-phone-wrapper {
                animation: fomoPhoneFloat 3.6s ease-in-out infinite;
            }
            #cara-kerja .fomo-how-slide:nth-child(2) .fomo-phone-wrapper { animation-delay: -.9s; }
            #cara-kerja .fomo-how-slide:nth-child(3) .fomo-phone-wrapper { animation-delay: -1.8s; }
            #cara-kerja .fomo-how-slide:nth-child(4) .fomo-phone-wrapper { animation-delay: -2.7s; }
            #cara-kerja .fomo-phone-screen::after {
                content: ''; position: absolute; inset: 0; z-index: 1;
                pointer-events: none;
                background: linear-gradient(115deg, transparent 35%, rgba(255,255,255,.18) 50%, transparent 65%);
                transform: translateX(-120%);
                animation: fomoPhoneShine 5s ease-in-out infinite;
            }
            #cara-kerja .fomo-how-slide:nth-child(2) .fomo-phone-screen::after { animation-delay: -1s; }
            #cara-kerja .fomo-how-slide:nth-child(3) .fomo-phone-screen::after { animation-delay: -2s; }
            #cara-kerja .fomo-how-slide:nth-child(4) .fomo-phone-screen::after { animation-delay: -3s; }
            #cara-kerja.how-motion-offscreen .fomo-phone-wrapper,
            #cara-kerja.how-motion-offscreen .fomo-phone-screen::after { animation-play-state: paused; }
            @keyframes fomoPhoneFloat { 0%,100% { transform: translateY(0); } 50% { transform: translateY(-12px); } }
            @keyframes fomoPhoneShine { 0%,55% { transform: translateX(-120%); } 85%,100% { transform: translateX(120%); } }
        }
        @media (hover: hover) and (prefers-reduced-motion: no-preference) {
            #cara-kerja .fomo-how-slide:hover .fomo-phone-frame { transform: translateY(-8px) scale(1.025); }
        }
    </style>
</head>

<body class="overflow-x-clip bg-[#FFF5F5] font-['Plus_Jakarta_Sans'] text-[#4A0510] antialiased">

    @include($login ? 'partials.navbar-peserta' : 'partials.navbar-guest')

    {{-- ================= BANNER CAROUSEL ================= --}}
    @include('partials.banner-fomo', ['topClass' => $login ? 'pt-24 md:pt-28' : 'pt-20 lg:pt-28', 'mobileCompact' => true])

    {{-- ================= KATEGORI KEGIATAN ================= --}}
    <section id="kategoriKegiatan" class="mx-auto max-w-[1800px] px-6 pb-20 pt-12 md:px-[7.5%] md:pt-16">

        <h2 class="mb-10 text-center text-2xl font-bold text-[#75000F] md:text-3xl">Kategori Kegiatan</h2>

        <div class="category-grid grid grid-cols-2 gap-5 sm:grid-cols-3 lg:grid-cols-5 lg:gap-7">
            @foreach ($categories as $category)
                <a href="{{ route('jelajah', ['kategori' => $category['slug']]) }}" class="category-card">
                    <div class="category-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                             stroke-linecap="round" stroke-linejoin="round">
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

    {{-- ================= BAGAIMANA FOMO BEKERJA ================= --}}
    <section id="cara-kerja" class="fomo-how-section" aria-labelledby="howHeading">
        <div class="fomo-how-container">

            <div class="fomo-how-intro">
                <h2 id="howHeading" class="fomo-how-heading">
                    Bagaimana<br class="how-desktop-break">
                    FOMO Bekerja?
                </h2>

                <p class="fomo-how-description">
                    Temukan pengalaman baru, perluas relasi,
                    dan terhubung dengan komunitas favoritmu
                    hanya dalam beberapa langkah mudah.
                </p>

                <div class="fomo-how-current" aria-live="polite">
                    <span id="howStepNumber" class="how-step-number">{{ $langkahFomo[0]['nomor'] }}</span>
                    <h3 id="howStepTitle">{{ $langkahFomo[0]['judul'] }}</h3>
                    <p id="howStepDescription">{{ $langkahFomo[0]['deskripsi'] }}</p>
                </div>

                <div class="fomo-how-controls">
                    @foreach ($panah as [$id, $label, $path])
                        <button type="button" id="{{ $id }}" class="how-arrow" aria-label="{{ $label }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $path }}"/>
                            </svg>
                        </button>
                    @endforeach

                    <span class="how-counter">
                        <span id="howCounter">01</span>
                        / {{ str_pad(count($langkahFomo), 2, '0', STR_PAD_LEFT) }}
                    </span>
                </div>

            </div>

            <div class="fomo-how-gallery">

                <div id="howTrack" class="fomo-how-track" tabindex="0" aria-label="Tahapan menggunakan FOMO">
                    @foreach ($langkahFomo as $langkah)
                        <article class="fomo-how-slide {{ $loop->first ? 'is-active' : '' }}">

                            <div class="fomo-phone-wrapper">
                                <div class="fomo-phone-frame">
                                    <div class="fomo-phone-screen">
                                        <span class="fomo-phone-island" aria-hidden="true"></span>
                                        <img src="{{ asset('images/mobile/' . $langkah['gambar']) }}"
                                             alt="Tampilan mobile {{ $langkah['judul'] }}"
                                             class="fomo-phone-image"
                                             loading="lazy" draggable="false">
                                    </div>
                                </div>
                            </div>

                            <div class="fomo-slide-caption">
                                <span class="fomo-slide-number">{{ $langkah['nomor'] }}</span>
                                <h3>{{ $langkah['judul'] }}</h3>
                                <p>{{ $langkah['deskripsi'] }}</p>
                            </div>

                        </article>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- ================= KEGIATAN PILIHAN MINGGU INI ================= --}}
    <section id="kegiatanPilihan" class="featured-section">
        <div class="featured-container">
            <div class="featured-header">
                <div>
                    <h2 class="featured-heading">Rekomendasi Minggu Ini</h2>
                    <p class="featured-description">
                        Temukan kegiatan menarik dan ciptakan pengalaman baru bersama FOMO.
                    </p>
                </div>

                <a href="{{ route('jelajah') }}" class="featured-view-all featured-view-desktop">
                    Lihat Semua Event {!! $featuredIcon('arrow') !!}
                </a>
            </div>

            <div class="featured-grid">

                @forelse ($featuredEvents as $event)

                    @php
                        $kategoriEvent = $event->categories->first()->name ?? 'Umum';
                        $hargaEvent = $event->ticket_type === 'gratis'
                            ? 'Gratis'
                            : 'Rp ' . number_format($event->price, 0, ',', '.');
                        $detailUrl = route('event.detail', ['slug' => $event->share_slug]);
                        $gambarAcara = $event->gambar_url;
                    @endphp

                    <a href="{{ $detailUrl }}" class="featured-card">
                        <div class="featured-poster">
                            <img src="{{ $gambarAcara ?: asset('images/logo-fomo.png') }}"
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
                            <span class="featured-category z-20">{{ $kategoriEvent }}</span>
                            </div>

                        <div class="featured-content">

                            <div class="featured-info">

                                <h3 class="featured-event-title">
                                   {{ $event->title }}
                                </h3>

                                <p class="featured-meta">
                                    {!! $featuredIcon('calendar') !!}
                                    <span>
                                        {{ $event->start_at
                                            ? \Carbon\Carbon::parse($event->start_at)->translatedFormat('d M Y')
                                            : 'Tanggal belum tersedia' }}
                                    </span>
                                </p>

                                <p class="featured-meta">
                                    {!! $featuredIcon('pin') !!}
                                    <span>{{ $event->location_detail ?? 'Lokasi belum tersedia' }}</span>
                                </p>

                            </div>

                            <div class="featured-bottom">
                                <div class="featured-price">
                                    <p>Biaya Tiket</p>
                                    <strong>{{ $hargaEvent }}</strong>
                                </div>
                        </div>
                    </div>
                    </a>

                @empty

                    <div class="featured-empty">
                        {!! $featuredIcon('calendar') !!}
                        <h3>Belum Ada Kegiatan Pilihan</h3>
                        <p>Nantikan berbagai kegiatan menarik lainnya hanya di FOMO.</p>
                    </div>

                @endforelse

            </div>

            <a href="{{ route('jelajah') }}" class="featured-view-all featured-view-mobile">
                Lihat Semua Event {!! $featuredIcon('arrow') !!}
            </a>

        </div>
    </section>

    {{-- ================= EARLY ACCESS FOMO ================= --}}
    @unless ($login)
        @php
            $jumlahClaim = (int) ($claimCount ?? 0);
            $avatarsClaim = collect($claimAvatars ?? [])->take(3)->values();
        @endphp
        <section id="claimFomo" class="fomo-claim-section" aria-labelledby="fomoClaimHeading">
            <div class="fomo-claim-banner">
                <div class="fomo-claim-content">
                    <img src="{{ asset('images/logo-fomo.png') }}" alt="FOMO" class="fomo-claim-logo">
                    <h2 id="fomoClaimHeading" class="fomo-claim-title">Jadi yang pertama,<span>gabung bersama FOMO!</span></h2>
                    <p class="fomo-claim-desc">Dapatkan akses awal dan jadilah bagian dari perjalanan FOMO. Temukan kegiatan seru, komunitas, dan pengalaman baru.</p>
                    <div class="fomo-claim-actions">
                        <button type="button" id="fomoOpenClaim" class="fomo-claim-button" aria-haspopup="dialog" aria-controls="fomoClaimModal">
                            <span class="fomo-claim-arrow">{!! $featuredIcon('arrow') !!}</span> Gabung Sekarang
                        </button>
                        <div class="fomo-claim-social">
                            <div id="fomoClaimAvatars" class="fomo-claim-avatars" aria-hidden="true">
                                @foreach ($avatarsClaim as $inisial)
                                    <span class="fomo-claim-avatar">{{ $inisial }}</span>
                                @endforeach
                                <span class="fomo-claim-avatar" data-claim-icon><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="9" cy="7" r="3"/><path d="M3 21v-3a6 6 0 0 1 12 0v3M16 4a3 3 0 0 1 0 6M17 13a5 5 0 0 1 4 5v3"/></svg></span>
                            </div>
                            <div>
                                <p class="fomo-claim-count"><strong id="fomoClaimCount">{{ number_format($jumlahClaim, 0, ',', '.') }}</strong> Orang Bergabung</p>
                                <p class="fomo-claim-status"><span class="fomo-claim-dot"></span> Sudah mengikuti pre-launch</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="fomo-claim-visual" aria-hidden="true">
                    <div class="fomo-claim-circle"></div>
                    <svg class="fomo-claim-art" viewBox="0 0 340 270" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="claimTicketGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop stop-color="#75000F"/><stop offset="1" stop-color="#9B2C4A"/>
                            </linearGradient>
                        </defs>
                        <ellipse cx="170" cy="236" rx="102" ry="10" fill="#75000F" opacity=".09"/>
                        <g transform="rotate(-10 170 135)">
                            <path d="M72 58H268Q280 58 280 70V119A16 16 0 0 0 280 151V200Q280 212 268 212H72Q60 212 60 200V151A16 16 0 0 0 60 119V70Q60 58 72 58Z" fill="url(#claimTicketGradient)" stroke="#FFFFFF" stroke-width="4" stroke-linejoin="round"/>
                            <text x="170" y="88" text-anchor="middle" fill="#FFDEE2" font-size="13" font-weight="800" letter-spacing="2">FOMO</text>
                            <text x="170" y="111" text-anchor="middle" fill="#FFDEE2" font-size="11" font-weight="700" letter-spacing="1.5">PRE-LAUNCH</text>
                            <text x="170" y="160" text-anchor="middle" fill="#FFFFFF" font-size="24" font-weight="800">EARLY ACCESS</text>
                            <path d="M81 177H259" stroke="#FFDEE2" stroke-width="1.5" stroke-dasharray="5 5"/>
                            <text x="170" y="196" text-anchor="middle" fill="#FFDEE2" font-size="10" font-weight="700" letter-spacing="1.4">YOUR FIRST EXPERIENCE</text>
                        </g>
                    </svg>
                </div>
            </div>
        </section>
    @endunless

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

                @if ($login)
                    <button type="button" disabled class="fomo-plan-btn fomo-plan-btn-free">Paket Gratis</button>
                @else
                    <a href="{{ route('register.form', ['role' => 'peserta']) }}" class="fomo-plan-btn fomo-plan-btn-free">Daftar Gratis</a>
                @endif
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

                <a href="{{ $login ? route('akun') : route('login') }}" class="fomo-plan-btn fomo-plan-btn-pro">
                    Upgrade ke FOMO Pro
                </a>
            </div>
        </div>
    </section>

    {{-- ================= FOOTER ================= --}}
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
                        @foreach ($socials as $name => $path)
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
                        <li><a href="{{ $login ? route('tiket.saya') : route('login') }}">Tiket Saya</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="footer-title">Informasi</h3>
                    <ul class="footer-links">
                        <li><a href="#cara-kerja">Cara Kerja FOMO</a></li>
                        <li><a href="#premiumMembership">Premium Membership</a></li>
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

    {{-- ================= JAVASCRIPT ================= --}}
    <script>
        (() => {

            const reduced = matchMedia('(prefers-reduced-motion: reduce)');
            const $ = id => document.getElementById(id);

            /* ================= CAROUSEL MOCKUP ================= */
            (() => {

                const track = $('howTrack');
                if (!track) return;

                const slides = [...track.querySelectorAll('.fomo-how-slide')];
                const dots = [...document.querySelectorAll('[data-how-slide]')];
                const prev = $('howPrev');
                const next = $('howNext');

                let currentIndex = 0;
                let scrollTimer;

                const clamp = i => Math.max(0, Math.min(i, slides.length - 1));
                const position = i => slides[i].offsetLeft - slides[0].offsetLeft;

                function updateSlide(index) {

                    currentIndex = clamp(index);

                    const slide = slides[currentIndex];
                    const text = selector => slide.querySelector(selector).textContent.trim();

                    slides.forEach((s, i) => s.classList.toggle('is-active', i === currentIndex));

                    dots.forEach((dot, i) => {
                        const active = i === currentIndex;
                        dot.classList.toggle('is-active', active);
                        dot.setAttribute('aria-current', String(active));
                    });

                    $('howStepNumber').textContent = text('.fomo-slide-number');
                    $('howStepTitle').textContent = text('h3');
                    $('howStepDescription').textContent = text('p');
                    $('howCounter').textContent = text('.fomo-slide-number');

                    prev.disabled = currentIndex === 0;
                    next.disabled = currentIndex === slides.length - 1;
                }

                function goToSlide(index) {

                    const target = clamp(index);

                    track.scrollTo({
                        left: position(target),
                        behavior: reduced.matches ? 'instant' : 'smooth',
                    });

                    updateSlide(target);
                }

                [[prev, -1], [next, 1]].forEach(([button, step]) =>
                    button.addEventListener('click', () => goToSlide(currentIndex + step))
                );

                dots.forEach(dot =>
                    dot.addEventListener('click', () => goToSlide(Number(dot.dataset.howSlide)))
                );

                track.addEventListener('keydown', e => {
                    const step = { ArrowRight: 1, ArrowLeft: -1 }[e.key];
                    if (!step) return;

                    e.preventDefault();
                    goToSlide(currentIndex + step);
                });

                track.addEventListener('scroll', () => {
                    clearTimeout(scrollTimer);

                    scrollTimer = setTimeout(() => {
                        const distance = i => Math.abs(position(i) - track.scrollLeft);

                        updateSlide(slides.reduce((best, _, i) => distance(i) < distance(best) ? i : best, 0));
                    }, 100);
                }, { passive: true });

                window.addEventListener('resize', () =>
                    track.scrollTo({ left: position(currentIndex), behavior: 'instant' })
                );

                updateSlide(0);

            })();

        })();
    </script>

    {{-- ================= EARLY ACCESS FOMO MODAL ================= --}}
    @unless ($login)
        <dialog id="fomoClaimModal" aria-labelledby="fomoClaimModalTitle" aria-describedby="fomoClaimModalDesc">
            <div class="fomo-claim-modal-content">
                <button type="button" id="fomoCloseClaim" class="fomo-claim-close" aria-label="Tutup popup"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18"/></svg></button>

                {{-- TAMPILAN FORM --}}
                <div id="fomoClaimFormView">
                    <div class="fomo-claim-modal-icon" aria-hidden="true"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"><path d="M3 6h18v4a2 2 0 0 0 0 4v4H3v-4a2 2 0 0 0 0-4zM15 6v3m0 3v1m0 3v2"/></svg></div>
                    <h2 id="fomoClaimModalTitle" class="fomo-claim-modal-title">Gabung Lebih Awal dengan FOMO</h2>
                    <p id="fomoClaimModalDesc" class="fomo-claim-modal-desc">Daftarkan email aktifmu untuk mendapatkan informasi peluncuran dan kesempatan mengakses FOMO lebih awal.</p>
                    <form id="fomoClaimForm" class="fomo-claim-form" method="POST" action="{{ route('early-access.store') }}">
                        @csrf
                        <label for="fomoClaimEmail" class="fomo-claim-label">Alamat Email</label>
                        <div class="fomo-claim-input-wrap">
                            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 6l9 7 9-7"/></svg>
                            <input type="email" id="fomoClaimEmail" name="email" class="fomo-claim-input" placeholder="nama@email.com" autocomplete="email" maxlength="254" required>
                        </div>
                        <label class="fomo-claim-consent"><input type="checkbox" id="fomoClaimConsent" name="marketing_consent" value="1"><span>Saya bersedia menerima informasi peluncuran, kabar terbaru, dan penawaran dari FOMO.</span></label>
                        <p id="fomoClaimFeedback" class="fomo-claim-feedback" role="status" aria-live="polite" hidden></p>
                        <button type="submit" id="fomoClaimSubmit" class="fomo-claim-submit">Gabung Sekarang <span class="[&>svg]:h-4 [&>svg]:w-4">{!! $featuredIcon('arrow') !!}</span></button>
                    </form>
                </div>

                {{-- TAMPILAN BERHASIL --}}
                <div id="fomoClaimSuccess" class="fomo-claim-success" role="status" aria-live="polite" hidden>
                    <div class="fomo-claim-success-icon" aria-hidden="true">
                        <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>
                    </div>
                    <h2 class="fomo-claim-modal-title">Terima kasih telah bergabung!</h2>
                    <p id="fomoClaimSuccessMsg" class="fomo-claim-modal-desc">Kamu berhasil terdaftar di Early Access FOMO. Kami akan mengabarimu lewat email saat FOMO siap diluncurkan.</p>
                    <button type="button" id="fomoClaimDone" class="fomo-claim-submit">Tutup</button>
                </div>
            </div>
        </dialog>

        <script>
            (() => {
                const modal = document.getElementById('fomoClaimModal');
                const open = document.getElementById('fomoOpenClaim');
                const close = document.getElementById('fomoCloseClaim');
                const form = document.getElementById('fomoClaimForm');
                const email = document.getElementById('fomoClaimEmail');
                const consent = document.getElementById('fomoClaimConsent');
                const submitBtn = document.getElementById('fomoClaimSubmit');
                const feedback = document.getElementById('fomoClaimFeedback');
                const countEl = document.getElementById('fomoClaimCount');
                const avatarsEl = document.getElementById('fomoClaimAvatars');
                const formView = document.getElementById('fomoClaimFormView');
                const successView = document.getElementById('fomoClaimSuccess');
                const successMsg = document.getElementById('fomoClaimSuccessMsg');
                const doneBtn = document.getElementById('fomoClaimDone');
                if (!modal || !open || !close || !form || !email || !feedback || !submitBtn || !formView || !successView || !doneBtn) return;
                const defaultSubmitHtml = submitBtn.innerHTML;
                let previousOverflow = '';

                function setFeedback(text, type) {
                    feedback.textContent = text;
                    feedback.classList.remove('is-success', 'is-error');
                    if (type) feedback.classList.add(type === 'ok' ? 'is-success' : 'is-error');
                    feedback.hidden = false;
                }

                function showSuccess(message) {
                    if (message && successMsg) successMsg.textContent = message;
                    formView.hidden = true;
                    successView.hidden = false;
                    doneBtn.focus({ preventScroll: true });
                }

                function showForm() {
                    successView.hidden = true;
                    formView.hidden = false;
                }

                function updateSocialBanner(count, avatars) {
                    if (countEl && typeof count === 'number') {
                        countEl.textContent = count.toLocaleString('id-ID');
                    }
                    if (avatarsEl && Array.isArray(avatars)) {
                        const iconSpan = avatarsEl.querySelector('[data-claim-icon]');
                        avatarsEl.querySelectorAll('.fomo-claim-avatar:not([data-claim-icon])').forEach(el => el.remove());
                        avatars.slice(0, 3).forEach(initial => {
                            const span = document.createElement('span');
                            span.className = 'fomo-claim-avatar';
                            span.textContent = initial;
                            if (iconSpan) avatarsEl.insertBefore(span, iconSpan);
                            else avatarsEl.appendChild(span);
                        });
                    }
                }

                open.addEventListener('click', () => {
                    if (modal.open) return;
                    previousOverflow = document.body.style.overflow;
                    feedback.hidden = true;
                    showForm();
                    modal.showModal();
                    document.body.style.overflow = 'hidden';
                    email.focus({ preventScroll: true });
                });
                close.addEventListener('click', () => modal.close());
                doneBtn.addEventListener('click', () => modal.close());
                modal.addEventListener('close', () => {
                    document.body.style.overflow = previousOverflow;
                    open.focus({ preventScroll: true });
                });
                modal.addEventListener('click', event => {
                    if (event.target !== modal) return;
                    const r = modal.getBoundingClientRect();
                    if (event.clientX < r.left || event.clientX > r.right || event.clientY < r.top || event.clientY > r.bottom) modal.close();
                });

                form.addEventListener('submit', async event => {
                    event.preventDefault();
                    email.value = email.value.trim();
                    if (!form.reportValidity()) return;

                    const token = form.querySelector('input[name="_token"]')?.value || '';
                    submitBtn.disabled = true;
                    submitBtn.textContent = 'Menyimpan...';

                    try {
                        const res = await fetch(form.action, {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': token,
                            },
                            body: JSON.stringify({
                                email: email.value,
                                marketing_consent: consent && consent.checked ? 1 : 0,
                            }),
                        });

                        const data = await res.json().catch(() => ({}));

                        if (res.ok && data.success) {
                            showSuccess(data.message || 'Kamu berhasil terdaftar di Early Access FOMO. Kami akan mengabarimu lewat email saat FOMO siap diluncurkan.');                            updateSocialBanner(data.count, data.avatars);
                            if (!data.already_registered) {
                                email.value = '';
                                if (consent) consent.checked = false;
                            }
                        } else {
                            const errMsg = data?.errors?.email?.[0] || data?.message || 'Gagal mendaftar. Silakan periksa kembali emailmu.';
                            setFeedback(errMsg, 'err');
                        }
                    } catch (err) {
                        setFeedback('Terjadi gangguan koneksi. Silakan coba beberapa saat lagi.', 'err');
                    } finally {
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = defaultSubmitHtml;
                    }
                });
                email.addEventListener('input', () => { feedback.hidden = true; });
            })();
        </script>
    @endunless


    {{-- ================= ANIMASI MOCKUP HP ================= --}}
    <script>
        (() => {
            const section = document.getElementById('cara-kerja');
            if (!section || !('IntersectionObserver' in window)) return;
            const observer = new IntersectionObserver(([entry]) => {
                section.classList.toggle('how-motion-offscreen', !entry.isIntersecting);
            });
            observer.observe(section);
        })();
    </script>
</body>
</html>
