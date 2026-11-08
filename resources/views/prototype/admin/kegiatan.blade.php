@extends('prototype.admin.layout')

@section('title', 'FOMO Admin - Manajemen Kegiatan')
@section('content_class', 'content--events')

@section('content')
    @php
        // ===== DUMMY DATA =====
        $q = '';
        $status = 'semua';
        $stats = ['active' => 12, 'finished' => 8];
        $counts = ['semua' => 20, 'aktif' => 12, 'selesai' => 8];

        $events = [
            (object) [
                'id' => 1, 'code' => '#KEG-001', 'title' => 'Workshop UI/UX untuk Pemula',
                'host' => 'Komunitas Kreatif', 'host_sub' => 'Verified Host', 'host_ini' => 'KK',
                'category' => 'Teknologi & Teknik', 'date' => '15 Des 2025', 'image' => asset('images/featured-community-event.png')
            ],
            (object) [
                'id' => 2, 'code' => '#KEG-002', 'title' => 'Seminar AI & Masa Depan Kerja',
                'host' => 'Tech Meetup ID', 'host_sub' => 'Verified Host', 'host_ini' => 'TM',
                'category' => 'Karier & Bisnis', 'date' => '20 Des 2025', 'image' => null
            ],
        ];
    @endphp

    <div class="page-head">
      <div>
        <h1>Manajemen Kegiatan</h1>
        <p>Pantau, moderasi, dan kelola seluruh publikasi kegiatan komunitas secara terpusat.</p>
      </div>
      <a href="javascript:alert('Mode Demo: Ekspor tidak tersedia.');" class="btn-export">
        <svg class="ico"><use href="#i-download"/></svg>
        Ekspor Data
      </a>
    </div>

    {{-- Kartu statistik --}}
    <section class="stats stats-2">
      <article class="card kstat">
        <div>
          <div class="kstat-label">Total Kegiatan Aktif</div>
          <div class="kstat-value">{{ number_format($stats['active'], 0, ',', '.') }}</div>
        </div>
        <span class="kstat-icon"><svg class="ico"><use href="#i-calendarcheck"/></svg></span>
      </article>

      <article class="card kstat">
        <div>
          <div class="kstat-label">Total Kegiatan Selesai</div>
          <div class="kstat-value">{{ number_format($stats['finished'], 0, ',', '.') }}</div>
        </div>
        <span class="kstat-icon"><svg class="ico"><use href="#i-clipboardclock"/></svg></span>
      </article>
    </section>

    {{-- Pencarian --}}
    <div class="toolbar">
      <form onsubmit="alert('Mode Demo: Pencarian tidak berfungsi.'); return false;" role="search" class="search-form">
        <div class="search">
          <button type="submit" class="search-btn" aria-label="Cari"><svg class="ico"><use href="#i-search"/></svg></button>
          <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama kegiatan, host, atau ID (#KEG-...)" autocomplete="off" />
        </div>
      </form>

      <div class="seg seg-lg" role="group" aria-label="Filter status">
        @foreach (['semua' => 'Semua', 'aktif' => 'Aktif', 'selesai' => 'Selesai'] as $key => $label)
          <a href="javascript:void(0)"
             class="{{ $status === $key ? 'is-on' : '' }}">{{ $label }}<em>{{ $counts[$key] }}</em></a>
        @endforeach
      </div>
    </div>

    {{-- Tabel --}}
    <section class="card table-card">
      <div class="t-head">
        <span>Nama Kegiatan</span>
        <span>Host Terkait</span>
        <span>Kategori &amp; Tanggal</span>
        <span>Aksi</span>
      </div>

      @forelse ($events as $e)
        <div class="t-row">
          <div class="t-name">
            <span class="thumb">@if ($e->image)<img src="{{ $e->image }}" alt="" loading="lazy" onerror="this.remove()">@endif</span>
            <div class="t-stack">
              <strong>{{ $e->title }}</strong>
              <small>{{ $e->code }}</small>
            </div>
          </div>

          <div class="t-host">
            <span class="host-avatar">{{ $e->host_ini }}</span>
            <div class="t-stack">
              <strong>{{ $e->host }}</strong>
              <small>{{ $e->host_sub }}</small>
            </div>
          </div>

          <div class="t-stack t-cat">
            <strong>{{ $e->category }}</strong>
            <small>{{ $e->date }}</small>
          </div>

          <div class="t-act"><a href="{{ route('demo.admin.event-detail', $e->id) }}" class="chip chip-action">Lihat Detail</a></div>
        </div>
      @empty
        <p class="empty empty--table">Tidak ada kegiatan yang cocok dengan pencarian.</p>
      @endforelse

      {{-- Pagination dummy (1 halaman) --}}
      <div class="t-foot">
        <span class="t-info">
          Menampilkan 1–2 dari 2 kegiatan
        </span>
        <nav class="pager" aria-label="Halaman">
          <span class="pg pg-nav is-disabled"><svg class="ico"><use href="#i-chevleft"/></svg></span>
          <span class="pg is-active">1</span>
          <span class="pg-next is-disabled">Selanjutnya <svg class="ico"><use href="#i-chevron"/></svg></span>
        </nav>
      </div>
    </section>
@endsection