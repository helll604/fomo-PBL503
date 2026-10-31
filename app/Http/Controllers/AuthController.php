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
                    'email' => 'Email OTP gagal dikirim. Silakan coba lagi.',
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

        session(['google_register_role' => $role]);

        // Debug sementara: cek apakah session punya ID
        Log::info('Google OAuth redirect', [
            'session_id' => session()->getId(),
            'role' => session('google_register_role'),
        ]);

        return Socialite::driver('google')
            ->scopes(['openid', 'email', 'profile'])
            ->redirect();
    }

        public function handleGoogleCallback(Request $request): RedirectResponse
    {
        $role = session('google_register_role', 'peserta');

        if (!in_array($role, ['peserta', 'penyelenggara'], true)) {
            $role = 'peserta';
        }

        try {
            $googleUser = Socialite::driver('google')->user();

            $email = $googleUser->getEmail();
            $googleId = $googleUser->getId();
            $googleData = $googleUser->user;

            if (!$email || !$googleId || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                return redirect()->route('register.role')
                    ->withErrors(['email' => 'Email Google tidak valid.']);
            }

            // Cek email terverifikasi dari Google
            $emailVerified = $googleData['email_verified'] ?? false;
            $isVerified = in_array($emailVerified, [true, 1, 'true', '1', 'True', 'TRUE'], true);

            if (!$isVerified) {
                return redirect()->route('register.role')
                    ->withErrors(['email' => 'Email Google belum terverifikasi.']);
            }

            // ====================================================
            // 1. CEK APAKAH USER SUDAH TERDAFTAR
            // ====================================================
            $user = User::where('email', $email)->first();

            if (!$user) {
                // 2. KALAU BELUM ADA, BUAT USER BARU
                $user = User::create([
                    'name' => $googleUser->getName() ?: 'Pengguna FOMO',
                    'email' => $email,
                    'password' => Hash::make(Str::random(40)), // Password acak, tidak perlu diketahui
                    'role' => $role,
                    'status' => 'aktif',
                    'google_id' => $googleId,
                ]);

                // Buat profil penyelenggara jika role-nya penyelenggara
                if ($role === 'penyelenggara') {
                    \App\Models\OrganizerProfile::create([
                        'user_id'             => $user->id,
                        'organization_name'   => $user->name,
                        'pic_name'            => $user->name,
                        'whatsapp'            => '-',
                        'address'             => '-',
                        'bank_type'           => '-',
                        'bank_account'        => '-',
                        'account_name'        => $user->name,
                        'verification_status' => 'pending', 
                    ]);
                }
            } else {
                // Update google_id jika sebelumnya daftar manual tapi sekarang pakai Google
                if (!$user->google_id) {
                    $user->update(['google_id' => $googleId]);
                }
            }

            // ====================================================
            // 3. LANGSUNG LOGIN KAN USER
            // ====================================================
            Auth::login($user);
            $request->session()->regenerate();

            $request->session()->put('user', [
                'id' => $user->id,
                'nama' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
            ]);

            // 4. REDIRECT SESUAI ROLE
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

            return redirect()->route('register.role')
                ->withErrors([
                    'email' => 'Pendaftaran Google gagal: ' . $errorMessage,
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
                'otp' => 'Email OTP gagal dikirim. Silakan coba lagi.',
            ]);
        }

        return redirect()->route('register.otp')
            ->with('success', 'OTP baru sudah dikirim ke email kamu.');
    }
}
