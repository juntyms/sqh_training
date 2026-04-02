<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ActivityStaff extends Model
{
    use HasFactory;

    protected $table = 'activity_staff';

    protected $fillable = [
        'activity_id',
        'staff_id',
        'registration_no',
        'registered_by',
        'registration_date',
        'participation_status_id',
        'check_in_time',
        'check_out_time',
        'fee_amount',
        'payment_status_id',
        'remarks',
    ];

    protected $casts = [
        'registration_date' => 'datetime',
        'check_in_time' => 'datetime',
        'check_out_time' => 'datetime',
        'fee_amount' => 'decimal:2',
    ];

    public function activity(): BelongsTo
    {
        return $this->belongsTo(Activity::class);
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(Staff::class);
    }

    public function registeredBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'registered_by');
    }

    public function participationStatus(): BelongsTo
    {
        return $this->belongsTo(ParticipationStatus::class);
    }

    public function paymentStatus(): BelongsTo
    {
        return $this->belongsTo(PaymentStatus::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(StaffActivityPayment::class);
    }

    public function evaluationSubmissions(): HasMany
    {
        return $this->hasMany(EvaluationSubmission::class);
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class);
    }
}
