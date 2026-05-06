<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AcademicRule extends Model
{
    protected $table = 'academic_rules';

    protected $fillable = [
        'rule_code', 'rule_name', 'rule_type', 'applicable_to',
        'description', 'condition_logic', 'condition_type', 'parameters',
        'evaluation_action', 'violation_message', 'recommendation',
        'is_active', 'priority', 'effective_date', 'expiry_date'
    ];

    protected $casts = [
        'parameters' => 'json',
        'is_active' => 'boolean',
        'effective_date' => 'date',
        'expiry_date' => 'date',
        // Add this to ensure violation_message is always treated as string
        'violation_message' => 'string',
        'recommendation' => 'string',
    ];

    public function evaluationResults()
    {
        return $this->hasMany(EvaluationResult::class, 'rule_id');
    }
}