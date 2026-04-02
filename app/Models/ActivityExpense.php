<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityExpense extends Model
{
    use HasFactory;

    protected $fillable = [
        'activity_id',
        'expense_category_id',
        'expense_status_id',
        'entered_by',
        'expense_date',
        'description',
        'vendor',
        'quantity',
        'unit_cost',
        'total_amount',
        'official_receipt_no',
        'attachment_path',
        'remarks',
    ];

    protected $casts = [
        'expense_date' => 'date',
        'quantity' => 'decimal:2',
        'unit_cost' => 'decimal:2',
        'total_amount' => 'decimal:2',
    ];

    public function activity(): BelongsTo
    {
        return $this->belongsTo(Activity::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ExpenseCategory::class, 'expense_category_id');
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(ExpenseStatus::class, 'expense_status_id');
    }

    public function enteredBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'entered_by');
    }
}
