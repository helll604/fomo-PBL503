<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class DemoAccess
{
    public function handle(Request $request, Closure $next)
    {
        // 1. Kalau sudah pernah masuk (session aktif) → lanjut
        if (session('demo_access')) {
            return $next($request);
        }

        // 2. Kalau ada ?key=fomo2025 di URL → set session & lanjut
        if ($request->query('key') === 'fomo2025') {
            session(['demo_access' => true]);
            return $next($request);
        }

        // 3. Kalau nggak ada key → tampilkan halaman "Akses Dibatasi"
        return response()->view('prototype.akses-dibatasi', [], 403);
    }
}