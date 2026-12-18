<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.favicon')
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pembayaran - FOMO</title>
    <!-- Script Midtrans Snap (Wajib Ada) -->
    @if(!empty($clientKey))
        <script type="text/javascript"
                src="{{ $snapUrl ?? 'https://app.sandbox.midtrans.com/snap/snap.js' }}"
                data-client-key="{{ $clientKey }}"></script>
    @endif
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-[#FFE9EB] font-['Plus_Jakarta_Sans'] text-[#4A0510] antialiased">

    <header class="bg-[#FFF0F1]">
        @include('partials.navbar-peserta')
    </header>

    <main class="flex-1 flex items-center justify-center px-4 pb-10 pt-24 lg:pt-28">
        <div class="w-full max-w-[460px] rounded-3xl bg-white p-6 shadow-xl">
            
            <div class="text-center">
                <h1 class="text-xl font-extrabold text-[#75000F]">Selesaikan Pembayaran</h1>
                <p class="mt-1 text-xs text-[#9B2C4A]">Klik tombol di bawah untuk membayar via Midtrans.</p>
            </div>

            {{-- Ringkasan Event --}}
            <div class="mt-5 rounded-2xl bg-[#FFF0F1] p-4 text-sm">
                <p class="font-bold text-[#4A0510]">{{ $event->title }}</p>
                <div class="mt-2 flex justify-between text-xs text-[#9B2C4A]">
                    <span>Harga Tiket</span>
                    <span>Rp {{ number_format($event->price, 0, ',', '.') }}</span>
                </div>
                <div class="mt-1 flex justify-between text-xs text-[#9B2C4A]">
                    <span>Biaya Layanan</span>
                    <span>Rp {{ number_format($biayaLayanan, 0, ',', '.') }}</span>
                </div>
                <div class="mt-3 flex justify-between border-t border-[#FBD5DD] pt-3 font-bold text-[#75000F]">
                    <span>Total</span>
                    <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>
            </div>

            {{-- Status / Error Inline --}}
            @if(!empty($paymentError))
                <div class="mt-4 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-medium text-rose-700">
                    {{ $paymentError }}
                </div>
            @endif
            <div id="payment-feedback" class="mt-4 hidden rounded-2xl px-4 py-3 text-xs font-medium"></div>

            {{-- Tombol Bayar (Memicu Pop-up Midtrans) --}}
            @if(!empty($snapToken))
                <button id="pay-button" type="button" class="mt-6 w-full rounded-full bg-[#75000F] py-3.5 text-sm font-bold text-white transition hover:bg-[#5E000C] disabled:cursor-not-allowed disabled:opacity-60">
                    Bayar Sekarang
                </button>
            @else
                <a href="{{ route('pembayaran', ['slug' => $slug]) }}" class="mt-6 block w-full rounded-full bg-[#75000F] py-3.5 text-center text-sm font-bold text-white transition hover:bg-[#5E000C]">
                    Coba Lagi
                </a>
                <a href="{{ route('event.detail', ['slug' => $slug]) }}" class="mt-2.5 block w-full rounded-full border border-[#FBD5DD] py-3 text-center text-xs font-bold text-[#75000F] transition hover:bg-[#FFF0F1]">
                    Kembali ke Detail Event
                </a>
            @endif

            <p class="mt-4 text-center text-[10px] text-[#9B2C4A]">
                Pembayaran diproses secara aman oleh Midtrans.
            </p>
        </div>
    </main>

    @include('partials.footer-tamu')

    <script type="text/javascript">
    (function () {
        const payButton = document.getElementById('pay-button');
        const feedbackEl = document.getElementById('payment-feedback');
        const snapToken = @json($snapToken ?? '');

        if (!payButton) return;

        const defaultLabel = payButton.textContent.trim();

        function showFeedback(message, isError) {
            if (!feedbackEl) return;
            feedbackEl.textContent = message;
            feedbackEl.className = 'mt-4 rounded-2xl px-4 py-3 text-xs font-medium ' + (
                isError
                    ? 'border border-rose-200 bg-rose-50 text-rose-700'
                    : 'border border-amber-200 bg-amber-50 text-amber-800'
            );
        }

        function resetButton() {
            payButton.disabled = false;
            payButton.textContent = defaultLabel;
        }

        async function syncPaymentResult(result, fallbackStatus) {
            const response = await fetch(@json(route('pembayaran.selesai', ['slug' => $slug])), {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "X-CSRF-TOKEN": @json(csrf_token())
                },
                body: JSON.stringify({
                    order_id: result?.order_id || @json($orderId),
                    transaction_status: result?.transaction_status || fallbackStatus,
                    payment_type: result?.payment_type || 'midtrans',
                    fraud_status: result?.fraud_status || 'accept'
                })
            });

            const data = await response.json().catch(() => ({}));
            if (!response.ok) {
                throw new Error(data.message || 'Gagal menyimpan status pembayaran.');
            }
            return data;
        }

        payButton.addEventListener('click', function () {
            if (!snapToken || typeof window.snap === 'undefined' || typeof window.snap.pay !== 'function') {
                showFeedback('Popup Midtrans gagal dimuat. Pastikan koneksi lancar dan nonaktifkan pemblokir skrip, lalu muat ulang halaman.', true);
                return;
            }

            payButton.disabled = true;
            payButton.textContent = 'Membuka pembayaran...';

            window.snap.pay(snapToken, {
                onSuccess: async function (result) {
                    payButton.textContent = 'Menyimpan tiket...';
                    try {
                        const data = await syncPaymentResult(result, 'settlement');
                        window.location.href = data.redirect || @json(route('tiket.saya'));
                    } catch (err) {
                        showFeedback(err.message || 'Pembayaran sukses, tetapi gagal menyimpan tiket. Hubungi admin.', true);
                        resetButton();
                    }
                },
                onPending: async function (result) {
                    try {
                        await syncPaymentResult(result, 'pending');
                    } catch (_) {}
                    showFeedback('Pembayaran menunggu penyelesaian. Selesaikan pembayaran sesuai instruksi Midtrans.', false);
                    resetButton();
                },
                onError: function () {
                    showFeedback('Pembayaran gagal diproses. Silakan coba kembali.', true);
                    resetButton();
                },
                onClose: function () {
                    resetButton();
                }
            });
        });
    })();
    </script>
</body>
</html>