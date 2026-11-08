@extends('prototype.admin.layout')

@section('title', 'FOMO Admin - Profil Admin')
@section('content_class', 'content--events')

@section('content')
    @php
        // ===== DUMMY DATA =====
        $name = 'Admin FOMO';
        $email = 'admin@demo.com';
        $phone = '812-3456-7890';
        $avatarUrl = null; // Bisa diisi asset('images/avatar.jpg') kalau mau ngetes foto
        $hasAvatarCol = true;
        $hasPhoneCol = true;
        
        // Ambil inisial dari nama
        $kata = explode(' ', trim($name));
        if (count($kata) >= 2) {
            $initials = mb_strtoupper(mb_substr($kata[0], 0, 1) . mb_substr(end($kata), 0, 1));
        } else {
            $initials = mb_strtoupper(mb_substr($name, 0, 2));
        }
    @endphp

    <div class="page-head page-head--wrap">
      <div>
        <h1>Profil Admin</h1>
        <p>Kelola informasi akun administrator Anda. Pastikan data yang tercantum sesuai dengan identitas yang berlaku.</p>
      </div>
    </div>

    <section class="pf">

      {{-- Foto profil --}}
      <div class="pf-photo">
        <div class="pf-avatar">
          @if ($avatarUrl)
            <img src="{{ $avatarUrl }}" alt="Foto profil {{ $name }}">
          @else
            <span>{{ $initials }}</span>
          @endif
          <button type="button" class="pf-cam" onclick="alert('Mode Demo: Fitur ganti foto tidak berfungsi.');" aria-label="Ganti foto"><svg class="ico"><use href="#i-camera"/></svg></button>
        </div>

        <div class="pf-photo-side">
          <div class="pf-photo-btns">
            <button type="button" class="pf-chip" onclick="alert('Mode Demo: Fitur ganti foto tidak berfungsi.');">Ganti Foto</button>
            
            @if ($avatarUrl)
              <button type="button" class="pf-link" onclick="alert('Mode Demo: Fitur hapus foto tidak berfungsi.');">Hapus Foto</button>
            @else
              <span class="pf-link is-off">Hapus Foto</span>
            @endif
          </div>

          <p>Format file didukung: JPG, PNG, atau GIF (Maks. 5MB). Dianjurkan resolusi minimal 400×400 piksel dengan rasio aspek 1:1.</p>
        </div>
      </div>

      {{-- Formulir akun --}}
      <form onsubmit="alert('Mode Demo: Simpan profil tidak berfungsi.'); return false;" class="pf-form" novalidate>
        
        <div class="pf-grid">
          <div class="pf-field">
            <label for="name">Nama Lengkap</label>
            <div class="pf-input">
              <input id="name" name="name" type="text" value="{{ $name }}" autocomplete="name" required>
              <svg class="ico"><use href="#i-idcard"/></svg>
            </div>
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
                <input id="phone" name="phone" type="tel" inputmode="tel" value="{{ $phone }}" placeholder="812-3456-7890" autocomplete="tel-national">
                <svg class="ico"><use href="#i-phone"/></svg>
              </div>
            </div>
          </div>

          <div class="pf-field">
            <label for="current_password">Kata Sandi</label>
            <div class="pf-input">
              <input id="current_password" name="current_password" type="password" placeholder="Kata sandi saat ini" autocomplete="current-password">
            </div>
          </div>

          <div class="pf-field">
            <label for="new_password">Kata Sandi baru</label>
            <div class="pf-input">
              <input id="new_password" name="new_password" type="password" placeholder="Kosongkan jika tidak diganti" autocomplete="new-password">
            </div>
          </div>
        </div>

        <div class="pf-actions">
          <a href="{{ route('demo.admin.profil') }}" class="pf-cancel">Batal</a>
          <button type="submit" class="pf-save">Simpan Perubahan</button>
        </div>
      </form>
    </section>

    {{-- PATCH RESPONSIVE KHUSUS PROFIL --}}
    <style>
      @media (max-width: 768px) {
        .pf { flex-direction: column; gap: 24px; }
        
        /* Foto profil di tengah */
        .pf-photo { 
          flex-direction: column; 
          align-items: center; 
          text-align: center; 
          width: 100%;
        }
        .pf-photo-side { 
          align-items: center; 
        }
        .pf-photo-btns { 
          justify-content: center; 
          flex-wrap: wrap;
        }
        
        /* Grid form jadi 1 kolom */
        .pf-grid { 
          grid-template-columns: 1fr !important; 
        }
        
        /* Tombol aksi tumpuk full-width */
        .pf-actions {
          flex-direction: column-reverse;
          gap: 12px;
        }
        .pf-actions button, 
        .pf-actions a { 
          width: 100%; 
          text-align: center;
          justify-content: center;
        }
      }
    </style>
@endsection