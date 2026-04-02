<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Activity extends Model
{
    use HasFactory;

    protected $fillable = [
        'activity_type_id',
        'activity_status_id',
        'registration_link_mode_id',
        'title',
        'description',
        'start_datetime',
        'end_datetime',
        'venue',
        'training_provider',
        'organizer_user_id',
        'registration_fee',
        'budget_amount',
        'max_participants',
        'requires_evaluation',
        'certificate_enabled',
        'notes',
    ];

    protected $casts = [
        'start_datetime' => 'datetime',
        'end_datetime' => 'datetime',
        'registration_fee' => 'decimal:2',
        'budget_amount' => 'decimal:2',
        'requires_evaluation' => 'boolean',
        'certificate_enabled' => 'boolean',
    ];

    public function type(): BelongsTo
    {
        return $this->belongsTo(ActivityType::class, 'activity_type_id');
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(ActivityStatus::class, 'activity_status_id');
    }

    public function registrationLinkMode(): BelongsTo
    {
        return $this->belongsTo(RegistrationLinkMode::class);
    }

    public function organizer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'organizer_user_id');
    }

    public function registrationPage(): HasOne
    {
        return $this->hasOne(ActivityRegistrationPage::class);
    }

    public function links(): HasMany
    {
        return $this->hasMany(ActivityLink::class);
    }

    public function speakers(): BelongsToMany
    {
        return $this->belongsToMany(Speaker::class, 'activity_speakers')
            ->withPivot(['topic', 'speaking_order'])
            ->withTimestamps();
    }

    public function activitySpeakers(): HasMany
    {
        return $this->hasMany(ActivitySpeaker::class);
    }

    public function activityStaff(): HasMany
    {
        return $this->hasMany(ActivityStaff::class);
    }

    public function expenses(): HasMany
    {
        return $this->hasMany(ActivityExpense::class);
    }

    public function evaluationForms(): HasMany
    {
        return $this->hasMany(EvaluationForm::class);
    }

    public function evaluationSubmissions(): HasMany
    {
        return $this->hasMany(EvaluationSubmission::class);
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class);
    }

    public function emailLogs(): HasMany
    {
        return $this->hasMany(EmailLog::class);
    }

    public function defaultLink()
    {
        return $this->hasOne(ActivityLink::class)->where('is_default', true);
    }
    public function registrationLinks()
    {
        return $this->hasMany(ActivityLink::class)
            ->whereHas('linkType', fn($q) => $q->where('name', 'Registration Link'));
    }
}
