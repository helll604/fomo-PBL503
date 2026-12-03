@extends('prototype.admin.layout')

@section('title', 'FOMO Admin - Tinjau Berkas Komunitas Kreatif')
@section('content_class', 'content--events')

@section('content')
    @php
        // ===== DUMMY DATA =====
        $backUrl = route('demo.admin.penyelenggara');
        $backLabel = 'Kembali ke Kelola Penyelenggara';

        $profile = [
            'id' => 1,
            'initials' => 'KK',
            'org' => 'Komunitas Kreatif',
            'email' => 'kreatif@demo.com',
            'status' => 'pending',
            'status_label' => 'Menunggu Tinjauan',
            'submitted' => '12 Des 2025',
            'pct' => 80,
            'ok' => 8,
            'total' => 10,
        ];

        $groups = [
            'Identitas Penanggung Jawab' => [
                ['icon' => 'person', 'label' => 'Nama Lengkap (Sesuai KTP)', 'value' => 'Rahel Tarigan', 'hint' => null, 'state' => 'ok'],
                ['icon' => 'idcard', 'label' => 'Nomor KTP', 'value' => '3171xxxxxxxxxxxx', 'hint' => 'Terverifikasi', 'state' => 'ok'],
                ['icon' => 'phone', 'label' => 'Nomor WhatsApp', 'value' => '081234567890', 'hint' => null, 'state' => 'ok'],
                ['icon' => 'mail', 'label' => 'Email Resmi', 'value' => 'kreatif@demo.com', 'hint' => 'Email terverifikasi OTP', 'state' => 'ok'],
            ],
            'Legalitas Komunitas' => [
                ['icon' => 'filewarn', 'label' => 'Akta Pendirian / SK Kemenkumham', 'value' => 'Ada', 'hint' => null, 'state' => 'ok'],
                ['icon' => 'pin', 'label' => 'Alamat Domisili', 'value' => 'Jl. Sudirman No. 12, Jakarta', 'hint' => null, 'state' => 'ok'],
                ['icon' => 'bank', 'label' => 'Rekening Pencairan (Escrow)', 'value' => 'BCA - 1234 5678 90', 'hint' => 'Nama rekening identik dengan penanggung jawab', 'state' => 'ok'],
            ],
            'Kelengkapan Berkas' => [
                ['icon' => 'camera', 'label' => 'Foto Profil Komunitas', 'value' => 'Belum diisi', 'hint' => 'Disarankan mengunggah logo komunitas', 'state' => 'warn'],
                ['icon' => 'clipboard', 'label' => 'Dokumen Portofolio Event', 'value' => 'Belum diisi', 'hint' => 'Opsional, tapi menambah kredibilitas', 'state' => 'warn'],
                ['icon' => 'shieldcheck', 'label' => 'Pernyataan Kebenaran Data', 'value' => 'Disetujui', 'hint' => null, 'state' => 'ok'],
            ],
        ];

        $verdict = [
            'key' => 'warn',
            'title' => 'Hampir Lengkap',
            'text' => 'Beberapa berkas opsional belum diisi. Kamu tetap bisa menyetujui penyelenggara ini.',
        ];

        $canApprove = true;
        $approveBlocker = null;

        $sla = [
            'state' => 'warn',
            'label' => 'Sisa 10 jam',
            'pct' => 60,
            'deadline' => '14 Des 2025, 14:00 WIB',
            'done' => false,
            'late' => false,
        ];

        $timeline = [
            ['state' => 'ok', 'title' => 'Pendaftaran Akun', 'note' => '12 Des 2025, 09:00'],
            ['state' => 'ok', 'title' => 'Verifikasi Email', 'note' => '12 Des 2025, 09:05'],
            ['state' => 'ok', 'title' => 'Pengisian Data & Berkas', 'note' => '12 Des 2025, 10:30'],
            ['state' => 'current', 'title' => 'Tinjauan Admin', 'note' => 'Sedang diproses'],
            ['state' => 'pending', 'title' => 'Keputusan Akhir', 'note' => 'Menunggu'],
        ];

        $events = [
            ['title' => 'Workshop UI/UX untuk Pemula', 'date' => '15 Des 2025', 'status' => 'Aktif'],
            ['title' => 'Seminar AI & Masa Depan Kerja', 'date' => '20 Des 2025', 'status' => 'Aktif'],
        ];
        $eventTotal = count($events);
    @endphp

    <a href="{{ $backUrl }}" class="dt-back">
      <svg class="ico"><use href="#i-chevleft"/></svg> {{ $backLabel }}
    </a>

    {{-- Hero --}}
    <section class="rv-hero">
      <div class="rv-id">
        <span class="rv-avatar">{{ $profile['initials'] }}</span>
        <div>
          <div class="rv-chips">
            <span class="dt-glass"><i class="dot dot-{{ $profile['status'] === 'terverifikasi' ? 'published' : ($profile['status'] === 'pending' ? 'pending' : 'dibatalkan') }}"></i>{{ $profile['status_label'] }}</span>
            <span class="dt-glass">Diajukan {{ $profile['submitted'] }}</span>
          </div>
          <h1>{{ $profile['org'] }}</h1>
          <p>{{ $profile['email'] }}</p>
        </div>
      </div>

      <div class="rv-ring" style="--p: {{ $profile['pct'] }}">
        <div class="rv-ring-in">
          <strong>{{ $profile['pct'] }}%</strong>
          <small>{{ $profile['ok'] }}/{{ $profile['total'] }} lengkap</small>
        </div>
      </div>
    </section>

    <section class="rv-grid">

      {{-- KIRI: pemeriksaan berkas --}}
      <article class="dt-card">
        <header class="dt-card-head">
          <span class="dt-ico"><svg class="ico"><use href="#i-clipboard"/></svg></span>
          <h2>Pemeriksaan Data Pendaftaran</h2>
        </header>

        @foreach ($groups as $title => $items)
          <h3 class="rv-sec">{{ $title }}</h3>
          <div class="rv-list">
            @foreach ($items as $it)
              <div class="rv-item rv-{{ $it['state'] }}">
                <span class="dt-ico"><svg class="ico"><use href="#i-{{ $it['icon'] }}"/></svg></span>
                <div class="rv-body">
                  <small>{{ $it['label'] }}</small>
                  <b class="{{ $it['value'] === 'Belum diisi' ? 'is-empty' : '' }}">{{ $it['value'] }}</b>
                  @if ($it['hint'])<em>{{ $it['hint'] }}</em>@endif
                </div>
                <span class="rv-st rv-st-{{ $it['state'] }}">
                  <svg class="ico"><use href="#i-{{ $it['state'] === 'ok' ? 'check' : ($it['state'] === 'warn' ? 'alerttri' : 'x') }}"/></svg>
                </span>
              </div>
            @endforeach
          </div>
        @endforeach
      </article>

      {{-- Kanan --}}
      <div class="dt-col rv-side">

        {{-- Keputusan --}}
        <article class="dt-card">
          <header class="dt-card-head">
            <span class="dt-ico"><svg class="ico"><use href="#i-shieldcheck"/></svg></span>
            <h2>Keputusan</h2>
          </header>

          <div class="rv-verdict rv-verdict-{{ $verdict['key'] }}">
            <span class="rv-verdict-ico"><svg class="ico"><use href="#i-{{ $verdict['key'] === 'ok' ? 'check' : ($verdict['key'] === 'warn' ? 'alerttri' : 'x') }}"/></svg></span>
            <div>
              <strong>{{ $verdict['title'] }}</strong>
              <p>{{ $verdict['text'] }}</p>
            </div>
          </div>

          @if ($profile['status'] !== 'terverifikasi')
            @if ($canApprove)
              <form onsubmit="alert('Mode Demo: Setujui penyelenggara tidak berfungsi.'); return false;">
                <button type="submit" class="dt-btn dt-btn-primary"><svg class="ico"><use href="#i-check"/></svg>Setujui Penyelenggara</button>
              </form>
            @else
              <button type="button" class="dt-btn dt-btn-disabled" disabled><svg class="ico"><use href="#i-ban"/></svg>Setujui Penyelenggara</button>
              <p class="rv-lock">{{ $approveBlocker }}</p>
            @endif
          @endif

          @if ($profile['status'] !== 'belum')
            <form onsubmit="alert('Mode Demo: Tolak/Cabut tidak berfungsi.'); return false;">
              <button type="submit" class="dt-btn dt-btn-danger">
                <svg class="ico"><use href="#i-x"/></svg>{{ $profile['status'] === 'terverifikasi' ? 'Cabut Verifikasi' : 'Tolak Pengajuan' }}
              </button>
            </form>
          @endif
        </article>

        {{-- Batas waktu tinjauan --}}
        @if ($sla)
          @php
            $slaTag = !empty($sla['done'])
                ? ($sla['late'] ? 'Melewati batas' : 'Tepat waktu')
                : match ($sla['state']) { 'late' => 'Lewat batas', 'urgent' => 'Mendesak', 'warn' => 'Segera', default => 'Aman' };
            $slaTagClass = match ($sla['state']) { 'late' => 'dt-tag-no', 'urgent' => 'dt-tag-urgent', 'warn' => 'dt-tag-pending', default => 'dt-tag-ok' };
          @endphp
          <article class="dt-card">
            <header class="dt-card-head">
              <span class="dt-ico"><svg class="ico"><use href="#i-clock"/></svg></span>
              <h2>Batas Waktu Tinjauan</h2>
              <span class="dt-tag {{ $slaTagClass }}"><i></i>{{ $slaTag }}</span>
            </header>

            <div class="sla-main sla-text-{{ $sla['state'] }}">
              <strong>{{ $sla['label'] }}</strong>
              <small>Maksimal 2×24 jam sejak pengajuan masuk</small>
            </div>
            <div class="sla-track sla-bar-{{ $sla['state'] }}"><i style="width: {{ $sla['pct'] }}%"></i></div>
            <p class="sla-note">Batas akhir: {{ $sla['deadline'] }}</p>
          </article>
        @endif

        {{-- Alur verifikasi --}}
        <article class="dt-card">
          <header class="dt-card-head">
            <span class="dt-ico"><svg class="ico"><use href="#i-clock"/></svg></span>
            <h2>Alur Verifikasi</h2>
          </header>

          <ol class="rv-tl">
            @foreach ($timeline as $step)
              <li class="rv-step rv-step-{{ $step['state'] }}">
                <span class="rv-dot"></span>
                <div><strong>{{ $step['title'] }}</strong><small>{{ $step['note'] }}</small></div>
              </li>
            @endforeach
          </ol>
        </article>

        {{-- Kegiatan --}}
        <article class="dt-card">
          <header class="dt-card-head">
            <span class="dt-ico"><svg class="ico"><use href="#i-ticket"/></svg></span>
            <h2>Kegiatan Penyelenggara</h2>
            <span class="dt-tag dt-tag-plain">{{ $eventTotal }} kegiatan</span>
          </header>

          @forelse ($events as $ev)
            <div class="rv-ev">
              <div><strong>{{ $ev['title'] }}</strong><small>{{ $ev['date'] }}</small></div>
              <span class="dt-tag dt-tag-plain">{{ $ev['status'] }}</span>
            </div>
          @empty
            <p class="rv-empty">Belum ada kegiatan yang dibuat.</p>
          @endforelse
        </article>
      </div>
    </section>

    {{-- PATCH RESPONSIVE KHUSUS HALAMAN INI --}}
    <style>
      @media (max-width: 1024px) {
        .rv-hero { flex-direction: column; align-items: flex-start; gap: 20px; }
        .rv-ring { align-self: center; }
        .rv-grid { grid-template-columns: 1fr !important; }
      }
      @media (max-width: 640px) {
        .rv-hero { padding: 20px !important; }
        .rv-id { flex-direction: column; text-align: center; align-items: center; gap: 12px; }
        .rv-chips { justify-content: center; flex-wrap: wrap; }
        .rv-ring { width: 120px; height: 120px; }
        .rv-ring-in strong { font-size: 1.2rem; }
        .rv-ring-in small { font-size: 0.65rem; }
        .rv-sec { font-size: 0.85rem; margin-top: 16px; }
        .rv-item { align-items: flex-start; }
        .rv-body b { word-break: break-word; }
        .rv-verdict { flex-direction: column; align-items: flex-start; gap: 10px; }
        .rv-ev { flex-direction: column; align-items: flex-start; gap: 6px; }
        .dt-btn { width: 100%; }
      }
    </style>
@endsection