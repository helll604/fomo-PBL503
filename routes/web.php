<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\OrganizerRegisterController; 

// LANDING PAGE
Route::get('/', [EventController::class, 'home'])->name('home');

// LOGIN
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

// HALAMAN SUKSES DAFTAR PENYELENGGARA
Route::view('/register/success', 'auth.register-success')->name('register.success');

// Proses Daftar Peserta 
Route::post('/register/peserta', [AuthController::class, 'register'])->name('register.process');

// Form & Proses Daftar Penyelenggara 
Route::get('/register/penyelenggara', [OrganizerRegisterController::class, 'showForm'])->name('register.organizer');
Route::post('/register/penyelenggara', [OrganizerRegisterController::class, 'register'])->name('register.organizer.submit');

// REGISTER GOOGLE
Route::get('/register/google', [AuthController::class, 'redirectToGoogle'])->name('register.google');
Route::get('/register/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('register.google.callback');

// OTP
Route::get('/register/otp', [AuthController::class, 'showOtp'])->name('register.otp');
Route::post('/register/otp/verify', [AuthController::class, 'verifyOtp'])->name('register.otp.verify');
Route::post('/register/otp/resend', [AuthController::class, 'resendOtp'])->name('register.otp.resend');

// JELAJAH
Route::get('/jelajah', [EventController::class, 'index'])->name('jelajah');

// DETAIL EVENT
Route::get('/jelajah/{slug}', [EventController::class, 'show'])->name('event.detail');

// TIKET SAYA
Route::view('/tiket-saya', 'pages.tiket-saya')->name('tiket.saya');

// LOGOUT
Route::post('/logout', function (Request $request) {
    $request->session()->forget('user');
    $request->session()->regenerateToken();
    return redirect()->route('home');
})->name('logout');

// HALAMAN KONFIRMASI PENDAFTARAN EVENT
Route::get('/event/{slug}/daftar', function (string $slug) {
    if (session('user.role') !== 'peserta') {
        return redirect()->route('login');
    }
    return view('pages.konfirmasi', ['slug' => $slug]);
})->name('event.daftar');

// PROSES PENDAFTARAN EVENT
Route::post('/event/{slug}/daftar', function (string $slug) {
    if (session('user.role') !== 'peserta') {
        return redirect()->route('login');
    }
    return redirect()->route('jelajah')->with('sukses', 'Pendaftaran berhasil!');
})->name('event.daftar.proses');