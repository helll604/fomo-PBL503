<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $admin = auth()->user();
        abort_unless($admin && $admin->role === 'admin', 403);

        Carbon::setLocale('id');
        $weekAgo = now()->subWeek();

        /* ---------- Kartu statistik ---------- */
        $totalEvents   = DB::table('events')->count();
        $newEvents     = DB::table('events')->where('created_at', '>=', $weekAgo)->count();
        $totalPeserta  = DB::table('users')->where('role', 'peserta')->count();
        $newPeserta    = DB::table('users')->where('role', 'peserta')->where('created_at', '>=', $weekAgo)->count();
        $activeHosts   = DB::table('organizer_profiles')->where('verification_status', 'terverifikasi')->count();
        $pendingCount  = DB::table('organizer_profiles')->where('verification_status', 'pending')->count();

        $stats = [
            ['icon' => 'ticket',   'value' => number_format($totalEvents, 0, ',', '.'),  'label' => 'Total Kegiatan',      'note' => "+{$newEvents} kegiatan baru minggu ini"],
            ['icon' => 'users',    'value' => number_format($totalPeserta, 0, ',', '.'), 'label' => 'Total Peserta',       'note' => "+{$newPeserta} peserta baru terdaftar"],
            ['icon' => 'store',    'value' => number_format($activeHosts, 0, ',', '.'),  'label' => 'Penyelenggara Aktif', 'note' => 'Host komunitas terverifikasi'],
            ['icon' => 'filewarn', 'value' => number_format($pendingCount, 0, ',', '.'), 'label' => 'Menunggu Tinjauan',   'note' => 'Prioritas verifikasi pengajuan'],
        ];

        /* ---------- Pengajuan penyelenggara (pending) ---------- */
        $rows = DB::table('organizer_profiles as op')
            ->join('users as u', 'u.id', '=', 'op.user_id')
            ->where('op.verification_status', 'pending')
            ->orderByDesc('op.created_at')
            ->limit(3)
            ->selectRaw("
                op.user_id, op.organization_name, op.pic_name, op.bank_type, op.bank_account,
                op.created_at, u.name as user_name,
                (select c.name from events e
                  join event_categories ec on ec.event_id = e.id
                  join categories c on c.id = ec.category_id
                  where e.organizer_id = op.user_id
                  group by c.id, c.name order by count(*) desc limit 1) as category
            ")
            ->get();

        $requests = $rows->map(function ($r) {
            $hasAccount = !empty($r->bank_account) && $r->bank_account !== '-';
            $initials = collect(preg_split('/\s+/', trim($r->organization_name)))
                ->map(fn ($w) => Str::upper(Str::substr($w, 0, 1)))
                ->take(2)->implode('');

            return [
                'id'     => $r->user_id,
                'ini'    => $initials,
                'name'   => $r->organization_name,
                'cat'    => $r->category ?? 'Belum ada kegiatan',
                'status' => $hasAccount ? 'Dokumen Lengkap' : 'Verifikasi Dokumen',
                'pj'     => $r->pic_name ?: $r->user_name,
                'time'   => Carbon::parse($r->created_at)->diffForHumans(),
                'info'   => $hasAccount ? "{$r->bank_type} • Rekening Escrow Terisi" : 'Rekening escrow belum diisi',
                'icon'   => $hasAccount ? 'bank' : 'shield',
                'reject' => !$hasAccount,   // tanpa rekening -> tombol "Tolak", bukan "Setujui"
            ];
        });

        /* ---------- Escrow: host terverifikasi dengan rekening terisi ---------- */
        $escrowCount = DB::table('organizer_profiles')
            ->where('verification_status', 'terverifikasi')
            ->whereNotNull('bank_account')
            ->where('bank_account', '!=', '')
            ->where('bank_account', '!=', '-')
            ->count();

        /* ---------- Popularitas kategori (event published) ---------- */
        $catRows = DB::table('categories as c')
            ->leftJoin('event_categories as ec', 'ec.category_id', '=', 'c.id')
            ->leftJoin('events as e', function ($j) {
                $j->on('e.id', '=', 'ec.event_id')->where('e.status', 'published');
            })
            ->groupBy('c.id', 'c.name')
            ->selectRaw('c.name, count(e.id) as total')
            ->orderByDesc('total')
            ->get();

        $colors   = ['#70020F', '#A03A5B', '#490006', '#FE85A7', '#FFB1C4'];
        $sum      = max(1, (int) $catRows->sum('total'));
        $categories = $catRows->values()->map(fn ($c, $i) => [
            'short' => Str::before($c->name, ' '),
            'label' => $c->name,
            'value' => (int) $c->total,
            'pct'   => (int) round($c->total / $sum * 100),
            'color' => $colors[$i % count($colors)],
        ]);
        $chartMax = max(10, (int) (ceil(($catRows->max('total') ?: 0) / 10) * 10));

        return view('admin.dashboard', [
            'adminName'     => $admin->name,
            'today'         => now()->translatedFormat('j F Y'),
            'stats'         => $stats,
            'requests'      => $requests,
            'pendingCount'  => $pendingCount,
            'escrowCount'   => $escrowCount,
            'activeEvents'  => DB::table('events')->where('status', 'published')->count(),
            'categories'    => $categories,
            'chartMax'      => $chartMax,
        ]);
    }

    public function approve($id)
    {
        abort_unless(auth()->user()?->role === 'admin', 403);

        DB::table('organizer_profiles')->where('user_id', $id)->update([
            'verification_status' => 'terverifikasi',
            'verified_at'         => now(),
            'updated_at'          => now(),
        ]);

        return back()->with('status', 'Penyelenggara berhasil disetujui.');
    }

    public function reject($id)
    {
        abort_unless(auth()->user()?->role === 'admin', 403);

        DB::table('organizer_profiles')->where('user_id', $id)->update([
            'verification_status' => 'belum',
            'verified_at'         => null,
            'updated_at'          => now(),
        ]);

        return back()->with('status', 'Pengajuan penyelenggara ditolak.');
    }
}