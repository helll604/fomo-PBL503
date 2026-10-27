{{-- Pagination Kelola Penyelenggara: memakai variabel $hosts, $pages, $cur dari halaman induk --}}
<nav class="hp-pager" aria-label="Halaman">
  @if ($hosts->onFirstPage())
    <span class="hp-pg hp-pg-nav is-disabled"><svg class="ico"><use href="#i-chevleft"/></svg></span>
  @else
    <a class="hp-pg hp-pg-nav" href="{{ $hosts->previousPageUrl() }}" aria-label="Sebelumnya"><svg class="ico"><use href="#i-chevleft"/></svg></a>
  @endif

  @foreach ($pages as $pg)
    @if ($pg === '...')
      <span class="hp-dots">...</span>
    @elseif ($pg === $cur)
      <span class="hp-pg is-active">{{ $pg }}</span>
    @else
      <a class="hp-pg" href="{{ $hosts->url($pg) }}">{{ $pg }}</a>
    @endif
  @endforeach

  @if ($hosts->hasMorePages())
    <a class="hp-pg hp-pg-nav" href="{{ $hosts->nextPageUrl() }}" aria-label="Berikutnya"><svg class="ico"><use href="#i-chevron"/></svg></a>
  @else
    <span class="hp-pg hp-pg-nav is-disabled"><svg class="ico"><use href="#i-chevron"/></svg></span>
  @endif
</nav>