@php
    // 1. Ambil semua event milik penyelenggara ini
    $eventQuery = \App\Models\Event::where('organizer_id', auth()->id());
    
    // 2. Hitung Statistik
    $totalEventAktif = (clone $eventQuery)->where('status', 'published')->count();
    
    // Hitung total peserta terdaftar di semua event penyelenggara ini
    $eventIds = (clone $eventQuery)->pluck('id');
    $totalPeserta = \App\Models\Registration::whereIn('event_id', $eventIds)->count();
    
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
            ->where('payments.paid_at', '>=', $incomeNow->copy()->startOfDay()->addDay()->subYearNoOverflow())
            ->selectRaw('DATE(payments.paid_at) AS payment_day, SUM(payments.amount) AS total')
            ->groupByRaw('DATE(payments.paid_at)')->get();
    }
    // Periode berjalan: 7 hari, 1 bulan kalender ke belakang, 1 tahun ke belakang.
    // Hari ini ikut dihitung; kelompok bulanan pada periode tahun dipotong sesuai batas.
    $incomeBuckets = ['week' => [], 'month' => [], 'year' => []];
    $incomeEnd = $incomeNow->copy()->startOfDay();
    $periodStarts = [
        'week' => $incomeEnd->copy()->subDays(6),
        'month' => $incomeEnd->copy()->addDay()->subMonthNoOverflow(),
        'year' => $incomeEnd->copy()->addDay()->subYearNoOverflow(),
    ];
    foreach ($periodStarts as $period => $periodStart) {
        $cursor = $periodStart->copy();
        while ($cursor->lte($incomeEnd)) {
            $start = $cursor->copy();
            $end = $period === 'year' ? $start->copy()->endOfMonth()->startOfDay() : $start->copy();
            if ($end->gt($incomeEnd)) $end = $incomeEnd->copy();
            $amount = $incomeDaily->filter(fn ($row) => $row->payment_day >= $start->toDateString()
                && $row->payment_day <= $end->toDateString())->sum('total');
            $incomeBuckets[$period][] = [
                'label' => $start->copy()->locale('id')->translatedFormat($period === 'year' ? 'M y' : 'd M'),
                'detail' => $start->copy()->locale('id')->translatedFormat('d M Y') . ($start->eq($end) ? '' : ' – ' . $end->copy()->locale('id')->translatedFormat('d M Y')),
                'value' => (float) $amount,
            ];
            $cursor = $end->copy()->addDay();
        }
    }

    $stats = [
        'aktif'      => $totalEventAktif,
        'peserta'    => $totalPeserta,
        'pendapatan' => $totalPendapatan,
        'hari_ini'   => 0, // Bisa dihitung nanti pakai whereDate('start_at', today())
        'baru'       => 0,
        'hadir'      => 0,
    ];

    // 3. Ambil Event Hari Ini (Opsional)
    $eventHariIni = (clone $eventQuery)->whereDate('start_at', \Carbon\Carbon::today())->first();
    $todayEvent = $eventHariIni ? [
        'title'    => $eventHariIni->title,
        'date'     => $eventHariIni->start_at->translatedFormat('l, d F Y') . ' • ' . $eventHariIni->start_at->format('H:i') . ' WIB',
        'location' => $eventHariIni->location_detail,
        'badge'    => 'Lokasi',
        'image'    => asset('storage/' . $eventHariIni->image),
        'terisi'   => \App\Models\Registration::where('event_id', $eventHariIni->id)->count(),
        'kuota'    => $eventHariIni->quota,
        'checkin'  => 0,
    ] : null; // Kalau nggak ada event hari ini, set null

        // 4. Ambil 2 Event Terbaru untuk "Kegiatan Kamu"
    $events = (clone $eventQuery)->orderBy('created_at', 'desc')->take(2)->get()->map(function($e) {
        
        // 1. Ambil data pendaftar yang statusnya 'terdaftar' atau 'hadir'
        $pendaftar = \App\Models\Registration::with('user')
            ->where('event_id', $e->id)
            ->whereIn('status', ['terdaftar', 'hadir'])
            ->get();

        // 2. Ambil 3 inisial pertama
        $avatarList = $pendaftar->take(3)->map(function($reg) {
            $nama = $reg->user->name ?? 'P';
            $kata = explode(' ', trim($nama));
            return strtoupper(substr($kata[0], 0, 1) . (isset($kata[1]) ? substr($kata[1], 0, 1) : ''));
        })->toArray();

        // 3. Hitung sisa pendaftar lainnya
        $lainnya = max(0, $pendaftar->count() - 3);

        return [
            'status'   => ucfirst($e->status ?? 'draft'),
            'date'     => $e->start_at->translatedFormat('l, d M Y'),
            'title'    => $e->title,
            'terisi'   => $pendaftar->count(),
            'kuota'    => $e->quota,
            'image'    => empty($e->image) ? asset('images/logo-fomo.png') : (preg_match('~^https?://~i', $e->image) ? $e->image : asset('storage/' . preg_replace('~^/?storage/~', '', ltrim($e->image, '/')))),
            'avatars'  => $avatarList,
            'lainnya'  => $lainnya,
        ];
    })->toArray();

    // 5. Alat Host 
    $tools = [
        ['ikon' => 'baru',    'title' => 'Buat Kegiatan Baru',           'desc' => 'Siapkan informasi acara, jadwal, dan tiket kegiatanmu.', 'cta' => 'Mulai Buat Kegiatan', 'href' => route('penyelenggara.kegiatan-baru')],
        ['ikon' => 'qr',      'title' => 'Presensi Tiket',               'desc' => 'Akses pengelolaan presensi dan validasi tiket peserta.', 'cta' => 'Buka Absen Web',      'href' => route('penyelenggara.peserta')],
        ['ikon' => 'peserta', 'title' => 'Kelola Peserta & Export Data', 'desc' => 'Lihat daftar peserta dan akses fitur ekspor data.', 'cta' => 'Buka Daftar Peserta', 'href' => route('penyelenggara.peserta')],
    ];

    $persen = fn ($a, $b) => $b > 0 ? round($a / $b * 100) : 0;
    $barWidth = fn ($a, $b) => max(0, min(100, $persen($a, $b)));
    $namaHost = auth()->user()->name ?? 'Penyelenggara';
    $fallback = asset('images/logo-fomo.png');

    // Lokasi file maskot Tiki: public/images/tiki.png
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
        @keyframes fadeUp    { from { opacity:0; transform:translateY(14px); } to { opacity:1; transform:translateY(0); } }
        @keyframes fadeIn    { from { opacity:0; }                            to { opacity:1; } }
        @keyframes popIn     { from { opacity:0; transform:scale(.94); }      to { opacity:1; transform:scale(1); } }
        @keyframes slideDown { from { opacity:0; transform:translateY(-8px); } to { opacity:1; transform:translateY(0); } }

        .anim-fade-up    { animation: fadeUp .55s cubic-bezier(.22,1,.36,1) both; }
        .anim-fade-in    { animation: fadeIn .35s ease both; }
        .anim-pop-in     { animation: popIn .35s cubic-bezier(.22,1,.36,1) both; }
        .anim-slide-down { animation: slideDown .22s cubic-bezier(.22,1,.36,1) both; }

        .stagger-1 { animation-delay: .05s; } .stagger-2 { animation-delay: .12s; }
        .stagger-3 { animation-delay: .19s; } .stagger-4 { animation-delay: .26s; }
        .stagger-5 { animation-delay: .33s; }

        .card-lift { transition: transform .25s cubic-bezier(.22,1,.36,1), box-shadow .25s ease; will-change: transform; }
        .card-lift:hover { transform: translateY(-3px); box-shadow: 0 10px 24px rgba(114,0,17,.10); }

        .btn-press { transition: transform .15s ease, background-color .2s ease; }
        .btn-press:active { transform: scale(.96); }

        .progress-fill { transition: width .8s cubic-bezier(.22,1,.36,1); }

        @media (prefers-reduced-motion: reduce) {
            .anim-fade-up, .anim-fade-in, .anim-pop-in, .anim-slide-down,
            .card-lift, .btn-press, .progress-fill {
                animation: none !important; transition: none !important;}}

        .membership-reveal {
            opacity: 1;
            transform: none;
            transition: opacity .6s cubic-bezier(.22,1,.36,1), transform .6s cubic-bezier(.22,1,.36,1);
        }
        .membership-reveal.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        .membership-card {
            opacity: 1;
            transform: none;
            transition: opacity .55s cubic-bezier(.22,1,.36,1), transform .55s cubic-bezier(.22,1,.36,1);
            transition-delay: var(--delay, 0ms);
        }
        .membership-reveal.is-visible .membership-card {
            opacity: 1;
            transform: translateY(0) scale(1);
        }

        @media (prefers-reduced-motion: reduce) {
            .membership-reveal,
            .membership-card {
                opacity: 1 !important;
                transform: none !important;
                transition: none !important;
            }
        }

        /* ================= MODERN BURGUNDY DASHBOARD ================= */
        .host-dashboard-hero { position:relative; isolation:isolate; overflow:hidden; display:grid; grid-template-columns:minmax(0,1fr) minmax(0,.48fr); align-items:center; gap:24px; padding:36px 40px; border:1px solid #EBC7D0; border-radius:26px; background:linear-gradient(110deg,#FFF5F5 0%,#FFDEE2 70%,#EFC0CD 100%); box-shadow:0 10px 30px rgba(117,0,15,.06); }
        .host-hero-copy { position:relative; z-index:1; min-width:0; }
        .host-eyebrow,.host-kicker { display:block; font-size:10px; font-weight:800; letter-spacing:.14em; color:#9B2C4A; }
        .host-dashboard-hero h1 { margin-top:12px; font-size:clamp(25px,3vw,40px); line-height:1.2; font-weight:800; letter-spacing:-.035em; color:#75000F; overflow-wrap:anywhere; }
        .host-dashboard-hero p { margin-top:14px; max-width:610px; color:#8A3C55; font-size:14px; line-height:1.8; }
        .host-hero-actions { display:flex; align-items:center; flex-wrap:wrap; gap:12px; margin-top:24px; }
        .host-primary-button,.host-secondary-button,.host-pending { display:inline-flex; align-items:center; justify-content:center; gap:9px; padding:12px 20px; border-radius:999px; font-size:12px; font-weight:700; }
        .host-primary-button { color:white; background:#75000F; box-shadow:0 5px 14px rgba(117,0,15,.16); }
        .host-primary-button:hover { background:#52000A; }
        .host-secondary-button,.host-pending { border:1px solid #D9A0AD; background:rgba(255,255,255,.65); color:#75000F; }
        .host-secondary-button:hover { background:white; }
        .host-hero-art svg { width:100%; max-width:310px; margin:auto; display:block; }
        .host-section-heading { display:flex; align-items:end; justify-content:space-between; gap:12px; margin-bottom:-16px; }
        .host-section-heading h2 { margin-top:6px; font-size:23px; font-weight:800; letter-spacing:-.025em; color:#75000F; }
        .host-section-heading p { margin-top:4px; font-size:12px; color:#9B2C4A; }
        .host-stat-card,.host-event-card,.host-tool-card { border:1px solid #F1DFE3; box-shadow:0 7px 22px rgba(117,0,15,.055); }
        .host-stat-number { font-size:clamp(23px,2.4vw,34px); color:#75000F; }
        .host-stat-unit { font-size:12px; font-weight:600; color:#9B2C4A; }
        .host-stat-card > div:first-child { min-height:116px; gap:10px; }
        .host-stat-card > div:first-child > div:first-child { min-width:0; }
        .host-stat-card > div:first-child > div:first-child > p:first-child { font-size:12px; font-weight:600; }
        .host-stat-card > div:last-child { border-top:1px solid #F1DFE3; min-height:43px; border-radius:0 0 16px 16px; flex-wrap:wrap; gap:6px; }
        .host-small-button { display:inline-flex; align-items:center; padding:8px 13px; background:#FFF0F2; border:1px solid #EBC7D0; border-radius:999px; color:#75000F; font-size:11px; font-weight:700; }
        .host-small-button:hover { background:#FFDEE2; }
        .host-tool-card { transition:transform .2s,box-shadow .2s; }
        .host-tool-card:hover { transform:translateY(-3px); box-shadow:0 12px 25px rgba(117,0,15,.1); }
        #section-membership .membership-card { border:1px solid #EBC7D0; }
        #section-membership li { font-size:12px; }
        @media(max-width:767px) { .host-dashboard-hero { grid-template-columns:minmax(0,1fr); padding:24px 20px; gap:12px; border-radius:20px; } .host-hero-art svg { max-width:180px; } .host-dashboard-hero p { font-size:12px; } .host-hero-actions { margin-top:18px; } .host-primary-button,.host-secondary-button,.host-pending { padding:10px 13px; font-size:11px; } .host-section-heading h2 { font-size:20px; } .host-stat-card > div:first-child { min-height:90px; } .host-section-heading { margin-bottom:-16px; } }
        @media(prefers-reduced-motion:reduce) { .host-tool-card { transition:none; } }

        /* Compact Horizontal Statistics & Revenue */
        .revenue-welcome { display:flex; align-items:center; justify-content:space-between; gap:20px; }
        .revenue-welcome h1 { font-size:clamp(23px,2.6vw,32px); font-weight:800; letter-spacing:-.035em; color:#75000F; overflow-wrap:anywhere; }
        .revenue-welcome p { color:#79545C; font-size:14px; margin-top:6px; }
        .revenue-welcome .host-primary-button,.revenue-welcome .host-pending { flex-shrink:0; box-shadow:none; }
        .revenue-layout { display:grid; grid-template-columns:minmax(0,3fr) minmax(0,2fr); gap:20px; align-items:center; }
        .revenue-panel,.revenue-stat { border:1px solid #EBDDE0; background:#fff; border-radius:16px; min-width:0; }
        .revenue-panel { padding:16px; display:flex; flex-direction:column; gap:5px; }
        .revenue-header,.revenue-stat-head { display:flex; align-items:center; justify-content:space-between; gap:6px; }
        .revenue-header { flex-wrap:wrap; }
        .revenue-header h2 { font-size:15px; font-weight:750; color:#75000F; }
        .revenue-header select { background:#fff; color:#75000F; border:1px solid #EBDDE0; border-radius:8px; padding:6px 8px; font-size:11px; max-width:100%; }
        .revenue-caption { font-size:11px; color:#79545C; }
        .revenue-total { font-size:clamp(19px,2vw,25px); color:#75000F; font-weight:800; letter-spacing:-.025em; overflow-wrap:anywhere; }
        .revenue-chart-wrap { width:100%; min-width:0; height:158px; }
        #revenueChart { display:block; width:100%; height:100%; overflow:visible; }
        #revenueChart text { font-family:inherit; }
        #revenueChart .revenue-point { cursor:pointer; outline:none; }
        #revenueChart .revenue-point:focus,#revenueChart .revenue-point:hover { stroke-width:4; }
        .revenue-legend { display:flex; align-items:center; gap:6px; color:#79545C; font-size:11px; }
        .revenue-legend span { width:16px; height:2px; background:#75000F; border-radius:3px; }
        .revenue-empty { display:grid; place-items:center; min-height:140px; text-align:center; padding:12px; color:#79545C; font-size:12px; background:#FFF5F5; border-radius:12px; }
        .revenue-summary { min-width:0; display:grid; gap:12px; }
        .revenue-summary h2 { font-size:18px; font-weight:750; color:#75000F; }
        .revenue-stats { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:12px; align-items:stretch; }
        .revenue-stat { padding:14px; display:flex; flex-direction:column; justify-content:flex-start; gap:8px; color:#75000F; min-height:132px; }
        .revenue-stat-head { flex-wrap:wrap; align-items:center; }
        .revenue-stat-head p { font-size:12px; font-weight:600; }
        .revenue-stat-value { font-size:clamp(18px,1.65vw,24px); line-height:1.2; font-weight:800; letter-spacing:-.025em; overflow-wrap:anywhere; }
        .revenue-stat:last-child .revenue-stat-value { font-size:clamp(15px,1.4vw,21px); }
        .revenue-stat-value small { font-size:11px; font-weight:600; letter-spacing:0; }
        .revenue-stat-note { font-size:11px; color:#79545C; line-height:1.4; }
        .revenue-icon { display:grid; place-items:center; width:30px; height:30px; flex-shrink:0; border-radius:8px; background:#FFDEE2; color:#75000F; }
        .revenue-stat-primary { background:#FFFFFF; border-color:#EBDDE0; color:#75000F; position:relative; z-index:10; }
        .revenue-stat-primary .revenue-stat-note { color:#79545C; }
        .revenue-stat-primary #tombolKalender,.revenue-stat-primary #panelKalender { color:#75000F; }
        .revenue-stat-primary #tombolKalender { width:30px; height:30px; }
        .revenue-stat-primary #panelKalender { background:#fff; left:0; right:auto; }
        @media(max-width:1100px) { .revenue-layout { grid-template-columns:minmax(0,1fr); gap:16px; } .revenue-stat-value { font-size:23px; } .revenue-stat:last-child .revenue-stat-value { font-size:20px; } }
        @media(max-width:600px) { .revenue-welcome { align-items:flex-start; flex-direction:column; gap:14px; } .revenue-welcome .host-primary-button,.revenue-welcome .host-pending { width:100%; } .revenue-stats { grid-template-columns:repeat(2,minmax(0,1fr)); gap:10px; } .revenue-stat:last-child { grid-column:1/-1; min-height:0; } .revenue-stat { padding:12px; min-height:112px; } .revenue-panel { padding:14px; } }
        @media(max-width:380px) { .revenue-stat-primary #panelKalender { left:-60px; } }


        /* FOMO organizer profile banner — Tiki on the left */
        .fomo-profile-banner {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            display: grid;
            grid-template-columns: clamp(230px, 30%, 350px) minmax(0, 1fr);
            align-items: center;
            gap: 30px;
            min-height: 232px;
            padding: 12px 40px 12px 18px;
            border-radius: 20px;
            color: #fff;
            background: linear-gradient(115deg, #52000A 0%, #75000F 58%, #9B2C4A 100%);
            box-shadow: 0 8px 22px #75000f18;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .fomo-profile-banner::before {
            content: "";
            position: absolute;
            z-index: -1;
            inset: -80% 65% -80% -20%;
            border-radius: 50%;
            background: #BF5270;
            opacity: .16;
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
            height: 208px;
            object-fit: contain;
            animation: fomo-float 3.5s ease-in-out infinite;
            filter: drop-shadow(0 8px 10px rgba(40, 0, 8, .18));
        }
        .fomo-profile-info { min-width: 0; padding: 18px 0; }
        .fomo-profile-info .fomo-greeting {
            font-size: clamp(13px, 1.3vw, 17px);
            font-weight: 500;
            letter-spacing: .015em;
            color: #FFDEE2;
        }
        .fomo-profile-info h1 {
            font-family: 'Manrope', 'Plus Jakarta Sans', sans-serif;
            font-size: clamp(28px, 3.5vw, 46px);
            font-weight: 700;
            line-height: 1.12;
            letter-spacing: -.025em;
            overflow-wrap: anywhere;
            margin: 6px 0 9px;
            color: #fff;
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
            margin-top: 15px;
            padding: 7px 13px;
            border-radius: 999px;
            background: #FFF5F5;
            color: #75000F;
            font-size: 12px;
            font-weight: 700;
        }
        .fomo-verified svg { width: 21px; height: 21px; flex: none; }
        .fomo-verified-check { stroke-dasharray: 24; animation: fomo-check .7s ease-out both; }
        @keyframes fomo-float { 0%,100% {transform:translateY(2px)} 50% {transform:translateY(-5px)} }
        @keyframes fomo-check { from {stroke-dashoffset:24} to {stroke-dashoffset:0} }
        @media (max-width: 767px) {
            .fomo-profile-banner { grid-template-columns: minmax(100px, 35%) minmax(0, 1fr); gap: 12px; padding: 16px 18px; min-height: 170px; }
            .fomo-mascot { height: 145px; }
            .fomo-profile-info { padding: 8px 0; }
            .fomo-profile-info h1 { font-size: clamp(21px, 4vw, 30px); }
            .fomo-profile-info .fomo-greeting { font-size: 12px; }
            .fomo-profile-info .fomo-email { font-size: 11px; }
            .fomo-verified { font-size: 10px; padding: 5px 8px; margin-top: 10px; }
            .fomo-verified svg { width: 16px; height: 16px; }
        }
        @media (max-width: 380px) {
            .fomo-profile-banner { grid-template-columns: minmax(75px, 32%) minmax(0, 1fr); padding: 12px; gap: 8px; }
            .fomo-mascot { height: 115px; }
            .fomo-profile-info h1 { font-size: 20px; }
        }
        @media (prefers-reduced-motion: reduce) { .fomo-mascot,.fomo-verified-check { animation: none; } }


        /* Compact dashboard revision */
        .fomo-profile-banner { max-width: 960px; margin-inline: auto; grid-template-columns: clamp(155px, 30%, 245px) minmax(0, 1fr); min-height: 180px; padding: 12px 30px 12px 12px; gap: 20px; }
        .fomo-mascot { height: 164px; }
        .fomo-profile-info { padding: 8px 0; }
        .fomo-profile-info h1 { font-size: clamp(26px, 3vw, 38px); }
        .fomo-profile-info .fomo-greeting { font-size: 14px; }
        .fomo-profile-info .fomo-email { font-size: 13px; }
        .fomo-verified { margin-top: 10px; }
        .revenue-layout { grid-template-columns: minmax(0,1fr); gap: 16px; align-items: start; }
        .revenue-stats { grid-template-columns: repeat(3,minmax(0,1fr)); gap: 16px; }
        .revenue-stat { min-height: 150px; padding: 18px; gap: 10px; border-radius: 18px; }
        .revenue-stat-head { flex-wrap: nowrap; }
        .revenue-stat-head p { font-size: 14px; }
        .revenue-stat-value { font-size: 28px; }
        .revenue-stat:last-child .revenue-stat-value { font-size: clamp(21px,2.1vw,28px); }
        .revenue-stat-note { font-size: 12px; }
        .revenue-stat-primary #panelKalender { left: auto; right: 0; }
        @media(min-width:768px) and (max-width:1000px) { .revenue-stat-primary #panelKalender { left: -100px; right: auto; } }
        .revenue-panel { padding: 18px 20px; }
        .revenue-chart-wrap { height: 180px; }
        .host-event-grid { grid-template-columns: repeat(auto-fill,minmax(min(100%,280px),1fr)); max-width: 840px; }
        .host-event-card { padding: 0; overflow: hidden; display: flex; flex-direction: column; }
        .host-event-poster { display: block; width: 100%; aspect-ratio: 16/9; object-fit: cover; background: #FFDEE2; }
        .host-event-content { padding: 16px; flex: 1; display: flex; flex-direction: column; }
        .host-event-content > .host-event-bottom { margin-top: 14px; padding-top: 14px; }
        #section-membership .membership-grid { max-width: 780px; margin-inline: auto; gap: 18px; }
        #section-membership .membership-card { padding: 20px; }
        #section-membership .membership-card ul { margin-top: 14px; }
        #section-membership .membership-card li { font-size: 11px; margin-top: 5px; line-height: 1.45; }
        #section-membership .membership-card button { margin-top: 14px; }
        @media(max-width:767px) {
            .fomo-profile-banner { grid-template-columns: minmax(90px,34%) minmax(0,1fr); min-height: 150px; padding: 12px 16px; gap: 12px; }
            .fomo-mascot { height: 135px; }
            .fomo-profile-info h1 { font-size: clamp(20px,4vw,30px); }
            .fomo-profile-info .fomo-greeting,.fomo-profile-info .fomo-email { font-size: 11px; }
            .revenue-stats { gap: 10px; }
            .revenue-stat { min-height: 125px; padding: 12px; }
            .revenue-stat-head p { font-size: 12px; }
            .revenue-stat-value { font-size: 23px; }
            .revenue-stat-note { font-size: 11px; }
            .revenue-stat-primary #panelKalender { right: auto; left: 0; }
        }
        @media(max-width:600px) {
            .revenue-stats { grid-template-columns: repeat(2,minmax(0,1fr)); }
            .revenue-stat:last-child { grid-column: 1/-1; min-height: 100px; }
            .revenue-panel { padding: 14px; }
            .revenue-stat-primary #panelKalender { left: -55px; }
            .host-event-grid { grid-template-columns: minmax(0,1fr); }
        }

        /* Final: three compact horizontal KPIs, revenue chart on the right. */
        .revenue-layout { grid-template-columns: minmax(0, 1.85fr) minmax(0, 1fr); align-items: start; gap: 20px; }
        .revenue-summary { gap: 14px; }
        .revenue-summary h2 { font-size: 21px; font-weight: 750; }
        .revenue-stats { grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; }
        .revenue-stat { min-height: 142px; height: auto; padding: 15px; gap: 9px; border-radius: 18px; }
        .revenue-stat-head { flex-wrap: nowrap; gap: 6px; }
        .revenue-stat-head p { font-size: 13px; }
        .revenue-stat-value { font-size: clamp(22px, 2vw, 30px); }
        .revenue-stat:last-child .revenue-stat-value { font-size: clamp(18px, 1.7vw, 26px); }
        .revenue-stat-note { font-size: 11px; line-height: 1.5; }
        .revenue-panel { padding: 14px 16px; gap: 5px; border-radius: 18px; }
        .revenue-header h2 { font-size: 16px; }
        .revenue-total { font-size: 25px; }
        .revenue-chart-wrap { height: 125px; margin-top: 3px; }
        .revenue-stat-primary #panelKalender { left: 0; right: auto; }

        /* Banner only: Manrope and a dedicated account status area. */
        .fomo-profile-banner { width: 100%; max-width: 1060px; grid-template-columns: minmax(135px, 220px) minmax(0,1fr) auto; min-height: 180px; gap: 24px; padding: 12px 28px 12px 16px; font-family: 'Manrope', 'Plus Jakarta Sans', sans-serif; }
        .fomo-mascot { height: 164px; }
        .fomo-profile-info h1 { font-size: clamp(25px, 3vw, 38px); font-weight: 800; letter-spacing: -.045em; }
        .fomo-profile-info .fomo-greeting { font-weight: 600; }
        .fomo-banner-status { align-self: center; border-left: 1px solid rgba(255,255,255,.25); padding-left: 22px; min-width: 0; }
        .fomo-status-label { font-size: 11px; font-weight: 600; color: #FFDEE2; }
        .fomo-banner-status .fomo-verified { margin-top: 8px; max-width: 100%; white-space: normal; }
        .fomo-banner-status .is-pending { background: #FFF5F5; color: #75000F; }
        @media (max-width: 1100px) {
            .revenue-layout { grid-template-columns: minmax(0,1fr); gap: 16px; }
            .revenue-stat { min-height: 130px; }
            .revenue-chart-wrap { height: 150px; }
        }
        @media (max-width: 767px) {
            .fomo-profile-banner { grid-template-columns: minmax(90px,34%) minmax(0,1fr); gap: 8px 12px; padding: 16px; min-height: 150px; }
            .fomo-mascot-stage { grid-row: 1 / 3; }
            .fomo-mascot { height: 150px; }
            .fomo-profile-info { padding: 0; }
            .fomo-profile-info h1 { font-size: clamp(20px,4vw,30px); }
            .fomo-banner-status { grid-column: 2; border: 0; padding: 0; }
            .fomo-status-label { display: none; }
            .fomo-banner-status .fomo-verified { margin-top: 0; }
        }
        @media (max-width: 600px) {
            .revenue-stats { grid-template-columns: repeat(2,minmax(0,1fr)); gap: 10px; }
            .revenue-stat { min-height: 115px; padding: 12px; }
            .revenue-stat-head p { font-size: 12px; }
            .revenue-stat:last-child { grid-column: 1/-1; min-height: 100px; }
            .revenue-stat-primary #panelKalender { left: -55px; }
        }
        @media (max-width: 380px) { .fomo-mascot { height: 120px; } .fomo-profile-banner { padding: 12px; } }

        /* Reference layout: full-width banner, verification below email. */
        .fomo-profile-banner { max-width: none; grid-template-columns: clamp(200px, 28%, 350px) minmax(0,1fr); min-height: 232px; padding: 12px 40px 12px 18px; gap: 30px; }
        .fomo-mascot-stage { grid-row: auto; }
        .fomo-mascot { height: 208px; }
        .fomo-profile-info { padding: 12px 0; }
        .fomo-profile-info h1 { font-size: clamp(28px,3.5vw,46px); }
        .fomo-profile-info .fomo-greeting { font-size: clamp(13px,1.3vw,17px); }
        .fomo-profile-info .fomo-email { font-size: clamp(12px,1.15vw,15px); }
        .fomo-profile-info .fomo-verified { margin-top: 14px; }
        /* Keep statistics and chart side by side on desktop. */
        .revenue-chart-wrap { height: 158px; }
        @media (max-width:767px) {
            .fomo-profile-banner { grid-template-columns: minmax(90px,34%) minmax(0,1fr); min-height: 150px; padding: 16px; gap: 12px; }
            .fomo-mascot { height: 145px; }
            .fomo-profile-info { padding: 0; }
            .fomo-profile-info h1 { font-size: clamp(20px,4vw,30px); }
            .fomo-profile-info .fomo-greeting,.fomo-profile-info .fomo-email { font-size: 11px; }
            .fomo-profile-info .fomo-verified { margin-top: 10px; }
        }
        @media (max-width:380px) { .fomo-mascot { height: 115px; } .fomo-profile-banner { padding: 12px; } }

        /* Revenue popup: three compact cards only on the dashboard. */
        .revenue-layout { grid-template-columns: minmax(0,1fr); gap: 0; align-items: start; }
        .revenue-stats { grid-template-columns: repeat(3,minmax(0,1fr)); gap: 16px; align-items: stretch; }
        .revenue-stat { min-height: 140px; padding: 16px 20px; gap: 8px; }
        .revenue-trigger { appearance: none; cursor: pointer; font: inherit; text-align: left; width: 100%; transition: border-color .2s, box-shadow .2s; }
        .revenue-trigger:hover { border-color: #75000F; box-shadow: 0 4px 14px #75000F14; }
        .revenue-trigger:focus-visible,.revenue-close:focus-visible { outline: 2px solid #75000F; outline-offset: 3px; }
        .revenue-trigger-label { font-size: 13px; font-weight: 600; }
        .revenue-trigger-link { font-size: 12px; font-weight: 700; color: #75000F; margin-top: auto; }
        .revenue-trigger-link span { margin-left: 4px; }
        .revenue-dialog { position: fixed; inset: 0; margin: auto; width: min(700px,calc(100% - 32px)); max-height: calc(100dvh - 32px); overflow: auto; padding: 0; border: 1px solid #EBDDE0; border-radius: 20px; background: white; color: #4A0510; box-shadow: 0 24px 70px #4A051033; font-family: 'Plus Jakarta Sans',sans-serif; }
        .revenue-dialog:not([open]) { display: none; }
        .revenue-dialog[open] { animation: popIn .22s ease-out both; }
        .revenue-dialog::backdrop { background: rgba(35,0,8,.48); backdrop-filter: blur(4px); }
        .revenue-dialog-inner { padding: 24px; }
        .revenue-modal-header { display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; margin-bottom: 20px; }
        .revenue-modal-header h2 { font-size: 22px; font-weight: 800; color: #75000F; }
        .revenue-modal-header p { font-size: 12px; color: #79545C; margin-top: 4px; }
        .revenue-close { width: 34px; height: 34px; flex: none; display: grid; place-items: center; background: #FFF0F2; border: 0; border-radius: 50%; font-size: 24px; line-height: 1; color: #75000F; cursor: pointer; }
        .revenue-dialog .revenue-panel { padding: 0; border: 0; box-shadow: none; gap: 8px; }
        .revenue-dialog .revenue-chart-wrap { height: 220px; margin-top: 8px; }
        .revenue-modal-footer { display: flex; justify-content: flex-end; border-top: 1px solid #EBDDE0; padding-top: 16px; margin-top: 20px; }
        @media(max-width:600px) {
            .revenue-stats { grid-template-columns: repeat(2,minmax(0,1fr)); gap: 10px; }
            .revenue-stat { padding: 12px; min-height: 115px; }
            .revenue-stat:last-child { grid-column: 1/-1; min-height: 105px; }
            .revenue-dialog-inner { padding: 16px; }
            .revenue-dialog .revenue-chart-wrap { height: 180px; }
            .revenue-modal-header h2 { font-size: 18px; }
        }
        @media(prefers-reduced-motion:reduce) { .revenue-dialog[open] { animation: none; } }
        /* Consistent FOMO statistics palette */
        .revenue-stat { background:#FFFFFF; border:1px solid #EBDDE0; color:#75000F; }
        .revenue-stat-head p,.revenue-trigger-label { color:#75000F; font-weight:600; }
        .revenue-stat-value { color:#75000F; font-weight:800; }
        .revenue-stat-note,.revenue-caption { color:#79545C; }
        .revenue-icon,.revenue-stat-primary #tombolKalender { width:36px; height:36px; border-radius:10px; background:#FFDEE2; color:#75000F; }
        .revenue-stat-primary #tombolKalender:hover { background:#FFC9CE; }
        .revenue-trigger:hover { border-color:#D9A0AD; box-shadow:0 5px 18px rgba(117,0,15,.06); }
        @media(max-width:600px) {
            .revenue-icon,.revenue-stat-primary #tombolKalender { width:30px; height:30px; }
        }
        /* Footer — konsisten dengan role tamu dan peserta */
        #footerFomo { background: #FFF5F5; font-family: 'Plus Jakarta Sans', sans-serif; }
        #footerFomo .footer-title { margin-bottom: 12px; color: #75000F; font-size: 14px; font-weight: 700; }
        #footerFomo .footer-links { display: flex; flex-direction: column; gap: 8px; }
        #footerFomo .footer-links a, #footerFomo .footer-links span { color: #9B2C4A; font-size: 12px; line-height: 1.7; transition: color .2s; }
        #footerFomo .footer-links a:hover { color: #75000F; text-decoration: underline; }
        @media (max-width: 767px) {
            #footerFomo .footer-title { margin-bottom: 15px; font-size: 13px; }
            #footerFomo .footer-links { gap: 11px; }
            #footerFomo .footer-links a, #footerFomo .footer-links span { font-size: 11px; }
        }
    </style>
</head>

<body class="flex min-h-screen flex-col bg-[#FFF5F5] font-['Plus_Jakarta_Sans'] text-[#4A0510] antialiased">
    @include('penyelenggara.navbar-penyelenggara', ['menuAktif' => 'beranda'])

    <main class="mx-auto w-full max-w-[1440px] flex-1 space-y-8 px-4 py-6 sm:space-y-10 sm:px-8 sm:py-8 lg:px-12">

        {{-- ALERT AKSES DIBATASI --}}
        @if (session('error'))
            <div class="mb-6 flex items-start gap-3 rounded-2xl bg-[#75000F] p-4 text-white shadow-md sm:items-center">
                <svg class="h-5 w-5 shrink-0 opacity-90" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                <div>
                    <p class="text-xs font-bold tracking-wide">Akses Dibatasi</p>
                    <p class="mt-1 text-[11px] font-medium leading-relaxed text-white/80">{{ session('error') }}</p>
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
        <section class="fomo-profile-banner" aria-label="Profil penyelenggara">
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
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="#75000F" d="M12 1l4 2 4 1 1 4 2 4-2 4-1 4-4 1-4 2-4-2-4-1-1-4-2-4 2-4 1-4 4-1z"/><path class="fomo-verified-check" d="m7 12 3 3 7-7" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        Terverifikasi
                    @else
                        Belum Terverifikasi
                    @endif
                </span>
            </div>
        </section>

        {{-- COMPACT HORIZONTAL STATISTICS & REVENUE --}}
        <section class="revenue-layout" aria-label="Ringkasan performa penyelenggara">
            <div class="revenue-summary">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <h2>Ringkasan Kegiatan</h2>
                    @if ($bannerVerified)
                        <a href="{{ route('penyelenggara.kegiatan-baru') }}" class="host-primary-button"><span aria-hidden="true">+</span> Buat Kegiatan Baru</a>
                    @endif
                </div>
                <div class="revenue-stats">
                    <article class="revenue-stat revenue-stat-primary">
                        <div class="revenue-stat-head"><p>Kegiatan Aktif</p>
                        <div class="relative">
                            <button type="button" id="tombolKalender" aria-label="Buka kalender" aria-expanded="false"
                                    class="btn-press flex h-9 w-9 items-center justify-center rounded-full bg-[#FFDEE2] transition hover:bg-[#ffd3d3]">
                                {!! $ikon('kalender', 'h-4 w-4') !!}
                            </button>
                        
                            {{-- Panel Kalender (z-50) --}}
                            <div id="panelKalender"
                                 class="anim-slide-down absolute right-0 top-11 z-50 hidden w-[264px] max-w-[calc(100vw-2rem)] rounded-2xl border border-[#75000F]/10 bg-white p-4 shadow-xl">
                                <div class="flex items-center justify-between">
                                    <button type="button" id="bulanPrev" aria-label="Bulan sebelumnya"
                                            class="btn-press flex h-7 w-7 items-center justify-center rounded-full text-lg leading-none hover:bg-[#FFDEE2]">‹</button>
                                    <p id="judulBulan" class="text-xs font-bold"></p>
                                    <button type="button" id="bulanNext" aria-label="Bulan berikutnya"
                                            class="btn-press flex h-7 w-7 items-center justify-center rounded-full text-lg leading-none hover:bg-[#FFDEE2]">›</button>
                                </div>
                                <div class="mt-3 grid grid-cols-7 text-center text-[10px] font-semibold text-[#75000F]/60">
                                    <span>Sen</span><span>Sel</span><span>Rab</span><span>Kam</span>
                                    <span>Jum</span><span>Sab</span><span>Min</span>
                                </div>
                                <div id="gridTanggal" class="mt-1 grid grid-cols-7 place-items-center gap-y-1 text-[11px]"></div>
                            </div>
                        </div>
                        </div>
                        <p class="revenue-stat-value">{{ $stats['aktif'] }} <small>Kegiatan</small></p>
                        <p class="revenue-stat-note">{{ $todayEvent ? 'Ada kegiatan terjadwal hari ini' : 'Tidak ada kegiatan terjadwal hari ini' }}</p>
                    </article>
                    <article class="revenue-stat">
                        <div class="revenue-stat-head"><p>Total Peserta</p><span class="revenue-icon">{!! $ikon('peserta', 'h-5 w-5') !!}</span></div>
                        <p class="revenue-stat-value">{{ $stats['peserta'] }} <small>Orang</small></p>
                        <p class="revenue-stat-note">Pendaftaran seluruh kegiatan</p>
                    </article>
                    <button type="button" id="openRevenue" class="revenue-stat revenue-trigger" aria-haspopup="dialog" aria-controls="revenueModal">
                        <span class="revenue-stat-head"><span class="revenue-trigger-label">Total Pendapatan</span><span class="revenue-icon">{!! $ikon('dompet', 'h-5 w-5') !!}</span></span>
                        <span class="revenue-stat-value">{{ $incomeAvailable ? 'Rp ' . number_format($stats['pendapatan'], 0, ',', '.') : '—' }}</span>
                        <span class="revenue-stat-note">{{ $incomeAvailable ? 'Seluruh pembayaran berhasil ' : 'Data pembayaran belum tersedia' }}</span>
                        <span class="revenue-trigger-link">Lihat grafik <span aria-hidden="true">↗</span></span>
                    </button>
                </div>
                <p class="revenue-caption">Ringkasan seluruh kegiatan komunitasmu.</p>
            </div>

        </section>

        {{-- KEGIATAN HARI INI --}}
        @if ($todayEvent)
        <section class="anim-fade-up stagger-3 card-lift relative z-0 flex flex-col gap-5 rounded-[20px] bg-white p-5 shadow-[0_1px_2px_rgba(0,0,0,0.05)] sm:flex-row sm:items-center sm:gap-8 sm:p-8">
            <div class="relative h-[160px] w-full shrink-0 overflow-hidden rounded-xl bg-[#FFDEE2] sm:h-[160px] sm:w-[160px]">
                <img src="{{ $todayEvent['image'] }}" alt="{{ $todayEvent['title'] }}"
                     class="h-full w-full object-cover transition-transform duration-500 hover:scale-105"
                     onerror="this.onerror=null;this.src='{{ $fallback }}';">
                <span class="absolute bottom-2 left-2 inline-flex items-center gap-1 rounded-full bg-black/55 px-2.5 py-1 text-[9px] font-medium text-white backdrop-blur">
                    {!! $ikon('pin', 'h-2.5 w-2.5', '2') !!}
                    {{ $todayEvent['badge'] }}
                </span>
            </div>

            <div class="min-w-0 flex-1">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-[#FFDEE2] px-2.5 py-1 text-[9px] font-semibold">
                    <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-[#75000F]"></span>
                    Berlangsung Hari Ini
                </span>

                <h2 class="mt-2 text-xl font-extrabold leading-snug tracking-tight text-[#75000F] sm:text-2xl">{{ $todayEvent['title'] }}</h2>

                <div class="mt-2 flex flex-col gap-y-1.5 text-[11px] text-[#75000F]/80 sm:flex-row sm:gap-x-5">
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
                    <div class="flex justify-between text-[10px] font-semibold">
                        <span>Progres Pendaftaran Peserta</span>
                        <span>{{ $todayEvent['terisi'] }} / {{ $todayEvent['kuota'] }} Peserta</span>
                    </div>
                    <div class="mt-1.5 h-2 w-full overflow-hidden rounded-full bg-[#FFDEE2]">
                        <div class="progress-fill h-full rounded-full bg-[#75000F]"
                             style="width: {{ $barWidth($todayEvent['terisi'], $todayEvent['kuota']) }}%"></div>
                    </div>
                </div>

                <button type="button" id="tombolCheckin"
                        class="btn-press mt-4 inline-flex items-center gap-2 rounded-full bg-[#75000F] px-5 py-2.5 text-xs font-semibold text-white transition hover:bg-[#52000A]">
                    {!! $ikon('cek', 'h-3.5 w-3.5') !!}
                    Lihat Ringkasan Check-in
                </button>
            </div>
        </section>
        @endif

        {{-- KEGIATAN KAMU --}}
        <section class="anim-fade-up stagger-4 relative z-0">
            <div class="mb-3 flex items-end justify-between gap-4">
                <h2 class="text-xl font-extrabold tracking-tight text-[#75000F] sm:text-2xl">Kegiatan Kamu</h2>
                <a href="{{ route('penyelenggara.kegiatan') }}" class="text-[11px] font-semibold text-[#75000F] hover:underline">
                    Lihat Semua Kegiatan →
                </a>
            </div>

            <div class="host-event-grid grid gap-4 sm:gap-5">
                @forelse ($events as $event)
                    <article class="host-event-card card-lift rounded-2xl bg-white">
                        <img src="{{ $event['image'] }}" alt="{{ $event['title'] }}"
                                 class="host-event-poster"
                                 onerror="this.onerror=null;this.src='{{ $fallback }}';">
                        <div class="host-event-content">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2 text-[9px]">
                                    <span class="rounded-full bg-[#FFDEE2] px-2 py-0.5 font-semibold">{{ $event['status'] }}</span>
                                    <span class="text-[#75000F]/70">{{ $event['date'] }}</span>
                                </div>
                                <h3 class="mt-2 text-base font-bold leading-snug break-words text-[#75000F]">{{ $event['title'] }}</h3>
                                <p class="mt-2 flex flex-wrap items-center gap-1.5 text-xs text-[#75000F]/70">
                                    {!! $ikon('tiket', 'h-3 w-3') !!}
                                    {{ $event['terisi'] }} / {{ $event['kuota'] }} Terdaftar
                                    ({{ $persen($event['terisi'], $event['kuota']) }}% Kuota)
                                </p>
                            </div>

                        <div class="mt-4 h-2 overflow-hidden rounded-full bg-[#FFDEE2]" aria-hidden="true"><div class="h-full rounded-full bg-[#75000F]" style="width: {{ $barWidth($event['terisi'], $event['kuota']) }}%"></div></div>
                        {{-- Bagian Bawah Card --}}
                        <div class="host-event-bottom flex flex-wrap items-center justify-between gap-3 border-t border-[#F1DFE3]">
                            <div class="flex items-center">
                                {{-- Avatar Pendaftar --}}
                                @if (count($event['avatars']) > 0)
                                    @foreach ($event['avatars'] as $i => $inisial)
                                        <span class="{{ $i ? '-ml-2' : '' }} flex h-6 w-6 items-center justify-center rounded-full border-2 border-white bg-[#FFC9CE] text-[9px] font-bold">
                                            {{ $inisial }}
                                        </span>
                                    @endforeach
                                    
                                    @if ($event['lainnya'] > 0)
                                        <span class="ml-1.5 text-[9px] text-[#75000F]/70">+{{ $event['lainnya'] }} lainnya</span>
                                    @endif
                                @else
                                    <span class="text-[9px] text-[#75000F]/70">Belum ada pendaftar</span>
                                @endif
                            </div>
                            <a href="{{ route('penyelenggara.kegiatan') }}" class="host-small-button">
                                Kelola Kegiatan
                            </a>
                        </div>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full rounded-2xl border border-dashed border-[#EBC7D0] bg-white p-8 text-center text-sm text-[#9B2C4A] shadow-sm">
                        Kamu belum membuat kegiatan apa pun.
                    </div>
                @endforelse
            </div>
        </section>

        {{-- PINTASAN ALAT HOST --}}
        <section class="anim-fade-up stagger-5 relative z-0">
            <div class="mb-4">
                <h2 class="text-xl font-extrabold tracking-tight text-[#75000F] sm:text-2xl">Pintasan Alat Host</h2>
                <p class="mt-1 text-[11px] text-[#75000F]/65">Akses fitur yang membantu pengelolaan kegiatanmu.</p>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-5 lg:grid-cols-3">
                @foreach ($tools as $tool)
                    {{-- Bungkus dengan tag <a> --}}
                    <a href="{{ $tool['href'] }}" class="host-tool-card flex flex-col rounded-2xl bg-white p-5">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#FFDEE2] text-[#75000F]">
                            {!! $ikon($tool['ikon'], 'h-[19px] w-[19px]') !!}
                        </div>
                        
                        <h3 class="mt-4 text-base font-bold leading-snug text-[#75000F]">{{ $tool['title'] }}</h3>
                        
                        <p class="mt-2 flex-1 text-xs leading-relaxed text-[#75000F]/70">{{ $tool['desc'] }}</p>
                        
                        {{-- Teks CTA (Call to Action) --}}
                        <div class="mt-4 inline-flex items-center text-xs font-bold text-[#75000F]">
                            {{ $tool['cta'] }} &rarr;
                        </div>
                    </a>
                @endforeach
            </div>
        </section>

     {{-- MEMBERSHIP PENYELENGGARA --}}
<section id="section-membership" class="membership-reveal relative z-0">

    {{-- Judul Membership --}}
    <div class="mx-auto mb-7 w-full max-w-[780px] text-center">
        <h2 class="text-xl font-extrabold tracking-tight text-[#75000F] sm:text-2xl">
            Upgrade Plan Penyelenggara
        </h2>
    </div>

    {{-- Data Benefit Membership --}}
    @php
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
    @endphp

    <div class="fomo-membership-grid mx-auto grid w-full max-w-[780px] grid-cols-1 gap-5 md:grid-cols-2">

        {{-- ================= CARD FREE ================= --}}
        <div class="membership-card card-lift flex flex-col rounded-2xl border border-[#EBC7D0] bg-white p-5"
             style="--delay: 0ms">

            <div class="flex items-center justify-between">
                <h3 class="text-lg font-extrabold text-[#75000F]">
                    FREE
                </h3>

                <span class="rounded-full bg-[#FFF0F1] px-3 py-1 text-[10px] font-semibold text-[#75000F]">
                    Plan Aktif
                </span>
            </div>

            <p class="mt-1 text-sm font-medium text-[#75000F]/70">
                Gratis
            </p>

            {{-- Harga Free --}}
            <div class="mt-4">
                <span class="text-3xl font-extrabold tracking-tight text-[#75000F]">
                    Rp0
                </span>
            </div>

            <p class="mt-3 text-xs leading-relaxed text-[#75000F]/70">
                Untuk penyelenggara yang baru memulai.
            </p>

            <div class="my-4 border-t border-[#EBC7D0]"></div>

            {{-- Benefit Free --}}
            <ul class="flex-1 space-y-3">

                @foreach ($freeFeatures as $feature)
                    <li class="flex items-start gap-2.5 text-xs leading-relaxed text-[#75000F]">

                        <svg class="mt-0.5 h-4 w-4 shrink-0"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2.5"
                             viewBox="0 0 24 24">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M5 13l4 4L19 7"/>

                        </svg>

                        <span>{{ $feature }}</span>
                    </li>
                @endforeach

            </ul>

            {{-- Tombol Free --}}
            <button type="button"
                    disabled
                    class="mt-6 w-full cursor-not-allowed rounded-full border border-[#EBC7D0] bg-[#FFF5F5] px-5 py-3 text-xs font-semibold text-[#75000F]/60">

                Plan Aktif

            </button>
        </div>


        {{-- ================= CARD PRO ================= --}}
        <div class="membership-card relative flex flex-col rounded-2xl bg-gradient-to-br from-[#75000F] to-[#9B2C4A] p-5 text-white shadow-md"
             style="--delay: 120ms">

            <div class="flex items-center justify-between">
                <h3 class="text-lg font-extrabold">
                    PRO
                </h3>

                <span class="rounded-full bg-white/15 px-3 py-1 text-[10px] font-semibold text-white">
                    PREMIUM
                </span>
            </div>

            <p class="mt-1 text-sm font-medium text-[#FFDEE2]">
                Premium
            </p>

            {{-- Harga Pro --}}
            <div class="mt-4 flex flex-wrap items-baseline gap-1">

                <span class="text-3xl font-extrabold tracking-tight">
                    Rp49.999
                </span>

                <span class="text-xs text-[#FFDEE2]">
                    / bulan
                </span>

            </div>

            <p class="mt-3 text-xs leading-relaxed text-[#FFDEE2]">
                Untuk penyelenggara yang ingin mengelola event secara lebih profesional.
            </p>

            <div class="my-4 border-t border-white/20"></div>

            {{-- Benefit Pro --}}
            <ul class="flex-1 space-y-3">

                @foreach ($proFeatures as $feature)
                    <li class="flex items-start gap-2.5 text-xs leading-relaxed text-white">

                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#FFDEE2]"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2.5"
                             viewBox="0 0 24 24">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M5 13l4 4L19 7"/>

                        </svg>

                        <span>{{ $feature }}</span>
                    </li>
                @endforeach

            </ul>

            {{-- Tombol Pro --}}
            <button type="button"
                    disabled
                    class="mt-6 w-full cursor-not-allowed rounded-full bg-white px-5 py-3 text-xs font-bold text-[#75000F]">

                Upgrade ke Pro (belum tersedia)

            </button>

        </div>

    </div>
</section></main>

    {{-- POPUP PENDAPATAN TIKET --}}
    <dialog id="revenueModal" class="revenue-dialog" aria-labelledby="revenueModalTitle">
        <div class="revenue-dialog-inner">
            <header class="revenue-modal-header">
                <div><h2 id="revenueModalTitle">Pendapatan Tiket</h2><p>Pantau pendapatan dari kegiatanmu.</p></div>
                <button type="button" id="closeRevenue" class="revenue-close" aria-label="Tutup grafik" autofocus>×</button>
            </header>
            <div class="revenue-panel">
                <div class="revenue-header">
                    <h2>Detail pendapatan</h2>
                    <select id="revenuePeriod" aria-label="Periode pendapatan" @disabled(!$incomeAvailable)>
                        <option value="week">1 Minggu</option>
                        <option value="month" selected>1 Bulan</option>
                        <option value="year">1 Tahun</option>
                    </select>
                </div>
                <p class="revenue-caption">Total pendapatan periode terpilih</p>
                <p id="revenueTotal" class="revenue-total" aria-live="polite">{{ $incomeAvailable ? 'Rp ' . number_format(array_sum(array_column($incomeBuckets['month'], 'value')), 0, ',', '.') : '—' }}</p>
                @if ($incomeAvailable)
                    <div class="revenue-chart-wrap">
                        <svg id="revenueChart" role="img" aria-label="Grafik garis pendapatan tiket" viewBox="0 0 360 180"></svg>
                    </div>
                    <p id="revenueDetail" class="revenue-caption" aria-live="polite">Pilih titik grafik untuk melihat nominal.</p>
                    <div class="revenue-legend"><span></span>Pembayaran berhasil (bruto)</div>
                    <noscript><p class="revenue-caption">Aktifkan JavaScript untuk melihat grafik.</p></noscript>
                @else
                    <div class="revenue-empty">Data pembayaran belum tersedia. Grafik akan muncul setelah skema pembayaran terhubung.</div>
                @endif
            </div>
            <footer class="revenue-modal-footer"><button type="button" id="doneRevenue" class="host-primary-button">Tutup</button></footer>
        </div>
    </dialog>


    {{-- POP-UP DETAIL CHECK-IN --}}
    @if ($todayEvent)
    <div id="modalCheckin" role="dialog" aria-modal="true" aria-label="Ringkasan check-in" class="fixed inset-0 z-[210] hidden items-center justify-center overflow-y-auto bg-black/50 backdrop-blur-sm px-4 py-6">
        <div class="anim-pop-in relative w-full max-w-lg rounded-2xl bg-white p-5 shadow-2xl sm:p-7">
            <button type="button" id="tutupCheckin" aria-label="Tutup pop-up"
                    class="btn-press absolute right-4 top-4 flex h-8 w-8 items-center justify-center rounded-full bg-[#FFDEE2] text-[#75000F] transition hover:bg-[#FFC9CE] sm:right-5 sm:top-5">✕</button>

            <div class="mb-6 pr-10">
                <span class="inline-flex rounded-full bg-[#FFDEE2] px-3 py-1 text-[10px] font-bold text-[#75000F]">KEGIATAN HARI INI</span>
                <h2 class="mt-3 text-xl font-extrabold text-[#75000F]">Kelola Absen & Check-in</h2>
                <p class="mt-1 text-xs text-[#75000F]/60">Data check-in belum terhubung pada dashboard. Buka Kelola Peserta untuk pengelolaan lebih lanjut.</p>
            </div>

            <div class="rounded-xl bg-[#FFF5F5] p-4">
                <h3 class="text-sm font-bold text-[#75000F]">{{ $todayEvent['title'] }}</h3>
                <p class="mt-2 text-xs text-[#75000F]/70">{{ $todayEvent['date'] }}</p>
                <p class="mt-1 text-xs text-[#75000F]/70">{{ $todayEvent['location'] }}</p>
            </div>

            <div class="mt-5 grid grid-cols-2 gap-3">
                <div class="rounded-xl border border-[#FFDEE2] p-4">
                    <p class="text-[11px] text-[#75000F]/60">Total Terdaftar</p>
                    <p class="mt-2 text-2xl font-extrabold text-[#75000F]">{{ $todayEvent['terisi'] }}</p>
                    <p class="text-[10px] text-[#75000F]/60">Peserta</p>
                </div>
                <div class="rounded-xl border border-[#FFDEE2] p-4">
                    <p class="text-[11px] text-[#75000F]/60">Sudah Check-in</p>
                    <p class="mt-2 text-2xl font-extrabold text-green-700">—</p>
                    <p class="text-[10px] text-[#75000F]/60">Peserta</p>
                </div>
            </div>

            <div class="mt-5">
                <div class="mb-2 flex justify-between text-xs font-semibold text-[#75000F]">
                    <span>Progres Kehadiran</span>
                    <span>Belum tersedia</span>
                </div>
                <div class="h-2.5 overflow-hidden rounded-full bg-[#FFDEE2]">
                    <div class="progress-fill h-full rounded-full bg-[#75000F]"
                         style="width: 0%"></div>
                </div>
            </div>

            <div class="mt-7 flex flex-wrap items-center justify-end gap-3">
                <a href="{{ route('penyelenggara.peserta') }}" class="host-small-button">Buka Kelola Peserta →</a>
                <button type="button" id="tombolSelesaiCheckin"
                        class="btn-press rounded-full bg-[#75000F] px-6 py-2.5 text-xs font-semibold text-white transition hover:bg-[#52000A]">
                    Selesai
                </button>
            </div>
        </div>
    </div>
    @endif

    {{-- FOOTER --}}
    @php
    $footerSocials = [
        'Instagram' => 'M7 3h10a4 4 0 014 4v10a4 4 0 01-4 4H7a4 4 0 01-4-4V7a4 4 0 014-4zM16 12a4 4 0 11-8 0 4 4 0 018 0zM17.5 6.5h.01',
        'TikTok'    => 'M14 3v13a4 4 0 11-4-4M14 3c0 4 3 6 7 6',
        'Email'     => 'M3 5h18v14H3zM3 6l9 7 9-7',
    ];
    @endphp
    <footer id="footerFomo" class="mt-8 border-t border-[#EBC7D0] bg-[#FFF5F5]">

        <div class="mx-auto max-w-[1800px] px-5 py-7 md:px-[7.5%] lg:py-10">
            <div class="grid grid-cols-2 gap-x-5 gap-y-6 lg:grid-cols-[2fr_1fr_1fr] lg:gap-12">

                <div class="col-span-2 lg:col-span-1">

                    <a href="{{ route('penyelenggara.dashboard') }}">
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
                        <li><a href="{{ route('penyelenggara.dashboard') }}">Beranda</a></li>
                        <li><a href="{{ route('penyelenggara.kegiatan') }}">Kegiatan Saya</a></li>
                        <li><a href="{{ route('penyelenggara.peserta') }}">Kelola Peserta</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="footer-title">Informasi</h3>
                    <ul class="footer-links">
                        <li><span>Bantuan</span></li>
                        <li><a href="#section-membership">Membership Penyelenggara</a></li>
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

        // POP-UP CHECK-IN (Diperbaiki dengan pengecekan if)
        const tombolCheckin        = document.getElementById('tombolCheckin');
        const modalCheckin         = document.getElementById('modalCheckin');
        const tutupCheckin         = document.getElementById('tutupCheckin');
        const tombolSelesaiCheckin = document.getElementById('tombolSelesaiCheckin');

        let checkinPreviousOverflow = '';
        if (tombolCheckin && modalCheckin) {
            function bukaModalCheckin() {
                checkinPreviousOverflow = document.body.style.overflow;
                modalCheckin.classList.remove('hidden');
                modalCheckin.classList.add('flex');
                document.body.style.overflow = 'hidden';
            }
            function tutupModalCheckin() {
                modalCheckin.classList.add('hidden');
                modalCheckin.classList.remove('flex');
                document.body.style.overflow = checkinPreviousOverflow;
                tombolCheckin.focus();
            }

            tombolCheckin.addEventListener('click', bukaModalCheckin);
            tutupCheckin.addEventListener('click', tutupModalCheckin);
            tombolSelesaiCheckin.addEventListener('click', tutupModalCheckin);

            modalCheckin.addEventListener('click', (e) => {
                if (e.target === modalCheckin) tutupModalCheckin();
            });
        }

        // Satu listener global untuk Escape & klik di luar kalender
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

        // ANIMASI MEMBERSHIP ON-SCROLL
            const sectionMembership = document.getElementById('section-membership');

            if (sectionMembership && typeof IntersectionObserver !== 'undefined') {
                const observerMembership = new IntersectionObserver((entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            observerMembership.unobserve(entry.target); // animasi sekali saja
                        }
                    });
                }, {
                    threshold: 0.15, // muncul saat 15% section terlihat
                    rootMargin: '0px 0px -50px 0px' // trigger sedikit sebelum benar-benar masuk
                });

                observerMembership.observe(sectionMembership);
            } else if (sectionMembership) {
                sectionMembership.classList.add('is-visible');
            }

        // Grafik SVG native: tanpa CDN atau package baru.
        (() => {
            const chart = document.getElementById('revenueChart');
            const period = document.getElementById('revenuePeriod');
            const total = document.getElementById('revenueTotal');
            const detail = document.getElementById('revenueDetail');
            const modal = document.getElementById('revenueModal');
            const trigger = document.getElementById('openRevenue');
            let previousOverflow = '';
            if (!modal || !trigger) return;
            trigger.addEventListener('click', () => {
                if (modal.open) return;
                previousOverflow = document.body.style.overflow;
                modal.showModal();
                document.body.style.overflow = 'hidden';
                if (chart && period && total && detail) requestAnimationFrame(renderRevenue);
            });
            document.getElementById('closeRevenue').addEventListener('click', () => modal.close());
            document.getElementById('doneRevenue').addEventListener('click', () => modal.close());
            modal.addEventListener('click', e => { if (e.target === modal) modal.close(); });
            modal.addEventListener('close', () => {
                document.body.style.overflow = previousOverflow;
                trigger.focus();
            });
            if (!chart || !period || !total || !detail) return;
            const series = @json($incomeBuckets);
            const rupiah = v => 'Rp ' + Number(v).toLocaleString('id-ID', {maximumFractionDigits: 0});
            const ns = 'http://www.w3.org/2000/svg';
            function element(name, attrs, label) {
                const node = document.createElementNS(ns, name);
                Object.entries(attrs).forEach(([key, value]) => node.setAttribute(key, value));
                if (label !== undefined) node.textContent = label;
                chart.appendChild(node);
                return node;
            }
            function renderRevenue() {
                const data = series[period.value] || [];
                if (!data.length) return;
                chart.replaceChildren();
                const W = Math.max(240, Math.round(chart.clientWidth || 360));
                const H = Math.max(150, Math.round(chart.clientHeight || 158));
                const compact = W < 420;
                chart.setAttribute('viewBox', `0 0 ${W} ${H}`);
                const left = compact ? 48 : 56, right = W - 25, top = 10, bottom = H - 25;
                const values = data.map(d => Number(d.value));
                const peak = Math.max(0, ...values);
                const raw = Math.max(1, peak / 4);
                const power = 10 ** Math.floor(Math.log10(raw));
                const step = ([1, 2, 5, 10].find(n => n * power >= raw) || 10) * power;
                const max = step * 4;
                const font = compact ? 10 : 12;
                const points = values.map((v, i) => [left + i * (right-left)/(data.length-1), bottom - v/max*(bottom-top)]);
                total.textContent = rupiah(values.reduce((a,b) => a+b, 0));
                detail.textContent = peak === 0 ? 'Belum ada pembayaran berhasil pada periode ini.' : 'Pilih titik grafik untuk melihat nominal.';
                const axis = v => v >= 1000000 ? (v/1000000).toLocaleString('id-ID') + ' jt' : v >= 1000 ? (v/1000).toLocaleString('id-ID') + ' rb' : String(v);
                for (let i=0;i<=4;i++) {
                    const y = bottom-i*(bottom-top)/4;
                    element('line',{x1:left,x2:right,y1:y,y2:y,stroke:'#EBDDE0','stroke-dasharray':'4 4'});
                    element('text',{x:left-8,y:y+4,'text-anchor':'end',fill:'#79545C','font-size':font},axis(i*step));
                }
                const path = 'M'+points.map(p=>p.join(' ')).join('L');
                element('path',{d:`${path}L${right} ${bottom}L${left} ${bottom}Z`,fill:'#FFDEE2','fill-opacity':'.55'});
                element('path',{d:path,fill:'none',stroke:'#75000F','stroke-width':'2.5','stroke-linejoin':'round','stroke-linecap':'round'});
                // Show at most six evenly spaced markers and labels, while the
                // line and total still use every actual payment bucket.
                const markerCount = Math.min(data.length, Math.max(3, Math.min(6, Math.floor((right-left)/54)+1)));
                const markerIndices = new Set(Array.from({length: markerCount}, (_, j) =>
                    markerCount === 1 ? 0 : Math.round(j*(data.length-1)/(markerCount-1))));
                points.forEach(([x,y],i)=>{
                    const visible = markerIndices.has(i);
                    if (visible) {
                        element('text',{x,y:bottom+18,'text-anchor':'middle',fill:'#79545C','font-size':compact ? 9 : font},data[i].label);
                    }
                    const dot=element('circle',{cx:x,cy:y,r:visible ? 4 : 3,fill:visible ? '#fff' : 'transparent',stroke:visible ? '#75000F' : 'transparent','stroke-width':2,tabindex:0,role:'button','aria-label':(data[i].detail || data[i].label)+': '+rupiah(values[i]),class:'revenue-point'});
                    if (!visible) {
                        dot.addEventListener('focus',()=>{dot.setAttribute('stroke','#75000F');dot.setAttribute('fill','#fff');});
                        dot.addEventListener('blur',()=>{dot.setAttribute('stroke','transparent');dot.setAttribute('fill','transparent');});
                    }
                    const tip=document.createElementNS(ns,'title'); tip.textContent=(data[i].detail || data[i].label)+': '+rupiah(values[i]); dot.appendChild(tip);
                    const show=()=>{detail.textContent=(data[i].detail || data[i].label)+' — '+rupiah(values[i]);};
                    dot.addEventListener('pointerenter',show); dot.addEventListener('focus',show); dot.addEventListener('click',show);
                    dot.addEventListener('keydown',e=>{if(e.key==='Enter'||e.key===' '){e.preventDefault();show();}});
                });
            }
            period.addEventListener('change',renderRevenue);
            window.addEventListener('resize', () => { if (modal.open) renderRevenue(); });
        })();
    </script>
</body>
</html>