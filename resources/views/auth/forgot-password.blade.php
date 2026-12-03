@extends('layouts.auth')

@section('title', 'Lupa Password')

@section('content')
    <h1 class="text-2xl font-bold text-[#8B0A1F]">Lupa Password?</h1>
    <p class="mt-1 text-sm text-[#B5546A]">
        Masukkan alamat email kamu. Kami akan mengirimkan kode OTP untuk membuat password baru.
    </p>

    {{-- Pesan Sukses jika email terkirim --}}
    @if (session('success'))
        <div class="mt-4 rounded-lg bg-green-100 p-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    {{-- Pesan Error jika email tidak ditemukan / gagal --}}
    @if ($errors->any())
        <div class="mt-4 rounded-lg bg-red-100 p-3 text-sm text-red-700">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('password.email') }}" method="POST" class="mt-6 space-y-4">
        @csrf

        <x-auth-input
            label="Alamat Email"
            name="email"
            type="email"
            placeholder="nama@email.com"
            icon="M3 8l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>

        <button
            type="submit"
            class="w-full rounded-xl bg-gradient-to-r from-[#8B0A1F] to-[#6B0716] py-3 text-sm font-semibold text-white shadow-lg shadow-[#8B0A1F]/30 transition hover:opacity-90">
            Kirim Kode OTP
        </button>
    </form>

    <div class="mt-6 text-center">
        <a href="{{ route('login') }}" class="text-sm font-semibold text-[#8B0A1F] hover:underline">
            Kembali ke Login
        </a>
    </div>
@endsection