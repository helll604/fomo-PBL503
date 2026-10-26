<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class EventController extends Controller
{
    public function home()
    {
        $events = Event::with('categories')
            ->where('status', 'published')
            ->orderBy('start_at', 'asc')
            ->limit(3)
            ->get();

        return view('pages.landing', compact('events')); 
    }

    public function index(Request $request)
    {
        $query = Event::with('categories');

        // Filter keyword
        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")
                  ->orWhere('description', 'like', "%{$keyword}%");
            });
        }

        // Filter lokasi
        if ($request->filled('lokasi')) {
            $query->where('location_detail', 'like', '%' . $request->lokasi . '%');
        }

        // Filter tanggal
        if ($request->filled('tanggal')) {
            $query->whereDate('start_at', $request->tanggal);
        }

        // Filter TIKET 
        if ($request->filled('tiket')) {
            $query->where('ticket_type', $request->tiket);
        }

        // Filter KATEGORI
        if ($request->filled('kategori')) {
            $query->whereHas('categories', function ($q) use ($request) {
                $q->where('slug', $request->kategori);
            });
        }

        // Hasil filter
        $events = $query->orderBy('start_at', 'asc')->get();
        $categories = Category::orderBy('id')->get();
        
        // Rekomendasi event
        $rekomendasi = Event::with('categories')
            ->where('status', 'published')
            ->inRandomOrder()
            ->limit(3)
            ->get();

        return view('pages.jelajah', compact('events', 'categories', 'rekomendasi'));
    } 

    // 1. Fungsi untuk halaman Detail Event
    public function show(string $slug)
    {
        // Cari langsung ke database berdasarkan kolom 'share_slug'
        $event = Event::with('categories')->where('share_slug', $slug)->firstOrFail();

        $terdaftar = Registration::where('event_id', $event->id)->count();
        $kuota = $event->quota ?? 50; 
        $sisa_slot = max(0, $kuota - $terdaftar);
        $persentase = $kuota > 0 ? round(($terdaftar / $kuota) * 100) : 0;

        $sudahDaftar = false;
        if (\Illuminate\Support\Facades\Auth::check()) {
            $sudahDaftar = Registration::where('event_id', $event->id)
                            ->where('user_id', \Illuminate\Support\Facades\Auth::id())
                            ->exists();
        }

        return view('pages.detail', compact('event', 'terdaftar', 'kuota', 'sisa_slot', 'persentase', 'slug', 'sudahDaftar'));
    }

    // 2. Fungsi untuk Halaman Konfirmasi Pendaftaran
    public function konfirmasiDaftar($slug)
    {
        if (session('user.role') !== 'peserta') {
            return redirect()->route('login');
        }

        // Cari langsung ke database berdasarkan kolom 'slug'
        $event = Event::with('categories')->where('share_slug', $slug)->firstOrFail();

        return view('pages.konfirmasi', compact('event', 'slug'));
    }

        // 3. Fungsi untuk Memproses Pendaftaran (Gratis / Berbayar)
        public function prosesDaftar(Request $request, $slug)
    {
        if (!Auth::check() || Auth::user()->role !== 'peserta') {
            return redirect()->route('login')->with('error', 'Silakan login sebagai peserta terlebih dahulu.');
        }

        // UBAH DI SINI: Jangan pakai Str::slug manual, langsung query share_slug
        $event = Event::where('share_slug', $slug)->firstOrFail();

        $user = Auth::user();

        $sudahDaftar = Registration::where('event_id', $event->id)
                        ->where('user_id', $user->id)
                        ->exists();

        if ($sudahDaftar) {
            return redirect()->route('event.detail', $slug)->with('error', 'Kamu sudah terdaftar di acara ini!');
        }

        if ($event->ticket_type === 'berbayar') {
            return redirect()->route('pembayaran')->with('info', 'Silakan selesaikan pembayaran.');
        }

        Registration::create([
            'event_id' => $event->id,
            'user_id' => $user->id,
            'registration_code' => 'TKT-' . strtoupper(\Illuminate\Support\Str::random(6)),
            'status' => 'terdaftar',
            'registered_at' => now(),
        ]);

        return redirect()->route('tiket.saya')->with('sukses', 'Pendaftaran gratis berhasil!');
    }
}