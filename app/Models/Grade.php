<?php
// app/Models/Grade.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Grade extends Model
{
    protected $fillable = [
        'student_id', 
        'subject_code', 
        'grade', 
        'numeric_grade', 
        'final_grade', 
        'units_earned',
        'school_year', 
        'semester', 
        'year_level', 
        'grade_status',
        'is_retake', 
        'original_grade_id', 
        'graded_by', 
        'grade_remarks', 
        'date_graded',
        'inc_granted_at',
        'inc_deadline',
        'inc_completed_at',
        'inc_remarks',
        'inc_completed_by'
    ];

    protected $casts = [
        'grade' => 'decimal:2',
        'numeric_grade' => 'decimal:2',
        'final_grade' => 'decimal:2',
        'units_earned' => 'decimal:1',
        'is_retake' => 'boolean',
        'date_graded' => 'date',
        'inc_granted_at' => 'datetime',
        'inc_deadline' => 'datetime',
        'inc_completed_at' => 'datetime',
    ];

    protected $appends = [
        'inc_days_remaining',
        'inc_status_label',
        'inc_status_color'
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class, 'subject_code', 'subject_code');
    }

    public function gradedBy()
    {
        return $this->belongsTo(Admin::class, 'graded_by');
    }

    public function incCompletedBy()
    {
        return $this->belongsTo(Admin::class, 'inc_completed_by');
    }

    public function originalGrade()
    {
        return $this->belongsTo(Grade::class, 'original_grade_id');
    }

    public function retakeGrades()
    {
        return $this->hasMany(Grade::class, 'original_grade_id');
    }

    /**
     * Check if this is an active INC (not completed and not expired)
     */
    public function isActiveInc(): bool
    {
        return $this->grade_status === 'Incomplete' 
            && $this->inc_completed_at === null
            && ($this->inc_deadline === null || !Carbon::parse($this->inc_deadline)->isPast());
    }

    /**
     * Check if this INC is expired
     */
    public function isExpiredInc(): bool
    {
        return $this->grade_status === 'Incomplete'
            && $this->inc_completed_at === null
            && $this->inc_deadline !== null
            && Carbon::parse($this->inc_deadline)->isPast();
    }

    /**
     * Check if this INC is completed
     */
    public function isCompletedInc(): bool
    {
        return $this->grade_status === 'Incomplete' && $this->inc_completed_at !== null;
    }

    /**
     * Get days remaining until deadline
     */
    public function getIncDaysRemainingAttribute(): ?int
    {
        if (!$this->inc_deadline || $this->inc_completed_at) {
            return null;
        }
        
        return now()->diffInDays(Carbon::parse($this->inc_deadline), false);
    }

    /**
     * Get status label for display
     */
    public function getIncStatusLabelAttribute(): string
    {
        if ($this->inc_completed_at) {
            return 'Completed';
        }
        
        if ($this->isExpiredInc()) {
            return 'Expired';
        }
        
        if ($this->isActiveInc()) {
            $days = $this->inc_days_remaining;
            if ($days === null) return 'Active (No Deadline)';
            if ($days <= 7) return 'Critical';
            if ($days <= 30) return 'Expiring Soon';
            return 'Active';
        }
        
        return 'N/A';
    }

    /**
     * Get status color for display
     */
    public function getIncStatusColorAttribute(): string
    {
        if ($this->inc_completed_at) {
            return 'success';
        }
        
        if ($this->isExpiredInc()) {
            return 'danger';
        }
        
        if ($this->isActiveInc()) {
            $days = $this->inc_days_remaining;
            if ($days === null) return 'warning';
            if ($days <= 7) return 'danger';
            if ($days <= 30) return 'warning';
            return 'info';
        }
        
        return 'secondary';
    }

    /**
     * Scope for active INCs
     */
    public function scopeActiveInc($query)
    {
        return $query->where('grade_status', 'Incomplete')
            ->whereNull('inc_completed_at')
            ->where(function($q) {
                $q->whereNull('inc_deadline')
                  ->orWhere('inc_deadline', '>', now());
            });
    }

    /**
     * Scope for expired INCs
     */
    public function scopeExpiredInc($query)
    {
        return $query->where('grade_status', 'Incomplete')
            ->whereNull('inc_completed_at')
            ->where('inc_deadline', '<=', now());
    }

    /**
     * Scope for expiring soon INCs (within 30 days)
     */
    public function scopeExpiringSoon($query, $days = 30)
    {
        return $query->where('grade_status', 'Incomplete')
            ->whereNull('inc_completed_at')
            ->where('inc_deadline', '<=', now()->addDays($days))
            ->where('inc_deadline', '>', now());
    }

    /**
     * Scope for completed INCs
     */
    public function scopeCompletedInc($query)
    {
        return $query->where('grade_status', 'Incomplete')
            ->whereNotNull('inc_completed_at');
    }

    /**
     * Get the latest grade for a subject
     */
    public function scopeLatestForSubject($query, $studentId, $subjectCode)
    {
        return $query->where('student_id', $studentId)
                    ->where('subject_code', $subjectCode)
                    ->latest('created_at')
                    ->first();
    }
}