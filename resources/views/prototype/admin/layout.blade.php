<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>@yield('title', 'FOMO Admin')</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=MuseoModerno:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="{{ asset('css/admin-dashboard.css') }}" />
  {{-- TAMBAHAN RESPONSIVE PATCH --}}
  <style>
    /* RESPONSIVE PATCH: Sidebar mobile toggle */
    @media (max-width: 1024px) {
      .sidebar {
        position: fixed;
        left: 0;
        top: 0;
        bottom: 0;
        z-index: 60;
        transform: translateX(-100%);
        transition: transform .3s ease;
      }
      .sidebar.is-open { transform: translateX(0); }
      .sidebar-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,.45);
        z-index: 55;
      }
      .sidebar-overlay.is-open { display: block; }
      .main { margin-left: 0 !important; }
      .topbar { padding-left: 56px; }
      .menu-toggle {
        display: flex !important;
        position: fixed;
        top: 12px;
        left: 12px;
        z-index: 70;
        width: 40px; height: 40px;
        align-items: center;
        justify-content: center;
        background: #fff;
        border: 1px solid #eee;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0,0,0,.06);
        cursor: pointer;
      }
    }
    @media (min-width: 1025px) {
      .menu-toggle { display: none !important; }
    }

    /* RESPONSIVE PATCH: Page head */
    @media (max-width: 640px) {
      .page-head { flex-direction: column; gap: 12px; align-items: flex-start !important; }
      .page-head h1 { font-size: 1.4rem; }
      .stats { grid-template-columns: 1fr 1fr !important; }
    }
    @media (max-width: 420px) {
      .stats { grid-template-columns: 1fr !important; }
    }

    /* RESPONSIVE PATCH: Grid 2 kolom */
    @media (max-width: 1024px) {
      .grid-2 { grid-template-columns: 1fr !important; }
    }

    /* RESPONSIVE PATCH: Tabel admin (event, peserta, host) */
    @media (max-width: 900px) {
      .t-head, .pt-head, .hp-thead { display: none !important; }
      .t-row, .pt-row, .hp-row {
        display: flex !important;
        flex-direction: column;
        gap: 10px;
        padding: 16px !important;
        border-bottom: 1px solid #f0e7e7;
      }
      .t-row > *, .pt-row > *, .hp-row > * { width: 100% !important; }
      .t-act, .pt-actions, .hp-acts { flex-wrap: wrap; gap: 8px; }
    }
  </style>
</head>
<body>

@php
  // DUMMY DATA (ganti auth asli)
  $avatarUrl = null;
  $adminName = 'Admin FOMO';
  $adminEmail = 'admin@demo.com';
  $adminInitial = 'A';
  $unreadNotif = 2;

  $nav = [
    ['label' => 'Ringkasan',     'icon' => 'grid',     'href' => route('demo.admin.dashboard'), 'active' => request()->routeIs('demo.admin.dashboard')],
    ['label' => 'Kegiatan',      'icon' => 'ticket',   'href' => route('demo.admin.kegiatan'), 'active' => request()->routeIs('demo.admin.kegiatan*')],
    ['label' => 'Peserta',       'icon' => 'users',    'href' => route('demo.admin.peserta'), 'active' => request()->routeIs('demo.admin.peserta*')],
    ['label' => 'Penyelenggara', 'icon' => 'badge',    'href' => route('demo.admin.penyelenggara'), 'active' => request()->routeIs('demo.admin.penyelenggara*')],
    ['label' => 'Notifikasi',    'icon' => 'bell',     'href' => route('demo.admin.notifikasi'), 'active' => request()->routeIs('demo.admin.notifikasi*'), 'badge' => $unreadNotif],
  ];
@endphp

{{-- Tombol menu mobile --}}
<button class="menu-toggle" id="menuToggle" aria-label="Buka menu">
  <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#70020F" stroke-width="2"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
</button>
<div class="sidebar-overlay" id="sidebarOverlay"></div>

{{-- Sprite ikon (TIDAK DIUBAH) --}}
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
    <symbol id="i-download" viewBox="0 0 24 24"><path d="M12 4v11M7.5 10.5 12 15l4.5-4.5M4 19h16"/></symbol>
    <symbol id="i-search" viewBox="0 0 24 24"><circle cx="11" cy="11" r="6.5"/><path d="m16 16 4 4"/></symbol>
    <symbol id="i-trend" viewBox="0 0 24 24"><path d="m4 16 6-6 4 4 6-7"/><path d="M15 7h5v5"/></symbol>
    <symbol id="i-clock" viewBox="0 0 24 24"><circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3 2"/></symbol>
    <symbol id="i-calendarcheck" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/><path d="m9 15 2 2 4-4"/></symbol>
    <symbol id="i-clipboard" viewBox="0 0 24 24"><rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4V3h6v1"/><path d="m9 13 2.2 2.2L15.5 11"/></symbol>
    <symbol id="i-alertcircle" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7.5V13M12 16.5h.01"/></symbol>
    <symbol id="i-alerttri" viewBox="0 0 24 24"><path d="M12 4 3 19h18L12 4Z"/><path d="M12 10v4M12 17h.01"/></symbol>
    <symbol id="i-clipboardclock" viewBox="0 0 24 24"><rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4V3h6v1"/><circle cx="12" cy="14" r="3.2"/><path d="M12 12.4V14l1.1.8"/></symbol>
    <symbol id="i-pin" viewBox="0 0 24 24"><path d="M12 21s-6.5-5.6-6.5-11a6.5 6.5 0 0 1 13 0c0 5.4-6.5 11-6.5 11Z"/><circle cx="12" cy="10" r="2.4"/></symbol>
    <symbol id="i-phone" viewBox="0 0 24 24"><path d="M5 4h3.5l1.5 4-2 1.3a11 11 0 0 0 6.7 6.7L16 14l4 1.5V19a2 2 0 0 1-2 2A15 15 0 0 1 3 6a2 2 0 0 1 2-2Z"/></symbol>
    <symbol id="i-mail" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3.5 7 8.5 6 8.5-6"/></symbol>
    <symbol id="i-ban" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="m5.7 5.7 12.6 12.6"/></symbol>
    <symbol id="i-check" viewBox="0 0 24 24"><path d="m5 12.5 4.5 4.5L19 7.5"/></symbol>
    <symbol id="i-x" viewBox="0 0 24 24"><path d="M6 6l12 12M18 6 6 18"/></symbol>
    <symbol id="i-chevdown" viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></symbol>
    <symbol id="i-swap" viewBox="0 0 24 24"><path d="M7 7h11l-3-3M17 17H6l3 3"/></symbol>
    <symbol id="i-idcard" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="9" cy="11" r="2.2"/><path d="M5.8 16c.6-1.4 1.8-2.1 3.2-2.1s2.6.7 3.2 2.1M14.5 10h3.5M14.5 13.5H18"/></symbol>
    <symbol id="i-lock" viewBox="0 0 24 24"><rect x="5" y="11" width="14" height="9" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/></symbol>
    <symbol id="i-camera" viewBox="0 0 24 24"><path d="M4 8h3l1.6-2.4h6.8L17 8h3v11H4V8Z"/><circle cx="12" cy="13" r="3.4"/></symbol>
    <symbol id="i-chevleft" viewBox="0 0 24 24"><path d="m15 6-6 6 6 6"/></symbol>
  </defs>
</svg>

{{-- Sidebar --}}
<aside class="sidebar" id="sidebar">
  <div class="brand">
    <div class="brand-logo">FOMO</div>
    <div class="brand-sub">ADMIN</div>
  </div>

  <nav class="nav">
    @foreach ($nav as $item)
      <a href="{{ $item['href'] }}" class="nav-item {{ !empty($item['active']) ? 'is-active' : '' }}">
        <svg class="ico"><use href="#i-{{ $item['icon'] }}"/></svg>
        <span>{{ $item['label'] }}</span>
        @if (!empty($item['badge']))<span class="nav-badge">{{ $item['badge'] }}</span>@endif
      </a>
    @endforeach
  </nav>

  <div class="user-card">
    <a href="{{ route('demo.admin.profil') }}" class="user-link" title="Kelola akun">
      <span class="user-avatar">
        @if ($avatarUrl)<img src="{{ $avatarUrl }}" alt="">@else<svg class="ico"><use href="#i-person"/></svg>@endif
      </span>
      <div class="user-meta">
        <strong>{{ $adminName }}</strong>
        <span>Administrator</span>
      </div>
    </a>
    <button class="user-logout" type="button" aria-label="Keluar" data-logout-open><svg class="ico"><use href="#i-logout"/></svg></button>
  </div>
</aside>

{{-- Main --}}
<div class="main">
  <div class="topbar">
    <a href="{{ route('demo.admin.profil') }}" class="top-avatar" aria-label="Kelola akun" title="Kelola akun">
      @if ($avatarUrl)<img src="{{ $avatarUrl }}" alt="">@else<svg class="ico"><use href="#i-person"/></svg>@endif
    </a>
  </div>

  <div class="content @yield('content_class')">
@yield('content')
  </div>
</div>

{{-- Dialog konfirmasi keluar (dummy, tidak submit ke BE) --}}
<dialog id="logout-dialog" class="lg-dialog" aria-labelledby="lg-title" aria-describedby="lg-desc">
  <div class="lg-card">
    <button type="button" class="lg-close" aria-label="Tutup" data-logout-close><svg class="ico"><use href="#i-x"/></svg></button>
    
    <div class="lg-icon"><svg class="ico"><use href="#i-alerttri"/></svg></div>
    
    <h2 id="lg-title">Anda yakin keluar?</h2>
    <p id="lg-desc">Kamu akan keluar dari akun admin. Pastikan semua perubahan sudah tersimpan.</p>
    
    <div class="lg-user">
      <span class="av">{{ $adminInitial }}</span>
      <span><b>{{ $adminName }}</b><small>{{ $adminEmail }}</small></span>
    </div>
    
    <div class="lg-actions">
      <button type="button" class="lg-btn lg-btn-ghost" data-logout-close>Tidak</button>
      
      {{-- Pake onClick buat pindah halaman, tapi bentuknya tetap tombol biar CSS-nya jalan --}}
      <button type="button" class="lg-btn lg-btn-solid" onclick="window.location.href='{{ route('demo.index') }}'">
        <svg class="ico"><use href="#i-logout"/></svg>Keluar ke Menu Utama
      </button>
    </div>
  </div>
</dialog>

<script>
  (function () {
    // Toggle sidebar mobile
    var sidebar = document.getElementById('sidebar');
    var overlay = document.getElementById('sidebarOverlay');
    var toggle = document.getElementById('menuToggle');
    if (toggle) {
      toggle.addEventListener('click', function () {
        sidebar.classList.toggle('is-open');
        overlay.classList.toggle('is-open');
      });
      overlay.addEventListener('click', function () {
        sidebar.classList.remove('is-open');
        overlay.classList.remove('is-open');
      });
    }

    // Logout dialog (dummy)
    var dlg = document.getElementById('logout-dialog');
    if (!dlg) return;
    document.querySelectorAll('[data-logout-open]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        if (typeof dlg.showModal === 'function') dlg.showModal(); else dlg.setAttribute('open', '');
      });
    });
    function close() { if (typeof dlg.close === 'function') dlg.close(); else dlg.removeAttribute('open'); }
    dlg.querySelectorAll('[data-logout-close]').forEach(function (btn) { btn.addEventListener('click', close); });
    dlg.addEventListener('click', function (e) { if (e.target === dlg) close(); });
  })();
</script>

</body>
</html>