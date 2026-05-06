<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CurriculumStructure extends Model
{
    protected $table = 'curriculum_structure';

    protected $fillable = [
        'course_code', 'year_level', 'semester', 'subject_code',
        'is_core_requirement', 'min_grade_required', 'max_attempts_allowed',
        'sequence_order', 'prerequisite_of'
    ];

    protected $casts = [
        'is_core_requirement' => 'boolean',
        'min_grade_required' => 'decimal:2',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class, 'course_code', 'course_code');
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class, 'subject_code', 'subject_code');
    }
}