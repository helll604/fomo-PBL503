@extends('layouts.auth')

@section('title', 'Buat Password Baru')
@section('hide_back', true)

@section('content')
    <h1 class="text-2xl font-bold text-[#8B0A1F]">Buat Password Baru</h1>
    <p class="mt-1 text-sm text-[#B5546A]">
        Kode OTP valid. Silakan buat password baru untuk akunmu.
    </p>

    {{-- JANGAN TARUH BLOK $errors->any() DI SINI --}}

    <form action="{{ route('password.update') }}" method="POST" class="mt-6 space-y-4">
        @csrf

        <x-auth-input
            label="Password Baru"
            name="password"
            type="password"
            placeholder="Minimal 8 karakter"
            hint="Wajib mengandung huruf besar, huruf kecil, angka, dan simbol."
            icon="M16 11V7a4 4 0 00-8 0v4m-2 4h12a1 1 0 011 1v7a1 1 0 01-1 1H6a1 1 0 01-1-1v-7a1 1 0 011-1z"/>

        <x-auth-input
            label="Konfirmasi Password Baru"
            name="password_confirmation"
            type="password"
            placeholder="Ulangi password baru"
            icon="M16 11V7a4 4 0 00-8 0v4m-2 4h12a1 1 0 011 1v7a1 1 0 01-1 1H6a1 1 0 01-1-1v-7a1 1 0 011-1z"/>

        <button
            type="submit"
            class="w-full rounded-xl bg-gradient-to-r from-[#8B0A1F] to-[#6B0716] py-3 text-sm font-semibold text-white shadow-lg shadow-[#8B0A1F]/30 transition hover:opacity-90">
            Simpan Password
        </button>
    </form>
@endsection