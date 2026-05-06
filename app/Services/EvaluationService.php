<?php
// app/Services/EvaluationService.php

namespace App\Services;

use App\Models\Student;
use App\Models\AcademicRule;
use App\Models\Evaluation;
use App\Models\EvaluationResult;
use App\Models\Grade;
use App\Models\Prerequisite;
use App\Models\Subject;
use App\Models\CurriculumStructure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Carbon\Carbon;

class EvaluationService
{
    protected $incService;
    protected $prerequisiteService;
    
    public function __construct()
    {
        $this->incService = app(IncGradeService::class);
        $this->prerequisiteService = app(PrerequisiteService::class);
    }

    /**
     * Evaluate a student's academic record
     */
    public function evaluateStudent($studentId, $schoolYear = null, $semester = null)
    {
        $student = Student::with(['grades.subject', 'course'])->findOrFail($studentId);

        // Use current school year if not provided
        $currentAY = \App\Models\AcademicYear::where('is_current', true)->first();
        $schoolYear = $schoolYear ?? ($currentAY->school_year ?? date('Y') . '-' . (date('Y')+1));
        $semester = $semester ?? $student->semester;

        // Compute metrics
        $gpa = $this->computeGPA($student, $schoolYear, $semester);
        $units = $this->computeUnits($student, $schoolYear, $semester);
        $failedSubjects = $this->getFailedSubjects($student, $schoolYear, $semester);
        $activeIncs = $this->getActiveIncs($student);
        $missingPrerequisites = $this->checkMissingPrerequisites($student);
        
        // Check if student is eligible for graduation
        $isGraduating = $this->checkGraduationEligibility($student);
        
        // Get curriculum completion status
        $curriculumCompletion = $this->checkCurriculumCompletion($student);

        // Create evaluation record
        $evaluation = new Evaluation();
        $evaluation->evaluation_code = 'EVAL-' . date('Ymd') . '-' . Str::random(6);
        $evaluation->student_id = $studentId;
        $evaluation->evaluated_for_school_year = $schoolYear;
        $evaluation->evaluated_for_semester = $semester;
        $evaluation->evaluated_for_year_level = $student->year_level;
        $evaluation->setAttribute('evaluation_date', now());
        $evaluation->evaluated_by = Auth::guard('admin')->id() ?? 1;
        $evaluation->evaluation_type = 'Automatic';
        $evaluation->setAttribute('cumulative_gpa', round($gpa['cumulative'], 2));
        $evaluation->setAttribute('semester_gpa', round($gpa['semester'], 2));
        $evaluation->total_units_earned = $units['earned'];
        $evaluation->total_units_enrolled = $units['enrolled'];
        $evaluation->total_units_passed = $units['passed'];
        $evaluation->total_units_failed = $units['failed'];
        $evaluation->failed_subjects = !empty($failedSubjects) ? json_encode($failedSubjects) : null;
        $evaluation->incomplete_subjects = !empty($activeIncs) ? json_encode($activeIncs) : null;
        $evaluation->missing_prerequisites = !empty($missingPrerequisites) ? json_encode($missingPrerequisites) : null;
        $evaluation->save();

        // Evaluate ALL active rules
        $rules = AcademicRule::where('is_active', true)->orderBy('priority')->get();
        $passedRules = 0;
        $failedRules = 0;
        $warningRules = 0;
        
        // Track specific rule failures for status determination
        $hasGradeFailure = false;
        $hasPrerequisiteFailure = false;
        $hasGpaFailure = false;
        $hasProgressionFailure = false;

        foreach ($rules as $rule) {
            $result = $this->executeRuleCondition($rule, $student, $evaluation, $gpa, $units, $failedSubjects, $missingPrerequisites, $activeIncs);
            
            EvaluationResult::create([
                'evaluation_id' => $evaluation->id,
                'rule_id' => $rule->id,
                'rule_status' => $result['status'],
                'condition_evaluated' => $rule->condition_logic,
                'actual_value' => $result['actual'] ?? null,
                'expected_value' => $result['expected'] ?? null,
                'deviation' => $result['deviation'] ?? null,
                'feedback_message' => $result['message'] ?? $rule->violation_message,
                'subjects_involved' => json_encode($result['subjects'] ?? []),
            ]);

            if ($result['status'] === 'PASSED') {
                $passedRules++;
            } elseif ($result['status'] === 'FAILED') {
                $failedRules++;
                
                // Track specific failures for status determination
                if ($rule->rule_type === 'Grade Requirement') {
                    $hasGradeFailure = true;
                }
                if ($rule->rule_type === 'Prerequisite') {
                    $hasPrerequisiteFailure = true;
                }
                if ($rule->rule_type === 'GPA Requirement') {
                    $hasGpaFailure = true;
                }
                if ($rule->rule_type === 'Progression') {
                    $hasProgressionFailure = true;
                }
            } elseif ($result['status'] === 'WARNING') {
                $warningRules++;
            }
        }

        $evaluation->total_rules_evaluated = count($rules);
        $evaluation->passed_rules = $passedRules;
        $evaluation->failed_rules = $failedRules;
        
        // Determine overall status with comprehensive logic
        $evaluation->overall_status = $this->determineOverallStatus(
            $evaluation,
            $hasGradeFailure,
            $hasPrerequisiteFailure,
            $hasGpaFailure,
            $hasProgressionFailure,
            !empty($failedSubjects),
            !empty($missingPrerequisites),
            count($activeIncs) > 0,
            $isGraduating,
            $curriculumCompletion
        );
        
        $evaluation->recommendation = $this->generateRecommendation($evaluation, $activeIncs, $failedSubjects);
        $evaluation->save();

        // Update student cumulative GPA and units
        $student->cumulative_gpa = $gpa['cumulative'];
        $student->total_units_earned = $units['earned'];
        
        // Update student's academic status based on evaluation
        $this->updateStudentAcademicStatus($student, $evaluation->overall_status, $isGraduating);
        
        $student->save();

        return $evaluation;
    }

    /**
 * Determine overall status with proper academic classification hierarchy
 * 
 * Status Hierarchy (from best to worst):
 * 1. FOR_GRADUATION - Completed all requirements
 * 2. QUALIFIED_TO_PROCEED - No issues, can proceed normally
 * 3. CONDITIONAL_PROCEED - Can proceed with conditions (INCs, exactly 1 failed subject)
 * 4. NOT_QUALIFIED - Multiple failures or missing prerequisites, cannot proceed
 * 5. ACADEMIC_PROBATION - GPA below threshold, needs improvement (still can proceed conditionally)
 * 6. FOR_DISMISSAL - Repeated failures, risk of expulsion
 */
private function determineOverallStatus(
    $evaluation, 
    $hasGradeFailure = false, 
    $hasPrerequisiteFailure = false, 
    $hasGpaFailure = false, 
    $hasProgressionFailure = false, 
    $hasFailedSubjects = false, 
    $hasMissingPrereqs = false, 
    $hasActiveIncs = false,
    $isGraduating = false,
    $curriculumCompletion = []
) {
    // ========== 1. GRADUATION (Highest Priority) ==========
    if ($isGraduating && ($curriculumCompletion['missing'] ?? 0) == 0) {
        return 'FOR_GRADUATION';
    }
    
    // Get detailed metrics for accurate classification
    $cumulativeGpa = $evaluation->cumulative_gpa ?? 0;
    $failedSubjectsList = json_decode($evaluation->failed_subjects, true) ?: [];
    $failedSubjectsCount = count($failedSubjectsList);
    $failedUnits = $evaluation->total_units_failed ?? 0;
    $activeIncCount = count(json_decode($evaluation->incomplete_subjects, true) ?: []);
    $missingPrereqCount = count(json_decode($evaluation->missing_prerequisites, true) ?: []);
    
    // Get consecutive probation count
    $consecutiveProbation = $this->getConsecutiveProbationCount($evaluation->student_id);
    
    // ========== 2. DISMISSAL (Worst Case) ==========
    // Dismissal criteria:
    // - Failed more than 12 units in a single semester
    // - Cumulative GPA below 60%
    // - On probation for 2 consecutive semesters
    if ($failedUnits > 12 || $cumulativeGpa < 60 || $consecutiveProbation >= 2) {
        return 'FOR_DISMISSAL';
    }
    
    // ========== 3. NOT QUALIFIED (Check BEFORE Probation) ==========
    // Not qualified criteria:
    // - Multiple failed subjects (2 or more) AND missing prerequisites
    // - Failed subjects AND missing prerequisites (any count)
    // - Failed units between 3 and 6 with missing prerequisites
    // - 3 or more failed subjects regardless of prerequisites
    if (($failedSubjectsCount >= 2 && $hasMissingPrereqs) || 
        ($hasFailedSubjects && $hasMissingPrereqs) || 
        ($failedSubjectsCount >= 3) ||
        ($failedUnits > 0 && $failedUnits <= 6 && $hasMissingPrereqs)) {
        return 'NOT_QUALIFIED';
    }
    
    // ========== 4. ACADEMIC PROBATION (Can still recover) ==========
    // Probation criteria:
    // - GPA below 75% but above 60%
    // - Failed more than 6 units but less than 12
    // - Failed 2 or more subjects (without missing prerequisites)
    // - First-time academic deficiency
    if ($hasGpaFailure || ($failedUnits > 6 && $failedUnits <= 12) || ($failedSubjectsCount >= 2 && !$hasMissingPrereqs)) {
        return 'ACADEMIC_PROBATION';
    }
    
    // ========== 5. CONDITIONAL PROCEED ==========
    // Conditional proceed criteria:
    // - Has active INCs (can proceed but must complete)
    // - Exactly 1 failed subject AND no missing prerequisites
    // - Missing prerequisites only (can proceed conditionally)
    if ($hasActiveIncs) {
        return 'CONDITIONAL_PROCEED';
    }
    
    if ($failedSubjectsCount == 1 && !$hasMissingPrereqs && !$hasGpaFailure) {
        return 'CONDITIONAL_PROCEED';
    }
    
    if ($hasMissingPrereqs && $failedSubjectsCount == 0 && !$hasGpaFailure) {
        return 'CONDITIONAL_PROCEED';
    }
    
    // ========== 6. QUALIFIED TO PROCEED ==========
    // Qualified criteria:
    // - No failed subjects
    // - No missing prerequisites
    // - No active INCs
    // - GPA >= 75%
    if (!$hasFailedSubjects && !$hasMissingPrereqs && !$hasActiveIncs && $cumulativeGpa >= 75) {
        return 'QUALIFIED_TO_PROCEED';
    }
    
    // Default fallback - treat as qualified
    return 'QUALIFIED_TO_PROCEED';
}

    /**
     * Get number of consecutive probationary statuses for a student
     */
    private function getConsecutiveProbationCount($studentId)
    {
        $probationCount = 0;
        $evaluations = Evaluation::where('student_id', $studentId)
            ->orderBy('evaluation_date', 'desc')
            ->take(3)
            ->get();
        
        foreach ($evaluations as $eval) {
            if ($eval->overall_status === 'ACADEMIC_PROBATION') {
                $probationCount++;
            } else {
                break; // Stop counting if not consecutive
            }
        }
        
        return $probationCount;
    }

    /**
     * Generate recommendation with specific messages based on status
     */
    private function generateRecommendation($evaluation, $activeIncs, $failedSubjects)
    {
        $activeIncCount = count($activeIncs);
        $failedCount = count($failedSubjects);
        $failedUnits = $evaluation->total_units_failed ?? 0;
        $cumulativeGpa = $evaluation->cumulative_gpa ?? 0;
        
        switch ($evaluation->overall_status) {
            case 'FOR_GRADUATION':
                return '🎓 Congratulations! Student has completed all curriculum requirements and is eligible for graduation.';
                
            case 'QUALIFIED_TO_PROCEED':
                return '✅ Student is qualified to proceed to the next semester/year level. No academic issues detected.';
                
            case 'CONDITIONAL_PROCEED':
                if ($activeIncCount > 0) {
                    $subjects = implode(', ', array_column($activeIncs, 'subject_code'));
                    return "⚠️ Student may proceed conditionally. Must complete {$activeIncCount} INC grade(s): {$subjects}. Deadline: " . 
                        ($activeIncs[0]['deadline'] ?? 'varies') . ". Please check INC Management for details.";
                }
                if ($failedCount == 1) {
                    $failedSubject = $failedSubjects[0]['subject_code'] ?? 'subject';
                    return "⚠️ Student may proceed conditionally. Must retake 1 failed subject: {$failedSubject}.";
                }
                if (!empty($evaluation->missing_prerequisites)) {
                    return "⚠️ Student may proceed conditionally. Must complete missing prerequisites before taking advanced courses.";
                }
                return '⚠️ Student may proceed conditionally. Please address academic deficiencies.';
                
            case 'NOT_QUALIFIED':
                if ($failedCount > 0) {
                    $subjects = implode(', ', array_column($failedSubjects, 'subject_code'));
                    return "❌ Student is NOT QUALIFIED to proceed due to {$failedCount} failed subject(s): {$subjects}. Academic advising strongly recommended.";
                }
                return "❌ Student is NOT QUALIFIED to proceed. Please consult with academic adviser for remedial plan.";
                
            case 'ACADEMIC_PROBATION':
                $reason = $cumulativeGpa < 75 ? "GPA of {$cumulativeGpa}% is below 75%" : "Failed {$failedCount} subject(s) ({$failedUnits} units)";
                return "⚠️ STUDENT PLACED ON ACADEMIC PROBATION: {$reason}. Must improve academic performance next semester to avoid dismissal. Mandatory advising session required.";
                
            case 'FOR_DISMISSAL':
                $reason = $cumulativeGpa < 60 ? "GPA below 60%" : "Failed {$failedUnits} units";
                return "🚨 CRITICAL: Student is at risk of ACADEMIC DISMISSAL due to {$reason}. Immediate intervention required. Schedule meeting with Department Chair.";
                
            default:
                return 'Evaluation completed. Please review details for specific recommendations.';
        }
    }

    /**
     * Update student's academic status with proper mapping
     * FIXED: For FOR_DISMISSAL, set academic_status to 'For Dismissal'
     */
    private function updateStudentAcademicStatus($student, $overallStatus, $isGraduating)
    {
        if ($isGraduating) {
            $student->academic_status = 'Graduated';
            $student->enrollment_status = 'Not Enrolled';
            $student->is_graduating = true;
        } else {
            switch ($overallStatus) {
                case 'FOR_DISMISSAL':
                    // Set academic_status to 'For Dismissal' so admin can identify students needing confirmation
                    $student->academic_status = 'For Dismissal';
                    // Do NOT change enrollment_status - student remains in active list
                    break;
                case 'ACADEMIC_PROBATION':
                    $student->academic_status = 'Probationary';
                    break;
                case 'CONDITIONAL_PROCEED':
                case 'NOT_QUALIFIED':
                    $student->academic_status = 'Irregular';
                    break;
                case 'QUALIFIED_TO_PROCEED':
                    $student->academic_status = 'Regular';
                    break;
                default:
                    $student->academic_status = 'Regular';
            }
        }
    }

    /**
     * Execute a single rule's condition
     */
    private function executeRuleCondition($rule, $student, $evaluation, $gpa, $units, $failedSubjects, $missingPrerequisites, $activeIncs)
    {
        $result = [
            'status' => 'PASSED',
            'actual' => null,
            'expected' => null,
            'deviation' => null,
            'message' => null,
            'subjects' => [],
        ];

        $parameters = $rule->parameters ?? [];

        switch ($rule->rule_type) {
            case 'Grade Requirement':
                $passingGrade = $parameters['min_grade'] ?? 75;
                $failedGrades = [];
                $gradeCheck = $this->checkGradeRequirements($student, $evaluation, $passingGrade, $failedGrades);
                
                if (!$gradeCheck['passed']) {
                    $result['status'] = 'FAILED';
                    $result['actual'] = $gradeCheck['failed_count'];
                    $result['expected'] = 0;
                    $result['message'] = $rule->violation_message;
                    $result['subjects'] = $gradeCheck['failed_subjects'];
                }
                break;
                
            case 'Progression':
                $maxFailedUnits = $parameters['max_failed_units'] ?? 9;
                $failedUnits = $evaluation->total_units_failed ?? 0;
                
                if ($failedUnits > $maxFailedUnits) {
                    $result['status'] = 'FAILED';
                    $result['actual'] = $failedUnits;
                    $result['expected'] = $maxFailedUnits;
                    $result['deviation'] = $failedUnits - $maxFailedUnits;
                    $result['message'] = $rule->violation_message;
                }
                break;
                
            case 'Prerequisite':
                if (count($missingPrerequisites) > 0) {
                    $result['status'] = 'FAILED';
                    $result['actual'] = count($missingPrerequisites);
                    $result['expected'] = 0;
                    $result['message'] = $rule->violation_message;
                    $result['subjects'] = $missingPrerequisites;
                }
                break;
                
            case 'GPA Requirement':
                $minGpaPercentage = $parameters['min_gpa_percentage'] ?? 75;
                $cumulativeGpa = $evaluation->cumulative_gpa ?? 0;
                
                if ($cumulativeGpa < $minGpaPercentage) {
                    $result['status'] = 'FAILED';
                    $result['actual'] = $cumulativeGpa;
                    $result['expected'] = $minGpaPercentage;
                    $result['deviation'] = round($minGpaPercentage - $cumulativeGpa, 2);
                    $result['message'] = $rule->violation_message;
                }
                break;
                
            case 'Academic Load':
                $maxUnits = $parameters['max_units'] ?? 24;
                if ($evaluation->total_units_enrolled > $maxUnits) {
                    $result['status'] = 'WARNING';
                    $result['actual'] = $evaluation->total_units_enrolled;
                    $result['expected'] = $maxUnits;
                    $result['deviation'] = $evaluation->total_units_enrolled - $maxUnits;
                    $result['message'] = $rule->violation_message;
                }
                break;
                
            case 'Retention':
                $minGpaForRetention = $parameters['min_gpa'] ?? 75;
                $maxFailedSubjects = $parameters['max_failed_subjects'] ?? 3;
                $failedCount = count($failedSubjects);
                
                if ($evaluation->cumulative_gpa < $minGpaForRetention || $failedCount > $maxFailedSubjects) {
                    $result['status'] = 'FAILED';
                    $result['actual'] = $evaluation->cumulative_gpa . ' GPA, ' . $failedCount . ' failed subjects';
                    $result['expected'] = $minGpaForRetention . ' GPA, ≤ ' . $maxFailedSubjects . ' failed subjects';
                    $result['message'] = $rule->violation_message;
                }
                break;
                
            case 'Graduation':
                $isEligible = $this->checkGraduationEligibility($student);
                if (!$isEligible && $student->year_level == 4 && $student->semester == 2) {
                    $result['status'] = 'FAILED';
                    $result['actual'] = 'Not eligible';
                    $result['expected'] = 'Eligible for graduation';
                    $result['message'] = $rule->violation_message;
                }
                break;
                
            case 'Curriculum Compliance':
                $missingSubjects = $this->getMissingCurriculumSubjects($student);
                if (count($missingSubjects) > 0) {
                    $result['status'] = 'FAILED';
                    $result['actual'] = count($missingSubjects) . ' missing subjects';
                    $result['expected'] = 0;
                    $result['message'] = $rule->violation_message;
                    $result['subjects'] = $missingSubjects;
                }
                break;
                
            default:
                if (!empty($rule->condition_logic) && $rule->condition_type === 'PHP') {
                    try {
                        $evalResult = $this->evaluateConditionSafely($rule->condition_logic, [
                            'student' => $student,
                            'evaluation' => $evaluation,
                            'cumulativeGpa' => $evaluation->cumulative_gpa,
                            'semesterGpa' => $evaluation->semester_gpa,
                            'totalUnitsEnrolled' => $evaluation->total_units_enrolled,
                            'totalUnitsPassed' => $evaluation->total_units_passed,
                            'totalUnitsFailed' => $evaluation->total_units_failed,
                            'failedSubjects' => $failedSubjects,
                            'missingPrerequisites' => $missingPrerequisites,
                            'activeIncs' => $activeIncs,
                        ]);
                        
                        if (!$evalResult) {
                            $result['status'] = 'FAILED';
                            $result['message'] = $rule->violation_message;
                        }
                    } catch (\Exception $e) {
                        \Log::error('Rule evaluation failed: ' . $rule->rule_code . ' - ' . $e->getMessage());
                        $result['status'] = 'PASSED';
                    }
                }
                break;
        }

        return $result;
    }

    /**
     * Safely evaluate PHP condition logic
     */
    private function evaluateConditionSafely($conditionCode, $context)
    {
        extract($context);
        
        $conditionCode = trim($conditionCode);
        if (str_starts_with($conditionCode, 'return')) {
            $conditionCode = substr($conditionCode, 6);
            $conditionCode = rtrim($conditionCode, ';');
        }
        
        try {
            return (bool) eval('return (' . $conditionCode . ');');
        } catch (\ParseError $e) {
            \Log::error('Parse error in rule condition: ' . $e->getMessage());
            return true;
        }
    }

    /**
     * Check grade requirements for all subjects
     */
    private function checkGradeRequirements($student, $evaluation, $passingGrade, &$failedGrades)
    {
        $failedGrades = [];
        $grades = Grade::where('student_id', $student->id)
            ->where('school_year', $evaluation->evaluated_for_school_year)
            ->where('semester', $evaluation->evaluated_for_semester)
            ->whereNotNull('final_grade')
            ->where('grade_status', '!=', 'Incomplete')
            ->with('subject')
            ->get();
        
        foreach ($grades as $grade) {
            $subjectPassing = $grade->subject->passing_grade ?? $passingGrade;
            if ($grade->final_grade < $subjectPassing) {
                $failedGrades[] = [
                    'subject_code' => $grade->subject_code,
                    'subject_name' => $grade->subject->subject_name ?? '',
                    'grade' => $grade->final_grade,
                    'required' => $subjectPassing,
                ];
            }
        }
        
        return [
            'passed' => count($failedGrades) === 0,
            'failed_count' => count($failedGrades),
            'failed_subjects' => $failedGrades,
        ];
    }

    /**
     * Get missing curriculum subjects for a student
     */
    private function getMissingCurriculumSubjects($student)
    {
        $curriculumSubjects = CurriculumStructure::where('course_code', $student->course_code)
            ->pluck('subject_code')
            ->toArray();
        
        $passedSubjects = Grade::where('student_id', $student->id)
            ->where('grade_status', 'Passed')
            ->pluck('subject_code')
            ->toArray();
        
        $missing = array_diff($curriculumSubjects, $passedSubjects);
        
        $missingDetails = [];
        foreach ($missing as $subjectCode) {
            $subject = Subject::where('subject_code', $subjectCode)->first();
            $missingDetails[] = [
                'subject_code' => $subjectCode,
                'subject_name' => $subject->subject_name ?? $subjectCode,
            ];
        }
        
        return $missingDetails;
    }

    /**
     * Check curriculum completion status
     */
    private function checkCurriculumCompletion($student)
    {
        $curriculumSubjects = CurriculumStructure::where('course_code', $student->course_code)
            ->pluck('subject_code')
            ->toArray();
        
        $passedSubjects = Grade::where('student_id', $student->id)
            ->where('grade_status', 'Passed')
            ->pluck('subject_code')
            ->toArray();
        
        $completed = array_intersect($curriculumSubjects, $passedSubjects);
        $missing = array_diff($curriculumSubjects, $passedSubjects);
        
        return [
            'total_required' => count($curriculumSubjects),
            'completed' => count($completed),
            'missing' => count($missing),
            'completion_rate' => count($curriculumSubjects) > 0 
                ? round((count($completed) / count($curriculumSubjects)) * 100, 2) 
                : 0,
        ];
    }

    /**
     * Compute GPA for student
     */
    private function computeGPA($student, $schoolYear, $semester)
    {
        // Semester GPA
        $semesterGrades = Grade::where('student_id', $student->id)
            ->where('school_year', $schoolYear)
            ->where('semester', $semester)
            ->where('grade_status', '!=', 'Incomplete')
            ->with('subject')
            ->get();

        $semesterTotalPoints = 0;
        $semesterTotalUnits = 0;
        foreach ($semesterGrades as $grade) {
            $units = $grade->subject->total_units ?? 0;
            if ($grade->final_grade !== null) {
                $semesterTotalPoints += $grade->final_grade * $units;
                $semesterTotalUnits += $units;
            }
        }
        $semesterGpa = $semesterTotalUnits > 0 ? round($semesterTotalPoints / $semesterTotalUnits, 2) : 0.00;

        // Cumulative GPA
        $allGrades = Grade::where('student_id', $student->id)
            ->whereNotNull('final_grade')
            ->where('grade_status', 'Passed')
            ->with('subject')
            ->get();

        $cumulativeTotalPoints = 0;
        $cumulativeTotalUnits = 0;
        foreach ($allGrades as $grade) {
            $units = $grade->subject->total_units ?? 0;
            $cumulativeTotalPoints += $grade->final_grade * $units;
            $cumulativeTotalUnits += $units;
        }
        $cumulativeGpa = $cumulativeTotalUnits > 0 ? round($cumulativeTotalPoints / $cumulativeTotalUnits, 2) : 0.00;

        return [
            'semester' => $semesterGpa,
            'cumulative' => $cumulativeGpa,
        ];
    }

    /**
     * Compute units for student
     */
    private function computeUnits($student, $schoolYear, $semester)
    {
        $enrolled = Grade::where('student_id', $student->id)
            ->where('school_year', $schoolYear)
            ->where('semester', $semester)
            ->with('subject')
            ->get()
            ->sum(function ($grade) {
                return $grade->subject->total_units ?? 0;
            });

        $passed = Grade::where('student_id', $student->id)
            ->where('school_year', $schoolYear)
            ->where('semester', $semester)
            ->where('grade_status', 'Passed')
            ->with('subject')
            ->get()
            ->sum(function ($grade) {
                return $grade->subject->total_units ?? 0;
            });

        $failed = Grade::where('student_id', $student->id)
            ->where('school_year', $schoolYear)
            ->where('semester', $semester)
            ->where('grade_status', 'Failed')
            ->with('subject')
            ->get()
            ->sum(function ($grade) {
                return $grade->subject->total_units ?? 0;
            });

        $expiredIncUnits = Grade::where('student_id', $student->id)
            ->where('grade_status', 'Incomplete')
            ->where('inc_deadline', '<=', now())
            ->whereNull('inc_completed_at')
            ->with('subject')
            ->get()
            ->sum(function ($grade) {
                return $grade->subject->total_units ?? 0;
            });

        $totalEarned = Grade::where('student_id', $student->id)
            ->where('grade_status', 'Passed')
            ->with('subject')
            ->get()
            ->sum(function ($grade) {
                return $grade->subject->total_units ?? 0;
            });

        $failed += $expiredIncUnits;

        return [
            'enrolled' => $enrolled,
            'passed' => $passed,
            'failed' => $failed,
            'earned' => $totalEarned,
        ];
    }

    /**
     * Get failed subjects for a student
     */
    private function getFailedSubjects($student, $schoolYear, $semester)
    {
        $failed = Grade::where('student_id', $student->id)
            ->where('school_year', $schoolYear)
            ->where('semester', $semester)
            ->where('grade_status', 'Failed')
            ->with('subject')
            ->get()
            ->map(function ($grade) {
                return [
                    'subject_code' => $grade->subject_code,
                    'subject_name' => $grade->subject->subject_name ?? '',
                    'grade' => $grade->final_grade,
                    'units' => $grade->subject->total_units ?? 0,
                ];
            })
            ->toArray();

        $expiredInc = Grade::where('student_id', $student->id)
            ->where('grade_status', 'Incomplete')
            ->where('inc_deadline', '<=', now())
            ->whereNull('inc_completed_at')
            ->with('subject')
            ->get()
            ->map(function ($grade) {
                return [
                    'subject_code' => $grade->subject_code,
                    'subject_name' => $grade->subject->subject_name ?? '',
                    'grade' => 'INC (expired)',
                    'units' => $grade->subject->total_units ?? 0,
                ];
            })
            ->toArray();

        return array_merge($failed, $expiredInc);
    }

    /**
     * Get active INCs for a student
     */
    private function getActiveIncs($student)
    {
        return Grade::where('student_id', $student->id)
            ->where('grade_status', 'Incomplete')
            ->whereNull('inc_completed_at')
            ->where(function($q) {
                $q->whereNull('inc_deadline')
                  ->orWhere('inc_deadline', '>', now());
            })
            ->with('subject')
            ->get()
            ->map(function ($grade) {
                return [
                    'subject_code' => $grade->subject_code,
                    'subject_name' => $grade->subject->subject_name ?? '',
                    'deadline' => $grade->inc_deadline ? $grade->inc_deadline->format('Y-m-d') : 'No deadline',
                    'days_remaining' => $grade->inc_days_remaining,
                    'units' => $grade->subject->total_units ?? 0,
                ];
            })
            ->toArray();
    }

    /**
     * Check missing prerequisites for a student
     */
    private function checkMissingPrerequisites($student)
    {
        $missing = [];
        
        $subjectsToTake = Subject::where('course_code', $student->course_code)
            ->where('year_level', $student->year_level)
            ->where('semester', $student->semester)
            ->get();

        foreach ($subjectsToTake as $subject) {
            $prerequisites = Prerequisite::where('subject_code', $subject->subject_code)
                ->where('is_strict', true)
                ->with('prerequisiteSubject')
                ->get();
            
            foreach ($prerequisites as $pre) {
                $passed = Grade::where('student_id', $student->id)
                    ->where('subject_code', $pre->prerequisite_code)
                    ->where('grade_status', 'Passed')
                    ->exists();
                
                if (!$passed) {
                    $missing[] = [
                        'subject_code' => $subject->subject_code,
                        'subject_name' => $subject->subject_name,
                        'missing_prerequisite' => $pre->prerequisite_code,
                        'prerequisite_name' => $pre->prerequisiteSubject->subject_name ?? $pre->prerequisite_code,
                    ];
                }
            }
        }
        
        return $missing;
    }

    /**
     * Check if student is eligible for graduation
     */
    private function checkGraduationEligibility($student)
    {
        if ($student->year_level < 4) {
            return false;
        }
        
        $curriculumSubjects = CurriculumStructure::where('course_code', $student->course_code)
            ->pluck('subject_code')
            ->toArray();
        
        $passedSubjects = Grade::where('student_id', $student->id)
            ->where('grade_status', 'Passed')
            ->pluck('subject_code')
            ->toArray();
        
        $activeIncs = Grade::where('student_id', $student->id)
            ->where('grade_status', 'Incomplete')
            ->whereNull('inc_completed_at')
            ->count();
        
        $failedSubjects = Grade::where('student_id', $student->id)
            ->where('grade_status', 'Failed')
            ->count();
        
        $allSubjectsPassed = empty(array_diff($curriculumSubjects, $passedSubjects));
        $noActiveIncs = $activeIncs == 0;
        $noFailedSubjects = $failedSubjects == 0;
        
        return $allSubjectsPassed && $noActiveIncs && $noFailedSubjects;
    }

    /**
     * Batch evaluate multiple students
     */
    public function evaluateStudentsBatch(array $studentIds, string $schoolYear): array
    {
        $evaluated = 0;
        $skipped = 0;

        foreach ($studentIds as $studentId) {
            $student = Student::find($studentId);
            if (!$student) {
                $skipped++;
                continue;
            }

            $semester = $student->semester;

            $exists = Evaluation::where('student_id', $studentId)
                ->where('evaluated_for_school_year', $schoolYear)
                ->where('evaluated_for_semester', $semester)
                ->exists();

            if ($exists) {
                $skipped++;
                continue;
            }

            $this->evaluateStudent($studentId, $schoolYear, $semester);
            $evaluated++;
        }

        return [
            'evaluated' => $evaluated,
            'skipped'   => $skipped,
        ];
    }
}