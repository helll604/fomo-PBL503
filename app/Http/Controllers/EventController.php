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

    // 1. Fungsi untuk halaman Detail Event (Hanya ada SATU fungsi show)
        public function show(string $slug)
    {
        $event = Event::with('categories')->get()->first(function ($e) use ($slug) {
            return Str::slug($e->title) === $slug;
        });

        if (!$event) {
            abort(404, 'Event tidak ditemukan');
        }

        $terdaftar = Registration::where('event_id', $event->id)->count();
        $kuota = $event->quota ?? 50; 
        $sisa_slot = max(0, $kuota - $terdaftar);
        $persentase = $kuota > 0 ? round(($terdaftar / $kuota) * 100) : 0;

        // TAMBAHKAN INI: Cek apakah user yang login sudah daftar di event ini
        $sudahDaftar = false;
        if (\Illuminate\Support\Facades\Auth::check()) {
            $sudahDaftar = Registration::where('event_id', $event->id)
                            ->where('user_id', \Illuminate\Support\Facades\Auth::id())
                            ->exists();
        }

        // Kirim variabel $sudahDaftar ke view
        return view('pages.detail', compact('event', 'terdaftar', 'kuota', 'sisa_slot', 'persentase', 'slug', 'sudahDaftar'));
    }

    // 2. Fungsi untuk Halaman Konfirmasi Pendaftaran
    public function konfirmasiDaftar($slug)
    {
        if (session('user.role') !== 'peserta') {
            return redirect()->route('login');
        }

        $event = Event::with('categories')->get()->first(function ($e) use ($slug) {
            return Str::slug($e->title) === $slug;
        });

        if (!$event) {
            abort(404);
        }

        return view('pages.konfirmasi', compact('event', 'slug'));
    }

          // 3. Fungsi untuk Memproses Pendaftaran (Gratis / Berbayar)
    public function prosesDaftar(Request $request, $slug)
    {
        // 1. Cek Login menggunakan Session (sesuai sistem login temanmu)
        $userSession = session('user');
        if (!$userSession || ($userSession['role'] ?? '') !== 'peserta') {
            return redirect()->route('login')->with('error', 'Silakan login sebagai peserta terlebih dahulu.');
        }

        // 2. Cari Event
        $event = Event::get()->first(function ($e) use ($slug) {
            return \Illuminate\Support\Str::slug($e->title) === $slug;
        });

        if (!$event) {
            abort(404);
        }

        // 3. Ambil data User dari database berdasarkan email session
        $user = \App\Models\User::where('email', $userSession['email'])->first();
        
        // Jika user belum ada di tabel users, buatkan otomatis
        if (!$user) {
            $user = \App\Models\User::create([
                'name' => $userSession['nama'],
                'email' => $userSession['email'],
                'password' => bcrypt('password123'),
                'role' => 'peserta',
                'status' => 'aktif',
            ]);
        }

        // 4. Cek apakah sudah pernah daftar
        $sudahDaftar = Registration::where('event_id', $event->id)
                        ->where('user_id', $user->id)
                        ->exists();

        if ($sudahDaftar) {
            return redirect()->route('event.detail', $slug)->with('error', 'Kamu sudah terdaftar di acara ini!');
        }

        // 5. Jika Berbayar, arahkan ke halaman pembayaran
        if ($event->ticket_type === 'berbayar') {
            return redirect()->route('pembayaran')->with('info', 'Silakan selesaikan pembayaran.');
        }

               // 6. Jika Gratis, simpan ke database
        Registration::create([
            'event_id' => $event->id,
            'user_id' => $user->id,
            'registration_code' => 'FOMO-' . strtoupper(\Illuminate\Support\Str::random(6)), // Sesuaikan nama kolom
            'status' => 'terdaftar',
            'registered_at' => now(), 
        ]);

        return redirect()->route('tiket.saya')->with('sukses', 'Pendaftaran gratis berhasil!');
    }
}