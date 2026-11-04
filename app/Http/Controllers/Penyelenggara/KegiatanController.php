<?php

namespace App\Http\Controllers\Penyelenggara;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Carbon\Carbon;

class KegiatanController extends Controller
{
    public function store(Request $request)
    {

        $status = Auth::user()->organizerProfile->verification_status ?? 'pending';
        if ($status !== 'terverifikasi') {
            return redirect()->route('penyelenggara.dashboard')
                ->with('error', 'Akun kamu belum diverifikasi oleh Admin. Kamu belum bisa mempublikasikan event.');
        }

        // 1. Validasi (Nama input disesuaikan dengan form blade kamu)
        $validated = $request->validate([
            'judul' => 'required|string|max:80',
            'deskripsi' => 'required|string',
            'banner' => 'required|image|mimes:png,jpg,jpeg,webp|max:5120',
            'format_kegiatan' => 'required|in:offline,online',
            'lokasi' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'waktu_mulai' => 'required',
            'waktu_selesai' => 'required|after:waktu_mulai',
            'visibilitas' => 'required|in:publik,privat',
            'biaya' => 'required|in:gratis,berbayar',
            'harga' => 'nullable|required_if:biaya,berbayar|numeric|min:1000',
            'kuota' => 'required|integer|min:1',
            'kategori' => 'required|string',
            'penyelenggara' => 'required|string',
            'whatsapp' => 'required|string',
            'sosmed' => 'nullable|string',
            'tutup' => 'required|date|before_or_equal:tanggal',
            
            // Validasi array dinamis
            'agenda' => 'nullable|array',
            'pembicara' => 'nullable|array',
            'pembicara.*.foto' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:5120',
            'perlengkapan' => 'nullable|array',
        ]);

        // 2. Upload Banner
        $bannerPath = $request->file('banner')->store('events', 'public');

        // 3. Gabungkan Tanggal & Waktu
        $startAt = Carbon::parse($validated['tanggal'] . ' ' . $validated['waktu_mulai']);
        $endAt = Carbon::parse($validated['tanggal'] . ' ' . $validated['waktu_selesai']);

        // 4. Buat Share Slug Unik
        $shareSlug = Str::slug($validated['judul']) . '-' . Str::lower(Str::random(6));

        // 5. Olah Data Pembicara (Upload Foto)
        $pembicaraData = [];
        foreach ($request->input('pembicara', []) as $index => $item) {
            if (empty($item['nama'])) continue;

            $fotoPath = null;
            if ($request->hasFile("pembicara.$index.foto")) {
                $fotoPath = $request->file("pembicara.$index.foto")->store('pembicara', 'public');
            }

            $pembicaraData[] = [
                'nama' => $item['nama'],
                'jabatan' => $item['jabatan'] ?? '',
                'bio' => $item['bio'] ?? '',
                'foto' => $fotoPath,
            ];
        }

        // 6. Simpan ke Database
        $event = Event::create([
            'organizer_id' => Auth::id(),
            'title' => $validated['judul'],
            'description' => $validated['deskripsi'],
            'image' => $bannerPath, 
            'start_at' => $startAt,
            'end_at' => $endAt,
            'location_type' => $validated['format_kegiatan'], 
            'location_detail' => $validated['lokasi'],
            'visibility' => $validated['visibilitas'],
            'share_slug' => $shareSlug,
            'ticket_type' => $validated['biaya'],
            'price' => $validated['biaya'] === 'gratis' ? 0 : $validated['harga'],
            'quota' => $validated['kuota'],
            'remaining_quota' => $validated['kuota'],
            'status' => 'published',
            'is_sold_out' => false,
            
            // Simpan JSON (Pastikan kolom JSON sudah ada di database ya)
            'agenda' => $request->input('agenda', []),
            'speakers' => $pembicaraData,
            'requirements' => $request->input('perlengkapan', []),
        ]);

        // Simpan Relasi Kategori
        $kategori = \App\Models\Category::firstOrCreate(
            ['name' => $validated['kategori']],
            ['slug' => \Illuminate\Support\Str::slug($validated['kategori'])]
        );
        $event->categories()->attach($kategori->id);

        // 7. Redirect
        return redirect()->route('penyelenggara.kegiatan')
            ->with('sukses', 'Kegiatan berhasil dibuat dan dipublikasikan!');
    }
}