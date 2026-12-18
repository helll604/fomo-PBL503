<?php

namespace App\Http\Controllers\Penyelenggara;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\OrganizerProfile;
use App\Support\PublicStorageSync;
use App\Services\ParticipantNotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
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

        $validated = $this->validateEvent($request, true);

        $bannerPath = $request->file('banner')->store('events', 'public');
        PublicStorageSync::syncToPublic($bannerPath);

        $startAt = Carbon::parse($validated['tanggal'] . ' ' . $validated['waktu_mulai']);
        $endAt = Carbon::parse($validated['tanggal'] . ' ' . $validated['waktu_selesai']);
        $deadline = Carbon::parse($validated['tutup'])->endOfDay();

        $shareSlug = Str::slug($validated['judul']) . '-' . Str::lower(Str::random(6));

        $locationDetail = $this->combineLocationDetail(
            $validated['lokasi'],
            $validated['detail_lokasi'] ?? null
        );
        $pembicaraData = $this->normalizeSpeakers($request);

        $event = Event::create([
            'organizer_id' => Auth::id(),
            'title' => $validated['judul'],
            'description' => $validated['deskripsi'],
            'image' => $bannerPath,
            'start_at' => $startAt,
            'end_at' => $endAt,
            'registration_deadline' => $deadline,
            'location_type' => $validated['format_kegiatan'],
            'location_detail' => $locationDetail,
            'visibility' => $validated['visibilitas'],
            'share_slug' => $shareSlug,
            'ticket_type' => $validated['biaya'],
            'price' => $validated['biaya'] === 'gratis' ? 0 : $validated['harga'],
            'quota' => $validated['kuota'],
            'remaining_quota' => $validated['kuota'],
            'status' => $startAt->copy()->startOfDay()->lte(now()->startOfDay()) ? 'selesai' : 'published',
            'is_sold_out' => false,
            'agenda' => $this->normalizeAgenda($request->input('agenda', [])),
            'speakers' => $pembicaraData,
            'requirements' => $this->normalizeRequirements($request->input('perlengkapan', [])),
            'section_labels' => $this->normalizeSectionLabels($request),
        ]);

        if ($organizerProfile = Auth::user()->organizerProfile) {
            $profileUpdates = array_filter([
                'organization_name' => $request->filled('penyelenggara') ? $request->input('penyelenggara') : null,
                'whatsapp' => $request->filled('whatsapp') ? $request->input('whatsapp') : null,
                'instagram' => $request->filled('sosmed') ? $request->input('sosmed') : null,
            ], fn ($v) => $v !== null);

            if (!empty($profileUpdates)) {
                $organizerProfile->update($profileUpdates);
            }
        }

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
        Event::syncExpiredEvents();

        $event = Event::where('organizer_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->first();

        if (!$event) {
            return view('penyelenggara.kelola-peserta', [
                'kegiatan' => null,
                'peserta' => [],
                'ringkasan' => [],
                'event' => null,
                'semuaEvent' => collect(),
            ]);
        }

        return redirect()->route('penyelenggara.kegiatan.peserta', $event->share_slug);
    }

    public function peserta(Request $request, $slug)
    {
        Event::syncExpiredEvents();

        $event = Event::where('share_slug', $slug)
            ->where('organizer_id', Auth::id())
            ->firstOrFail();

        $semuaEvent = Event::where('organizer_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        $data = $this->buildAttendanceData($event);

        if ($request->wantsJson() || $request->query('format') === 'json') {
            return response()->json($data);
        }

        return view('penyelenggara.kelola-peserta', [
            'kegiatan' => $data['kegiatan'],
            'peserta' => $data['peserta'],
            'ringkasan' => $data['ringkasan'],
            'event' => $event,
            'semuaEvent' => $semuaEvent,
        ]);
    }

    public function rekap(Request $request, string $slug)
    {
        Event::syncExpiredEvents();

        $event = Event::where('share_slug', $slug)
            ->where('organizer_id', Auth::id())
            ->firstOrFail();

        if ($request->wantsJson() || $request->query('format') === 'json') {
            return response()->json($this->buildAttendanceData($event));
        }

        return redirect()->route('penyelenggara.kegiatan.peserta', $event->share_slug);
    }

    public function eksporRekap(string $slug)
    {
        Event::syncExpiredEvents();

        $event = Event::where('share_slug', $slug)
            ->where('organizer_id', Auth::id())
            ->firstOrFail();

        $data = $this->buildAttendanceData($event);
        $filename = 'rekap-absensi-' . $event->share_slug . '.csv';

        return response()->streamDownload(function () use ($data) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Nama Peserta', 'Email', 'Kode Tiket', 'Jenis Tiket', 'Status Kehadiran', 'Waktu Check-in (WIB)'], ';');

            foreach ($data['peserta'] as $row) {
                $statusLabel = match ($row['status']) {
                    'hadir' => 'Hadir',
                    'waitinglist' => 'Waiting List',
                    'dibatalkan' => 'Dibatalkan',
                    default => 'Tidak Hadir',
                };

                fputcsv($out, [
                    $row['nama'],
                    $row['email'],
                    $row['kode'],
                    $row['tiket'],
                    $statusLabel,
                    $row['hadir_lengkap'] ?: '-',
                ], ';');
            }

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function buildAttendanceData(Event $event): array
    {
        $registrations = \App\Models\Registration::with('user')
            ->where('event_id', $event->id)
            ->orderBy('registered_at', 'desc')
            ->get();

        $peserta = $registrations->map(function ($reg) use ($event) {
            $nama = $reg->user->name ?? 'Peserta';
            $kata = array_values(array_filter(explode(' ', trim($nama))));
            $inisial = count($kata) >= 2
                ? mb_strtoupper(mb_substr($kata[0], 0, 1) . mb_substr($kata[1], 0, 1))
                : (mb_strtoupper(mb_substr($nama, 0, 2)) ?: 'P');

            $attendedAt = $reg->attended_at ? \Carbon\Carbon::parse($reg->attended_at) : null;

            return [
                'id'            => $reg->id,
                'nama'          => $nama,
                'inisial'       => $inisial,
                'kode'          => $reg->registration_code,
                'status'        => $reg->status,
                'tiket'         => $reg->status === 'waitinglist'
                    ? 'Waiting List'
                    : ($event->ticket_type === 'berbayar' ? 'Regular (Rp ' . number_format($event->price / 1000, 0) . 'rb)' : 'Gratis'),
                'email'         => $reg->user->email ?? '-',
                'catatan'       => null,
                'hadir'         => $attendedAt?->format('H:i'),
                'hadir_lengkap' => $attendedAt?->translatedFormat('d M Y H:i') . ($attendedAt ? ' WIB' : ''),
                'terdaftar_pada' => $reg->registered_at ? \Carbon\Carbon::parse($reg->registered_at)->translatedFormat('d M Y H:i') . ' WIB' : '-',
                'warna'         => $reg->status === 'waitinglist' ? 'bg-amber-100 text-amber-800' : 'bg-[#FFC9D6] text-[#75000F]',
            ];
        })->values()->toArray();

        $confirmed = collect($peserta)->whereIn('status', ['terdaftar', 'hadir', 'menunggu_pembayaran']);
        $totalTerdaftar = $confirmed->count();
        $totalHadir = $confirmed->where('status', 'hadir')->count();
        $totalBelum = max(0, $totalTerdaftar - $totalHadir);
        $totalWaitinglist = collect($peserta)->where('status', 'waitinglist')->count();

        return [
            'kegiatan' => [
                'judul'   => $event->title,
                'slug'    => $event->share_slug,
                'status'  => $event->isEnded() ? 'selesai' : 'aktif',
                'tanggal' => $event->start_at->translatedFormat('l, d M Y'),
                'waktu'   => $event->start_at->translatedFormat('l, d M Y') . ' • ' . $event->location_detail,
                'kuota'   => $event->quota,
            ],
            'peserta' => $peserta,
            'ringkasan' => [
                'total_terdaftar'  => $totalTerdaftar,
                'hadir'            => $totalHadir,
                'tidak_hadir'      => $totalBelum,
                'waitinglist'      => $totalWaitinglist,
                'persen_hadir'     => $totalTerdaftar > 0 ? (int) round($totalHadir / $totalTerdaftar * 100) : 0,
                'persen_kapasitas' => $event->quota > 0 ? (int) min(100, round($totalTerdaftar / $event->quota * 100)) : 0,
            ],
        ];
    }

    public function ingatkanPeserta(Request $request, string $slug)
    {
        Event::syncExpiredEvents();

        $event = Event::where('share_slug', $slug)
            ->where('organizer_id', Auth::id())
            ->firstOrFail();

        if ($event->isEnded()) {
            return response()->json([
                'success' => false,
                'message' => 'Kegiatan sudah selesai, pengingat tidak dapat dikirim.',
            ], 422);
        }

        $validated = $request->validate([
            'pesan' => ['nullable', 'string', 'max:500'],
        ]);

        $registrations = \App\Models\Registration::with(['user', 'event'])
            ->where('event_id', $event->id)
            ->whereIn('status', ['terdaftar', 'hadir'])
            ->get();

        if ($registrations->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Belum ada peserta terdaftar untuk diingatkan.',
            ], 422);
        }

        $customMessage = isset($validated['pesan']) && trim($validated['pesan']) !== ''
            ? trim($validated['pesan'])
            : null;

        foreach ($registrations as $reg) {
            ParticipantNotificationService::sendReminderNotification($reg, $customMessage);
        }

        return response()->json([
            'success' => true,
            'sent_count' => $registrations->count(),
            'message' => 'Pengingat berhasil dikirim ke ' . $registrations->count() . ' peserta (Website & Email).',
        ]);
    }

    public function absenkan($id)
    {
        $reg = \App\Models\Registration::findOrFail($id);

        if ($reg->event->organizer_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        if (in_array($reg->status, ['waitinglist', 'dibatalkan'], true)) {
            return response()->json([
                'success' => false,
                'message' => 'Peserta waiting list atau dibatalkan tidak dapat ditandai hadir.',
            ], 422);
        }

        $now = now('Asia/Jakarta');

        // Paksa pakai waktu Asia/Jakarta
        $reg->update([
            'attended_at' => $now,
            'status' => 'hadir',
        ]);

        return response()->json([
            'success' => true,
            'time' => $now->format('H:i'),
            'full_time' => $now->translatedFormat('d M Y H:i') . ' WIB',
        ]);
    }

    public function batalkanAbsen($id)
    {
        $reg = \App\Models\Registration::findOrFail($id);

        if ($reg->event->organizer_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        if (!in_array($reg->status, ['hadir', 'terdaftar'], true)) {
            return response()->json([
                'success' => false,
                'message' => 'Status peserta tidak dapat diubah.',
            ], 422);
        }

        // Kembalikan ke status semula
        $reg->update([
            'attended_at' => null,
            'status' => 'terdaftar',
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
        $oldAvatarPath = $user->avatarStoragePath();
        if ($request->hasFile('logo')) {
            PublicStorageSync::delete($oldAvatarPath);
            $avatarPath = $request->file('logo')->store('avatars', 'public');
            PublicStorageSync::syncToPublic($avatarPath);
        } elseif ($request->input('hapus_logo') == '1') {
            PublicStorageSync::delete($oldAvatarPath);
            $avatarPath = null;
        }

        $user->update(['avatar' => $avatarPath]);

        OrganizerProfile::updateOrCreate(
            ['user_id' => $user->id],
            [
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
            ]
        );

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

        [$lokasiUtama, $detailLokasi] = $this->splitLocationDetail((string) $event->location_detail);

        $kegiatan = [
            'slug' => $event->share_slug,
            'judul' => $event->title,
            'deskripsi' => $event->description,
            'gambar' => $event->gambar_url ?? '',
            'format_kegiatan' => $event->location_type,
            'lokasi' => $lokasiUtama,
            'detail_lokasi' => $detailLokasi,
            'tanggal_iso' => $event->start_at->format('Y-m-d'),
            'waktu_mulai' => $event->start_at->format('H:i'),
            'waktu_selesai' => $event->end_at->format('H:i'),
            'tutup' => $event->registration_deadline?->format('Y-m-d') ?? $event->start_at->format('Y-m-d'),
            'visibilitas' => $event->visibility,
            'biaya' => $event->ticket_type,
            'harga' => $event->price,
            'kuota' => $event->quota,
            'kategori' => $event->categories->first()->name ?? 'Lainnya',
            'agenda' => $this->normalizeAgenda($event->agenda ?? []),
            'speakers' => $event->speakers ?? [],
            'requirements' => $this->normalizeRequirements($event->requirements ?? []),
            'section_labels' => [
                'agenda' => $event->sectionLabel('agenda', 'Rundown Acara'),
                'speakers' => $event->sectionLabel('speakers', 'Pembicara & Mentor'),
                'requirements' => $event->sectionLabel('requirements', 'Hal yang Perlu Disiapkan'),
            ],
        ];

        return view('penyelenggara.edit-kegiatan', compact('kegiatan', 'event'));
    }

    // 2. Menyimpan Perubahan Data Edit (SUDAH DIPERBAIKI)
    public function update(Request $request, $slug)
    {
        $event = Event::where('share_slug', $slug)
            ->where('organizer_id', Auth::id())
            ->firstOrFail();

        $validated = $this->validateEvent($request, false);

        $bannerPath = $event->image;
        if ($request->hasFile('banner')) {
            PublicStorageSync::delete($event->imageStoragePath());
            $bannerPath = $request->file('banner')->store('events', 'public');
            PublicStorageSync::syncToPublic($bannerPath);
        }

        $startAt = Carbon::parse($validated['tanggal'] . ' ' . $validated['waktu_mulai']);
        $endAt = Carbon::parse($validated['tanggal'] . ' ' . $validated['waktu_selesai']);
        $deadline = Carbon::parse($validated['tutup'])->endOfDay();

        $locationDetail = $this->combineLocationDetail(
            $validated['lokasi'],
            $validated['detail_lokasi'] ?? null
        );
        $pembicaraData = $this->normalizeSpeakers($request, $event->speakers ?? []);

        $confirmedCount = $event->confirmedRegistrationsCount();
        $remainingQuota = max(0, (int) $validated['kuota'] - $confirmedCount);
        $nextStatus = $startAt->copy()->startOfDay()->lte(now()->startOfDay()) ? 'selesai' : 'published';

        $event->update([
            'title' => $validated['judul'],
            'description' => $validated['deskripsi'],
            'image' => $bannerPath,
            'start_at' => $startAt,
            'end_at' => $endAt,
            'registration_deadline' => $deadline,
            'location_type' => $validated['format_kegiatan'],
            'location_detail' => $locationDetail,
            'visibility' => $validated['visibilitas'],
            'ticket_type' => $validated['biaya'],
            'price' => $validated['biaya'] === 'gratis' ? 0 : $validated['harga'],
            'quota' => $validated['kuota'],
            'remaining_quota' => $remainingQuota,
            'is_sold_out' => $remainingQuota <= 0,
            'status' => $event->status === 'dibatalkan' ? 'dibatalkan' : $nextStatus,
            'agenda' => $this->normalizeAgenda($request->input('agenda', [])),
            'speakers' => $pembicaraData,
            'requirements' => $this->normalizeRequirements($request->input('perlengkapan', [])),
            'section_labels' => $this->normalizeSectionLabels($request),
        ]);

        $kategori = \App\Models\Category::firstOrCreate(
            ['name' => $validated['kategori']],
            ['slug' => \Illuminate\Support\Str::slug($validated['kategori'])]
        );
        $event->categories()->sync([$kategori->id]);

        return redirect()->route('penyelenggara.kegiatan')
            ->with('sukses', 'Kegiatan berhasil diperbarui!');
    }

    private function validateEvent(Request $request, bool $bannerRequired): array
    {
        return $request->validate([
            'judul' => 'required|string|max:80',
            'deskripsi' => 'required|string',
            'banner' => ($bannerRequired ? 'required' : 'nullable') . '|image|mimes:png,jpg,jpeg,webp|max:5120',
            'format_kegiatan' => 'required|in:offline,online',
            'lokasi' => 'required|string|max:255',
            'detail_lokasi' => 'nullable|string|max:255',
            'tanggal' => 'required|date',
            'waktu_mulai' => 'required',
            'waktu_selesai' => 'required|after:waktu_mulai',
            'tutup' => 'required|date|before_or_equal:tanggal',
            'visibilitas' => 'required|in:publik,privat',
            'biaya' => 'required|in:gratis,berbayar',
            'harga' => 'nullable|required_if:biaya,berbayar|numeric|min:1000',
            'kuota' => 'required|integer|min:1',
            'kategori' => 'required|string',
            'judul_agenda' => 'nullable|string|max:60',
            'judul_pembicara' => 'nullable|string|max:60',
            'judul_perlengkapan' => 'nullable|string|max:60',
            'pembicara.*.foto' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:5120',
        ], [
            'tutup.required' => 'Batas waktu pendaftaran wajib diisi.',
            'tutup.before_or_equal' => 'Batas waktu pendaftaran tidak boleh melewati tanggal pelaksanaan.',
            'waktu_selesai.after' => 'Waktu selesai harus lebih akhir dari waktu mulai.',
        ]);
    }

    private function normalizeAgenda(array $items): array
    {
        return collect($items)
            ->map(function ($item) {
                $waktu = trim((string) ($item['waktu'] ?? $item['jam'] ?? ''));
                $judul = trim((string) ($item['judul'] ?? ''));
                $deskripsi = trim((string) ($item['deskripsi'] ?? $item['desc'] ?? ''));

                if ($waktu === '' && $judul === '' && $deskripsi === '') {
                    return null;
                }

                return [
                    'waktu' => $waktu,
                    'jam' => $waktu,
                    'judul' => $judul,
                    'deskripsi' => $deskripsi,
                ];
            })
            ->filter()
            ->values()
            ->all();
    }

    private function normalizeRequirements(array $items): array
    {
        return collect($items)
            ->map(function ($item) {
                if (is_array($item)) {
                    $nama = trim((string) ($item['nama'] ?? ''));
                    $ket = trim((string) ($item['ket'] ?? $item['deskripsi'] ?? ''));

                    return ($nama === '' && $ket === '') ? null : ['nama' => $nama, 'ket' => $ket];
                }

                $nama = trim((string) $item);

                return $nama === '' ? null : ['nama' => $nama, 'ket' => ''];
            })
            ->filter()
            ->values()
            ->all();
    }

    private function normalizeSpeakers(Request $request, array $existing = []): array
    {
        $result = [];

        foreach ($request->input('pembicara', []) as $index => $item) {
            $nama = trim((string) ($item['nama'] ?? ''));
            if ($nama === '') {
                continue;
            }

            $fotoPath = $existing[$index]['foto'] ?? null;

            if ($request->hasFile("pembicara.$index.foto")) {
                PublicStorageSync::delete(Event::speakerPhotoStoragePath($fotoPath));
                $fotoPath = $request->file("pembicara.$index.foto")->store('pembicara', 'public');
                PublicStorageSync::syncToPublic($fotoPath);
            }

            $result[] = [
                'nama' => $nama,
                'peran' => trim((string) ($item['peran'] ?? '')),
                'jabatan' => trim((string) ($item['jabatan'] ?? '')),
                'bio' => trim((string) ($item['bio'] ?? '')),
                'foto' => $fotoPath,
            ];
        }

        return $result;
    }

    private function normalizeSectionLabels(Request $request): array
    {
        return [
            'agenda' => trim((string) $request->input('judul_agenda', '')) ?: 'Rundown Acara',
            'speakers' => trim((string) $request->input('judul_pembicara', '')) ?: 'Pembicara & Mentor',
            'requirements' => trim((string) $request->input('judul_perlengkapan', '')) ?: 'Hal yang Perlu Disiapkan',
        ];
    }

    private function combineLocationDetail(string $lokasi, ?string $detailLokasi): string
    {
        $main = trim($lokasi);
        $detail = trim((string) $detailLokasi);

        return $detail !== '' ? $main . ' — ' . $detail : $main;
    }

    private function splitLocationDetail(string $locationDetail): array
    {
        if (str_contains($locationDetail, ' — ')) {
            [$main, $detail] = explode(' — ', $locationDetail, 2);

            return [trim($main), trim($detail)];
        }

        return [trim($locationDetail), ''];
    }

    public function selesaikan(Request $request, string $slug)
    {
        $user = Auth::user();
        if (!$user || !in_array($user->role, ['penyelenggara', 'organizer'], true)) {
            abort(403);
        }

        $event = Event::where('share_slug', $slug)
            ->where('organizer_id', $user->id)
            ->firstOrFail();

        if ($event->status !== 'selesai') {
            $event->update([
                'status' => 'selesai',
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Kegiatan berhasil ditandai selesai.',
            'status' => $event->status,
        ]);
    }

    public function destroy(Request $request, string $slug)
    {
        $user = Auth::user();
        if (!$user || !in_array($user->role, ['penyelenggara', 'organizer'], true)) {
            abort(403);
        }

        $event = Event::where('share_slug', $slug)
            ->where('organizer_id', $user->id)
            ->firstOrFail();

        $adaPeserta = $event->registrations()
            ->whereIn('status', ['terdaftar', 'hadir', 'menunggu_pembayaran'])
            ->exists();

        if ($adaPeserta) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak dapat dihapus: sudah ada peserta terdaftar.',
            ], 422);
        }

        \Illuminate\Support\Facades\DB::transaction(function () use ($event) {
            $regIds = $event->registrations()->pluck('id');
            if ($regIds->isNotEmpty()) {
                if (\Illuminate\Support\Facades\Schema::hasTable('notifications')) {
                    \Illuminate\Support\Facades\DB::table('notifications')->whereIn('registration_id', $regIds)->delete();
                }
                if (\Illuminate\Support\Facades\Schema::hasTable('payments')) {
                    $paymentIds = \Illuminate\Support\Facades\DB::table('payments')->whereIn('registration_id', $regIds)->pluck('id');
                    if ($paymentIds->isNotEmpty() && \Illuminate\Support\Facades\Schema::hasTable('payment_webhooks')) {
                        \Illuminate\Support\Facades\DB::table('payment_webhooks')->whereIn('payment_id', $paymentIds)->delete();
                    }
                    \Illuminate\Support\Facades\DB::table('payments')->whereIn('registration_id', $regIds)->delete();
                }
                $event->registrations()->delete();
            }

            if (\Illuminate\Support\Facades\Schema::hasTable('event_categories')) {
                \Illuminate\Support\Facades\DB::table('event_categories')->where('event_id', $event->id)->delete();
            }

            PublicStorageSync::delete($event->imageStoragePath());
            foreach ($event->speakers ?? [] as $speaker) {
                if (!empty($speaker['foto'])) {
                    PublicStorageSync::delete(Event::speakerPhotoStoragePath($speaker['foto']));
                }
            }

            $event->delete();
        });

        return response()->json([
            'success' => true,
            'message' => 'Kegiatan berhasil dihapus.',
        ]);
    }
}