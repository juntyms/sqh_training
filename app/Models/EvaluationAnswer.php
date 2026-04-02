<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EvaluationAnswer extends Model
{
    use HasFactory;

    protected $fillable = [
        'evaluation_submission_id',
        'evaluation_question_id',
        'answer_text',
        'answer_number',
        'answer_boolean',
        'selected_option_id',
    ];

    protected $casts = [
        'answer_number' => 'decimal:2',
        'answer_boolean' => 'boolean',
    ];

    public function submission(): BelongsTo
    {
        return $this->belongsTo(EvaluationSubmission::class, 'evaluation_submission_id');
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(EvaluationQuestion::class, 'evaluation_question_id');
    }

    public function selectedOption(): BelongsTo
    {
        return $this->belongsTo(EvaluationQuestionOption::class, 'selected_option_id');
    }
}
