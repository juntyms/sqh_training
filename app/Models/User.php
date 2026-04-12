<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'firstname',
        'middlename',
        'lastname',
        'email',
        'mobile_no',
        'password',
        'is_active',
        'email_verified_at',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'email_verified_at' => 'datetime',
        'last_login_at' => 'datetime',
        'password' => 'hashed',
    ];

    // public function roles(): BelongsToMany
    // {
    //     return $this->belongsToMany(Role::class, 'model_has_roles', 'model_id', 'role_id')
    //         ->withTimestamps();
    // }

    public function organizedActivities(): HasMany
    {
        return $this->hasMany(Activity::class, 'organizer_user_id');
    }

    public function registeredActivityStaff(): HasMany
    {
        return $this->hasMany(ActivityStaff::class, 'registered_by');
    }

    public function receivedPayments(): HasMany
    {
        return $this->hasMany(StaffActivityPayment::class, 'received_by');
    }

    public function enteredExpenses(): HasMany
    {
        return $this->hasMany(ActivityExpense::class, 'entered_by');
    }

    public function createdEvaluationForms(): HasMany
    {
        return $this->hasMany(EvaluationForm::class, 'created_by');
    }

    public function generatedCertificates(): HasMany
    {
        return $this->hasMany(Certificate::class, 'generated_by');
    }

    public function generatedReports(): HasMany
    {
        return $this->hasMany(Report::class, 'generated_by');
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class);
    }

    public function getFullNameAttribute(): string
    {
        return trim(implode(' ', array_filter([
            $this->firstname,
            $this->middlename,
            $this->lastname,
        ])));
    }

    public function hasRole(string $roleName): bool
    {
        return $this->roles()->where('name', $roleName)->exists();
    }

    public function adminlte_image()
    {
        return asset('images.png');
    }
}
