<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;

class Student extends Authenticatable
{
    use Notifiable;
    use HasFactory;

    protected $guard = 'student';

    protected $fillable = [
        'student_no',
        'firstname',
        'middlename',
        'lastname',
        'full_name',
        'email',
        'password',
        'course_code',
        'year_level',
        'semester',
        'academic_year',
        'academic_status',
        'enrollment_status',
        'date_enrolled',
        'expected_graduation',
        'cumulative_gpa',
        'total_units_earned',
        'total_units_enrolled',
        'is_graduating',        // ADDED
        'max_units_allowed',     // ADDED
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'date_enrolled' => 'date',
        'expected_graduation' => 'date',
        'cumulative_gpa' => 'decimal:2',
        'is_graduating' => 'boolean',  // ADDED
    ];

    public function setPasswordAttribute($value)
    {
        $this->attributes['password'] = Hash::make($value);
    }

    public function course()
    {
        return $this->belongsTo(Course::class, 'course_code', 'course_code');
    }

    public function grades()
    {
        return $this->hasMany(Grade::class);
    }

    public function evaluations()
    {
        return $this->hasMany(Evaluation::class);
    }

    public function latestEvaluation()
    {
        return $this->hasOne(Evaluation::class)->latestOfMany();
    }
}