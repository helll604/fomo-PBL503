<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminProfileController extends Controller
{
    /* Halaman Profil Admin: data diambil dari akun admin yang sedang login */
    public function index()
    {
        $this->authorizeAdmin();

        $cols = Schema::getColumnListing('users');
        $has  = fn ($c) => in_array($c, $cols, true);
        $row  = DB::table('users')->where('id', auth()->id())->first();

        $userModel = auth()->user();

        return view('admin.profile', [
            'name'         => $row->name,
            'email'        => $row->email,
            'phone'        => $this->phoneForForm($has('phone') ? $row->phone : null),
            'avatarUrl'    => $has('avatar') ? $userModel?->avatar_url : null,
            'initials'     => $this->initials($row->name),
            'hasPhoneCol'  => $has('phone'),
            'hasAvatarCol' => $has('avatar'),
        ]);
    }

    /* Simpan nama, nomor handphone, dan kata sandi (kata sandi hanya diganti kalau diisi) */
    public function update(Request $request)
    {
        $this->authorizeAdmin();

        $data = $request->validate([
            'name'             => ['required', 'string', 'min:3', 'max:100'],
            'phone'            => ['nullable', 'regex:/^[0-9\-\s]{8,16}$/'],
            'current_password' => ['nullable', 'required_with:new_password', 'string'],
            'new_password'     => [
                'nullable', 'string', 'min:8',
                'regex:/[a-z]/', 'regex:/[A-Z]/', 'regex:/[0-9]/', 'regex:/[^A-Za-z0-9]/',
                'different:current_password',
            ],
        ], [
            'name.required'                  => 'Nama lengkap wajib diisi.',
            'name.min'                       => 'Nama lengkap minimal 3 karakter.',
            'name.max'                       => 'Nama lengkap maksimal 100 karakter.',
            'phone.regex'                    => 'Nomor handphone hanya boleh berisi angka dan tanda hubung.',
            'current_password.required_with' => 'Isi kata sandi saat ini untuk mengganti kata sandi.',
            'new_password.min'               => 'Kata sandi baru minimal 8 karakter.',
            'new_password.regex'             => 'Kata sandi baru harus mengandung huruf besar, huruf kecil, angka, dan simbol.',
            'new_password.different'         => 'Kata sandi baru harus berbeda dari kata sandi saat ini.',
        ]);

        $user   = auth()->user();
        $update = ['name' => trim($data['name']), 'updated_at' => now()];

        /* Nomor handphone: simpan dalam format 08xxxxxxxxxx */
        if (Schema::hasColumn('users', 'phone')) {
            $digits = $this->localDigits($data['phone'] ?? '');

            if ($digits !== '' && (strlen($digits) < 9 || strlen($digits) > 12)) {
                return back()->withErrors(['phone' => 'Nomor handphone harus terdiri dari 9 sampai 12 angka setelah +62.'])->withInput();
            }

            $update['phone'] = $digits === '' ? null : '0' . $digits;
        }

        /* Ganti kata sandi hanya jika kolom kata sandi baru diisi */
        if (!empty($data['new_password'])) {
            if (!Hash::check($data['current_password'], $user->password)) {
                return back()->withErrors(['current_password' => 'Kata sandi saat ini salah.'])->withInput();
            }

            $update['password'] = Hash::make($data['new_password']);
        }

        DB::table('users')->where('id', $user->id)->update($update);

        /* Samakan nama di sesi supaya sidebar langsung ikut berubah */
        if (session()->has('user')) {
            session()->put('user.nama', $update['name']);
        }

        return redirect()->route('admin.profile')->with('status', 'Profil berhasil diperbarui.');
    }

    /* Unggah foto profil: JPG, PNG, atau GIF maksimal 5 MB */
    public function uploadPhoto(Request $request)
    {
        $this->authorizeAdmin();

        if (!Schema::hasColumn('users', 'avatar')) {
            return back()->with('error', 'Kolom foto profil belum ada. Jalankan php artisan migrate terlebih dahulu.');
        }

        $request->validate([
            'photo' => ['required', 'file', 'mimes:jpg,jpeg,png,gif', 'max:5120'],
        ], [
            'photo.required' => 'Pilih foto terlebih dahulu.',
            'photo.mimes'    => 'Format foto harus JPG, PNG, atau GIF.',
            'photo.max'      => 'Ukuran foto maksimal 5 MB.',
            'photo.uploaded' => 'Foto gagal diunggah. Pastikan ukurannya maksimal 5 MB.',
        ]);

        $userModel = auth()->user();
        $oldPath   = $userModel?->avatarStoragePath();
        $path      = $request->file('photo')->store('avatars', 'public');

        if ($oldPath && Storage::disk('public')->exists($oldPath)) {
            Storage::disk('public')->delete($oldPath);
        }

        DB::table('users')->where('id', auth()->id())->update(['avatar' => $path, 'updated_at' => now()]);

        return redirect()->route('admin.profile')->with('status', 'Foto profil berhasil diganti.');
    }

    /* Hapus foto profil, tampilan kembali memakai inisial */
    public function removePhoto()
    {
        $this->authorizeAdmin();

        if (!Schema::hasColumn('users', 'avatar')) {
            return back()->with('error', 'Kolom foto profil belum ada. Jalankan php artisan migrate terlebih dahulu.');
        }

        $userModel = auth()->user();
        $oldPath   = $userModel?->avatarStoragePath();

        if ($oldPath && Storage::disk('public')->exists($oldPath)) {
            Storage::disk('public')->delete($oldPath);
        }

        DB::table('users')->where('id', auth()->id())->update(['avatar' => null, 'updated_at' => now()]);

        return redirect()->route('admin.profile')->with('status', 'Foto profil dihapus.');
    }

    /* Ambil angka nomor tanpa awalan 0 atau 62: 0812-3456-7890 menjadi 81234567890 */
    private function localDigits($value): string
    {
        $d = preg_replace('/\D/', '', (string) $value);

        if (str_starts_with($d, '62')) {
            $d = substr($d, 2);
        } elseif (str_starts_with($d, '0')) {
            $d = substr($d, 1);
        }

        return $d;
    }

    /* Format untuk kolom input: 081234567890 menjadi 812-3456-7890 */
    private function phoneForForm($value): string
    {
        $d = $this->localDigits($value);
        if ($d === '') {
            return '';
        }

        return substr($d, 0, 3) . (strlen($d) > 3 ? '-' . substr($d, 3, 4) : '') . (strlen($d) > 7 ? '-' . substr($d, 7) : '');
    }

    private function initials(?string $name): string
    {
        return collect(preg_split('/\s+/', trim((string) $name)))
            ->filter()
            ->map(fn ($w) => Str::upper(Str::substr($w, 0, 1)))
            ->take(2)
            ->implode('');
    }

    private function authorizeAdmin(): void
    {
        $user = auth()->user();
        abort_unless($user && $user->role === 'admin', 403);
    }
}