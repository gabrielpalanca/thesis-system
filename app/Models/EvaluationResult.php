<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EvaluationResult extends Model
{
    protected $fillable = [
        'evaluation_id', 'rule_id', 'rule_status', 'condition_evaluated',
        'actual_value', 'expected_value', 'deviation', 'feedback_message',
        'subjects_involved'
    ];

    protected $casts = [
        'deviation' => 'decimal:2',
        'subjects_involved' => 'json',
    ];

    public function evaluation()
    {
        return $this->belongsTo(Evaluation::class);
    }

    public function rule()
    {
        return $this->belongsTo(AcademicRule::class, 'rule_id');
    }
}