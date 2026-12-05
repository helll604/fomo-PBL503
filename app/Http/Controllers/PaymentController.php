<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Registration;
use App\Models\Payment;
use App\Services\MidtransService;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PaymentController extends Controller
{
    protected $midtrans;

    public function __construct(MidtransService $midtrans)
    {
        $this->midtrans = $midtrans;
    }

    public function checkout(Request $request)
    {
        // 1. Cari data pendaftaran berdasarkan ID
        $registration = Registration::findOrFail($request->registration_id);
        $event = $registration->event; 
        
        // 2. Siapkan data
        $externalId = 'FOMO-' . time() . '-' . $registration->id;
        $amount = $event->price ?? 50000; 
        $expiredAt = Carbon::now()->addHours(24); // Kadaluarsa 24 jam

        // 3. Simpan ke tabel payments
        $payment = Payment::create([
            'registration_id' => $registration->id,
            'external_id' => $externalId,
            'amount' => $amount,
            'status' => 'pending',
            'expired_at' => $expiredAt,
        ]);

        // 4. Parameter Midtrans
        $params = [
            'transaction_details' => [
                'order_id' => $externalId,
                'gross_amount' => $amount,
            ],
            'customer_details' => [
                'first_name' => Auth::user()->name ?? 'Peserta',
                'email' => Auth::user()->email ?? 'peserta@example.com',
            ],
        ];

        try {
            // 5. Ambil Snap Token dari MidtransService
            $snapToken = $this->midtrans->createTransaction($params);

            // 6. Simpan token ke kolom 'method'
            $payment->update(['method' => $snapToken]);

            return response()->json([
                'status' => 'success',
                'snap_token' => $snapToken,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}