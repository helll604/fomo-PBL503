@extends('admin.layout')

@section('title', 'FOMO Admin - Ringkasan Platform')

@section('content')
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
    @if (session('error'))
      <p class="flash flash-error">{{ session('error') }}</p>
    @endif

    {{-- Kartu statistik --}}
    <section class="stats">
      @foreach ($stats as $s)
        <article class="card stat">
          <span class="stat-icon"><svg class="ico"><use href="#i-{{ $s['icon'] }}"/></svg></span>
          <div class="stat-value">{{ $s['value'] }}</div>
          <div class="stat-label">{{ $s['label'] }}</div>
          <div class="stat-note {{ !empty($s['alert']) ? 'is-alert' : '' }}">{{ $s['note'] }}</div>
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
                <span class="chip chip-status {{ $r['reject'] ? 'is-incomplete' : '' }}">{{ $r['status'] }}</span>
                <span class="chip chip-sla sla-{{ $r['sla']['state'] }}"><svg class="ico"><use href="#i-clock"/></svg>{{ $r['sla']['label'] }}</span>
              </div>
              <div class="req-pj">Penanggung Jawab: {{ $r['pj'] }} • Diajukan {{ $r['time'] }}</div>
              <div class="req-bottom">
                <span class="req-info"><svg class="ico"><use href="#i-{{ $r['icon'] }}"/></svg>{{ $r['info'] }}</span>
                <span class="req-actions">
                  <a href="{{ route('admin.organizers.review', $r['id']) }}" class="btn btn-ghost">Tinjau Berkas</a>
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
              <p>Distribusi {{ $activeEvents }} kegiatan aktif{{ $periode === 'bulan-ini' ? ' pada ' . $monthLabel : '' }} berdasarkan kategori</p>
            </div>
            <div class="seg" role="group" aria-label="Periode">
              <a href="{{ route('admin.dashboard', ['periode' => 'bulan-ini']) }}" class="{{ $periode === 'bulan-ini' ? 'is-on' : '' }}">Bulan ini</a>
              <a href="{{ route('admin.dashboard', ['periode' => 'semua']) }}" class="{{ $periode === 'semua' ? 'is-on' : '' }}">Semua</a>
            </div>
          </header>

          @if ($activeEvents > 0)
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
                    <div class="bar {{ $c['value'] === 0 ? 'is-zero' : '' }}" style="--v: {{ $c['value'] }}; background: {{ $c['color'] }}"></div>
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
          @else
            <div class="chart-empty">
              <svg class="ico"><use href="#i-chart"/></svg>
              <strong>Belum ada kegiatan {{ $periode === 'bulan-ini' ? 'pada ' . $monthLabel : 'aktif' }}</strong>
              <p>{{ $periode === 'bulan-ini' ? 'Coba lihat semua periode untuk melihat seluruh kegiatan.' : 'Kegiatan yang dipublikasikan akan muncul di sini.' }}</p>
            </div>
          @endif
        </article>
      </div>
    </section>
@endsection