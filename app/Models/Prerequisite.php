<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prerequisite extends Model
{
    protected $fillable = [
        'subject_code',
        'prerequisite_code',
        'prerequisite_type',
        'minimum_grade',
        'is_strict',
        'relationship_notes',
    ];

    protected $casts = [
        'minimum_grade' => 'decimal:2',
        'is_strict' => 'boolean',
    ];

    public function subject()
    {
        return $this->belongsTo(Subject::class, 'subject_code', 'subject_code');
    }

    public function prerequisiteSubject()
    {
        return $this->belongsTo(Subject::class, 'prerequisite_code', 'subject_code');
    }
}