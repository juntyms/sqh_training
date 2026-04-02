<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Speaker extends Model
{
    use HasFactory;

    protected $fillable = [
        'fullname',
        'email',
        'mobile_no',
        'organization',
        'designation',
        'bio',
    ];

    public function activities(): BelongsToMany
    {
        return $this->belongsToMany(Activity::class, 'activity_speakers')
            ->withPivot(['topic', 'speaking_order'])
            ->withTimestamps();
    }

    public function activitySpeakers(): HasMany
    {
        return $this->hasMany(ActivitySpeaker::class);
    }
}
