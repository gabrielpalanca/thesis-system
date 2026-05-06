<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EvaluationLog extends Model
{
    protected $fillable = [
        'student_id', 'admin_id', 'action_type', 'action_description',
        'ip_address', 'user_agent', 'before_state', 'after_state'
    ];

    protected $casts = [
        'before_state' => 'json',
        'after_state' => 'json',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }
}