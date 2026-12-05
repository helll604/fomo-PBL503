@extends('admin.layout')

@section('title', 'FOMO Admin - Kelola Peserta')
@section('content_class', 'content--events content--hosts')

@section('content')
    @php
      $items        = $participants->getCollection();
      $totalAll     = $participants->total();
      $blockedCount = $items->where('blocked', true)->count();
      $activeCount  = max(0, $totalAll - $blockedCount);
    @endphp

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

    {{-- Kartu statistik (seragam dengan Kelola Penyelenggara) --}}
    <section class="hp-stats">
      <article class="card hp-stat">
        <small>Total Peserta</small>
        <strong>{{ number_format($totalAll, 0, ',', '.') }} Peserta</strong>
      </article>
      <article class="card hp-stat">
        <small>Peserta Aktif</small>
        <strong>{{ number_format($activeCount, 0, ',', '.') }} Akun</strong>
      </article>
      <article class="card hp-stat">
        <small>Ditangguhkan / Blokir</small>
        <strong class="is-red">{{ number_format($blockedCount, 0, ',', '.') }} Akun</strong>
      </article>
    </section>

    {{-- Tab status --}}
    <nav class="hp-tabs" aria-label="Filter status peserta">
      <a href="#" class="is-on" data-pt-tab="semua">Semua<em>{{ $totalAll }}</em></a>
      <a href="#" data-pt-tab="aktif">Aktif<em>{{ $activeCount }}</em></a>
      <a href="#" data-pt-tab="diblokir">Diblokir<em>{{ $blockedCount }}</em></a>
    </nav>

    {{-- Kartu daftar peserta (seragam dengan Kelola Penyelenggara) --}}
    <section class="card hp-card">
      <header class="hp-card-head">
        <div>
          <h2>Daftar Peserta Terdaftar &amp; Pengawasan</h2>
          <p>Peserta aktif, riwayat partisipasi event, serta akun yang terkena sanksi pemblokiran</p>
        </div>

        <div class="hp-filter" role="search">
          <label class="hp-search">
            <svg class="ico"><use href="#i-search"/></svg>
            <input type="search" id="pt-search-input" placeholder="Cari nama peserta, email, domisili" autocomplete="off">
          </label>

          <div class="hp-select">
            <select id="pt-status-select" aria-label="Filter status">
              <option value="semua">Semua Status</option>
              <option value="aktif">Aktif</option>
              <option value="diblokir">Diblokir Permanen</option>
            </select>
            <svg class="ico"><use href="#i-chevdown"/></svg>
          </div>
        </div>
      </header>

      <div class="hp-table">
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
          <div class="pt-item {{ $p['blocked'] ? 'is-blocked' : '' }}"
               data-pt-item
               data-status="{{ $p['blocked'] ? 'diblokir' : 'aktif' }}"
               data-search="{{ \Illuminate\Support\Str::lower($p['name'] . ' ' . $p['email'] . ' ' . $p['city']) }}">
            <div class="pt-row">
              <div class="pt-prof">
                <span class="hp-av {{ $p['blocked'] ? '' : 'is-solid' }}">{{ $p['initials'] }}</span>
                <button type="button" class="pt-name" data-pt-toggle aria-expanded="false" aria-controls="pt-drop-{{ $p['id'] }}">
                  <strong>{{ $p['name'] }}</strong>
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
                  <span class="hp-chip hp-chip-diblokir"><svg class="ico"><use href="#i-ban"/></svg>Diblokir Permanen</span>
                @else
                  <span class="hp-chip hp-chip-disetujui"><svg class="ico"><use href="#i-badge"/></svg>Aktif</span>
                @endif
              </div>

              <div class="pt-actions">
                <button
                  type="button"
                  class="hp-btn hp-btn-plain"
                  data-pt-toggle
                  aria-expanded="false"
                  aria-controls="pt-drop-{{ $p['id'] }}"
                >
                  Detail Peserta
                </button>

                @if ($p['blocked'])
                  <form method="POST" action="{{ route('admin.participants.unblock', $p['id']) }}"
                        onsubmit="return confirm('Buka blokir akun {{ addslashes($p['name']) }}?')">
                    @csrf
                    <button type="submit" class="hp-btn hp-btn-soft">Buka Blokir</button>
                  </form>
                @else
                  <button
                    type="button"
                    class="hp-btn hp-btn-soft"
                    data-block-open
                    data-id="{{ $p['id'] }}"
                    data-name="{{ $p['name'] }}"
                  >
                    Blokir Akun
                  </button>
                @endif
              </div>
            </div>

            {{-- Dropdown detail peserta (Bento Modern UI) --}}
            @if ($d)
              <div class="pt-drop" id="pt-drop-{{ $p['id'] }}">
                <div class="pt-drop-in">
                  <div class="pt-drop-body">

                    @if ($d['blocked'])
                      <div class="pd-alert">
                        <span class="pd-alert-ico"><svg class="ico"><use href="#i-ban"/></svg></span>
                        <div>
                          <strong>{{ $d['reason'] ?: 'Akun diblokir' }}</strong>
                          <p>{{ $d['note'] ?: 'Tidak ada alasan tertulis yang tersimpan.' }}@if ($d['blocked_at']) Diblokir pada {{ $d['blocked_at'] }}.@endif</p>
                        </div>
                      </div>
                    @endif

                    {{-- Bento Header Bar --}}
                    <div class="bn-top">
                      <div class="bn-id">
                        <span class="bn-av">{{ $p['initials'] }}</span>
                        <div>
                          <div class="bn-name-row">
                            <strong>{{ $p['name'] }}</strong>
                            <span class="bn-pill {{ $p['blocked'] ? 'is-off' : 'is-on' }}">
                              <i></i>{{ $p['blocked'] ? 'Diblokir' : 'Akun Aktif' }}
                            </span>
                          </div>
                          <small>{{ $p['email'] }} · Bergabung {{ $d['joined'] }}</small>
                        </div>
                      </div>

                      <div class="bn-spent">
                        <span>Total Transaksi Berhasil</span>
                        <strong>{{ $d['spent'] }}</strong>
                      </div>
                    </div>

                    {{-- Bento 4 KPI Cards --}}
                    <div class="bn-kpis">
                      <div class="bn-kpi">
                        <span class="bn-kpi-ico"><svg class="ico"><use href="#i-ticket"/></svg></span>
                        <div>
                          <strong>{{ $d['events'] }}</strong>
                          <span>Event Diikuti</span>
                        </div>
                      </div>
                      <div class="bn-kpi">
                        <span class="bn-kpi-ico"><svg class="ico"><use href="#i-calendarcheck"/></svg></span>
                        <div>
                          <strong>{{ $d['tickets'] }}</strong>
                          <span>Tiket Aktif</span>
                        </div>
                      </div>
                      <div class="bn-kpi">
                        <span class="bn-kpi-ico"><svg class="ico"><use href="#i-check"/></svg></span>
                        <div>
                          <strong>{{ $d['attended'] }}</strong>
                          <span>Kehadiran</span>
                        </div>
                      </div>
                      <div class="bn-kpi">
                        <span class="bn-kpi-ico"><svg class="ico"><use href="#i-x"/></svg></span>
                        <div>
                          <strong>{{ $d['cancelled'] }}</strong>
                          <span>Dibatalkan</span>
                        </div>
                      </div>
                    </div>

                    {{-- Bento 2-Column Content --}}
                    <div class="bn-grid">
                      {{-- Kiri: Informasi Akun & Minat --}}
                      <section class="bn-card">
                        <header class="bn-card-head">
                          <h3>Informasi Akun</h3>
                          <span class="bn-sub">Profil &amp; Akses</span>
                        </header>

                        <div class="bn-meta">
                          <div class="bn-meta-cell">
                            <span class="bn-meta-lbl"><svg class="ico"><use href="#i-pin"/></svg>Domisili</span>
                            <b class="{{ $d['city'] === 'Belum diisi' ? 'is-empty' : '' }}">{{ $d['city'] }}</b>
                          </div>
                          <div class="bn-meta-cell">
                            <span class="bn-meta-lbl"><svg class="ico"><use href="#i-phone"/></svg>Telepon</span>
                            <b class="{{ $d['phone'] === 'Belum diisi' ? 'is-empty' : '' }}">{{ $d['phone'] }}</b>
                          </div>
                          <div class="bn-meta-cell">
                            <span class="bn-meta-lbl"><svg class="ico"><use href="#i-clock"/></svg>Terakhir Aktif</span>
                            <b>{{ $d['last_active'] }}</b>
                          </div>
                          <div class="bn-meta-cell">
                            <span class="bn-meta-lbl"><svg class="ico"><use href="#i-shield"/></svg>Metode Masuk</span>
                            <b>{{ $d['login'] }}</b>
                          </div>
                        </div>

                        @if (count($d['interests']))
                          <div class="bn-tags-wrap">
                            <span class="bn-tags-lbl">Minat Kategori</span>
                            <div class="bn-tags">
                              @foreach ($d['interests'] as $it)<span>{{ $it }}</span>@endforeach
                            </div>
                          </div>
                        @endif
                      </section>

                      {{-- Kanan: Timeline Riwayat Pendaftaran --}}
                      <section class="bn-card">
                        <header class="bn-card-head">
                          <h3>Riwayat Pendaftaran</h3>
                          <span class="bn-count">{{ count($d['history']) }} event</span>
                        </header>

                        @if (count($d['history']))
                          <ol class="bn-tl">
                            @foreach ($d['history'] as $h)
                              <li class="bn-tl-item">
                                <span class="bn-tl-dot is-{{ $h['key'] }}"></span>
                                <div class="bn-tl-main">
                                  <strong>{{ $h['title'] }}</strong>
                                  <small><code>{{ $h['code'] }}</code> · {{ $h['date'] }}</small>
                                </div>
                                <span class="pd-tag pd-tag-{{ $h['key'] }}">{{ $h['status'] }}</span>
                              </li>
                            @endforeach
                          </ol>
                        @else
                          <div class="bn-empty">
                            <span class="bn-empty-ico"><svg class="ico"><use href="#i-ticket"/></svg></span>
                            <strong>Belum ada aktivitas event</strong>
                            <p>Peserta belum pernah mendaftar ke kegiatan apa pun.</p>
                          </div>
                        @endif
                      </section>
                    </div>

                  </div>
                </div>
              </div>
            @endif
          </div>
        @empty
          <p class="empty empty--hp">Belum ada peserta terdaftar.</p>
        @endforelse

        <p id="pt-filter-empty" class="empty empty--hp" hidden>Tidak ada peserta yang cocok dengan filter ini.</p>
      </div>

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

      <div class="hp-foot">
        <span class="hp-info" id="pt-info">
          @if ($participants->total())
            Menampilkan <b>{{ $participants->firstItem() }}–{{ $participants->lastItem() }}</b> dari <b>{{ number_format($participants->total(), 0, ',', '.') }}</b> peserta terdaftar
          @else
            Tidak ada peserta ditemukan
          @endif
        </span>

        @if ($participants->total())
          <nav class="hp-pager" aria-label="Halaman">
            @if ($participants->onFirstPage())
              <span class="hp-pg hp-pg-nav is-disabled"><svg class="ico"><use href="#i-chevleft"/></svg></span>
            @else
              <a class="hp-pg hp-pg-nav" href="{{ $participants->previousPageUrl() }}" aria-label="Sebelumnya"><svg class="ico"><use href="#i-chevleft"/></svg></a>
            @endif

            @foreach ($pages as $pg)
              @if ($pg === '..')
                <span class="hp-dots">..</span>
              @elseif ($pg === $cur)
                <span class="hp-pg is-active">{{ $pg }}</span>
              @else
                <a class="hp-pg" href="{{ $participants->url($pg) }}">{{ $pg }}</a>
              @endif
            @endforeach

            @if ($participants->hasMorePages())
              <a class="hp-pg hp-pg-nav" href="{{ $participants->nextPageUrl() }}" aria-label="Berikutnya"><svg class="ico"><use href="#i-chevron"/></svg></a>
            @else
              <span class="hp-pg hp-pg-nav is-disabled"><svg class="ico"><use href="#i-chevron"/></svg></span>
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

    <style>
      .pt-item, .pt-row, .pt-drop, .pt-drop-in { width: 100%; min-width: 0; }
      .pt-item { border-top: 1px solid rgba(24, 17, 19, 0.07); background: #fff; }
      .pt-head + .pt-item { border-top: 0; }
      .pt-item.is-open { box-shadow: inset 3px 0 0 #70020F; }
      .pt-item.is-open > .pt-row { background: #FFFBFB; }
      .pt-item.is-blocked > .pt-row { background: #FEF2F2; }
      .pt-actions .hp-btn[aria-expanded="true"] { background: #70020F; color: #fff; }

      .pt-drop {
        display: grid; grid-template-rows: 0fr;
        transition: grid-template-rows .3s cubic-bezier(0.16, 1, 0.3, 1);
      }
      .pt-item.is-open .pt-drop { grid-template-rows: 1fr; }
      .pt-drop-in { min-height: 0; overflow: hidden; }
      .pt-drop-body {
        width: 100%; min-width: 0; box-sizing: border-box;
        padding: 22px 26px 26px;
        background: linear-gradient(180deg, #FFFDFD 0%, #FAF7F8 100%);
        border-top: 1px solid rgba(24, 17, 19, 0.07);
      }

      /* Bento Header Bar */
      .bn-top {
        display: flex; align-items: center; justify-content: space-between; gap: 16px;
        padding: 14px 18px; margin-bottom: 14px;
        border-radius: 16px; background: #fff;
        border: 1px solid rgba(24, 17, 19, 0.07);
        box-shadow: 0 2px 10px -4px rgba(112, 2, 15, 0.07);
      }
      .bn-id { display: flex; align-items: center; gap: 13px; min-width: 0; }
      .bn-av {
        width: 42px; height: 42px; border-radius: 12px; flex-shrink: 0;
        display: grid; place-items: center; font-size: 14px; font-weight: 800; color: #fff;
        background: linear-gradient(135deg, #9E3B58, #70020F);
      }
      .bn-name-row { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
      .bn-name-row strong { font-size: 15px; font-weight: 800; color: #181113; letter-spacing: -.01em; }
      .bn-id small { display: block; margin-top: 2px; font-size: 12px; color: #6E5D61; }
      .bn-pill {
        display: inline-flex; align-items: center; gap: 5px;
        height: 22px; padding: 0 9px; border-radius: 999px;
        font-size: 10.5px; font-weight: 700;
      }
      .bn-pill i { width: 6px; height: 6px; border-radius: 50%; background: currentColor; }
      .bn-pill.is-on  { background: #ECFDF5; color: #047857; }
      .bn-pill.is-off { background: #FEF2F2; color: #B91C1C; }

      .bn-spent {
        flex-shrink: 0; text-align: right;
        padding: 8px 14px; border-radius: 12px;
        background: linear-gradient(135deg, #FFF5F6, #FFEBEF);
        border: 1px solid rgba(112, 2, 15, 0.1);
      }
      .bn-spent span { display: block; font-size: 10px; font-weight: 700; letter-spacing: .04em; text-transform: uppercase; color: #6E5D61; }
      .bn-spent strong { display: block; margin-top: 2px; font-size: 18px; font-weight: 800; color: #70020F; font-variant-numeric: tabular-nums; }

      /* Bento 4 KPI Cards */
      .bn-kpis {
        display: grid; grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px; margin-bottom: 14px;
      }
      .bn-kpi {
        display: flex; align-items: center; gap: 12px;
        padding: 14px 16px; border-radius: 14px;
        background: #fff; border: 1px solid rgba(24, 17, 19, 0.07);
        box-shadow: 0 2px 8px -4px rgba(24, 17, 19, 0.06);
        transition: transform .15s ease, border-color .15s ease;
      }
      .bn-kpi:hover { transform: translateY(-1px); border-color: rgba(112, 2, 15, 0.16); }
      .bn-kpi-ico {
        width: 38px; height: 38px; border-radius: 11px; flex-shrink: 0;
        display: flex; align-items: center; justify-content: center;
        background: linear-gradient(135deg, #FFF2F4, #FFE6EA); color: #70020F;
      }
      .bn-kpi-ico .ico { width: 17px; height: 17px; display: block; }
      .bn-kpi strong { display: block; font-size: 20px; font-weight: 800; line-height: 1.1; color: #181113; font-variant-numeric: tabular-nums; }
      .bn-kpi > div span { display: block; margin-top: 2px; font-size: 11.5px; font-weight: 600; color: #6E5D61; }

      /* Bento 2-Column Cards */
      .bn-grid { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 14px; align-items: stretch; }
      .bn-card {
        display: flex; flex-direction: column;
        padding: 18px 20px; border-radius: 16px;
        background: #fff; border: 1px solid rgba(24, 17, 19, 0.07);
        box-shadow: 0 2px 10px -4px rgba(112, 2, 15, 0.07);
        min-width: 0;
      }
      .bn-card-head {
        display: flex; align-items: center; justify-content: space-between; gap: 10px;
        padding-bottom: 12px; margin-bottom: 14px;
        border-bottom: 1px solid rgba(24, 17, 19, 0.06);
      }
      .bn-card-head h3 { font-size: 14px; font-weight: 800; color: #181113; letter-spacing: -.01em; }
      .bn-sub { font-size: 11px; font-weight: 600; color: #9A8D90; }
      .bn-count {
        padding: 3px 9px; border-radius: 999px;
        background: #FFF2F4; color: #70020F; font-size: 11px; font-weight: 700;
      }

      /* 2x2 Micro-Grid Informasi Akun */
      .bn-meta { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px 16px; }
      .bn-meta-cell {
        padding: 10px 12px; border-radius: 11px;
        background: #FAF9FA; border: 1px solid rgba(24, 17, 19, 0.05);
        min-width: 0;
      }
      .bn-meta-lbl {
        display: inline-flex; align-items: center; gap: 6px;
        font-size: 10.5px; font-weight: 700; text-transform: uppercase; letter-spacing: .04em; color: #6E5D61;
      }
      .bn-meta-lbl .ico { width: 12px; height: 12px; color: #9E3B58; }
      .bn-meta-cell b { display: block; margin-top: 4px; font-size: 13px; font-weight: 600; color: #181113; overflow-wrap: anywhere; }
      .bn-meta-cell b.is-empty { color: #9A8D90; font-weight: 500; font-style: italic; }

      .bn-tags-wrap { margin-top: 14px; padding-top: 12px; border-top: 1px solid rgba(24, 17, 19, 0.06); }
      .bn-tags-lbl { display: block; font-size: 10.5px; font-weight: 700; text-transform: uppercase; letter-spacing: .04em; color: #6E5D61; margin-bottom: 8px; }
      .bn-tags { display: flex; flex-wrap: wrap; gap: 6px; }
      .bn-tags span {
        padding: 5px 11px; border-radius: 999px;
        background: #FFF5F6; border: 1px solid rgba(112, 2, 15, 0.12);
        font-size: 11.5px; font-weight: 600; color: #70020F;
      }

      /* Timeline Riwayat Pendaftaran */
      .bn-tl { list-style: none; display: flex; flex-direction: column; }
      .bn-tl-item {
        position: relative; display: flex; align-items: center; gap: 12px;
        padding: 10px 0 10px 22px;
        border-bottom: 1px dashed rgba(24, 17, 19, 0.08);
      }
      .bn-tl-item:first-child { padding-top: 2px; }
      .bn-tl-item:last-child { border-bottom: 0; padding-bottom: 2px; }
      .bn-tl-item::before {
        content: ""; position: absolute; left: 4px; top: 0; bottom: 0; width: 2px;
        background: rgba(112, 2, 15, 0.12);
      }
      .bn-tl-item:first-child::before { top: 10px; }
      .bn-tl-item:last-child::before { bottom: 50%; }
      .bn-tl-dot {
        position: absolute; left: 0; width: 10px; height: 10px; border-radius: 50%;
        background: #70020F; border: 2px solid #fff; box-shadow: 0 0 0 2px rgba(112, 2, 15, 0.18);
      }
      .bn-tl-dot.is-ok   { background: #047857; box-shadow: 0 0 0 2px rgba(4, 120, 87, 0.2); }
      .bn-tl-dot.is-warn { background: #D97706; box-shadow: 0 0 0 2px rgba(217, 119, 6, 0.2); }
      .bn-tl-dot.is-bad  { background: #DC2626; box-shadow: 0 0 0 2px rgba(220, 38, 38, 0.2); }

      .bn-tl-main { flex: 1; min-width: 0; }
      .bn-tl-main strong { display: block; font-size: 13px; font-weight: 700; color: #181113; }
      .bn-tl-main small { display: block; margin-top: 2px; font-size: 11.5px; color: #6E5D61; }
      .bn-tl-main code { font-family: inherit; font-weight: 600; color: #3F3336; background: #F4F1F2; padding: 1px 6px; border-radius: 5px; }

      .bn-empty {
        flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: center;
        text-align: center; padding: 26px 16px; border-radius: 12px;
        background: #FAF9FA; border: 1px dashed rgba(24, 17, 19, 0.12);
      }
      .bn-empty-ico {
        width: 38px; height: 38px; border-radius: 11px; margin-bottom: 10px;
        display: grid; place-items: center; background: #FFF2F4; color: #70020F;
      }
      .bn-empty-ico .ico { width: 18px; height: 18px; }
      .bn-empty strong { font-size: 13px; font-weight: 700; color: #181113; }
      .bn-empty p { margin-top: 4px; font-size: 12px; color: #6E5D61; }

      @media (max-width: 1180px) {
        .bn-top { flex-direction: column; align-items: flex-start; }
        .bn-spent { text-align: left; }
        .bn-kpis { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .bn-grid, .bn-meta { grid-template-columns: minmax(0, 1fr); }
      }
      @media (max-width: 640px) {
        .pt-drop-body { padding: 14px; }
        .bn-top { padding: 12px 14px; }
        .bn-spent { width: 100%; }
        .bn-kpi { padding: 12px; gap: 10px; }
        .bn-kpi strong { font-size: 17px; }
        .bn-card { padding: 14px; }
        .bn-tl-item { flex-wrap: wrap; gap: 6px 10px; }
      }
    </style>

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

      /* Dropdown detail peserta: hanya satu baris yang terbuka dalam satu waktu */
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

      /* Filter tab status, dropdown status, dan pencarian langsung */
      (function () {
        var tabs   = document.querySelectorAll('[data-pt-tab]');
        var select = document.getElementById('pt-status-select');
        var search = document.getElementById('pt-search-input');
        var items  = document.querySelectorAll('[data-pt-item]');
        var empty  = document.getElementById('pt-filter-empty');
        var info   = document.getElementById('pt-info');
        var initialInfo = info ? info.innerHTML : '';
        var currentStatus = 'semua';

        function applyFilter() {
          var q = (search ? search.value : '').trim().toLowerCase();
          var visible = 0;

          items.forEach(function (item) {
            var st   = item.getAttribute('data-status');
            var text = item.getAttribute('data-search') || '';
            var matchStatus = (currentStatus === 'semua' || st === currentStatus);
            var matchQuery  = (!q || text.indexOf(q) !== -1);
            var show = matchStatus && matchQuery;
            item.style.display = show ? '' : 'none';
            if (show) visible++;
          });

          if (empty) empty.hidden = visible > 0 || items.length === 0;
          if (info && items.length > 0) {
            if (currentStatus === 'semua' && !q) {
              info.innerHTML = initialInfo;
            } else {
              info.innerHTML = visible
                ? 'Menampilkan <b>' + visible + '</b> peserta sesuai filter'
                : 'Tidak ada peserta yang cocok dengan filter';
            }
          }
        }

        function setStatus(st) {
          currentStatus = st;
          tabs.forEach(function (t) {
            t.classList.toggle('is-on', t.getAttribute('data-pt-tab') === st);
          });
          if (select) select.value = st;
          applyFilter();
        }

        tabs.forEach(function (t) {
          t.addEventListener('click', function (e) {
            e.preventDefault();
            setStatus(t.getAttribute('data-pt-tab'));
          });
        });

        if (select) {
          select.addEventListener('change', function () {
            setStatus(select.value);
          });
        }

        if (search) {
          search.addEventListener('input', applyFilter);
        }
      })();
    </script>
@endsection