@extends('admin.layout')
@section('title', 'FOMO Admin - ' . $event['title'])
@section('content_class', 'content--events')
@section('content')
    <a href="{{ route('admin.events') }}" class="dt-back">
      <svg class="ico"><use href="#i-chevleft"/></svg> Kembali ke Manajemen Kegiatan
    </a>
    @if (session('status'))
      <p class="flash dt-flash">{{ session('status') }}</p>
    @endif
    {{-- Hero --}}
    <section class="dt-hero" @if ($event['image']) style="--img: url('{{ $event['image'] }}')" @endif>
      <div class="dt-hero-top">
        <span class="dt-glass dt-status-{{ $event['status_key'] }}"><i class="dot dot-{{ $event['status_key'] }}"></i>{{ $event['status'] }}</span>
        @foreach ($event['categories'] as $cat)
          <span class="dt-glass">{{ $cat }}</span>
        @endforeach
        <span class="dt-code">{{ $event['code'] }}</span>
      </div>

      <div>
        <h1>{{ $event['title'] }}</h1>
        <ul class="dt-meta">
          <li><svg class="ico"><use href="#i-calendar"/></svg>{{ $event['date'] }}</li>
          <li><svg class="ico"><use href="#i-clock"/></svg>{{ $event['time'] }}</li>
          <li><svg class="ico"><use href="#i-pin"/></svg>{{ $event['location_type'] }} · {{ $event['location_detail'] }}</li>
        </ul>
      </div>
    </section>

    {{-- Statistik ringkas --}}
    <section class="dt-stats">
      <article class="dt-stat">
        <span class="dt-ico"><svg class="ico"><use href="#i-users"/></svg></span>
        <small>Pendaftar</small>
        <strong>{{ number_format($event['registrants'], 0, ',', '.') }} <em>{{ $event['attended'] }} hadir</em></strong>
      </article>

      <article class="dt-stat">
        <span class="dt-ico"><svg class="ico"><use href="#i-clipboard"/></svg></span>
        <small>Sisa Kuota</small>
        <strong>{{ $event['remaining'] }} <em>/ {{ $event['quota'] }} kursi</em></strong>
        <div class="dt-bar"><i style="width: {{ $event['filled_pct'] }}%"></i></div>
      </article>

      <article class="dt-stat">
        <span class="dt-ico"><svg class="ico"><use href="#i-ticket"/></svg></span>
        <small>Harga Tiket</small>
        <strong>{{ $event['ticket'] }}</strong>
      </article>

      <article class="dt-stat">
        <span class="dt-ico"><svg class="ico"><use href="#i-calendarcheck"/></svg></span>
        <small>Kegiatan Host</small>
        <strong>{{ $host['events'] }} <em>kegiatan</em></strong>
      </article>
    </section>

    {{-- Konten utama --}}
    <section class="dt-grid">

      {{-- KIRI: penyelenggara --}}
      <article class="dt-card">
        <header class="dt-card-head">
          <span class="dt-ico"><svg class="ico"><use href="#i-badge"/></svg></span>
          <h2>Data Pendaftaran Penyelenggara</h2>
        </header>

        <div class="dt-profile">
          <span class="dt-avatar" style="position:relative;overflow:hidden">{{ $host['initials'] }}@if (!empty($host['avatar']))<img src="{{ $host['avatar'] }}" alt="" loading="lazy" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover" onerror="this.remove()">@endif</span>
          <div>
            <strong>{{ $host['org'] }}</strong>
            <span>Terdaftar sejak {{ $host['joined'] }}</span>
          </div>
          <span class="dt-tag dt-tag-{{ $host['verification_key'] }}" style="margin-left:auto"><i></i>{{ $host['verification'] }}</span>
        </div>

        <div class="dt-info">
          <div class="dt-row">
            <span class="dt-ico"><svg class="ico"><use href="#i-person"/></svg></span>
            <div><small>Penanggung Jawab</small><b>{{ $host['pic'] }}</b></div>
          </div>
          <div class="dt-row">
            <span class="dt-ico"><svg class="ico"><use href="#i-mail"/></svg></span>
            <div><small>Email Akun</small><b>{{ $host['email'] }}</b></div>
          </div>
          <div class="dt-row">
            <span class="dt-ico"><svg class="ico"><use href="#i-phone"/></svg></span>
            <div><small>WhatsApp</small><b>{{ $host['whatsapp'] }}</b></div>
          </div>
          <div class="dt-row">
            <span class="dt-ico"><svg class="ico"><use href="#i-pin"/></svg></span>
            <div><small>Alamat</small><b>{{ $host['address'] }}</b></div>
          </div>
        </div>

        <div class="dt-bank">
          <div class="dt-bank-top"><span>Rekening Pencairan</span><b>{{ $host['bank'] }}</b></div>
          <div class="dt-bank-num">{{ $host['account_fmt'] }}</div>
          <div class="dt-bank-bot">
            <div><small>Nama Pemilik</small><b>{{ $host['account_name'] }}</b></div>
            <svg class="ico" style="width:30px;height:30px;opacity:.55"><use href="#i-bank"/></svg>
          </div>
        </div>
      </article>

      {{-- Kanan --}}
      <div class="dt-col">

        {{-- Status akun --}}
        <article class="dt-card">
          <header class="dt-card-head">
            <span class="dt-ico"><svg class="ico"><use href="#i-shield"/></svg></span>
            <h2>Status Akun Penyelenggara</h2>
          </header>

          @if ($host['status'] === 'aktif')
            <div class="dt-state dt-state-ok">
              <span class="dt-state-ico"><svg class="ico"><use href="#i-check"/></svg></span>
              <div>
                <strong>Akun Aktif</strong>
                <p>Penyelenggara dapat masuk dan mengelola kegiatannya.</p>
              </div>
            </div>

            <form method="POST" action="{{ route('admin.hosts.status', $host['id']) }}"
                  onsubmit="return confirm('Blokir akun {{ addslashes($host['org']) }}? Penyelenggara akan langsung keluar dan tidak bisa masuk lagi.')">
              @csrf
              <input type="hidden" name="status" value="diblokir">
              <button type="submit" class="dt-btn dt-btn-danger"><svg class="ico"><use href="#i-ban"/></svg>Blokir Akun</button>
            </form>
          @else
            <div class="dt-state dt-state-off">
              <span class="dt-state-ico"><svg class="ico"><use href="#i-ban"/></svg></span>
              <div>
                <strong>Akun Diblokir</strong>
                <p>Tidak dapat masuk. Kegiatan yang sudah dibuat tetap tersimpan.</p>
              </div>
            </div>

            <form method="POST" action="{{ route('admin.hosts.status', $host['id']) }}">
              @csrf
              <input type="hidden" name="status" value="aktif">
              <button type="submit" class="dt-btn dt-btn-primary"><svg class="ico"><use href="#i-check"/></svg>Aktifkan Kembali</button>
            </form>
          @endif
        </article>

        {{-- Tentang kegiatan --}}
        <article class="dt-card">
          <header class="dt-card-head">
            <span class="dt-ico"><svg class="ico"><use href="#i-ticket"/></svg></span>
            <h2>Tentang Kegiatan</h2>
            <span class="dt-tag dt-tag-pending dt-tag-plain" style="background:#FFE9EB;color:#70020F">{{ $event['ticket_type'] }}</span>
          </header>

          <p class="dt-about">{{ $event['description'] }}</p>

          @if (count($event['categories']))
            <div class="dt-cats">
              @foreach ($event['categories'] as $cat)<span>{{ $cat }}</span>@endforeach
            </div>
          @endif
        </article>
      </div>
    </section>
@endsection