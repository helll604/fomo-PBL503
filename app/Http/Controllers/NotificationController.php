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

        // Ambil notifikasi website milik user, urutkan dari yang terbaru
        $notifications = Notification::with(['registration.event'])
            ->where('user_id', $user->id)
            ->where('channel', 'app')
            ->orderBy('id', 'desc')
            ->get();

        return view('pages.notifikasi', compact('notifications', 'filter'));
    }

    public function tandaiSemua(Request $request)
    {
        Notification::where('user_id', Auth::id())
            ->where('channel', 'app')
            ->where('status', 'queued')
            ->update(['status' => 'sent']);

        return redirect()->route('notifikasi', ['filter' => $request->input('filter', 'semua')]);
    }
}