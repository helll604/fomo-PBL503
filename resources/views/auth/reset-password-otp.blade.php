@extends('layouts.auth')

@section('title', 'Verifikasi OTP')

@section('content')
    <h1 class="text-2xl font-bold text-[#8B0A1F]">Masukkan kode OTP</h1>
    <p class="mt-1 text-sm text-[#B5546A]">
        Kode 6 digit sudah dikirim ke 
        <span class="font-semibold text-[#4A0510]">{{ session('reset_email') }}</span>.
        Masukkan kode untuk melanjutkan.
    </p>

    @if (session('success'))
        <div class="mt-4 rounded-lg bg-green-100 p-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif
    @if ($errors->any())
        <div class="mt-4 rounded-lg bg-red-100 p-3 text-sm text-red-700">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('password.verify') }}" method="POST" class="mt-6">
        @csrf
        <input type="hidden" name="otp" id="otpCode">

        <div id="otpBoxes" class="grid grid-cols-6 gap-1.5 sm:gap-2">
            @for ($i = 0; $i < 6; $i++)
                <input
                    type="text"
                    inputmode="numeric"
                    maxlength="1"
                    placeholder=" "
                    aria-label="Digit OTP {{ $i + 1 }}"
                    class="h-11 w-full rounded-lg border-2 border-transparent bg-[#FFE4E6] text-center text-lg font-bold text-[#4A0510] outline-none placeholder-shown:bg-[#FFEDEE] focus:border-[#4A0510] focus:bg-white sm:h-12"
                >
            @endfor
        </div>

        <button
            type="submit"
            class="mt-5 flex w-full items-center justify-center gap-2 rounded-full bg-[#75000F] py-3.5 text-sm font-semibold text-white shadow-lg shadow-[#75000F]/25 transition hover:bg-[#5E000C]">
            Verifikasi Kode
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m0 0l-6-6m6 6l-6 6"/>
            </svg>
        </button>
    </form>

    <div class="mt-6 text-center">
        <a href="{{ route('password.request') }}" class="text-sm font-semibold text-[#8B0A1F] hover:underline">
            Kembali
        </a>
    </div>

    <script>
        const boxes = document.querySelectorAll('#otpBoxes input');
        if(boxes.length > 0) boxes[0].focus();

        const otpForm = document.querySelector('#otpBoxes').closest('form');

        otpForm.addEventListener('submit', function (e) {
            const otp = Array.from(boxes).map(box => box.value).join('');
            document.getElementById('otpCode').value = otp;

            if (otp.length !== 6) {
                e.preventDefault();
                alert('Masukkan kode OTP 6 digit.');
            }
        });

        boxes.forEach((box, i) => {
            box.addEventListener('input', () => {
                box.value = box.value.replace(/\D/g, '');
                if (box.value && i < boxes.length - 1) boxes[i + 1].focus();
            });
            box.addEventListener('keydown', (e) => {
                if (e.key === 'Backspace' && !box.value && i > 0) boxes[i - 1].focus();
            });
            box.addEventListener('paste', (e) => {
                e.preventDefault();
                const digits = (e.clipboardData.getData('text') || '').replace(/\D/g, '').slice(0, 6);
                digits.split('').forEach((d, j) => boxes[j].value = d);
                boxes[Math.min(digits.length, 5)].focus();
            });
        });
    </script>
@endsection