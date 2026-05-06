<?php

namespace App\Services;

use App\Models\Student;
use App\Models\Grade;
use App\Models\Subject;
use App\Models\Prerequisite;
use Carbon\Carbon;

class EnrollmentStatusService
{
    /**
     * Determine if a student is Regular or Irregular based on their academic progress
     */
    public function determineAcademicStatus(Student $student): string
    {
        // Check for currently failed subjects (that haven't been passed yet)
        if ($this->hasCurrentFailedSubjects($student)) {
            return 'Irregular';
        }

        // Check for missing prerequisites
        if ($this->hasMissingPrerequisites($student)) {
            return 'Irregular';
        }

        // Check if taking incomplete course load (only if currently enrolled)
        if ($this->hasIncompleteCourseLoad($student)) {
            return 'Irregular';
        }

        // Check if student is on extended program (exceeding normal duration)
        if ($this->isOnExtendedProgram($student)) {
            return 'Irregular';
        }

        // Check for multiple previous semesters (indicates extended time) – refined
        if ($this->hasExtendedEnrollmentHistory($student)) {
            return 'Irregular';
        }

        // All checks passed - student is regular
        return 'Regular';
    }

    /**
     * Check if student currently has any failed subjects that haven't been passed yet.
     */
    private function hasCurrentFailedSubjects(Student $student): bool
    {
        $latestGrades = Grade::where('student_id', $student->id)
            ->select('subject_code', 'grade_status')
            ->orderBy('created_at', 'desc')
            ->get()
            ->unique('subject_code');

        foreach ($latestGrades as $grade) {
            if ($grade->grade_status === 'Failed') {
                return true;
            }
        }
        return false;
    }

    /**
     * Check if student has missing prerequisites
     */
    private function hasMissingPrerequisites(Student $student): bool
    {
        $requiredSubjects = Subject::where('course_code', $student->course_code)
            ->where('year_level', $student->year_level)
            ->where('semester', $student->semester)
            ->get();

        foreach ($requiredSubjects as $subject) {
            $strictPrerequisites = Prerequisite::where('subject_code', $subject->subject_code)
                ->where('is_strict', true)
                ->get();

            foreach ($strictPrerequisites as $prerequisite) {
                $passedPrereq = Grade::where('student_id', $student->id)
                    ->where('subject_code', $prerequisite->prerequisite_code)
                    ->where('grade_status', 'Passed')
                    ->exists();

                if (!$passedPrereq) {
                    return true;
                }
            }
        }
        return false;
    }

    /**
     * Check if student is not taking the full required course load – only counts if they are currently enrolled.
     */
    private function hasIncompleteCourseLoad(Student $student): bool
    {
        $requiredSubjects = Subject::where('course_code', $student->course_code)
            ->where('year_level', $student->year_level)
            ->where('semester', $student->semester)
            ->count();

        if ($requiredSubjects === 0) {
            return false;
        }

        $schoolYear = \App\Models\AcademicYear::where('is_current', true)->first()?->school_year 
            ?? date('Y') . '-' . (date('Y') + 1);

        // Count subjects student is currently enrolled in (has a grade record for this period)
        $enrolledSubjects = Grade::where('student_id', $student->id)
            ->where('school_year', $schoolYear)
            ->where('semester', $student->semester)
            ->distinct('subject_code')
            ->count();

        // If they have zero enrolled subjects this semester, we cannot say they have an incomplete load.
        // They might not be enrolled yet. So only flag if they are enrolled ( >0 ) and still less than required.
        if ($enrolledSubjects === 0) {
            return false;
        }

        return $enrolledSubjects < $requiredSubjects;
    }

    /**
     * Check if student is on an extended program (beyond normal 4 years)
     */
    private function isOnExtendedProgram(Student $student): bool
    {
        if (!$student->date_enrolled || !$student->expected_graduation) {
            return false;
        }

        $enrolledYear = Carbon::parse($student->date_enrolled)->year;
        $expectedGraduationYear = Carbon::parse($student->expected_graduation)->year;
        $actualDuration = $expectedGraduationYear - $enrolledYear;

        return $actualDuration > 4;
    }

    /**
     * Check if student has extended enrollment history (stayed in same year level more than twice)
     */
    private function hasExtendedEnrollmentHistory(Student $student): bool
    {
        $schoolYear = \App\Models\AcademicYear::where('is_current', true)->first()?->school_year 
            ?? date('Y') . '-' . (date('Y') + 1);

        $distinctEnrollments = Grade::where('student_id', $student->id)
            ->where('year_level', $student->year_level)
            ->distinct('school_year')
            ->count('school_year');

        // If enrolled in same year level more than twice, they're irregular (allows one repeat)
        return $distinctEnrollments > 2;
    }

    /**
     * Get a detailed breakdown of why a student is Regular or Irregular
     */
    public function getStatusBreakdown(Student $student): array
    {
        return [
            'status' => $this->determineAcademicStatus($student),
            'details' => [
                'has_current_failed_subjects' => $this->hasCurrentFailedSubjects($student),
                'has_missing_prerequisites' => $this->hasMissingPrerequisites($student),
                'has_incomplete_load' => $this->hasIncompleteCourseLoad($student),
                'on_extended_program' => $this->isOnExtendedProgram($student),
                'extended_enrollment' => $this->hasExtendedEnrollmentHistory($student),
            ],
            'failed_subjects_count' => Grade::where('student_id', $student->id)
                ->where('grade_status', 'Failed')
                ->count(),
        ];
    }
}