@if (session('sukses'))
    @php
        $fomoPesan = (string) session('sukses');
        $fomoTipe = session('tipe_sukses');
        $fomoPublish = $fomoTipe === 'publish' ||
            (!$fomoTipe && \Illuminate\Support\Str::contains(
                \Illuminate\Support\Str::lower($fomoPesan),
                [
                    'dipublikasikan',
                    'publish',
                    'berhasil dibuat',
                    'berhasil dipublikasi',
                    'berhasil diterbitkan'
                ]
            ));
        $fomoEdit = $fomoTipe === 'edit' ||
            (!$fomoTipe && \Illuminate\Support\Str::contains(
                \Illuminate\Support\Str::lower($fomoPesan),
                [
                    'diperbarui',
                    'diubah',
                    'diedit',
                    'perubahan'
                ]
            ));

        $fomoJudul = $fomoPublish
            ? 'Publikasi Berhasil!'
            : ($fomoEdit ? 'Perubahan Berhasil!' : 'Berhasil!');
    @endphp
    <style>
        #fomoSuccessDialog {
            position: fixed;
            inset: 0;
            margin: auto;
            width: calc(100% - 32px);
            max-width: 420px;
            max-height: calc(100vh - 32px);
            max-height: calc(100dvh - 32px);
            box-sizing: border-box;
            border: 0;
            outline: none;
            border-radius: 26px;
            padding: 36px 28px 28px;
            background: white;
            color: #75000F;
            text-align: center;
            font-family: 'Plus Jakarta Sans', sans-serif;
            box-shadow: 0 24px 80px #2b00072e;
            overflow: auto;
        }
        #fomoSuccessDialog:focus,
        #fomoSuccessDialog:focus-visible {
            outline: none;
        }
        #fomoSuccessDialog[open] {
            animation: fomoSuccessEnter .35s
                cubic-bezier(.22, 1, .36, 1) both;
        }
        #fomoSuccessDialog::backdrop {
            background: rgba(43, 0, 7, .45);
            backdrop-filter: blur(4px);
        }
        #fomoSuccessDialog .fomo-success-icon {
            display: grid;
            place-items: center;
            width: 96px;
            height: 96px;
            margin: 0 auto 22px;
            border-radius: 50%;
            background: #EAF8EF;
            animation: fomoSuccessEnter .5s ease both;
        }
        #fomoSuccessDialog .fomo-success-circle {
            stroke-dasharray: 164;
            stroke-dashoffset: 164;
            animation: fomoSuccessDraw .6s ease .15s forwards;
        }
        #fomoSuccessDialog .fomo-success-check {
            stroke-dasharray: 50;
            stroke-dashoffset: 50;
            animation: fomoSuccessDraw .4s ease .65s forwards;
        }
        #fomoSuccessDialog h2 {
            margin: 0;
            font-size: 22px;
            font-weight: 800;
            line-height: 1.4;
            letter-spacing: -.035em;
        }
        #fomoSuccessDialog p {
            margin: 12px auto 24px;
            color: #79545C;
            font-size: 13px;
            line-height: 1.8;
            overflow-wrap: anywhere;
        }
        #fomoSuccessDialog[open].is-closing {
            animation: fomoSuccessExit .3s ease forwards;
            pointer-events: none;
        }
        #fomoSuccessDialog.is-closing::backdrop {
            animation: fomoBackdropExit .3s ease forwards;
        }
        @keyframes fomoSuccessDraw {
            to {
                stroke-dashoffset: 0;
            }
        }
        @keyframes fomoSuccessEnter {
            from {
                opacity: 0;
                transform: translateY(12px) scale(.95);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
        @keyframes fomoSuccessExit {
            from {
                opacity: 1;
                transform: translateY(0) scale(1);
            }

            to {
                opacity: 0;
                transform: translateY(8px) scale(.95);
            }
        }
        @keyframes fomoBackdropExit {
            from {
                opacity: 1;
            }
            to {
                opacity: 0;
            }
        }
        @media (prefers-reduced-motion: reduce) {
            #fomoSuccessDialog[open],
            #fomoSuccessDialog[open].is-closing,
            #fomoSuccessDialog.is-closing::backdrop,
            #fomoSuccessDialog .fomo-success-icon,
            #fomoSuccessDialog .fomo-success-circle,
            #fomoSuccessDialog .fomo-success-check {
                animation: none;
                stroke-dashoffset: 0;
            }
        }
    </style>

    <dialog id="fomoSuccessDialog"
            aria-labelledby="fomoSuccessTitle"
            aria-describedby="fomoSuccessText">
        <div class="fomo-success-icon" aria-hidden="true">
            <svg width="76"
                 height="76"
                 viewBox="0 0 64 64"
                 fill="none">
                <circle cx="32"
                        cy="32"
                        r="31"
                        fill="#D5F1DF"/>
                <circle class="fomo-success-circle"
                        cx="32"
                        cy="32"
                        r="26"
                        stroke="#26965D"
                        stroke-width="2.5"/>
                <path class="fomo-success-check"
                      d="M19 32 L28 41 L45 23"
                      stroke="#26965D"
                      stroke-width="4"
                      stroke-linecap="round"
                      stroke-linejoin="round"/>

            </svg>

        </div>
        <h2 id="fomoSuccessTitle">
            {{ $fomoJudul }}
        </h2>
        <p id="fomoSuccessText">
            {{ $fomoPesan }}
        </p>
    </dialog>
    <script>
        (() => {
            const dialog = document.getElementById('fomoSuccessDialog');
            if (!dialog || dialog.open) return;
            const previousOverflow = document.body.style.overflow;         
            const durasiPopup = 3000;         
            const durasiAnimasi = window.matchMedia(
                '(prefers-reduced-motion: reduce)'
            ).matches ? 0 : 300;
            let timerPopup;
            let timerTutup;
            function tutupPopup() {
                if (
                    !dialog.open ||
                    dialog.classList.contains('is-closing')
                ) return;
                clearTimeout(timerPopup);
                dialog.classList.add('is-closing');
                timerTutup = setTimeout(() => {
                    dialog.close();
                }, durasiAnimasi);
            }
            dialog.addEventListener('close', () => {
                clearTimeout(timerPopup);
                clearTimeout(timerTutup);
                document.body.style.overflow = previousOverflow;
                dialog.classList.remove('is-closing');
            }, { once: true });
            dialog.addEventListener('cancel', (e) => {
                e.preventDefault();
                tutupPopup();
            });
            dialog.showModal();
            document.body.style.overflow = 'hidden';
            timerPopup = setTimeout(tutupPopup, durasiPopup);
        })();
    </script>
@endif