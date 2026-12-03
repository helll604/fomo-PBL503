<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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
        'requirements'
    ];

    protected $casts = [
        'start_at' => 'datetime',
        'end_at' => 'datetime',
        'price' => 'decimal:2',
        'is_sold_out' => 'boolean',
        'agenda' => 'array',
        'speakers' => 'array',
        'requirements' => 'array',
    ];

    public function getGambarUrlAttribute()
    {
        // Jika gambar dari upload baru (ada teks 'events/')
        if (str_starts_with($this->image, 'events/')) {
            return asset('storage/' . $this->image);
        }
        
    // Jika gambar dummy lama (cuma nama file)
    return asset('storage/events/' . $this->image);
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
}