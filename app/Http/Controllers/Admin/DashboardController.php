<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Evaluation;
use App\Models\AcademicYear;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // ACTIVE STUDENTS only (Regular, Irregular, Probationary, For Dismissal)
        $activeStudents = Student::whereIn('academic_status', ['Regular', 'Irregular', 'Probationary', 'For Dismissal']);
        
        // Total active students
        $totalStudents = $activeStudents->count();

        // Number of distinct active students evaluated today
        $evaluatedToday = Evaluation::whereDate('created_at', today())
            ->whereHas('student', function ($query) {
                $query->whereIn('academic_status', ['Regular', 'Irregular', 'Probationary', 'For Dismissal']);
            })
            ->distinct('student_id')
            ->count('student_id');

        // PASSERS: No academic issues (active students only)
        $totalPassers = Student::whereIn('academic_status', ['Regular', 'Irregular', 'Probationary', 'For Dismissal'])
            ->whereHas('latestEvaluation', function ($query) {
                $query->where('overall_status', 'QUALIFIED_TO_PROCEED');
            })->count();

        // AT RISK: Has failing grades (active students only)
        $totalAtRisk = Student::whereIn('academic_status', ['Regular', 'Irregular', 'Probationary', 'For Dismissal'])
            ->whereHas('latestEvaluation', function ($query) {
                $query->where('overall_status', 'NOT_QUALIFIED');
            })->count();

        // PROBATION: Almost for dismissal (active students only)
        $totalProbation = Student::whereIn('academic_status', ['Regular', 'Irregular', 'Probationary', 'For Dismissal'])
            ->whereHas('latestEvaluation', function ($query) {
                $query->where('overall_status', 'ACADEMIC_PROBATION');
            })->count();

        // DISMISSAL: Students with academic_status = 'For Dismissal' (waiting for confirmation)
        $totalDismissal = Student::where('academic_status', 'For Dismissal')
            ->count();

        // CONDITIONAL: Can proceed with conditions (active students only)
        $totalConditional = Student::whereIn('academic_status', ['Regular', 'Irregular', 'Probationary', 'For Dismissal'])
            ->whereHas('latestEvaluation', function ($query) {
                $query->where('overall_status', 'CONDITIONAL_PROCEED');
            })->count();

        // Graduated students (for alumni tab only, not included in active counts)
        $totalGraduated = Student::where('academic_status', 'Graduated')->count();

        // Get current academic year for unassessed filter
        $currentAY = AcademicYear::where('is_current', true)->first();
        $currentSchoolYear = $currentAY ? $currentAY->school_year : date('Y') . '-' . (date('Y') + 1);

        // Status breakdown for cards (active students only)
        $statusCounts = [
            'QUALIFIED_TO_PROCEED' => $totalPassers,
            'CONDITIONAL_PROCEED'   => $totalConditional,
            'NOT_QUALIFIED'         => $totalAtRisk,
            'ACADEMIC_PROBATION'    => $totalProbation,
            'FOR_DISMISSAL'         => $totalDismissal,
            'GRADUATED'             => $totalGraduated,
            'UNASSESSED'            => Student::whereIn('academic_status', ['Regular', 'Irregular', 'Probationary', 'For Dismissal'])
                                        ->whereDoesntHave('latestEvaluation')->count(),
        ];

        // Average GPA (active students only)
        $averageGPA = Student::whereIn('academic_status', ['Regular', 'Irregular', 'Probationary', 'For Dismissal'])
            ->with('latestEvaluation')
            ->get()
            ->map(function ($student) {
                return optional($student->latestEvaluation)->cumulative_gpa;
            })
            ->filter()
            ->avg();

        // Convert average percentage to numeric grade
        $convertedGrade = $this->convertToNumericGrade($averageGPA);

        // Students for the table - ACTIVE STUDENTS ONLY
        $students = Student::whereIn('academic_status', ['Regular', 'Irregular', 'Probationary', 'For Dismissal'])
            ->with('latestEvaluation')
            ->get();

        // Current academic year
        $currentAcademicYear = AcademicYear::where('is_current', true)->first();
        $academicYearDisplay = $currentAcademicYear 
            ? $currentAcademicYear->school_year 
            : date('Y') . '-' . (date('Y') + 1);

        return view('admin.dashboard', compact(
            'totalStudents',
            'evaluatedToday',
            'totalPassers',
            'totalAtRisk',
            'totalProbation',
            'totalDismissal',
            'totalConditional',
            'totalGraduated',
            'statusCounts',
            'averageGPA',
            'convertedGrade',
            'students',
            'academicYearDisplay',
            'currentSchoolYear'
        ));
    }

    /**
     * Convert percentage GPA to numeric grade (1.0‑5.0 scale)
     */
    private function convertToNumericGrade($percentage)
    {
        if ($percentage === null) return 'N/A';

        if ($percentage >= 97) return 1.0;
        if ($percentage >= 94) return 1.25;
        if ($percentage >= 91) return 1.5;
        if ($percentage >= 88) return 1.75;
        if ($percentage >= 85) return 2.0;
        if ($percentage >= 82) return 2.25;
        if ($percentage >= 79) return 2.5;
        if ($percentage >= 76) return 2.75;
        if ($percentage >= 75) return 3.0;
        return 5.0;
    }
}