<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventController;
use Illuminate\Support\Str;

// HALAMAN LOGIN
Route::view('/login', 'auth.login')->name('login');

// PROSES LOGIN DUMMY
Route::post('/login', function (Request $request) {
    $akun = [
        'peserta@fomo.test' => [
            'password' => 'peserta123',
            'nama' => 'Peserta Dummy',
            'role' => 'peserta',
        ],
        'host@fomo.test' => [
            'password' => 'host123',
            'nama' => 'Host Dummy',
            'role' => 'penyelenggara',
        ],
    ];

    $email = strtolower($request->input('email', ''));
    $password = $request->input('password', '');

    if (
        !isset($akun[$email]) ||
        $akun[$email]['password'] !== $password
    ) {
        return back()
            ->withInput($request->only('email'))
            ->with('error', 'Email atau password salah.');
    }

    $user = $akun[$email];

    $request->session()->regenerate();

    $request->session()->put('user', [
        'email' => $email,
        'nama' => $user['nama'],
        'role' => $user['role'],
    ]);

    return redirect()->route('home');
})->name('login.process');

// HALAMAN LANDING FE
Route::view('/', 'pages.landing')->name('home');

// HALAMAN REGISTER
Route::view('/register', 'auth.role')->name('register');
Route::view('/register/form', 'auth.register')->name('register.form');
Route::view('/register/otp', 'auth.otp')->name('register.otp');

// HALAMAN JELAJAH
// Tetap menggunakan controller backend temanmu.
Route::get('/jelajah', [EventController::class, 'index'])
    ->name('jelajah');

// DETAIL EVENT FE
Route::get('/jelajah/{slug}', function (string $slug) {
    return view('pages.detail', ['slug' => $slug]);
})->name('event.detail');

// TIKET SAYA
Route::get('/tiket-saya', function () {
    if (session('user.role') !== 'peserta') {
        return redirect()->route('login');
    }

    return view('pages.tiket-saya');
})->name('tiket.saya');

// LOGOUT
Route::post('/logout', function (Request $request) {
    $request->session()->forget('user');
    $request->session()->regenerateToken();

    return redirect()->route('home');
})->name('logout');

// PENDAFTARAN EVENT - HALAMAN KONFIRMASI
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

    // Sementara (dummy): buat kode registrasi, simpan di session.
    // Penyimpanan ke database dapat ditambahkan kemudian.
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

    // Belum pernah daftar → balik ke halaman konfirmasi
    if (! $kode) {
        return redirect()->route('event.daftar', ['slug' => $slug]);
    }

    return view('pages.berhasil', ['slug' => $slug, 'kode' => $kode]);
})->name('event.berhasil');

//DETAIL TIKET
Route::get('/detail-tiket', function () {
    return view('pages.detail-tiket');
})->name('tiket.detail');