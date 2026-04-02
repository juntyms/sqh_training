<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLink extends Model
{
    use HasFactory;

    protected $fillable = [
        'activity_id',
        'link_type_id',
        'title',
        'url',
        'is_system_generated',
        'is_default',
        'is_active',
        'description',
    ];

    protected $casts = [
        'is_system_generated' => 'boolean',
        'is_default' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function activity(): BelongsTo
    {
        return $this->belongsTo(Activity::class);
    }

    public function linkType(): BelongsTo
    {
        return $this->belongsTo(LinkType::class);
    }
}
