<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LinkType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
    ];

    public function activityLinks(): HasMany
    {
        return $this->hasMany(ActivityLink::class);
    }
}
