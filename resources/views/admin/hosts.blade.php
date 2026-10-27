@extends('admin.layout')

@section('title', 'FOMO Admin - Kelola Penyelenggara')
@section('content_class', 'content--events content--hosts')

@section('content')
    @php
      $tabs = [
        'semua'     => 'Semua',
        'menunggu'  => 'Menunggu Persetujuan',
        'disetujui' => 'Disetujui',
        'ditolak'   => 'Ditolak',
        'diblokir'  => 'Diblokir',
      ];
    @endphp

    <div class="page-head page-head--wrap">
      <div>
        <h1>Kelola Penyelenggara</h1>
        <p>Tinjau pengajuan akun host baru, verifikasi kelengkapan data legalitas &amp; nomor rekening VA, setujui atau tolak dengan alasan jelas, serta kelola tindakan pemblokiran host bermasalah.</p>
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

    {{-- Kartu statistik --}}
    <section class="hp-stats">
      <article class="card hp-stat">
        <small>Menunggu Tinjauan</small>
        <strong>{{ number_format($counts['menunggu'], 0, ',', '.') }} Pengajuan</strong>
      </article>
      <article class="card hp-stat">
        <small>Penyelenggara Aktif</small>
        <strong>{{ number_format($counts['disetujui'], 0, ',', '.') }} Host</strong>
      </article>
      <article class="card hp-stat">
        <small>Ditangguhkan / Blokir</small>
        <strong class="is-red">{{ number_format($counts['diblokir'], 0, ',', '.') }} Akun</strong>
      </article>
    </section>

    {{-- Tab status --}}
    <nav class="hp-tabs" aria-label="Filter status">
      @foreach ($tabs as $key => $label)
        <a href="{{ route('admin.hosts', array_filter(['status' => $key === 'semua' ? null : $key, 'q' => $q])) }}"
           class="{{ $status === $key ? 'is-on' : '' }}">{{ $label }}<em>{{ $counts[$key] }}</em></a>
      @endforeach
    </nav>

    @php
      $cur  = $hosts->currentPage();
      $last = $hosts->lastPage();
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

    @if ($mode === 'cards')

      {{-- Tampilan kartu untuk tab Menunggu Persetujuan --}}
      @forelse ($hosts as $h)
        <article class="card hp-app">
          <header class="hp-app-head">
            <span class="hp-av is-solid is-lg">{{ $h['initials'] }}</span>
            <div class="hp-app-title">
              <h2>{{ $h['org'] }}</h2>
              <p class="hp-cat">{{ $h['categories'] }}</p>
              <p class="hp-wait"><i></i>Menunggu Review Admin</p>
              <p class="hp-date">Didaftarkan: {{ $h['submitted'] }}</p>
            </div>
            <a href="{{ route('admin.organizers.review', $h['id']) }}" class="hp-outline">Lihat Detail</a>
          </header>

          <div class="hp-panel">
            <div class="hp-col">
              <dl>
                <dt>Nama Penanggung Jawab (Sesuai KTP)</dt>
                <dd>{{ $h['pic'] }}</dd>
              </dl>
              <dl>
                <dt>Nomor WhatsApp Aktif</dt>
                <dd class="has-ico"><svg class="ico"><use href="#i-phone"/></svg>{{ $h['phone'] }}</dd>
              </dl>
              <dl>
                <dt>Alamat Domisili Komunitas</dt>
                <dd class="is-addr">{{ $h['address'] }}</dd>
              </dl>
            </div>

            <div class="hp-col">
              <dl>
                <dt>Email Resmi</dt>
                <dd class="has-ico"><svg class="ico"><use href="#i-mail"/></svg>{{ $h['email'] }}</dd>
                <span class="hp-badge"><svg class="ico"><use href="#i-check"/></svg>Email Terverifikasi OTP</span>
              </dl>

              <dl>
                <dt>Rekening Pencairan Dana (Escrow Payout)</dt>
                <div class="hp-rek-box">
                  <div class="hp-rek-top">
                    <b>Bank {{ $h['bank'] }}</b>
                    @if ($h['has_account'])
                      <span class="hp-badge {{ $h['match'] < 100 ? 'is-warn' : '' }}">Cocok {{ $h['match'] }}%</span>
                    @endif
                  </div>
                  <div class="hp-rek-num {{ $h['has_account'] ? '' : 'is-empty' }}">{{ $h['full'] }}</div>
                  @if ($h['has_account'])
                    <div class="hp-rek-name">a.n {{ \Illuminate\Support\Str::upper($h['holder']) }}</div>
                    <div class="hp-rek-note {{ $h['match'] < 100 ? 'is-warn' : '' }}">
                      <svg class="ico"><use href="#i-swap"/></svg>
                      {{ $h['match'] === 100 ? 'Nama rekening identik dengan Nama Penanggung Jawab' : 'Nama rekening berbeda dengan Nama Penanggung Jawab' }}
                    </div>
                  @else
                    <div class="hp-rek-note is-warn"><svg class="ico"><use href="#i-alerttri"/></svg>Rekening pencairan belum diisi</div>
                  @endif
                </div>
              </dl>
            </div>
          </div>

          <div class="hp-app-acts">
            <form method="POST" action="{{ route('admin.organizers.reject', $h['id']) }}"
                  onsubmit="return confirm('Tolak pengajuan {{ addslashes($h['org']) }}?')">
              @csrf
              <button type="submit" class="hp-ghost"><svg class="ico"><use href="#i-x"/></svg>Tolak Pengajuan</button>
            </form>

            @if ($h['blocker'])
              <button type="button" class="hp-approve is-locked" disabled title="{{ $h['blocker'] }}"><svg class="ico"><use href="#i-badge"/></svg>Setujui Akun Host</button>
              <span class="hp-lock">{{ $h['blocker'] }}</span>
            @else
              <form method="POST" action="{{ route('admin.organizers.approve', $h['id']) }}">
                @csrf
                <button type="submit" class="hp-approve"><svg class="ico"><use href="#i-badge"/></svg>Setujui Akun Host</button>
              </form>
            @endif
          </div>
        </article>
      @empty
        <article class="card hp-card"><p class="empty">Tidak ada pengajuan yang menunggu persetujuan.</p></article>
      @endforelse

      @if ($hosts->total() > 0 && $last > 1)
        <div class="hp-foot hp-foot-plain">
          <span class="hp-info">Menampilkan <b>{{ $hosts->firstItem() }} – {{ $hosts->lastItem() }}</b> dari <b>{{ number_format($hosts->total(), 0, ',', '.') }}</b> pengajuan</span>
          @include('admin.partials.host-pager')
        </div>
      @endif

    @else

      {{-- Tampilan tabel untuk tab lainnya --}}
      <section class="card hp-card">
        <header class="hp-card-head">
          <div>
            <h2>Daftar Penyelenggara Terdaftar &amp; Pengawasan</h2>
            <p>Penyelenggara aktif, dalam proses, serta akun yang terkena tindakan sanksi operasional</p>
          </div>

          <form method="GET" action="{{ route('admin.hosts') }}" class="hp-filter" role="search">
            <label class="hp-search">
              <svg class="ico"><use href="#i-search"/></svg>
              <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama komunitas, penanggung jawab" autocomplete="off">
            </label>

            <div class="hp-select">
              <select name="status" onchange="this.form.submit()" aria-label="Filter status">
                <option value="semua"     @selected($status === 'semua')>Semua Status</option>
                <option value="menunggu"  @selected($status === 'menunggu')>Menunggu Tinjauan</option>
                <option value="disetujui" @selected($status === 'disetujui')>Aktif Terverifikasi</option>
                <option value="ditolak"   @selected($status === 'ditolak')>Ditolak</option>
                <option value="diblokir"  @selected($status === 'diblokir')>Diblokir</option>
              </select>
              <svg class="ico"><use href="#i-chevdown"/></svg>
            </div>
          </form>
        </header>

        {{-- TIMPA BAGIAN TABEL PAKAI INLINE CSS INI BIAR 100% LURUS --}}
        <div class="hp-table" style="margin-top: 18px; border-radius: 14px; overflow: hidden;">
          
          <div class="hp-thead" style="display: grid; grid-template-columns: 27% 17% 15% 17% 24%; align-items: center; min-height: 46px; padding: 0 16px; background: #FFE9EB; font-size: 9.5px; font-weight: 800; letter-spacing: .05em; text-transform: uppercase; color: #A03A5B;">
            <span>Nama Komunitas &amp; Kategori</span>
            <span>Penanggung Jawab</span>
            <span>Rekening Escrow</span>
            <span>Status Akun</span>
            <span style="text-align: right; padding-right: 20px;">Tindakan Moderasi</span>
          </div>

          @forelse ($hosts as $h)
            <div class="hp-row {{ $h['state'] === 'diblokir' ? 'is-blocked' : '' }}" style="display: grid; grid-template-columns: 27% 17% 15% 17% 24%; align-items: center; min-height: 84px; padding: 12px 16px; border-bottom: 1px solid #FFE1E4; background: {{ $h['state'] === 'diblokir' ? '#FFECEC' : 'transparent' }};">
              
              <div class="hp-name" style="display: flex; align-items: center; gap: 12px; min-width: 0; padding-right: 12px;">
                <span class="hp-av {{ $h['state'] === 'menunggu' ? 'is-solid' : '' }}">{{ $h['initials'] }}</span>
                <div>
                  <strong>{{ $h['org'] }}</strong>
                  <small>{{ $h['sub'] }}</small>
                </div>
              </div>

              <div class="hp-pj">
                <strong>{{ $h['pic'] }}</strong>
                <small><svg class="ico"><use href="#i-phone"/></svg>{{ $h['phone'] }}</small>
              </div>

              <div class="hp-rek">
                @if ($h['has_account'])
                  <strong>{{ $h['bank'] }} {{ $h['masked'] }}</strong>
                  <small>a.n {{ $h['holder'] }}</small>
                @else
                  <strong class="is-empty">Belum diisi</strong>
                @endif
              </div>

              <div>
                @switch($h['state'])
                  @case('menunggu')
                    <span class="hp-chip hp-chip-menunggu"><i></i>Menunggu Tinjauan</span>
                    @break
                  @case('disetujui')
                    <span class="hp-chip hp-chip-disetujui"><svg class="ico"><use href="#i-badge"/></svg>Aktif Terverifikasi</span>
                    @break
                  @case('ditolak')
                    <span class="hp-chip hp-chip-ditolak"><svg class="ico"><use href="#i-x"/></svg>Ditolak</span>
                    @break
                  @default
                    <span class="hp-chip hp-chip-diblokir"><svg class="ico"><use href="#i-ban"/></svg>Diblokir Permanen</span>
                @endswitch
              </div>

              {{-- TOMBOL DIPAKSA RATA KANAN PAKAI INLINE CSS --}}
              <div class="hp-acts" style="display: flex; align-items: center; justify-content: flex-end; gap: 8px; padding-right: 20px;">
                @if ($h['state'] === 'menunggu')
                  <a href="{{ route('admin.organizers.review', $h['id']) }}" class="hp-btn hp-btn-solid" style="display: inline-flex; margin: 0;">Tinjau Berkas</a>
                  <form method="POST" action="{{ route('admin.organizers.reject', $h['id']) }}" onsubmit="return confirm('Tolak pengajuan {{ addslashes($h['org']) }}?')" style="display: inline-flex; margin: 0;">
                    @csrf
                    <button type="submit" class="hp-btn hp-btn-soft" style="display: inline-flex; margin: 0;">Tolak</button>
                  </form>

                @elseif ($h['state'] === 'disetujui')
                  <a href="{{ route('admin.organizers.review', $h['id']) }}" class="hp-btn hp-btn-plain" style="display: inline-flex; margin: 0;">Detail Host</a>
                  <button type="button" class="hp-btn hp-btn-soft" data-block-open data-id="{{ $h['id'] }}" data-name="{{ $h['org'] }}" style="display: inline-flex; margin: 0;">Blokir Akun</button>

                @elseif ($h['state'] === 'ditolak')
                  <a href="{{ route('admin.organizers.review', $h['id']) }}" class="hp-btn hp-btn-plain" style="display: inline-flex; margin: 0;">Detail Host</a>
                  <a href="{{ route('admin.organizers.review', $h['id']) }}" class="hp-btn hp-btn-soft" style="display: inline-flex; margin: 0;">Tinjau Ulang</a>

                @else
                  <form method="POST" action="{{ route('admin.hosts.unblock', $h['id']) }}" onsubmit="return confirm('Buka blokir akun {{ addslashes($h['org']) }}?')" style="display: inline-flex; margin: 0;">
                    @csrf
                    <button type="submit" class="hp-btn hp-btn-plain" style="display: inline-flex; margin: 0;">Buka Blokir</button>
                  </form>
                  <button type="button" class="hp-btn hp-btn-soft" data-note-open data-name="{{ $h['org'] }}" data-reason="{{ $h['reason'] }}" data-note="{{ $h['note'] }}" data-date="{{ $h['blocked_at'] }}" style="display: inline-flex; margin: 0;">Lihat Catatan</button>
                @endif
              </div>
            </div>
          @empty
            <p class="empty empty--hp">Tidak ada penyelenggara yang cocok dengan filter ini.</p>
          @endforelse
        </div>

        <div class="hp-foot">
          <span class="hp-info">
            @if ($hosts->total())
              Menampilkan <b>{{ $hosts->firstItem() }} – {{ $hosts->lastItem() }}</b> dari <b>{{ number_format($hosts->total(), 0, ',', '.') }}</b> penyelenggara terdaftar
            @else
              Tidak ada penyelenggara ditemukan
            @endif
          </span>
          @if ($hosts->total())
            @include('admin.partials.host-pager')
          @endif
        </div>
      </section>
    @endif

    {{-- Dialog blokir akun --}}
    <dialog id="block-dialog" class="lg-dialog" aria-labelledby="bk-title">
      <div class="lg-card">
        <button type="button" class="lg-close" aria-label="Tutup" data-block-close><svg class="ico"><use href="#i-x"/></svg></button>
        <div class="lg-icon"><svg class="ico"><use href="#i-ban"/></svg></div>
        <h2 id="bk-title">Blokir akun penyelenggara?</h2>
        <p>Akun <b id="bk-name"></b> tidak akan bisa masuk lagi dan kegiatannya perlu ditinjau. Alasan tertulis wajib diisi.</p>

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

    {{-- Dialog catatan pemblokiran --}}
    <dialog id="note-dialog" class="lg-dialog" aria-labelledby="nt-title">
      <div class="lg-card">
        <button type="button" class="lg-close" aria-label="Tutup" data-note-close><svg class="ico"><use href="#i-x"/></svg></button>
        <div class="lg-icon"><svg class="ico"><use href="#i-clipboard"/></svg></div>
        <h2 id="nt-title">Catatan pemblokiran</h2>
        <p id="nt-name"></p>

        <div class="hp-note">
          <small>Kategori alasan</small><b id="nt-reason"></b>
          <small>Alasan tertulis</small><span id="nt-note"></span>
          <small>Waktu pemblokiran</small><b id="nt-date"></b>
        </div>

        <div class="lg-actions" style="grid-template-columns: 1fr">
          <button type="button" class="lg-btn lg-btn-solid" data-note-close>Tutup</button>
        </div>
      </div>
    </dialog>

    <script>
      (function () {
        function openDlg(d)  { if (typeof d.showModal === 'function') d.showModal(); else d.setAttribute('open', ''); }
        function closeDlg(d) { if (typeof d.close === 'function') d.close(); else d.removeAttribute('open'); }

        var blk = document.getElementById('block-dialog');
        var form = document.getElementById('bk-form');
        var base = "{{ route('admin.hosts.block', ['id' => '__ID__']) }}";

        document.querySelectorAll('[data-block-open]').forEach(function (btn) {
          btn.addEventListener('click', function () {
            form.action = base.replace('__ID__', btn.getAttribute('data-id'));
            document.getElementById('bk-name').textContent = btn.getAttribute('data-name');
            form.reset();
            openDlg(blk);
          });
        });
        blk.querySelectorAll('[data-block-close]').forEach(function (b) { b.addEventListener('click', function () { closeDlg(blk); }); });
        blk.addEventListener('click', function (e) { if (e.target === blk) closeDlg(blk); });

        var note = document.getElementById('note-dialog');
        document.querySelectorAll('[data-note-open]').forEach(function (btn) {
          btn.addEventListener('click', function () {
            document.getElementById('nt-name').textContent = btn.getAttribute('data-name');
            document.getElementById('nt-reason').textContent = btn.getAttribute('data-reason') || 'Tidak tercatat';
            document.getElementById('nt-note').textContent = btn.getAttribute('data-note') || 'Tidak ada alasan tertulis yang tersimpan.';
            document.getElementById('nt-date').textContent = btn.getAttribute('data-date') || '-';
            openDlg(note);
          });
        });
        note.querySelectorAll('[data-note-close]').forEach(function (b) { b.addEventListener('click', function () { closeDlg(note); }); });
        note.addEventListener('click', function (e) { if (e.target === note) closeDlg(note); });
      })();
    </script>
@endsection