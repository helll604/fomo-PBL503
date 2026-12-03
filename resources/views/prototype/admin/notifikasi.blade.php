@extends('prototype.admin.layout')

@section('title', 'FOMO Admin - Notifikasi')
@section('content_class', 'content--events')

@section('content')
       @php
        // ===== DUMMY DATA =====
        $persistent = true;
        $unread = 2;
        $total = 3;
        
        // Dummy data notifikasi
        $items = collect([
            (object) [
                'id' => 1,
                'title' => 'Pengajuan Akun Baru: Tech Meetup ID',
                'body' => 'Rahel Santoso mengajukan pendaftaran komunitas <b>Tech Meetup ID</b> di kategori Teknologi. Mohon tinjau kelengkapan berkas dan validasi rekening escrow.',
                'url' => route('demo.admin.organizer-review', 1), // Link ke halaman review
                'pending' => true,
                'read' => false,
                'state' => 'pending',
            ],
            (object) [ // <--- INI YANG TADI SALAH, SUDAH SAYA PERBAIKI
                'id' => 2,
                'title' => 'Pengajuan Akun Baru: Komunitas Seni',
                'body' => 'Siti Aminah mengajukan pendaftaran komunitas <b>Komunitas Seni</b>. Terdapat ketidaksesuaian nama pada rekening bank. Mohon periksa detailnya.',
                'url' => route('demo.admin.organizer-review', 2),
                'pending' => true,
                'read' => false,
                'state' => 'pending',
            ],
            (object) [
                'id' => 3,
                'title' => 'Penyelenggara Disetujui: Komunitas Kreatif',
                'body' => 'Berkas pengajuan untuk <b>Komunitas Kreatif</b> telah disetujui. Akun host sekarang aktif dan dapat membuat kegiatan baru.',
                'url' => '#',
                'pending' => false,
                'read' => true,
                'state' => 'disetujui',
            ]
        ]);

        // Dummy Paginator (1 halaman)
        $cur = 1;
        $last = 1;
    @endphp

    <div class="page-head page-head--wrap nt-head">
      <div>
        <h1>Notifikasi Admin</h1>
        <p>Pemberitahuan masuk dan antrean pengajuan akun penyelenggara (host) baru yang memerlukan verifikasi identitas, legalitas, serta nomor rekening pencairan sebelum dipublikasikan.</p>
      </div>

      <form onsubmit="alert('Mode Demo: Tandai semua dibaca tidak berfungsi.'); return false;">
        <button type="submit" class="nt-readall">
          <svg class="ico"><use href="#i-mail"/></svg>
          Tandai Semua Dibaca
        </button>
      </form>
    </div>

    {{-- Tab --}}
    <nav class="hp-tabs" aria-label="Filter notifikasi">
      <a href="javascript:void(0)" class="is-on">Semua Notifikasi<em>{{ $total }}</em></a>
    </nav>

    {{-- Daftar notifikasi --}}
    <div class="nt-list">
      @forelse ($items as $n)
        <article class="nt-card {{ $n->read ? 'is-read' : '' }}">
          <h2>{{ $n->title }}</h2>
          <p>{!! $n->body !!}</p>

          <div class="nt-acts">
            <a href="{{ $n->url }}" class="nt-btn">
              <svg class="ico"><use href="#i-shield"/></svg>
              {{ $n->pending ? 'Tinjau Berkas' : 'Lihat Berkas' }}
            </a>

            @unless ($n->pending)
              <span class="nt-chip nt-chip-{{ $n->state }}">
                @switch($n->state)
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

    {{-- Pagination Dummy --}}
    <div class="hp-foot hp-foot-plain">
      <span class="hp-info">Menampilkan <b>1 – 3</b> dari <b>3</b> notifikasi</span>

      <nav class="hp-pager" aria-label="Halaman">
        <span class="hp-pg hp-pg-nav is-disabled"><svg class="ico"><use href="#i-chevleft"/></svg></span>
        <span class="hp-pg is-active">1</span>
        <span class="hp-pg hp-pg-nav is-disabled"><svg class="ico"><use href="#i-chevron"/></svg></span>
      </nav>
    </div>

    {{-- PATCH RESPONSIVE KHUSUS NOTIFIKASI --}}
    <style>
      @media (max-width: 640px) {
        .nt-head { flex-direction: column; align-items: flex-start; gap: 16px; }
        .nt-readall { width: 100%; justify-content: center; }
        
        /* Kartu notifikasi padding lebih kecil */
        .nt-card { padding: 16px !important; }
        
        /* Tombol aksi jadi tumpuk ke bawah (full-width) */
        .nt-acts { flex-direction: column; align-items: stretch; gap: 8px; }
        .nt-btn { width: 100%; justify-content: center; }
        
        /* Chip status di tengah */
        .nt-chip { text-align: center; margin-top: 4px; }
      }
    </style>
@endsection