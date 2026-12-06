<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\OrganizerProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Mail;
use App\Mail\OtpMail;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $request->merge([
            'email' => mb_strtolower(trim((string) $request->input('email', ''))),
        ]);

        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

            if (Auth::attempt($credentials)) {
                $request->session()->regenerate();

                $user = Auth::user();

            if ($user->status !== 'aktif') {
                Auth::logout();

                return back()->withErrors([
                    'email' => 'Akun kamu sedang diblokir.',
                ])->onlyInput('email');
            }

            $request->session()->put('user', [
                'id' => $user->id,
                'nama' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
            ]);

            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }
            return redirect()->route('home');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    public function register(Request $request): RedirectResponse
    {
        $request->merge([
            'email' => mb_strtolower(trim((string) $request->input('email', ''))),
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'string',
                'email:rfc',
                'regex:/^[^@\s]+@[^@\s.]+(\.[^@\s.]+)+$/',
                'regex:/\.[a-zA-Z]{2,}$/',
                'max:255',
                'unique:users,email',
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'regex:/[a-z]/',
                'regex:/[A-Z]/',
                'regex:/[0-9]/',
                'regex:/[^A-Za-z0-9]/',
            ],

            'role' => ['required', 'in:peserta,penyelenggara'],
        ], [
            'name.required' => 'Nama pengguna wajib diisi.',
            'name.max' => 'Nama pengguna maksimal 255 karakter.',

            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email maksimal 255 karakter.',
            'email.unique' => 'Email ini sudah terdaftar.',

            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.regex' => 'Password harus mengandung huruf besar, huruf kecil, angka, dan simbol.',

            'role.required' => 'Silakan pilih role terlebih dahulu.',
            'role.in' => 'Role tidak valid.',
        ]);

        
        $otp = (string) random_int(100000, 999999);

        $request->session()->put('registration_data', [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
        ]);

        $request->session()->put('registration_otp', Hash::make($otp));
        $request->session()->put(
            'registration_otp_expires',
            now()->addMinutes(5)->timestamp
        );
       
        try {
            Mail::to($validated['email'])->send(new OtpMail($otp, $validated['name']));
        } catch (\Throwable $e) {
            report($e);

            return back()
                ->withInput($request->only('name', 'email', 'role'))
                ->withErrors([
                    'email' => $this->formatMailErrorMessage($e),
                ]);
        }

        return redirect()->route('register.otp')
            ->with('success', 'OTP sudah dikirim. Periksa Inbox atau folder Spam email kamu.');
            
    }

    public function showOtp(Request $request): RedirectResponse|\Illuminate\Contracts\View\View
    {
        if (!$request->session()->has('registration_data')) {
            return redirect()->route('register.role')
                ->withErrors(['email' => 'Silakan isi form pendaftaran terlebih dahulu.']);
        }

        return view('auth.otp', [
            'email' => $request->session()->get('registration_data.email'),
        ]);
    }

        public function verifyOtp(Request $request): RedirectResponse
    {
        $data = $request->session()->get('registration_data');
        $hashedOtp = $request->session()->get('registration_otp');
        $expires = $request->session()->get('registration_otp_expires');

        if (!$data || !$hashedOtp || !$expires) {
            return redirect()->route('register.role')
                ->withErrors(['email' => 'Sesi OTP tidak ditemukan. Silakan daftar kembali.']);
        }

        $request->validate([
            'otp' => ['required', 'digits:6'],
        ], [
            'otp.required' => 'Masukkan kode OTP.',
            'otp.digits' => 'Kode OTP harus terdiri dari 6 digit.',
        ]);

        if (now()->timestamp > $expires) {
            return back()->withErrors([
                'otp' => 'Kode OTP sudah kedaluwarsa. Silakan kirim ulang.',
            ]);
        }

        if (!Hash::check($request->otp, $hashedOtp)) {
            return back()->withErrors([
                'otp' => 'Kode OTP salah.',
            ]);
        }

        // Buat user baru
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => $data['role'],
            'status' => 'aktif',
            'google_id' => $data['google_id'] ?? null,
        ]);

        // Buat profil penyelenggara jika role-nya penyelenggara
        if ($data['role'] === 'penyelenggara') {
            \App\Models\OrganizerProfile::create([
                'user_id'             => $user->id,
                'organization_name'   => $data['organization_name'] ?? $user->name,
                'pic_name'            => $data['pic_name'] ?? $user->name,
                'whatsapp'            => $data['whatsapp'] ?? '-',
                'address'             => $data['address'] ?? '-',
                'bank_type'           => $data['bank_type'] ?? '-',
                'bank_account'        => $data['bank_account'] ?? '-',
                'account_name'        => $data['account_name'] ?? $user->name,
                'verification_status' => 'pending', 
            ]);
        }

        // Hapus session registrasi
        $request->session()->forget([
            'registration_data',
            'registration_otp',
            'registration_otp_expires',
        ]);

        // ==========================================
        // BAGIAN YANG DIUBAH: LANGSUNG LOGIN OTOMATIS
        // ==========================================
        Auth::login($user);
        $request->session()->regenerate();

        // Simpan data user ke session (sesuai format di method login)
        $request->session()->put('user', [
            'id' => $user->id,
            'nama' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
        ]);

        // Redirect sesuai role
        if ($data['role'] === 'penyelenggara') {
            return redirect()->route('register.success')
                ->with('success', 'Verifikasi berhasil! Akun penyelenggara kamu sudah dibuat.');
        }

        return redirect()->route('home')
            ->with('success', 'Verifikasi berhasil! Selamat datang di FOMO.');
    }

    public function redirectToGoogle(Request $request)
    {
        $role = $request->query('role', 'peserta');

        if (!in_array($role, ['peserta', 'penyelenggara'], true)) {
            $role = 'peserta';
        }

        if ($hostRedirect = $this->redirectToConfiguredGoogleHost($request)) {
            return $hostRedirect;
        }

        session([
            'google_auth_intent' => 'register',
            'google_register_role' => $role,
        ]);

        Log::info('Google OAuth redirect', [
            'session_id' => session()->getId(),
            'intent' => 'register',
            'role' => session('google_register_role'),
        ]);

        return Socialite::driver('google')
            ->scopes(['openid', 'email', 'profile'])
            ->redirect();
    }

    public function handleGoogleCallback(Request $request): RedirectResponse
    {
        $intent = session()->pull('google_auth_intent', 'register');
        $role = session('google_register_role', 'peserta');

        if (!in_array($role, ['peserta', 'penyelenggara'], true)) {
            $role = 'peserta';
        }

        try {
            try {
                $googleUser = Socialite::driver('google')->user();
            } catch (\Laravel\Socialite\Two\InvalidStateException $e) {
                Log::warning('Google OAuth state mismatch, falling back to stateless callback.');
                $googleUser = Socialite::driver('google')->stateless()->user();
            }

            $email = mb_strtolower(trim((string) $googleUser->getEmail()));
            $googleId = $googleUser->getId();
            $googleData = $googleUser->user;

            if (!$email || !$googleId || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                return redirect()->route($intent === 'login' ? 'login' : 'register.role')
                    ->withErrors(['email' => 'Email Google tidak valid.']);
            }

            // Cek email terverifikasi dari Google
            $emailVerified = $googleData['email_verified'] ?? false;
            $isVerified = in_array($emailVerified, [true, 1, 'true', '1', 'True', 'TRUE'], true);

            if (!$isVerified) {
                return redirect()->route($intent === 'login' ? 'login' : 'register.role')
                    ->withErrors(['email' => 'Email Google belum terverifikasi.']);
            }

            // 1. CEK APAKAH USER SUDAH TERDAFTAR
            $user = User::where('email', $email)->first();

            if ($intent === 'login') {
                if (!$user) {
                    return redirect()->route('register.role')
                        ->withErrors(['email' => 'Akun Google ini belum terdaftar. Silakan pilih role dan daftar terlebih dahulu.']);
                }

                if ($user->status !== 'aktif') {
                    return redirect()->route('login')
                        ->withErrors(['email' => 'Akun kamu sedang diblokir.']);
                }

                if (!$user->google_id) {
                    $user->update(['google_id' => $googleId]);
                }

                Auth::login($user);
                $request->session()->regenerate();

                $request->session()->put('user', [
                    'id' => $user->id,
                    'nama' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                ]);

                if ($user->role === 'admin') {
                    return redirect()->route('admin.dashboard');
                }
                if (in_array($user->role, ['penyelenggara', 'organizer'], true)) {
                    return redirect()->route('penyelenggara.dashboard');
                }

                return redirect()->route('home')->with('success', 'Berhasil masuk dengan Google!');
            }

            // INTENT = REGISTER: wajib melalui verifikasi OTP sebelum akun dibuat
            if ($user) {
                return redirect()->route('login')
                    ->withErrors(['email' => 'Email Google ini sudah terdaftar. Silakan masuk menggunakan akunmu.']);
            }

            $name = $googleUser->getName() ?: 'Pengguna FOMO';
            $otp = (string) random_int(100000, 999999);

            $request->session()->put('registration_data', [
                'name' => $name,
                'email' => $email,
                'password' => Hash::make(Str::random(40)),
                'role' => $role,
                'google_id' => $googleId,
            ]);
            $request->session()->put('registration_otp', Hash::make($otp));
            $request->session()->put('registration_otp_expires', now()->addMinutes(5)->timestamp);

            try {
                Mail::to($email)->send(new OtpMail($otp, $name));
            } catch (\Throwable $mailException) {
                report($mailException);

                return redirect()->route('register.form', ['role' => $role])
                    ->withErrors(['email' => $this->formatMailErrorMessage($mailException)]);
            }

            return redirect()->route('register.otp')
                ->with('success', 'OTP sudah dikirim ke email Google kamu. Periksa Inbox atau folder Spam.');

        } catch (\Throwable $e) {
            report($e);
            $previous = $e->getPrevious();
            $errorMessage = $previous?->getMessage() ?? $e->getMessage() ?? 'Unknown error';

            return redirect()->route($intent === 'login' ? 'login' : 'register.role')
                ->withErrors([
                    'email' => ($intent === 'login' ? 'Login' : 'Pendaftaran') . ' Google gagal: ' . $errorMessage,
                ]);
        }
    }
    
    public function redirectToGoogleLogin(Request $request)
    {
        if ($hostRedirect = $this->redirectToConfiguredGoogleHost($request)) {
            return $hostRedirect;
        }

        session(['google_auth_intent' => 'login']);

        return Socialite::driver('google')
            ->scopes(['openid', 'email', 'profile'])
            ->redirect();
    }

    public function handleGoogleLoginCallback(Request $request): RedirectResponse
    {
        try {
            try {
                $googleUser = Socialite::driver('google')->user();
            } catch (\Laravel\Socialite\Two\InvalidStateException $e) {
                Log::warning('Google Login OAuth state mismatch, falling back to stateless callback.');
                $googleUser = Socialite::driver('google')->stateless()->user();
            }
            $email = $googleUser->getEmail();

            if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                return redirect()->route('login')
                    ->withErrors(['email' => 'Email Google tidak valid.']);
            }

            $user = User::where('email', $email)->first();

            if (!$user) {
                return redirect()->route('register.role')
                    ->withErrors(['email' => 'Akun Google ini belum terdaftar. Silakan pilih role dan daftar terlebih dahulu.']);
            }

            if ($user->status !== 'aktif') {
                return redirect()->route('login')
                    ->withErrors(['email' => 'Akun kamu sedang diblokir.']);
            }

            // Update google_id kalau user daftar manual lalu login pakai Google
            if (!$user->google_id) {
                $user->update(['google_id' => $googleUser->getId()]);
            }

            Auth::login($user);
            $request->session()->regenerate();

            $request->session()->put('user', [
                'id' => $user->id,
                'nama' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
            ]);

            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }
            if (in_array($user->role, ['penyelenggara', 'organizer'], true)) {
                return redirect()->route('penyelenggara.dashboard');
            }

            return redirect()->route('home')->with('success', 'Berhasil masuk dengan Google!');

        } catch (\Throwable $e) {
            report($e);
            $previous = $e->getPrevious();
            $errorMessage = $previous?->getMessage() ?? $e->getMessage() ?? 'Unknown error';

            return redirect()->route('login')
                ->withErrors([
                    'email' => 'Login Google gagal: ' . $errorMessage,
                ]);
        }
    }

    public function resendOtp(Request $request): RedirectResponse
    {
        $data = $request->session()->get('registration_data');

        if (!$data) {
            return redirect()->route('register.role')
                ->withErrors(['email' => 'Silakan daftar kembali.']);
        }

        $otp = (string) random_int(100000, 999999);

        $request->session()->put('registration_otp', Hash::make($otp));
        $request->session()->put('registration_otp_expires', now()->addMinutes(5)->timestamp);
   
        try {
            Mail::to($data['email'])->send(new OtpMail($otp, $data['name']));
        } catch (\Throwable $e) {
            report($e);

            return back()->withErrors([
                'otp' => $this->formatMailErrorMessage($e),
            ]);
        }

        return redirect()->route('register.otp')
            ->with('success', 'OTP baru sudah dikirim ke email kamu.');
    }

    public function sendResetOtp(Request $request): RedirectResponse
    {
        $request->merge([
            'email' => mb_strtolower(trim((string) $request->input('email', ''))),
        ]);

        $request->validate(['email' => 'required|email']);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'Email tidak terdaftar di sistem kami.']);
        }

        // Generate 6 digit OTP
        $otp = (string) random_int(100000, 999999);

        // Simpan data sementara di session
        $request->session()->put('reset_email', $user->email);
        $request->session()->put('reset_otp', Hash::make($otp));
        $request->session()->put('reset_otp_expires', now()->addMinutes(5)->timestamp);

        try {
            Mail::to($user->email)->send(new OtpMail($otp, $user->name));
        } catch (\Throwable $e) {
            report($e);
            return back()->withErrors(['email' => $this->formatMailErrorMessage($e)]);
        }

        return redirect()->route('password.reset.otp')->with('success', 'Kode OTP sudah dikirim ke email kamu.');
    }

        public function verifyResetOtp(Request $request): RedirectResponse
    {
        $hashedOtp = $request->session()->get('reset_otp');
        $expires = $request->session()->get('reset_otp_expires');

        if (!$hashedOtp || !$expires) {
            return redirect()->route('password.request')->withErrors(['email' => 'Sesi habis. Silakan ulangi.']);
        }

        // Validasi HANYA untuk OTP
        $request->validate([
            'otp' => ['required', 'digits:6'],
        ], [
            'otp.required' => 'Masukkan kode OTP.',
            'otp.digits' => 'Kode OTP harus 6 digit.',
        ]);

        if (now()->timestamp > $expires) {
            return back()->withErrors(['otp' => 'Kode OTP sudah kedaluwarsa. Silakan minta kode baru.']);
        }

        if (!Hash::check($request->otp, $hashedOtp)) {
            return back()->withErrors(['otp' => 'Kode OTP salah.']);
        }

        // JIKA OTP BENAR: Buat penanda di session kalau OTP sudah lolos verifikasi
        $request->session()->put('reset_otp_verified', true);
        
        // Hapus OTP dari session agar tidak bisa dipakai 2x
        $request->session()->forget(['reset_otp', 'reset_otp_expires']);

        // Arahkan ke halaman buat password baru
        return redirect()->route('password.reset.new')->with('success', 'Kode OTP valid. Silakan buat password baru.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $email = $request->session()->get('reset_email');
        $isVerified = $request->session()->get('reset_otp_verified');

        // Pastikan user hanya bisa mengakses ini jika sudah verifikasi OTP
        if (!$email || !$isVerified) {
            return redirect()->route('password.request')->withErrors(['email' => 'Sesi tidak valid. Silakan ulangi.']);
        }

        // Validasi Password Baru
                $request->validate([
            'password' => [
                'required', 'string', 'min:8',
                'regex:/[a-z]/', 'regex:/[A-Z]/',
                'regex:/[0-9]/', 'regex:/[^A-Za-z0-9]/',
                'confirmed'
            ],
        ], [
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.regex' => 'Password harus mengandung huruf besar, huruf kecil, angka, dan simbol.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);
        
        // Update Password User
        $user = User::where('email', $email)->first();
        if (!$user) {
            return redirect()->route('password.request')->withErrors(['email' => 'Pengguna tidak ditemukan.']);
        }
        $user->update([
            'password' => Hash::make($request->password)
        ]);

        // Bersihkan semua session reset
        $request->session()->forget(['reset_email', 'reset_otp_verified']);

        return redirect()->route('login')->with('success', 'Password berhasil diubah! Silakan masuk dengan password baru.');
    }

    private function redirectToConfiguredGoogleHost(Request $request): ?RedirectResponse
    {
        $redirectUri = (string) config('services.google.redirect');
        $parsed = parse_url($redirectUri);
        $targetHost = $parsed['host'] ?? null;

        if (!$targetHost || $request->getHost() === $targetHost) {
            return null;
        }

        $scheme = $parsed['scheme'] ?? $request->getScheme();
        $port = isset($parsed['port']) ? ':' . $parsed['port'] : ($request->getPort() && !in_array($request->getPort(), [80, 443], true) ? ':' . $request->getPort() : '');
        $query = $request->getQueryString();
        $targetUrl = $scheme . '://' . $targetHost . $port . $request->getPathInfo() . ($query ? '?' . $query : '');

        return redirect()->away($targetUrl);
    }

    private function formatMailErrorMessage(\Throwable $e): string
    {
        $msg = $e->getMessage();
        if (str_contains($msg, '535') || str_contains($msg, 'Username and Password not accepted') || str_contains($msg, 'Failed to authenticate')) {
            return 'Email OTP gagal dikirim karena kredensial SMTP Gmail di .env (MAIL_USERNAME / MAIL_PASSWORD App Password) ditolak oleh server.';
        }

        return 'Email OTP gagal dikirim. Silakan periksa konfigurasi email dan coba lagi.';
    }
}
