@extends('layouts.auth')

@section('title', 'Verifikasi OTP')
@section('back_url', route('password.request'))
@section('back_label', 'Kembali ke Lupa Password')

@section('content')
    <h1 class="text-2xl font-bold text-[#8B0A1F]">Masukkan kode OTP</h1>
    <p class="mt-1 text-sm text-[#B5546A]">
        Kode 6 digit sudah dikirim ke 
        <span class="font-semibold text-[#3B0A12]">{{ session('reset_email') }}</span>.
        Masukkan kode untuk melanjutkan.
    </p>

    @if (session('success'))
        <div class="mt-4 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-xs font-medium text-green-700">
            {{ session('success') }}
        </div>
    @endif
    @if ($errors->any())
        <div class="mt-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs font-medium text-red-700">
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
                    class="h-11 w-full rounded-xl border border-[#FBD5DD] bg-white text-center text-lg font-bold text-[#3B0A12] outline-none transition focus:border-[#8B0A1F] focus:ring-2 focus:ring-[#8B0A1F]/20 sm:h-12"
                >
            @endfor
        </div>

        <button
            type="submit"
            class="mt-5 w-full rounded-xl bg-gradient-to-r from-[#8B0A1F] to-[#6B0716] py-3 text-sm font-semibold text-white shadow-lg shadow-[#8B0A1F]/30 transition hover:opacity-90">
            Verifikasi Kode
        </button>
    </form>

    @php
        $sisaDetik = max(0, (int) session('reset_otp_expires', 0) - now()->timestamp);
        $menitAwal = str_pad((string) floor($sisaDetik / 60), 2, '0', STR_PAD_LEFT);
        $detikAwal = str_pad((string) ($sisaDetik % 60), 2, '0', STR_PAD_LEFT);
    @endphp

    <p id="timerInfo" class="mt-5 text-center text-xs text-[#B5546A] {{ $sisaDetik <= 0 ? 'hidden' : '' }}">
        Kode OTP berlaku selama <span id="timer" class="font-bold text-[#3B0A12]">{{ $menitAwal }}:{{ $detikAwal }}</span>
    </p>
    <p id="expiredInfo" class="mt-5 text-center text-xs text-[#B5546A] {{ $sisaDetik > 0 ? 'hidden' : '' }}">
        Kode OTP sudah kedaluwarsa.
        <a href="{{ route('password.request') }}" class="font-semibold text-[#8B0A1F] hover:underline">
            Minta kode baru
        </a>
    </p>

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

        const timerEl = document.getElementById('timer');
        const timerInfo = document.getElementById('timerInfo');
        const expiredInfo = document.getElementById('expiredInfo');
        const sisaAwal = {{ $sisaDetik }};
        const endTime = Date.now() + sisaAwal * 1000;

        function updateTimer() {
            const sisa = Math.max(0, Math.ceil((endTime - Date.now()) / 1000));
            if (sisa <= 0) {
                timerInfo.classList.add('hidden');
                expiredInfo.classList.remove('hidden');
                return false;
            }
            const m = String(Math.floor(sisa / 60)).padStart(2, '0');
            const s = String(sisa % 60).padStart(2, '0');
            timerEl.textContent = m + ':' + s;
            return true;
        }

        if (updateTimer()) {
            const interval = setInterval(() => {
                if (!updateTimer()) clearInterval(interval);
            }, 1000);
        }
    </script>
@endsection