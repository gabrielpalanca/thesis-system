<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    protected $fillable = [
        'subject_code', 'subject_name', 'description', 'category',
        'lecture_hours', 'laboratory_hours', 'lecture_units', 'laboratory_units',
        'total_units', 'year_level', 'semester', 'course_code',
        'offering_type', 'passing_grade', 'is_required', 'has_prerequisite'
    ];

    protected $casts = [
        'is_required' => 'boolean',
        'has_prerequisite' => 'boolean',
        'passing_grade' => 'decimal:2',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class, 'course_code', 'course_code');
    }

    public function prerequisites()
    {
        return $this->hasMany(Prerequisite::class, 'subject_code', 'subject_code');
    }

    public function requiredFor()
    {
        return $this->hasMany(Prerequisite::class, 'prerequisite_code', 'subject_code');
    }

    public function grades()
    {
        return $this->hasMany(Grade::class, 'subject_code', 'subject_code');
    }

    public function curriculumItems()
    {
        return $this->hasMany(CurriculumStructure::class, 'subject_code', 'subject_code');
    }
}