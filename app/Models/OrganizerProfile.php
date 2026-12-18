<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrganizerProfile extends Model
{
    use HasFactory;

    protected $primaryKey = 'user_id';
    public $incrementing = false;
    protected $keyType = 'int';

    protected $fillable = [
        'user_id',
        'organization_name',
        'pic_name',
        'whatsapp',
        'address',
        'bank_type',
        'bank_account',
        'account_name',
        'bio',
        'instagram',
        'website',
        'verification_status',
        'verified_at',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}