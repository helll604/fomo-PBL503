<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\OrganizerRegisterController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminEventController;
use App\Http\Controllers\AdminParticipantController;
use App\Http\Controllers\AdminHostController; 
use App\Http\Controllers\AdminNotificationController;
use App\Http\Controllers\AdminProfileController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;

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

// Autentikasi
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');

// Route::view('/register', 'auth.role')->name('register');
// Route::view('/register', 'auth.role')->name('register.role');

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

Route::get('/register/google', [AuthController::class, 'redirectToGoogle'])->name('register.google');
Route::get('/register/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('register.google.callback');

Route::get('/register/otp', [AuthController::class, 'showOtp'])->name('register.otp');
Route::post('/register/otp/verify', [AuthController::class, 'verifyOtp'])->name('register.otp.verify');
Route::post('/register/otp/resend', [AuthController::class, 'resendOtp'])->name('register.otp.resend');

// Pendaftaran Event & Tiket
Route::get('/event/{slug}/daftar', [EventController::class, 'konfirmasiDaftar'])->name('event.daftar');
Route::post('/event/{slug}/daftar', [EventController::class, 'prosesDaftar'])->name('event.daftar.proses');

// Halaman Pendaftaran Berhasil/Gagal
Route::get('/event/{slug}/berhasil', function (string $slug) {
    if (session('user.role') !== 'peserta') return redirect()->route('login');
    $kode = session("pendaftaran.$slug");
    if (!$kode) return redirect()->route('event.daftar', ['slug' => $slug]);
    return view('pages.berhasil', ['slug' => $slug, 'kode' => $kode]);
})->name('event.berhasil');

Route::get('/event/{slug}/gagal', function (string $slug) {
    if (session('user.role') !== 'peserta') return redirect()->route('login');
    return view('pages.gagal', ['slug' => $slug]);
})->name('event.gagal');

// Pembayaran Midtrans
Route::get('/pembayaran/{slug}', [EventController::class, 'halamanPembayaran'])->name('pembayaran');
Route::post('/pembayaran/selesai/{slug}', [EventController::class, 'simpanPendaftaranMidtrans'])->name('pembayaran.selesai');

// Tiket Saya
Route::get('/tiket-saya', [RegistrationController::class, 'index'])->name('tiket.saya');
Route::get('/tiket-saya/{kode}', [RegistrationController::class, 'show'])->name('tiket.detail');

// Notifikasi & Akun
Route::middleware('auth')->group(function () {
    // Notifikasi
    Route::get('/notifikasi', [NotificationController::class, 'index'])->name('notifikasi');
    Route::post('/notifikasi/tandai-semua', function (Request $request) {
        return redirect()->route('notifikasi', ['filter' => $request->input('filter', 'semua')]);
    })->name('notifikasi.tandai-semua');

    // Akun
    Route::get('/akun', fn () => view('pages.pengaturan-akun'))->name('akun');
    Route::post('/akun', function () {
        return redirect()->route('akun')->with('sukses', 'Perubahan berhasil disimpan.');
    })->name('akun.update');
    Route::get('/akun', [\App\Http\Controllers\ProfileController::class, 'index'])->name('akun');
    Route::post('/akun', [\App\Http\Controllers\ProfileController::class, 'update'])->name('akun.update');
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

    /* Kelola penyelenggara */
    Route::get('/admin/penyelenggara', [AdminHostController::class, 'index'])->name('admin.hosts');
    Route::post('/admin/penyelenggara/{id}/blokir', [AdminHostController::class, 'block'])->whereNumber('id')->name('admin.hosts.block');
    Route::post('/admin/penyelenggara/{id}/buka-blokir', [AdminHostController::class, 'unblock'])->whereNumber('id')->name('admin.hosts.unblock');

    /* Notifikasi admin */
    Route::get('/admin/notifikasi', [AdminNotificationController::class, 'index'])->name('admin.notifications');
    Route::get('/admin/notifikasi/{id}/buka', [AdminNotificationController::class, 'open'])->whereNumber('id')->name('admin.notifications.open');
    Route::post('/admin/notifikasi/baca-semua', [AdminNotificationController::class, 'readAll'])->name('admin.notifications.readall');

    /* Profil admin */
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
            return view('penyelenggara.dashboard-penyelenggara');
        })->name('dashboard');

        // Kegiatan Saya
        Route::get('/kegiatan', function () use ($hanyaHost) {
            abort_unless($hanyaHost(), 403);
            return view('penyelenggara.kegiatan-saya');
        })->name('kegiatan');

        // Form Buat Kegiatan
        Route::get('/kegiatan-baru', function () use ($hanyaHost) {
            abort_unless($hanyaHost(), 403);
            return view('penyelenggara.kegiatan-baru');
        })->name('kegiatan-baru');

        // Proses Publish Kegiatan
        Route::post('/kegiatan-baru', function (Request $request) use ($hanyaHost) {
            // ISI LAMA KAMU, JANGAN DIHAPUS
        })->name('kegiatan.simpan');

        // Edit Kegiatan
        Route::get('/kegiatan/{slug}/edit', function ($slug) use ($hanyaHost) {
            abort_unless($hanyaHost(), 403);
            $daftarKegiatan = session('kegiatan_baru', []);
            $daftarDummy    = session('kegiatan_dummy', []);

            $kegiatan = collect($daftarKegiatan)
                ->merge($daftarDummy)
                ->first(fn ($item) => ($item['slug'] ?? null) === $slug);

            if (! $kegiatan) {
                $kegiatan = [
                    'slug'        => $slug,
                    'judul'       => 'Kegiatan (Data Belum Tersambung)',
                    'deskripsi'   => '',
                    'kategori'    => 'Kreatif & Gaya Hidup',
                    'harga'       => 0,
                    'kuota'       => 0,
                    'lokasi'      => '',
                    'tanggal_iso' => '',
                    'format'      => 'offline',
                    'gambar'      => '',
                ];
            }

            return view('penyelenggara.edit-kegiatan', ['kegiatan' => $kegiatan]);
        })->name('kegiatan.edit');

        // Proses Update
        Route::put('/kegiatan/{slug}/update', function (Request $request, $slug) use ($hanyaHost) {
            abort_unless($hanyaHost(), 403);

            return redirect()
                ->route('penyelenggara.kegiatan')
                ->with('sukses', 'Kegiatan berhasil diperbarui.');
        })->name('kegiatan.update');

        // ===== PESERTA PER KEGIATAN (BARU) =====
        Route::get('/kegiatan/{slug}/peserta', function ($slug) use ($hanyaHost) {
            abort_unless($hanyaHost(), 403);

            $dummy = [
                'meetup-komunitas-kreatif-sesi-kolaborasi-portofolio-review' => [
                    'judul'     => 'Meetup Komunitas Kreatif: Sesi Kolaborasi & Portofolio Review',
                    'tanggal'   => 'Sabtu, 4 Okt 2025',
                    'waktu'     => 'Sabtu, 4 Okt 2025 • Kroma Creative Hub, Jakarta',
                    'kuota'     => 50,
                ],
                'malam-musik-komunitas-intimate-acoustic-session' => [
                    'judul'     => 'Malam Musik Komunitas: Intimate Acoustic Session',
                    'tanggal'   => 'Jumat, 10 Okt 2025',
                    'waktu'     => 'Jumat, 10 Okt 2025 • The Hearthside Space, Jakarta',
                    'kuota'     => 50,
                ],
                'festival-kopi-sesi-diskusi-desain-grafis-senja' => [
                    'judul'     => 'Festival Kopi & Sesi Diskusi Desain Grafis Senja',
                    'tanggal'   => 'Minggu, 26 Okt 2025',
                    'waktu'     => 'Minggu, 26 Okt 2025 • Taman Literasi, Blok M',
                    'kuota'     => 40,
                ],
            ];

            $baru = collect(session('kegiatan_baru', []))->firstWhere('slug', $slug);

            if ($baru) {
                $kegiatan = [
                    'judul'   => $baru['judul'],
                    'tanggal' => $baru['tanggal'] ?? '-',
                    'waktu'   => ($baru['tanggal'] ?? '-') . ' • ' . ($baru['lokasi'] ?? '-'),
                    'kuota'   => $baru['kuota'] ?? 0,
                ];
                $peserta = []; // kegiatan baru belum ada peserta
            } else {
                abort_unless(isset($dummy[$slug]), 404);
                $kegiatan = $dummy[$slug];
                $peserta  = null; // null = pakai peserta dummy di view
            }

            return view('penyelenggara.kelola-peserta', compact('kegiatan', 'peserta'));
        })->name('kegiatan.peserta');

        // Detail Kegiatan
        Route::get('/kegiatan/{slug}', function ($slug) use ($hanyaHost) {
            // ISI LAMA KAMU, JANGAN DIHAPUS
        })->name('kegiatan.detail');

        // Kelola Peserta (dari menu navbar)
        Route::get('/kelola-peserta', function () use ($hanyaHost) {
            abort_unless($hanyaHost(), 403);
            return view('penyelenggara.kelola-peserta');
        })->name('peserta');

        // Akun Penyelenggara
        Route::get('/akun', function () use ($hanyaHost) {
            abort_unless($hanyaHost(), 403);
            return view('penyelenggara.akun-penyelenggara');
        })->name('akun');
        Route::post('/akun', [\App\Http\Controllers\ProfileController::class, 'update'])->name('akun.update');
    
        // Notifikasi Penyelenggara
        Route::get('/notifikasi', function () use ($hanyaHost) {
        abort_unless($hanyaHost(), 403);
        return view('penyelenggara.notifikasi-penyelenggara');
        })->name('notifikasi');
        });