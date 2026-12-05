<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\EarlyAccessClaim;
use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
use App\Services\ParticipantNotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class EventController extends Controller
{
    public function home()
    {
        Event::syncExpiredEvents();

        $events = Event::with('categories')
            ->whereIn('status', ['published', 'selesai'])
            ->orderByRaw("CASE WHEN status = 'published' THEN 0 ELSE 1 END")
            ->orderBy('start_at', 'asc')
            ->limit(3)
            ->get();

        if (!Auth::check()) {
            $hasClaimsTable = Schema::hasTable('early_access_claims');
            $claimCount = $hasClaimsTable ? EarlyAccessClaim::count() : 0;
            $claimAvatars = $hasClaimsTable ? EarlyAccessClaim::latestAvatars() : [];

            return view('pages.landing-guest', compact('events', 'claimCount', 'claimAvatars'));
        }

        $rekomendasi = Event::with('categories')
            ->whereIn('status', ['published', 'selesai'])
            ->whereNotIn('id', $events->pluck('id'))
            ->orderByRaw("CASE WHEN status = 'published' THEN 0 ELSE 1 END")
            ->orderBy('start_at', 'asc')
            ->limit(3)
            ->get();

        $upcomingTickets = Registration::with('event.categories')
            ->where('user_id', Auth::id())
            ->whereIn('status', ['terdaftar', 'waitinglist', 'hadir'])
            ->get()
            ->filter(fn ($ticket) => $ticket->event && !$ticket->event->isEnded())
            ->sortBy(fn ($ticket) => $ticket->event->start_at)
            ->values();

        return view('pages.landing-peserta', compact('events', 'rekomendasi', 'upcomingTickets'));
    }

    public function index(Request $request)
    {
        Event::syncExpiredEvents();

        $query = Event::with('categories')
            ->whereIn('status', ['published', 'selesai']);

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

        $events = $query
            ->orderByRaw("CASE WHEN status = 'published' THEN 0 ELSE 1 END")
            ->orderBy('start_at', 'asc')
            ->get();
        $categories = Category::orderBy('id')->get();
        
        $rekomendasi = Event::with('categories')
            ->whereIn('status', ['published', 'selesai'])
            ->orderByRaw("CASE WHEN status = 'published' THEN 0 ELSE 1 END")
            ->inRandomOrder()
            ->limit(3)
            ->get();

        return view('pages.jelajah', compact('events', 'categories', 'rekomendasi'));
    } 

    // 1. Fungsi untuk halaman Detail Event
    public function show(string $slug)
    {
        Event::syncExpiredEvents();

        // Menggunakan share_slug (Punya Anda)
        $event = Event::with(['categories', 'organizer.organizerProfile'])->where('share_slug', $slug)->firstOrFail();

        $terdaftar = $event->confirmedRegistrationsCount();
        $waitinglistCount = $event->waitinglistCount();
        $kuota = $event->quota ?? 50;
        $sisa_slot = max(0, $kuota - $terdaftar);
        $persentase = $kuota > 0 ? min(100, round(($terdaftar / $kuota) * 100)) : 0;

        $isEnded = $event->isEnded();
        $isDeadlinePassed = $event->isDeadlinePassed();
        $isFull = $sisa_slot <= 0 || $event->is_sold_out;

        $pendaftaranUser = Auth::check()
            ? Registration::where('event_id', $event->id)->where('user_id', Auth::id())->first()
            : null;
        $sudahDaftar = $pendaftaranUser !== null && $pendaftaranUser->status !== 'dibatalkan';
        $statusPendaftaran = $pendaftaranUser?->status;

        return view('pages.detail', compact(
            'event',
            'terdaftar',
            'waitinglistCount',
            'kuota',
            'sisa_slot',
            'persentase',
            'slug',
            'sudahDaftar',
            'statusPendaftaran',
            'isEnded',
            'isDeadlinePassed',
            'isFull'
        ));
    }

    // 2. Fungsi Konfirmasi Pendaftaran
    public function konfirmasiDaftar($slug)
    {
        if (session('user.role') !== 'peserta') {
            return redirect()->route('login');
        }

        Event::syncExpiredEvents();

        // Menggunakan share_slug (Punya Anda)
        $event = Event::with('categories')->where('share_slug', $slug)->firstOrFail();

        if ($event->isEnded()) {
            return redirect()->route('event.detail', $slug)
                ->with('error', 'Event sudah berakhir.');
        }

        if ($event->isDeadlinePassed()) {
            return redirect()->route('event.detail', $slug)
                ->with('error', 'Batas waktu pendaftaran telah berakhir.');
        }

        $isWaitlist = $event->isQuotaFull();
        $snapToken = null;

        // Jika event berbayar dan masih ada slot reguler, buat token Midtrans
        if ($event->ticket_type === 'berbayar' && !$isWaitlist) {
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

        return view('pages.konfirmasi', compact('event', 'slug', 'snapToken', 'isWaitlist'));
    }

    // 3. Fungsi Memproses Pendaftaran Gratis & Waiting List
    public function prosesDaftar(Request $request, $slug)
    {
        if (!Auth::check() || Auth::user()->role !== 'peserta') {
            return redirect()->route('login')->with('error', 'Silakan login sebagai peserta terlebih dahulu.');
        }

        Event::syncExpiredEvents();

        // Menggunakan share_slug (Punya Anda)
        $event = Event::where('share_slug', $slug)->firstOrFail();

        if ($event->isEnded()) {
            return redirect()->route('event.detail', $slug)
                ->with('error', 'Event sudah berakhir.');
        }

        if ($event->isDeadlinePassed()) {
            return redirect()->route('event.detail', $slug)
                ->with('error', 'Batas waktu pendaftaran telah berakhir.');
        }

        $user = Auth::user();

        $existingReg = Registration::where('event_id', $event->id)
            ->where('user_id', $user->id)
            ->first();

        if ($existingReg && $existingReg->status !== 'dibatalkan') {
            return redirect()->route('event.detail', $slug)->with('error', 'Kamu sudah terdaftar di acara ini!');
        }

        if ($event->isQuotaFull()) {
            $kode = 'WL-' . strtoupper(Str::random(6));

            if ($existingReg) {
                $existingReg->update([
                    'registration_code' => $kode,
                    'status' => 'waitinglist',
                    'registered_at' => now(),
                ]);
                $registration = $existingReg;
            } else {
                $registration = Registration::create([
                    'event_id' => $event->id,
                    'user_id' => $user->id,
                    'registration_code' => $kode,
                    'status' => 'waitinglist',
                    'registered_at' => now(),
                ]);
            }

            ParticipantNotificationService::sendTicketNotification($registration);

            return redirect()->route('tiket.saya')
                ->with('sukses', 'Kuota penuh. Kamu berhasil terdaftar dalam Waiting List!');
        }

        if ($event->ticket_type === 'berbayar') {
            return redirect()->route('pembayaran', ['slug' => $slug])->with('info', 'Silakan selesaikan pembayaran.');
        }

        $kode = 'FOMO-' . strtoupper(Str::random(6));
        if ($existingReg) {
            $existingReg->update([
                'registration_code' => $kode,
                'status' => 'terdaftar',
                'registered_at' => now(),
            ]);
            $registration = $existingReg;
        } else {
            // Simpan pendaftaran ke variabel $registration
            $registration = Registration::create([
                'event_id' => $event->id,
                'user_id' => $user->id,
                'registration_code' => $kode,
                'status' => 'terdaftar',
                'registered_at' => now(),
            ]);
        }

        $event->syncQuotaState();

        ParticipantNotificationService::sendTicketNotification($registration);

        return redirect()->route('tiket.saya')->with('sukses', 'Pendaftaran gratis berhasil!');
    }

    public function halamanPembayaran($slug)
    {
        if (session('user.role') !== 'peserta') {
            return redirect()->route('login');
        }

        Event::syncExpiredEvents();

        // Menggunakan share_slug (Punya Anda)
        $event = Event::where('share_slug', $slug)->firstOrFail();

        if ($event->isEnded()) {
            return redirect()->route('event.detail', $slug)->with('error', 'Event sudah berakhir.');
        }

        if ($event->isDeadlinePassed()) {
            return redirect()->route('event.detail', $slug)->with('error', 'Batas waktu pendaftaran telah berakhir.');
        }

        if ($event->isQuotaFull()) {
            return redirect()->route('event.daftar', $slug)->with('info', 'Kuota penuh, silakan daftar melalui Waiting List.');
        }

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

        Event::syncExpiredEvents();

        // Menggunakan share_slug (Punya Anda)
        $event = Event::where('share_slug', $slug)->firstOrFail();

        if ($event->isEnded() || $event->isDeadlinePassed() || $event->isQuotaFull()) {
            return response()->json(['message' => 'Pendaftaran tidak tersedia'], 422);
        }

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

        $registration = Registration::create([
            'event_id' => $event->id,
            'user_id' => $user->id,
            'registration_code' => $orderId,
            'status' => 'terdaftar',
            'registered_at' => now(), 
        ]);

        $event->syncQuotaState();

        ParticipantNotificationService::sendTicketNotification($registration);

        return response()->json(['message' => 'Success']);
    }
}