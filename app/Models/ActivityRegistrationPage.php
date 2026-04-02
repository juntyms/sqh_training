<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityRegistrationPage extends Model
{
    use HasFactory;

    protected $fillable = [
        'activity_id',
        'slug',
        'access_token',
        'is_active',
        'opens_at',
        'closes_at',
        'max_registrations',
        'allow_public_registration',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'opens_at' => 'datetime',
        'closes_at' => 'datetime',
        'allow_public_registration' => 'boolean',
    ];

    public function activity(): BelongsTo
    {
        return $this->belongsTo(Activity::class);
    }
}
