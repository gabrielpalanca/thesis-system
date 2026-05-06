<?php
// app/Services/IncGradeService.php

namespace App\Services;

use App\Models\Grade;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Admin;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class IncGradeService
{
    /**
     * Grant an INC grade to a student
     */
    public function grantInc($studentId, $subjectCode, $schoolYear, $semester, $remarks = null, $gradedBy = null)
    {
        $student = Student::findOrFail($studentId);
        $subject = Subject::where('subject_code', $subjectCode)->firstOrFail();
        
        // Check if grade already exists for this period
        $grade = Grade::where('student_id', $studentId)
            ->where('subject_code', $subjectCode)
            ->where('school_year', $schoolYear)
            ->where('semester', $semester)
            ->first();
        
        // Set INC deadline to 1 year from now
        $deadline = Carbon::now()->addYear();
        
        $data = [
            'student_id' => $studentId,
            'subject_code' => $subjectCode,
            'school_year' => $schoolYear,
            'semester' => $semester,
            'year_level' => $student->year_level,
            'grade' => null,
            'final_grade' => null,
            'grade_status' => 'Incomplete',
            'units_earned' => 0,
            'inc_granted_at' => now(),
            'inc_deadline' => $deadline,
            'inc_remarks' => $remarks,
            'inc_completed_at' => null,
            'inc_completed_by' => null,
            'graded_by' => $gradedBy,
            'date_graded' => now(),
        ];
        
        DB::beginTransaction();
        try {
            if ($grade) {
                $grade->update($data);
            } else {
                $grade = Grade::create($data);
            }
            
            DB::table('notifications')->insert([
                'user_id' => $studentId,
                'type' => 'inc_granted',
                'message' => "⚠️ You have been granted an INC grade in {$subjectCode} - {$subject->subject_name}. Deadline: " . $deadline->format('F j, Y'),
                'status' => 'unread',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            
            DB::commit();
            return $grade;
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to grant INC: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Complete an INC grade (convert to final grade)
     */
    public function completeInc($gradeId, $finalGrade, $completedBy = null, $remarks = null)
    {
        $grade = Grade::with('subject')->findOrFail($gradeId);
        
        if ($grade->grade_status !== 'Incomplete') {
            throw new \Exception('This grade is not an INC.');
        }
        
        $subject = $grade->subject;
        $passingGrade = $subject->passing_grade ?? 75;
        $status = $finalGrade >= $passingGrade ? 'Passed' : 'Failed';
        
        DB::beginTransaction();
        
        try {
            $grade->update([
                'grade' => $finalGrade,
                'final_grade' => $finalGrade,
                'grade_status' => $status,
                'units_earned' => $status === 'Passed' ? $subject->total_units : 0,
                'inc_completed_at' => now(),
                'inc_completed_by' => $completedBy,
                'inc_remarks' => $remarks ? ($grade->inc_remarks ? $grade->inc_remarks . ' | ' . $remarks : $remarks) : $grade->inc_remarks,
            ]);
            
            $this->updateStudentGpa($grade->student_id);
            
            $statusMessage = $status === 'Passed' ? 'PASSED' : 'FAILED';
            DB::table('notifications')->insert([
                'user_id' => $grade->student_id,
                'type' => 'inc_completed',
                'message' => "✅ Your INC in {$grade->subject_code} - {$subject->subject_name} has been completed. Final Grade: {$finalGrade}% ({$statusMessage})",
                'status' => 'unread',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            
            DB::commit();
            return $grade;
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to complete INC: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Process expired INCs - auto-convert to Failed
     */
    public function processExpiredInc()
    {
        $expiredIncs = Grade::with('subject')
            ->where('grade_status', 'Incomplete')
            ->whereNull('inc_completed_at')
            ->where('inc_deadline', '<', now())
            ->get();
        
        $count = 0;
        $failedCount = 0;
        
        foreach ($expiredIncs as $inc) {
            DB::beginTransaction();
            try {
                $subject = $inc->subject;
                
                $inc->update([
                    'grade' => 65,
                    'final_grade' => 65,
                    'grade_status' => 'Failed',
                    'units_earned' => 0,
                    'inc_completed_at' => now(),
                    'inc_remarks' => ($inc->inc_remarks ? $inc->inc_remarks . ' | ' : '') . 'Auto-converted from INC due to expiration',
                ]);
                
                DB::table('notifications')->insert([
                    'user_id' => $inc->student_id,
                    'type' => 'inc_expired',
                    'message' => "❌ Your INC in {$inc->subject_code} - {$subject->subject_name} has EXPIRED and been converted to FAILED. You need to retake this subject.",
                    'status' => 'unread',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                
                $this->updateStudentGpa($inc->student_id);
                DB::commit();
                $count++;
                $failedCount++;
                
            } catch (\Exception $e) {
                DB::rollBack();
                Log::error('Failed to process expired INC ID ' . $inc->id . ': ' . $e->getMessage());
            }
        }
        
        return [
            'total' => $count,
            'failed' => $failedCount
        ];
    }

    /**
     * Get INC statistics for dashboard (active students only)
     */
    public function getIncStats()
    {
        // Base query for active students only
        $baseQuery = function($query) {
            $query->whereHas('student', function($q) {
                $q->whereNotIn('academic_status', ['Dismissed', 'Graduated'])
                  ->where('enrollment_status', '!=', 'Dropped');
            });
        };
        
        $activeCount = Grade::activeInc()->where($baseQuery)->count();
        $expiredCount = Grade::expiredInc()->where($baseQuery)->count();
        
        $expiringCount = Grade::expiringSoon(30)->where($baseQuery)->count();
        
        $criticalCount = Grade::where('grade_status', 'Incomplete')
            ->whereNull('inc_completed_at')
            ->where('inc_deadline', '<=', now()->addDays(7))
            ->where('inc_deadline', '>', now())
            ->where($baseQuery)
            ->count();
        
        $completedCount = Grade::completedInc()->where($baseQuery)->count();
        
        $totalInc = Grade::where('grade_status', 'Incomplete')
            ->where($baseQuery)
            ->count();
        
        // Get students with multiple INCs (active only)
        $studentsWithMultipleIncs = Grade::activeInc()
            ->where($baseQuery)
            ->select('student_id', DB::raw('count(*) as inc_count'))
            ->groupBy('student_id')
            ->having('inc_count', '>', 1)
            ->with('student')
            ->get();
        
        return [
            'active' => $activeCount,
            'expired' => $expiredCount,
            'expiring_soon' => $expiringCount,
            'critical' => $criticalCount,
            'completed' => $completedCount,
            'total' => $totalInc,
            'students_with_multiple' => $studentsWithMultipleIncs,
        ];
    }

    /**
     * Get student's INC summary
     */
    public function getStudentIncSummary($studentId)
    {
        $activeIncs = Grade::with('subject')
            ->where('student_id', $studentId)
            ->activeInc()
            ->get();
        
        $expiredIncs = Grade::with('subject')
            ->where('student_id', $studentId)
            ->expiredInc()
            ->get();
        
        $completedIncs = Grade::with('subject')
            ->where('student_id', $studentId)
            ->completedInc()
            ->get();
        
        return [
            'active' => $activeIncs,
            'expired' => $expiredIncs,
            'completed' => $completedIncs,
            'active_count' => $activeIncs->count(),
            'expired_count' => $expiredIncs->count(),
            'completed_count' => $completedIncs->count(),
        ];
    }

    /**
     * Update student's cumulative GPA
     */
    private function updateStudentGpa($studentId)
    {
        $student = Student::find($studentId);
        if (!$student) return;
        
        $passedGrades = Grade::where('student_id', $studentId)
            ->where('grade_status', 'Passed')
            ->whereNotNull('final_grade')
            ->with('subject')
            ->get();
        
        if ($passedGrades->isEmpty()) {
            $student->cumulative_gpa = 0;
        } else {
            $totalWeighted = 0;
            $totalUnits = 0;
            
            foreach ($passedGrades as $grade) {
                $units = $grade->subject->total_units ?? 0;
                $totalWeighted += ($grade->final_grade * $units);
                $totalUnits += $units;
            }
            
            $student->cumulative_gpa = $totalUnits > 0 ? round($totalWeighted / $totalUnits, 2) : 0;
        }
        
        $student->save();
    }

    /**
     * Send expiration reminders
     */
    public function sendExpirationReminders()
    {
        $expiringIncs = Grade::with(['student', 'subject'])
            ->expiringSoon(14)
            ->get();
        
        $remindersSent = 0;
        
        foreach ($expiringIncs as $inc) {
            DB::table('notifications')->insert([
                'user_id' => $inc->student_id,
                'type' => 'inc_expiring',
                'message' => "⏰ REMINDER: Your INC in {$inc->subject->subject_code} - {$inc->subject->subject_name} will expire on " . 
                    $inc->inc_deadline->format('F j, Y') . ". Please complete requirements before the deadline.",
                'status' => 'unread',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            
            DB::table('notifications')->insert([
                'user_id' => 1,
                'type' => 'inc_expiring',
                'message' => "⏰ Student {$inc->student->full_name} has INC in {$inc->subject->subject_code} expiring on " . $inc->inc_deadline->format('F j, Y'),
                'status' => 'unread',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            
            $remindersSent++;
        }
        
        return $remindersSent;
    }
}