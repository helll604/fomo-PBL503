<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.favicon')
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>@yield('title', 'FOMO Admin')</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=MuseoModerno:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="{{ asset('css/admin-dashboard.css') }}" />
</head>
<body class="admin-has-mobile-bar">

@php
  $avatarUrl = auth()->user()?->avatar_url;

  // Periksa halaman asal sebelum membuka detail berkas.
  $backUrl = request()->query('back');

  $fromNotifications = $backUrl
      && parse_url($backUrl, PHP_URL_PATH) === parse_url(route('admin.notifications'), PHP_URL_PATH);

  $nav = [
    ['label' => 'Ringkasan',     'icon' => 'grid',     'href' => route('admin.dashboard'), 'active' => request()->routeIs('admin.dashboard')],
    ['label' => 'Kegiatan',      'icon' => 'ticket',
     'href' => \Illuminate\Support\Facades\Route::has('admin.events') ? route('admin.events') : '#',
     'active' => request()->routeIs('admin.events*')],
    ['label' => 'Peserta',       'icon' => 'users',
     'href' => \Illuminate\Support\Facades\Route::has('admin.participants') ? route('admin.participants') : '#',
     'active' => request()->routeIs('admin.participants*')],
    ['label' => 'Penyelenggara', 'icon' => 'badge',
     'href' => \Illuminate\Support\Facades\Route::has('admin.hosts') ? route('admin.hosts') : '#',
     'active' => (
    request()->routeIs('admin.hosts*') ||
    request()->routeIs('admin.organizers.review')) && !$fromNotifications],
    ['label' => 'Pengumuman',    'icon' => 'mail',
     'href' => \Illuminate\Support\Facades\Route::has('admin.broadcasts') ? route('admin.broadcasts') : '#',
     'active' => request()->routeIs('admin.broadcasts*')],
    ['label' => 'Notifikasi',    'icon' => 'bell',
     'href' => \Illuminate\Support\Facades\Route::has('admin.notifications') ? route('admin.notifications') : '#',
     'active' => request()->routeIs('admin.notifications*') || $fromNotifications,
     'badge' => \App\Support\AdminNotifications::unreadCount()],
  ];
@endphp

{{-- Sprite ikon --}}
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

{{-- Mobile Top Bar --}}
<header class="admin-mobile-bar">
  <a href="{{ route('admin.dashboard') }}" class="admin-mobile-brand">
    <span class="brand-logo">FOMO</span>
    <span class="brand-sub">ADMIN</span>
  </a>

  <div class="admin-mobile-actions">
    <a href="{{ \Illuminate\Support\Facades\Route::has('admin.profile') ? route('admin.profile') : '#' }}"
       class="admin-mobile-profile {{ request()->routeIs('admin.profile*') ? 'is-active' : '' }}"
       aria-label="Profil Admin">
      <span class="user-avatar">
        @if ($avatarUrl)<img src="{{ $avatarUrl }}" alt="">@else<svg class="ico"><use href="#i-person"/></svg>@endif
      </span>
    </a>
    <button class="admin-mobile-logout" type="button" aria-label="Keluar" data-logout-open>
      <svg class="ico"><use href="#i-logout"/></svg>
    </button>
  </div>
</header>

{{-- Sidebar --}}
<aside class="sidebar">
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
    <a href="{{ \Illuminate\Support\Facades\Route::has('admin.profile') ? route('admin.profile') : '#' }}" class="user-link" title="Kelola akun">
      <span class="user-avatar">
        @if ($avatarUrl)<img src="{{ $avatarUrl }}" alt="">@else<svg class="ico"><use href="#i-person"/></svg>@endif
      </span>
      <div class="user-meta">
        <strong>{{ auth()->user()->name ?? 'Admin' }}</strong>
        <span>Administrator</span>
      </div>
    </a>
    <button class="user-logout" type="button" aria-label="Keluar" data-logout-open><svg class="ico"><use href="#i-logout"/></svg></button>
  </div>
</aside>

{{-- Main --}}
<div class="main">
  <div class="content @yield('content_class')">
@yield('content')
  </div>
</div>

{{-- Mobile Bottom Navigation --}}
<nav class="admin-bottom-nav" aria-label="Navigasi mobile admin">
  @foreach ($nav as $item)
    <a href="{{ $item['href'] }}"
       class="admin-bnav-item {{ !empty($item['active']) ? 'is-active' : '' }}"
       @if (!empty($item['active'])) aria-current="page" @endif>
      <span class="admin-bnav-ico">
        <svg class="ico"><use href="#i-{{ $item['icon'] }}"/></svg>
        @if (!empty($item['badge']))<span class="admin-bnav-badge">{{ $item['badge'] > 99 ? '99+' : $item['badge'] }}</span>@endif
      </span>
      <span>{{ $item['label'] }}</span>
    </a>
  @endforeach
</nav>

{{-- Dialog konfirmasi keluar --}}
<dialog id="logout-dialog" class="lg-dialog" aria-labelledby="lg-title" aria-describedby="lg-desc">
  <div class="lg-card">
    <button type="button" class="lg-close" aria-label="Tutup" data-logout-close><svg class="ico"><use href="#i-x"/></svg></button>

    <div class="lg-icon"><svg class="ico"><use href="#i-alerttri"/></svg></div>

    <h2 id="lg-title">Anda yakin keluar?</h2>
    <p id="lg-desc">Kamu akan keluar dari akun admin. Pastikan semua perubahan sudah tersimpan.</p>

    <div class="lg-user">
      <span class="av">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(auth()->user()->name ?? 'A', 0, 1)) }}</span>
      <span><b>{{ auth()->user()->name ?? 'Admin' }}</b><small>{{ auth()->user()->email ?? '' }}</small></span>
    </div>

    <form method="POST" action="{{ route('logout') }}" class="lg-actions">
      @csrf
      <button type="button" class="lg-btn lg-btn-ghost" data-logout-close>Tidak</button>
      <button type="submit" class="lg-btn lg-btn-solid"><svg class="ico"><use href="#i-logout"/></svg>Keluar</button>
    </form>
  </div>
</dialog>

<script>
  (function () {
    var dlg = document.getElementById('logout-dialog');
    if (!dlg) return;

    document.querySelectorAll('[data-logout-open]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        if (typeof dlg.showModal === 'function') dlg.showModal(); else dlg.setAttribute('open', '');
      });
    });

    function close() { if (typeof dlg.close === 'function') dlg.close(); else dlg.removeAttribute('open'); }

    dlg.querySelectorAll('[data-logout-close]').forEach(function (btn) { btn.addEventListener('click', close); });

    /* klik di luar kartu (pada latar buram) menutup dialog */
    dlg.addEventListener('click', function (e) { if (e.target === dlg) close(); });
  })();
</script>

</body>
</html>