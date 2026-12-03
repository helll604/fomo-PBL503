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

    <a href="{{ route('register.role') }}"
       class="mt-3 block rounded-xl border border-[#FBD5DD] bg-white py-3 text-center text-sm text-[#3B0A12] transition hover:bg-[#FFF5F7]">
        Belum punya akun?
        <span class="font-semibold text-[#8B0A1F]">Daftar</span>
    </a>
@endsection