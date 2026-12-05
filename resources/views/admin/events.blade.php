@extends('admin.layout')
@section('title', 'FOMO Admin - Manajemen Kegiatan')
@section('content_class', 'content--events')
@section('content')
    <div class="page-head">
      <div>
        <h1>Manajemen Kegiatan</h1>
        <p>Pantau, moderasi, dan kelola seluruh publikasi kegiatan komunitas secara terpusat.</p>
      </div>
      <a href="{{ route('admin.events.export', array_filter(['q' => $q, 'status' => $status === 'semua' ? null : $status])) }}" class="btn-export">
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
      <form method="GET" action="{{ route('admin.events') }}" role="search" class="search-form">
        @if ($status !== 'semua')<input type="hidden" name="status" value="{{ $status }}">@endif
        <div class="search">
          <button type="submit" class="search-btn" aria-label="Cari"><svg class="ico"><use href="#i-search"/></svg></button>
          <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama kegiatan, host, atau ID (#KEG-...)" autocomplete="off" />
        </div>
      </form>

      <div class="seg seg-lg" role="group" aria-label="Filter status">
        @foreach (['semua' => 'Semua', 'aktif' => 'Aktif', 'selesai' => 'Selesai'] as $key => $label)
          <a href="{{ route('admin.events', array_filter(['q' => $q, 'status' => $key === 'semua' ? null : $key])) }}"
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
            <span class="thumb">@if ($e['image'])<img src="{{ $e['image'] }}" alt="" loading="lazy" onerror="this.remove()">@endif</span>
            <div class="t-stack">
              <strong>{{ $e['title'] }}</strong>
              <small>{{ $e['code'] }}</small>
            </div>
          </div>

          <div class="t-host">
            <span class="host-avatar" style="position:relative;overflow:hidden">{{ $e['host_ini'] }}@if (!empty($e['host_avatar']))<img src="{{ $e['host_avatar'] }}" alt="" loading="lazy" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover" onerror="this.remove()">@endif</span>
            <div class="t-stack">
              <strong>{{ $e['host'] }}</strong>
              <small>{{ $e['host_sub'] }}</small>
            </div>
          </div>

          <div class="t-stack t-cat">
            <strong>{{ $e['category'] }}</strong>
            <small>{{ $e['date'] }}</small>
          </div>

          <div class="t-act"><a href="{{ route('admin.events.show', $e['id']) }}" class="chip chip-action">Lihat Detail</a></div>
        </div>
      @empty
        <p class="empty empty--table">Tidak ada kegiatan yang cocok dengan pencarian.</p>
      @endforelse

      @php
        $cur  = $events->currentPage();
        $last = $events->lastPage();
        if ($last <= 5) {
            $pages = range(1, max(1, $last));
        } else {
            $pages = [1];
            $start = max(2, $cur - 1);
            $end   = min($last - 1, max($cur + 1, 3));
            if ($start > 2) $pages[] = '...';
            for ($i = $start; $i <= $end; $i++) $pages[] = $i;
            if ($end < $last - 1) $pages[] = '...';
            $pages[] = $last;
        }
      @endphp

      <div class="t-foot">
        <span class="t-info">
          @if ($events->total())
            Menampilkan {{ $events->firstItem() }}–{{ $events->lastItem() }} dari {{ number_format($events->total(), 0, ',', '.') }} kegiatan
          @else
            Tidak ada kegiatan ditemukan
          @endif
        </span>

        @if ($events->total())
          <nav class="pager" aria-label="Halaman">
            @if ($events->onFirstPage())
              <span class="pg pg-nav is-disabled"><svg class="ico"><use href="#i-chevleft"/></svg></span>
            @else
              <a class="pg pg-nav" href="{{ $events->previousPageUrl() }}" aria-label="Sebelumnya"><svg class="ico"><use href="#i-chevleft"/></svg></a>
            @endif

            @foreach ($pages as $p)
              @if ($p === '...')
                <span class="pg-dots">...</span>
              @elseif ($p === $cur)
                <span class="pg is-active">{{ $p }}</span>
              @else
                <a class="pg" href="{{ $events->url($p) }}">{{ $p }}</a>
              @endif
            @endforeach

            @if ($events->hasMorePages())
              <a class="pg-next" href="{{ $events->nextPageUrl() }}">Selanjutnya <svg class="ico"><use href="#i-chevron"/></svg></a>
            @else
              <span class="pg-next is-disabled">Selanjutnya <svg class="ico"><use href="#i-chevron"/></svg></span>
            @endif
          </nav>
        @endif
      </div>
    </section>
@endsection