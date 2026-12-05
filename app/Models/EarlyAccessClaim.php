<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EarlyAccessClaim extends Model
{
    protected $fillable = [
        'email',
        'marketing_consent',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'marketing_consent' => 'boolean',
    ];

    /**
     * Ambil hingga 3 inisial huruf depan dari pendaftar Early Access terbaru.
     *
     * @return array<int, string>
     */
    public static function latestAvatars(int $limit = 3): array
    {
        return static::query()
            ->latest('id')
            ->limit($limit)
            ->pluck('email')
            ->map(fn (string $email) => mb_strtoupper(mb_substr(trim($email), 0, 1)) ?: 'F')
            ->values()
            ->all();
    }
}
