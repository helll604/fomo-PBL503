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

        return view(Auth::check() ? 'pages.landing-peserta' : 'pages.landing-guest', compact('events'));
    }

    public function index(Request $request)
    {
        $query = Event::with('categories');

        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")
                  ->orWhere('description', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('lokasi')) {
            $query->where('location_detail', 'like', '%' . $request->lokasi . '%');
        }

        if ($request->filled('tanggal')) {
            $query->whereDate('start_at', $request->tanggal);
        }

        if ($request->filled('tiket')) {
            $query->where('ticket_type', $request->tiket);
        }

        if ($request->filled('kategori')) {
            $query->whereHas('categories', function ($q) use ($request) {
                $q->where('slug', $request->kategori);
            });
        }

        $events = $query->orderBy('start_at', 'asc')->get();
        $categories = Category::orderBy('id')->get();
        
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
        // Menggunakan share_slug (Punya Anda)
        $event = Event::with('categories')->where('share_slug', $slug)->firstOrFail();

        $terdaftar = Registration::where('event_id', $event->id)->count();
        $kuota = $event->quota ?? 50; 
        $sisa_slot = max(0, $kuota - $terdaftar);
        $persentase = $kuota > 0 ? round(($terdaftar / $kuota) * 100) : 0;

        $sudahDaftar = false;
        if (Auth::check()) {
            $sudahDaftar = Registration::where('event_id', $event->id)
                            ->where('user_id', Auth::id())
                            ->exists();
        }

        return view('pages.detail', compact('event', 'terdaftar', 'kuota', 'sisa_slot', 'persentase', 'slug', 'sudahDaftar'));
    }

    // 2. Fungsi Konfirmasi Pendaftaran
    public function konfirmasiDaftar($slug)
    {
        if (session('user.role') !== 'peserta') {
            return redirect()->route('login');
        }

        // Menggunakan share_slug (Punya Anda)
        $event = Event::with('categories')->where('share_slug', $slug)->firstOrFail();

        $snapToken = null;

        // Jika event berbayar, buat token Midtrans (Punya Teman)
        if ($event->ticket_type === 'berbayar') {
            $userSession = session('user');
            $orderId = 'FOMO-' . strtoupper(Str::random(6));
            $biayaLayanan = 2000;
            $total = $event->price + $biayaLayanan;

            \Midtrans\Config::$serverKey = env('MIDTRANS_SERVER_KEY');
            \Midtrans\Config::$isProduction = env('MIDTRANS_IS_PRODUCTION', false);
            \Midtrans\Config::$isSanitized = true;
            \Midtrans\Config::$is3ds = true;

            $params = [
                'transaction_details' => [
                    'order_id' => $orderId,
                    'gross_amount' => $total,
                ],
                'customer_details' => [
                    'first_name' => $userSession['nama'] ?? 'Peserta',
                    'email' => $userSession['email'] ?? 'peserta@fomo.test',
                ],
            ];

            $snapToken = \Midtrans\Snap::getSnapToken($params);
            session()->put("midtrans_order_$slug", $orderId);
        }

        return view('pages.konfirmasi', compact('event', 'slug', 'snapToken'));
    }

    // 3. Fungsi Memproses Pendaftaran Gratis
    public function prosesDaftar(Request $request, $slug)
    {
        if (!Auth::check() || Auth::user()->role !== 'peserta') {
            return redirect()->route('login')->with('error', 'Silakan login sebagai peserta terlebih dahulu.');
        }

        // Menggunakan share_slug (Punya Anda)
        $event = Event::where('share_slug', $slug)->firstOrFail();

        $user = Auth::user();

        $sudahDaftar = Registration::where('event_id', $event->id)
                        ->where('user_id', $user->id)
                        ->exists();

        if ($sudahDaftar) {
            return redirect()->route('event.detail', $slug)->with('error', 'Kamu sudah terdaftar di acara ini!');
        }

        if ($event->ticket_type === 'berbayar') {
            return redirect()->route('pembayaran', ['slug' => $slug])->with('info', 'Silakan selesaikan pembayaran.');
        }

        // Simpan pendaftaran ke variabel $registration
        $registration = Registration::create([
            'event_id' => $event->id,
            'user_id' => $user->id,
            'registration_code' => 'FOMO-' . strtoupper(Str::random(6)),
            'status' => 'terdaftar',
            'registered_at' => now(), 
        ]);

        // Buat notifikasi
        \App\Models\Notification::create([
            'user_id' => $user->id,
            'registration_id' => $registration->id,
            'type' => 'konfirmasi',
            'channel' => 'app',
            'status' => 'queued',
            'sent_at' => now(),
        ]);

        return redirect()->route('tiket.saya')->with('sukses', 'Pendaftaran gratis berhasil!');
    }

    public function halamanPembayaran($slug)
    {
        if (session('user.role') !== 'peserta') {
            return redirect()->route('login');
        }

        // Menggunakan share_slug (Punya Anda)
        $event = Event::where('share_slug', $slug)->firstOrFail();

        $userSession = session('user');
        $orderId = 'FOMO-' . strtoupper(Str::random(6));
        $biayaLayanan = 2000;
        $total = $event->price + $biayaLayanan;

        \Midtrans\Config::$serverKey = env('MIDTRANS_SERVER_KEY');
        \Midtrans\Config::$isProduction = env('MIDTRANS_IS_PRODUCTION', false);
        \Midtrans\Config::$isSanitized = true;
        \Midtrans\Config::$is3ds = true;

        $params = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => $total,
            ],
            'customer_details' => [
                'first_name' => $userSession['nama'] ?? 'Peserta',
                'email' => $userSession['email'] ?? 'peserta@fomo.test',
            ],
        ];

        try {
            $snapToken = \Midtrans\Snap::getSnapToken($params);
            session()->put("midtrans_order_$slug", $orderId);
            $nama = $userSession['nama'] ?? 'Peserta FOMO';
            $email = $userSession['email'] ?? '-';
            $inisial = collect(explode(' ', trim($nama)))->filter()->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');

            return view('pages.pembayaran', compact('event', 'slug', 'snapToken', 'orderId', 'biayaLayanan', 'total', 'nama', 'email', 'inisial'));
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal memproses pembayaran: ' . $e->getMessage());
        }
    }

    public function simpanPendaftaranMidtrans(Request $request, $slug)
    {
        $userSession = session('user');
        if (!$userSession) return response()->json(['message' => 'Unauthorized'], 401);

        // Menggunakan share_slug (Punya Anda)
        $event = Event::where('share_slug', $slug)->firstOrFail();

        $user = User::where('email', $userSession['email'])->first();
        if (!$user) {
            $user = User::create([
                'name' => $userSession['nama'],
                'email' => $userSession['email'],
                'password' => bcrypt('password123'),
                'role' => 'peserta',
                'status' => 'aktif',
            ]);
        }

        $sudahDaftar = Registration::where('event_id', $event->id)
                        ->where('user_id', $user->id)
                        ->exists();
        if ($sudahDaftar) return response()->json(['message' => 'Already registered']);

        $orderId = session("midtrans_order_$slug", 'FOMO-' . strtoupper(Str::random(6)));

        Registration::create([
            'event_id' => $event->id,
            'user_id' => $user->id,
            'registration_code' => $orderId,
            'status' => 'terdaftar',
            'registered_at' => now(), 
        ]);

        return response()->json(['message' => 'Success']);
    }
}