@extends('admin.layout')

@section('title', 'Pengumuman - FOMO Admin')

@section('content')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=MuseoModerno:wght@600;700&display=swap" rel="stylesheet">

<style>
  .bc-wrap { display: flex; flex-direction: column; gap: 22px; }
  .bc-head { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 12px; }
  .bc-title { margin: 0; font-size: 24px; font-weight: 800; color: #181113; letter-spacing: -0.02em; }
  .bc-sub { margin: 4px 0 0; font-size: 13px; color: #6E5D61; }

  .bc-alert { padding: 12px 16px; border-radius: 12px; font-size: 13px; font-weight: 600; }
  .bc-alert-ok { background: #ECFDF5; color: #047857; border: 1px solid #A7F3D0; }
  .bc-alert-err { background: #FEF2F2; color: #B91C1C; border: 1px solid #FECACA; }

  .bc-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 22px; align-items: stretch; }
  .bc-card {
    display: flex; flex-direction: column; height: 100%; box-sizing: border-box;
    background: #FFFFFF; border: 1px solid #EBC7D0; border-radius: 20px; padding: 24px;
    box-shadow: 0 6px 20px rgba(117, 0, 15, .045);
  }
  .bc-card h2 { margin: 0; font-size: 16px; font-weight: 800; color: #75000F; }
  .bc-card .bc-card-sub { margin: 4px 0 18px; font-size: 12px; color: #6E5D61; }

  .bc-targets { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; margin-bottom: 18px; }
  .bc-target { position: relative; cursor: pointer; display: block; }
  .bc-target input { position: absolute; opacity: 0; pointer-events: none; }
  .bc-target-box { border: 1.5px solid #EBC7D0; border-radius: 14px; padding: 12px 14px; background: #FFFFFF; transition: all .15s ease; height: 100%; box-sizing: border-box; }
  .bc-target-box strong { display: block; font-size: 13px; font-weight: 700; color: #181113; }
  .bc-target-box span { display: block; margin-top: 2px; font-size: 11px; color: #6E5D61; }
  .bc-target input:checked + .bc-target-box { border-color: #75000F; background: #FFF5F5; }
  .bc-target input:checked + .bc-target-box strong { color: #75000F; }

  .bc-field { margin-bottom: 14px; }
  .bc-row { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
  .bc-label { display: block; margin-bottom: 6px; font-size: 12px; font-weight: 700; color: #4A0510; }
  .bc-input, .bc-textarea {
    width: 100%; box-sizing: border-box;
    border: 1px solid #EBC7D0; border-radius: 12px; background: #FFFFFF;
    padding: 10px 14px; font-family: inherit; font-size: 13px; color: #181113;
    outline: none; transition: border-color .15s ease, box-shadow .15s ease;
  }
  .bc-input:focus, .bc-textarea:focus { border-color: #75000F; box-shadow: 0 0 0 3px rgba(117, 0, 15, .1); }
  .bc-textarea { min-height: 120px; resize: vertical; line-height: 1.6; }

  .bc-actions { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; margin-top: auto; padding-top: 8px; }
  .bc-btn {
    display: inline-flex; align-items: center; justify-content: center; gap: 8px;
    border: none; border-radius: 999px; background: #75000F; color: #FFFFFF;
    padding: 12px 24px; font-family: inherit; font-size: 13px; font-weight: 700;
    cursor: pointer; transition: background .15s ease;
  }
  .bc-btn:hover { background: #5E000C; }
  .bc-btn-ghost {
    display: inline-flex; align-items: center; justify-content: center; gap: 6px;
    border: 1px solid #EBC7D0; border-radius: 999px; background: #FFFFFF; color: #75000F;
    padding: 11px 18px; font-family: inherit; font-size: 13px; font-weight: 700;
    cursor: pointer; transition: background .15s ease, border-color .15s ease;
  }
  .bc-btn-ghost:hover { background: #FFF5F5; border-color: #75000F; }

  /* Preview email (identik dengan template email admin-broadcast.blade.php) */
  .bc-mail-shell {
    flex: 1; display: flex; align-items: flex-start; justify-content: center;
    border: 1px solid #EBC7D0; border-radius: 16px; overflow: hidden;
    background: #FFF5F5; padding: 24px 16px; box-sizing: border-box;
  }
  .bc-mail-card {
    width: 100%; max-width: 560px; background: #FFFFFF;
    border: 1px solid #EBC7D0; border-radius: 14px; overflow: hidden;
  }
  .bc-mail-head {
    background: #75000F; color: #FFFFFF; padding: 16px 20px;
    font-family: 'MuseoModerno', 'Plus Jakarta Sans', Arial, sans-serif;
    font-size: 20px; font-weight: 700; letter-spacing: 0.6px; line-height: 1.2;
  }
  .bc-mail-body { padding: 20px; }
  .bc-mail-badge {
    display: inline-block; background: #FFF0F2; color: #75000F;
    font-size: 10px; font-weight: 700; letter-spacing: .5px; text-transform: uppercase;
    padding: 4px 10px; border-radius: 999px; margin-bottom: 10px;
  }
  .bc-mail-h { margin: 0 0 10px; font-size: 17px; font-weight: 800; color: #75000F; line-height: 1.3; }
  .bc-mail-p { margin: 0 0 10px; font-size: 12.5px; color: #4A0510; line-height: 1.65; white-space: pre-wrap; }
  .bc-mail-cta {
    display: inline-block; margin-top: 8px; background: #75000F; color: #FFFFFF;
    font-size: 12px; font-weight: 700; padding: 9px 18px; border-radius: 999px; text-decoration: none;
  }
  .bc-mail-foot {
    background: #FFF8F8; border-top: 1px solid #F3E4E8;
    padding: 12px 20px; font-size: 11px; color: #79545C; line-height: 1.5;
  }

  .bc-bottom { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 22px; align-items: stretch; }
  .bc-list { list-style: none; margin: 0; padding: 0; }
  .bc-list li { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 10px 0; border-bottom: 1px solid #F3E4E8; font-size: 12.5px; }
  .bc-list li:last-child { border-bottom: none; }
  .bc-list strong { color: #181113; font-weight: 600; display: block; }
  .bc-list small { color: #6E5D61; font-size: 11px; }
  .bc-empty { font-size: 12.5px; color: #6E5D61; padding: 12px 0; margin: 0; }

  #bc-form { display: flex; flex-direction: column; flex: 1; }

  @media (max-width: 960px) {
    .bc-grid, .bc-bottom { grid-template-columns: minmax(0, 1fr); }
  }
  @media (max-width: 560px) {
    .bc-targets, .bc-row { grid-template-columns: minmax(0, 1fr); }
  }
</style>

<div class="bc-wrap">
  <div class="bc-head">
    <div>
      <h1 class="bc-title">Pengumuman &amp; Broadcast</h1>
      <p class="bc-sub">Kirim notifikasi email resmi ke pendaftar Early Access, peserta, penyelenggara, atau semua pengguna sekaligus.</p>
    </div>
  </div>

  @if (session('status'))
    <div class="bc-alert bc-alert-ok">{{ session('status') }}</div>
  @endif
  @if (session('error'))
    <div class="bc-alert bc-alert-err">{{ session('error') }}</div>
  @endif
  @if ($errors->any())
    <div class="bc-alert bc-alert-err">{{ $errors->first() }}</div>
  @endif

  <div class="bc-grid">
    {{-- Form Broadcast --}}
    <section class="bc-card">
      <h2>Buat Pengumuman Baru</h2>
      <p class="bc-card-sub">Pilih target penerima lalu lengkapi isi email yang ingin dikirim.</p>

      <form id="bc-form" method="POST" action="{{ route('admin.broadcasts.send') }}">
        @csrf

        <label class="bc-label">Target Penerima</label>
        <div class="bc-targets">
          <label class="bc-target">
            <input type="radio" name="target" value="early_access" @checked(old('target', 'early_access') === 'early_access')>
            <div class="bc-target-box">
              <strong>Early Access</strong>
              <span>{{ number_format($counts['early_access']) }} email waiting list</span>
            </div>
          </label>
          <label class="bc-target">
            <input type="radio" name="target" value="peserta" @checked(old('target') === 'peserta')>
            <div class="bc-target-box">
              <strong>Semua Peserta</strong>
              <span>{{ number_format($counts['peserta']) }} akun peserta</span>
            </div>
          </label>
          <label class="bc-target">
            <input type="radio" name="target" value="penyelenggara" @checked(old('target') === 'penyelenggara')>
            <div class="bc-target-box">
              <strong>Semua Penyelenggara</strong>
              <span>{{ number_format($counts['penyelenggara']) }} akun host</span>
            </div>
          </label>
          <label class="bc-target">
            <input type="radio" name="target" value="semua" @checked(old('target') === 'semua')>
            <div class="bc-target-box">
              <strong>Semua Penerima</strong>
              <span>{{ number_format($counts['semua']) }} email unik</span>
            </div>
          </label>
        </div>

        <div class="bc-row">
          <div class="bc-field">
            <label for="bc_category" class="bc-label">Label Kategori</label>
            <input id="bc_category" name="category_label" type="text" maxlength="40"
                   value="{{ old('category_label', 'INFO EARLY ACCESS') }}"
                   placeholder="PENGUMUMAN" class="bc-input">
          </div>
          <div class="bc-field">
            <label for="bc_subject" class="bc-label">Subjek Email</label>
            <input id="bc_subject" name="subject" type="text" maxlength="120" required
                   value="{{ old('subject') }}"
                   placeholder="Contoh: FOMO Resmi Dibuka untuk Kamu!" class="bc-input">
          </div>
        </div>

        <div class="bc-field">
          <label for="bc_heading" class="bc-label">Judul di Dalam Email</label>
          <input id="bc_heading" name="heading" type="text" maxlength="120" required
                 value="{{ old('heading') }}"
                 placeholder="Contoh: Akses Awal FOMO Sudah Aktif" class="bc-input">
        </div>

        <div class="bc-field">
          <label for="bc_message" class="bc-label">Isi Pesan</label>
          <textarea id="bc_message" name="message" maxlength="3000" required
                    placeholder="Tulis pengumuman yang jelas dan singkat untuk penerima..." class="bc-textarea">{{ old('message') }}</textarea>
        </div>

        <div class="bc-row">
          <div class="bc-field">
            <label for="bc_cta_text" class="bc-label">Teks Tombol (Opsional)</label>
            <input id="bc_cta_text" name="cta_text" type="text" maxlength="40"
                   value="{{ old('cta_text') }}"
                   placeholder="Contoh: Jelajahi Event" class="bc-input">
          </div>
          <div class="bc-field">
            <label for="bc_cta_url" class="bc-label">Link Tombol (Opsional)</label>
            <input id="bc_cta_url" name="cta_url" type="url" maxlength="255"
                   value="{{ old('cta_url') }}"
                   placeholder="https://fomobatam.my.id/jelajah" class="bc-input">
          </div>
        </div>

        <div class="bc-actions">
          <button type="button" id="bc-open-confirm" class="bc-btn">Kirim Pengumuman</button>
          <button type="button" id="bc-reset-draft" class="bc-btn-ghost">Kosongkan Draf</button>
        </div>
      </form>
    </section>

    {{-- Live Preview Email --}}
    <section class="bc-card">
      <h2>Pratinjau Email</h2>
      <p class="bc-card-sub">Gambaran tampilan email yang akan diterima pengguna.</p>

      <div class="bc-mail-shell">
        <div class="bc-mail-card">
          <div class="bc-mail-head">FOMO</div>
          <div class="bc-mail-body">
            <span id="pv_badge" class="bc-mail-badge">INFO EARLY ACCESS</span>
            <h3 id="pv_heading" class="bc-mail-h">Akses Awal FOMO Sudah Aktif</h3>
            <p class="bc-mail-p" style="margin-bottom:8px;">Halo, <strong>Sobat FOMO</strong>,</p>
            <p id="pv_message" class="bc-mail-p">Isi pengumuman yang kamu tulis akan tampil di sini secara otomatis.</p>
            <a id="pv_cta" href="#" class="bc-mail-cta" style="display:none;" onclick="return false;"></a>
          </div>
          <div class="bc-mail-foot">
            Email ini dikirim otomatis oleh tim <strong>FOMO</strong>. Jika kamu merasa tidak pernah mendaftar, silakan abaikan pesan ini.
          </div>
        </div>
      </div>
    </section>
  </div>

  <div class="bc-bottom">
    {{-- Riwayat Broadcast --}}
    <section class="bc-card">
      <h2>Riwayat Pengumuman</h2>
      <p class="bc-card-sub">10 pengumuman terakhir yang pernah dikirim dari panel admin.</p>

      @if ($history->isEmpty())
        <p class="bc-empty">Belum ada pengumuman yang dikirim.</p>
      @else
        <ul class="bc-list">
          @foreach ($history as $item)
            <li>
              <div>
                <strong>{{ $item->subject ?? $item->title }}</strong>
                <small>
                  @if (isset($item->target_label))
                    {{ $item->target_label }} · Terkirim {{ $item->sent_count }}/{{$item->total_recipients }}
                    @if ($item->failed_count > 0) · Gagal {{ $item->failed_count }} @endif
                  @else
                    {{ $item->message }}
                  @endif
                </small>
              </div>
              <small style="white-space:nowrap;">{{ \Carbon\Carbon::parse($item->created_at)->translatedFormat('d M Y, H:i') }}</small>
            </li>
          @endforeach
        </ul>
      @endif
    </section>

    {{-- Daftar Early Access --}}
    <section class="bc-card">
      <h2>Daftar Early Access Terbaru</h2>
      <p class="bc-card-sub">Total {{ number_format($counts['early_access']) }} email terdaftar dari section waiting list beranda.</p>

      @if ($earlyAccessList->isEmpty())
        <p class="bc-empty">Belum ada email yang mendaftar di waiting list.</p>
      @else
        <ul class="bc-list" style="max-height:280px; overflow-y:auto;">
          @foreach ($earlyAccessList as $ea)
            <li>
              <div>
                <strong>{{ $ea->email }}</strong>
                <small>{{ $ea->created_at?->translatedFormat('d M Y, H:i') ?? '-' }}</small>
              </div>
            </li>
          @endforeach
        </ul>
      @endif
    </section>
  </div>
</div>

{{-- Dialog konfirmasi kirim pengumuman (seragam dengan dialog logout admin) --}}
<dialog id="bc-confirm-dialog" class="lg-dialog" aria-labelledby="bc-dlg-title" aria-describedby="bc-dlg-desc">
  <div class="lg-card">
    <button type="button" class="lg-close" aria-label="Tutup" data-bc-close><svg class="ico"><use href="#i-x"/></svg></button>

    <div class="lg-icon"><svg class="ico"><use href="#i-mail"/></svg></div>

    <h2 id="bc-dlg-title">Kirim pengumuman ini?</h2>
    <p id="bc-dlg-desc">Email pengumuman akan langsung dikirim ke seluruh penerima pada target yang kamu pilih.</p>

    <div class="lg-user">
      <span class="av" id="bc-dlg-av">E</span>
      <span><b id="bc-dlg-target">Early Access</b><small id="bc-dlg-detail">Subjek: -</small></span>
    </div>

    <div class="lg-actions">
      <button type="button" class="lg-btn lg-btn-ghost" data-bc-close>Batal</button>
      <button type="button" id="bc-confirm-submit" class="lg-btn lg-btn-solid"><svg class="ico"><use href="#i-mail"/></svg>Kirim</button>
    </div>
  </div>
</dialog>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const DRAFT_KEY = 'fomo_admin_broadcast_draft_v1';
    const hasSentSuccess = @json((bool) session('status'));
    const hasValidationError = @json($errors->any());
    const draftFields = ['bc_category', 'bc_subject', 'bc_heading', 'bc_message', 'bc_cta_text', 'bc_cta_url'];

    const readDraft = () => {
      try {
        const raw = localStorage.getItem(DRAFT_KEY);
        return raw ? JSON.parse(raw) : null;
      } catch (e) {
        return null;
      }
    };

    const writeDraft = () => {
      try {
        const checked = document.querySelector('input[name="target"]:checked');
        const data = { target: checked ? checked.value : 'early_access' };
        draftFields.forEach((id) => {
          const el = document.getElementById(id);
          if (el) data[id] = el.value;
        });
        localStorage.setItem(DRAFT_KEY, JSON.stringify(data));
      } catch (e) {}
    };

    const clearDraft = () => {
      try {
        localStorage.removeItem(DRAFT_KEY);
      } catch (e) {}
    };

    // Kalau baru saja berhasil kirim, hapus draf lama supaya form bersih lagi.
    if (hasSentSuccess) {
      clearDraft();
    } else if (!hasValidationError) {
      // Pulihkan draf tersimpan saat halaman di-reload.
      const saved = readDraft();
      if (saved) {
        if (saved.target) {
          const radio = document.querySelector('input[name="target"][value="' + saved.target + '"]');
          if (radio) radio.checked = true;
        }
        draftFields.forEach((id) => {
          const el = document.getElementById(id);
          if (el && typeof saved[id] === 'string') {
            el.value = saved[id];
          }
        });
      }
    }

    // Simpan otomatis setiap kali admin mengetik atau ganti target.
    document.querySelectorAll('input[name="target"]').forEach((radio) => {
      radio.addEventListener('change', writeDraft);
    });
    draftFields.forEach((id) => {
      const el = document.getElementById(id);
      if (el) el.addEventListener('input', writeDraft);
    });

    const updaters = [];
    const sync = (id, target, fallback, hideWhenEmpty = false) => {
      const el = document.getElementById(id);
      const pv = document.getElementById(target);
      if (!el || !pv) return;
      const update = () => {
        const val = el.value.trim();
        if (hideWhenEmpty) {
          pv.style.display = val ? 'inline-block' : 'none';
          pv.textContent = val;
        } else {
          pv.textContent = val || fallback;
        }
      };
      el.addEventListener('input', update);
      updaters.push(update);
      update();
    };

    sync('bc_category', 'pv_badge', 'PENGUMUMAN');
    sync('bc_heading', 'pv_heading', 'Akses Awal FOMO Sudah Aktif');
    sync('bc_message', 'pv_message', 'Isi pengumuman yang kamu tulis akan tampil di sini secara otomatis.');
    sync('bc_cta_text', 'pv_cta', '', true);

    const resetBtn = document.getElementById('bc-reset-draft');
    if (resetBtn) {
      resetBtn.addEventListener('click', () => {
        clearDraft();
        const defaultRadio = document.querySelector('input[name="target"][value="early_access"]');
        if (defaultRadio) defaultRadio.checked = true;
        const categoryEl = document.getElementById('bc_category');
        if (categoryEl) categoryEl.value = 'INFO EARLY ACCESS';
        ['bc_subject', 'bc_heading', 'bc_message', 'bc_cta_text', 'bc_cta_url'].forEach((id) => {
          const el = document.getElementById(id);
          if (el) el.value = '';
        });
        updaters.forEach((fn) => fn());
      });
    }

    // Dialog konfirmasi kirim pengumuman (seragam dengan dialog logout admin)
    const form = document.getElementById('bc-form');
    const openBtn = document.getElementById('bc-open-confirm');
    const dlg = document.getElementById('bc-confirm-dialog');
    const confirmSubmit = document.getElementById('bc-confirm-submit');
    const targetNameEl = document.getElementById('bc-dlg-target');
    const targetDetailEl = document.getElementById('bc-dlg-detail');
    const avatarEl = document.getElementById('bc-dlg-av');

    const closeDlg = () => {
      if (!dlg) return;
      if (typeof dlg.close === 'function') dlg.close();
      else dlg.removeAttribute('open');
    };

    if (openBtn && dlg && form) {
      openBtn.addEventListener('click', () => {
        if (!form.reportValidity()) return;

        const checked = form.querySelector('input[name="target"]:checked');
        const box = checked ? checked.nextElementSibling : null;
        const label = box?.querySelector('strong')?.textContent?.trim() || 'Target Terpilih';
        const countText = box?.querySelector('span')?.textContent?.trim() || '';
        const subject = document.getElementById('bc_subject')?.value?.trim() || '-';

        if (targetNameEl) targetNameEl.textContent = label + (countText ? ' (' + countText + ')' : '');
        if (targetDetailEl) targetDetailEl.textContent = 'Subjek: ' + subject;
        if (avatarEl) avatarEl.textContent = label.charAt(0).toUpperCase();

        if (typeof dlg.showModal === 'function') dlg.showModal();
        else dlg.setAttribute('open', '');
      });

      dlg.querySelectorAll('[data-bc-close]').forEach((btn) => {
        btn.addEventListener('click', closeDlg);
      });

      dlg.addEventListener('click', (e) => {
        if (e.target === dlg) closeDlg();
      });

      confirmSubmit?.addEventListener('click', () => {
        writeDraft();
        confirmSubmit.disabled = true;
        confirmSubmit.textContent = 'Mengirim...';
        form.submit();
      });
    }
  });
</script>
@endsection