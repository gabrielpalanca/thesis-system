<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Evaluation extends Model
{
    protected $fillable = [
        'evaluation_code', 'student_id', 'evaluated_for_school_year',
        'evaluated_for_semester', 'evaluated_for_year_level', 'evaluation_date',
        'evaluated_by', 'evaluation_type', 'overall_status',
        'cumulative_gpa', 'semester_gpa', 'total_units_earned',
        'total_units_enrolled', 'total_units_passed', 'total_units_failed',
        'failed_subjects', 'missing_prerequisites', 'incomplete_subjects',
        'at_risk_subjects', 'total_rules_evaluated', 'passed_rules',
        'failed_rules', 'recommendation', 'next_steps', 'remarks'
    ];

    protected $casts = [
        'evaluation_date' => 'date',
        'failed_subjects' => 'json',
        'missing_prerequisites' => 'json',
        'incomplete_subjects' => 'json',
        'at_risk_subjects' => 'json',
        'cumulative_gpa' => 'decimal:2',
        'semester_gpa' => 'decimal:2',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function evaluator()
    {
        return $this->belongsTo(Admin::class, 'evaluated_by');
    }

    public function results()
    {
        return $this->hasMany(EvaluationResult::class);
    }
}