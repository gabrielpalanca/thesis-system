<?php
// app/Services/PrerequisiteService.php

namespace App\Services;

use App\Models\Subject;
use App\Models\Grade;
use App\Models\Student;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PrerequisiteService
{
    /**
     * Check if a student has completed all prerequisites for a subject
     */
    public function checkPrerequisites(Student $student, string $subjectCode, ?string $schoolYear = null, ?int $semester = null): array
    {
        // Get all prerequisites for this subject
        $prerequisites = DB::table('prerequisites')
            ->where('subject_code', $subjectCode)
            ->get();
        
        if ($prerequisites->isEmpty()) {
            return [
                'eligible' => true,
                'missing' => [],
                'message' => 'No prerequisites required.'
            ];
        }
        
        $missingPrerequisites = [];
        $completedPrerequisites = [];
        
        foreach ($prerequisites as $prereq) {
            // Check if student has passed this prerequisite
            $grade = Grade::where('student_id', $student->id)
                ->where('subject_code', $prereq->prerequisite_code)
                ->whereIn('grade_status', ['Passed', 'Completed'])
                ->latest()
                ->first();
            
            $isStrict = $prereq->is_strict ?? true;
            $minGrade = $prereq->minimum_grade ?? 75;
            
            if (!$grade) {
                // No record of taking the subject
                $missingPrerequisites[] = [
                    'subject_code' => $prereq->prerequisite_code,
                    'subject_name' => $this->getSubjectName($prereq->prerequisite_code),
                    'type' => $prereq->prerequisite_type,
                    'required_grade' => $minGrade,
                    'reason' => 'Not yet taken'
                ];
            } elseif ($grade->grade < $minGrade) {
                // Took but failed or grade too low
                $missingPrerequisites[] = [
                    'subject_code' => $prereq->prerequisite_code,
                    'subject_name' => $this->getSubjectName($prereq->prerequisite_code),
                    'type' => $prereq->prerequisite_type,
                    'required_grade' => $minGrade,
                    'actual_grade' => $grade->grade,
                    'reason' => "Grade {$grade->grade}% is below required {$minGrade}%"
                ];
            } else {
                // Completed successfully
                $completedPrerequisites[] = [
                    'subject_code' => $prereq->prerequisite_code,
                    'subject_name' => $this->getSubjectName($prereq->prerequisite_code),
                    'grade' => $grade->grade
                ];
            }
        }
        
        $isEligible = empty($missingPrerequisites) || !$this->hasStrictPrerequisites($prerequisites, $missingPrerequisites);
        
        return [
            'eligible' => $isEligible,
            'missing' => $missingPrerequisites,
            'completed' => $completedPrerequisites,
            'message' => $this->generateMessage($missingPrerequisites, $isEligible)
        ];
    }

    /**
     * Enhanced prerequisite check with INC handling
     */
    public function checkPrerequisitesWithInc(Student $student, string $subjectCode): array
    {
        $prerequisites = DB::table('prerequisites')
            ->where('subject_code', $subjectCode)
            ->get();
        
        if ($prerequisites->isEmpty()) {
            return [
                'eligible' => true,
                'message' => 'No prerequisites required.',
                'missing' => [],
                'incomplete' => [],
                'failed' => [],
                'warning' => []
            ];
        }
        
        $missing = [];
        $incomplete = [];
        $failed = [];
        $warning = [];
        
        foreach ($prerequisites as $prereq) {
            $grade = Grade::where('student_id', $student->id)
                ->where('subject_code', $prereq->prerequisite_code)
                ->latest()
                ->first();
            
            $isStrict = $prereq->is_strict ?? true;
            $minGrade = $prereq->minimum_grade ?? 75;
            
            if (!$grade) {
                // Not taken
                $missing[] = [
                    'subject_code' => $prereq->prerequisite_code,
                    'subject_name' => $this->getSubjectName($prereq->prerequisite_code),
                    'type' => $prereq->prerequisite_type ?? 'Strict Prerequisite',
                ];
                continue;
            }
            
            // Check for INC
            if ($grade->grade_status === 'Incomplete') {
                if ($grade->isExpiredInc()) {
                    // Expired INC = Failed
                    $failed[] = [
                        'subject_code' => $prereq->prerequisite_code,
                        'subject_name' => $this->getSubjectName($prereq->prerequisite_code),
                        'grade' => 'EXPIRED INC',
                        'deadline' => $grade->inc_deadline?->format('Y-m-d'),
                    ];
                } elseif ($grade->isActiveInc()) {
                    // Active INC
                    $incInfo = [
                        'subject_code' => $prereq->prerequisite_code,
                        'subject_name' => $this->getSubjectName($prereq->prerequisite_code),
                        'deadline' => $grade->inc_deadline?->format('Y-m-d'),
                        'days_remaining' => $grade->inc_days_remaining,
                    ];
                    
                    if ($isStrict) {
                        $incomplete[] = $incInfo;
                    } else {
                        $warning[] = $incInfo;
                    }
                }
                
            } elseif ($grade->grade_status === 'Failed' || ($grade->final_grade && $grade->final_grade < $minGrade)) {
                // Failed or below minimum grade
                $failed[] = [
                    'subject_code' => $prereq->prerequisite_code,
                    'subject_name' => $this->getSubjectName($prereq->prerequisite_code),
                    'grade' => $grade->final_grade ?? 'Failed',
                    'required' => $minGrade,
                ];
            }
        }
        
        // Determine eligibility
        $eligible = empty($missing) && empty($failed) && empty($incomplete);
        
        return [
            'eligible' => $eligible,
            'missing' => $missing,
            'incomplete' => $incomplete,
            'failed' => $failed,
            'warning' => $warning,
            'message' => $this->generateEnhancedMessage($missing, $incomplete, $failed, $warning, $eligible),
        ];
    }

    /**
     * Generate enhanced message for prerequisites
     */
    private function generateEnhancedMessage($missing, $incomplete, $failed, $warning, $eligible): string
    {
        $messages = [];
        
        foreach ($missing as $m) {
            $messages[] = "Must take {$m['subject_code']} - {$m['subject_name']}";
        }
        
        foreach ($failed as $f) {
            $messages[] = "Must retake {$f['subject_code']} - {$f['subject_name']} (Failed)";
        }
        
        foreach ($incomplete as $i) {
            $days = $i['days_remaining'] ?? '?';
            $deadline = isset($i['deadline']) ? Carbon::parse($i['deadline'])->format('M d, Y') : 'N/A';
            $messages[] = "Must complete INC in {$i['subject_code']} - {$i['subject_name']} (Deadline: {$deadline}, {$days} days remaining)";
        }
        
        foreach ($warning as $w) {
            $messages[] = "Recommended: Complete INC in {$w['subject_code']} before taking this subject";
        }
        
        if (empty($messages)) {
            return 'All prerequisites satisfied.';
        }
        
        if (!$eligible) {
            return 'Cannot enroll. ' . implode('. ', $messages);
        }
        
        return 'Warning: ' . implode('. ', $messages);
    }

    /**
     * Check if there are any strict prerequisites missing
     */
    private function hasStrictPrerequisites($prerequisites, $missingPrerequisites): bool
    {
        $strictPrereqCodes = $prerequisites->where('prerequisite_type', 'Strict Prerequisite')
            ->pluck('prerequisite_code')
            ->toArray();
        
        $missingCodes = array_column($missingPrerequisites, 'subject_code');
        
        return !empty(array_intersect($strictPrereqCodes, $missingCodes));
    }

    /**
     * Get subject name from code
     */
    private function getSubjectName($subjectCode): string
    {
        $subject = Subject::where('subject_code', $subjectCode)->first();
        return $subject ? $subject->subject_name : $subjectCode;
    }

    /**
     * Generate user-friendly message
     */
    private function generateMessage($missingPrerequisites, $isEligible): string
    {
        if (empty($missingPrerequisites)) {
            return 'All prerequisites satisfied.';
        }
        
        $messages = [];
        foreach ($missingPrerequisites as $missing) {
            if ($missing['type'] === 'Strict Prerequisite') {
                $messages[] = "Must complete {$missing['subject_code']} - {$missing['subject_name']} with grade ≥ {$missing['required_grade']}%";
            } elseif ($missing['type'] === 'Recommended Prerequisite') {
                $messages[] = "Recommended: {$missing['subject_code']} - {$missing['subject_name']}";
            } else {
                $messages[] = "Missing: {$missing['subject_code']} - {$missing['subject_name']}";
            }
        }
        
        if (!$isEligible) {
            return "Cannot enroll. " . implode('. ', $messages);
        }
        
        return "Warning: " . implode('. ', $messages);
    }

    /**
     * Get all available subjects for a student considering prerequisites
     */
    public function getAvailableSubjects(Student $student): array
    {
        // Get all curriculum subjects for this student's course and year
        $curriculumSubjects = Subject::whereIn('subject_code', function ($query) use ($student) {
            $query->select('subject_code')
                  ->from('curriculum_structure')
                  ->where('course_code', $student->course_code)
                  ->where('year_level', $student->year_level);
        })->get();
        
        $available = [];
        $unavailable = [];
        
        foreach ($curriculumSubjects as $subject) {
            $check = $this->checkPrerequisitesWithInc($student, $subject->subject_code);
            
            // Check if already enrolled/passed
            $existingGrade = Grade::where('student_id', $student->id)
                ->where('subject_code', $subject->subject_code)
                ->whereIn('grade_status', ['Passed', 'Enrolled'])
                ->first();
            
            if ($existingGrade) {
                $unavailable[] = [
                    'subject' => $subject,
                    'status' => 'already_taken',
                    'message' => 'Already ' . strtolower($existingGrade->grade_status)
                ];
            } elseif ($check['eligible']) {
                $available[] = [
                    'subject' => $subject,
                    'prerequisites' => $check
                ];
            } else {
                $unavailable[] = [
                    'subject' => $subject,
                    'status' => 'prerequisites_missing',
                    'message' => $check['message']
                ];
            }
        }
        
        return [
            'available' => $available,
            'unavailable' => $unavailable
        ];
    }
}