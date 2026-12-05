<?php

namespace App\Http\Controllers\Penyelenggara;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Registration;
use App\Models\Withdrawal;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class PendapatanController extends Controller
{
    public function index()
    {
        abort_unless(in_array(Auth::user()?->role, ['penyelenggara', 'organizer'], true), 403);
        Event::syncExpiredEvents();

        $user = Auth::user();
        $data = $this->buildOrganizerFinanceData($user->id);
        $profil = $user->organizerProfile;

        $rekeningDefault = [
            'bank_name' => $profil->bank_type ?? '',
            'account_number' => $profil->bank_account ?? '',
            'account_holder' => $profil->account_name ?? ($profil->pic_name ?? $user->name ?? ''),
        ];

        $riwayatPenarikan = Withdrawal::where('organizer_id', $user->id)
            ->latest('id')
            ->get();

        return view('penyelenggara.pendapatan', [
            'ringkasan' => $data['ringkasan'],
            'eventPendapatan' => $data['eventPendapatan'],
            'chartBuckets' => $data['chartBuckets'],
            'riwayatPenarikan' => $riwayatPenarikan,
            'rekeningDefault' => $rekeningDefault,
        ]);
    }

    public function tarikDana(Request $request)
    {
        abort_unless(in_array(Auth::user()?->role, ['penyelenggara', 'organizer'], true), 403);
        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:10000'],
            'bank_name' => ['required', 'string', 'max:80'],
            'account_number' => ['required', 'string', 'max:60'],
            'account_holder' => ['required', 'string', 'max:120'],
            'notes' => ['nullable', 'string', 'max:255'],
        ], [
            'amount.required' => 'Nominal penarikan wajib diisi.',
            'amount.min' => 'Minimal penarikan dana adalah Rp 10.000.',
            'bank_name.required' => 'Nama bank atau e-wallet wajib diisi.',
            'account_number.required' => 'Nomor rekening wajib diisi.',
            'account_holder.required' => 'Nama pemilik rekening wajib diisi.',
        ]);

        $user = Auth::user();
        $amount = round((float) $validated['amount'], 2);

        $withdrawal = DB::transaction(function () use ($user, $amount, $validated) {
            $finance = $this->buildOrganizerFinanceData($user->id);
            $saldo = $finance['ringkasan']['saldo_tersedia'];

            if ($amount > $saldo) {
                return null;
            }

            return Withdrawal::create([
                'organizer_id' => $user->id,
                'reference_code' => 'WD-' . strtoupper(Str::random(6)),
                'amount' => $amount,
                'bank_name' => trim($validated['bank_name']),
                'account_number' => trim($validated['account_number']),
                'account_holder' => trim($validated['account_holder']),
                'status' => 'selesai',
                'notes' => isset($validated['notes']) && trim($validated['notes']) !== '' ? trim($validated['notes']) : null,
                'processed_at' => now(),
            ]);
        });

        if (!$withdrawal) {
            $msg = 'Nominal penarikan melebihi saldo yang tersedia.';
            return $request->expectsJson()
                ? response()->json(['success' => false, 'message' => $msg], 422)
                : back()->withInput()->withErrors(['amount' => $msg]);
        }

        if ($profil = $user->organizerProfile) {
            $profil->update(array_filter([
                'bank_type' => $profil->bank_type ?: $withdrawal->bank_name,
                'bank_account' => $profil->bank_account ?: $withdrawal->account_number,
                'account_name' => $profil->account_name ?: $withdrawal->account_holder,
            ]));
        }

        $suksesMsg = 'Penarikan dana Rp ' . number_format((float) $withdrawal->amount, 0, ',', '.') . ' (' . $withdrawal->reference_code . ') berhasil diproses!';

        return $request->expectsJson()
            ? response()->json(['success' => true, 'message' => $suksesMsg, 'withdrawal' => $withdrawal], 201)
            : redirect()->route('penyelenggara.pendapatan')->with('sukses', $suksesMsg);
    }

    private function buildOrganizerFinanceData(int $organizerId): array
    {
        $events = Event::where('organizer_id', $organizerId)
            ->orderBy('start_at', 'desc')
            ->get();

        $eventIds = $events->pluck('id');
        $registrations = $eventIds->isNotEmpty()
            ? Registration::whereIn('event_id', $eventIds)
                ->whereIn('status', ['terdaftar', 'hadir'])
                ->get()
            : collect();

        $paidPaymentsByReg = collect();
        if (
            $registrations->isNotEmpty()
            && Schema::hasTable('payments')
            && Schema::hasColumns('payments', ['registration_id', 'amount', 'status', 'paid_at'])
        ) {
            $paidPaymentsByReg = DB::table('payments')
                ->whereIn('registration_id', $registrations->pluck('id'))
                ->where('status', 'paid')
                ->whereNotNull('paid_at')
                ->get(['registration_id', 'amount', 'paid_at'])
                ->keyBy('registration_id');
        }

        $regsByEvent = $registrations->groupBy('event_id');
        $salesEntries = [];
        $totalPendapatan = 0.0;
        $totalTiketTerjual = 0;

        $eventPendapatan = $events->map(function (Event $event) use ($regsByEvent, $paidPaymentsByReg, &$salesEntries, &$totalPendapatan, &$totalTiketTerjual) {
            $eventRegs = $regsByEvent->get($event->id, collect());
            $terjual = $eventRegs->count();
            $isBerbayar = $event->ticket_type === 'berbayar' && (float) $event->price > 0;
            $pendapatanEvent = 0.0;

            foreach ($eventRegs as $reg) {
                $payment = $paidPaymentsByReg->get($reg->id);
                if ($payment) {
                    $nominal = (float) $payment->amount;
                    $tanggalBayar = Carbon::parse($payment->paid_at);
                } elseif ($isBerbayar) {
                    $nominal = (float) $event->price;
                    $tanggalBayar = Carbon::parse($reg->registered_at ?? $reg->created_at ?? now());
                } else {
                    $nominal = 0.0;
                    $tanggalBayar = Carbon::parse($reg->registered_at ?? $reg->created_at ?? now());
                }

                $pendapatanEvent += $nominal;
                if ($nominal > 0 || $isBerbayar) {
                    $salesEntries[] = [
                        'day' => $tanggalBayar->toDateString(),
                        'revenue' => $nominal,
                        'tickets' => 1,
                    ];
                }
            }

            $totalPendapatan += $pendapatanEvent;
            $totalTiketTerjual += $terjual;

            return [
                'id' => $event->id,
                'slug' => $event->share_slug,
                'judul' => $event->title,
                'gambar' => $event->gambar_url ?: asset('images/logo-fomo.png'),
                'tanggal' => $event->start_at?->translatedFormat('d M Y') ?? '-',
                'status' => $event->isEnded() ? 'Selesai' : 'Aktif',
                'is_berbayar' => $isBerbayar,
                'harga' => (float) $event->price,
                'terjual' => $terjual,
                'kuota' => (int) $event->quota,
                'pendapatan' => $pendapatanEvent,
            ];
        })->values();

        $totalDitarik = Schema::hasTable('withdrawals')
            ? (float) Withdrawal::where('organizer_id', $organizerId)
                ->whereIn('status', ['diproses', 'selesai'])
                ->sum('amount')
            : 0.0;

        $saldoTersedia = max(0.0, $totalPendapatan - $totalDitarik);

        return [
            'ringkasan' => [
                'total_pendapatan' => $totalPendapatan,
                'total_ditarik' => $totalDitarik,
                'saldo_tersedia' => $saldoTersedia,
                'tiket_terjual' => $totalTiketTerjual,
            ],
            'eventPendapatan' => $eventPendapatan,
            'chartBuckets' => $this->buildSalesChart(collect($salesEntries)),
        ];
    }

    private function buildSalesChart(Collection $salesEntries): array
    {
        $now = Carbon::now();
        $endDay = $now->copy()->startOfDay();
        $grouped = $salesEntries->groupBy('day');

        $periods = [
            'week' => $endDay->copy()->subDays(6),
            'month' => $endDay->copy()->subDays(29),
            'year' => $endDay->copy()->startOfMonth()->subMonths(11),
        ];

        $buckets = ['week' => [], 'month' => [], 'year' => []];

        foreach ($periods as $period => $startPeriod) {
            $cursor = $startPeriod->copy();
            while ($cursor->lte($endDay)) {
                $start = $cursor->copy();
                $end = $period === 'year' ? $start->copy()->endOfMonth()->startOfDay() : $start->copy();
                if ($end->gt($endDay)) {
                    $end = $endDay->copy();
                }

                $revenue = 0.0;
                $tickets = 0;

                $dayScan = $start->copy();
                while ($dayScan->lte($end)) {
                    $dayItems = $grouped->get($dayScan->toDateString(), collect());
                    $revenue += (float) $dayItems->sum('revenue');
                    $tickets += (int) $dayItems->sum('tickets');
                    $dayScan->addDay();
                }

                $buckets[$period][] = [
                    'label' => $start->copy()->locale('id')->translatedFormat($period === 'year' ? 'M y' : 'd M'),
                    'detail' => $start->copy()->locale('id')->translatedFormat('d M Y')
                        . ($start->eq($end) ? '' : ' – ' . $end->copy()->locale('id')->translatedFormat('d M Y')),
                    'revenue' => $revenue,
                    'tickets' => $tickets,
                ];

                $cursor = $end->copy()->addDay();
            }
        }

        return $buckets;
    }
}
