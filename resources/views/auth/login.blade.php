@extends('layouts.auth')
@section('title', 'Masuk')
@section('content')
    <h1 class="text-2xl font-bold text-[#8B0A1F]">Masuk ke FOMO</h1>
    <p class="mt-1 text-sm text-[#B5546A]">
        Masuk untuk temukan dan ikuti event seru di sekitarmu.
    </p>
    <form action="{{ route('login.process') }}" method="POST" class="mt-6 space-y-4">
        @csrf
        <x-auth-input
            label="Alamat Email"
            name="email"
            type="email"
            placeholder="nama@email.com"
            icon="M3 8l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>

        <x-auth-input
            label="Password"
            name="password"
            type="password"
            placeholder="Masukkan password"
            icon="M16 11V7a4 4 0 00-8 0v4m-2 4h12a1 1 0 011 1v7a1 1 0 01-1 1H6a1 1 0 01-1-1v-7a1 1 0 011-1z"/>

        <div class="flex justify-end mt-1">
            <a href="{{ route('password.request') }}" class="text-xs font-semibold text-[#8B0A1F] hover:underline">
                Lupa Password?
            </a>
        </div>
        
        <button
            type="submit"
            class="w-full rounded-xl bg-gradient-to-r from-[#8B0A1F] to-[#6B0716] py-3 text-sm font-semibold text-white shadow-lg shadow-[#8B0A1F]/30 transition hover:opacity-90">
            Masuk Akun
        </button>
    </form>

    <div class="my-5 flex items-center gap-3">
        <div class="h-px flex-1 bg-[#F5C6D0]"></div>
        <span class="text-[10px] font-medium tracking-widest text-[#E58BA0]">
            ATAU
        </span>
        <div class="h-px flex-1 bg-[#F5C6D0]"></div>
    </div>

    <a href="{{ route('login.google') }}"
       data-fomo-press
       class="flex w-full items-center justify-center gap-2 rounded-xl border border-[#FBD5DD] bg-white py-3 text-sm font-medium text-[#3B0A12] transition hover:bg-[#FFF5F7]">
        <svg class="h-4 w-4" viewBox="0 0 48 48" aria-hidden="true">
            <path fill="#EA4335" d="M24 9.5c3.5 0 6.6 1.2 9.1 3.6l6.8-6.8C35.9 2.4 30.4 0 24 0 14.6 0 6.5 5.4 2.6 13.2l7.9 6.1C12.4 13.6 17.7 9.5 24 9.5z"/>
            <path fill="#4285F4" d="M46.5 24.5c0-1.6-.1-3.1-.4-4.5H24v9h12.7c-.6 3-2.3 5.5-4.8 7.2l7.6 5.9c4.4-4.1 7-10.1 7-17.6z"/>
            <path fill="#FBBC05" d="M10.5 28.7c-.5-1.5-.8-3.1-.8-4.7s.3-3.2.8-4.7l-7.9-6.1C.9 16.4 0 20.1 0 24s.9 7.6 2.6 10.8l7.9-6.1z"/>
            <path fill="#34A853" d="M24 48c6.5 0 11.9-2.1 15.9-5.8l-7.6-5.9c-2.1 1.4-4.9 2.3-8.3 2.3-6.3 0-11.6-4.1-13.5-9.8l-7.9 6.1C6.5 42.6 14.6 48 24 48z"/>
        </svg>
        Lanjutkan dengan Google
    </a>

    <a href="{{ route('register.role') }}"
       data-fomo-press
       class="mt-3 block rounded-xl border border-[#FBD5DD] bg-white py-3 text-center text-sm text-[#3B0A12] transition hover:bg-[#FFF5F7]">
        Belum punya akun?
        <span class="font-semibold text-[#8B0A1F]">Daftar</span>
    </a>

    @push('styles')
        <style>
            a[data-fomo-press]:hover,
            a[data-fomo-press]:focus-visible,
            a[data-fomo-press]:active,
            a[data-fomo-press].is-pressed {
                background-color: #75000F !important;
                border-color: #75000F !important;
                color: #FFFFFF !important;
            }
            a[data-fomo-press]:hover span,
            a[data-fomo-press]:focus-visible span,
            a[data-fomo-press]:active span,
            a[data-fomo-press].is-pressed span {
                color: #FFFFFF !important;
            }
        </style>
    @endpush
@endsection