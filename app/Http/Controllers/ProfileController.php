<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        return view('pages.pengaturan-akun', [
            'user'    => $user,
            'fotoUrl' => $user?->avatar_url,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        /** @var \App\Models\User $user */
        $user = $request->user();

        // 1. Siapkan aturan validasi dasar
        $rules = [
            'name'       => 'required|string|max:100',
            'phone'      => ['nullable', 'string', 'regex:/^[0-9]+$/', 'min:9', 'max:12'],
            'address'    => 'nullable|string|max:100',
            'avatar'     => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'hapus_foto' => 'nullable|in:0,1',
        ];

        // 2. Tambahkan aturan password HANYA JIKA diisi
        if ($request->filled('password')) {
            $rules['password'] = [
                'required', 'string', 'min:8',
                'regex:/[a-z]/', 'regex:/[A-Z]/',
                'regex:/[0-9]/', 'regex:/[^A-Za-z0-9]/',
                'confirmed'
            ];
        }

        // 3. Jalankan validasi dengan pesan kustom
        $request->validate($rules, [
            'phone.regex' => 'Nomor handphone hanya boleh berisi angka.',
            'phone.min' => 'Nomor handphone minimal 9 angka setelah +62.',
            'phone.max' => 'Nomor handphone maksimal 12 angka setelah +62.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.regex' => 'Password harus mengandung huruf besar, huruf kecil, angka, dan simbol.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        // 4. Update data profil
        $user->name    = $request->name;
        $user->phone   = $request->phone;
        $user->address = $request->address;

        // ============ LOGIKA FOTO ============
        if ($request->hasFile('avatar')) {
            $this->deleteOldAvatar($user);
            $user->avatar = $request->file('avatar')->store('avatars', 'public');
        } elseif ($request->input('hapus_foto') === '1') {
            $this->deleteOldAvatar($user);
            $user->avatar = null;
        }
        // =====================================

        // 5. Update Password HANYA JIKA diisi
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        if ($request->session()->has('user')) {
            $request->session()->put('user.nama', $user->name);
            $request->session()->put('user.avatar', $user->avatar);
        }

        return Redirect::route('akun')->with('sukses', 'Profil berhasil diperbarui!');
    }

    private function deleteOldAvatar(\App\Models\User $user): void
    {
        $oldPath = $user->avatarStoragePath();

        if ($oldPath && Storage::disk('public')->exists($oldPath)) {
            Storage::disk('public')->delete($oldPath);
        }
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();
        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}