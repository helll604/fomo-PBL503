<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'status', 'google_id', 'phone', 'address', 'avatar'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    
    public function organizerProfile()
    {
        return $this->hasOne(\App\Models\OrganizerProfile::class, 'user_id');
    }

    /**
     * Resolve the relative path on the public disk for the user's avatar.
     */
    public function avatarStoragePath(): ?string
    {
        if (blank($this->avatar)) {
            return null;
        }

        if (str_starts_with($this->avatar, 'http://') || str_starts_with($this->avatar, 'https://')) {
            return null;
        }

        $path = ltrim($this->avatar, '/');
        if (str_starts_with($path, 'storage/')) {
            $path = substr($path, 8);
        }

        return str_starts_with($path, 'avatars/') ? $path : 'avatars/' . $path;
    }

    /**
     * Resolve the public URL for the user's avatar across all pages and navbars.
     */
    public function getAvatarUrlAttribute(): ?string
    {
        if (blank($this->avatar)) {
            return null;
        }

        if (str_starts_with($this->avatar, 'http://') || str_starts_with($this->avatar, 'https://')) {
            return $this->avatar;
        }

        $path = $this->avatarStoragePath();

        return $path ? asset('storage/' . $path) : null;
    }
}