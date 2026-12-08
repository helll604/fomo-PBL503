<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pembayaran - FOMO</title>
    <!-- Script Midtrans Snap (Wajib Ada) -->
    <script type="text/javascript"
            src="https://app.sandbox.midtrans.com/snap/snap.js"
            data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script>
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

            {{-- Tombol Bayar (Memicu Pop-up Midtrans) --}}
            <button id="pay-button" class="mt-6 w-full rounded-full bg-[#75000F] py-3.5 text-sm font-bold text-white transition hover:bg-[#5E000C]">
                Bayar Sekarang
            </button>

            <p class="mt-4 text-center text-[10px] text-[#9B2C4A]">
                Pembayaran diproses secara aman oleh Midtrans.
            </p>
        </div>
    </main>

    @include('partials.footer-tamu')

    <script type="text/javascript">
    document.getElementById('pay-button').onclick = function () {
        snap.pay('{{ $snapToken }}', {
            onSuccess: function(result){
                // 1. Kirim data ke server untuk disimpan ke database
                fetch("{{ route('pembayaran.selesai', ['slug' => $slug]) }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({ order_id: "{{ $orderId }}" })
                }).then(response => {
                    // 2. Setelah data tersimpan, arahkan ke halaman Tiket Saya
                    window.location.href = "{{ route('tiket.saya') }}";
                }).catch(error => {
                    alert("Pembayaran sukses, tapi gagal menyimpan data. Hubungi admin.");
                });
            },
            onPending: function(result){
                alert("Menunggu pembayaran kamu!"); 
            },
            onError: function(result){
                alert("Pembayaran gagal!"); 
            }
        });
    };
</script>
</body>
</html>