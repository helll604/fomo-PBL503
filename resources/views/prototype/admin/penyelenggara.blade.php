@extends('prototype.admin.layout')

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

      // DUMMY DATA
      $status = 'semua';
      $q = '';
      $ready = true;
      $mode = 'table'; // Ubah ke 'cards' kalau mau lihat tampilan kotak pengajuan
      $counts = ['semua' => 2, 'menunggu' => 2, 'disetujui' => 0, 'ditolak' => 0, 'diblokir' => 0];
      $reasons = ['Melanggar Ketentuan', 'Data Tidak Valid', 'Penipuan', 'Lainnya'];

      // Pakai Collection biar method ->firstItem(), dll bisa dipanggil (walau dummy)
      $hosts = collect([
        (object) [
          'id' => 1, 'initials' => 'KK', 'org' => 'Komunitas Kreatif',
          'categories' => 'Teknologi & Kreatif', 'submitted' => '12 Des 2025',
          'pic' => 'Keisha Asri', 'phone' => '081234567890', 'address' => 'Jl. Sudirman No. 12, Jakarta',
          'email' => 'kreatif@demo.com', 'bank' => 'BCA', 'has_account' => true,
          'full' => '1234 5678 90', 'holder' => 'Keisha Asri', 'match' => 100,
          'blocker' => null, 'state' => 'menunggu', 'sub' => 'Teknologi',
          'masked' => '**** 7890', 'reason' => null, 'note' => null, 'blocked_at' => null
        ],
        (object) [
          'id' => 2, 'initials' => 'TM', 'org' => 'Tech Meetup ID',
          'categories' => 'Teknologi', 'submitted' => '11 Des 2025',
          'pic' => 'Rahel Tarigan', 'phone' => '081298765432', 'address' => 'Jl. Braga No. 5, Bandung',
          'email' => 'tech@demo.com', 'bank' => 'Mandiri', 'has_account' => true,
          'full' => '9876 5432 10', 'holder' => 'Rahel Tarigan', 'match' => 100,
          'blocker' => null, 'state' => 'menunggu', 'sub' => 'Teknologi',
          'masked' => '**** 3210', 'reason' => null, 'note' => null, 'blocked_at' => null
        ],
      ]);

      // Dummy Paginator
      $hosts = new \Illuminate\Pagination\LengthAwarePaginator($hosts, 2, 10, 1);
      $cur = 1; $last = 1; $pages = [1];
    @endphp

    <div class="page-head page-head--wrap">
      <div>
        <h1>Kelola Penyelenggara</h1>
        <p>Tinjau pengajuan akun host baru, verifikasi kelengkapan data legalitas &amp; nomor rekening VA, setujui atau tolak dengan alasan jelas, serta kelola tindakan pemblokiran host bermasalah.</p>
      </div>
    </div>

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
        <a href="javascript:void(0)"
           class="{{ $status === $key ? 'is-on' : '' }}">{{ $label }}<em>{{ $counts[$key] }}</em></a>
      @endforeach
    </nav>

    @if ($mode === 'cards')

      {{-- Tampilan kartu untuk tab Menunggu Persetujuan --}}
      @forelse ($hosts as $h)
        <article class="card hp-app">
          <header class="hp-app-head">
            <span class="hp-av is-solid is-lg">{{ $h->initials }}</span>
            <div class="hp-app-title">
              <h2>{{ $h->org }}</h2>
              <p class="hp-cat">{{ $h->categories }}</p>
              <p class="hp-wait"><i></i>Menunggu Review Admin</p>
              <p class="hp-date">Didaftarkan: {{ $h->submitted }}</p>
            </div>
            <a href="{{ route('demo.admin.event-detail', $h->id) }}" class="hp-outline">Lihat Detail</a>
          </header>

          <div class="hp-panel">
            <div class="hp-col">
              <dl>
                <dt>Nama Penanggung Jawab (Sesuai KTP)</dt>
                <dd>{{ $h->pic }}</dd>
              </dl>
              <dl>
                <dt>Nomor WhatsApp Aktif</dt>
                <dd class="has-ico"><svg class="ico"><use href="#i-phone"/></svg>{{ $h->phone }}</dd>
              </dl>
              <dl>
                <dt>Alamat Domisili Komunitas</dt>
                <dd class="is-addr">{{ $h->address }}</dd>
              </dl>
            </div>

            <div class="hp-col">
              <dl>
                <dt>Email Resmi</dt>
                <dd class="has-ico"><svg class="ico"><use href="#i-mail"/></svg>{{ $h->email }}</dd>
                <span class="hp-badge"><svg class="ico"><use href="#i-check"/></svg>Email Terverifikasi OTP</span>
              </dl>

              <dl>
                <dt>Rekening Pencairan Dana (Escrow Payout)</dt>
                <div class="hp-rek-box">
                  <div class="hp-rek-top">
                    <b>Bank {{ $h->bank }}</b>
                    @if ($h->has_account)
                      <span class="hp-badge {{ $h->match < 100 ? 'is-warn' : '' }}">Cocok {{ $h->match }}%</span>
                    @endif
                  </div>
                  <div class="hp-rek-num {{ $h->has_account ? '' : 'is-empty' }}">{{ $h->full }}</div>
                  @if ($h->has_account)
                    <div class="hp-rek-name">a.n {{ \Illuminate\Support\Str::upper($h->holder) }}</div>
                    <div class="hp-rek-note {{ $h->match < 100 ? 'is-warn' : '' }}">
                      <svg class="ico"><use href="#i-swap"/></svg>
                      {{ $h->match === 100 ? 'Nama rekening identik dengan Nama Penanggung Jawab' : 'Nama rekening berbeda dengan Nama Penanggung Jawab' }}
                    </div>
                  @else
                    <div class="hp-rek-note is-warn"><svg class="ico"><use href="#i-alerttri"/></svg>Rekening pencairan belum diisi</div>
                  @endif
                </div>
              </dl>
            </div>
          </div>

          <div class="hp-app-acts">
            <form onsubmit="alert('Mode Demo: Tolak pengajuan tidak berfungsi.'); return false;">
              <button type="submit" class="hp-ghost"><svg class="ico"><use href="#i-x"/></svg>Tolak Pengajuan</button>
            </form>

            @if ($h->blocker)
              <button type="button" class="hp-approve is-locked" disabled title="{{ $h->blocker }}"><svg class="ico"><use href="#i-badge"/></svg>Setujui Akun Host</button>
              <span class="hp-lock">{{ $h->blocker }}</span>
            @else
              <form onsubmit="alert('Mode Demo: Setujui akun tidak berfungsi.'); return false;">
                <button type="submit" class="hp-approve"><svg class="ico"><use href="#i-badge"/></svg>Setujui Akun Host</button>
              </form>
            @endif
          </div>
        </article>
      @empty
        <article class="card hp-card"><p class="empty">Tidak ada pengajuan yang menunggu persetujuan.</p></article>
      @endforelse

    @else

      {{-- Tampilan tabel untuk tab lainnya --}}
      <section class="card hp-card">
        <header class="hp-card-head">
          <div>
            <h2>Daftar Penyelenggara Terdaftar &amp; Pengawasan</h2>
            <p>Penyelenggara aktif, dalam proses, serta akun yang terkena tindakan sanksi operasional</p>
          </div>

          <form onsubmit="alert('Mode Demo: Filter tidak berfungsi.'); return false;" class="hp-filter" role="search">
            <label class="hp-search">
              <svg class="ico"><use href="#i-search"/></svg>
              <input type="search" name="q" placeholder="Cari nama komunitas, penanggung jawab" autocomplete="off">
            </label>

            <div class="hp-select">
              <select name="status" aria-label="Filter status">
                <option value="semua">Semua Status</option>
                <option value="menunggu">Menunggu Tinjauan</option>
                <option value="disetujui">Aktif Terverifikasi</option>
                <option value="ditolak">Ditolak</option>
                <option value="diblokir">Diblokir</option>
              </select>
              <svg class="ico"><use href="#i-chevdown"/></svg>
            </div>
          </form>
        </header>

        <div class="hp-table">
          <div class="hp-thead">
            <span>Nama Komunitas &amp; Kategori</span>
            <span>Penanggung Jawab</span>
            <span>Rekening Escrow</span>
            <span>Status Akun</span>
            <span>Tindakan Moderasi</span>
          </div>

          @forelse ($hosts as $h)
            <div class="hp-row {{ $h->state === 'diblokir' ? 'is-blocked' : '' }}">
              <div class="hp-name">
                <span class="hp-av {{ $h->state === 'menunggu' ? 'is-solid' : '' }}">{{ $h->initials }}</span>
                <div>
                  <strong>{{ $h->org }}</strong>
                  <small>{{ $h->sub }}</small>
                </div>
              </div>

              <div class="hp-pj">
                <strong>{{ $h->pic }}</strong>
                <small><svg class="ico"><use href="#i-phone"/></svg>{{ $h->phone }}</small>
              </div>

              <div class="hp-rek">
                @if ($h->has_account)
                  <strong>{{ $h->bank }} {{ $h->masked }}</strong>
                  <small>a.n {{ $h->holder }}</small>
                @else
                  <strong class="is-empty">Belum diisi</strong>
                @endif
              </div>

              <div>
                @switch($h->state)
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

              <div class="hp-acts">
                @if ($h->state === 'menunggu')
                  <a href="{{ route('demo.admin.organizer-review', $h->id) }}" class="hp-btn hp-btn-solid">Tinjau Berkas</a>
                  <form onsubmit="alert('Mode Demo: Tolak tidak berfungsi.'); return false;">
                    <button type="submit" class="hp-btn hp-btn-soft">Tolak</button>
                  </form>
                @elseif ($h->state === 'disetujui')
                  <a href="{{ route('demo.admin.organizer-review', $h->id) }}" class="hp-btn hp-btn-plain">Detail Host</a>
                  <button type="button" class="hp-btn hp-btn-soft" data-block-open data-id="{{ $h->id }}" data-name="{{ $h->org }}">Blokir Akun</button>
                @elseif ($h->state === 'ditolak')
                  <a href="{{ route('demo.admin.organizer-review', $h->id) }}" class="hp-btn hp-btn-plain">Detail Host</a>
                  <a href="{{ route('demo.admin.organizer-review', $h->id) }}" class="hp-btn hp-btn-soft">Tinjau Ulang</a>
                @else
                  <form onsubmit="alert('Mode Demo: Buka blokir tidak berfungsi.'); return false;">
                    <button type="submit" class="hp-btn hp-btn-plain">Buka Blokir</button>
                  </form>
                  <button type="button" class="hp-btn hp-btn-soft" data-note-open
                          data-name="{{ $h->org }}" data-reason="{{ $h->reason }}" data-note="{{ $h->note }}" data-date="{{ $h->blocked_at }}">Lihat Catatan</button>
                @endif
              </div>
            </div>
          @empty
            <p class="empty empty--hp">Tidak ada penyelenggara yang cocok dengan filter ini.</p>
          @endforelse
        </div>

        <div class="hp-foot">
          <span class="hp-info">
            Menampilkan <b>1 – 2</b> dari <b>2</b> penyelenggara terdaftar
          </span>
        </div>
      </section>
    @endif

    {{-- Dialog blokir akun (dummy) --}}
    <dialog id="block-dialog" class="lg-dialog" aria-labelledby="bk-title">
      <div class="lg-card">
        <button type="button" class="lg-close" aria-label="Tutup" data-block-close><svg class="ico"><use href="#i-x"/></svg></button>
        <div class="lg-icon"><svg class="ico"><use href="#i-ban"/></svg></div>
        <h2 id="bk-title">Blokir akun penyelenggara?</h2>
        <p>Akun <b id="bk-name"></b> tidak akan bisa masuk lagi dan kegiatannya perlu ditinjau. Alasan tertulis wajib diisi.</p>

        <form onsubmit="alert('Mode Demo: Blokir tidak berfungsi.'); return false;" id="bk-form" class="bk-form">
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

    {{-- Dialog catatan pemblokiran (dummy) --}}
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

        document.querySelectorAll('[data-block-open]').forEach(function (btn) {
          btn.addEventListener('click', function () {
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