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
        ]);

        $bannerPath = $request->file('banner')->store('events', 'public');

        $startAt = Carbon::parse($validated['tanggal'] . ' ' . $validated['waktu_mulai']);
        $endAt = Carbon::parse($validated['tanggal'] . ' ' . $validated['waktu_selesai']);

        $shareSlug = Str::slug($validated['judul']) . '-' . Str::lower(Str::random(6));

        // Olah Data Pembicara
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
            'agenda' => $request->input('agenda', []),
            'speakers' => $pembicaraData,
            'requirements' => $request->input('perlengkapan', []),
        ]);

        $kategori = \App\Models\Category::firstOrCreate(
            ['name' => $validated['kategori']],
            ['slug' => \Illuminate\Support\Str::slug($validated['kategori'])]
        );
        $event->categories()->attach($kategori->id);

        return redirect()->route('penyelenggara.kegiatan')
            ->with('sukses', 'Kegiatan berhasil dibuat dan dipublikasikan!');
    }

    public function kelolaPeserta()
    {
        $event = Event::where('organizer_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->first();

        if (!$event) {
            return redirect()->route('penyelenggara.dashboard')
                ->with('error', 'Kamu belum memiliki kegiatan untuk dikelola pesertanya.');
        }

        return redirect()->route('penyelenggara.kegiatan.peserta', $event->share_slug);
    }

       public function peserta($slug)
    {
        $event = Event::where('share_slug', $slug)
            ->where('organizer_id', Auth::id())
            ->firstOrFail();

         $semuaEvent = Event::where('organizer_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        // Ambil data pendaftar
        $registrations = \App\Models\Registration::with('user')
            ->where('event_id', $event->id)
            ->orderBy('registered_at', 'desc')
            ->get();

        // PERHATIKAN TAMBAHAN "use ($event)" DI BAWAH INI
        $peserta = $registrations->map(function ($reg) use ($event) {
            $nama = $reg->user->name ?? 'Peserta';
            $kata = explode(' ', trim($nama));
            $inisial = strtoupper(substr($kata[0], 0, 1) . (isset($kata[1]) ? substr($kata[1], 0, 1) : ''));
            
            // Pakai registration_code & attended_at
            $jamHadir = $reg->attended_at ? \Carbon\Carbon::parse($reg->attended_at)->format('H:i') : null;

            return [
                'id'      => $reg->id,
                'nama'    => $nama,
                'inisial'=> $inisial,
                'kode'    => $reg->registration_code, 
                'tiket'   => $event->ticket_type === 'berbayar' ? 'Regular (Rp ' . number_format($event->price/1000, 0) . 'rb)' : 'Gratis',
                'email'   => $reg->user->email ?? '-',
                'catatan' => null, 
                'hadir'   => $jamHadir,
                'warna'   => 'bg-[#FFC9D6] text-[#75000F]',
            ];
        })->toArray();

        $kegiatan = [
            'judul'   => $event->title,
            'tanggal' => $event->start_at->translatedFormat('l, d M Y'),
            'waktu'   => $event->start_at->translatedFormat('l, d M Y') . ' • ' . $event->location_detail,
            'kuota'   => $event->quota,
        ];

        return view('penyelenggara.kelola-peserta', compact('kegiatan', 'peserta', 'event', 'semuaEvent'));
    }

        public function absenkan($id)
    {
        $reg = \App\Models\Registration::findOrFail($id);
        
        if ($reg->event->organizer_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        // Paksa pakai waktu Asia/Jakarta
        $reg->update([
            'attended_at' => now('Asia/Jakarta'),
            'status' => 'hadir'
        ]);
        
        return response()->json([
            'success' => true, 
            'time' => now('Asia/Jakarta')->format('H:i') // Paksa format jam WIB
        ]);
    }

        public function batalkanAbsen($id)
    {
        $reg = \App\Models\Registration::findOrFail($id);
        
        if ($reg->event->organizer_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        // Kembalikan ke status semula
        $reg->update([
            'attended_at' => null,
            'status' => 'terdaftar'
        ]);
        
        return response()->json(['success' => true]);
    }

    public function akun()
    {
        return view('penyelenggara.akun-penyelenggara');
    }

    public function updateProfil(Request $request)
    {
        $user = Auth::user();
        $profil = $user->organizerProfile; 

        $request->validate([
            'nama_penyelenggara' => 'required|string|max:255',
            'penanggung_jawab'   => 'required|string|max:255',
            'whatsapp'           => 'required|string|max:20',
            'alamat'             => 'required|string',
            'bank'               => 'required|string|max:50',
            'nomor_rekening'     => 'required|string',
            'bio'                => 'nullable|string|max:200',
            'instagram'          => 'nullable|string',
            'website'            => 'nullable|url',
            'logo'               => 'nullable|image|mimes:jpeg,png,jpg,svg|max:5120',
        ]);

        $avatarPath = $user->avatar;
        if ($request->hasFile('logo')) {
            $avatarPath = $request->file('logo')->store('avatars', 'public');
        } elseif ($request->input('hapus_logo') == '1') {
            $avatarPath = null;
        }

        $user->update(['avatar' => $avatarPath]);

        $profil->update([
            'organization_name' => $request->nama_penyelenggara,
            'pic_name'          => $request->penanggung_jawab,
            'whatsapp'          => $request->whatsapp,
            'address'           => $request->alamat,
            'bank_type'         => $request->bank,
            'bank_account'      => $request->nomor_rekening,
            'account_name'      => $request->penanggung_jawab,
            'bio'               => $request->bio,
            'instagram'         => $request->instagram,
            'website'           => $request->website,
        ]);

        return redirect()->back()->with('sukses', 'Profil berhasil diperbarui!');
    }

    public function notifikasi()
    {   
        \App\Models\WebNotification::where('user_id', Auth::id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        $eventIds = \App\Models\Event::where('organizer_id', Auth::id())->pluck('id');

        $pendaftarTerbaru = \App\Models\Registration::with(['user', 'event'])
            ->whereIn('event_id', $eventIds)
            ->orderBy('registered_at', 'desc')
            ->take(10)
            ->get();

        $notifikasi = $pendaftarTerbaru->map(function ($reg) {
            return [
                'id' => $reg->id,
                'kategori' => 'peserta',
                'ikon' => 'tabel',
                'warna_ikon' => 'bg-[#FFE3E3] text-[#720011]',
                'label' => 'Peserta Baru',
                'warna_label' => 'bg-[#FFE3E3] text-[#720011]',
                'waktu' => \Carbon\Carbon::parse($reg->registered_at)->diffForHumans(),
                'menit' => now()->diffInMinutes(\Carbon\Carbon::parse($reg->registered_at)),
                'baru' => true,
                'judul' => 'Pendaftar Baru: ' . ($reg->user->name ?? 'Peserta'),
                'isi' => 'Telah mendaftar di event <strong>' . ($reg->event->title ?? '-') . '</strong> dengan kode tiket <code class="rounded bg-[#FFE3E3] px-1.5 py-0.5 text-[10px]">' . $reg->registration_code . '</code>.',
                'aksi' => [
                    'teks' => 'Lihat Rekap Peserta',
                    'jenis' => 'link',
                    'url' => route('penyelenggara.kegiatan.peserta', $reg->event->share_slug ?? '')
                ],
            ];
        })->toArray();

        $hitung = fn ($kat) => collect($notifikasi)->where('kategori', $kat)->count();
        $jumlahBaru = collect($notifikasi)->where('baru', true)->count();

        return view('penyelenggara.notifikasi-penyelenggara', compact('notifikasi', 'hitung', 'jumlahBaru'));
    }

    public function bacaSemuaNotifikasi()
    {
        \App\Models\WebNotification::where('user_id', Auth::id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json(['success' => true]);
    }

    public function edit($slug)
    {
        $event = Event::where('share_slug', $slug)
            ->where('organizer_id', Auth::id())
            ->firstOrFail();

        $kegiatan = [
            'slug' => $event->share_slug,
            'judul' => $event->title,
            'deskripsi' => $event->description,
            'gambar' => $event->image ? 'storage/' . $event->image : '', 
            'format_kegiatan' => $event->location_type,
            'lokasi' => $event->location_detail,
            'tanggal_iso' => $event->start_at->format('Y-m-d'),
            'waktu_mulai' => $event->start_at->format('H:i'),
            'waktu_selesai' => $event->end_at->format('H:i'),
            'visibilitas' => $event->visibility,
            'biaya' => $event->ticket_type,
            'harga' => $event->price,
            'kuota' => $event->quota,
            'kategori' => $event->categories->first()->name ?? 'Lainnya',
            'agenda' => $event->agenda ?? [],
            'speakers' => $event->speakers ?? [],
            'requirements' => $event->requirements ?? [],
        ];

        return view('penyelenggara.edit-kegiatan', compact('kegiatan', 'event'));
    }

    // 2. Menyimpan Perubahan Data Edit (SUDAH DIPERBAIKI)
    public function update(Request $request, $slug)
    {
        $event = Event::where('share_slug', $slug)
            ->where('organizer_id', Auth::id())
            ->firstOrFail();

        $validated = $request->validate([
            'judul' => 'required|string|max:80',
            'deskripsi' => 'required|string',
            'banner' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:5120',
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
            // Tambahkan validasi foto pembicara
            'pembicara.*.foto' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:5120',
        ]);

        $bannerPath = $event->image;
        if ($request->hasFile('banner')) {
            $bannerPath = $request->file('banner')->store('events', 'public');
        }

        $startAt = Carbon::parse($validated['tanggal'] . ' ' . $validated['waktu_mulai']);
        $endAt = Carbon::parse($validated['tanggal'] . ' ' . $validated['waktu_selesai']);

        // Olah Data Pembicara (Update)
        $pembicaraData = [];
        $oldPembicara = $event->speakers ?? []; // Ambil data pembicara lama dari database

        foreach ($request->input('pembicara', []) as $index => $item) {
            if (empty($item['nama'])) continue;
            
            // Cari foto lama berdasarkan index atau nama
            $fotoPath = $oldPembicara[$index]['foto'] ?? null;
            
            // Jika user upload foto baru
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

        $event->update([
            'title' => $validated['judul'],
            'description' => $validated['deskripsi'],
            'image' => $bannerPath,
            'start_at' => $startAt,
            'end_at' => $endAt,
            'location_type' => $validated['format_kegiatan'],
            'location_detail' => $validated['lokasi'],
            'visibility' => $validated['visibilitas'],
            'ticket_type' => $validated['biaya'],
            'price' => $validated['biaya'] === 'gratis' ? 0 : $validated['harga'],
            'quota' => $validated['kuota'],
            'agenda' => $request->input('agenda', []),
            'speakers' => $pembicaraData,
            'requirements' => $request->input('perlengkapan', []),
        ]);

        $kategori = \App\Models\Category::firstOrCreate(
            ['name' => $validated['kategori']],
            ['slug' => \Illuminate\Support\Str::slug($validated['kategori'])]
        );
        $event->categories()->sync([$kategori->id]);

        return redirect()->route('penyelenggara.kegiatan')
            ->with('sukses', 'Kegiatan berhasil diperbarui!');
    }
}