@php
    // 1. Ambil semua event milik penyelenggara ini
    $eventQuery = \App\Models\Event::where('organizer_id', auth()->id());

    // 2. Hitung Statistik
    $totalEventAktif = (clone $eventQuery)->where('status', 'published')->count();

    // Hitung total peserta terdaftar di semua event penyelenggara ini
    $eventIds = (clone $eventQuery)->pluck('id');
    $totalPeserta = \App\Models\Registration::whereIn('event_id', $eventIds)
        ->whereIn('status', ['terdaftar', 'hadir', 'menunggu_pembayaran'])
        ->count();
    $totalHadir = \App\Models\Registration::whereIn('event_id', $eventIds)
        ->where('status', 'hadir')
        ->count();
    $totalHariIni = (clone $eventQuery)->whereDate('start_at', \Carbon\Carbon::today())->count();
    
    // Pendapatan bruto pembayaran berhasil; query baca saja.
    // Skema mengacu pada migration payments di arsip project FOMO.
    $incomeAvailable = \Illuminate\Support\Facades\Schema::hasTable('payments')
        && \Illuminate\Support\Facades\Schema::hasColumns('payments', ['registration_id', 'amount', 'status', 'paid_at']);
    $totalPendapatan = null;
    $incomeDaily = collect();
    $incomeNow = \Carbon\Carbon::now();
    if ($incomeAvailable) {
        $incomeQuery = \Illuminate\Support\Facades\DB::table('payments')
            ->join('registrations', 'registrations.id', '=', 'payments.registration_id')
            ->whereIn('registrations.event_id', $eventIds)
            ->where('payments.status', 'paid')
            ->whereNotNull('payments.paid_at')
            ->where('payments.paid_at', '<=', $incomeNow);
        $totalPendapatan = (clone $incomeQuery)->sum('payments.amount');
        $incomeDaily = (clone $incomeQuery)
            ->selectRaw('DATE(payments.paid_at) AS payment_day, SUM(payments.amount) AS total')
            ->groupByRaw('DATE(payments.paid_at)')->get();
    }
    // Riwayat harian untuk filter kalender; hanya pembayaran berhasil.
    $incomeHistory = $incomeDaily->mapWithKeys(fn ($row) => [
        (string) $row->payment_day => (float) $row->total,
    ])->all();
    $incomeToday = $incomeNow->toDateString();
    $incomeYear = (int) $incomeNow->year;
    $incomeMonth = (int) $incomeNow->month;
    $incomeFirstYear = $incomeDaily->isEmpty() ? $incomeYear
        : min($incomeYear, (int) substr((string) $incomeDaily->min('payment_day'), 0, 4));
    $incomeYears = range($incomeYear, $incomeFirstYear);
    $incomeMonthTotal = $incomeDaily->filter(fn ($row) =>
        substr((string) $row->payment_day, 0, 7) === $incomeNow->format('Y-m'))->sum('total');

    $stats = [
        'aktif'      => $totalEventAktif,
        'peserta'    => $totalPeserta,
        'pendapatan' => $totalPendapatan,
        'hari_ini'   => $totalHariIni,
        'baru'       => 0,
        'hadir'      => $totalHadir,
    ];

    // 3. Ambil Event Hari Ini (Opsional)
    $eventHariIni = (clone $eventQuery)->whereDate('start_at', \Carbon\Carbon::today())->first();
    $terisiHariIni = $eventHariIni
        ? \App\Models\Registration::where('event_id', $eventHariIni->id)
            ->whereIn('status', ['terdaftar', 'hadir', 'menunggu_pembayaran'])
            ->count()
        : 0;
    $checkinHariIni = $eventHariIni
        ? \App\Models\Registration::where('event_id', $eventHariIni->id)
            ->where('status', 'hadir')
            ->count()
        : 0;
    $todayEvent = $eventHariIni ? [
        'slug'     => $eventHariIni->share_slug,
        'title'    => $eventHariIni->title,
        'date'     => $eventHariIni->start_at->translatedFormat('l, d F Y') . ' • ' . $eventHariIni->start_at->format('H:i') . ' WIB',
        'location' => $eventHariIni->location_detail,
        'badge'    => 'Lokasi',
        'image'    => $eventHariIni->gambar_url ?: asset('images/logo-fomo.png'),
        'terisi'   => $terisiHariIni,
        'kuota'    => $eventHariIni->quota,
        'checkin'  => $checkinHariIni,
    ] : null; // Kalau nggak ada event hari ini, set null

    // 4. Ambil 2 Event Terbaru untuk "Kegiatan Kamu"
    $events = (clone $eventQuery)->orderBy('created_at', 'desc')->take(2)->get()->map(function ($e) {
        $pendaftar = \App\Models\Registration::with('user')
            ->where('event_id', $e->id)
            ->whereIn('status', ['terdaftar', 'hadir'])
            ->get();

        $avatarList = $pendaftar->take(3)->map(function ($reg) {
            $nama = $reg->user->name ?? 'P';
            $kata = explode(' ', trim($nama));
            return strtoupper(substr($kata[0], 0, 1) . (isset($kata[1]) ? substr($kata[1], 0, 1) : ''));
        })->toArray();

        $lainnya = max(0, $pendaftar->count() - 3);

        return [
            'status'   => ucfirst($e->status ?? 'draft'),
            'date'     => $e->start_at->translatedFormat('l, d M Y'),
            'title'    => $e->title,
            'terisi'   => $pendaftar->count(),
            'kuota'    => $e->quota,
            'image'    => $e->gambar_url ?: asset('images/logo-fomo.png'),
            'avatars'  => $avatarList,
            'lainnya'  => $lainnya,
        ];
    })->toArray();

    // 5. Alat Host
    $tools = [
        ['ikon' => 'baru',     'title' => 'Buat Kegiatan Baru',               'desc' => 'Siapkan informasi acara, jadwal, batas daftar, dan kuota kegiatanmu.', 'cta' => 'Mulai Buat Kegiatan',   'href' => route('penyelenggara.kegiatan-baru')],
        ['ikon' => 'kalender', 'title' => 'Kegiatan Saya',                    'desc' => 'Pantau status acara aktif atau selesai, edit detail, dan atur tautan.', 'cta' => 'Buka Kegiatan Saya',    'href' => route('penyelenggara.kegiatan')],
        ['ikon' => 'peserta',  'title' => 'Kelola Peserta & Rekap Presensi',  'desc' => 'Cek daftar peserta, catat presensi cepat, lihat rekap, dan ekspor CSV.', 'cta' => 'Buka Kelola Peserta',   'href' => route('penyelenggara.peserta')],
    ];

    $persen = fn ($a, $b) => $b > 0 ? round($a / $b * 100) : 0;
    $barWidth = fn ($a, $b) => max(0, min(100, $persen($a, $b)));
    $namaHost = auth()->user()->name ?? 'Penyelenggara';
    $fallback = asset('images/logo-fomo.png');
    $maskotTiki = asset('images/tiki.png');

    $ic = [
        'kalender' => 'M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z',
        'peserta'  => 'M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2M9 11a4 4 0 100-8 4 4 0 000 8zM23 21v-2a4 4 0 00-3-3.9M16 3.1a4 4 0 010 7.8',
        'dompet'   => 'M3 7a2 2 0 012-2h13a2 2 0 012 2v2M3 7v10a2 2 0 002 2h14a2 2 0 002-2v-2m0-6h-4a2 2 0 100 4h4V9z',
        'pin'      => 'M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z',
        'tiket'    => 'M4 5h16v4a3 3 0 000 6v4H4v-4a3 3 0 000-6V5z',
        'baru'     => 'M12 3v4M12 17v4M3 12h4M17 12h4M12 8l1.5 3.5L17 13l-3.5 1.5L12 18l-1.5-3.5L7 13l3.5-1.5L12 8z',
        'qr'       => 'M3 3h7v7H3V3zm11 0h7v7h-7V3zM3 14h7v7H3v-7zm11 3h3m1 0h3m-7 4h3m1-4v4',
        'cek'      => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
    ];

    $ikon = fn ($nama, $kelas = 'h-4 w-4', $tebal = '1.8') => isset($ic[$nama])
        ? '<svg class="' . $kelas . '" fill="none" stroke="currentColor" stroke-width="' . $tebal . '" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="' . $ic[$nama] . '"/></svg>'
        : '';

    $freeFeatures = [
        'Membuat dan mengelola event',
        'Mengatur kuota peserta',
        'Melihat daftar peserta',
        'Check-in peserta',
        'Dashboard statistik dasar',
        'Mengedit informasi event',
    ];

    $proFeatures = [
        'Semua fitur Free',
        'Promosi event dengan label Featured',
        'Statistik pengunjung dan pendaftaran lebih lengkap',
        'Ekspor data peserta ke Excel/CSV',
        'Laporan performa event (PDF/Excel)',
        'Analisis sumber pendaftaran',
        'Prioritas tampilan event di hasil pencarian',
    ];

    $footerSocials = [
        'Instagram' => 'M7 3h10a4 4 0 014 4v10a4 4 0 01-4 4H7a4 4 0 01-4-4V7a4 4 0 014-4zM16 12a4 4 0 11-8 0 4 4 0 018 0zM17.5 6.5h.01',
        'TikTok'    => 'M14 3v13a4 4 0 11-4-4M14 3c0 4 3 6 7 6',
        'Email'     => 'M3 5h18v14H3zM3 6l9 7 9-7',
    ];
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FOMO - Dasbor Event Saya (Host)</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* ================= ANIMASI & INTERAKSI ================= */
        @keyframes fadeUp    { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes fadeIn    { from { opacity: 0; } to { opacity: 1; } }
        @keyframes popIn     { from { opacity: 0; transform: scale(.96); } to { opacity: 1; transform: scale(1); } }
        @keyframes slideDown { from { opacity: 0; transform: translateY(-6px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes fomoFloat { 0%, 100% { transform: translateY(2px); } 50% { transform: translateY(-5px); } }
        @keyframes fomoCheck { from { stroke-dashoffset: 24; } to { stroke-dashoffset: 0; } }

        .anim-fade-up    { animation: fadeUp .45s cubic-bezier(.22, 1, .36, 1) both; }
        .anim-fade-in    { animation: fadeIn .28s ease both; }
        .anim-pop-in     { animation: popIn .24s cubic-bezier(.22, 1, .36, 1) both; }
        .anim-slide-down { animation: slideDown .18s cubic-bezier(.22, 1, .36, 1) both; }

        .stagger-1 { animation-delay: .04s; }
        .stagger-2 { animation-delay: .09s; }
        .stagger-3 { animation-delay: .14s; }
        .stagger-4 { animation-delay: .19s; }
        .stagger-5 { animation-delay: .24s; }

        .btn-press { transition: transform .14s ease, background-color .2s ease, box-shadow .2s ease; }
        .btn-press:active { transform: scale(.97); }
        .progress-fill { transition: width .75s cubic-bezier(.22, 1, .36, 1); }

        @media (prefers-reduced-motion: reduce) {
            .anim-fade-up, .anim-fade-in, .anim-pop-in, .anim-slide-down,
            .btn-press, .progress-fill, .fomo-mascot, .fomo-verified-check,
            .modern-stat, .modern-event-card, .modern-tool-card, .fomo-plan-card {
                animation: none !important;
                transition: none !important;
            }
        }

        /* ================= HERO BANNER PROFIL PENYELENGGARA ================= */
        .fomo-profile-banner {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            display: grid;
            grid-template-columns: clamp(200px, 28%, 350px) minmax(0, 1fr);
            align-items: center;
            gap: 30px;
            min-height: 232px;
            padding: 14px 40px 14px 20px;
            border: 1px solid #EBC7D0;
            border-radius: 24px;
            color: #FFFFFF;
            background: linear-gradient(115deg, #52000A 0%, #75000F 56%, #9B2C4A 100%);
            box-shadow: 0 14px 34px rgba(117, 0, 15, .15);
            font-family: 'Manrope', 'Plus Jakarta Sans', sans-serif;
        }
        .fomo-profile-banner::before {
            content: "";
            position: absolute;
            z-index: -1;
            inset: -80% 65% -80% -20%;
            border-radius: 50%;
            background: #BF5270;
            opacity: .18;
            pointer-events: none;
        }
        .fomo-profile-wave {
            position: absolute;
            z-index: -1;
            bottom: 0;
            right: 0;
            width: 65%;
            height: 100%;
            pointer-events: none;
        }
        .fomo-mascot-stage {
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 0;
        }
        .fomo-mascot {
            display: block;
            width: 100%;
            height: 204px;
            object-fit: contain;
            animation: fomoFloat 3.5s ease-in-out infinite;
            filter: drop-shadow(0 8px 12px rgba(40, 0, 8, .22));
        }
        .fomo-profile-info { min-width: 0; padding: 12px 0; }
        .fomo-profile-info .fomo-greeting {
            font-size: clamp(13px, 1.3vw, 17px);
            font-weight: 500;
            letter-spacing: .015em;
            color: #FFDEE2;
        }
        .fomo-profile-info h1 {
            font-family: 'Manrope', 'Plus Jakarta Sans', sans-serif;
            font-size: clamp(28px, 3.5vw, 44px);
            font-weight: 800;
            line-height: 1.14;
            letter-spacing: -.03em;
            overflow-wrap: anywhere;
            margin: 6px 0 8px;
            color: #FFFFFF;
        }
        .fomo-profile-info .fomo-email {
            font-size: clamp(12px, 1.15vw, 15px);
            font-weight: 400;
            color: #FFDEE2;
            overflow-wrap: anywhere;
        }
        .fomo-verified {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            margin-top: 14px;
            padding: 7px 14px;
            border-radius: 999px;
            background: #FFF5F5;
            color: #75000F;
            font-size: 12px;
            font-weight: 700;
            box-shadow: 0 2px 8px rgba(40, 0, 8, .12);
        }
        .fomo-verified svg { width: 20px; height: 20px; flex: none; }
        .fomo-verified-check { stroke-dasharray: 24; animation: fomoCheck .7s ease-out both; }

        /* ================= TOMBOL & BADGE ================= */
        .host-primary-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 20px;
            border-radius: 999px;
            background: #75000F;
            color: #FFFFFF;
            font-size: 12px;
            font-weight: 700;
            box-shadow: 0 8px 18px rgba(117, 0, 15, .18);
            transition: background-color .2s ease, transform .15s ease, box-shadow .2s ease;
        }
        .host-primary-button:hover {
            background: #52000A;
            transform: translateY(-1px);
            box-shadow: 0 10px 22px rgba(117, 0, 15, .24);
        }
        .host-small-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 7px 14px;
            background: #75000F;
            border: 1px solid #75000F;
            border-radius: 999px;
            color: #FFFFFF;
            font-size: 11px;
            font-weight: 700;
            transition: background-color .2s ease, transform .15s ease;
        }
        .host-small-button:hover {
            background: #52000A;
            border-color: #52000A;
            transform: translateY(-1px);
        }

        /* ================= STATISTIK MODERN ================= */
        .revenue-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            align-items: start;
        }
        .revenue-summary { min-width: 0; display: grid; gap: 14px; }
        .revenue-summary h2 {
            font-size: clamp(20px, 2vw, 24px);
            font-weight: 800;
            letter-spacing: -.025em;
            color: #75000F;
        }
        .revenue-stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            align-items: stretch;
        }
        .modern-stat {
            position: relative;
            padding: 22px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            min-height: 152px;
            min-width: 0;
            border: 1px solid #EBC7D0;
            border-top: 3px solid #75000F;
            background: #FFFFFF;
            color: #75000F;
            border-radius: 20px;
            box-shadow: 0 6px 20px rgba(117, 0, 15, .04);
            transition: transform .22s cubic-bezier(.22, 1, .36, 1), box-shadow .22s ease, border-color .22s ease;
        }
        .modern-stat:hover {
            transform: translateY(-3px);
            border-color: #D496A5;
            box-shadow: 0 14px 28px rgba(117, 0, 15, .08);
        }
        .modern-stat-featured {
            background: linear-gradient(160deg, #FFFFFF 0%, #FFF7F8 100%);
            border-top-color: #9B2C4A;
        }
        .revenue-stat-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }
        .revenue-stat-head p,
        .revenue-trigger-label {
            font-size: 12px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .04em;
            color: #9B2C4A;
        }
        .revenue-stat-value {
            font-size: clamp(24px, 2.2vw, 32px);
            line-height: 1.15;
            font-weight: 800;
            letter-spacing: -.035em;
            color: #75000F;
            overflow-wrap: anywhere;
        }
        .revenue-stat-value small { font-size: 12px; font-weight: 600; letter-spacing: 0; color: #79545C; }
        .revenue-stat-note { font-size: 11px; color: #79545C; line-height: 1.5; }
        .revenue-caption { font-size: 12px; color: #79545C; }
        .revenue-icon {
            display: grid;
            place-items: center;
            width: 36px;
            height: 36px;
            flex-shrink: 0;
            border-radius: 10px;
            background: #FFF0F2;
            color: #75000F;
            transition: background-color .2s ease, color .2s ease;
        }
        .modern-stat:hover .revenue-icon {
            background: #75000F;
            color: #FFFFFF;
        }
        .revenue-stat-primary { position: relative; z-index: 20; }
        .revenue-stat-primary #tombolKalender {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: #FFF0F2;
            color: #75000F;
        }
        .revenue-stat-primary #tombolKalender:hover {
            background: #75000F;
            color: #FFFFFF;
        }
        .revenue-stat-primary #panelKalender {
            background: #FFFFFF;
            border: 1px solid #EBC7D0;
            left: auto;
            right: 0;
            color: #4A0510;
        }

        .revenue-trigger {
            appearance: none;
            cursor: pointer;
            font: inherit;
            text-align: left;
            width: 100%;
        }
        .revenue-trigger:focus-visible,
        .revenue-close:focus-visible { outline: 2px solid #75000F; outline-offset: 3px; }
        .revenue-trigger-link {
            margin-top: auto;
            align-self: flex-start;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 13px;
            border-radius: 999px;
            background: #FFF0F2;
            border: 1px solid #EBC7D0;
            font-size: 11px;
            font-weight: 700;
            color: #75000F;
            transition: background-color .2s ease, color .2s ease, border-color .2s ease;
        }
        .revenue-trigger:hover .revenue-trigger-link {
            background: #75000F;
            border-color: #75000F;
            color: #FFFFFF;
        }
        .host-outline-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            border-radius: 999px;
            background: #FFFFFF;
            border: 1px solid #EBC7D0;
            font-size: 12px;
            font-weight: 700;
            color: #75000F;
            box-shadow: 0 2px 8px rgba(117, 0, 15, .04);
            transition: background-color .2s ease, color .2s ease, border-color .2s ease, transform .15s ease;
        }
        .host-outline-pill:hover {
            background: #75000F;
            border-color: #75000F;
            color: #FFFFFF;
            transform: translateY(-1px);
        }

        /* ================= MODAL & GRAFIK PENDAPATAN MODERN ================= */
        .revenue-dialog {
            position: fixed;
            inset: 0;
            margin: auto;
            width: min(720px, calc(100% - 32px));
            max-height: calc(100dvh - 32px);
            overflow: auto;
            padding: 0;
            border: 1px solid #EBC7D0;
            border-radius: 24px;
            background: #FFFFFF;
            color: #4A0510;
            box-shadow: 0 24px 70px rgba(74, 5, 16, .24);
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .revenue-dialog:not([open]) { display: none; }
        .revenue-dialog[open] { animation: popIn .22s ease-out both; }
        .revenue-dialog::backdrop { background: rgba(53, 8, 17, .48); backdrop-filter: blur(4px); }
        .revenue-dialog-inner { padding: 24px; }
        .revenue-modal-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 18px;
        }
        .revenue-modal-header h2 { font-size: 21px; font-weight: 800; color: #75000F; }
        .revenue-modal-header p { font-size: 12px; color: #79545C; margin-top: 4px; }
        .revenue-close {
            width: 34px;
            height: 34px;
            flex: none;
            display: grid;
            place-items: center;
            background: #FFF0F2;
            border: 1px solid #EBC7D0;
            border-radius: 50%;
            font-size: 22px;
            line-height: 1;
            color: #75000F;
            cursor: pointer;
            transition: background-color .2s ease;
        }
        .revenue-close:hover { background: #FFDEE2; }
        .revenue-panel { display: flex; flex-direction: column; min-width: 0; }
        .revenue-toolbar {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 14px;
            flex-wrap: wrap;
            padding: 16px 18px;
            border-radius: 18px;
            background: linear-gradient(135deg, #FFF5F5 0%, #FFFDFD 100%);
            border: 1px solid #EBC7D0;
        }
        .revenue-segmented {
            display: inline-flex;
            align-items: center;
            padding: 4px;
            border-radius: 999px;
            background: #FFDEE2;
            border: 1px solid #EBC7D0;
            gap: 2px;
        }
        .revenue-seg-btn {
            appearance: none;
            border: 0;
            background: transparent;
            color: #75000F;
            font-family: inherit;
            font-size: 11px;
            font-weight: 700;
            padding: 7px 14px;
            border-radius: 999px;
            cursor: pointer;
            transition: background-color .18s ease, color .18s ease, box-shadow .18s ease;
        }
        .revenue-seg-btn:hover:not(:disabled):not(.is-active) {
            background: rgba(255, 255, 255, .65);
        }
        .revenue-seg-btn.is-active {
            background: #75000F;
            color: #FFFFFF;
            box-shadow: 0 4px 10px rgba(117, 0, 15, .2);
        }
        .revenue-seg-btn:disabled {
            opacity: .45;
            cursor: not-allowed;
        }
        .revenue-meta-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
            margin-top: 12px;
        }
        .revenue-meta-card {
            padding: 12px 14px;
            border-radius: 14px;
            border: 1px solid #F1DFE3;
            background: #FFFFFF;
            display: flex;
            flex-direction: column;
            gap: 3px;
        }
        .revenue-meta-card span {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .05em;
            color: #9B2C4A;
        }
        .revenue-meta-card strong {
            font-size: 13px;
            font-weight: 800;
            color: #4A0510;
        }
        .revenue-chart-card {
            margin-top: 12px;
            padding: 16px;
            border-radius: 18px;
            border: 1px solid #EBC7D0;
            background: #FFFFFF;
        }
        .revenue-total {
            font-size: clamp(22px, 2.4vw, 28px);
            color: #75000F;
            font-weight: 800;
            letter-spacing: -.03em;
            overflow-wrap: anywhere;
            margin-top: 2px;
        }
        .revenue-chart-wrap { width: 100%; min-width: 0; height: 210px; }
        #revenueChart { display: block; width: 100%; height: 100%; overflow: visible; }
        #revenueChart text { font-family: inherit; }
        #revenueChart .revenue-point { cursor: pointer; outline: none; }
        .revenue-chart-foot {
            margin-top: 12px;
            padding-top: 10px;
            border-top: 1px solid #F3E4E8;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
        }
        .revenue-detail-pill {
            font-size: 11px;
            font-weight: 700;
            color: #75000F;
            background: #FFF5F5;
            border: 1px solid #F1DFE3;
            padding: 5px 11px;
            border-radius: 999px;
        }
        .revenue-legend {
            display: flex;
            align-items: center;
            gap: 7px;
            color: #79545C;
            font-size: 11px;
        }
        .revenue-legend span {
            width: 16px;
            height: 2.5px;
            background: #75000F;
            border-radius: 999px;
        }
        .revenue-empty {
            display: grid;
            place-items: center;
            min-height: 150px;
            text-align: center;
            padding: 16px;
            margin-top: 12px;
            color: #79545C;
            font-size: 12px;
            background: #FFF5F5;
            border: 1px dashed #EBC7D0;
            border-radius: 14px;
        }
        .revenue-modal-footer {
            display: flex;
            justify-content: flex-end;
            border-top: 1px solid #F1DFE3;
            padding-top: 16px;
            margin-top: 18px;
        }

        /* ================= KEGIATAN KAMU & ALAT HOST ================= */
        .modern-today-card {
            border: 1px solid #EBC7D0;
            border-left: 4px solid #75000F;
            border-radius: 20px;
            background: #FFFFFF;
            box-shadow: 0 8px 24px rgba(117, 0, 15, .05);
        }
        .modern-event-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(min(100%, 350px), 1fr));
            gap: 20px;
        }
        .modern-event-card {
            display: flex;
            flex-direction: column;
            overflow: hidden;
            border: 1px solid #EBC7D0;
            border-radius: 20px;
            background: #FFFFFF;
            box-shadow: 0 6px 20px rgba(117, 0, 15, .045);
            transition: transform .22s cubic-bezier(.22, 1, .36, 1), box-shadow .22s ease, border-color .22s ease;
        }
        .modern-event-card:hover {
            transform: translateY(-3px);
            border-color: #D496A5;
            box-shadow: 0 14px 28px rgba(117, 0, 15, .085);
        }
        .modern-event-media {
            position: relative;
            aspect-ratio: 16 / 9;
            overflow: hidden;
            background: #FFDEE2;
        }
        .modern-event-media img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .4s cubic-bezier(.22, 1, .36, 1);
        }
        .modern-event-card:hover .modern-event-media img {
            transform: scale(1.03);
        }
        .modern-event-body {
            padding: 20px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        .modern-event-footer {
            margin-top: auto;
            padding-top: 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            border-top: 1px solid #F3E4E8;
        }
        .modern-tool-grid {
            display: grid;
            grid-template-columns: repeat(1, minmax(0, 1fr));
            gap: 16px;
        }
        @media (min-width: 640px) {
            .modern-tool-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 18px;
            }
        }
        @media (min-width: 1024px) {
            .modern-tool-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 20px;
            }
        }
        .modern-tool-card {
            display: flex;
            flex-direction: column;
            padding: 22px;
            border: 1px solid #EBC7D0;
            border-radius: 20px;
            background: #FFFFFF;
            box-shadow: 0 6px 20px rgba(117, 0, 15, .04);
            transition: transform .22s cubic-bezier(.22, 1, .36, 1), box-shadow .22s ease, border-color .22s ease;
        }
        .modern-tool-card:hover {
            transform: translateY(-3px);
            border-color: #75000F;
            box-shadow: 0 12px 26px rgba(117, 0, 15, .08);
        }
        .modern-tool-top {
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .modern-tool-icon {
            display: flex;
            height: 44px;
            width: 44px;
            flex-shrink: 0;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: #FFF0F2;
            color: #75000F;
            transition: background-color .2s ease, color .2s ease;
        }
        .modern-tool-card:hover .modern-tool-icon {
            background: #75000F;
            color: #FFFFFF;
        }
        .modern-tool-footer {
            margin-top: 18px;
            padding-top: 14px;
            border-top: 1px solid #F3E4E8;
        }
        .modern-tool-cta {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            padding: 10px 18px;
            border-radius: 999px;
            background: #75000F;
            color: #FFFFFF;
            font-size: 12px;
            font-weight: 700;
            box-shadow: 0 6px 14px rgba(117, 0, 15, .16);
            transition: background-color .2s ease, transform .15s ease, box-shadow .2s ease;
        }
        .modern-tool-card:hover .modern-tool-cta {
            background: #52000A;
            box-shadow: 0 8px 18px rgba(117, 0, 15, .24);
        }

        /* ================= UPGRADE PLAN PENYELENGGARA ================= */
        .fomo-plan-section {
            position: relative;
            z-index: 0;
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

        /* ================= FOOTER ================= */
        #footerFomo { background: #FFF5F5; font-family: 'Plus Jakarta Sans', sans-serif; }
        #footerFomo .footer-title { margin-bottom: 12px; color: #75000F; font-size: 14px; font-weight: 700; }
        #footerFomo .footer-links { display: flex; flex-direction: column; gap: 8px; }
        #footerFomo .footer-links a,
        #footerFomo .footer-links span {
            color: #9B2C4A;
            font-size: 12px;
            line-height: 1.7;
            transition: color .2s;
        }
        #footerFomo .footer-links a:hover { color: #75000F; text-decoration: underline; }

        /* ================= RESPONSIVE ================= */
        @media (max-width: 767px) {
            .fomo-profile-banner {
                grid-template-columns: minmax(90px, 34%) minmax(0, 1fr);
                min-height: 156px;
                padding: 14px 16px;
                gap: 12px;
                border-radius: 20px;
            }
            .fomo-mascot { height: 142px; }
            .fomo-profile-info { padding: 0; }
            .fomo-profile-info h1 { font-size: clamp(20px, 4.2vw, 28px); }
            .fomo-profile-info .fomo-greeting,
            .fomo-profile-info .fomo-email { font-size: 11px; }
            .fomo-verified { font-size: 10px; padding: 5px 10px; margin-top: 10px; }
            .fomo-verified svg { width: 16px; height: 16px; }
            .host-primary-button { padding: 10px 15px; font-size: 11px; }

            .fomo-plan-grid {
                grid-template-columns: minmax(0, 1fr);
                gap: 16px;
            }
            .fomo-plan-card {
                padding: 20px;
                border-radius: 20px;
            }
            .fomo-plan-price { font-size: 28px; }

            #footerFomo .footer-title { margin-bottom: 15px; font-size: 13px; }
            #footerFomo .footer-links { gap: 11px; }
            #footerFomo .footer-links a,
            #footerFomo .footer-links span { font-size: 11px; }
        }
        @media (max-width: 600px) {
            .revenue-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }
            .modern-stat { min-height: 120px; padding: 14px; border-radius: 16px; }
            .revenue-stat-head p,
            .revenue-trigger-label { font-size: 11px; }
            .revenue-stat-value { font-size: 22px; }
            .modern-stat:last-child { grid-column: 1 / -1; min-height: 110px; }
            .revenue-icon,
            .revenue-stat-primary #tombolKalender { width: 30px; height: 30px; }
            .revenue-stat-primary #panelKalender { position: fixed; left: 50%; right: auto; top: 24%; transform: translateX(-50%); }
            .revenue-dialog-inner { padding: 18px; }
            .revenue-chart-wrap { height: 180px; }
            .revenue-modal-header h2 { font-size: 18px; }
            .modern-event-grid { grid-template-columns: minmax(0, 1fr); }
            .revenue-meta-grid { grid-template-columns: minmax(0, 1fr); }
        }
        @media (max-width: 380px) {
            .fomo-mascot { height: 115px; }
            .fomo-profile-banner { padding: 12px; gap: 8px; }
            .fomo-profile-info h1 { font-size: 19px; }
        }
        /* Dropdown periode grafik saja */
        .revenue-date-filters { display:flex; justify-content:flex-end; flex-wrap:wrap; gap:6px; width:100%; }
        .revenue-date-filters select { max-width:100%; min-width:0; padding:6px 9px; border:1px solid #EBC7D0; border-radius:9px; background:#FFFFFF; color:#75000F; font-size:11px; }
        .revenue-date-filters select[hidden] { display:none; }
    </style>
</head>

<body class="flex min-h-screen flex-col overflow-x-clip bg-[#FFF5F5] font-['Plus_Jakarta_Sans'] text-[#4A0510] antialiased">
    @include('penyelenggara.navbar-penyelenggara', ['menuAktif' => 'beranda'])

    <main class="mx-auto w-full max-w-[1440px] flex-1 space-y-8 px-4 py-6 sm:space-y-10 sm:px-8 sm:py-8 lg:px-12">

        {{-- ALERT AKSES DIBATASI --}}
        @if (session('error'))
            <div class="anim-fade-in flex items-start gap-3 rounded-2xl border border-[#9B2C4A]/30 bg-[#75000F] p-4 text-white shadow-md sm:items-center">
                <svg class="h-5 w-5 shrink-0 opacity-90" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                <div>
                    <p class="text-xs font-bold tracking-wide">Akses Dibatasi</p>
                    <p class="mt-1 text-[11px] font-medium leading-relaxed text-white/85">{{ session('error') }}</p>
                </div>
            </div>
        @endif

        {{-- PROFILE BANNER + TIKI --}}
        @php
            $bannerUser = auth()->user();
            $bannerProfile = $bannerUser->organizerProfile;
            $bannerName = $bannerProfile->organization_name ?? $namaHost;
            $bannerVerified = ($bannerProfile->verification_status ?? 'pending') === 'terverifikasi';
        @endphp
        <section class="anim-fade-up stagger-1 fomo-profile-banner" aria-label="Profil penyelenggara">
            <svg class="fomo-profile-wave" viewBox="0 0 650 180" preserveAspectRatio="none" aria-hidden="true">
                <path d="M0 180Q200 65 395 145T650 80V180Z" fill="#BF5270" opacity=".35"/>
                <path d="M110 180Q340 65 470 157T650 112V180Z" fill="#FFDEE2" opacity=".18"/>
            </svg>
            <div class="fomo-mascot-stage">
                <img class="fomo-mascot" src="{{ $maskotTiki }}" alt="Tiki, maskot FOMO" decoding="async">
            </div>
            <div class="fomo-profile-info">
                <p class="fomo-greeting">Selamat datang kembali,</p>
                <h1>{{ $bannerName }}</h1>
                <p class="fomo-email">{{ $bannerUser->email }}</p>

                <span class="fomo-verified {{ $bannerVerified ? 'is-verified' : 'is-pending' }}">
                    @if ($bannerVerified)
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path fill="#75000F" d="M12 1l4 2 4 1 1 4 2 4-2 4-1 4-4 1-4 2-4-2-4-1-1-4-2-4 2-4 1-4 4-1z"/>
                            <path class="fomo-verified-check" d="m7 12 3 3 7-7" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        Terverifikasi
                    @else
                        Belum Terverifikasi
                    @endif
                </span>
            </div>
        </section>

        {{-- RINGKASAN KEGIATAN & PENDAPATAN --}}
        <section class="anim-fade-up stagger-2 revenue-layout" aria-label="Ringkasan performa penyelenggara">
            <div class="revenue-summary">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2>Ringkasan Kegiatan</h2>
                        <p class="revenue-caption mt-0.5">Ringkasan seluruh kegiatan komunitasmu.</p>
                    </div>
                    @if ($bannerVerified)
                        <a href="{{ route('penyelenggara.kegiatan-baru') }}" class="host-primary-button btn-press">
                            <span aria-hidden="true">+</span> Buat Kegiatan Baru
                        </a>
                    @endif
                </div>

                <div class="revenue-stats">
                    <article class="modern-stat revenue-stat-primary">
                        <div class="revenue-stat-head">
                            <p>Kegiatan Aktif</p>
                            <div class="relative">
                                <button type="button" id="tombolKalender" aria-label="Buka kalender" aria-expanded="false"
                                        class="btn-press flex h-9 w-9 items-center justify-center rounded-xl transition">
                                    {!! $ikon('kalender', 'h-4 w-4') !!}
                                </button>

                                <div id="panelKalender"
                                     class="anim-slide-down absolute right-0 top-11 z-50 hidden w-[264px] max-w-[calc(100vw-2rem)] rounded-2xl border border-[#EBC7D0] bg-white p-4 shadow-xl">
                                    <div class="flex items-center justify-between">
                                        <button type="button" id="bulanPrev" aria-label="Bulan sebelumnya"
                                                class="btn-press flex h-7 w-7 items-center justify-center rounded-full text-lg leading-none text-[#75000F] hover:bg-[#FFDEE2]">‹</button>
                                        <p id="judulBulan" class="text-xs font-bold text-[#75000F]"></p>
                                        <button type="button" id="bulanNext" aria-label="Bulan berikutnya"
                                                class="btn-press flex h-7 w-7 items-center justify-center rounded-full text-lg leading-none text-[#75000F] hover:bg-[#FFDEE2]">›</button>
                                    </div>
                                    <div class="mt-3 grid grid-cols-7 text-center text-[10px] font-semibold text-[#9B2C4A]">
                                        <span>Sen</span><span>Sel</span><span>Rab</span><span>Kam</span>
                                        <span>Jum</span><span>Sab</span><span>Min</span>
                                    </div>
                                    <div id="gridTanggal" class="mt-1 grid grid-cols-7 place-items-center gap-y-1 text-[11px] text-[#4A0510]"></div>
                                </div>
                            </div>
                        </div>
                        <p class="revenue-stat-value">{{ $stats['aktif'] }} <small>Kegiatan</small></p>
                        <p class="revenue-stat-note">{{ $todayEvent ? 'Ada kegiatan terjadwal hari ini' : 'Tidak ada kegiatan terjadwal hari ini' }}</p>
                    </article>

                    <article class="modern-stat">
                        <div class="revenue-stat-head">
                            <p>Total Peserta</p>
                            <span class="revenue-icon">{!! $ikon('peserta', 'h-[18px] w-[18px]') !!}</span>
                        </div>
                        <p class="revenue-stat-value">{{ $stats['peserta'] }} <small>Orang</small></p>
                        <p class="revenue-stat-note">Pendaftaran seluruh kegiatan</p>
                    </article>

                    <button type="button" id="openRevenue" class="modern-stat modern-stat-featured revenue-trigger" aria-haspopup="dialog" aria-controls="revenueModal">
                        <span class="revenue-stat-head">
                            <span class="revenue-trigger-label">Total Pendapatan</span>
                            <span class="revenue-icon">{!! $ikon('dompet', 'h-[18px] w-[18px]') !!}</span>
                        </span>
                        <span class="revenue-stat-value">{{ $incomeAvailable ? 'Rp ' . number_format($stats['pendapatan'], 0, ',', '.') : '—' }}</span>
                        <span class="revenue-stat-note">{{ $incomeAvailable ? 'Seluruh pembayaran berhasil' : 'Data pembayaran belum tersedia' }}</span>
                        <span class="revenue-trigger-link">Lihat grafik</span>
                    </button>
                </div>
            </div>
        </section>

        {{-- KEGIATAN HARI INI --}}
        @if ($todayEvent)
            <section class="anim-fade-up stagger-3 modern-today-card relative z-0 flex flex-col gap-5 p-5 sm:flex-row sm:items-center sm:gap-8 sm:p-7">
                <div class="relative h-[160px] w-full shrink-0 overflow-hidden rounded-2xl bg-[#FFDEE2] sm:h-[160px] sm:w-[160px]">
                    <img src="{{ $todayEvent['image'] }}" alt="{{ $todayEvent['title'] }}"
                         class="h-full w-full object-cover"
                         onerror="this.onerror=null;this.src='{{ $fallback }}';">
                    <span class="absolute bottom-2 left-2 inline-flex items-center gap-1 rounded-full bg-[#4A0510]/75 px-2.5 py-1 text-[9px] font-semibold text-white">
                        {!! $ikon('pin', 'h-2.5 w-2.5', '2') !!}
                        {{ $todayEvent['badge'] }}
                    </span>
                </div>

                <div class="min-w-0 flex-1">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-[#FFDEE2] px-3 py-1 text-[10px] font-bold text-[#75000F]">
                        <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-[#75000F]"></span>
                        Berlangsung Hari Ini
                    </span>

                    <h2 class="mt-2 text-xl font-extrabold leading-snug tracking-tight text-[#75000F] sm:text-2xl">{{ $todayEvent['title'] }}</h2>

                    <div class="mt-2 flex flex-col gap-y-1.5 text-xs text-[#9B2C4A] sm:flex-row sm:gap-x-5">
                        <span class="inline-flex items-center gap-1.5">
                            {!! $ikon('kalender', 'h-3.5 w-3.5') !!}
                            {{ $todayEvent['date'] }}
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            {!! $ikon('pin', 'h-3.5 w-3.5') !!}
                            {{ $todayEvent['location'] }}
                        </span>
                    </div>

                    <div class="mt-4 max-w-xl">
                        <div class="flex justify-between text-[11px] font-semibold text-[#75000F]">
                            <span>Progres Pendaftaran Peserta</span>
                            <span>{{ $todayEvent['terisi'] }} / {{ $todayEvent['kuota'] }} Peserta</span>
                        </div>
                        <div class="mt-1.5 h-2.5 w-full overflow-hidden rounded-full bg-[#FFF0F2]">
                            <div class="progress-fill h-full rounded-full bg-[#75000F]"
                                 style="width: {{ $barWidth($todayEvent['terisi'], $todayEvent['kuota']) }}%"></div>
                        </div>
                    </div>

                    <button type="button" id="tombolCheckin"
                            class="btn-press mt-4 inline-flex items-center gap-2 rounded-full bg-[#75000F] px-5 py-2.5 text-xs font-bold text-white shadow-sm transition hover:bg-[#52000A]">
                        {!! $ikon('cek', 'h-3.5 w-3.5') !!}
                        Lihat Ringkasan Check-in
                    </button>
                </div>
            </section>
        @endif

        {{-- KEGIATAN KAMU --}}
        <section class="anim-fade-up stagger-4 relative z-0">
            <div class="mb-4 flex flex-wrap items-end justify-between gap-2 sm:gap-4">
                <div>
                    <h2 class="text-xl font-extrabold tracking-tight text-[#75000F] sm:text-2xl">Kegiatan Kamu</h2>
                    <p class="mt-0.5 text-xs text-[#79545C]">Pantau status publikasi dan kuota pendaftar terbaru.</p>
                </div>
                <a href="{{ route('penyelenggara.kegiatan') }}" class="host-outline-pill btn-press">
                    Lihat Semua Kegiatan
                </a>
            </div>

            <div class="modern-event-grid">
                @forelse ($events as $event)
                    <article class="modern-event-card">
                        <div class="modern-event-media">
                            <img src="{{ $event['image'] }}" alt="{{ $event['title'] }}"
                                 onerror="this.onerror=null;this.src='{{ $fallback }}';">
                            <span class="absolute left-3 top-3 rounded-full bg-[#75000F] px-3 py-1 text-[10px] font-bold text-white shadow-sm">
                                {{ $event['status'] }}
                            </span>
                        </div>

                        <div class="modern-event-body">
                            <div class="min-w-0">
                                <p class="text-[11px] font-semibold text-[#9B2C4A]">{{ $event['date'] }}</p>
                                <h3 class="mt-1 break-words text-base font-extrabold leading-snug text-[#75000F]">{{ $event['title'] }}</h3>

                                <div class="mt-3.5 flex items-center justify-between text-xs font-semibold text-[#4A0510]">
                                    <span class="inline-flex items-center gap-1.5">
                                        {!! $ikon('tiket', 'h-3.5 w-3.5 text-[#9B2C4A]') !!}
                                        {{ $event['terisi'] }} / {{ $event['kuota'] }} Terdaftar
                                    </span>
                                    <span class="text-[11px] font-bold text-[#75000F]">{{ $persen($event['terisi'], $event['kuota']) }}%</span>
                                </div>

                                <div class="mt-1.5 h-2 overflow-hidden rounded-full bg-[#FFF0F2]" aria-hidden="true">
                                    <div class="progress-fill h-full rounded-full bg-[#75000F]"
                                         style="width: {{ $barWidth($event['terisi'], $event['kuota']) }}%"></div>
                                </div>
                            </div>

                            <div class="modern-event-footer flex-wrap">
                                <div class="flex items-center">
                                    @if (count($event['avatars']) > 0)
                                        @foreach ($event['avatars'] as $i => $inisial)
                                            <span class="{{ $i ? '-ml-2' : '' }} flex h-6 w-6 items-center justify-center rounded-full border-2 border-white bg-[#FFDEE2] text-[9px] font-bold text-[#75000F]">
                                                {{ $inisial }}
                                            </span>
                                        @endforeach

                                        @if ($event['lainnya'] > 0)
                                            <span class="ml-2 text-[10px] font-semibold text-[#79545C]">+{{ $event['lainnya'] }} lainnya</span>
                                        @endif
                                    @else
                                        <span class="text-[10px] text-[#79545C]">Belum ada pendaftar</span>
                                    @endif
                                </div>

                                <a href="{{ route('penyelenggara.kegiatan') }}" class="host-small-button">
                                    Kelola Kegiatan
                                </a>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full rounded-2xl border border-dashed border-[#EBC7D0] bg-white p-8 text-center text-sm text-[#9B2C4A]">
                        Kamu belum membuat kegiatan apa pun.
                    </div>
                @endforelse
            </div>
        </section>

        {{-- PINTASAN ALAT HOST --}}
        <section class="anim-fade-up stagger-5 relative z-0">
            <div class="mb-4">
                <h2 class="text-xl font-extrabold tracking-tight text-[#75000F] sm:text-2xl">Pintasan Alat Host</h2>
                <p class="mt-0.5 text-xs text-[#79545C]">Akses cepat fitur utama untuk pengelolaan kegiatanmu.</p>
            </div>

            <div class="modern-tool-grid">
                @foreach ($tools as $tool)
                    <a href="{{ $tool['href'] }}" class="modern-tool-card">
                        <div class="modern-tool-top">
                            <div class="modern-tool-icon">
                                {!! $ikon($tool['ikon'], 'h-5 w-5') !!}
                            </div>
                            <h3 class="text-sm font-extrabold leading-snug text-[#75000F]">{{ $tool['title'] }}</h3>
                        </div>

                        <p class="mt-3 flex-1 text-xs leading-relaxed text-[#79545C]">{{ $tool['desc'] }}</p>

                        <div class="modern-tool-footer">
                            <span class="modern-tool-cta btn-press">
                                <span>{{ $tool['cta'] }}</span>
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>

        {{-- MEMBERSHIP PENYELENGGARA --}}
        <section id="section-membership" class="fomo-plan-section">
            <div class="fomo-plan-header">
                <span class="fomo-plan-eyebrow">Paket Penyelenggara</span>
                <h2>Upgrade Plan Penyelenggara</h2>
                <p>Pilih paket yang sesuai untuk mengelola dan mengembangkan kegiatan komunitasmu.</p>
            </div>

            <div class="fomo-plan-grid">
                {{-- ================= CARD FREE ================= --}}
                <div class="fomo-plan-card fomo-plan-free">
                    <div class="fomo-plan-top">
                        <div>
                            <h3 class="fomo-plan-name">FREE</h3>
                            <span class="fomo-plan-period">Gratis</span>
                        </div>
                        <span class="fomo-plan-badge-free">Plan Aktif</span>
                    </div>

                    <div class="fomo-plan-price-box">
                        <span class="fomo-plan-price">Rp0</span>
                    </div>

                    <p class="fomo-plan-desc">
                        Untuk penyelenggara yang baru memulai.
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
                        Plan Aktif
                    </button>
                </div>

                {{-- ================= CARD PRO ================= --}}
                <div class="fomo-plan-card fomo-plan-pro">
                    <div class="fomo-plan-top">
                        <div>
                            <h3 class="fomo-plan-name">PRO</h3>
                            <span class="fomo-plan-period">Premium</span>
                        </div>
                        <span class="fomo-plan-badge-pro">✦ PREMIUM</span>
                    </div>

                    <div class="fomo-plan-price-box">
                        <div class="flex flex-wrap items-baseline gap-1.5">
                            <span class="fomo-plan-price">Rp49.999</span>
                            <span class="fomo-plan-period">/ bulan</span>
                        </div>
                    </div>

                    <p class="fomo-plan-desc">
                        Untuk penyelenggara yang ingin mengelola event secara lebih profesional.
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

                    <button type="button" disabled class="fomo-plan-btn fomo-plan-btn-pro">
                        Upgrade ke Pro 
                    </button>
                </div>
            </div>
        </section>
    </main>

    {{-- POPUP PENDAPATAN TIKET --}}
    <dialog id="revenueModal" class="revenue-dialog" aria-labelledby="revenueModalTitle">
        <div class="revenue-dialog-inner">
            <header class="revenue-modal-header">
                <div>
                    
                    <h2 id="revenueModalTitle" class="mt-2">Pendapatan Tiket</h2>
                    <p>Pantau performa dan tren pendapatan dari kegiatanmu.</p>
                </div>
                <button type="button" id="closeRevenue"
                        class="revenue-close flex items-center justify-center p-0"
                        aria-label="Tutup grafik" autofocus>
                    <svg class="h-[18px] w-[18px] shrink-0" width="18" height="18"
                         viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                         aria-hidden="true" focusable="false">
                        <path d="M6 6L18 18M18 6L6 18"/>
                    </svg>
                </button>
            </header>

            <div class="revenue-panel">
                <div class="revenue-toolbar">
                    <div>
                        <p class="revenue-caption">Total pendapatan periode terpilih</p>
                        <p id="revenueTotal" class="revenue-total" aria-live="polite">
                            {{ $incomeAvailable ? 'Rp ' . number_format($incomeMonthTotal, 0, ',', '.') : '—' }}
                        </p>
                    </div>

                    <div class="revenue-segmented" role="group" aria-label="Filter periode pendapatan" data-active-period="month">
                        <button type="button" class="revenue-seg-btn" data-period="week" @disabled(!$incomeAvailable)>Minggu</button>
                        <button type="button" class="revenue-seg-btn is-active" data-period="month" aria-pressed="true" @disabled(!$incomeAvailable)>Bulan</button>
                        <button type="button" class="revenue-seg-btn" data-period="year" @disabled(!$incomeAvailable)>Tahun</button>
                    </div>
                    @if ($incomeAvailable)
                        <div class="revenue-date-filters">
                            <select id="revenueWeek" aria-label="Pilih minggu" hidden></select>
                            <select id="revenueMonth" aria-label="Pilih bulan"></select>
                            <select id="revenueYear" aria-label="Pilih tahun">
                                @foreach ($incomeYears as $year)
                                    <option value="{{ $year }}" @selected($year === $incomeYear)>{{ $year }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                </div>

                @if ($incomeAvailable)
                    <div class="revenue-meta-grid">
                        <div class="revenue-meta-card">
                            <span>Titik Tertinggi</span>
                            <strong id="revenuePeak">—</strong>
                        </div>
                        <div class="revenue-meta-card">
                            <span>Rata-rata / Periode</span>
                            <strong id="revenueAvg">—</strong>
                        </div>
                    </div>

                    <div class="revenue-chart-card">
                        <div class="revenue-chart-wrap">
                            <svg id="revenueChart" role="img" aria-label="Grafik garis pendapatan tiket" viewBox="0 0 560 210"></svg>
                        </div>

                        <div class="revenue-chart-foot">
                            <p id="revenueDetail" class="revenue-detail-pill" aria-live="polite">
                                Arahkan atau klik titik grafik untuk melihat rincian nominal.
                            </p>
                            <div class="revenue-legend">
                                <span></span>Pembayaran berhasil (bruto)
                            </div>
                        </div>
                    </div>
                    <noscript><p class="revenue-caption">Aktifkan JavaScript untuk melihat grafik.</p></noscript>
                @else
                    <div class="revenue-empty">Data pembayaran belum tersedia. Grafik akan muncul setelah skema pembayaran terhubung.</div>
                @endif
            </div>

            <footer class="revenue-modal-footer">
                <button type="button" id="doneRevenue" class="host-primary-button btn-press">Tutup</button>
            </footer>
        </div>
    </dialog>

    {{-- POP-UP DETAIL CHECK-IN --}}
    @if ($todayEvent)
        <div id="modalCheckin" role="dialog" aria-modal="true" aria-label="Ringkasan check-in" class="fixed inset-0 z-[210] hidden items-center justify-center overflow-y-auto bg-[#350811]/50 px-4 py-6 backdrop-blur-sm">
            <div class="anim-pop-in relative w-full max-w-lg rounded-2xl border border-[#EBC7D0] bg-white p-5 shadow-2xl sm:p-7">
                <button type="button" id="tutupCheckin" aria-label="Tutup pop-up"
                        class="btn-press absolute right-4 top-4 flex h-8 w-8 items-center justify-center rounded-full bg-[#FFDEE2] text-[#75000F] transition hover:bg-[#FFC9CE] sm:right-5 sm:top-5">✕</button>

            <div class="mb-6 pr-10">
                <span class="inline-flex rounded-full bg-[#FFDEE2] px-3 py-1 text-[10px] font-bold text-[#75000F]">KEGIATAN HARI INI</span>
                <h2 class="mt-3 text-xl font-extrabold text-[#75000F]">Kelola Absen &amp; Check-in</h2>
                <p class="mt-1 text-xs text-[#75000F]/60">Data kehadiran tersinkron langsung dengan rekap presensi kegiatan.</p>
            </div>

            <div class="rounded-xl bg-[#FFF5F5] p-4">
                <h3 class="text-sm font-bold text-[#75000F]">{{ $todayEvent['title'] }}</h3>
                <p class="mt-2 text-xs text-[#75000F]/70">{{ $todayEvent['date'] }}</p>
                <p class="mt-1 text-xs text-[#75000F]/70">{{ $todayEvent['location'] }}</p>
            </div>

            @php
                $persenCheckin = $todayEvent['terisi'] > 0
                    ? min(100, (int) round(($todayEvent['checkin'] / $todayEvent['terisi']) * 100))
                    : 0;
            @endphp

            <div class="mt-5 grid grid-cols-2 gap-3">
                <div class="rounded-xl border border-[#FFDEE2] p-4">
                    <p class="text-[11px] text-[#75000F]/60">Total Terdaftar</p>
                    <p class="mt-2 text-2xl font-extrabold text-[#75000F]">{{ $todayEvent['terisi'] }}</p>
                    <p class="text-[10px] text-[#75000F]/60">Peserta</p>
                </div>
                <div class="rounded-xl border border-[#FFDEE2] p-4">
                    <p class="text-[11px] text-[#75000F]/60">Sudah Check-in</p>
                    <p class="mt-2 text-2xl font-extrabold text-green-700">{{ $todayEvent['checkin'] }}</p>
                    <p class="text-[10px] text-[#75000F]/60">Peserta</p>
                </div>
            </div>

            <div class="mt-5">
                <div class="mb-2 flex justify-between text-xs font-semibold text-[#75000F]">
                    <span>Progres Kehadiran</span>
                    <span>{{ $persenCheckin }}%</span>
                </div>
                <div class="h-2.5 overflow-hidden rounded-full bg-[#FFDEE2]">
                    <div class="progress-fill h-full rounded-full bg-[#75000F]"
                         style="width: {{ $persenCheckin }}%"></div>
                </div>
            </div>

            <div class="mt-7 flex flex-wrap items-center justify-end gap-3">
                <a href="{{ route('penyelenggara.kegiatan.peserta', $todayEvent['slug']) }}" class="host-outline-pill btn-press">Buka Kelola Peserta &amp; Presensi</a>
                <button type="button" id="tombolSelesaiCheckin"
                        class="host-primary-button btn-press">
                    Selesai
                </button>
            </div>
            </div>
        </div>
    @endif

    {{-- FOOTER --}}
    @include('penyelenggara.partials.footer-penyelenggara')

    <script>
        const namaBulan = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];

        const tombolKalender = document.getElementById('tombolKalender');
        const panelKalender  = document.getElementById('panelKalender');
        const judulBulan     = document.getElementById('judulBulan');
        const gridTanggal    = document.getElementById('gridTanggal');
        let   tglAktif       = new Date();

        tglAktif.setDate(1);

        function renderKalender() {
            const y = tglAktif.getFullYear();
            const m = tglAktif.getMonth();
            const awal = (new Date(y, m, 1).getDay() + 6) % 7;
            const jumlah = new Date(y, m + 1, 0).getDate();
            const now = new Date();

            judulBulan.textContent = namaBulan[m] + ' ' + y;

            let html = '<span></span>'.repeat(awal);
            for (let d = 1; d <= jumlah; d++) {
                const hariIni = d === now.getDate() && m === now.getMonth() && y === now.getFullYear();
                html += '<span class="flex h-7 w-7 items-center justify-center rounded-full '
                    + (hariIni ? 'bg-[#75000F] font-bold text-white' : 'hover:bg-[#FFDEE2]')
                    + '">' + d + '</span>';
            }
            gridTanggal.innerHTML = html;
        }

        function tutupKalender() {
            panelKalender.classList.add('hidden');
            tombolKalender.setAttribute('aria-expanded', 'false');
        }

        tombolKalender.addEventListener('click', () => {
            const buka = panelKalender.classList.toggle('hidden') === false;
            tombolKalender.setAttribute('aria-expanded', buka ? 'true' : 'false');
            if (buka) renderKalender();
        });

        document.getElementById('bulanPrev').addEventListener('click', () => {
            tglAktif.setMonth(tglAktif.getMonth() - 1);
            renderKalender();
        });

        document.getElementById('bulanNext').addEventListener('click', () => {
            tglAktif.setMonth(tglAktif.getMonth() + 1);
            renderKalender();
        });

        // POP-UP CHECK-IN
        const tombolCheckin        = document.getElementById('tombolCheckin');
        const modalCheckin         = document.getElementById('modalCheckin');
        const tutupCheckin         = document.getElementById('tutupCheckin');
        const tombolSelesaiCheckin = document.getElementById('tombolSelesaiCheckin');

        let checkinPreviousOverflow = '';
        function bukaModalCheckin() {
            if (!tombolCheckin || !modalCheckin) return;
            checkinPreviousOverflow = document.body.style.overflow;
            modalCheckin.classList.remove('hidden');
            modalCheckin.classList.add('flex');
            document.body.style.overflow = 'hidden';
        }
        function tutupModalCheckin() {
            if (!tombolCheckin || !modalCheckin) return;
            modalCheckin.classList.add('hidden');
            modalCheckin.classList.remove('flex');
            document.body.style.overflow = checkinPreviousOverflow;
            tombolCheckin.focus();
        }

        if (tombolCheckin && modalCheckin) {
            tombolCheckin.addEventListener('click', bukaModalCheckin);
            tutupCheckin.addEventListener('click', tutupModalCheckin);
            tombolSelesaiCheckin.addEventListener('click', tutupModalCheckin);

            modalCheckin.addEventListener('click', (e) => {
                if (e.target === modalCheckin) tutupModalCheckin();
            });
        }

        document.addEventListener('click', (e) => {
            if (!panelKalender.contains(e.target) && !tombolKalender.contains(e.target)) {
                tutupKalender();
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                tutupKalender();
                if (modalCheckin && !modalCheckin.classList.contains('hidden')) {
                    tutupModalCheckin();
                }
            }
        });

        // Grafik SVG native modern dengan filter Minggu / Bulan / Tahun
        (() => {
            const chart = document.getElementById('revenueChart');
            const segGroup = document.querySelector('.revenue-segmented');
            const segButtons = Array.from(document.querySelectorAll('.revenue-seg-btn'));
            const total = document.getElementById('revenueTotal');
            const peakEl = document.getElementById('revenuePeak');
            const avgEl = document.getElementById('revenueAvg');
            const detail = document.getElementById('revenueDetail');
            const modal = document.getElementById('revenueModal');
            const trigger = document.getElementById('openRevenue');
            let previousOverflow = '';
            let activePeriod = 'month';

            if (!modal || !trigger) return;

            function setPeriod(nextPeriod) {
                if (!['week', 'month', 'year'].includes(nextPeriod)) return;
                activePeriod = nextPeriod;
                if (segGroup) segGroup.dataset.activePeriod = nextPeriod;
                segButtons.forEach((btn) => {
                    const isSelected = btn.dataset.period === nextPeriod;
                    btn.classList.toggle('is-active', isSelected);
                    btn.setAttribute('aria-pressed', isSelected ? 'true' : 'false');
                });
                if (chart && total && detail) { syncDates(); requestAnimationFrame(renderRevenue); }
            }

            segButtons.forEach((btn) => {
                btn.addEventListener('click', () => setPeriod(btn.dataset.period));
            });

            trigger.addEventListener('click', () => {
                if (modal.open) return;
                previousOverflow = document.body.style.overflow;
                modal.showModal();
                document.body.style.overflow = 'hidden';
                if (chart && total && detail) requestAnimationFrame(renderRevenue);
            });

            document.getElementById('closeRevenue').addEventListener('click', () => modal.close());
            document.getElementById('doneRevenue').addEventListener('click', () => modal.close());
            modal.addEventListener('click', e => { if (e.target === modal) modal.close(); });
            modal.addEventListener('close', () => {
                document.body.style.overflow = previousOverflow;
                trigger.focus();
            });

            if (!chart || !total || !detail) return;
            const history = {{ \Illuminate\Support\Js::from($incomeHistory) }};
            const today = {{ \Illuminate\Support\Js::from($incomeToday) }};
            const yearSelect = document.getElementById('revenueYear');
            const monthSelect = document.getElementById('revenueMonth');
            const weekSelect = document.getElementById('revenueWeek');
            const monthNames = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
            const shortMonths = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
            const dayNames = ['Sen','Sel','Rab','Kam','Jum','Sab','Min'];
            const date = (y,m,d) => new Date(Date.UTC(y,m-1,d));
            const key = d => d.toISOString().slice(0,10);
            const addDays = (d,n) => date(d.getUTCFullYear(),d.getUTCMonth()+1,d.getUTCDate()+n);
            const monday = d => addDays(d,-((d.getUTCDay()+6)%7));
            const todayDate = new Date(today+'T00:00:00Z');
            const currentYear = todayDate.getUTCFullYear();
            const currentMonth = todayDate.getUTCMonth()+1;
            function options(select, entries, preferred) {
                select.replaceChildren(...entries.map(([value,label]) => new Option(label,String(value))));
                if (entries.some(([value]) => String(value) === String(preferred))) select.value = String(preferred);
            }
            function syncDates(resetWeek = false) {
                const y = Number(yearSelect.value);
                const maxMonth = y === currentYear ? currentMonth : 12;
                const preferredMonth = Number(monthSelect.value) || currentMonth;
                options(monthSelect, Array.from({length:maxMonth},(_,i)=>[i+1,monthNames[i]]), Math.min(preferredMonth,maxMonth));
                const m = Number(monthSelect.value);
                const last = date(y,m+1,0);
                const weeks = [];
                let start = monday(date(y,m,1));
                while (key(start) <= key(last) && key(start) <= today) {
                    const end = addDays(start,6);
                    weeks.push([key(start), `${start.getUTCDate()} ${shortMonths[start.getUTCMonth()]} – ${end.getUTCDate()} ${shortMonths[end.getUTCMonth()]}`]);
                    start = addDays(start,7);
                }
                const preferred = resetWeek && y === currentYear && m === currentMonth ? key(monday(todayDate)) : weekSelect.value;
                options(weekSelect,weeks,preferred);
                weekSelect.hidden = activePeriod !== 'week';
                monthSelect.hidden = activePeriod === 'year';
            }
            function bucket(label,start,end) {
                let value = null;
                if (key(start) <= today) {
                    value = 0;
                    for (let d = start; key(d) <= key(end) && key(d) <= today; d = addDays(d,1)) value += Number(history[key(d)] || 0);
                }
                const fmt = d => `${d.getUTCDate()} ${shortMonths[d.getUTCMonth()]} ${d.getUTCFullYear()}`;
                return {label, detail: fmt(start)+(key(start)===key(end)?'':' – '+fmt(end)),value};
            }
            function selectedData() {
                const y = Number(yearSelect.value), m = Number(monthSelect.value);
                if (activePeriod === 'week') {
                    const start = new Date(weekSelect.value+'T00:00:00Z');
                    return dayNames.map((label,i)=>bucket(label,addDays(start,i),addDays(start,i)));
                }
                if (activePeriod === 'month') {
                    return [1,8,15,22].map((day,i)=>bucket('Minggu '+(i+1),date(y,m,day),i===3?date(y,m+1,0):date(y,m,day+6)));
                }
                return shortMonths.map((label,i)=>bucket(label,date(y,i+1,1),date(y,i+2,0)));
            }
            syncDates(true);
            yearSelect.addEventListener('change',()=>{syncDates(true);renderRevenue();});
            monthSelect.addEventListener('change',()=>{syncDates(true);renderRevenue();});
            weekSelect.addEventListener('change',renderRevenue);
            const rupiah = v => 'Rp ' + Number(v).toLocaleString('id-ID', { maximumFractionDigits: 0 });
            const ns = 'http://www.w3.org/2000/svg';

            function element(name, attrs, label) {
                const node = document.createElementNS(ns, name);
                Object.entries(attrs).forEach(([key, value]) => node.setAttribute(key, value));
                if (label !== undefined) node.textContent = label;
                chart.appendChild(node);
                return node;
            }

            function renderRevenue() {
                const data = selectedData();
                if (!data.length) return;
                chart.replaceChildren();

                const W = Math.max(260, Math.round(chart.clientWidth || 520));
                const H = Math.max(165, Math.round(chart.clientHeight || 200));
                const compact = W < 440;
                chart.setAttribute('viewBox', `0 0 ${W} ${H}`);

                const left = compact ? 66 : 78;
                const right = W - 20;
                const top = 14;
                const bottom = H - 28;

                const values = data.map(d => d.value);
                const elapsed = values.filter(v => v !== null);
                const sumVal = elapsed.reduce((a, b) => a + b, 0);
                const peak = Math.max(0, ...elapsed);
                const avgVal = elapsed.length ? Math.round(sumVal / elapsed.length) : 0;

                total.textContent = rupiah(sumVal);
                if (peakEl) peakEl.textContent = rupiah(peak);
                if (avgEl) avgEl.textContent = rupiah(avgVal);

                const raw = peak === 0 ? 250000 : Math.max(1, peak / 4);
                const power = 10 ** Math.floor(Math.log10(raw));
                const step = peak === 0 ? 250000 : ([1, 2, 5, 10].find(n => n * power >= raw) || 10) * power;
                const max = step * 4;
                const font = compact ? 10 : 11;

                const denom = Math.max(1, data.length - 1);
                const points = values.map((v, i) => [
                    left + i * (right - left) / denom,
                    v === null ? null : bottom - (v / max) * (bottom - top)
                ]);

                detail.textContent = peak === 0
                    ? 'Belum ada pembayaran berhasil pada periode ini.'
                    : 'Arahkan atau klik titik grafik untuk melihat rincian nominal.';

                const defs = element('defs', {});
                const grad = document.createElementNS(ns, 'linearGradient');
                grad.setAttribute('id', 'fomoRevenueGrad');
                grad.setAttribute('x1', '0');
                grad.setAttribute('y1', '0');
                grad.setAttribute('x2', '0');
                grad.setAttribute('y2', '1');
                const stop1 = document.createElementNS(ns, 'stop');
                stop1.setAttribute('offset', '0%');
                stop1.setAttribute('stop-color', '#75000F');
                stop1.setAttribute('stop-opacity', '0.24');
                const stop2 = document.createElementNS(ns, 'stop');
                stop2.setAttribute('offset', '100%');
                stop2.setAttribute('stop-color', '#FFDEE2');
                stop2.setAttribute('stop-opacity', '0.02');
                grad.appendChild(stop1);
                grad.appendChild(stop2);
                defs.appendChild(grad);

                const axis = v => v >= 1000000
                    ? (v / 1000000).toLocaleString('id-ID') + ' jt'
                    : v >= 1000
                        ? (v / 1000).toLocaleString('id-ID') + ' rb'
                        : String(v);

                for (let i = 0; i <= 4; i++) {
                    const y = bottom - i * (bottom - top) / 4;
                    element('line', {
                        x1: left,
                        x2: right,
                        y1: y,
                        y2: y,
                        stroke: '#EBDDE0',
                        'stroke-dasharray': i === 0 ? 'none' : '4 4'
                    });
                    element('text', {
                        x: left - 8,
                        y: y + 4,
                        'text-anchor': 'end',
                        fill: '#79545C',
                        'font-size': font,
                        'font-weight': '600'
                    }, 'Rp ' + axis(i * step));
                }

                // Grid vertikal untuk seluruh periode, termasuk periode mendatang.
                points.forEach(([x]) => {
                    element('line', {
                        x1: x, x2: x, y1: top, y2: bottom,
                        stroke: '#EBDDE0', 'stroke-dasharray': '4 4'
                    });
                });

                // Sumbu Y dan X tetap terlihat meskipun belum ada transaksi.
                element('path', {
                    d: `M${left} ${top}V${bottom}H${right}`,
                    fill: 'none', stroke: '#9B2C4A', 'stroke-width': '1.2'
                });

                const guideLine = element('line', {
                    x1: left,
                    x2: left,
                    y1: top,
                    y2: bottom,
                    stroke: '#9B2C4A',
                    'stroke-width': '1',
                    'stroke-dasharray': '3 3',
                    opacity: '0'
                });

                const plotted = points.filter(p => p[1] !== null);
                if (plotted.length > 1) {
                    const path = 'M' + plotted.map(p => p.join(' ')).join('L');
                    element('path', {
                        d: `${path}L${plotted[plotted.length-1][0]} ${bottom}L${plotted[0][0]} ${bottom}Z`,
                        fill: 'url(#fomoRevenueGrad)'
                    });
                    element('path', {d:path,fill:'none',stroke:'#75000F','stroke-width':'2.5','stroke-linejoin':'round','stroke-linecap':'round'});
                }
                const spacing = (right-left)/denom;
                const labelStride = activePeriod === 'month' ? 1 : Math.max(1,Math.ceil(25/spacing));

                points.forEach(([x, y], i) => {
                    const visible = true;
                    if (i % labelStride === 0 || i === data.length-1) {
                        element('text', {
                            x,
                            y: bottom + 18,
                            'text-anchor': 'middle',
                            fill: '#79545C',
                            'font-size': compact ? 9 : font,
                            'font-weight': '600'
                        }, data[i].label);
                    }

                    if (y === null) return;
                    const dot = element('circle', {
                        cx: x,
                        cy: y,
                        r: visible ? 4.5 : 3.5,
                        fill: visible ? '#FFFFFF' : 'transparent',
                        stroke: visible ? '#75000F' : 'transparent',
                        'stroke-width': 2.2,
                        tabindex: 0,
                        role: 'button',
                        'aria-label': (data[i].detail || data[i].label) + ': ' + rupiah(values[i]),
                        class: 'revenue-point'
                    });

                    const tip = document.createElementNS(ns, 'title');
                    tip.textContent = (data[i].detail || data[i].label) + ': ' + rupiah(values[i]);
                    dot.appendChild(tip);

                    const show = () => {
                        guideLine.setAttribute('x1', x);
                        guideLine.setAttribute('x2', x);
                        guideLine.setAttribute('opacity', '0.75');
                        dot.setAttribute('fill', '#75000F');
                        dot.setAttribute('stroke', '#FFDEE2');
                        dot.setAttribute('r', '5.5');
                        detail.textContent = (data[i].detail || data[i].label) + ' — ' + rupiah(values[i]);
                    };

                    const reset = () => {
                        guideLine.setAttribute('opacity', '0');
                        detail.textContent = peak === 0 ? 'Belum ada pembayaran berhasil pada periode ini.' : 'Arahkan atau klik titik grafik untuk melihat rincian nominal.';
                        dot.setAttribute('fill', visible ? '#FFFFFF' : 'transparent');
                        dot.setAttribute('stroke', visible ? '#75000F' : 'transparent');
                        dot.setAttribute('r', visible ? '4.5' : '3.5');
                    };

                    dot.addEventListener('pointerenter', show);
                    dot.addEventListener('pointerleave', reset);
                    dot.addEventListener('focus', show);
                    dot.addEventListener('blur', reset);
                    dot.addEventListener('click', show);
                    dot.addEventListener('keydown', e => {
                        if (e.key === 'Enter' || e.key === ' ') {
                            e.preventDefault();
                            show();
                        }
                    });
                });
            }

            window.addEventListener('resize', () => { if (modal.open) renderRevenue(); });
        })();
    </script>
</body>
</html>