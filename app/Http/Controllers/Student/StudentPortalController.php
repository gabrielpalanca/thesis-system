<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Grade;
use Illuminate\Support\Facades\DB;

class StudentPortalController extends Controller
{
    /**
     * Display the dashboard for the logged‑in student.
     */
    public function index()
    {
        $student = Auth::guard('student')->user();

        // default period
        $defaultSchoolYear = $student->academic_year ?? date('Y') . '-' . (date('Y') + 1);
        $defaultSemester = $student->semester;

        // load grades for period
        $student->load(['grades' => function ($query) use ($defaultSchoolYear, $defaultSemester) {
            $query->where('school_year', $defaultSchoolYear)
                  ->where('semester', $defaultSemester);
        }]);

        // curriculum subjects for current year/sem
        // make sure we only pull each subject once even if duplicates exist
        $curriculumSubjects = Subject::whereIn('subject_code', function ($query) use ($student) {
            $query->select('subject_code')
                  ->from('curriculum_structure')
                  ->where('course_code', $student->course_code)
                  ->where('year_level', $student->year_level)
                  ->where('semester', $student->semester);
        })->distinct('subject_code')->get();

        $displaySubjects = $curriculumSubjects->sortBy('subject_code')->values();

        // compute numeric equivalents
        $gradeEquivalents = [];
        foreach ($student->grades as $grade) {
            $gradeEquivalents[$grade->subject_code] = $this->convertNumericGrade($grade->grade);
        }
        $gpaNumeric = $this->convertNumericGrade($student->cumulative_gpa);

        // load evaluation history for the student - ORDER BY BOTH date AND created_at
        $evaluations = $student->evaluations()
            ->orderBy('evaluation_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        // Process evaluations to add additional data for the view
        foreach ($evaluations as $eval) {
            // Count failing subjects
            $failingCount = 0;
            if (!empty($eval->failed_subjects)) {
                $failedSubjects = json_decode($eval->failed_subjects, true);
                $failingCount = is_array($failedSubjects) ? count($failedSubjects) : 0;
            }
            $eval->failing_count = $failingCount;
            
            // Format status for display
            $statusDisplay = str_replace('_', ' ', $eval->overall_status);
            $statusDisplay = ucwords(strtolower($statusDisplay));
            $eval->status_display = $statusDisplay;
            
            // Determine remarks
            $remarks = $eval->remarks;
            if ($failingCount > 0) {
                $remarks = $failingCount . ' subject(s) are failing';
            } elseif ($remarks == 'Student may proceed conditionally. Must retake failed subjects and complete missing prerequisites.') {
                $remarks = 'Conditional - requires action';
            } elseif (empty($remarks)) {
                $remarks = 'No issues detected';
            }
            $eval->formatted_remarks = $remarks;
            
            // Determine student type based on evaluation
            $studentType = 'Regular';
            if ($failingCount > 0 || $eval->overall_status == 'CONDITIONAL_PROCEED' || $eval->overall_status == 'ACADEMIC_PROBATION') {
                $studentType = 'Irregular';
            }
            $eval->student_type = $studentType;
        }

        return view('student.dashboard', compact(
            'student',
            'displaySubjects',
            'defaultSchoolYear',
            'defaultSemester',
            'gradeEquivalents',
            'gpaNumeric',
            'evaluations'
        ));
    }

    /**
     * Store grades submitted by the student.
     */
    public function store(Request $request)
    {
        $request->validate([
            'school_year' => 'required|string',
            'semester' => 'required|integer',
            'grades' => 'required|array',
            'grades.*.subject_code' => 'required|string',
            'grades.*.grade' => 'nullable|numeric|min:0|max:100'
        ]);

        $student = Auth::guard('student')->user();
        $adminId = 1; // Default admin ID, adjust as needed

        DB::beginTransaction();

        try {
            foreach ($request->grades as $gradeData) {
                if (empty($gradeData['grade'])) {
                    continue;
                }

                $grade = Grade::updateOrCreate(
                    [
                        'student_id' => $student->id,
                        'subject_code' => $gradeData['subject_code'],
                        'school_year' => $request->school_year,
                        'semester' => $request->semester
                    ],
                    [
                        'year_level' => $student->year_level,
                        'grade' => $gradeData['grade'],
                        'grade_status' => $gradeData['grade'] >= 75 ? 'Passed' : 'Failed',
                        'units_earned' => $this->getSubjectUnits($gradeData['subject_code']),
                        'graded_by' => $adminId,
                        'date_graded' => now()
                    ]
                );
            }

            DB::commit();

            return redirect()->route('student.dashboard')
                ->with('success', 'Grades saved successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Failed to save grades: ' . $e->getMessage());
        }
    }

    /**
     * Get subject units by subject code
     */
    private function getSubjectUnits($subjectCode)
    {
        $subject = Subject::where('subject_code', $subjectCode)->first();
        return $subject ? $subject->total_units : 0;
    }

    /**
     * Convert percentage grade to numeric grade (1.0‑5.0 scale).
     * Copied from Admin\StudentController for reuse.
     */
    private function convertNumericGrade($percentage)
    {
        if ($percentage === null) {
            return null;
        }

        $p = floatval($percentage);

        if ($p >= 97) return 1.0;
        if ($p >= 94) return 1.25;
        if ($p >= 91) return 1.5;
        if ($p >= 88) return 1.75;
        if ($p >= 85) return 2.0;
        if ($p >= 82) return 2.25;
        if ($p >= 79) return 2.5;
        if ($p >= 76) return 2.75;
        if ($p >= 73) return 3.0;
        if ($p >= 70) return 3.25;
        if ($p >= 67) return 3.5;
        if ($p >= 64) return 3.75;
        if ($p >= 61) return 4.0;
        if ($p >= 58) return 4.25;
        if ($p >= 55) return 4.5;
        if ($p >= 50) return 4.75;
        return 5.0;
    }
}