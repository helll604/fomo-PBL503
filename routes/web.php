<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\OrganizerRegisterController;
use App\Http\Controllers\AdminDashboardController;
<<<<<<< Updated upstream
use App\Http\Controllers\AdmineventController;
use App\Http\Controllers\AdminParticipantController;
use App\Http\Controllers\RegistrationController;

// Landing Page & Jelajah
Route::get('/', function () {
    if (Auth::check() && Auth::user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    return app()->call([app(EventController::class), 'home']);
})->name('home');
=======
>>>>>>> Stashed changes

Route::get('/jelajah', [EventController::class, 'index'])->name('jelajah');
Route::get('/jelajah/{slug}', [EventController::class, 'show'])->name('event.detail');

// Autentikasi
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');

Route::view('/register', 'auth.role')->name('register.role');

Route::get('/register/form', function (Request $request) {
    $role = $request->query('role', 'peserta');
<<<<<<< Updated upstream
    if ($role === 'penyelenggara') {
        return redirect()->route('register.organizer');
    }
    return view('auth.register'); 
=======

    if ($role === 'penyelenggara') {
        return redirect()->route('register.organizer');
    }

    return view('auth.register');
>>>>>>> Stashed changes
})->name('register.form');

Route::view('/register/success', 'auth.register-success')->name('register.success');
Route::post('/register/peserta', [AuthController::class, 'register'])->name('register.process');

Route::get('/register/penyelenggara', [OrganizerRegisterController::class, 'showForm'])->name('register.organizer');
Route::post('/register/penyelenggara', [OrganizerRegisterController::class, 'register'])->name('register.organizer.submit');

Route::get('/register/google', [AuthController::class, 'redirectToGoogle'])->name('register.google');
Route::get('/register/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('register.google.callback');

Route::get('/register/otp', [AuthController::class, 'showOtp'])->name('register.otp');
Route::post('/register/otp/verify', [AuthController::class, 'verifyOtp'])->name('register.otp.verify');
Route::post('/register/otp/resend', [AuthController::class, 'resendOtp'])->name('register.otp.resend');

<<<<<<< Updated upstream
// Pendaftaran Event & Tiket
Route::get('/event/{slug}/daftar', [EventController::class, 'konfirmasiDaftar'])->name('event.daftar');
Route::post('/event/{slug}/daftar', [EventController::class, 'prosesDaftar'])->name('event.daftar.proses');

// Halaman Pendaftaran Berhasil/Gagal
Route::get('/event/{slug}/berhasil', function (string $slug) {
    if (session('user.role') !== 'peserta') return redirect()->route('login');
    $kode = session("pendaftaran.$slug");
    if (!$kode) return redirect()->route('event.daftar', ['slug' => $slug]);
    return view('pages.berhasil', ['slug' => $slug, 'kode' => $kode]);
})->name('event.berhasil');

Route::get('/event/{slug}/gagal', function (string $slug) {
    if (session('user.role') !== 'peserta') return redirect()->route('login');
    return view('pages.gagal', ['slug' => $slug]);
})->name('event.gagal');

// Pembayaran Midtrans
Route::get('/pembayaran/{slug}', [EventController::class, 'halamanPembayaran'])->name('pembayaran');
Route::post('/pembayaran/selesai/{slug}', [EventController::class, 'simpanPendaftaranMidtrans'])->name('pembayaran.selesai');

// Tiket Saya
Route::get('/tiket-saya', [RegistrationController::class, 'index'])->name('tiket.saya');
Route::get('/tiket-saya/{kode}', [RegistrationController::class, 'show'])->name('tiket.detail');

// Logout & Admin
Route::post('/logout', function (Request $request) {
    \Illuminate\Support\Facades\Auth::logout();
=======
// LOGOUT (pakai Auth)
Route::post('/logout', function (Request $request) {
    Auth::logout();
>>>>>>> Stashed changes
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('home');
})->name('logout');

<<<<<<< Updated upstream
// ADMIN
Route::middleware('auth')->group(function () {
    // Dashboard admin
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    // BARU: halaman Tinjau Berkas
    Route::get('/admin/penyelenggara/{id}/berkas', [AdminDashboardController::class, 'review'])->whereNumber('id')->name('admin.organizers.review');
    Route::post('/admin/penyelenggara/{id}/setujui', [AdminDashboardController::class, 'approve'])->name('admin.organizers.approve');
    Route::post('/admin/penyelenggara/{id}/tolak',   [AdminDashboardController::class, 'reject'])->name('admin.organizers.reject');
 
    // Manajemen kegiatan
    Route::get('/admin/kegiatan', [AdminEventController::class, 'index'])->name('admin.events');
    Route::get('/admin/kegiatan/ekspor', [AdminEventController::class, 'export'])->name('admin.events.export');
 
    // BARU: detail kegiatan + blokir/aktifkan penyelenggara
    Route::get('/admin/kegiatan/{id}', [AdminEventController::class, 'show'])->whereNumber('id')->name('admin.events.show');
    Route::post('/admin/penyelenggara/{id}/status', [AdminEventController::class, 'updateHostStatus'])->whereNumber('id')->name('admin.hosts.status');

    // Halaman kelola peserta //
    Route::get('/admin/peserta', [AdminParticipantController::class, 'index'])->name('admin.participants');
    Route::post('/admin/peserta/{id}/blokir', [AdminParticipantController::class, 'block'])->whereNumber('id')->name('admin.participants.block');
    Route::post('/admin/peserta/{id}/buka-blokir', [AdminParticipantController::class, 'unblock'])->whereNumber('id')->name('admin.participants.unblock');
});
=======
// Halaman Pembayaran (Dummy)
Route::view('/pembayaran', 'pembayaran')->name('pembayaran');

// ==========================================
// HALAMAN PESERTA (wajib login)
// ==========================================
Route::middleware('auth')->group(function () {

    // Pendaftaran event (konfirmasi & proses) — controller temanmu
    Route::get('/event/{slug}/daftar', [EventController::class, 'konfirmasiDaftar'])->name('event.daftar');
    Route::post('/event/{slug}/daftar', [EventController::class, 'prosesDaftar'])->name('event.daftar.proses');

    // Pendaftaran berhasil & gagal
    Route::get('/event/{slug}/berhasil', function (string $slug) {
        $kode = session("pendaftaran.$slug");

        if (! $kode) {
            return redirect()->route('event.daftar', ['slug' => $slug]);
        }

        return view('pages.berhasil', ['slug' => $slug, 'kode' => $kode]);
    })->name('event.berhasil');

    Route::get('/event/{slug}/gagal', function (string $slug) {
        return view('pages.gagal', ['slug' => $slug]);
    })->name('event.gagal');

    // Tiket
    Route::get('/tiket-saya', fn () => view('pages.tiket-saya'))->name('tiket.saya');
    Route::get('/detail-tiket', fn () => view('pages.detail-tiket'))->name('tiket.detail');

    // Notifikasi
    Route::get('/notifikasi', function (Request $request) {
        $filter = $request->query('filter', 'semua');

        if (! in_array($filter, ['semua', 'tiket', 'pengingat'], true)) {
            $filter = 'semua';
        }

        return view('pages.notifikasi', compact('filter'));
    })->name('notifikasi');

    Route::post('/notifikasi/tandai-semua', function (Request $request) {
        session(['notifikasi_dibaca_semua' => true]);

        return redirect()->route('notifikasi', [
            'filter' => $request->input('filter', 'semua'),
        ]);
    })->name('notifikasi.tandai-semua');

    // Pengaturan akun
    Route::get('/akun', fn () => view('pages.pengaturan-akun'))->name('akun');
    
    // Sementara (dummy): nanti diganti simpan ke database
    Route::post('/akun', function () {
        return redirect()->route('akun')->with('sukses', 'Perubahan berhasil disimpan.');
    })->name('akun.update');
});

// ==========================================
// ADMIN
// ==========================================
Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
Route::post('/admin/penyelenggara/{id}/setujui', [AdminDashboardController::class, 'approve'])->name('admin.organizers.approve');
Route::post('/admin/penyelenggara/{id}/tolak', [AdminDashboardController::class, 'reject'])->name('admin.organizers.reject');
>>>>>>> Stashed changes
