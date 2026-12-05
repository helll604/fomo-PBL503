@extends('admin.layout')

@section('title', 'FOMO Admin - Profil Admin')
@section('content_class', 'content--events')

@section('content')
    <div class="page-head page-head--wrap">
      <div>
        <h1>Profil Admin</h1>
        <p>Tinjau pengajuan akun host baru, verifikasi kelengkapan data legalitas &amp; nomor rekening VA, setujui atau tolak dengan alasan jelas, serta kelola tindakan pemblokiran host bermasalah.</p>
      </div>
    </div>

    @if (session('status'))
      <p class="flash dt-flash">{{ session('status') }}</p>
    @endif
    @if (session('error'))
      <p class="flash flash-error dt-flash">{{ session('error') }}</p>
    @endif
    @if (!$hasAvatarCol || !$hasPhoneCol)
      <p class="flash flash-error dt-flash">Kolom foto profil atau nomor telepon belum ada di database. Jalankan <b>php artisan migrate</b> agar semua fitur halaman ini aktif.</p>
    @endif

    <section class="pf">

      {{-- Foto profil --}}
      <div class="pf-photo">
        <div class="pf-avatar">
          @if ($avatarUrl)
            <img src="{{ $avatarUrl }}" alt="Foto profil {{ $name }}">
          @else
            <span>{{ $initials }}</span>
          @endif
          <button type="button" class="pf-cam" data-photo-pick aria-label="Ganti foto"><svg class="ico"><use href="#i-camera"/></svg></button>
        </div>

        <div class="pf-photo-side">
          <div class="pf-photo-btns">
            <button type="button" class="pf-chip" data-photo-pick>Ganti Foto</button>

            @if ($avatarUrl)
              <form method="POST" action="{{ route('admin.profile.photo.remove') }}" onsubmit="return confirm('Hapus foto profil?')">
                @csrf
                <button type="submit" class="pf-link">Hapus Foto</button>
              </form>
            @else
              <span class="pf-link is-off">Hapus Foto</span>
            @endif
          </div>

          <p>Format file didukung: JPG, PNG, atau GIF (Maks. 5MB). Dianjurkan resolusi minimal 400×400 piksel dengan rasio aspek 1:1.</p>
          @error('photo')<p class="pf-err">{{ $message }}</p>@enderror
        </div>

        <form id="photo-form" method="POST" action="{{ route('admin.profile.photo') }}" enctype="multipart/form-data" hidden>
          @csrf
          <input type="file" name="photo" id="photo-input" accept="image/png,image/jpeg,image/gif">
        </form>
      </div>

      {{-- Formulir akun --}}
      <form method="POST" action="{{ route('admin.profile.update') }}" class="pf-form" novalidate>
        @csrf

        <div class="pf-grid">
          <div class="pf-field">
            <label for="name">Nama Lengkap</label>
            <div class="pf-input">
              <input id="name" name="name" type="text" value="{{ old('name', $name) }}" autocomplete="name" required>
              <svg class="ico"><use href="#i-idcard"/></svg>
            </div>
            @error('name')<p class="pf-err">{{ $message }}</p>@enderror
          </div>

          <div class="pf-field">
            <label for="email">Alamat Email</label>
            <div class="pf-input is-locked">
              <input id="email" type="email" value="{{ $email }}" readonly tabindex="-1">
              <svg class="ico"><use href="#i-lock"/></svg>
            </div>
          </div>

          <div class="pf-field pf-wide">
            <label for="phone">Nomor Handphone (WhatsApp Aktif)</label>
            <div class="pf-phone">
              <span class="pf-prefix">+62</span>
              <div class="pf-input">
                <input id="phone" name="phone" type="tel" inputmode="tel" minlength="8" maxlength="16" value="{{ old('phone', $phone) }}" placeholder="812-3456-7890" autocomplete="tel-national" @if (!$hasPhoneCol) disabled @endif>
                <svg class="ico"><use href="#i-phone"/></svg>
              </div>
            </div>
            @error('phone')<p class="pf-err">{{ $message }}</p>@enderror
          </div>

          <div class="pf-field">
            <label for="current_password">Kata Sandi</label>
            <div class="pf-input">
              <input id="current_password" name="current_password" type="password" placeholder="Kata sandi saat ini" autocomplete="current-password">
            </div>
            @error('current_password')<p class="pf-err">{{ $message }}</p>@enderror
          </div>

          <div class="pf-field">
            <label for="new_password">Kata Sandi baru</label>
            <div class="pf-input">
              <input id="new_password" name="new_password" type="password" placeholder="Kosongkan jika tidak diganti" autocomplete="new-password">
            </div>
            @error('new_password')<p class="pf-err">{{ $message }}</p>@enderror
          </div>
        </div>

        <div class="pf-actions">
          <a href="{{ route('admin.profile') }}" class="pf-cancel">Batal</a>
          <button type="submit" class="pf-save">Simpan Perubahan</button>
        </div>
      </form>
    </section>

    <script>
      (function () {
        var input = document.getElementById('photo-input');
        var form  = document.getElementById('photo-form');
        if (!input || !form) return;

        /* Tombol Ganti Foto dan ikon kamera membuka pemilih file, lalu foto langsung diunggah */
        document.querySelectorAll('[data-photo-pick]').forEach(function (btn) {
          btn.addEventListener('click', function () { input.click(); });
        });

        input.addEventListener('change', function () {
          if (input.files && input.files.length) form.submit();
        });
      })();
    </script>
@endsection