<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    /**
     * Menampilkan halaman daftar Tiket Saya
     */
    public function index()
    {
        // 1. Ambil data user dari session (login)
        $userSession = session('user');
        
        if (!$userSession) {
            return redirect()->route('login');
        }

        Event::syncExpiredEvents();

        // 2. Cari user di database
        $user = User::where('email', $userSession['email'])->first();

        // 3. Ambil data pendaftaran
        $tickets = collect();
        if ($user) {
            $tickets = Registration::with(['event'])
                ->where('user_id', $user->id)
                ->orderBy('id', 'desc')
                ->get();
        }

        // 4. Pisahkan tiket: selama event belum berakhir (dan tidak dibatalkan), tetap di Akan Datang
        $tiketAkanDatang = $tickets->filter(function ($ticket) {
            return in_array($ticket->status, ['terdaftar', 'waitinglist', 'hadir'], true)
                && $ticket->event
                && !$ticket->event->isEnded();
        })->values();

        $tiketRiwayat = $tickets->filter(function ($ticket) {
            return in_array($ticket->status, ['batal', 'dibatalkan'], true)
                || !$ticket->event
                || $ticket->event->isEnded();
        })->values();

        // 5. Kirim ke view
        return view('pages.tiket-saya', compact('tiketAkanDatang', 'tiketRiwayat', 'userSession'));
    }

    /**
     * Menampilkan halaman Detail Tiket berdasarkan kode registrasi
     */
    public function show($kode)
    {
        // 1. Cari data pendaftaran berdasarkan kode registrasi
        $tiket = Registration::with(['event', 'event.categories'])
            ->where('registration_code', $kode)
            ->first();

        // 2. Kalau tiket tidak ada di database, tampilkan error 404
        if (!$tiket) {
            abort(404, 'Tiket tidak ditemukan');
        }

        // 3. Ambil data pemegang tiket (User)
        $user = User::find($tiket->user_id);

        // 4. Lempar data ke halaman desain temanmu
        return view('pages.detail-tiket', compact('tiket', 'user'));
    }
}