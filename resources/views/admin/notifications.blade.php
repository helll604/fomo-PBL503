@extends('admin.layout')

@section('title', 'FOMO Admin - Notifikasi')
@section('content_class', 'content--events')

@section('content')
    @php
      $cur  = $items->currentPage();
      $last = $items->lastPage();
    @endphp

    <div class="page-head page-head--wrap nt-head">
      <div>
        <h1>Notifikasi Admin</h1>
        <p>Pemberitahuan masuk dan antrean pengajuan akun penyelenggara (host) baru yang memerlukan verifikasi identitas, legalitas, serta nomor rekening pencairan sebelum dipublikasikan.</p>
      </div>

      <form method="POST" action="{{ route('admin.notifications.readall') }}">
        @csrf
        <button type="submit" class="nt-readall" @disabled(!$persistent || $unread === 0)>
          <svg class="ico"><use href="#i-mail"/></svg>
          Tandai Semua Dibaca
        </button>
      </form>
    </div>

    @if (session('status'))
      <p class="flash dt-flash">{{ session('status') }}</p>
    @endif
    @if (session('error'))
      <p class="flash flash-error dt-flash">{{ session('error') }}</p>
    @endif
    @if (!$persistent)
      <p class="flash flash-error dt-flash">Tabel notifikasi belum dibuat di database. Jalankan <b>php artisan migrate</b> agar status sudah dibaca dapat tersimpan.</p>
    @endif

    {{-- Tab --}}
    <nav class="hp-tabs" aria-label="Filter notifikasi">
      <a href="{{ route('admin.notifications') }}" class="is-on">Semua Notifikasi<em>{{ $total }}</em></a>
    </nav>

    {{-- Daftar notifikasi --}}
    <div class="nt-list">
      @forelse ($items as $n)
        <article class="nt-card {{ $n['read'] ? 'is-read' : '' }}">
          <h2>{{ $n['title'] }}</h2>
          <p>{{ $n['body'] }}</p>

          <div class="nt-acts">
            <a href="{{ $n['url'] }}" class="nt-btn">
              <svg class="ico"><use href="#i-shield"/></svg>
              {{ $n['pending'] ? 'Tinjau Berkas' : 'Lihat Berkas' }}
            </a>

            @unless ($n['pending'])
              <span class="nt-chip nt-chip-{{ $n['state'] }}">
                @switch($n['state'])
                  @case('disetujui') Sudah Disetujui @break
                  @case('diblokir') Akun Diblokir @break
                  @default Sudah Ditolak
                @endswitch
              </span>
            @endunless
          </div>
        </article>
      @empty
        <article class="nt-card"><p class="nt-empty">Belum ada notifikasi. Pengajuan penyelenggara baru akan muncul di sini.</p></article>
      @endforelse
    </div>

    @if ($last > 1)
      <div class="hp-foot hp-foot-plain">
        <span class="hp-info">Menampilkan <b>{{ $items->firstItem() }} – {{ $items->lastItem() }}</b> dari <b>{{ $items->total() }}</b> notifikasi</span>

        <nav class="hp-pager" aria-label="Halaman">
          @if ($items->onFirstPage())
            <span class="hp-pg hp-pg-nav is-disabled"><svg class="ico"><use href="#i-chevleft"/></svg></span>
          @else
            <a class="hp-pg hp-pg-nav" href="{{ $items->previousPageUrl() }}" aria-label="Sebelumnya"><svg class="ico"><use href="#i-chevleft"/></svg></a>
          @endif

          @for ($i = 1; $i <= $last; $i++)
            @if ($i === $cur)
              <span class="hp-pg is-active">{{ $i }}</span>
            @else
              <a class="hp-pg" href="{{ $items->url($i) }}">{{ $i }}</a>
            @endif
          @endfor

          @if ($items->hasMorePages())
            <a class="hp-pg hp-pg-nav" href="{{ $items->nextPageUrl() }}" aria-label="Berikutnya"><svg class="ico"><use href="#i-chevron"/></svg></a>
          @else
            <span class="hp-pg hp-pg-nav is-disabled"><svg class="ico"><use href="#i-chevron"/></svg></span>
          @endif
        </nav>
      </div>
    @endif
@endsection