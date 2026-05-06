<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Evaluation;
use App\Models\Grade;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class DownloadController extends Controller
{
    public function index()
    {
        $years = Evaluation::distinct('evaluated_for_school_year')
            ->orderBy('evaluated_for_school_year', 'desc')
            ->pluck('evaluated_for_school_year');

        $semesters = [1 => 'First Semester', 2 => 'Second Semester', 3 => 'Summer'];

        $students = Student::orderBy('lastname')
            ->orderBy('firstname')
            ->get(['id', 'student_no', 'firstname', 'lastname', 'middlename', 'full_name', 'course_code', 'year_level', 'semester', 'cumulative_gpa']);

        return view('admin.downloads.index', compact('years', 'semesters', 'students'));
    }

    public function download(Request $request)
    {
        $request->validate([
            'academic_year' => 'required|string',
            'semester'      => 'required|integer|in:1,2,3',
            'student_id'    => 'required|exists:students,id',
        ]);

        $academicYear = $request->academic_year;
        $semester = $request->semester;
        $studentId = $request->student_id;

        // Get student with course
        $student = Student::with('course')->findOrFail($studentId);

        // ===== FIXED: CORRECT YEAR LEVEL COMPUTATION =====
        // Current academic year of student (e.g., 2027-2028)
        $currentAcademicYear = $student->academic_year;
        
        // Selected academic year (e.g., 2026-2027)
        $selectedAcademicYear = $academicYear;
        
        // Extract start years
        $currentStartYear = (int)substr($currentAcademicYear, 0, 4);
        $selectedStartYear = (int)substr($selectedAcademicYear, 0, 4);
        
        // Calculate how many years difference
        // If selected is earlier than current, this will be NEGATIVE
        $yearsDifference = $selectedStartYear - $currentStartYear;
        
        // CORRECT FORMULA: Year level during selected period = Current year level + yearsDifference
        // Examples:
        // Current: 2nd Year (2027-2028), Selected: 2026-2027
        // yearsDifference = -1
        // Year level then = 2 + (-1) = 1st Year ✓
        //
        // Current: 2nd Year (2027-2028), Selected: 2027-2028
        // yearsDifference = 0
        // Year level then = 2 + 0 = 2nd Year ✓
        //
        // Current: 2nd Year (2027-2028), Selected: 2028-2029
        // yearsDifference = 1
        // Year level then = 2 + 1 = 3rd Year ✓
        
        $yearLevelAtThatTime = $student->year_level + $yearsDifference;
        
        // Validate year level (should be between 1-5)
        if ($yearLevelAtThatTime < 1 || $yearLevelAtThatTime > 5) {
            $yearLevelAtThatTime = null; // Invalid - student wasn't enrolled yet or already graduated
        }

        // ===== DEBUG LOG =====
        \Log::info('YEAR LEVEL COMPUTATION', [
            'student' => $student->student_no,
            'current_year_level' => $student->year_level,
            'current_ay' => $currentAcademicYear,
            'selected_ay' => $selectedAcademicYear,
            'years_difference' => $yearsDifference,
            'computed_year_level' => $yearLevelAtThatTime,
            'formula' => $student->year_level . ' + (' . $yearsDifference . ') = ' . $yearLevelAtThatTime
        ]);

        // ===== Get grades for that specific year level and period =====
        $grades = collect(); // Empty collection by default
        
        if ($yearLevelAtThatTime >= 1 && $yearLevelAtThatTime <= 5) {
            $grades = Grade::where('student_id', $studentId)
                ->where('school_year', $academicYear)
                ->where('semester', $semester)
                ->where('year_level', $yearLevelAtThatTime)
                ->get();
        }

        // Load subject details for each grade
        foreach ($grades as $grade) {
            $grade->subject = \App\Models\Subject::where('subject_code', $grade->subject_code)->first();
        }

        // Get evaluation for this period
        $evaluation = Evaluation::where('student_id', $studentId)
            ->where('evaluated_for_school_year', $academicYear)
            ->where('evaluated_for_semester', $semester)
            ->with(['results' => function($q) {
                $q->with('rule');
            }])
            ->first();

        // Calculate statistics from filtered grades
        $totalUnits = 0;
        $passedUnits = 0;
        $failedUnits = 0;
        $incUnits = 0;
        $weightedGrades = 0;
        $totalWeight = 0;

        foreach ($grades as $grade) {
            $units = $grade->subject->total_units ?? 0;
            $totalUnits += $units;

            if ($grade->grade_status == 'Passed') {
                $passedUnits += $units;
                if ($grade->final_grade) {
                    $weightedGrades += ($grade->final_grade * $units);
                    $totalWeight += $units;
                }
            } elseif ($grade->grade_status == 'Failed') {
                $failedUnits += $units;
            } elseif ($grade->grade_status == 'Incomplete') {
                $incUnits += $units;
            }
        }

        $semesterGpa = $totalWeight > 0 ? round($weightedGrades / $totalWeight, 2) : 0;

        $now = now()->setTimezone('Asia/Manila');
        
        $data = [
            'student' => $student,
            'academicYear' => $academicYear,
            'semester' => $semester,
            'semesterLabel' => $semester == 1 ? 'First' : ($semester == 2 ? 'Second' : 'Summer'),
            'yearLevelAtThatTime' => $yearLevelAtThatTime,
            'yearsDifference' => $yearsDifference, // For debugging
            'evaluation' => $evaluation,
            'grades' => $grades,
            'generated_at' => $now->format('F j, Y - g:i A'),
            'statistics' => [
                'total_units' => $totalUnits,
                'passed_units' => $passedUnits,
                'failed_units' => $failedUnits,
                'inc_units' => $incUnits,
                'semester_gpa' => $semesterGpa,
                'cumulative_gpa' => $student->cumulative_gpa,
            ],
        ];

        $pdf = Pdf::loadView('admin.downloads.pdf', $data);
        $pdf->setPaper('A4', 'portrait');
        
        $timestamp = $now->format('Ymd_His');
        $filename = "evaluation_{$student->student_no}_{$academicYear}_sem{$semester}_{$timestamp}.pdf";

        return $pdf->download($filename);
    }
}