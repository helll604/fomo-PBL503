<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.favicon')
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verifikasi OTP - FOMO</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
        }
        .fomo-back-btn:hover,
        .fomo-back-btn:focus-visible,
        .fomo-back-btn:active,
        .fomo-back-btn.is-pressed {
            background-color: #75000F !important;
            border-color: #75000F !important;
            color: #FFFFFF !important;
        }
        .fomo-back-btn:hover svg,
        .fomo-back-btn:focus-visible svg,
        .fomo-back-btn:active svg,
        .fomo-back-btn.is-pressed svg {
            stroke: #FFFFFF !important;
        }
    </style>
</head>
<body class="relative flex min-h-screen items-center justify-center overflow-x-hidden overflow-y-auto bg-[#FFF5F5] px-6 py-10 font-['Plus_Jakarta_Sans'] antialiased"
      style="background-image: radial-gradient(rgba(139, 10, 31, 0.085) 1.5px, transparent 1.5px); background-size: 22px 22px;">
    <div class="pointer-events-none fixed -left-20 -top-16 h-96 w-96 rounded-full bg-[#FFD6DF]/50 blur-2xl"></div>
    <div class="pointer-events-none fixed -bottom-16 -right-20 h-[420px] w-[420px] rounded-full bg-[#FFD6DF]/50 blur-2xl"></div>
    <div class="relative z-10 w-full max-w-[400px]">

        @php
            $role = session('registration_data.role', 'peserta');
        @endphp
        <a href="{{ $role === 'penyelenggara' ? route('register.organizer') : route('register.form') }}"
           class="fomo-back-btn mb-4 inline-flex w-fit items-center gap-1.5 rounded-full border border-[#F5C6D0] bg-white px-3.5 py-1.5 text-xs font-medium text-[#8B0A1F] shadow-sm transition">
            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>
            Kembali ke halaman Daftar
        </a>
        <div class="rounded-3xl border border-white/80 bg-white p-5 sm:p-8 shadow-[0_20px_60px_rgba(139,10,31,0.12)]">
            <h1 class="text-2xl font-bold text-[#8B0A1F]">Masukkan kode OTP</h1>
            <p class="mt-1.5 text-sm leading-relaxed text-[#B5546A]">
                Kode 6 digit sudah dikirim ke
                <span class="font-semibold text-[#3B0A12]">{{ $email ?? 'nama@email.com' }}</span>.
                Masukkan kode untuk memverifikasi akunmu.
            </p>
            @if (session('success'))
                <div class="mt-4 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-xs font-medium text-green-700">
                    {{ session('success') }}
                </div>
            @endif
            <form action="{{ route('register.otp.verify') }}" method="POST" class="mt-6">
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

                @if ($errors->any())
                    <div class="mt-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs font-medium text-red-700">
                        {{ $errors->first() }}
                    </div>
                @endif

                <button
                    type="submit"
                    class="mt-5 w-full rounded-xl bg-gradient-to-r from-[#8B0A1F] to-[#6B0716] py-3 text-sm font-semibold text-white shadow-lg shadow-[#8B0A1F]/30 transition hover:opacity-90">
                    Verifikasi Akun
                </button>
            </form>

            <p id="timerInfo" class="mt-5 text-center text-xs text-[#B5546A]">
                Belum dapat kode? Kirim ulang dalam <span id="timer" class="font-bold text-[#3B0A12]">01:00</span>
            </p>
            <form id="resendForm" action="{{ route('register.otp.resend') }}" method="POST" class="hidden mt-5">
                @csrf
                <button type="submit" class="w-full text-center text-xs font-semibold text-[#8B0A1F] hover:underline">
                    Kirim ulang kode
                </button>
            </form>
        </div>
    </div>
    <script>
        const boxes = document.querySelectorAll('#otpBoxes input');
        boxes[0].focus();
        const otpForm = document.querySelector('#otpBoxes').closest('form');
        otpForm.addEventListener('submit', function (e) {
            const otp = Array.from(boxes)
                .map(box => box.value)
                .join('');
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

        const timer = document.getElementById('timer');
        const info = document.getElementById('timerInfo');
        const resendForm = document.getElementById('resendForm');
        let sisa = 60;

        function tampil() {
            const m = String(Math.floor(sisa / 60)).padStart(2, '0');
            const s = String(sisa % 60).padStart(2, '0');
            timer.textContent = m + ':' + s;
        }

        function mulai() {
            sisa = 60;
            tampil();
            info.classList.remove('hidden');
            resendForm.classList.add('hidden');
            const t = setInterval(() => {
                sisa--;
                tampil();
                if (sisa <= 0) {
                    clearInterval(t);
                    info.classList.add('hidden');
                    resendForm.classList.remove('hidden');
                }
            }, 1000);
        }
        mulai();
    </script>
</body>
</html>