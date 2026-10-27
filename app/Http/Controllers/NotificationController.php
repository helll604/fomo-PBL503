<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $filter = $request->query('filter', 'semua');

        // Ambil notifikasi milik user, urutkan dari yang terbaru
       $query = Notification::where('user_id', $user->id)->orderBy('id', 'desc');

        // Filter berdasarkan tipe (sesuaikan dengan isi kolom 'type' di database)
        if ($filter !== 'semua') {
            $query->where('type', $filter);
        }

        $notifications = $query->get();

        // Tandai semua notifikasi yang belum dibaca menjadi 'read'
        Notification::where('user_id', $user->id)
            ->where('status', 'queued')
            ->update(['status' => 'sent']);

        return view('pages.notifikasi', compact('notifications', 'filter'));
    }
}