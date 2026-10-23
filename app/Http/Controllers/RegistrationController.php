<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Models\User;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    public function index()
    {
        // 1. Ambil data user dari session (login)
        $userSession = session('user');
        
        if (!$userSession) {
            return redirect()->route('login');
        }

        // 2. Cari user di database
        $user = User::where('email', $userSession['email'])->first();

        // 3. Ambil data pendaftaran
        $tickets = collect();
        if ($user) {
           $tickets = Registration::with(['event'])
    ->where('user_id', $user->id)
    ->orderBy('id', 'desc') // <--- Ubah menjadi 'id'
    ->get();
        }

        // 4. Pisahkan tiket
        $tiketAkanDatang = $tickets->where('status', 'terdaftar');
        $tiketRiwayat = $tickets->whereIn('status', ['hadir', 'batal']);

        // 5. Kirim ke view
        return view('pages.tiket-saya', compact('tiketAkanDatang', 'tiketRiwayat', 'userSession'));
    }
}