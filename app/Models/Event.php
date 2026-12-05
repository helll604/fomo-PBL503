<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'organizer_id', 
        'title', 
        'description', 
        'image', 
        'start_at', 
        'end_at', 
        'registration_deadline',
        'location_type', 
        'location_detail', 
        'visibility', 
        'share_slug', 
        'ticket_type', 
        'price', 
        'quota', 
        'remaining_quota', 
        'status', 
        'is_sold_out', 
        'agenda', 
        'speakers', 
        'requirements',
        'section_labels'
    ];

    protected $casts = [
        'start_at' => 'datetime',
        'end_at' => 'datetime',
        'registration_deadline' => 'datetime',
        'price' => 'decimal:2',
        'is_sold_out' => 'boolean',
        'agenda' => 'array',
        'speakers' => 'array',
        'requirements' => 'array',
        'section_labels' => 'array',
    ];

    public function sectionLabel(string $key, string $default): string
    {
        $label = trim((string) data_get($this->section_labels, $key, ''));

        return $label !== '' ? $label : $default;
    }

    public function getGambarUrlAttribute(): ?string
    {
        return static::resolveImageUrl($this->image);
    }

    /**
     * Normalize an event banner path on the public disk.
     */
    public function imageStoragePath(): ?string
    {
        return static::normalizeStoragePath($this->image, 'events');
    }

    /**
     * Normalize a speaker photo path on the public disk.
     */
    public static function speakerPhotoStoragePath(?string $foto): ?string
    {
        return static::normalizeStoragePath($foto, 'pembicara');
    }

    /**
     * Resolve an event banner URL from storage, public/images/events, or external URL.
     */
    public static function resolveImageUrl(?string $image): ?string
    {
        return static::resolvePublicAssetUrl($image, 'events', ['images/events']);
    }

    /**
     * Resolve a speaker photo URL from storage, public/images, or external URL.
     */
    public static function resolveSpeakerPhotoUrl(?string $foto): ?string
    {
        return static::resolvePublicAssetUrl($foto, 'pembicara', ['images/events', 'images']);
    }

    private static function normalizeStoragePath(?string $value, string $defaultFolder): ?string
    {
        if (blank($value) || preg_match('~^https?://~i', $value)) {
            return null;
        }

        $clean = ltrim(str_replace('\\', '/', $value), '/');
        if (str_starts_with($clean, 'storage/')) {
            $clean = substr($clean, 8);
        }

        if ($clean === '' || str_starts_with($clean, 'images/')) {
            return null;
        }

        return str_contains($clean, '/') ? $clean : $defaultFolder . '/' . $clean;
    }

    /**
     * @param  array<int, string>  $publicDirs
     */
    private static function resolvePublicAssetUrl(?string $value, string $defaultFolder, array $publicDirs): ?string
    {
        if (blank($value)) {
            return null;
        }

        if (preg_match('~^https?://~i', $value)) {
            return $value;
        }

        $clean = ltrim(str_replace('\\', '/', $value), '/');
        if (str_starts_with($clean, 'storage/')) {
            $clean = substr($clean, 8);
        }

        if ($clean === '') {
            return null;
        }

        if (str_starts_with($clean, 'images/') && file_exists(public_path($clean))) {
            return asset($clean);
        }

        $storagePath = str_contains($clean, '/') ? $clean : $defaultFolder . '/' . $clean;

        if (Storage::disk('public')->exists($storagePath)) {
            return asset('storage/' . $storagePath);
        }

        if (!str_contains($clean, '/')) {
            foreach ($publicDirs as $dir) {
                if (file_exists(public_path($dir . '/' . $clean))) {
                    return asset($dir . '/' . $clean);
                }
            }
        } elseif (file_exists(public_path($clean))) {
            return asset($clean);
        }

        return asset('storage/' . $storagePath);
    }

        public function getAgendaFormattedAttribute()
    {
        $agenda = $this->agenda ?? [];
        
        return collect($agenda)->map(function ($item) {
            return [
                'jam' => $item['waktu'] ?? $item['jam'] ?? '-',
                'judul' => $item['judul'] ?? '',
                'desc' => $item['deskripsi'] ?? $item['desc'] ?? '',
            ];
        })->toArray();
    }

    public function organizer()
    {
        return $this->belongsTo(User::class, 'organizer_id');
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'event_categories');
    }

    public function registrations()
    {
        return $this->hasMany(\App\Models\Registration::class);
    }

    /**
     * Automatically mark published events as finished once their scheduled date is reached.
     */
    public static function syncExpiredEvents(): void
    {
        static::where('status', 'published')
            ->whereDate('start_at', '<=', now()->toDateString())
            ->update(['status' => 'selesai']);
    }

    public function isEnded(): bool
    {
        if (in_array($this->status, ['selesai', 'dibatalkan'], true)) {
            return true;
        }

        return $this->start_at !== null
            && $this->start_at->copy()->startOfDay()->lte(now()->startOfDay());
    }

    public function isDeadlinePassed(): bool
    {
        return $this->registration_deadline !== null
            && now()->gt($this->registration_deadline);
    }

    public function confirmedRegistrationsCount(): int
    {
        return $this->registrations()
            ->whereIn('status', ['terdaftar', 'hadir', 'menunggu_pembayaran'])
            ->count();
    }

    public function waitinglistCount(): int
    {
        return $this->registrations()
            ->where('status', 'waitinglist')
            ->count();
    }

    public function remainingSlots(): int
    {
        return max(0, (int) $this->quota - $this->confirmedRegistrationsCount());
    }

    public function isQuotaFull(): bool
    {
        return $this->remainingSlots() <= 0 || (bool) $this->is_sold_out;
    }

    public function syncQuotaState(): void
    {
        $remaining = $this->remainingSlots();
        $this->update([
            'remaining_quota' => $remaining,
            'is_sold_out' => $remaining <= 0,
        ]);
    }
}