<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Certificate extends Model
{
    use HasFactory;

    protected $fillable = [
        'activity_id',
        'staff_id',
        'activity_staff_id',
        'certificate_template_id',
        'certificate_status_id',
        'certificate_no',
        'pdf_path',
        'issued_at',
        'emailed_at',
        'generated_by',
    ];

    protected $casts = [
        'issued_at' => 'datetime',
        'emailed_at' => 'datetime',
    ];

    public function activity(): BelongsTo
    {
        return $this->belongsTo(Activity::class);
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(Staff::class);
    }

    public function activityStaff(): BelongsTo
    {
        return $this->belongsTo(ActivityStaff::class);
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(CertificateTemplate::class, 'certificate_template_id');
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(CertificateStatus::class, 'certificate_status_id');
    }

    public function generatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'generated_by');
    }
}
