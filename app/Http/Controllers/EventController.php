<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\EarlyAccessClaim;
use App\Models\Event;
use App\Models\Payment;
use App\Models\Registration;
use App\Models\User;
use App\Services\CategoryInterestService;
use App\Services\MidtransService;
use App\Services\ParticipantNotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class EventController extends Controller
{
    public function home()
    {
        Event::syncExpiredEvents();

        $events = Event::with('categories')
            ->whereIn('status', ['published', 'selesai'])
            ->where(fn ($q) => $q->where('visibility', 'publik')->orWhereNull('visibility'))
            ->orderByRaw("CASE WHEN status = 'published' THEN 0 ELSE 1 END")
            ->orderBy('start_at', 'asc')
            ->limit(3)
            ->get();

        if (!Auth::check()) {
            $hasClaimsTable = Schema::hasTable('early_access_claims');
            $claimCount = $hasClaimsTable ? EarlyAccessClaim::count() : 0;
            $claimAvatars = $hasClaimsTable ? EarlyAccessClaim::latestAvatars() : [];

            $categories = Category::orderBy('id')->get();

            return view('pages.landing-guest', compact('events', 'claimCount', 'claimAvatars', 'categories'));
        }

        $rekomendasi = Event::with(['categories', 'organizer.organizerProfile'])
            ->whereIn('status', ['published', 'selesai'])
            ->where(fn ($q) => $q->where('visibility', 'publik')->orWhereNull('visibility'))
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

        $query = Event::with(['categories', 'organizer.organizerProfile'])
            ->whereIn('status', ['published', 'selesai'])
            ->where(fn ($q) => $q->where('visibility', 'publik')->orWhereNull('visibility'));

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
            CategoryInterestService::recordFilterInterest(
                $this->resolvePesertaUser(),
                $request->string('kategori')->toString()
            );

            $query->whereHas('categories', function ($q) use ($request) {
                $q->where('slug', $request->kategori);
            });
        }

        $events = $query
            ->orderByRaw("CASE WHEN status = 'published' THEN 0 ELSE 1 END")
            ->orderBy('start_at', 'asc')
            ->get();
        $categories = Category::orderBy('id')->get();
        
        $rekomendasi = Event::with(['categories', 'organizer.organizerProfile'])
            ->whereIn('status', ['published', 'selesai'])
            ->where(fn ($q) => $q->where('visibility', 'publik')->orWhereNull('visibility'))
            ->orderByRaw("CASE WHEN status = 'published' THEN 0 ELSE 1 END")
            ->inRandomOrder()
            ->limit(3)
            ->get();

        return view('pages.jelajah', compact('events', 'categories', 'rekomendasi'));
    } 

    public function organizerProfile(int $id)
    {
        Event::syncExpiredEvents();

        $organizer = User::with('organizerProfile')
            ->whereIn('role', ['penyelenggara', 'organizer'])
            ->findOrFail($id);

        $profile = $organizer->organizerProfile;

        $events = Event::with('categories')
            ->where('organizer_id', $organizer->id)
            ->whereIn('status', ['published', 'selesai'])
            ->where(fn ($q) => $q->where('visibility', 'publik')->orWhereNull('visibility'))
            ->orderByRaw("CASE WHEN status = 'published' THEN 0 ELSE 1 END")
            ->orderBy('start_at', 'asc')
            ->get();

        $totalParticipants = Registration::whereIn('event_id', $events->pluck('id'))
            ->whereIn('status', ['terdaftar', 'hadir'])
            ->count();

        return view('pages.profil-penyelenggara', compact('organizer', 'profile', 'events', 'totalParticipants'));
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

            CategoryInterestService::recordEventRegistrationInterest($user, $event);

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

        CategoryInterestService::recordEventRegistrationInterest($user, $event);

        ParticipantNotificationService::sendTicketNotification($registration);

        return redirect()->route('tiket.saya')->with('sukses', 'Pendaftaran gratis berhasil!');
    }

    public function halamanPembayaran($slug)
    {
        $user = $this->resolvePesertaUser();
        if (!$user) {
            return redirect()->route('login');
        }

        Event::syncExpiredEvents();

        $event = Event::where('share_slug', $slug)->firstOrFail();

        if ($event->ticket_type !== 'berbayar' || (float) $event->price <= 0) {
            return redirect()->route('event.daftar', $slug);
        }

        $existingReg = Registration::where('event_id', $event->id)
            ->where('user_id', $user->id)
            ->first();

        if ($existingReg && in_array($existingReg->status, ['terdaftar', 'hadir'], true)) {
            return redirect()->route('tiket.saya')->with('info', 'Kamu sudah terdaftar di event ini.');
        }

        if ($event->isEnded()) {
            return redirect()->route('event.detail', $slug)->with('error', 'Event sudah berakhir.');
        }

        if ($event->isDeadlinePassed()) {
            return redirect()->route('event.detail', $slug)->with('error', 'Batas waktu pendaftaran telah berakhir.');
        }

        if ($event->isQuotaFull()) {
            return redirect()->route('event.daftar', $slug)->with('info', 'Kuota penuh, silakan daftar melalui Waiting List.');
        }

        $ticketPrice = (int) round((float) $event->price);
        $biayaLayanan = 2000;
        $total = $ticketPrice + $biayaLayanan;
        $orderId = 'FOMO-' . strtoupper(Str::random(8));

        $params = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => $total,
            ],
            'item_details' => [
                [
                    'id' => 'TICKET-' . $event->id,
                    'price' => $ticketPrice,
                    'quantity' => 1,
                    'name' => Str::limit($event->title, 45, ''),
                ],
                [
                    'id' => 'FEE-FOMO',
                    'price' => $biayaLayanan,
                    'quantity' => 1,
                    'name' => 'Biaya Layanan FOMO',
                ],
            ],
            'customer_details' => [
                'first_name' => $user->name ?: 'Peserta',
                'email' => $user->email ?: 'peserta@fomo.test',
            ],
        ];

        $nama = $user->name ?: 'Peserta FOMO';
        $email = $user->email ?: '-';
        $inisial = collect(explode(' ', trim($nama)))->filter()->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
        $clientKey = (string) config('midtrans.client_key');
        $snapUrl = config('midtrans.is_production')
            ? 'https://app.midtrans.com/snap/snap.js'
            : 'https://app.sandbox.midtrans.com/snap/snap.js';
        $snapToken = null;
        $paymentError = null;

        try {
            $snapToken = app(MidtransService::class)->createTransaction($params);

            DB::transaction(function () use ($event, $user, $existingReg, $orderId, $total) {
                if ($existingReg) {
                    $existingReg->update([
                        'registration_code' => $orderId,
                        'status' => 'menunggu_pembayaran',
                        'registered_at' => $existingReg->registered_at ?? now(),
                    ]);
                    $registration = $existingReg;
                } else {
                    $registration = Registration::create([
                        'event_id' => $event->id,
                        'user_id' => $user->id,
                        'registration_code' => $orderId,
                        'status' => 'menunggu_pembayaran',
                        'registered_at' => now(),
                    ]);
                }

                $paymentAccountId = $this->ensurePaymentAccount((int) $event->organizer_id);

                Payment::updateOrCreate(
                    ['registration_id' => $registration->id],
                    [
                        'payment_account_id' => $paymentAccountId,
                        'external_id' => $orderId,
                        'amount' => $total,
                        'status' => 'pending',
                        'paid_at' => null,
                        'expired_at' => now()->addHours(24),
                    ]
                );
            });

            session()->put("midtrans_order_$slug", $orderId);
        } catch (\Throwable $e) {
            Log::error('Midtrans Snap error', [
                'slug' => $slug,
                'order_id' => $orderId,
                'message' => $e->getMessage(),
            ]);
            $paymentError = 'Gagal menghubungkan ke payment gateway Midtrans. Silakan muat ulang halaman atau coba beberapa saat lagi.';
        }

        return view('pages.pembayaran', compact(
            'event',
            'slug',
            'snapToken',
            'orderId',
            'biayaLayanan',
            'total',
            'nama',
            'email',
            'inisial',
            'clientKey',
            'snapUrl',
            'paymentError'
        ));
    }

    public function simpanPendaftaranMidtrans(Request $request, $slug)
    {
        $user = $this->resolvePesertaUser();
        if (!$user) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        Event::syncExpiredEvents();

        $event = Event::where('share_slug', $slug)->firstOrFail();

        $existingReg = Registration::where('event_id', $event->id)
            ->where('user_id', $user->id)
            ->first();

        if ($existingReg && in_array($existingReg->status, ['terdaftar', 'hadir'], true)) {
            session()->forget("midtrans_order_$slug");

            return response()->json([
                'status' => 'success',
                'message' => 'Already registered',
                'redirect' => route('tiket.saya'),
            ]);
        }

        if ($event->isEnded() || $event->isDeadlinePassed() || $event->isQuotaFull()) {
            return response()->json(['message' => 'Pendaftaran tidak tersedia'], 422);
        }

        $orderId = trim((string) ($request->input('order_id') ?: session("midtrans_order_$slug", '')));
        if ($orderId === '') {
            $orderId = 'FOMO-' . strtoupper(Str::random(8));
        }

        $transactionStatus = strtolower((string) $request->input('transaction_status', 'settlement'));
        $fraudStatus = strtolower((string) $request->input('fraud_status', 'accept'));
        $paymentType = (string) $request->input('payment_type', 'midtrans');
        $total = (int) round((float) $event->price) + 2000;

        if ($transactionStatus === 'pending') {
            DB::transaction(function () use ($event, $user, $existingReg, $orderId, $total, $paymentType) {
                $registration = $existingReg ?? Registration::create([
                    'event_id' => $event->id,
                    'user_id' => $user->id,
                    'registration_code' => $orderId,
                    'status' => 'menunggu_pembayaran',
                    'registered_at' => now(),
                ]);

                if ($registration->status !== 'menunggu_pembayaran') {
                    $registration->update(['status' => 'menunggu_pembayaran']);
                }

                Payment::updateOrCreate(
                    ['registration_id' => $registration->id],
                    [
                        'payment_account_id' => $this->ensurePaymentAccount((int) $event->organizer_id),
                        'external_id' => $orderId,
                        'amount' => $total,
                        'method' => $paymentType,
                        'status' => 'pending',
                        'expired_at' => now()->addHours(24),
                    ]
                );
            });

            return response()->json([
                'status' => 'pending',
                'message' => 'Pembayaran sedang menunggu konfirmasi.',
            ]);
        }

        if (!in_array($transactionStatus, ['settlement', 'capture'], true) || $fraudStatus === 'deny') {
            return response()->json([
                'status' => 'error',
                'message' => 'Pembayaran belum berhasil.',
            ], 422);
        }

        $registration = DB::transaction(function () use ($event, $user, $existingReg, $orderId, $total, $paymentType) {
            if ($existingReg) {
                $registration = $existingReg;
            } else {
                $registration = Registration::create([
                    'event_id' => $event->id,
                    'user_id' => $user->id,
                    'registration_code' => $orderId,
                    'status' => 'menunggu_pembayaran',
                    'registered_at' => now(),
                ]);
            }

            $payment = Payment::updateOrCreate(
                ['registration_id' => $registration->id],
                [
                    'payment_account_id' => $this->ensurePaymentAccount((int) $event->organizer_id),
                    'external_id' => $orderId,
                    'amount' => $total,
                    'method' => $paymentType,
                    'status' => 'pending',
                    'expired_at' => now()->addHours(24),
                ]
            );

            $this->completePaidRegistration($registration, $payment, $paymentType, $event);

            return $registration;
        });

        session()->forget("midtrans_order_$slug");

        return response()->json([
            'status' => 'success',
            'message' => 'Success',
            'registration_code' => $registration->registration_code,
            'redirect' => route('tiket.saya'),
        ]);
    }

    public function handleMidtransWebhook(Request $request)
    {
        $orderId = (string) $request->input('order_id', '');
        $statusCode = (string) $request->input('status_code', '');
        $grossAmount = (string) $request->input('gross_amount', '');
        $signatureKey = (string) $request->input('signature_key', '');

        if ($orderId === '' || !app(MidtransService::class)->isValidSignature($orderId, $statusCode, $grossAmount, $signatureKey)) {
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $payment = Payment::where('external_id', $orderId)->first();
        if (!$payment) {
            return response()->json(['message' => 'Payment not found'], 404);
        }

        $transactionStatus = strtolower((string) $request->input('transaction_status', ''));
        $fraudStatus = strtolower((string) $request->input('fraud_status', 'accept'));
        $paymentType = (string) $request->input('payment_type', $payment->method ?? 'midtrans');

        DB::table('payment_webhooks')->insert([
            'payment_id' => $payment->id,
            'event_type' => $transactionStatus !== '' ? $transactionStatus : 'unknown',
            'payload' => json_encode($request->all()),
            'received_at' => now(),
        ]);

        $registration = $payment->registration;
        $event = $registration?->event;

        if (!$registration || !$event) {
            return response()->json(['status' => 'ok']);
        }

        DB::transaction(function () use ($payment, $registration, $event, $transactionStatus, $fraudStatus, $paymentType) {
            if ($transactionStatus === 'settlement' || ($transactionStatus === 'capture' && !in_array($fraudStatus, ['challenge', 'deny'], true))) {
                $this->completePaidRegistration($registration, $payment, $paymentType, $event);
                return;
            }

            if ($transactionStatus === 'pending') {
                $payment->update([
                    'method' => $paymentType,
                    'status' => 'pending',
                ]);
                return;
            }

            if ($transactionStatus === 'expire') {
                $payment->update([
                    'method' => $paymentType,
                    'status' => 'expired',
                ]);
                if ($registration->status === 'menunggu_pembayaran') {
                    $registration->update(['status' => 'dibatalkan']);
                    $event->syncQuotaState();
                }
                return;
            }

            if (in_array($transactionStatus, ['deny', 'cancel'], true)) {
                $payment->update([
                    'method' => $paymentType,
                    'status' => 'failed',
                ]);
                if ($registration->status === 'menunggu_pembayaran') {
                    $registration->update(['status' => 'dibatalkan']);
                    $event->syncQuotaState();
                }
            }
        });

        return response()->json(['status' => 'ok']);
    }

    private function resolvePesertaUser(): ?User
    {
        $authUser = Auth::user();
        if ($authUser && $authUser->role === 'peserta') {
            return $authUser;
        }

        $userSession = session('user');
        if (!is_array($userSession) || ($userSession['role'] ?? null) !== 'peserta') {
            return null;
        }

        if (!empty($userSession['id'])) {
            $user = User::find($userSession['id']);
            if ($user && $user->role === 'peserta') {
                return $user;
            }
        }

        if (!empty($userSession['email'])) {
            return User::where('email', $userSession['email'])
                ->where('role', 'peserta')
                ->first();
        }

        return null;
    }

    private function ensurePaymentAccount(int $organizerId): int
    {
        $existingId = DB::table('payment_accounts')
            ->where('organizer_id', $organizerId)
            ->orderByRaw("CASE WHEN status = 'aktif' THEN 0 ELSE 1 END")
            ->value('id');

        if ($existingId) {
            return (int) $existingId;
        }

        return (int) DB::table('payment_accounts')->insertGetId([
            'organizer_id' => $organizerId,
            'provider' => 'midtrans',
            'merchant_id' => (string) (config('midtrans.merchant_id') ?: 'FOMO-MIDTRANS'),
            'credential_encrypted' => 'managed-by-env',
            'status' => 'aktif',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function completePaidRegistration(Registration $registration, Payment $payment, string $method, Event $event): void
    {
        $wasRegistered = in_array($registration->status, ['terdaftar', 'hadir'], true);

        $registration->update([
            'registration_code' => $registration->registration_code ?: $payment->external_id,
            'status' => 'terdaftar',
            'registered_at' => $registration->registered_at ?? now(),
        ]);

        $payment->update([
            'method' => $method,
            'status' => 'paid',
            'paid_at' => $payment->paid_at ?? now(),
        ]);

        $event->syncQuotaState();

        if (!$wasRegistered) {
            CategoryInterestService::recordEventRegistrationInterest($registration->user, $event);
            ParticipantNotificationService::sendTicketNotification($registration);
        }
    }
}