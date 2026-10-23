<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>FOMO Admin - Ringkasan Platform</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=MuseoModerno:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="{{ asset('css/admin-dashboard.css') }}" />
</head>
<body>

@php
  /* Data $stats, $requests, $categories, $chartMax, dll dikirim dari DashboardController */
  $nav = [
    ['label' => 'Ringkasan',    'icon' => 'grid',     'active' => true],
    ['label' => 'Kegiatan',     'icon' => 'calendar'],
    ['label' => 'Peserta',      'icon' => 'users'],
    ['label' => 'Penyelenggara','icon' => 'badge'],
    ['label' => 'Notifikasi',   'icon' => 'bell', 'badge' => 5],
  ];
@endphp

{{-- ===== SPRITE IKON ===== --}}
<svg width="0" height="0" style="position:absolute" aria-hidden="true">
  <defs>
    <symbol id="i-grid" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></symbol>
    <symbol id="i-calendar" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/></symbol>
    <symbol id="i-users" viewBox="0 0 24 24"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c0-3.6 2.9-6 6.5-6s6.5 2.4 6.5 6"/><path d="M16 4.6a3.5 3.5 0 0 1 0 6.8M18 14.4c2 .7 3.5 2.6 3.5 5.6"/></symbol>
    <symbol id="i-badge" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="m8.5 12.3 2.3 2.3 4.7-5"/></symbol>
    <symbol id="i-bell" viewBox="0 0 24 24"><path d="M6 17V11a6 6 0 1 1 12 0v6l1.5 2h-15L6 17Z"/><path d="M10 21a2 2 0 0 0 4 0"/></symbol>
    <symbol id="i-ticket" viewBox="0 0 24 24"><path d="M3 9a2 2 0 0 0 0 6v3h18v-3a2 2 0 0 1 0-6V6H3v3Z"/><path d="M14 6v12" stroke-dasharray="2 2.5"/></symbol>
    <symbol id="i-store" viewBox="0 0 24 24"><path d="M3 9 4.5 4h15L21 9"/><path d="M3 9a3 3 0 0 0 6 0 3 3 0 0 0 6 0 3 3 0 0 0 6 0"/><path d="M5 12v8h14v-8"/><path d="M10 20v-4h4v4"/></symbol>
    <symbol id="i-filewarn" viewBox="0 0 24 24"><path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8l-5-5Z"/><path d="M14 3v5h5M12 11.5v3.5M12 18h.01"/></symbol>
    <symbol id="i-bank" viewBox="0 0 24 24"><path d="m3 9 9-5 9 5H3Z"/><path d="M5 9v9M10 9v9M14 9v9M19 9v9M3 20h18"/></symbol>
    <symbol id="i-shield" viewBox="0 0 24 24"><path d="M12 3 4.5 6v5.5c0 4.6 3.1 8 7.5 9.5 4.4-1.5 7.5-4.9 7.5-9.5V6L12 3Z"/></symbol>
    <symbol id="i-shieldcheck" viewBox="0 0 24 24"><path d="M12 3 4.5 6v5.5c0 4.6 3.1 8 7.5 9.5 4.4-1.5 7.5-4.9 7.5-9.5V6L12 3Z"/><path d="m8.8 12 2.2 2.2 4.2-4.4"/></symbol>
    <symbol id="i-chart" viewBox="0 0 24 24"><rect x="3" y="12" width="4.5" height="9" rx="1"/><rect x="9.8" y="3" width="4.5" height="18" rx="1"/><rect x="16.5" y="8" width="4.5" height="13" rx="1"/></symbol>
    <symbol id="i-person" viewBox="0 0 24 24"><circle cx="12" cy="8" r="3.8"/><path d="M4.5 21c0-4 3.4-6.5 7.5-6.5s7.5 2.5 7.5 6.5"/></symbol>
    <symbol id="i-user-plus" viewBox="0 0 24 24"><circle cx="9" cy="8" r="3.8"/><path d="M2.5 20c0-3.8 2.9-6 6.5-6 1.4 0 2.7.3 3.7.9M18 14v6M15 17h6"/></symbol>
    <symbol id="i-chevron" viewBox="0 0 24 24"><path d="m9 6 6 6-6 6"/></symbol>
    <symbol id="i-logout" viewBox="0 0 24 24"><path d="M10 4H6a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h4M16 8l4 4-4 4M20 12H9"/></symbol>
  </defs>
</svg>

{{-- ===== SIDEBAR ===== --}}
<aside class="sidebar">
  <div class="brand">
    <div class="brand-logo">FOMO</div>
    <div class="brand-sub">ADMIN</div>
  </div>

  <nav class="nav">
    @foreach ($nav as $item)
      <a href="#" class="nav-item {{ !empty($item['active']) ? 'is-active' : '' }}">
        <svg class="ico"><use href="#i-{{ $item['icon'] }}"/></svg>
        <span>{{ $item['label'] }}</span>
        @isset($item['badge'])<span class="nav-badge">{{ $item['badge'] }}</span>@endisset
      </a>
    @endforeach
  </nav>

  <div class="user-card">
    <span class="user-avatar"><svg class="ico"><use href="#i-person"/></svg></span>
    <div class="user-meta">
      <strong>{{ $adminName }}</strong>
      <span>Administrator</span>
    </div>
    <button class="user-logout" type="button" aria-label="Keluar"><svg class="ico"><use href="#i-logout"/></svg></button>
  </div>
</aside>

{{-- ===== MAIN ===== --}}
<div class="main">
  <div class="topbar">
    <button class="top-avatar" type="button" aria-label="Akun"><svg class="ico"><use href="#i-person"/></svg></button>
  </div>

  <div class="content">
    <div class="page-head">
      <div>
        <h1>Ringkasan Platform</h1>
        <p>Pantau kesehatan ekosistem kegiatan, verifikasi pengajuan penyelenggara, dan status peserta secara real-time.</p>
      </div>
      <div class="date-chip">
        <svg class="ico"><use href="#i-calendar"/></svg>
        Hari ini, {{ $today }}
      </div>
    </div>

    @if (session('status'))
      <p class="flash">{{ session('status') }}</p>
    @endif

    {{-- Kartu statistik --}}
    <section class="stats">
      @foreach ($stats as $s)
        <article class="card stat">
          <span class="stat-icon"><svg class="ico"><use href="#i-{{ $s['icon'] }}"/></svg></span>
          <div class="stat-value">{{ $s['value'] }}</div>
          <div class="stat-label">{{ $s['label'] }}</div>
          <div class="stat-note">{{ $s['note'] }}</div>
        </article>
      @endforeach
    </section>

    <section class="grid-2">
      {{-- KIRI: Pengajuan --}}
      <article class="card panel">
        <header class="panel-head">
          <span class="head-icon"><svg class="ico"><use href="#i-user-plus"/></svg></span>
          <h2>Pengajuan Penyelenggara Baru</h2>
          <span class="chip chip-soft">{{ $pendingCount }} Butuh Verifikasi</span>
        </header>

        <div class="req-list">
          @forelse ($requests as $r)
            <div class="req">
              <div class="req-top">
                <span class="req-avatar">{{ $r['ini'] }}</span>
                <strong class="req-name">{{ $r['name'] }}</strong>
                <span class="chip chip-cat">{{ $r['cat'] }}</span>
                <span class="chip chip-status">{{ $r['status'] }}</span>
              </div>
              <div class="req-pj">Penanggung Jawab: {{ $r['pj'] }} • Diajukan {{ $r['time'] }}</div>
              <div class="req-bottom">
                <span class="req-info"><svg class="ico"><use href="#i-{{ $r['icon'] }}"/></svg>{{ $r['info'] }}</span>
                <span class="req-actions">
                  <a href="#" class="btn btn-ghost">Tinjau Berkas</a>
                  @if ($r['reject'])
                    <form method="POST" action="{{ route('admin.organizers.reject', $r['id']) }}">@csrf
                      <button type="submit" class="btn btn-pink">Tolak</button>
                    </form>
                  @else
                    <form method="POST" action="{{ route('admin.organizers.approve', $r['id']) }}">@csrf
                      <button type="submit" class="btn btn-solid">Setujui</button>
                    </form>
                  @endif
                </span>
              </div>
            </div>
          @empty
            <p class="empty">Tidak ada pengajuan yang menunggu.</p>
          @endforelse
        </div>
      </article>

      {{-- KANAN: Escrow + Chart --}}
      <div class="col-stack">
        <article class="card panel">
          <header class="panel-head">
            <span class="head-icon"><svg class="ico"><use href="#i-shield"/></svg></span>
            <h2>Status Rekening Escrow Host</h2>
            <span class="chip chip-soft">{{ $escrowCount }} Terverifikasi</span>
          </header>
          <div class="escrow-box">
            <div class="escrow-row"><strong>Penyaluran Dana Aman</strong><strong>100% Proteksi</strong></div>
            <p>Seluruh transaksi pendaftaran kegiatan ditampung pada rekening penampung resmi (escrow) FOMO sebelum diteruskan ke pihak penyelenggara setelah kegiatan selesai.</p>
          </div>
          <a href="#" class="escrow-link">
            <svg class="ico"><use href="#i-shieldcheck"/></svg>
            <span>Kepatuhan Finansial Terpenuhi</span>
            <svg class="ico chev"><use href="#i-chevron"/></svg>
          </a>
        </article>

        <article class="card panel">
          <header class="panel-head">
            <span class="head-icon"><svg class="ico"><use href="#i-chart"/></svg></span>
            <div class="head-text">
              <h2>Popularitas Kategori Event</h2>
              <p>Distribusi {{ $activeEvents }} kegiatan aktif berdasarkan kategori</p>
            </div>
            <span class="chip chip-soft">Bulan ini</span>
          </header>

          <div class="chart" style="--max: {{ $chartMax }}">
            <div class="chart-grid">
              @for ($t = $chartMax; $t >= 0; $t -= 10)
                <div class="grid-line"><span>{{ $t }}</span></div>
              @endfor
            </div>
            <div class="chart-bars">
              @foreach ($categories as $c)
                <div class="bar-col">
                  <span class="bar-value">{{ $c['value'] }}</span>
                  <div class="bar" style="--v: {{ $c['value'] }}; background: {{ $c['color'] }}"></div>
                </div>
              @endforeach
            </div>
            <div class="chart-labels">
              @foreach ($categories as $c)<span>{{ $c['short'] }}</span>@endforeach
            </div>
          </div>

          <ul class="legend">
            @foreach ($categories as $c)
              <li><i style="background: {{ $c['color'] }}"></i><span>{{ $c['label'] }} <b>{{ $c['value'] }} ({{ $c['pct'] }}%)</b></span></li>
            @endforeach
          </ul>
        </article>
      </div>
    </section>
  </div>
</div>

</body>
</html>