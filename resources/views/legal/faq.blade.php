{{-- resources/views/legal/faq.blade.php --}}
@extends('legal.layout')
@section('judul', 'Pertanyaan Umum (FAQ)')

@section('isi')
<p>Berikut jawaban atas pertanyaan yang paling sering diajukan oleh peserta dan penyelenggara di platform FOMO.</p>

<h2>Untuk Peserta</h2>
<ul>
    <li><b>Bagaimana cara daftar acara?</b><br>Pilih acara yang ingin diikuti di halaman Beranda atau Jelajah Event, klik tombol <b>Daftar Sekarang</b>, konfirmasi data pendaftaranmu (dan selesaikan pembayaran jika berbayar), lalu e-tiket akan langsung muncul di menu <b>Tiket Saya</b>.</li>
    <li><b>Kalau kuota penuh, apakah masih bisa ikut?</b><br>Ya, untuk acara dengan kuota penuh kamu tetap dapat mendaftar ke <b>Waiting List</b> dari halaman detail acara.</li>
    <li><b>Kalau acara dibatalkan oleh penyelenggara?</b><br>Jika acara dibatalkan atau mengalami perubahan jadwal/lokasi yang berarti, peserta berhak atas pengembalian dana yang telah dibayarkan sesuai <a href="{{ route('terms') }}">Syarat &amp; Ketentuan</a>.</li>
</ul>

<h2>Akun, Masuk &amp; Kode OTP</h2>
<ul>
    <li><b>Kode OTP tidak masuk ke email?</b><br>Periksa folder <b>Spam / Junk / Promosi</b> di emailmu, pastikan alamat email sudah benar, lalu tunggu beberapa saat dan klik <b>Kirim Ulang Kode OTP</b>.</li>
    <li><b>Bisakah masuk menggunakan akun Google?</b><br>Ya, kamu bisa mendaftar atau masuk lebih cepat dengan tombol <b>Masuk dengan Google</b> di halaman masuk/daftar peserta.</li>
</ul>

<h2>Untuk Penyelenggara</h2>
<ul>
    <li><b>Mengapa akun penyelenggara perlu diverifikasi terlebih dahulu?</b><br>Tim admin memverifikasi identitas organisasi, penanggung jawab, dan rekening penampung dana demi keamanan peserta serta kelancaran pencairan pendapatan penjualan tiket.</li>
    <li><b>Bagaimana cara membuat acara dan mengelola kehadiran peserta?</b><br>Setelah akun terverifikasi, buka menu <b>Kegiatan Saya</b> &rarr; <b>Buat Kegiatan</b> untuk mempublikasikan acara, lalu gunakan menu <b>Kelola Peserta</b> untuk memantau pendaftar dan melakukan check-in di lokasi acara.</li>
</ul>

<h2>Butuh Bantuan Langsung?</h2>
<p>
    Tim FOMO siap membantu melalui
    <a href="https://wa.me/6285181502352" target="_blank" rel="noopener noreferrer">WhatsApp Resmi (085181502352)</a>
    atau email <a href="mailto:fomobatam@gmail.com">fomobatam@gmail.com</a>.
</p>
@endsection
