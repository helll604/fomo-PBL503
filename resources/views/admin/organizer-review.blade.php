@extends('admin.layout')

@section('title', 'FOMO Admin - Tinjau Berkas ' . $profile['org'])
@section('content_class', 'content--events')

@section('content')
    {{-- UBAH LINK KEMBALI KE HALAMAN PENYELENGGARA --}}
    <a href="{{ route('admin.hosts') }}" class="dt-back">
      <svg class="ico"><use href="#i-chevleft"/></svg> Kembali ke Penyelenggara
    </a>

    @if (session('status'))
      <p class="flash dt-flash">{{ session('status') }}</p>
    @endif
    @if (session('error'))
      <p class="flash flash-error dt-flash">{{ session('error') }}</p>
    @endif

    {{-- ===== HERO ===== --}}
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

      {{-- ===== KIRI: pemeriksaan berkas ===== --}}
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

      {{-- ===== KANAN ===== --}}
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
              <form method="POST" action="{{ route('admin.organizers.approve', $profile['id']) }}"
                    @if ($verdict['key'] !== 'ok') onsubmit="return confirm('Data belum sepenuhnya lengkap. Tetap setujui penyelenggara ini?')" @endif>
                @csrf
                <button type="submit" class="dt-btn dt-btn-primary"><svg class="ico"><use href="#i-check"/></svg>Setujui Penyelenggara</button>
              </form>
            @else
              <button type="button" class="dt-btn dt-btn-disabled" disabled><svg class="ico"><use href="#i-ban"/></svg>Setujui Penyelenggara</button>
              <p class="rv-lock">{{ $approveBlocker }}</p>
            @endif
          @endif

          @if ($profile['status'] !== 'belum')
            <form method="POST" action="{{ route('admin.organizers.reject', $profile['id']) }}"
                  onsubmit="return confirm('{{ $profile['status'] === 'terverifikasi' ? 'Cabut verifikasi' : 'Tolak pengajuan' }} {{ addslashes($profile['org']) }}?')">
              @csrf
              <button type="submit" class="dt-btn dt-btn-danger">
                <svg class="ico"><use href="#i-x"/></svg>{{ $profile['status'] === 'terverifikasi' ? 'Cabut Verifikasi' : 'Tolak Pengajuan' }}
              </button>
            </form>
          @endif
        </article>

        {{-- Batas waktu tinjauan (2 x 24 jam) --}}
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
@endsection