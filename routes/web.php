<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventController;

Route::view('/', 'landing')->name('home');
Route::view('/login', 'auth.login')->name('login');
Route::view('/register', 'auth.role')->name('register');
Route::view('/register/form', 'auth.register')->name('register.form');
Route::view('/register/otp', 'auth.otp')->name('register.otp');
Route::get('/jelajah', [EventController::class, 'index'])->name('jelajah');
Route::get('/jelajah/{slug}', fn (string $slug) => view('detail', ['slug' => $slug]))->name('event.detail');