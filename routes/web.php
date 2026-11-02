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
            abort_unless($hanyaHost(), 403);

            $data = $request->validate([
                'judul' => 'required|string|max:80',
                'deskripsi' => 'nullable|string|max:2000',
                'banner' => 'required|image|mimes:png,jpg,jpeg,webp|max:5120',
                'format_kegiatan' => 'required|in:offline,online',
                'lokasi' => 'required|string|max:255',
                'tanggal' => 'required|date',
                'waktu_mulai' => 'required|date_format:H:i',
                'waktu_selesai' => 'required|date_format:H:i|after:waktu_mulai',
                'visibilitas' => 'required|in:publik,privat',
                'biaya' => 'required|in:gratis,berbayar',
                'harga' => 'nullable|required_if:biaya,berbayar|numeric|min:1000',
                'kuota' => 'required|integer|min:1',
                'kategori' => 'required|string|max:100',
                'penyelenggara' => 'required|string|max:150',
                'whatsapp' => 'required|string|max:20',
                'sosmed' => 'nullable|string|max:255',
                'tutup' => 'required|date|before_or_equal:tanggal',

                'agenda' => 'nullable|array',
                'agenda.*.waktu' => 'nullable|string|max:50',
                'agenda.*.judul' => 'nullable|string|max:150',
                'agenda.*.deskripsi' => 'nullable|string|max:500',

                'pembicara' => 'nullable|array',
                'pembicara.*.nama' => 'nullable|string|max:150',
                'pembicara.*.jabatan' => 'nullable|string|max:150',
                'pembicara.*.bio' => 'nullable|string|max:500',
                'pembicara.*.foto' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:5120',

                'perlengkapan' => 'nullable|array',
                'perlengkapan.*.nama' => 'nullable|string|max:150',
                'perlengkapan.*.ket' => 'nullable|string|max:500',
            ]);

            // Simpan banner ke storage/app/public/kegiatan
            $bannerPath = $request->file('banner')->store('kegiatan', 'public');

            // Gabungkan tanggal dan jam mulai
            $tanggalMulai = \Illuminate\Support\Carbon::parse(
                $data['tanggal'] . ' ' . $data['waktu_mulai']
            );

            $tanggalSelesai = \Illuminate\Support\Carbon::parse(
                $data['tanggal'] . ' ' . $data['waktu_selesai']
            );

            // Siapkan agenda agar cocok dengan halaman detail
            $agenda = collect($data['agenda'] ?? [])
                ->filter(fn ($item) => !empty($item['judul']))
                ->map(fn ($item) => [
                    'jam' => $item['waktu'] ?? '-',
                    'judul' => $item['judul'],
                    'desc' => $item['deskripsi'] ?? '',
                ])
                ->values()
                ->all();

            // Simpan foto pembicara dan susun datanya
            $pembicara = [];

            foreach ($data['pembicara'] ?? [] as $index => $item) {
                if (empty($item['nama'])) {
                    continue;
                }

                $fotoPath = null;

                if ($request->hasFile("pembicara.$index.foto")) {
                    $fotoPath = $request
                        ->file("pembicara.$index.foto")
                        ->store('pembicara', 'public');
                }

                $pembicara[] = [
                    'nama' => $item['nama'],
                    'foto' => $fotoPath,
                    'peran' => $item['jabatan'] ?? '',
                    'desc' => $item['bio'] ?? '',
                ];
            }

            // Data perlengkapan
            $perlengkapan = collect($data['perlengkapan'] ?? [])
                ->filter(fn ($item) => !empty($item['nama']))
                ->map(fn ($item) => [
                    'nama' => $item['nama'],
                    'ket' => $item['ket'] ?? '',
                ])
                ->values()
                ->all();

            $slugDasar = \Illuminate\Support\Str::slug($data['judul']);
            $slug = $slugDasar . '-' . \Illuminate\Support\Str::lower(
                \Illuminate\Support\Str::random(8)
            );

            // Struktur data yang digunakan bersama oleh card dan detail
            $kegiatan = [
                'slug' => $slug,
                'judul' => $data['judul'],
                'deskripsi' => $data['deskripsi'],
                'gambar' => $bannerPath,
                'kategori' => $data['kategori'],
                'format_kegiatan' => $data['format_kegiatan'],
                'visibilitas' => $data['visibilitas'],
                'lokasi' => $data['lokasi'],
                'tanggal_iso' => $data['tanggal'],
                'tanggal' => \Illuminate\Support\Carbon::parse($data['tanggal'])
                    ->locale('id')
                    ->translatedFormat('l, d F Y'),
                'jam' => $data['waktu_mulai'] . ' WIB',
                'waktu_selesai' => $data['waktu_selesai'],
                'start_at' => $tanggalMulai->toDateTimeString(),
                'end_at' => $tanggalSelesai->toDateTimeString(),
                'biaya' => $data['biaya'],
                'harga' => $data['biaya'] === 'gratis' ? 0 : (int) $data['harga'],
                'harga_teks' => $data['biaya'] === 'gratis'
                    ? 'Gratis (Rp 0)'
                    : 'Rp ' . number_format((int) $data['harga'], 0, ',', '.') . ' / tiket',
                'kuota' => (int) $data['kuota'],
                'terdaftar' => 0,
                'hadir' => 0,
                'sisa_slot' => (int) $data['kuota'],
                'persentase' => 0,
                'penyelenggara' => $data['penyelenggara'],
                'whatsapp' => $data['whatsapp'],
                'sosmed' => $data['sosmed'] ?? '',
                'tutup' => $data['tutup'],
                'agenda' => $agenda,
                'pembicara' => $pembicara,
                'perlengkapan' => $perlengkapan,
                'status' => 'aktif',
            ];

            $daftarKegiatan = session('kegiatan_baru', []);

            $daftarKegiatan[] = $kegiatan;

            session(['kegiatan_baru' => $daftarKegiatan]);

            return redirect()
                ->route('penyelenggara.kegiatan')
                ->with('sukses', 'Kegiatan berhasil dipublikasikan!');
        })->name('kegiatan.simpan');

                        // ROUTE UNTUK EDIT KEGIATAN
        Route::get('/kegiatan/{slug}/edit', function ($slug) use ($hanyaHost) {
            abort_unless($hanyaHost(), 403);

            $semuaKegiatan = collect(session('kegiatan_baru', []))
                ->merge(session('kegiatan_dummy', []));

            $kegiatan = $semuaKegiatan->first(
                fn ($item) => ($item['slug'] ?? null) === $slug
            );

            if (!$kegiatan) {
                $kegiatan = [
                    'slug' => $slug,
                    'judul' => 'Contoh Kegiatan (Data Belum Tersambung)',
                    'deskripsi' => 'Ini adalah data contoh karena event ini hanya dummy.',
                    'kategori' => 'Kreatif & Desain',
                    'lokasi' => 'Jakarta',
                    'tanggal_iso' => date('Y-m-d'),
                    'waktu_mulai' => '10:00',
                    'waktu_selesai' => '12:00',
                    'visibilitas' => 'publik',
                    'format_kegiatan' => 'offline',
                    'biaya' => 'gratis',
                    'harga' => 0,
                    'kuota' => 50,
                    'penyelenggara' => 'Penyelenggara',
                    'whatsapp' => '08123456789',
                    'tutup' => date('Y-m-d'),
                ];
            }

            return view('penyelenggara.edit-kegiatan', [
                'kegiatan' => $kegiatan
            ]);
        })->name('kegiatan.edit');


        //  PROSES UPDATE
        Route::put('/kegiatan/{slug}/update', function (Request $request, $slug) use ($hanyaHost) {
            abort_unless($hanyaHost(), 403);

            $daftarKegiatan = session('kegiatan_baru', []);
            $ketemu = false;

            foreach ($daftarKegiatan as &$kegiatan) {
                if ($kegiatan['slug'] === $slug) {
                    $kegiatan['judul'] = $request->judul;
                    $kegiatan['deskripsi'] = $request->deskripsi;
                    $kegiatan['lokasi'] = $request->lokasi;
                    $ketemu = true;
                    break;
                }
            }

            session(['kegiatan_baru' => $daftarKegiatan]);

            return redirect()->route('penyelenggara.kegiatan')
                ->with('sukses', 'Perubahan kegiatan berhasil disimpan!');
        })->name('kegiatan.update');


        // DETAIL KEGIATAN PENYELENGGARA
        Route::get('/kegiatan/{slug}', function ($slug) use ($hanyaHost) {
            abort_unless($hanyaHost(), 403);

            $daftarKegiatan = session('kegiatan_baru', []);
            $daftarDummy = session('kegiatan_dummy', []);

            $semuaKegiatan = collect($daftarKegiatan)->merge($daftarDummy);

            $kegiatan = $semuaKegiatan->first(function ($item) use ($slug) {
                return ($item['slug'] ?? null) === $slug;
            });

            if (!$kegiatan) {
                abort(404, 'Data kegiatan tidak ditemukan di session.');
            }

            return view('penyelenggara.detail-penyelenggara', [
                'kegiatan' => $kegiatan,
                'agenda' => $kegiatan['agenda'] ?? [],
                'pembicara' => $kegiatan['pembicara'] ?? [],
            ]);

        })->name('kegiatan.detail');

            Route::get('/kegiatan/{slug}/peserta', function ($slug) use ($hanyaHost) {
    abort_unless($hanyaHost(), 403);

    $daftarKegiatan = session('kegiatan_baru', []);
    $daftarDummy = session('kegiatan_dummy', []);
    $kegiatan = collect($daftarKegiatan)->merge($daftarDummy)->first(fn($item) => ($item['slug'] ?? null) === $slug);

    if (!$kegiatan) {
        $kegiatan = [
            'slug' => $slug,
            'judul' => 'Kegiatan (Data Belum Tersambung)',
            'terdaftar' => 0,
            'kuota' => 0,
            'hadir' => 0,
            'harga' => 0,
            'harga_teks' => 'Gratis',
        ];
    }

    return view('penyelenggara.absen-peserta', ['kegiatan' => $kegiatan]); 
})->name('kegiatan.peserta');
    }); 