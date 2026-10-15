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
    ];

    protected $casts = [
        'start_at' => 'datetime',
        'end_at' => 'datetime',
        'price' => 'decimal:2',
        'is_sold_out' => 'boolean',
    ];

    public function organizer()
    {
        return $this->belongsTo(User::class, 'organizer_id');
    }
    public function categories()
    {
        return $this->belongsToMany(Category::class, 'event_categories');
    }
}