@extends('admin.layout')

@section('title', 'FOMO Admin - Kelola Peserta')
@section('content_class', 'content--events')

@section('content')
    <div class="page-head page-head--wrap">
      <div>
        <h1>Kelola Peserta</h1>
        <p>Pantau seluruh akun peserta terdaftar, partisipasi tiket event komunitas, status kepatuhan akun, serta lakukan pemblokiran akun bermasalah dengan alasan tertulis resmi.</p>
      </div>
    </div>

    @if (session('status'))
      <p class="flash dt-flash">{{ session('status') }}</p>
    @endif
    @if (session('error'))
      <p class="flash flash-error dt-flash">{{ session('error') }}</p>
    @endif
    @if (!$ready)
      <p class="flash flash-error dt-flash">Kolom alasan blokir belum ada di database. Jalankan <b>php artisan migrate</b> agar pemblokiran dengan alasan tertulis dapat dipakai.</p>
    @endif

    {{-- Tabel peserta --}}
    <section class="card table-card">
      <div class="pt-head">
        <span>Profil Peserta</span>
        <span>Kontak &amp; Email</span>
        <span>Domisili</span>
        <span>Partisipasi &amp; Tiket</span>
        <span>Status Akun</span>
        <span>Tindakan / Aksi</span>
      </div>

      @forelse ($participants as $p)
        @php $d = $p['detail']; @endphp
        <div class="pt-item" data-pt-item>
          <div class="pt-row">
            <div class="pt-prof">
              <span class="pt-av">{{ $p['initials'] }}</span>
              <button type="button" class="pt-name" data-pt-toggle aria-expanded="false" aria-controls="pt-drop-{{ $p['id'] }}">
                <strong class="pt-name-text">{{ $p['name'] }}</strong>
                <svg class="ico pt-caret"><use href="#i-chevron"/></svg>
              </button>
            </div>

            <div class="pt-mail {{ $p['blocked'] ? 'is-blocked' : '' }}">{{ $p['email'] }}</div>

            <div class="pt-city">{{ $p['city'] }}</div>

            <div class="pt-part {{ $p['blocked'] ? 'is-alert' : '' }}">
              <strong>{{ $p['top'] }}</strong>
              <small>@if ($p['active'] && !$p['blocked'])<i class="pt-dot"></i>@endif{{ $p['sub'] }}</small>
            </div>

            <div>
              @if ($p['blocked'])
                <span class="pt-status off"><svg class="ico"><use href="#i-ban"/></svg>Diblokir Permanen</span>
              @else
                <span class="pt-status ok"><i></i>Aktif</span>
              @endif
            </div>

            <div class="pt-actions">
              @if ($p['blocked'])
                <form method="POST" action="{{ route('admin.participants.unblock', $p['id']) }}"
                      onsubmit="return confirm('Buka blokir akun {{ addslashes($p['name']) }}?')">
                  @csrf
                  <button type="submit" class="pt-btn pt-btn-open">Buka Blokir</button>
                </form>
              @else
                <button type="button" class="pt-btn" data-pt-toggle aria-expanded="false" aria-controls="pt-drop-{{ $p['id'] }}">Detail Peserta</button>
                <button type="button" class="pt-btn" data-block-open data-id="{{ $p['id'] }}" data-name="{{ $p['name'] }}">Blokir Akun</button>
              @endif
            </div>
          </div>

          {{-- Dropdown detail peserta: terbuka tepat di bawah barisnya --}}
          @if ($d)
            <div class="pt-drop" id="pt-drop-{{ $p['id'] }}">
              <div class="pt-drop-in">
                <div class="pt-drop-body">

                  @if ($d['blocked'])
                    <div class="rv-verdict rv-verdict-bad pt-alert">
                      <span class="rv-verdict-ico"><svg class="ico"><use href="#i-ban"/></svg></span>
                      <div>
                        <strong>{{ $d['reason'] ?: 'Akun diblokir' }}</strong>
                        <p>{{ $d['note'] ?: 'Tidak ada alasan tertulis yang tersimpan.' }}@if ($d['blocked_at']) Diblokir pada {{ $d['blocked_at'] }}.@endif</p>
                      </div>
                    </div>
                  @endif

                  <div class="pt-d-grid">
                    <div>
                      <h3 class="rv-sec">Informasi Akun</h3>
                      {{-- DESAIN PANEL INFORMASI AKUN --}}
                      <div class="info-panel">
                        <div class="info-item">
                          <div class="info-label"><svg class="ico"><use href="#i-pin"/></svg> Domisili</div>
                          <div class="info-value {{ $d['city'] === 'Belum diisi' || empty($d['city']) ? 'is-empty' : '' }}">{{ $d['city'] }}</div>
                        </div>
                        <div class="info-item">
                          <div class="info-label"><svg class="ico"><use href="#i-phone"/></svg> Telepon</div>
                          <div class="info-value {{ $d['phone'] === 'Belum diisi' || empty($d['phone']) ? 'is-empty' : '' }}">{{ $d['phone'] }}</div>
                        </div>
                        <div class="info-item">
                          <div class="info-label"><svg class="ico"><use href="#i-calendar"/></svg> Bergabung</div>
                          <div class="info-value">{{ $d['joined'] }}</div>
                        </div>
                        <div class="info-item">
                          <div class="info-label"><svg class="ico"><use href="#i-clock"/></svg> Terakhir aktif</div>
                          <div class="info-value">{{ $d['last_active'] }}</div>
                        </div>
                        <div class="info-item">
                          <div class="info-label"><svg class="ico"><use href="#i-shield"/></svg> Metode masuk</div>
                          <div class="info-value">{{ $d['login'] }}</div>
                        </div>
                      </div>
                    </div>

                    <div>
                      <h3 class="rv-sec">Ringkasan Partisipasi</h3>
                      {{-- 3 KOLOM TANPA "DIBATALKAN" --}}
                      <div class="pt-mini-3">
                        <div><strong>{{ $d['events'] }}</strong><small>Event diikuti</small></div>
                        <div><strong>{{ $d['tickets'] }}</strong><small>Tiket aktif</small></div>
                        <div><strong>{{ $d['attended'] }}</strong><small>Hadir</small></div>
                      </div>
                      
                      <div class="pt-spent"><small>Total transaksi berhasil</small><strong>{{ $d['spent'] }}</strong></div>

                      @if (count($d['interests']))
                        <h3 class="rv-sec">Minat Kategori</h3>
                        <div class="dt-cats">
                          @foreach ($d['interests'] as $it)<span>{{ $it }}</span>@endforeach
                        </div>
                      @endif
                    </div>

                    <div>
                      <h3 class="rv-sec">Riwayat Pendaftaran</h3>
                      @forelse ($d['history'] as $h)
                        <div class="rv-ev">
                          <div><strong>{{ $h['title'] }}</strong><small>{{ $h['code'] }} · {{ $h['date'] }}</small></div>
                          <span class="dt-tag pt-tag-{{ $h['key'] }}">{{ $h['status'] }}</span>
                        </div>
                      @empty
                        <p class="rv-empty">Belum pernah mendaftar ke kegiatan apa pun.</p>
                      @endforelse
                    </div>
                  </div>
                </div>
              </div>
            </div>
          @endif
        </div>
      @empty
        <p class="empty empty--table">Belum ada peserta terdaftar.</p>
      @endforelse

      @php
        $cur  = $participants->currentPage();
        $last = $participants->lastPage();
        if ($last <= 5) {
            $pages = range(1, max(1, $last));
        } else {
            $pages = [1];
            $start = max(2, $cur - 1);
            $end   = min($last - 1, max($cur + 1, 3));
            if ($start > 2) $pages[] = '..';
            for ($i = $start; $i <= $end; $i++) $pages[] = $i;
            if ($end < $last - 1) $pages[] = '..';
            $pages[] = $last;
        }
      @endphp

      <div class="t-foot">
        <span class="t-info">
          @if ($participants->total())
            Menampilkan <b>{{ $participants->firstItem() }}–{{ $participants->lastItem() }}</b> dari <b>{{ number_format($participants->total(), 0, ',', '.') }}</b> peserta terdaftar
          @else
            Tidak ada peserta ditemukan
          @endif
        </span>

        @if ($participants->total())
          <nav class="pager" aria-label="Halaman">
            @if ($participants->onFirstPage())
              <span class="pg pg-nav is-disabled"><svg class="ico"><use href="#i-chevleft"/></svg></span>
            @else
              <a class="pg pg-nav" href="{{ $participants->previousPageUrl() }}" aria-label="Sebelumnya"><svg class="ico"><use href="#i-chevleft"/></svg></a>
            @endif

            @foreach ($pages as $pg)
              @if ($pg === '..')
                <span class="pg-dots">..</span>
              @elseif ($pg === $cur)
                <span class="pg is-active">{{ $pg }}</span>
              @else
                <a class="pg" href="{{ $participants->url($pg) }}">{{ $pg }}</a>
              @endif
            @endforeach

            @if ($participants->hasMorePages())
              <a class="pg pg-nav" href="{{ $participants->nextPageUrl() }}" aria-label="Berikutnya"><svg class="ico"><use href="#i-chevron"/></svg></a>
            @else
              <span class="pg pg-nav is-disabled"><svg class="ico"><use href="#i-chevron"/></svg></span>
            @endif
          </nav>
        @endif
      </div>
    </section>

    {{-- Dialog blokir akun --}}
    <dialog id="block-dialog" class="lg-dialog" aria-labelledby="bk-title">
      <div class="lg-card">
        <button type="button" class="lg-close" aria-label="Tutup" data-block-close><svg class="ico"><use href="#i-x"/></svg></button>

        <div class="lg-icon"><svg class="ico"><use href="#i-ban"/></svg></div>
        <h2 id="bk-title">Blokir akun peserta?</h2>
        <p>Akun <b id="bk-name"></b> tidak akan bisa masuk lagi sampai blokirnya dibuka. Alasan tertulis wajib diisi.</p>

        <form method="POST" action="" id="bk-form" class="bk-form">
          @csrf
          <label for="bk-reason">Kategori alasan</label>
          <select id="bk-reason" name="block_reason" required>
            <option value="" disabled selected>Pilih kategori</option>
            @foreach ($reasons as $r)<option value="{{ $r }}">{{ $r }}</option>@endforeach
          </select>

          <label for="bk-note">Alasan tertulis</label>
          <textarea id="bk-note" name="block_note" rows="3" minlength="10" maxlength="500" required placeholder="Jelaskan alasan pemblokiran, minimal 10 karakter"></textarea>

          <div class="lg-actions">
            <button type="button" class="lg-btn lg-btn-ghost" data-block-close>Batal</button>
            <button type="submit" class="lg-btn lg-btn-solid"><svg class="ico"><use href="#i-ban"/></svg>Blokir Akun</button>
          </div>
        </form>
      </div>
    </dialog>

    <script>
      (function () {
        var dlg  = document.getElementById('block-dialog');
        var form = document.getElementById('bk-form');
        var name = document.getElementById('bk-name');
        if (!dlg) return;

        var base = "{{ route('admin.participants.block', ['id' => '__ID__']) }}";

        document.querySelectorAll('[data-block-open]').forEach(function (btn) {
          btn.addEventListener('click', function () {
            form.action = base.replace('__ID__', btn.getAttribute('data-id'));
            name.textContent = btn.getAttribute('data-name');
            form.reset();
            if (typeof dlg.showModal === 'function') dlg.showModal(); else dlg.setAttribute('open', '');
          });
        });

        function close() { if (typeof dlg.close === 'function') dlg.close(); else dlg.removeAttribute('open'); }
        dlg.querySelectorAll('[data-block-close]').forEach(function (b) { b.addEventListener('click', close); });

        dlg.addEventListener('click', function (e) { if (e.target === dlg) close(); });
      })();

      (function () {
        function setOpen(item, open) {
          item.classList.toggle('is-open', open);
          item.querySelectorAll('[data-pt-toggle]').forEach(function (b) {
            b.setAttribute('aria-expanded', open ? 'true' : 'false');
          });
        }

        document.querySelectorAll('[data-pt-toggle]').forEach(function (btn) {
          btn.addEventListener('click', function () {
            var item = btn.closest('[data-pt-item]');
            var willOpen = !item.classList.contains('is-open');

            document.querySelectorAll('[data-pt-item].is-open').forEach(function (other) {
              if (other !== item) setOpen(other, false);
            });
            setOpen(item, willOpen);
          });
        });
      })();
    </script>
@endsection