<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Support\PublicStorageSync;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EarlyAccessController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\OrganizerRegisterController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminEventController;
use App\Http\Controllers\AdminParticipantController;
use App\Http\Controllers\AdminHostController;
use App\Http\Controllers\AdminNotificationController;
use App\Http\Controllers\AdminProfileController;
use App\Http\Controllers\AdminBroadcastController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PrototypeController;

Route::get('/media/{path}', function (string $path) {
    $clean = PublicStorageSync::normalizeRelativePath($path);
    if (!$clean || !Storage::disk('public')->exists($clean)) {
        abort(404);
    }

    PublicStorageSync::syncToPublic($clean);

    return Storage::disk('public')->response($clean);
})->where('path', '.*')->name('public.media');

Route::get('/register', function () {
    return view('auth.role');
})->name('register.role');

// Landing Page & Jelajah
Route::get('/', function () {
    if (Auth::check()) {
        $role = Auth::user()->role;
        if ($role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        if (in_array($role, ['penyelenggara', 'organizer'], true)) {
            return redirect()->route('penyelenggara.dashboard');
        }
    }
    return app()->call([app(EventController::class), 'home']);
})->name('home');
Route::get('/jelajah', [EventController::class, 'index'])->name('jelajah');
Route::get('/jelajah/{slug}', [EventController::class, 'show'])->name('event.detail');
Route::get('/penyelenggara-profil/{id}', [EventController::class, 'organizerProfile'])->name('organizer.profile');
Route::post('/early-access', [EarlyAccessController::class, 'store'])
    ->middleware('throttle:15,1')
    ->name('early-access.store');

// Autentikasi
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');

Route::get('/register/form', function (Request $request) {
    $role = $request->query('role', 'peserta');
    if ($role === 'penyelenggara') {
        return redirect()->route('register.organizer');
    }
    return view('auth.register');
})->name('register.form');

Route::view('/register/success', 'auth.register-success')->name('register.success');
Route::post('/register/peserta', [AuthController::class, 'register'])->name('register.process');

Route::get('/register/penyelenggara', [OrganizerRegisterController::class, 'showForm'])->name('register.organizer');
Route::post('/register/penyelenggara', [OrganizerRegisterController::class, 'register'])->name('register.organizer.submit');
Route::get('/register/otp', [AuthController::class, 'showOtp'])->name('register.otp');
Route::post('/register/otp/verify', [AuthController::class, 'verifyOtp'])->name('register.otp.verify');
Route::post('/register/otp/resend', [AuthController::class, 'resendOtp'])->name('register.otp.resend');
Route::get('/register/google', [AuthController::class, 'redirectToGoogle'])->name('register.google');
Route::get('/register/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('register.google.callback');
Route::get('/login/google', [AuthController::class, 'redirectToGoogleLogin'])->name('login.google');
Route::get('/login/google/callback', [AuthController::class, 'handleGoogleLoginCallback'])->name('login.google.callback');

// Lupa Password (OTP)
Route::get('/forgot-password', function () {
    return view('auth.forgot-password');
})->middleware('guest')->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'sendResetOtp'])->middleware('guest')->name('password.email');
Route::get('/reset-password-otp', function () {
    if (!session()->has('reset_email')) {
        return redirect()->route('password.request');
    }
    return view('auth.reset-password-otp');
})->middleware('guest')->name('password.reset.otp');
Route::post('/reset-password-otp', [AuthController::class, 'verifyResetOtp'])->middleware('guest')->name('password.verify');
Route::get('/reset-password-baru', function () {
    if (!session()->has('reset_otp_verified')) {
        return redirect()->route('password.request');
    }
    return view('auth.reset-password-baru');
})->middleware('guest')->name('password.reset.new');
Route::post('/reset-password-baru', [AuthController::class, 'updatePassword'])->middleware('guest')->name('password.update');

// Pendaftaran Event & Tiket
Route::get('/event/{slug}/daftar', [EventController::class, 'konfirmasiDaftar'])->name('event.daftar');
Route::post('/event/{slug}/daftar', [EventController::class, 'prosesDaftar'])->name('event.daftar.proses');

// Halaman Pendaftaran Berhasil/Gagal
Route::get('/event/{slug}/berhasil', function (string $slug) {
    $authUser = auth()->user();
    $role = $authUser?->role ?? session('user.role');
    if ($role !== 'peserta') {
        return redirect()->route('login');
    }

    $eventModel = \App\Models\Event::where('share_slug', $slug)->firstOrFail();
    $userId = $authUser?->id ?? session('user.id');

    $registration = $userId
        ? \App\Models\Registration::where('event_id', $eventModel->id)
            ->where('user_id', $userId)
            ->first()
        : null;

    $kode = $registration?->registration_code ?? session("pendaftaran.$slug");
    if (!$kode) {
        return redirect()->route('event.daftar', ['slug' => $slug]);
    }

    return view('pages.berhasil', [
        'slug' => $slug,
        'kode' => $kode,
        'eventModel' => $eventModel,
        'registration' => $registration,
    ]);
})->name('event.berhasil');

Route::get('/event/{slug}/gagal', function (string $slug) {
    if (session('user.role') !== 'peserta') return redirect()->route('login');
    return view('pages.gagal', ['slug' => $slug]);
})->name('event.gagal');

// Pembayaran Midtrans
Route::get('/pembayaran/{slug}', [EventController::class, 'halamanPembayaran'])->name('pembayaran');
Route::post('/pembayaran/selesai/{slug}', [EventController::class, 'simpanPendaftaranMidtrans'])->name('pembayaran.selesai');
Route::post('/pembayaran/webhook', [EventController::class, 'handleMidtransWebhook'])->name('pembayaran.webhook');

// Tiket Saya
Route::get('/tiket-saya', [RegistrationController::class, 'index'])->name('tiket.saya');
Route::get('/tiket-saya/{kode}', [RegistrationController::class, 'show'])->name('tiket.detail');

// Notifikasi & Akun
Route::middleware('auth')->group(function () {
    Route::get('/notifikasi', [NotificationController::class, 'index'])->name('notifikasi');
    Route::post('/notifikasi/tandai-semua', [NotificationController::class, 'tandaiSemua'])->name('notifikasi.tandai-semua');

    Route::get('/akun', [ProfileController::class, 'index'])->name('akun');
    Route::post('/akun', [ProfileController::class, 'update'])->name('akun.update');
    Route::post('/akun/atur-password', [ProfileController::class, 'setPassword'])->name('akun.set-password');
});

// Logout
Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('home');
})->name('logout');

// Admin
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/penyelenggara/{id}/berkas', [AdminDashboardController::class, 'review'])->whereNumber('id')->name('admin.organizers.review');
    Route::post('/admin/penyelenggara/{id}/setujui', [AdminDashboardController::class, 'approve'])->name('admin.organizers.approve');
    Route::post('/admin/penyelenggara/{id}/tolak', [AdminDashboardController::class, 'reject'])->name('admin.organizers.reject');

    Route::get('/admin/kegiatan', [AdminEventController::class, 'index'])->name('admin.events');
    Route::get('/admin/kegiatan/ekspor', [AdminEventController::class, 'export'])->name('admin.events.export');
    Route::get('/admin/kegiatan/{id}', [AdminEventController::class, 'show'])->whereNumber('id')->name('admin.events.show');
    Route::post('/admin/penyelenggara/{id}/status', [AdminEventController::class, 'updateHostStatus'])->whereNumber('id')->name('admin.hosts.status');

    Route::get('/admin/peserta', [AdminParticipantController::class, 'index'])->name('admin.participants');
    Route::post('/admin/peserta/{id}/blokir', [AdminParticipantController::class, 'block'])->whereNumber('id')->name('admin.participants.block');
    Route::post('/admin/peserta/{id}/buka-blokir', [AdminParticipantController::class, 'unblock'])->whereNumber('id')->name('admin.participants.unblock');

    Route::get('/admin/penyelenggara', [AdminHostController::class, 'index'])->name('admin.hosts');
    Route::post('/admin/penyelenggara/{id}/blokir', [AdminHostController::class, 'block'])->whereNumber('id')->name('admin.hosts.block');
    Route::post('/admin/penyelenggara/{id}/buka-blokir', [AdminHostController::class, 'unblock'])->whereNumber('id')->name('admin.hosts.unblock');

    Route::get('/admin/notifikasi', [AdminNotificationController::class, 'index'])->name('admin.notifications');
    Route::get('/admin/notifikasi/{id}/buka', [AdminNotificationController::class, 'open'])->whereNumber('id')->name('admin.notifications.open');
    Route::post('/admin/notifikasi/baca-semua', [AdminNotificationController::class, 'readAll'])->name('admin.notifications.readall');

    Route::get('/admin/pengumuman', [AdminBroadcastController::class, 'index'])->name('admin.broadcasts');
    Route::post('/admin/pengumuman/kirim', [AdminBroadcastController::class, 'send'])->name('admin.broadcasts.send');
    
    // Profil admin
    Route::get('/admin/profil', [AdminProfileController::class, 'index'])->name('admin.profile');
    Route::post('/admin/profil', [AdminProfileController::class, 'update'])->name('admin.profile.update');
    Route::post('/admin/profil/foto', [AdminProfileController::class, 'uploadPhoto'])->name('admin.profile.photo');
    Route::post('/admin/profil/foto/hapus', [AdminProfileController::class, 'removePhoto'])->name('admin.profile.photo.remove');
});

// DASBOR PENYELENGGARA
Route::middleware('auth')
    ->prefix('penyelenggara')
    ->name('penyelenggara.')
    ->group(function () {
        $hanyaHost = function () {
            return auth()->check()
                && in_array(auth()->user()->role, ['penyelenggara', 'organizer'], true);
        };

        // Dashboard
        Route::get('/dashboard', function () use ($hanyaHost) {
            abort_unless($hanyaHost(), 403);
            \App\Models\Event::syncExpiredEvents();
            return view('penyelenggara.dashboard-penyelenggara');
        })->name('dashboard');

        // Kegiatan Saya
        Route::get('/kegiatan', function () use ($hanyaHost) {
            abort_unless($hanyaHost(), 403);
            \App\Models\Event::syncExpiredEvents();

            // Ambil event milik penyelenggara yang login
            $events = \App\Models\Event::where('organizer_id', auth()->id())
                ->orderBy('created_at', 'desc')
                ->get();

            return view('penyelenggara.kegiatan-saya', compact('events'));
        })->name('kegiatan');

        // Form Buat Kegiatan
        Route::get('/kegiatan-baru', function () use ($hanyaHost) {
            abort_unless($hanyaHost(), 403);

            // Cek status verifikasi
            $status = auth()->user()->organizerProfile->verification_status ?? 'pending';
            if ($status !== 'terverifikasi') {
                return redirect()->route('penyelenggara.dashboard')
                    ->with('error', 'Akun kamu belum diverifikasi oleh Admin. Kamu belum bisa membuat event.');
            }

            return view('penyelenggara.kegiatan-baru');
        })->name('kegiatan-baru');

        // Proses Publish Kegiatan (pakai Controller BE)
        Route::post('/kegiatan-baru', [\App\Http\Controllers\Penyelenggara\KegiatanController::class, 'store'])->name('kegiatan.simpan');

        // ===== PESERTA PER KEGIATAN & REKAP ABSENSI =====
        Route::get('/kegiatan/{slug}/peserta', [\App\Http\Controllers\Penyelenggara\KegiatanController::class, 'peserta'])->name('kegiatan.peserta');
        Route::get('/kegiatan/{slug}/rekap', [\App\Http\Controllers\Penyelenggara\KegiatanController::class, 'rekap'])->name('kegiatan.rekap');
        Route::get('/kegiatan/{slug}/rekap/ekspor', [\App\Http\Controllers\Penyelenggara\KegiatanController::class, 'eksporRekap'])->name('kegiatan.rekap.ekspor');

        // DETAIL KEGIATAN PENYELENGGARA
        Route::get('/kegiatan/{slug}', function ($slug) use ($hanyaHost) {
            abort_unless($hanyaHost(), 403);
            \App\Models\Event::syncExpiredEvents();
            $event = \App\Models\Event::where('share_slug', $slug)->firstOrFail();
            return view('penyelenggara.detail-penyelenggara', [
                'kegiatan' => $event,
            ]);
        })->name('kegiatan.detail');

        Route::get('/kegiatan/{slug}/edit', [\App\Http\Controllers\Penyelenggara\KegiatanController::class, 'edit'])->name('kegiatan.edit');
        Route::put('/kegiatan/{slug}', [\App\Http\Controllers\Penyelenggara\KegiatanController::class, 'update'])->name('kegiatan.update');

        // Kelola Peserta (dari menu navbar)
        Route::get('/kelola-peserta', [\App\Http\Controllers\Penyelenggara\KegiatanController::class, 'kelolaPeserta'])->name('peserta');

        // Tambahkan Route untuk tombol "Tandai Hadir" (AJAX)
        Route::post('/kegiatan/absen/{id}', [\App\Http\Controllers\Penyelenggara\KegiatanController::class, 'absenkan'])->name('kegiatan.absen');

        // Tambahkan Route untuk tombol "Batalkan Absen" (AJAX)
        Route::post('/kegiatan/batal-absen/{id}', [\App\Http\Controllers\Penyelenggara\KegiatanController::class, 'batalkanAbsen'])->name('kegiatan.batal-absen');

        // Kirim Pengingat Acara ke Peserta (Website & Email)
        Route::post('/kegiatan/{slug}/ingatkan', [\App\Http\Controllers\Penyelenggara\KegiatanController::class, 'ingatkanPeserta'])->name('kegiatan.ingatkan');

        // Tandai Kegiatan Selesai
        Route::post('/kegiatan/{slug}/selesai', [\App\Http\Controllers\Penyelenggara\KegiatanController::class, 'selesaikan'])->name('kegiatan.selesai');

        // Hapus Kegiatan
        Route::delete('/kegiatan/{slug}', [\App\Http\Controllers\Penyelenggara\KegiatanController::class, 'destroy'])->name('kegiatan.hapus');

        // Halaman Pendapatan & Penarikan Dana
        Route::get('/pendapatan', [\App\Http\Controllers\Penyelenggara\PendapatanController::class, 'index'])->name('pendapatan');
        Route::post('/pendapatan/tarik', [\App\Http\Controllers\Penyelenggara\PendapatanController::class, 'tarikDana'])->name('pendapatan.tarik');
        // Akun Penyelenggara
        Route::get('/akun', [\App\Http\Controllers\Penyelenggara\KegiatanController::class, 'akun'])->name('akun');
        Route::post('/akun', [\App\Http\Controllers\Penyelenggara\KegiatanController::class, 'updateProfil'])->name('akun.update');

        // Notifikasi Penyelenggara
        Route::get('/notifikasi', [\App\Http\Controllers\Penyelenggara\KegiatanController::class, 'notifikasi'])->name('notifikasi');
       
        // TAMBAHKAN INI:
        Route::post('/notifikasi/baca-semua', [\App\Http\Controllers\Penyelenggara\KegiatanController::class, 'bacaSemuaNotifikasi'])->name('notifikasi.baca-semua');
    });

    // ==========================================
    // MODE UJI COBA (PROTOTYPE) - TANPA BE
    // ==========================================
    Route::prefix('demo')->name('demo.')->middleware('demo.access')->group(function () {
        Route::get('/', [PrototypeController::class, 'index'])->name('index');

        // ===== PESERTA =====
        Route::prefix('peserta')->name('peserta.')->group(function () {
            Route::get('/beranda', [PrototypeController::class, 'pesertaBeranda'])->name('beranda');
            Route::get('/jelajah', [PrototypeController::class, 'pesertaJelajah'])->name('jelajah');
            Route::get('/event/{slug}', [PrototypeController::class, 'pesertaDetail'])->name('detail');
            Route::get('/event/{slug}/konfirmasi', [PrototypeController::class, 'pesertaKonfirmasi'])->name('konfirmasi');
            Route::get('/event/{slug}/pembayaran', [PrototypeController::class, 'pesertaPembayaran'])->name('pembayaran');
            Route::get('/event/{slug}/berhasil', [PrototypeController::class, 'pesertaBerhasil'])->name('berhasil');
            Route::get('/tiket-saya', [PrototypeController::class, 'pesertaTiketSaya'])->name('tiket-saya');
            Route::get('/tiket-saya/{kode}', [PrototypeController::class, 'pesertaDetailTiket'])->name('detail-tiket');
            Route::get('/notifikasi', [PrototypeController::class, 'pesertaNotifikasi'])->name('notifikasi');
            Route::get('/akun', [PrototypeController::class, 'pesertaAkun'])->name('akun');
            Route::get('/event/{slug}/berhasil', [PrototypeController::class, 'pesertaBerhasil'])->name('berhasil');
            Route::get('/event/{slug}/gagal', [PrototypeController::class, 'pesertaGagal'])->name('gagal');
        });

        // ===== PENYELENGGARA =====
        Route::prefix('penyelenggara')->name('penyelenggara.')->group(function () {
            Route::get('/dashboard', [PrototypeController::class, 'penyelenggaraDashboard'])->name('dashboard');
            Route::get('/kegiatan', [PrototypeController::class, 'penyelenggaraKegiatan'])->name('kegiatan');
            Route::get('/kegiatan-baru', [PrototypeController::class, 'penyelenggaraKegiatanBaru'])->name('kegiatan-baru');
            Route::get('/kegiatan/{slug}/detail', [PrototypeController::class, 'penyelenggaraDetailKegiatan'])->name('detail-kegiatan');
            Route::get('/kegiatan/{slug}/peserta', [PrototypeController::class, 'penyelenggaraKelolaPeserta'])->name('kelola-peserta');
            Route::get('/akun', [PrototypeController::class, 'penyelenggaraAkun'])->name('akun');
            Route::get('/notifikasi', [PrototypeController::class, 'penyelenggaraNotifikasi'])->name('notifikasi');
            Route::get('/penyelenggara/kegiatan/{slug}/edit', [PrototypeController::class, 'penyelenggaraEditKegiatan'])->name('edit-kegiatan');
        });

        // ===== ADMIN =====
        Route::prefix('admin')->name('admin.')->group(function () {
            Route::get('/dashboard', [PrototypeController::class, 'adminDashboard'])->name('dashboard');
            Route::get('/kegiatan', [PrototypeController::class, 'adminKegiatan'])->name('kegiatan');
            Route::get('/peserta', [PrototypeController::class, 'adminPeserta'])->name('peserta');
            Route::get('/penyelenggara', [PrototypeController::class, 'adminPenyelenggara'])->name('penyelenggara');
            Route::get('/notifikasi', [PrototypeController::class, 'adminNotifikasi'])->name('notifikasi');
            Route::get('/profil', [PrototypeController::class, 'adminProfil'])->name('profil');
            Route::get('/event/{id}', [PrototypeController::class, 'adminDetailKegiatan'])->name('event-detail');
            Route::get('/organizer-review/{id}', [PrototypeController::class, 'adminOrganizerReview'])->name('organizer-review'); 
            });
            });
            // Kebijakan Privasi, Syarat Ketentuan, & FAQ
Route::view('/kebijakan-privasi', 'legal.privacy')->name('privacy');
Route::view('/syarat-ketentuan', 'legal.terms')->name('terms');
Route::view('/faq', 'legal.faq')->name('faq');