<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\OtpMail;

class OrganizerRegisterController extends Controller
{
    public function showForm()
    {
        return view('auth.register-organizer');
    }

    public function register(Request $request)
    {
                $validated = $request->validate([
            'organization_name' => ['required', 'string', 'max:150'],
            'pic_name'          => ['required', 'string', 'max:255'],
            'whatsapp'          => ['required', 'string', 'max:20'],
            'address'           => ['required', 'string'],
            'email'             => ['required', 'email', 'unique:users,email'],
            'password'          => ['required', 'string', 'min:8', 'confirmed'],
            'bank_type'         => ['required', 'string'],
            'bank_account'      => ['required', 'string', 'max:255'],
        ], [

            'organization_name.required' => 'Nama penyelenggara wajib diisi.',
            'organization_name.max' => 'Nama penyelenggara maksimal 150 karakter.',
            
            'pic_name.required' => 'Nama penanggung jawab wajib diisi.',
            'pic_name.max' => 'Nama penanggung jawab maksimal 255 karakter.',
            
            'whatsapp.required' => 'Nomor WhatsApp wajib diisi.',
            'whatsapp.max' => 'Nomor WhatsApp maksimal 20 karakter.',
            
            'address.required' => 'Alamat / Domisili wajib diisi.',
            
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah terdaftar.',
            
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            
            'bank_type.required' => 'Silakan pilih bank penyedia Virtual Account.',
            
            'bank_account.required' => 'Nomor Virtual Account / Rekening wajib diisi.',
            'bank_account.max' => 'Nomor Rekening maksimal 255 karakter.',
        ]);

        $otp = (string) random_int(100000, 999999);

        $request->session()->put('registration_data', [
            'name'              => $validated['pic_name'],
            'email'             => $validated['email'],
            'password'          => Hash::make($validated['password']),
            'role'              => 'penyelenggara',
            'organization_name' => $validated['organization_name'],
            'pic_name'          => $validated['pic_name'],
            'whatsapp'          => $validated['whatsapp'],
            'address'           => $validated['address'],
            'bank_type'         => $validated['bank_type'],
            'bank_account'      => $validated['bank_account'],
            'account_name'      => $validated['pic_name'],
        ]);

        $request->session()->put('registration_otp', Hash::make($otp));
        $request->session()->put('registration_otp_expires', now()->addMinutes(5)->timestamp);

        try {
            Mail::to($validated['email'])->send(new OtpMail($otp, $validated['pic_name']));
        } catch (\Throwable $e) {
            report($e);
            return back()->withInput()->withErrors(['email' => 'Email OTP gagal dikirim. Coba lagi.']);
        }

        return redirect()->route('register.otp')
            ->with('success', 'OTP sudah dikirim. Periksa email kamu.');
    }
}