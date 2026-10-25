<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\OrganizerRegisterController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminEventController;
use App\Http\Controllers\RegistrationController;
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


// HALAMAN JELAJAH
Route::get('/jelajah', [EventController::class, 'index'])
    ->name('jelajah');

// Pendaftaran Event (Konfirmasi & Proses)
Route::get('/event/{slug}/daftar', [EventController::class, 'konfirmasiDaftar'])->name('event.daftar');
Route::post('/event/{slug}/daftar', [EventController::class, 'prosesDaftar'])->name('event.daftar.proses');

// Halaman Pembayaran (Dummy)
Route::view('/pembayaran', 'pages.pembayaran')->name('pembayaran');

// Tiket Saya
Route::get('/tiket-saya', [RegistrationController::class, 'index'])->name('tiket.saya');

// Halaman Detail Tiket
Route::get('/tiket-saya/{kode}', [RegistrationController::class, 'show'])->name('tiket.detail');

// LOGOUT
Route::post('/logout', function (Request $request) {
    $request->session()->forget(['user', 'pendaftaran']);
    $request->session()->regenerateToken();

    return redirect()->route('home');
})->name('logout');

// HALAMAN KONFIRMASI
Route::get('/event/{slug}/daftar', function (string $slug) {
    if (session('user.role') !== 'peserta') {
        return redirect()->route('login');
    }

    return view('pages.konfirmasi', ['slug' => $slug]);
})->name('event.daftar');


// PROSES PENDAFTARAN EVENT
Route::post('/event/{slug}/daftar', function (Request $request, string $slug) {
    if (session('user.role') !== 'peserta') {
        return redirect()->route('login');
    }

    // DUMMY: tambah ?simulasi=gagal di URL konfirmasi untuk menguji halaman gagal
    if ($request->input('simulasi') === 'gagal') {
        return redirect()->route('event.gagal', ['slug' => $slug]);
    }

    if (! session("pendaftaran.$slug")) {
        session()->put("pendaftaran.$slug", strtoupper(Str::random(6)));
    }

    return redirect()->route('event.berhasil', ['slug' => $slug]);
})->name('event.daftar.proses');

// HALAMAN PENDAFTARAN BERHASIL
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
    if (session('user.role') !== 'peserta') {
        return redirect()->route('login');
    }

    return view('pages.detail-tiket');
})->name('tiket.detail');

// HALAMAN PENDAFTARAN GAGAL
Route::get('/event/{slug}/gagal', function (string $slug) {
    if (session('user.role') !== 'peserta') {
        return redirect()->route('login');
    }

    return view('pages.gagal', ['slug' => $slug]);
})->name('event.gagal');

// LOGOUT
Route::post('/logout', function (Request $request) {
    \Illuminate\Support\Facades\Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('home');
})->name('logout');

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
});