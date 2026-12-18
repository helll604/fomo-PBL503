@php
    $daftarKategori = ['Teknologi & Teknik', 'Karier & Bisnis', 'Kreatif & Gaya Hidup', 'Edukasi & Soft Skills', 'Lainnya'];

    // Kelas bersama (diselaraskan dengan palet form login)
    $kelasLabel = 'mb-1.5 block text-[13px] font-semibold text-[#3B0A12]';
    $kelasSub = 'mb-1 block text-[10px] font-medium text-[#79545C]';
    $kelasInput = 'w-full rounded-xl border border-[#FBD5DD] bg-white px-4 py-3 text-sm text-[#3B0A12] outline-none transition placeholder:text-[#826E74] focus:border-[#8B0A1F] focus:ring-2 focus:ring-[#8B0A1F]/20';
    $kelasError = 'mt-1.5 text-[11px] font-semibold text-[#B4002B]';

    // Data awal bagian "Detail Tambahan" (dipakai ulang saat validasi gagal)
    $initAgenda = array_values(old('agenda', []) ?? []);
    $initPembicara = array_values(old('pembicara', []) ?? []);
    $initPerlengkapan = array_values(old('perlengkapan', []) ?? []);

    // Ikon (SVG outline)
    $ic = [
        'kamera' => 'M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316zM16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0z',
        'unggah' => 'M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M16 8l-4-4m0 0L8 8m4-4v12',
        'pin' => 'M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z',
        'video' => 'M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z',
        'globe' => 'M12 21a9 9 0 100-18 9 9 0 000 18zM3.6 9h16.8M3.6 15h16.8M12 3a15 15 0 010 18M12 3a15 15 0 000 18',
        'gembok' => 'M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z',
        'kalender' => 'M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z',
        'jam' => 'M12 8v4l3 2M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
        'peserta' => 'M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2M9 11a4 4 0 100-8 4 4 0 000 8zM23 21v-2a4 4 0 00-3-3.9M16 3.1a4 4 0 010 7.8',
        'cek' => 'M5 13l4 4L19 7',
        'plus' => 'M12 5v14M5 12h14',
        'panah' => 'M5 12h14m0 0l-6-6m6 6l-6 6',
        'uang' => 'M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z',
        'info' => 'M12 21a9 9 0 100-18 9 9 0 000 18zM12 8v.01M11 12h1v4h1',
    ];

    $ikon = function ($nama, $kelas = 'h-4 w-4', $tebal = '1.8') use ($ic) {
        if (! isset($ic[$nama])) {
            return '';
        }

        return '<svg class="' . $kelas . '" fill="none" stroke="currentColor" stroke-width="' . $tebal . '" viewBox="0 0 24 24">'
            . '<path stroke-linecap="round" stroke-linejoin="round" d="' . $ic[$nama] . '"/></svg>';
    };
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.favicon')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FOMO - Buat Kegiatan Baru</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* Font seragam untuk seluruh halaman, termasuk form dan dialog */
        html, body, dialog, button, input, select, textarea { font-family:'Plus Jakarta Sans',ui-sans-serif,system-ui,sans-serif; }

        #formKegiatan [hidden] { display:none !important; }
        .create-event { max-width:1240px; width:100%; margin:0 auto; padding:32px 24px 48px; }
        #formKegiatan.event-ready { display:grid; grid-template-columns:245px minmax(0,1fr); gap:24px; align-items:start; margin-top:24px; }

        /* Sidebar langkah */
        .event-sidebar { position:sticky; top:105px; border:1px solid #EBDDE0; border-radius:18px; background:white; padding:22px 14px; }
        .event-sidebar-title { font-size:14px; font-weight:800; color:#75000F; padding:0 10px; margin-bottom:16px; }
        .event-steps { display:grid; gap:6px; }
        .event-step { display:flex; align-items:center; gap:11px; width:100%; padding:12px 10px; text-align:left; font-size:13px; font-weight:700; color:#79545C; border-radius:10px; border:1px solid transparent; }
        .step-number { display:grid; place-items:center; width:32px; height:32px; flex-shrink:0; border-radius:50%; background:#F8EDF0; color:#75000F; font-size:11px; }
        .event-step[aria-current="step"] { background:#FFF0F2; color:#75000F; border-color:#EBC7D0; }
        .event-step[aria-current="step"] .step-number { background:#75000F; color:white; }
        .event-step:disabled { opacity:1; color:#79545C; cursor:not-allowed; }
        .step-status { font-size:12px; color:#79545C; margin:18px 10px 0; padding-top:14px; border-top:1px solid #F1DFE3; }

        /* Konten panel */
        .event-content { min-width:0; border:1px solid #EBDDE0; border-radius:20px; background:white; padding:28px 32px; box-shadow:0 8px 28px #75000F08; }
        .event-panel-header { padding-bottom:18px; border-bottom:1px solid #EBDDE0; margin-bottom:22px; }
        .event-panel-header h2 { font-size:23px; font-weight:700; color:#75000F; letter-spacing:-.025em; }
        .event-panel-header p { font-size:13px; color:#79545C; margin-top:5px; }
        .event-fields { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:20px; align-items:start; }
        .event-fields > * { min-width:0; grid-column:1/-1; }
        [data-event-panel="0"] .event-fields > div:nth-of-type(-n+2) { grid-column:auto; }
        [data-event-panel="0"] .event-fields > div:nth-of-type(3) { grid-column:1; }
        [data-event-panel="0"] .event-fields > div:nth-of-type(4) { grid-column:2; }
        #formKegiatan #deskripsi { min-height:190px; height:190px; }
        #formKegiatan #dropzone { min-height:190px; padding:16px; }
        .event-fields input, .event-fields textarea, .event-fields select { max-width:100%; }
        .event-fields input:not([type="radio"]):not([type="checkbox"]):not([type="file"]), .event-fields textarea, .event-fields select { font-size:13px; }
        .event-fields input:focus, .event-fields textarea:focus, .event-fields select:focus { border-color:#75000F; }
        [data-event-panel="3"] .event-fields { display:block; overflow-wrap:anywhere; }
        [data-event-panel="0"] .event-fields > div:nth-of-type(1) > div:first-child,
        [data-event-panel="0"] .event-fields > div:nth-of-type(3) > div:first-child { min-height:20px; align-items:center; }
        [data-event-panel="0"] .event-fields > div:nth-of-type(2) > label,
        [data-event-panel="0"] .event-fields > div:nth-of-type(4) > label { min-height:20px; margin-bottom:6px; }
        [data-event-panel="0"] #judul, [data-event-panel="0"] #kategori { height:46px; }

        /* Tombol aksi */
        .event-actions { display:flex; align-items:center; justify-content:flex-end; gap:12px; margin-top:24px; padding-top:18px; border-top:1px solid #EBDDE0; flex-wrap:wrap; }
        .event-secondary, .event-primary { display:inline-flex; align-items:center; justify-content:center; gap:8px; padding:12px 22px; border-radius:10px; font-size:13px; font-weight:700; }
        .event-secondary { border:1px solid #EBC7D0; color:#75000F; background:white; }
        .event-primary { background:#75000F; color:white; }
        .event-primary:hover { background:#52000A; }
        .event-step:focus-visible, .event-primary:focus-visible, .event-secondary:focus-visible { outline:2px solid #9B2C4A; outline-offset:3px; }

        /* Jadwal & batas pendaftaran */
        .schedule-grid { display:grid; grid-template-columns:1.2fr 1fr 1fr; gap:14px; align-items:start; }
        .schedule-grid > div { min-width:0; }
        .schedule-grid input { min-height:46px; }
        .schedule-date { width:100%; min-height:46px; height:46px; box-sizing:border-box; border:1px solid #EBDDE0; border-radius:12px; padding:10px 14px; background:#fff; color:#3B0A12; font:inherit; font-size:13px; cursor:pointer; }
        .schedule-date:focus { border-color:#75000F; outline:2px solid #75000F20; outline-offset:1px; }
        .schedule-date:disabled { background:#F8F4F5; color:#79545C; cursor:not-allowed; opacity:1; }
        .schedule-date::-webkit-calendar-picker-indicator { cursor:pointer; }
        .deadline-grid { display:grid; grid-template-columns:1.2fr 2fr; gap:14px; align-items:end; }
        .deadline-grid > div { min-width:0; }
        .deadline-hint { color:#79545C; font-size:12px; line-height:1.6; padding-bottom:12px; }
        #durasiKegiatan:empty { display:none; }

        /* Pemilih jam (wheel) */
        .time-open { width:100%; min-height:46px; display:flex; align-items:center; justify-content:space-between; gap:8px; padding:10px 14px; border:1px solid #EBDDE0; border-radius:12px; background:white; color:#3B0A12; font-size:13px; text-align:left; }
        .time-open:hover { border-color:#75000F; }
        .time-open:focus-visible, .time-dialog button:focus-visible, .time-wheel:focus-visible { outline:2px solid #9B2C4A; outline-offset:2px; }
        .time-native.wheel-enabled { position:absolute; width:1px; height:1px; opacity:0; pointer-events:none; }
        .time-dialog { position:fixed; inset:0; margin:auto; width:min(360px,calc(100% - 32px)); max-height:90dvh; overflow:auto; border:1px solid #EBDDE0; border-radius:22px; padding:24px; background:white; color:#3B0A12; box-shadow:0 20px 60px #3B0A122b; }
        .time-dialog::backdrop { background:#3B0A1266; }
        .time-dialog h3 { font-size:19px; font-weight:800; color:#75000F; }
        .time-dialog p { font-size:12px; color:#79545C; margin-top:5px; }
        .wheel-labels, .wheel-body { display:grid; grid-template-columns:1fr 20px 1fr; text-align:center; align-items:center; }
        .wheel-labels { margin-top:22px; font-size:12px; color:#79545C; }
        .wheel-body { position:relative; margin:8px 0 14px; }
        .wheel-body::before { content:''; position:absolute; inset:48px 0; border-radius:12px; background:#FFF0F2; pointer-events:none; }
        .time-wheel { position:relative; height:144px; overflow-y:auto; scroll-snap-type:y mandatory; scrollbar-width:none; padding:48px 0; overscroll-behavior:contain; touch-action:pan-y; }
        .time-wheel::-webkit-scrollbar { display:none; }
        .wheel-option { display:block; width:100%; height:48px; scroll-snap-align:center; font-size:26px; font-weight:600; color:#927D83; font-variant-numeric:tabular-nums; }
        .wheel-option[aria-selected="true"] { color:#75000F; font-weight:800; }
        .wheel-colon { position:relative; color:#75000F; font-size:25px; font-weight:800; }
        .wheel-actions { display:flex; gap:10px; margin-top:20px; }
        .wheel-actions button { flex:1; }

        /* Detail tambahan (agenda, pembicara, perlengkapan) */
        .fomo-extra { color:#3B0A12; display:grid; gap:12px; }
        .fomo-extra-note { font-size:13px; color:#79545C; margin:0 0 4px; line-height:1.6; }
        .fomo-extra-section { border:1px solid #EBDDE0; border-radius:14px; background:#fff; min-width:0; }
        .fomo-extra-heading { display:flex; align-items:center; gap:14px; padding:18px; min-width:0; }
        .fomo-extra-icon { display:grid; place-items:center; width:42px; height:42px; flex:none; border-radius:11px; background:#FFF0F2; color:#75000F; }
        .fomo-extra-icon svg { width:21px; height:21px; }
        .fomo-extra-title { flex:1; min-width:0; display:grid; gap:4px; }
        .fomo-extra-title strong { font-size:14px; font-weight:700; color:#75000F; }
        .fomo-extra-title small { font-size:12px; color:#79545C; }
        .fomo-extra-body { padding:18px; border-top:1px solid #EBDDE0; display:grid; gap:14px; }
        .fomo-extra-label { display:block; font-size:12px; font-weight:600; color:#3B0A12; margin-bottom:6px; }
        .fomo-extra-field { width:100%; border:1px solid #EBDDE0; border-radius:9px; padding:11px 12px; font:inherit; font-size:13px; color:#3B0A12; background:#fff; outline:none; }
        .fomo-extra-field:focus { border-color:#75000F; box-shadow:0 0 0 2px #75000F15; }
        .fomo-extra-field::placeholder { color:#826E74; }
        .fomo-extra-empty { font-size:12px; color:#79545C; margin:0; }
        .fomo-extra-add { justify-self:start; display:inline-flex; align-items:center; gap:8px; border:1px solid #EBDDE0; border-radius:9px; background:#fff; color:#75000F; padding:10px 14px; font-size:12px; font-weight:700; cursor:pointer; }
        .fomo-extra-add:hover { background:#FFF5F5; border-color:#75000F; }
        .fomo-extra-row { border:1px solid #EBDDE0; border-radius:10px; padding:14px; background:#fff; }
        .fomo-extra .hidden { display:none !important; }

        /* Dialog crop banner */
        #bannerCropDialog { position:fixed; inset:0; margin:auto; width:min(620px,calc(100% - 28px)); max-height:calc(100dvh - 32px); overflow:auto; border:1px solid #EBDDE0; border-radius:20px; background:white; padding:24px; color:#3B0A12; box-shadow:0 20px 70px #3B0A1233; }
        #bannerCropDialog::backdrop { background:#2B000799; backdrop-filter:blur(3px); }
        .banner-crop-frame { position:relative; overflow:hidden; border-radius:12px; background:#FFF5F5; margin:18px 0; }
        #bannerCropCanvas { display:block; width:100%; height:auto; touch-action:none; cursor:grab; }
        #bannerCropCanvas:active { cursor:grabbing; }
        .banner-crop-grid { position:absolute; inset:0; pointer-events:none; background:linear-gradient(to right,transparent 33%,#ffffff88 33%,#ffffff88 33.4%,transparent 33.4%,transparent 66%,#ffffff88 66%,#ffffff88 66.4%,transparent 66.4%),linear-gradient(to bottom,transparent 33%,#ffffff88 33%,#ffffff88 33.4%,transparent 33.4%,transparent 66%,#ffffff88 66%,#ffffff88 66.4%,transparent 66.4%); }
        .banner-crop-tools { display:flex; align-items:center; gap:10px; margin:14px 0; font-size:12px; }
        #bannerCropZoom { flex:1; min-width:0; accent-color:#75000F; }
        #bannerCropDialog button { border:1px solid #EBDDE0; border-radius:10px; padding:10px 14px; font-size:12px; font-weight:700; color:#75000F; background:white; cursor:pointer; }
        #bannerCropDialog #bannerCropApply { background:#75000F; color:white; border-color:#75000F; }
        #bannerCropDialog button:disabled { opacity:.5; cursor:wait; }

        /* Responsif */
        @media(max-width:900px) {
            #formKegiatan.event-ready { grid-template-columns:1fr; gap:14px; }
            .event-sidebar { position:static; padding:14px; }
            .event-steps { grid-template-columns:repeat(4,minmax(0,1fr)); }
            .event-step { flex-direction:column; text-align:center; gap:6px; padding:8px 4px; font-size:11px; }
            .event-sidebar-title { margin-bottom:8px; }
            .step-status { margin-top:10px; padding-top:10px; }
        }
        @media(max-width:700px) {
            .deadline-grid { grid-template-columns:1fr; gap:6px; }
            .deadline-hint { padding-bottom:0; }
            .schedule-grid { grid-template-columns:1fr 1fr; }
            .schedule-grid > div:first-child { grid-column:1/-1; }
        }
        @media(max-width:640px) { #bannerCropDialog { padding:18px; } }
        @media(max-width:600px) {
            .create-event { padding:20px 14px 32px; }
            .event-content { padding:20px 16px; border-radius:16px; }
            .event-fields { grid-template-columns:1fr; gap:16px; }
            [data-event-panel="0"] .event-fields > div:nth-of-type(n) { grid-column:1/-1; }
            .event-panel-header h2 { font-size:19px; }
            .event-actions { gap:8px; }
            .event-primary, .event-secondary { flex:1; }
            .time-dialog { margin:auto auto 0; width:100%; border-radius:22px 22px 0 0; padding-bottom:calc(24px + env(safe-area-inset-bottom)); }
            .fomo-extra-heading { padding:13px; gap:10px; }
            .fomo-extra-icon { width:34px; height:34px; }
            .fomo-extra-title small { font-size:11px; }
            .fomo-extra-body { padding:14px; }
        }
        @media(max-width:380px) { .schedule-grid { grid-template-columns:1fr; } }
    </style>
</head>

{{-- Palet: maroon #720011 | latar #FFE9EB | kolom isian #FFEDEE | chip pink #FFE3E3 --}}
<body class="flex min-h-screen flex-col bg-[#FFF5F5] text-[#3B0A12] antialiased">

    {{-- NAVBAR --}}
    @include('penyelenggara.navbar-penyelenggara', ['menuAktif' => 'kegiatan'])

    <main class="create-event flex-1">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <h1 class="text-xl font-extrabold leading-tight tracking-tight text-[#75000F] sm:text-2xl md:text-[32px]">Buat Kegiatan Baru</h1>
                <p class="mt-1.5 max-w-xl text-xs leading-relaxed text-[#79545C]">
                    Lengkapi detail informasi acara, kuota peserta, dan tiket untuk mulai mengundang komunitasmu.
                </p>
            </div>
            <a href="{{ route('penyelenggara.kegiatan') }}"
               class="inline-flex items-center gap-2 rounded-full border border-[#75000F]/20 bg-white px-5 py-2.5 text-xs font-bold text-[#75000F] transition hover:bg-[#FFF0F1]">
                Kembali
                {!! $ikon('panah', 'h-3.5 w-3.5', '1.8') !!}
            </a>
        </div>

        @if ($errors->any())
            <div class="mt-5 rounded-xl bg-[#FFE3E3] px-4 py-3 text-xs font-semibold text-[#B4002B]">
                Ada isian yang belum sesuai. Periksa kembali kolom yang ditandai merah.
            </div>
        @endif

        {{-- ===== FORM ===== --}}
        <form action="{{ route('penyelenggara.kegiatan.simpan') }}" method="POST" enctype="multipart/form-data" id="formKegiatan">
            @csrf

            <aside class="event-sidebar" id="eventSidebar" hidden>
                <p class="event-sidebar-title">Pengaturan kegiatan</p>
                <nav class="event-steps" aria-label="Tahapan pembuatan kegiatan">
                    <button type="button" data-event-step="0" class="event-step"><span class="step-number">01</span><span>Informasi kegiatan</span></button>
                    <button type="button" data-event-step="1" class="event-step"><span class="step-number">02</span><span>Lokasi &amp; jadwal</span></button>
                    <button type="button" data-event-step="2" class="event-step"><span class="step-number">03</span><span>Tiket &amp; publikasi</span></button>
                    <button type="button" data-event-step="3" class="event-step"><span class="step-number">04</span><span>Detail tambahan</span></button>
                </nav>
                <div class="step-status" id="eventStepStatus" aria-live="polite"></div>
            </aside>

            <div class="event-content">

                {{-- ===== LANGKAH 1: Informasi kegiatan ===== --}}
                <section class="event-panel" data-event-panel="0" aria-labelledby="eventPanelTitle0">
                    <header class="event-panel-header"><h2 id="eventPanelTitle0" tabindex="-1">Informasi kegiatan</h2><p>Judul, kategori, deskripsi dan banner.</p></header>
                    <div class="event-fields">
                        {{-- Judul --}}
                        <div>
                            <div class="flex items-end justify-between gap-3">
                                <label for="judul" class="{{ $kelasLabel }} !mb-0">Judul Kegiatan <span>*</span></label>
                                <span class="text-[10px] text-[#79545C]"><span id="hitungJudul">0</span> / 80 karakter</span>
                            </div>
                            <input type="text" id="judul" name="judul" maxlength="80" required
                                   value="{{ old('judul') }}"
                                   placeholder="Masukkan judul kegiatan"
                                   class="{{ $kelasInput }} mt-1.5">
                            @error('judul') <p class="{{ $kelasError }}">{{ $message }}</p> @enderror
                        </div>

                        {{-- Kategori --}}
                        @php
                            $kategoriDipilih = old('kategori', in_array(request('kategori'), $daftarKategori, true) ? request('kategori') : 'Kreatif & Gaya Hidup');
                            $hypeKategori = \App\Services\CategoryInterestService::getTrendingCategories(3);
                        @endphp
                        <div>
                            <label for="kategori" class="{{ $kelasLabel }}">Kategori Kegiatan <span>*</span></label>
                            <div class="relative">
                                <select id="kategori" name="kategori" required
                                        class="{{ $kelasInput }} appearance-none pr-10">
                                    @foreach ($daftarKategori as $kat)
                                        <option value="{{ $kat }}" {{ $kategoriDipilih === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                                    @endforeach
                                </select>
                                <span class="pointer-events-none absolute right-4 top-1/2 -translate-y-1/2">
                                    <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6"/></svg>
                                </span>
                            </div>
                            @if ($hypeKategori->isNotEmpty())
                                <div class="mt-2 flex flex-wrap items-center gap-1.5">
                                    <span class="text-[10px] font-bold text-[#75000F]">Sedang Hype:</span>
                                    @foreach ($hypeKategori as $hype)
                                        @if (in_array($hype->name, $daftarKategori, true))
                                            <button type="button"
                                                    onclick="const s=document.getElementById('kategori'); s.value=@json($hype->name); s.dispatchEvent(new Event('change'));"
                                                    class="rounded-full border border-[#F2D5DD] bg-[#FFF0F3] px-2.5 py-0.5 text-[10px] font-semibold text-[#75000F] transition hover:bg-[#FFE1E8]">
                                                {{ $hype->name }} ({{ $hype->hype_score }})
                                            </button>
                                        @endif
                                    @endforeach
                                </div>
                            @endif
                            <div id="blokKategoriLainnya" class="mt-3" @if($kategoriDipilih !== 'Lainnya') hidden @endif>
                                <label for="kategori_lainnya" class="{{ $kelasLabel }}">Nama Kategori <span>*</span></label>
                                <input type="text" id="kategori_lainnya" name="kategori_lainnya" maxlength="80"
                                       value="{{ old('kategori_lainnya') }}" placeholder="Masukkan nama kategori"
                                       class="{{ $kelasInput }}" @if($kategoriDipilih === 'Lainnya') required @else disabled @endif>
                                @error('kategori_lainnya') <p class="{{ $kelasError }}">{{ $message }}</p> @enderror
                            </div>
                            <p class="mt-2 text-[10px] text-[#79545C]">Label "Gratis" ditampilkan otomatis berdasarkan pilihan biaya tiket.</p>
                            @error('kategori') <p class="{{ $kelasError }}">{{ $message }}</p> @enderror
                        </div>

                        {{-- Deskripsi --}}
                        <div>
                            <div class="flex items-end justify-between gap-3">
                                <label for="deskripsi" class="{{ $kelasLabel }} !mb-0">Deskripsi Kegiatan <span>*</span></label>
                            </div>
                            <textarea id="deskripsi" name="deskripsi" rows="4" required
                                      class="{{ $kelasInput }} mt-1.5 resize-y leading-relaxed">{{ old('deskripsi') }}</textarea>
                            @error('deskripsi') <p class="{{ $kelasError }}">{{ $message }}</p> @enderror
                        </div>

                        {{-- Foto banner --}}
                        <div>
                            <label class="{{ $kelasLabel }}">Foto Banner Kegiatan <span>*</span></label>

                            <div id="dropzone"
                                 class="flex flex-col items-center justify-center rounded-2xl border-2 border-dashed border-[#FBD5DD] bg-[#FFF5F7]/70 text-center transition">

                                <div class="relative w-full max-w-md">
                                    <img id="bannerPratinjau" src="" alt="Pratinjau banner"
                                         class="mb-4 hidden aspect-video w-full rounded-xl object-contain">
                                    <button type="button" id="btnEditBanner" hidden
                                            title="Sesuaikan Banner" aria-label="Sesuaikan Banner"
                                            class="absolute right-3 top-3 z-10 flex h-9 w-9 items-center justify-center rounded-xl bg-white/95 text-[#75000F] shadow-md backdrop-blur-sm transition hover:scale-105 hover:bg-[#FFF0F2] focus-visible:outline-2 focus-visible:outline-[#75000F]">
                                        <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M6 2v14a2 2 0 0 0 2 2h14M2 6h14a2 2 0 0 1 2 2v14"/>
                                        </svg>
                                    </button>
                                </div>

                                <span id="bannerIkon" class="flex h-12 w-12 items-center justify-center rounded-full bg-[#FFD6DB]">
                                    {!! $ikon('kamera', 'h-6 w-6') !!}
                                </span>

                                <p id="bannerJudul" class="mt-4 text-sm font-bold">Unggah Foto Kegiatan</p>
                                <p id="bannerKet" class="mt-1 text-[10px] text-[#79545C]">Format PNG, JPG atau WEBP (Maksimal 5MB, rasio rekomendasi 16:9)</p>

                                <button type="button" id="btnBanner"
                                        class="mt-4 inline-flex items-center gap-1.5 rounded-full bg-white px-4 py-2 text-[11px] font-semibold shadow-sm transition hover:bg-[#FFF8F7]">
                                    {!! $ikon('unggah', 'h-3 w-3', '2') !!}
                                    <span id="btnBannerTeks">Pilih Berkas</span>
                                </button>

                                <input type="file" id="inputBanner" name="banner" accept="image/png,image/jpeg,image/webp" class="sr-only" tabindex="-1">
                            </div>

                            <p id="pesanBanner" class="{{ $kelasError }} {{ $errors->has('banner') ? '' : 'hidden' }}">{{ $errors->first('banner') }}</p>
                        </div>
                    </div>
                </section>

                {{-- ===== LANGKAH 2: Lokasi & jadwal ===== --}}
                <section class="event-panel" data-event-panel="1" aria-labelledby="eventPanelTitle1">
                    <header class="event-panel-header"><h2 id="eventPanelTitle1" tabindex="-1">Lokasi &amp; jadwal</h2><p>Atur format, tempat, waktu dan batas pendaftaran.</p></header>
                    <div class="event-fields">
                        {{-- Format kegiatan --}}
                        <div>
                            <label class="{{ $kelasLabel }}">Format Kegiatan <span>*</span></label>

                            <div class="grid gap-3 sm:grid-cols-2">
                                <label class="relative cursor-pointer">
                                    <input type="radio" name="format_kegiatan" value="offline" class="peer sr-only"
                                           {{ old('format_kegiatan', 'offline') === 'offline' ? 'checked' : '' }}>
                                    <div class="flex items-center gap-3 rounded-xl border-2 border-[#FBD5DD] bg-white p-3.5 pr-10 transition peer-checked:border-[#8B0A1F] peer-checked:bg-[#FFF5F7]/60">
                                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-white">
                                            {!! $ikon('pin', 'h-4 w-4') !!}
                                        </span>
                                        <span>
                                            <span class="block text-xs font-bold">Offline (Tatap Muka)</span>
                                            <span class="block text-[10px] text-[#79545C]">Berkumpul di lokasi fisik bersama</span>
                                        </span>
                                    </div>
                                    <span class="absolute right-3 top-1/2 hidden h-5 w-5 -translate-y-1/2 items-center justify-center rounded-full bg-[#720011] text-white peer-checked:flex">
                                        {!! $ikon('cek', 'h-3 w-3', '3') !!}
                                    </span>
                                </label>

                                <label class="relative cursor-pointer">
                                    <input type="radio" name="format_kegiatan" value="online" class="peer sr-only"
                                           {{ old('format_kegiatan') === 'online' ? 'checked' : '' }}>
                                    <div class="flex items-center gap-3 rounded-xl border-2 border-[#FBD5DD] bg-white p-3.5 pr-10 transition peer-checked:border-[#8B0A1F] peer-checked:bg-[#FFF5F7]/60">
                                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-white">
                                            {!! $ikon('video', 'h-4 w-4') !!}
                                        </span>
                                        <span>
                                            <span class="block text-xs font-bold">Online (Virtual)</span>
                                            <span class="block text-[10px] text-[#79545C]">Akses via Zoom, Meet, atau live stream</span>
                                        </span>
                                    </div>
                                    <span class="absolute right-3 top-1/2 hidden h-5 w-5 -translate-y-1/2 items-center justify-center rounded-full bg-[#720011] text-white peer-checked:flex">
                                        {!! $ikon('cek', 'h-3 w-3', '3') !!}
                                    </span>
                                </label>
                            </div>
                            @error('format_kegiatan') <p class="{{ $kelasError }}">{{ $message }}</p> @enderror
                        </div>

                        {{-- Lokasi / tautan + detail patokan --}}
                        <div>
                            <label for="lokasi" id="labelLokasi" class="{{ $kelasLabel }}">Alamat Lokasi &amp; Nama Tempat <span>*</span></label>
                            <div class="relative">
                                <span id="ikonLokasi" class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-[#75000F]">
                                    {!! $ikon('pin', 'h-4 w-4') !!}
                                </span>
                                <input type="text" id="lokasi" name="lokasi" required autocomplete="off"
                                       value="{{ old('lokasi') }}"
                                       placeholder="Ketik nama tempat atau jalan (bisa diisi manual jika tidak muncul di peta)"
                                       class="{{ $kelasInput }} pl-11">
                                <div id="saran-lokasi" class="absolute left-0 right-0 top-full z-50 mt-2 hidden max-h-72 overflow-y-auto rounded-2xl border border-[#FBD5DD] bg-white py-2 shadow-xl"></div>
                            </div>
                            @error('lokasi') <p class="{{ $kelasError }}">{{ $message }}</p> @enderror

                            <div class="mt-3">
                                <label for="detail_lokasi" id="labelDetailLokasi" class="{{ $kelasSub }}">Detail Alamat / Patokan (Opsional)</label>
                                <input type="text" id="detail_lokasi" name="detail_lokasi" maxlength="255"
                                       value="{{ old('detail_lokasi') }}"
                                       placeholder="Contoh: Lantai 2 Ruang Aula B, dekat pintu masuk utama"
                                       class="{{ $kelasInput }}">
                                @error('detail_lokasi') <p class="{{ $kelasError }}">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        {{-- Jadwal & batas pendaftaran --}}
                        <div>
                            <label class="{{ $kelasLabel }}">Jadwal Pelaksanaan <span>*</span></label>

                            <div class="schedule-grid">
                                <div>
                                    <label for="tanggal" class="{{ $kelasLabel }}">Tanggal Pelaksanaan</label>
                                    <input type="date" id="tanggal" name="tanggal" required value="{{ old('tanggal') }}" class="{{ $kelasInput }} schedule-date">
                                    @error('tanggal') <p class="{{ $kelasError }}">{{ $message }}</p> @enderror
                                </div>
                                @foreach (['waktu_mulai' => 'Waktu Mulai', 'waktu_selesai' => 'Waktu Selesai'] as $field => $label)
                                    <div>
                                        <label for="{{ $field }}" class="{{ $kelasLabel }}">{{ $label }} (WIB)</label>
                                        <input type="time" id="{{ $field }}" name="{{ $field }}" step="60" required value="{{ old($field) }}" class="{{ $kelasInput }} time-native">
                                        <button type="button" class="time-open" data-time-field="{{ $field }}" aria-haspopup="dialog" aria-controls="fomoTimeDialog" hidden>
                                            <span data-time-text>Pilih jam</span>{!! $ikon('jam', 'h-4 w-4') !!}
                                        </button>
                                        @error($field) <p class="{{ $kelasError }}">{{ $message }}</p> @enderror
                                    </div>
                                @endforeach
                            </div>
                            <p id="durasiKegiatan" class="mt-2 text-xs text-[#75000F]" aria-live="polite"></p>

                            {{-- Batas pendaftaran tepat di bawah jadwal pelaksanaan --}}
                            <div class="mt-4 border-t border-[#EBDDE0] pt-4">
                                <div class="deadline-grid">
                                    <div>
                                        <label for="tutup" class="{{ $kelasLabel }}">Batas Pendaftaran <span>*</span></label>
                                        <input type="date" id="tutup" name="tutup" required value="{{ old('tutup') }}" aria-label="Tanggal penutupan pendaftaran" aria-describedby="deadlineHint"
                                               class="{{ $kelasInput }} schedule-date">
                                    </div>
                                    <p id="deadlineHint" class="deadline-hint" aria-live="polite">Pilih tanggal kegiatan terlebih dahulu.</p>
                                </div>
                                @error('tutup') <p class="{{ $kelasError }}">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>
                </section>

                {{-- ===== LANGKAH 3: Tiket & publikasi ===== --}}
                <section class="event-panel" data-event-panel="2" aria-labelledby="eventPanelTitle2">
                    <header class="event-panel-header"><h2 id="eventPanelTitle2" tabindex="-1">Tiket &amp; publikasi</h2><p>Tentukan biaya, kuota dan visibilitas kegiatan.</p></header>
                    <div class="event-fields">
                        {{-- Biaya & tiket --}}
                        <div>
                            <label class="{{ $kelasLabel }}">Biaya &amp; Tiket Masuk <span>*</span></label>

                            <div class="grid gap-3 sm:grid-cols-2">
                                <label class="cursor-pointer">
                                    <input type="radio" name="biaya" value="gratis" class="peer sr-only"
                                           {{ old('biaya', 'gratis') === 'gratis' ? 'checked' : '' }}>
                                    <div class="rounded-full border-2 border-[#720011] bg-white py-3 text-center text-xs font-bold text-[#75000F] transition peer-checked:bg-[#720011] peer-checked:text-white">
                                        Gratis (Rp 0)
                                    </div>
                                </label>

                                <label class="cursor-pointer">
                                    <input type="radio" name="biaya" value="berbayar" class="peer sr-only"
                                           {{ old('biaya') === 'berbayar' ? 'checked' : '' }}>
                                    <div class="rounded-full border-2 border-[#720011] bg-white py-3 text-center text-xs font-bold text-[#75000F] transition peer-checked:bg-[#720011] peer-checked:text-white">
                                        Berbayar (Tiket FOMO Pay)
                                    </div>
                                </label>
                            </div>

                            {{-- Harga tiket (muncul kalau Berbayar) --}}
                            <div id="blokHarga" class="mt-4 hidden rounded-2xl bg-[#FFE9EB] p-5">
                                <p class="flex items-center gap-2 text-[13px] font-bold text-[#75000F]">
                                    {!! $ikon('uang', 'h-4 w-4') !!}
                                    Pengaturan Rekening &amp; Harga Tiket
                                </p>
                                <label for="harga" class="{{ $kelasSub }} mt-4">Harga Tiket per Peserta <span>*</span></label>
                                <div class="flex items-center gap-3 rounded-xl bg-white px-4 py-3.5">
                                    <span class="text-xs font-bold text-[#75000F]">Rp</span>
                                    <input type="number" id="harga" name="harga" min="1000" step="500"
                                           value="{{ old('harga') }}" placeholder="50000"
                                           class="min-w-0 flex-1 bg-transparent text-xs text-[#3B0A12] outline-none placeholder:text-[#826E74]">
                                </div>
                                @error('harga') <p class="{{ $kelasError }}">{{ $message }}</p> @enderror
                                <div class="mt-4 flex items-start gap-2.5 rounded-xl bg-[#FFE3E3] px-4 py-3 text-[11px] leading-relaxed text-[#75000F]">
                                    <span class="mt-0.5 shrink-0">{!! $ikon('info', 'h-3.5 w-3.5') !!}</span>
                                    <p>Dana tiket akan ditampung sementara oleh sistem FOMO dan otomatis dicairkan ke rekening host H+1 setelah acara terlaksana.</p>
                                </div>
                            </div>
                        </div>

                        {{-- Kuota --}}
                        <div>
                            <label for="kuota" class="{{ $kelasLabel }}">Kuota Peserta <span>*</span></label>
                            <div class="flex items-center gap-3">
                                <div class="relative w-36">
                                    <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-[#75000F]">
                                        {!! $ikon('peserta', 'h-4 w-4') !!}
                                    </span>
                                    <input type="number" id="kuota" name="kuota" min="1" required
                                           value="{{ old('kuota', 50) }}"
                                           class="{{ $kelasInput }} pl-11">
                                </div>
                                <span class="text-[11px] text-[#79545C]">Orang</span>
                            </div>
                            <p class="mt-2 text-[10px] text-[#79545C]">Batas maksimal peserta yang dapat mendaftar sebelum status registrasi otomatis berubah menjadi "Sold Out".</p>
                            @error('kuota') <p class="{{ $kelasError }}">{{ $message }}</p> @enderror
                        </div>

                        {{-- Visibilitas --}}
                        <div>
                            <label class="{{ $kelasLabel }}">Visibilitas Kegiatan <span>*</span></label>

                            <div class="grid gap-3 sm:grid-cols-2">
                                <label class="relative cursor-pointer">
                                    <input type="radio" name="visibilitas" value="publik" class="peer sr-only"
                                           {{ old('visibilitas', 'publik') === 'publik' ? 'checked' : '' }}>
                                    <div class="h-full rounded-xl border-2 border-[#FBD5DD] bg-white p-3.5 pr-10 transition peer-checked:border-[#8B0A1F] peer-checked:bg-[#FFF5F7]/60">
                                        <p class="flex items-center gap-2 text-xs font-bold">{!! $ikon('globe', 'h-3.5 w-3.5') !!} Publik</p>
                                        <p class="mt-1.5 text-[10px] leading-relaxed text-[#79545C]">Tampil di halaman Jelajah FOMO &amp; dapat dicari oleh siapa saja di direktori komunitas.</p>
                                    </div>
                                    <span class="absolute right-3 top-3.5 hidden h-5 w-5 items-center justify-center rounded-full bg-[#720011] text-white peer-checked:flex">
                                        {!! $ikon('cek', 'h-3 w-3', '3') !!}
                                    </span>
                                </label>

                                <label class="relative cursor-pointer">
                                    <input type="radio" name="visibilitas" value="privat" class="peer sr-only"
                                           {{ old('visibilitas') === 'privat' ? 'checked' : '' }}>
                                    <div class="h-full rounded-xl border-2 border-[#FBD5DD] bg-white p-3.5 pr-10 transition peer-checked:border-[#8B0A1F] peer-checked:bg-[#FFF5F7]/60">
                                        <p class="flex items-center gap-2 text-xs font-bold">{!! $ikon('gembok', 'h-3.5 w-3.5') !!} Privat</p>
                                        <p class="mt-1.5 text-[10px] leading-relaxed text-[#79545C]">Hanya bisa diakses oleh orang yang memiliki tautan langsung (cocok untuk gathering internal).</p>
                                    </div>
                                    <span class="absolute right-3 top-3.5 hidden h-5 w-5 items-center justify-center rounded-full bg-[#720011] text-white peer-checked:flex">
                                        {!! $ikon('cek', 'h-3 w-3', '3') !!}
                                    </span>
                                </label>
                            </div>
                        </div>
                    </div>
                </section>

                {{-- ===== LANGKAH 4: Detail tambahan (opsional) ===== --}}
                <section class="event-panel" data-event-panel="3" aria-labelledby="eventPanelTitle3">
                    <header class="event-panel-header"><h2 id="eventPanelTitle3" tabindex="-1">Detail tambahan</h2><p>Lengkapi informasi opsional jika diperlukan.</p></header>
                    <div class="event-fields">
                        <div class="fomo-extra">
                            <p class="fomo-extra-note">Semua bagian di bawah bersifat opsional. Isi bagian yang diperlukan atau langsung publikasikan kegiatan.</p>

                            <section class="fomo-extra-section">
                                <div class="fomo-extra-heading">
                                    <span class="fomo-extra-icon">{!! $ikon('kalender', 'h-5 w-5') !!}</span>
                                    <span class="fomo-extra-title"><strong>Rundown acara</strong><small>Susun waktu dan urutan sesi.</small></span>
                                </div>
                                <div class="fomo-extra-body">
                                    <div>
                                        <label for="judul_agenda" class="fomo-extra-label">Judul bagian (bisa diubah)</label>
                                        <input id="judul_agenda" name="judul_agenda" maxlength="60" type="text" value="{{ old('judul_agenda', '') }}" placeholder="Masukkan judul rundown" class="fomo-extra-field">
                                        @error('judul_agenda') <p class="text-xs text-[#B4002B]">{{ $message }}</p> @enderror
                                    </div>
                                    <div id="daftarAgenda" class="space-y-3"></div>
                                    <p id="kosongAgenda" class="fomo-extra-empty {{ count($initAgenda) ? 'hidden' : '' }}">Belum ada agenda ditambahkan.</p>
                                    <button type="button" id="tambahAgenda" class="fomo-extra-add">{!! $ikon('plus', 'h-4 w-4') !!} Tambah agenda</button>
                                </div>
                            </section>

                            <section class="fomo-extra-section">
                                <div class="fomo-extra-heading">
                                    <span class="fomo-extra-icon">{!! $ikon('peserta', 'h-5 w-5') !!}</span>
                                    <span class="fomo-extra-title"><strong>Pembicara &amp; mentor</strong><small>Tambahkan profil dan foto jika diperlukan.</small></span>
                                </div>
                                <div class="fomo-extra-body">
                                    <div id="daftarPembicara" class="space-y-3"></div>
                                    <p id="kosongPembicara" class="fomo-extra-empty {{ count($initPembicara) ? 'hidden' : '' }}">Belum ada pembicara ditambahkan.</p>
                                    <button type="button" id="tambahPembicara" class="fomo-extra-add">{!! $ikon('plus', 'h-4 w-4') !!} Tambah pembicara</button>
                                </div>
                            </section>

                            <section class="fomo-extra-section">
                                <div class="fomo-extra-heading">
                                    <span class="fomo-extra-icon">{!! $ikon('cek', 'h-5 w-5') !!}</span>
                                    <span class="fomo-extra-title"><strong>Persyaratan &amp; perlengkapan</strong><small>Informasikan hal yang perlu disiapkan peserta.</small></span>
                                </div>
                                <div class="fomo-extra-body">
                                    <div>
                                        <label for="judul_perlengkapan" class="fomo-extra-label">Judul bagian (bisa diubah)</label>
                                        <input id="judul_perlengkapan" name="judul_perlengkapan" maxlength="60" type="text" value="{{ old('judul_perlengkapan', '') }}" placeholder="Masukkan judul persyaratan" class="fomo-extra-field">
                                        @error('judul_perlengkapan') <p class="text-xs text-[#B4002B]">{{ $message }}</p> @enderror
                                    </div>
                                    <div id="daftarPerlengkapan" class="space-y-3"></div>
                                    <p id="kosongPerlengkapan" class="fomo-extra-empty {{ count($initPerlengkapan) ? 'hidden' : '' }}">Belum ada persyaratan ditambahkan.</p>
                                    <button type="button" id="tambahPerlengkapan" class="fomo-extra-add">{!! $ikon('plus', 'h-4 w-4') !!} Tambah persyaratan</button>
                                </div>
                            </section>
                        </div>
                    </div>
                </section>

                {{-- Navigasi & publish --}}
                <div class="event-actions">
                    <button type="button" id="eventPrev" class="event-secondary" hidden>Kembali</button>
                    <button type="button" id="eventNext" class="event-primary" hidden>Lanjut {!! $ikon('panah', 'h-4 w-4') !!}</button>
                    <button type="submit" id="eventPublish"
                            class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-[#8B0A1F] to-[#6B0716] px-6 py-3 text-xs font-semibold text-white shadow-lg shadow-[#8B0A1F]/25 transition hover:opacity-95">
                        Publish Kegiatan
                        {!! $ikon('panah', 'h-3.5 w-3.5', '2') !!}
                    </button>
                </div>
            </div>
        </form>
    </main>

    {{-- ===== FOOTER ===== --}}
    @include('penyelenggara.partials.footer-penyelenggara')

    {{-- Dialog crop banner --}}
    <dialog id="bannerCropDialog" aria-labelledby="bannerCropTitle">
        <h2 id="bannerCropTitle" style="font-size:20px;font-weight:800;color:#75000F">Sesuaikan Banner Kegiatan</h2>
        <p style="font-size:12px;color:#79545C;margin-top:6px">Geser gambar atau gunakan tombol panah. Atur zoom sampai posisi banner sesuai.</p>
        <div class="banner-crop-frame">
            <canvas id="bannerCropCanvas" width="1600" height="900" tabindex="0" aria-label="Geser posisi banner menggunakan mouse, sentuhan atau tombol panah"></canvas>
            <div class="banner-crop-grid"></div>
        </div>
        <div class="banner-crop-tools"><label for="bannerCropZoom">Zoom</label><button type="button" id="bannerCropMinus" aria-label="Perkecil">−</button><input id="bannerCropZoom" type="range" min="1" max="3" step="0.01" value="1"><button type="button" id="bannerCropPlus" aria-label="Perbesar">+</button><span id="bannerCropPercent">100%</span></div>
        <div class="banner-crop-tools"><button type="button" id="bannerCropReset">Reset posisi</button><span style="margin-left:auto;color:#79545C">16:9</span></div>
        <p id="bannerCropError" role="alert" style="color:#B4002B;font-size:12px"></p>
        <div style="display:flex;justify-content:flex-end;gap:10px;border-top:1px solid #EBDDE0;padding-top:16px;margin-top:16px"><button type="button" id="bannerCropCancel">Batal</button><button type="button" id="bannerCropApply">Terapkan Banner</button></div>
    </dialog>

    {{-- Dialog pemilih jam --}}
    <dialog id="fomoTimeDialog" class="time-dialog" aria-labelledby="wheelTitle">
        <h3 id="wheelTitle">Pilih waktu</h3>
        <p>Geser jam dan menit untuk memilih waktu (WIB).</p>
        <div class="wheel-labels"><span>Jam</span><span></span><span>Menit</span></div>
        <div class="wheel-body">
            <div class="time-wheel" id="wheelHour" role="listbox" aria-label="Jam" tabindex="0"></div>
            <span class="wheel-colon">:</span>
            <div class="time-wheel" id="wheelMinute" role="listbox" aria-label="Menit" tabindex="0"></div>
        </div>
        <p id="wheelSelection" aria-live="polite" style="text-align:center"></p>
        <div class="wheel-actions">
            <button type="button" id="wheelCancel" class="event-secondary">Batal</button>
            <button type="button" id="wheelSave" class="event-primary">Simpan</button>
        </div>
    </dialog>

    <script>
        // ===== Kategori manual =====
        (() => {
            const kategori = document.getElementById('kategori');
            const blok = document.getElementById('blokKategoriLainnya');
            const manual = document.getElementById('kategori_lainnya');
            function sync(fokus = false) {
                const aktif = kategori.value === 'Lainnya';
                blok.hidden = !aktif;
                manual.disabled = !aktif;
                manual.required = aktif;
                manual.setCustomValidity(aktif && !manual.value.trim() ? 'Masukkan nama kategori.' : '');
                if (aktif && fokus) manual.focus();
            }
            kategori.addEventListener('change', () => sync(true));
            manual.addEventListener('input', () => sync());
            sync();
        })();

         const judul = document.getElementById('judul');
        const hitungJudul = document.getElementById('hitungJudul');
        function perbaruiHitung() { hitungJudul.textContent = judul.value.length; }
        judul.addEventListener('input', perbaruiHitung);
        perbaruiHitung();

        const inputBanner = document.getElementById('inputBanner');
        const dropzone = document.getElementById('dropzone');
        const pratinjau = document.getElementById('bannerPratinjau');
        const bannerIkon = document.getElementById('bannerIkon');
        const bannerJudul = document.getElementById('bannerJudul');
        const bannerKet = document.getElementById('bannerKet');
        const btnBannerTeks = document.getElementById('btnBannerTeks');
        const pesanBanner = document.getElementById('pesanBanner');
        const tipeBoleh = ['image/png', 'image/jpeg', 'image/webp'];
        const batasUkuran = 5 * 1024 * 1024;

        function tampilkanPesanBanner(teks) {
            pesanBanner.textContent = teks;
            pesanBanner.classList.toggle('hidden', teks === '');
        }
        const cropDialog = document.getElementById('bannerCropDialog');
        const cropCanvas = document.getElementById('bannerCropCanvas');
        const cropCtx = cropCanvas.getContext('2d');
        const zoomInput = document.getElementById('bannerCropZoom');
        const cropApply = document.getElementById('bannerCropApply');
        const cropError = document.getElementById('bannerCropError');
        const editBanner = document.getElementById('btnEditBanner');
        let originalFile = null, appliedFile = null, previewUrl = null;
        let pendingFile = null, image = null, zoom = 1, x = 0, y = 0, drag = null;
        let savedPosition = { zoom: 1, x: 0, y: 0 }, loading = false, saving = false;
        function assignFile(file) {
            const dt = new DataTransfer();
            if (file) dt.items.add(file);
            inputBanner.files = dt.files;
        }
        function drawCrop() {
            if (!image) return;
            const w = cropCanvas.width, h = cropCanvas.height;
            const scale = Math.max(w / image.naturalWidth, h / image.naturalHeight) * zoom;
            const iw = image.naturalWidth * scale, ih = image.naturalHeight * scale;
            x = Math.max(-(iw - w) / 2, Math.min((iw - w) / 2, x));
            y = Math.max(-(ih - h) / 2, Math.min((ih - h) / 2, y));
            cropCtx.fillStyle = '#FFFFFF'; cropCtx.fillRect(0, 0, w, h);
            cropCtx.drawImage(image, (w - iw) / 2 + x, (h - ih) / 2 + y, iw, ih);
            zoomInput.value = zoom;
            document.getElementById('bannerCropPercent').textContent = Math.round(zoom * 100) + '%';
        }
        function updatePreview(file) {
            if (previewUrl) URL.revokeObjectURL(previewUrl);
            previewUrl = URL.createObjectURL(file);
            pratinjau.src = previewUrl;
            pratinjau.classList.remove('hidden');
            bannerIkon.classList.add('hidden');
            bannerJudul.textContent = 'Banner siap digunakan';
            bannerKet.textContent = '16:9 · ' + (file.size / 1024 / 1024).toFixed(2) + ' MB';
            btnBannerTeks.textContent = 'Ganti Berkas';
            editBanner.hidden = false;
            tampilkanPesanBanner('');
        }
        async function pakaiBanner(file, reopen = false) {
            if (!file || loading || saving) return;
            try { assignFile(appliedFile); } catch (_) {
                tampilkanPesanBanner('Browser tidak mendukung editor banner. Gunakan Chrome atau Edge terbaru.'); return;
            }
            if (!tipeBoleh.includes(file.type) || file.size > batasUkuran) {
                tampilkanPesanBanner('Pilih PNG, JPG atau WEBP maksimal 5MB.'); return;
            }
            loading = true;
            const url = URL.createObjectURL(file);
            try {
                const img = new Image(); img.src = url;
                await img.decode();
                if (!img.naturalWidth || !img.naturalHeight) throw new Error('invalid');
                image = img; pendingFile = file;
                ({ zoom, x, y } = reopen ? savedPosition : { zoom: 1, x: 0, y: 0 });
                cropError.textContent = '';
                cropDialog.showModal(); drawCrop();
            } catch (_) { tampilkanPesanBanner('Gambar tidak dapat dibuka. Coba pilih berkas lain.'); }
            finally { URL.revokeObjectURL(url); loading = false; }
        }
        document.getElementById('btnBanner').addEventListener('click', () => inputBanner.click());
        inputBanner.addEventListener('change', () => pakaiBanner(inputBanner.files[0]));
        editBanner.addEventListener('click', () => pakaiBanner(originalFile, true));
        zoomInput.addEventListener('input', () => { zoom = Number(zoomInput.value); drawCrop(); });
        document.getElementById('bannerCropReset').addEventListener('click', () => { zoom = 1; x = y = 0; drawCrop(); });
        for (const [id, delta] of [['bannerCropMinus', -.1], ['bannerCropPlus', .1]]) {
            document.getElementById(id).addEventListener('click', () => { zoom = Math.max(1, Math.min(3, zoom + delta)); drawCrop(); });
        }
        cropCanvas.addEventListener('pointerdown', e => {
            if (saving || drag) return;
            cropCanvas.setPointerCapture(e.pointerId);
            drag = { id: e.pointerId, px: e.clientX, py: e.clientY, x, y };
        });
        cropCanvas.addEventListener('pointermove', e => {
            if (!drag || drag.id !== e.pointerId) return;
            const r = cropCanvas.getBoundingClientRect();
            x = drag.x + (e.clientX - drag.px) * cropCanvas.width / r.width;
            y = drag.y + (e.clientY - drag.py) * cropCanvas.height / r.height; drawCrop();
        });
        for (const type of ['pointerup', 'pointercancel', 'lostpointercapture']) {
            cropCanvas.addEventListener(type, e => { if (drag?.id === e.pointerId) drag = null; });
        }
        cropCanvas.addEventListener('keydown', e => {
            const moves = { ArrowLeft: [-20, 0], ArrowRight: [20, 0], ArrowUp: [0, -20], ArrowDown: [0, 20] };
            if (!moves[e.key]) return;
            e.preventDefault(); x += moves[e.key][0]; y += moves[e.key][1]; drawCrop();
        });
        document.getElementById('bannerCropCancel').addEventListener('click', () => { if (!saving) cropDialog.close(); });
        cropDialog.addEventListener('cancel', e => { if (saving) e.preventDefault(); });
        cropDialog.addEventListener('close', () => { drag = null; pendingFile = null; image = null; });
        cropApply.addEventListener('click', async () => {
            if (!image || saving) return;
            saving = true; cropApply.disabled = true; cropError.textContent = '';
            try {
                const blob = await new Promise(resolve => cropCanvas.toBlob(resolve, 'image/jpeg', .92));
                if (!blob || blob.size > batasUkuran) throw new Error('Ukuran hasil banner tidak sesuai.');
                const file = new File([blob], 'banner-fomo.jpg', { type: 'image/jpeg' });
                assignFile(file);
                appliedFile = file; originalFile = pendingFile; savedPosition = { zoom, x, y };
                updatePreview(file); cropDialog.close();
            } catch (e) { cropError.textContent = 'Banner gagal diterapkan. Coba lagi atau gunakan browser terbaru.'; }
            finally { saving = false; cropApply.disabled = false; }
        });
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(type => dropzone.addEventListener(type, e => e.preventDefault()));
        dropzone.addEventListener('drop', e => pakaiBanner(e.dataTransfer.files[0]));
         document.getElementById('formKegiatan').addEventListener('submit', e => {
            if (loading || saving || cropDialog.open) e.preventDefault();
        });
        const blokHarga = document.getElementById('blokHarga');
        const kolomHarga = document.getElementById('harga');
        function aturBiaya() {
            const berbayar = document.querySelector('input[name="biaya"]:checked').value === 'berbayar';
            blokHarga.classList.toggle('hidden', !berbayar);
            kolomHarga.required = berbayar;
        }
        document.querySelectorAll('input[name="biaya"]').forEach(r => r.addEventListener('change', aturBiaya));
        aturBiaya();
    </script>
    @include('penyelenggara.partials.script-lokasi-kegiatan')
    <script>
        (() => {
            const form = document.getElementById('formKegiatan');
            const mulai = form.elements.waktu_mulai, selesai = form.elements.waktu_selesai;
            const durasi = document.getElementById('durasiKegiatan');
            const tanggal = form.elements.tanggal, tutup = form.elements.tutup;
            const deadlineHint = document.getElementById('deadlineHint');
            document.querySelectorAll('.schedule-date').forEach(el => {
                el.addEventListener('click', () => { try { el.showPicker(); } catch (_) {} });
            });

            function syncDeadline(resetInvalid = false) {
                const parts = new Intl.DateTimeFormat('en-CA', { timeZone: 'Asia/Jakarta', year: 'numeric', month: '2-digit', day: '2-digit' }).formatToParts(new Date());
                const part = type => parts.find(p => p.type === type).value;
                const today = `${part('year')}-${part('month')}-${part('day')}`;
                tanggal.min = today;
                tutup.min = today;
                tutup.max = tanggal.value || '';
                tutup.disabled = !tanggal.value || tanggal.value < today;
                if (resetInvalid && tutup.value && (!tanggal.value || tutup.value > tanggal.value || tutup.value < today)) tutup.value = '';
                tutup.setCustomValidity(!tutup.disabled && tutup.value && tutup.value > tanggal.value ? 'Batas pendaftaran tidak boleh setelah tanggal kegiatan.' : '');
                deadlineHint.textContent = tutup.disabled ? 'Pilih tanggal kegiatan yang valid terlebih dahulu.' : 'Pendaftaran ditutup paling lambat pada tanggal kegiatan.';
            }
            tanggal.addEventListener('input', () => syncDeadline(true));
            tutup.addEventListener('input', () => syncDeadline());
            syncDeadline();
            function syncDurasi() {
                selesai.setCustomValidity(''); durasi.textContent = '';
                if (!mulai.value || !selesai.value) return;
                const menit = v => { const [h, m] = v.split(':').map(Number); return h * 60 + m; };
                const d = menit(selesai.value) - menit(mulai.value);
                if (d <= 0) { selesai.setCustomValidity('Waktu selesai harus setelah waktu mulai.'); durasi.textContent = 'Waktu selesai harus setelah waktu mulai.'; }
                else durasi.textContent = `Durasi: ${Math.floor(d / 60)} jam ${d % 60} menit`;
            }
            [mulai, selesai].forEach(el => el.addEventListener('input', syncDurasi));
            syncDurasi();

            const panels = [...form.querySelectorAll('[data-event-panel]')];
            const buttons = [...form.querySelectorAll('[data-event-step]')];
            const status = document.getElementById('eventStepStatus');
            const prev = document.getElementById('eventPrev');
            const next = document.getElementById('eventNext');
            const publish = document.getElementById('eventPublish');
            const errorKeys = @json($errors->keys());
            const errorGroups = [
                ['judul', 'kategori', 'kategori_lainnya', 'deskripsi', 'banner'],
                ['format_kegiatan', 'lokasi', 'detail_lokasi', 'tanggal', 'waktu_mulai', 'waktu_selesai', 'tutup'],
                ['biaya', 'harga', 'kuota', 'visibilitas'],
            ];
            let current = 0, unlocked = 0;
            function show(index, focus = false) {
                current = index; unlocked = Math.max(unlocked, index);
                panels.forEach((panel, i) => panel.hidden = i !== index);
                buttons.forEach((button, i) => {
                    if (i === index) button.setAttribute('aria-current', 'step');
                    else button.removeAttribute('aria-current');
                    button.disabled = i > unlocked;
                });
                status.textContent = `Langkah ${index + 1} dari ${panels.length}`;
                prev.hidden = index === 0;
                next.hidden = index === panels.length - 1;
                publish.hidden = index !== panels.length - 1;
                if (focus) panels[index].querySelector('h2').focus();
            }
            function bannerKosong() {
                tampilkanPesanBanner('Foto banner kegiatan wajib diunggah.');
                document.getElementById('btnBanner').focus();
            }
            function validate(index) {
                for (const field of panels[index].querySelectorAll('input,select,textarea')) {
                    if (field.willValidate && !field.checkValidity()) { field.reportValidity(); return false; }
                }
                if (index === 0 && !inputBanner.files.length) { bannerKosong(); return false; }
                return true;
            }
            next.addEventListener('click', () => { if (validate(current)) show(current + 1, true); });
            prev.addEventListener('click', () => show(current - 1, true));
            buttons.forEach((button, i) => button.addEventListener('click', () => {
                if (i <= current || validate(current)) show(i, true);
            }));
            form.addEventListener('invalid', event => {
                const index = panels.findIndex(panel => panel.contains(event.target));
                if (index >= 0 && panels[index].hidden) show(index);
            }, true);
            form.addEventListener('submit', event => {
                if (current < panels.length - 1) { event.preventDefault(); if (validate(current)) show(current + 1, true); return; }
                if (!inputBanner.files.length) { event.preventDefault(); show(0); bannerKosong(); }
            });
            document.getElementById('eventSidebar').hidden = false;
            form.classList.add('event-ready');
            let initial = 0;
            if (errorKeys.length) {
                const match = errorGroups.findIndex(group => errorKeys.some(key => group.includes(key.split('.')[0])));
                initial = match < 0 ? 3 : match;
                unlocked = panels.length - 1;
            }
            show(initial);
        })();
    </script>

    {{-- ===== Script 3: pemilih jam (wheel) ===== --}}
    <script>
        (() => {
            const dialog = document.getElementById('fomoTimeDialog');
            if (!dialog || typeof dialog.showModal !== 'function') return;
            const hour = document.getElementById('wheelHour'), minute = document.getElementById('wheelMinute');
            const title = document.getElementById('wheelTitle'), selection = document.getElementById('wheelSelection');
            const pad = n => String(n).padStart(2, '0');
            let target, trigger;
            const index = el => Math.max(0, Math.min(el.children.length - 1, Math.round(el.scrollTop / 48)));

            function sync() {
                [hour, minute].forEach(el => Array.from(el.children).forEach((option, i) => option.setAttribute('aria-selected', String(i === index(el)))));
                selection.textContent = pad(index(hour)) + ':' + pad(index(minute)) + ' WIB';
            }
            function move(el, i) { el.scrollTop = Math.max(0, Math.min(el.children.length - 1, i)) * 48; sync(); }
            [[hour, 24], [minute, 60]].forEach(([el, count]) => {
                for (let i = 0; i < count; i++) {
                    const option = document.createElement('button'); option.type = 'button'; option.className = 'wheel-option';
                    option.setAttribute('role', 'option'); option.setAttribute('aria-selected', 'false'); option.tabIndex = -1;
                    option.textContent = pad(i); option.addEventListener('click', () => move(el, i)); el.append(option);
                }
                el.addEventListener('scroll', sync, { passive: true });
                el.addEventListener('keydown', e => {
                    const delta = { ArrowUp: -1, ArrowDown: 1, PageUp: -5, PageDown: 5 }[e.key];
                    if (delta) { e.preventDefault(); move(el, index(el) + delta); }
                    else if (e.key === 'Home' || e.key === 'End') { e.preventDefault(); move(el, e.key === 'Home' ? 0 : count - 1); }
                });
            });
            document.querySelectorAll('[data-time-field]').forEach(btn => {
                const input = document.getElementById(btn.dataset.timeField);
                const refresh = () => { btn.querySelector('[data-time-text]').textContent = input.value ? input.value.slice(0, 5) + ' WIB' : 'Pilih jam'; };
                input.classList.add('wheel-enabled'); input.tabIndex = -1; btn.hidden = false; refresh();
                input.addEventListener('input', refresh);
                input.addEventListener('invalid', () => { requestAnimationFrame(() => btn.focus()); });
                btn.addEventListener('click', () => {
                    target = input; trigger = btn; title.textContent = input.name === 'waktu_mulai' ? 'Waktu mulai' : 'Waktu selesai';
                    const [h, m] = (input.value || '09:00').split(':').map(Number);
                    dialog.showModal(); move(hour, h); move(minute, m); hour.focus({ preventScroll: true });
                });
            });
            document.getElementById('wheelCancel').addEventListener('click', () => dialog.close());
            document.getElementById('wheelSave').addEventListener('click', () => {
                if (target) {
                    target.value = pad(index(hour)) + ':' + pad(index(minute));
                    target.dispatchEvent(new Event('input', { bubbles: true }));
                    target.dispatchEvent(new Event('change', { bubbles: true }));
                }
                dialog.close();
            });
            dialog.addEventListener('close', () => trigger?.focus());
        })();
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const kelasKartu = 'fomo-extra-row';
            const kelasSub = 'fomo-extra-label';
            const kelasInputItem = 'fomo-extra-field';
            function buatDaftarDinamis({ wadah, tombolTambah, kosongEl, awal, buatBaris, setelahRender }) {
                const data = Array.isArray(awal) ? awal.map(x => ({ ...x })) : [];
                function render() {
                    wadah.innerHTML = '';
                    data.forEach((item, i) => {
                        const kartu = document.createElement('div');
                        kartu.className = kelasKartu;
                        kartu.innerHTML = buatBaris(item, i);
                        kartu.querySelectorAll('[data-f]').forEach(el => {
                            const f = el.dataset.f;
                            if (el.type === 'file') return;
                            el.value = item[f] ?? '';
                            el.addEventListener('input', () => { data[i][f] = el.value; });
                        });
                        kartu.querySelector('[data-hapus]')?.addEventListener('click', () => {
                            if (item._preview) URL.revokeObjectURL(item._preview);
                            data.splice(i, 1);
                            render();
                        });
                        setelahRender?.(kartu, item, i);
                        wadah.appendChild(kartu);
                    });
                    kosongEl?.classList.toggle('hidden', data.length > 0);
                }
                tombolTambah?.addEventListener('click', () => { data.push({}); render(); });
                render();
            }
            // 1. Agenda
            buatDaftarDinamis({
                wadah: document.getElementById('daftarAgenda'),
                tombolTambah: document.getElementById('tambahAgenda'),
                kosongEl: document.getElementById('kosongAgenda'),
                awal: @json($initAgenda),
                buatBaris: (_, i) =>
                    '<div class="mb-2 flex items-center justify-between">'
                    + '<span class="text-xs font-bold text-[#75000F]">Baris #' + (i + 1) + '</span>'
                    + '<button type="button" data-hapus class="text-xs font-semibold text-[#B4002B] hover:underline">Hapus</button>'
                    + '</div>'
                    + '<div class="grid gap-2.5 sm:grid-cols-3">'
                    + '<label><span class="' + kelasSub + '">Waktu</span><input data-f="waktu" name="agenda[' + i + '][waktu]" type="text" placeholder="09:00 - 10:00" class="' + kelasInputItem + '"></label>'
                    + '<label class="sm:col-span-2"><span class="' + kelasSub + '">Judul Sesi</span><input data-f="judul" name="agenda[' + i + '][judul]" type="text" placeholder="Contoh: Sesi Materi Utama" class="' + kelasInputItem + '"></label>'
                    + '</div>'
                    + '<label class="mt-2.5 block"><span class="' + kelasSub + '">Keterangan Singkat (Opsional)</span><input data-f="deskripsi" name="agenda[' + i + '][deskripsi]" type="text" placeholder="Ringkasan kegiatan pada sesi ini..." class="' + kelasInputItem + '"></label>',
            });
            // 2. Pembicara / Guest Star
            buatDaftarDinamis({
                wadah: document.getElementById('daftarPembicara'),
                tombolTambah: document.getElementById('tambahPembicara'),
                kosongEl: document.getElementById('kosongPembicara'),
                awal: @json($initPembicara, JSON_UNESCAPED_SLASHES),
                buatBaris: (_, i) =>
                    '<div class="mb-2.5 flex items-center justify-between">'
                    + '<span class="text-xs font-bold text-[#75000F]">Item #' + (i + 1) + '</span>'
                    + '<button type="button" data-hapus class="text-xs font-semibold text-[#B4002B] hover:underline">Hapus</button>'
                    + '</div>'
                    + '<div class="grid gap-2.5 sm:grid-cols-3">'
                    + '<label><span class="' + kelasSub + '">Peran / Label</span><input data-f="peran" name="pembicara[' + i + '][peran]" type="text" placeholder="Guest Star / Pembicara" class="' + kelasInputItem + '"></label>'
                    + '<label><span class="' + kelasSub + '">Nama Lengkap</span><input data-f="nama" name="pembicara[' + i + '][nama]" type="text" placeholder="Nama lengkap" class="' + kelasInputItem + '"></label>'
                    + '<label><span class="' + kelasSub + '">Jabatan / Keahlian</span><input data-f="jabatan" name="pembicara[' + i + '][jabatan]" type="text" placeholder="Contoh: Vokalis / Founder" class="' + kelasInputItem + '"></label>'
                    + '</div>'
                    + '<label class="mt-2.5 block"><span class="' + kelasSub + '">Bio Singkat (Opsional)</span><input data-f="bio" name="pembicara[' + i + '][bio]" type="text" placeholder="Profil singkat pengisi acara..." class="' + kelasInputItem + '"></label>'
                    + '<div class="mt-2.5 flex flex-wrap items-center gap-3">'
                    + '<img data-prev alt="Foto" class="hidden h-12 w-12 rounded-full border border-[#F5C6D0] object-cover">'
                    + '<span data-inisial class="grid h-12 w-12 place-items-center rounded-full bg-[#FFE3E3] text-sm font-bold text-[#75000F]">?</span>'
                    + '<label class="flex items-center gap-2 text-xs"><input type="checkbox" data-pilih-foto> Tambahkan foto (opsional)</label>'
                    + '<button type="button" data-foto class="hidden rounded-full bg-[#FFE3E3] px-4 py-2 text-[11px] font-semibold text-[#720011] transition hover:bg-[#ffd3d3]">Pilih Foto</button>'
                    + '<input data-f="foto" name="pembicara[' + i + '][foto]" type="file" accept="image/png,image/jpeg,image/webp" class="sr-only" tabindex="-1">'
                    + '</div>',
                setelahRender: (kartu, item) => {
                    const tombolFoto = kartu.querySelector('[data-foto]');
                    const inputFoto = kartu.querySelector('[data-f="foto"]');
                    const prev = kartu.querySelector('[data-prev]');
                    const pilihan = kartu.querySelector('[data-pilih-foto]');
                    const inisial = kartu.querySelector('[data-inisial]');
                    const nama = kartu.querySelector('[data-f="nama"]');
                    const updateInitial = () => {
                        inisial.textContent = nama.value.trim().split(/\s+/).filter(Boolean).slice(0, 2).map(s => s[0].toUpperCase()).join('') || '?';
                    };
                    nama.addEventListener('input', updateInitial); updateInitial();
                    const updateFoto = () => {
                        const url = item._preview || item.foto_url || '';
                        if (url) prev.src = url; else prev.removeAttribute('src');
                        prev.classList.toggle('hidden', !url);
                        inisial.classList.toggle('hidden', !!url);
                        tombolFoto.classList.toggle('hidden', !pilihan.checked);
                        tombolFoto.textContent = url ? 'Ganti Foto' : 'Pilih Foto';
                    };

                    pilihan.checked = item._photoEnabled ?? !!(item._file || item.foto_url);
                    if (item._file) { const dt = new DataTransfer(); dt.items.add(item._file); inputFoto.files = dt.files; }

                    pilihan.addEventListener('change', () => {
                        item._photoEnabled = pilihan.checked;
                        if (!pilihan.checked) {
                            inputFoto.value = ''; delete item._file;
                            if (item._preview) URL.revokeObjectURL(item._preview);
                            delete item._preview;
                        }
                        updateFoto();
                    });
                    tombolFoto.addEventListener('click', () => inputFoto.click());
                    inputFoto.addEventListener('change', () => {
                        const f = inputFoto.files?.[0];
                        if (!f) return;
                        if (!['image/png', 'image/jpeg', 'image/webp'].includes(f.type) || f.size > 5 * 1024 * 1024) {
                            alert('Gunakan PNG, JPG atau WEBP maksimal 5MB.');
                            inputFoto.value = '';
                            if (item._file) { const dt = new DataTransfer(); dt.items.add(item._file); inputFoto.files = dt.files; }
                            return;
                        }
                        if (item._preview) URL.revokeObjectURL(item._preview);
                        item._file = f; item._preview = URL.createObjectURL(f); updateFoto();
                    });
                    updateFoto();
                },
            });
            buatDaftarDinamis({
                wadah: document.getElementById('daftarPerlengkapan'),
                tombolTambah: document.getElementById('tambahPerlengkapan'),
                kosongEl: document.getElementById('kosongPerlengkapan'),
                awal: @json($initPerlengkapan),
                buatBaris: (_, i) =>
                    '<div class="mb-2 flex items-center justify-between">'
                    + '<span class="text-xs font-bold text-[#75000F]">Item #' + (i + 1) + '</span>'
                    + '<button type="button" data-hapus class="text-xs font-semibold text-[#B4002B] hover:underline">Hapus</button>'
                    + '</div>'
                    + '<div class="grid gap-2.5 sm:grid-cols-2">'
                    + '<label><span class="' + kelasSub + '">Nama Perlengkapan / Syarat</span><input data-f="nama" name="perlengkapan[' + i + '][nama]" type="text" placeholder="Contoh: Membawa E-Tiket FOMO" class="' + kelasInputItem + '"></label>'
                    + '<label><span class="' + kelasSub + '">Keterangan Singkat (Opsional)</span><input data-f="ket" name="perlengkapan[' + i + '][ket]" type="text" placeholder="Catatan tambahan untuk peserta..." class="' + kelasInputItem + '"></label>'
                    + '</div>',
            });
        });
    </script>
</body>
</html>