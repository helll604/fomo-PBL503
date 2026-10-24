<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\OrganizerRegisterController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminEventController;
use Illuminate\Support\Str;

// ==========================================
// LANDING PAGE & JELAJAH
// ==========================================
Route::get('/', function () {
    if (auth()->check() && auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard'); }
    return app()->call([app(EventController::class), 'home']);
})->name('home');
Route::get('/jelajah', [EventController::class, 'index'])->name('jelajah');
Route::get('/jelajah/{slug}', [EventController::class, 'show'])->name('event.detail');

// ==========================================
// AUTENTIKASI (LOGIN & REGISTER)
// ==========================================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');

// Halaman Pilih Peran
Route::view('/register', 'auth.role')->name('register.role');

// Router untuk menampilkan form pendaftaran berdasarkan peran
Route::get('/register/form', function (Request $request) {
    $role = $request->query('role', 'peserta');
    
    if ($role === 'penyelenggara') {
        return redirect()->route('register.organizer');
    }
    
    return view('auth.register'); 
})->name('register.form');

// Halaman Sukses Daftar Penyelenggara
Route::view('/register/success', 'auth.register-success')->name('register.success');

// Proses Daftar Peserta
Route::post('/register/peserta', [AuthController::class, 'register'])->name('register.process');

// Form & Proses Daftar Penyelenggara
Route::get('/register/penyelenggara', [OrganizerRegisterController::class, 'showForm'])->name('register.organizer');
Route::post('/register/penyelenggara', [OrganizerRegisterController::class, 'register'])->name('register.organizer.submit');

// Register via Google
Route::get('/register/google', [AuthController::class, 'redirectToGoogle'])->name('register.google');
Route::get('/register/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('register.google.callback');

// OTP
Route::get('/register/otp', [AuthController::class, 'showOtp'])->name('register.otp');
Route::post('/register/otp/verify', [AuthController::class, 'verifyOtp'])->name('register.otp.verify');
Route::post('/register/otp/resend', [AuthController::class, 'resendOtp'])->name('register.otp.resend');

// ==========================================
// PENDAFTARAN EVENT & TIKET
// ==========================================

// Pendaftaran Event (Konfirmasi & Proses)
Route::get('/event/{slug}/daftar', [EventController::class, 'konfirmasiDaftar'])->name('event.daftar');
Route::post('/event/{slug}/daftar', [EventController::class, 'prosesDaftar'])->name('event.daftar.proses');

// Halaman Pembayaran (Dummy)
Route::view('/pembayaran', 'pages.pembayaran')->name('pembayaran');

// Tiket Saya
Route::get('/tiket-saya', function () {
    if (session('user.role') !== 'peserta') {
        return redirect()->route('login');
    }
    return view('pages.tiket-saya');
})->name('tiket.saya');

// Halaman Pendaftaran Berhasil
Route::get('/event/{slug}/berhasil', function (string $slug) {
    if (session('user.role') !== 'peserta') {
        return redirect()->route('login');
    }
    $kode = session("pendaftaran.$slug");
    if (!$kode) {
        return redirect()->route('event.daftar', ['slug' => $slug]);
    }
    return view('pages.berhasil', ['slug' => $slug, 'kode' => $kode]);
})->name('event.berhasil');

// Detail Tiket
Route::get('/detail-tiket', function () {
    return view('pages.detail-tiket');
})->name('tiket.detail');

// LOGOUT
Route::post('/logout', function (Request $request) {
    \Illuminate\Support\Facades\Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('home');
})->name('logout');

// Dashboard admin
Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
// untuk tombol Setujui & Tolak
Route::post('/admin/penyelenggara/{id}/setujui', [AdminDashboardController::class, 'approve'])->name('admin.organizers.approve');
Route::post('/admin/penyelenggara/{id}/tolak',   [AdminDashboardController::class, 'reject'])->name('admin.organizers.reject');

//Events admin 
Route::get('/admin/kegiatan', [AdminEventController::class, 'index'])->name('admin.events');
Route::get('/admin/kegiatan/ekspor', [AdminEventController::class, 'export'])->name('admin.events.export');
    Route::get('/admin/kegiatan/{id}', [AdminEventController::class, 'show'])->whereNumber('id')->name('admin.events.show');
    Route::post('/admin/penyelenggara/{id}/status', [AdminEventController::class, 'updateHostStatus'])->whereNumber('id')->name('admin.hosts.status');

 