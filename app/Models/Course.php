<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = [
        'course_code', 'course_name', 'total_units_required',
        'duration_years', 'curriculum_version', 'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function students()
    {
        return $this->hasMany(Student::class, 'course_code', 'course_code');
    }

    public function subjects()
    {
        return $this->hasMany(Subject::class, 'course_code', 'course_code');
    }

    public function curriculum()
    {
        return $this->hasMany(CurriculumStructure::class, 'course_code', 'course_code');
    }
}