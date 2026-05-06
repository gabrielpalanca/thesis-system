<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Evaluation;
use App\Models\Grade;
use App\Services\EvaluationService;
use App\Services\EnrollmentStatusService;
use Illuminate\Http\Request;

class EvaluationController extends Controller
{
    protected $evaluationService;
    protected $enrollmentService;

    public function __construct(EvaluationService $evaluationService, EnrollmentStatusService $enrollmentService)
    {
        $this->evaluationService = $evaluationService;
        $this->enrollmentService = $enrollmentService;
    }

    /**
     * Evaluate a single student for their current semester.
     * Prevents evaluation if the student has no grades for that period.
     */
    public function evaluate(Request $request, $studentId)
    {
        $student = Student::findOrFail($studentId);
        $from = $request->input('from', 'students');
        $schoolYear = $student->academic_year ?? date('Y') . '-' . (date('Y')+1);
        $semester = $student->semester;

        // Check if student has any grades for this period
        $hasGrades = Grade::where('student_id', $studentId)
            ->where('school_year', $schoolYear)
            ->where('semester', $semester)
            ->exists();

        if (!$hasGrades) {
            return back()->with('error', 'Cannot evaluate student – no grades recorded for the current semester.');
        }

        $evaluation = $this->evaluationService->evaluateStudent($studentId, $schoolYear, $semester);
        
        // REMOVED: The line that was overwriting academic_status
        // The EvaluationService already sets the correct academic_status
        
        if ($from === 'alumni') {
            return redirect()->route('admin.students.alumni')
                ->with('success', 'Student evaluated successfully. Status: ' . $evaluation->overall_status);
        }
        
        return redirect()->route('admin.students.show', ['id' => $studentId, 'from' => $from])
            ->with('success', 'Student evaluated successfully. Status: ' . $evaluation->overall_status);
    }

    /**
     * Legacy bulk evaluation – kept for reference but not used in new UI.
     */
    public function evaluateAll()
    {
        // Get all enrolled students
        $students = Student::where('enrollment_status', 'Enrolled')->get();

        $evaluatedCount = 0;
        $skippedCount = 0;

        foreach ($students as $student) {
            // Check if student has any failed grade
            $hasFailed = Grade::where('student_id', $student->id)
                ->where('grade_status', 'Failed')
                ->exists();

            if ($hasFailed) {
                // Skip students with failing grades
                $skippedCount++;
                continue;
            }

            // Evaluate the student (passer)
            $this->evaluationService->evaluateStudent($student->id);

            // Update academic status - EvaluationService already does this
            $freshStudent = Student::find($student->id);
            $newStatus = $this->enrollmentService->determineAcademicStatus($freshStudent);
            $freshStudent->update(['academic_status' => $newStatus]);

            $evaluatedCount++;
        }

        return redirect()->route('admin.dashboard')
            ->with('success', "Evaluation complete. $evaluatedCount students evaluated (passers). $skippedCount students skipped (have failing grades).");
    }

    public function history(Request $request, $studentId)
    {
        $student = Student::findOrFail($studentId);
        $from = $request->query('from', 'students');
        $evaluations = Evaluation::where('student_id', $studentId)
            ->orderBy('created_at', 'desc')
            ->get();
        return view('admin.evaluations.history', compact('student', 'evaluations', 'from'));
    }

    public function show($id)
    {
        $evaluation = Evaluation::with(['student', 'results.rule'])->findOrFail($id);
        return view('admin.evaluations.show', compact('evaluation'));
    }

    /**
     * Show enrollment status breakdown for a student
     */
    public function statusBreakdown($studentId)
    {
        $student = Student::findOrFail($studentId);
        $breakdown = $this->enrollmentService->getStatusBreakdown($student);
        
        return view('admin.students.status-breakdown', compact('student', 'breakdown'));
    }

    /**
     * Evaluate selected students for a specific academic year and semester.
     * Skips students who have no grades for the period or already have an evaluation.
     */
    public function evaluateSelected(Request $request)
    {
        $request->validate([
            'student_ids'   => 'required|array',
            'student_ids.*' => 'exists:students,id',
            'academic_year' => 'required|string|max:9',
            'semester'      => 'required|integer|min:1|max:3',
        ]);

        $studentIds = $request->student_ids;
        $academicYear = $request->academic_year;
        $semester = $request->semester;

        $evaluated = 0;
        $skippedNoGrades = 0;
        $skippedAlready = 0;

        foreach ($studentIds as $studentId) {
            $student = Student::find($studentId);
            if (!$student) {
                $skippedNoGrades++;
                continue;
            }

            // Check if student has any grades for this period
            $hasGrades = Grade::where('student_id', $studentId)
                ->where('school_year', $academicYear)
                ->where('semester', $semester)
                ->exists();

            if (!$hasGrades) {
                $skippedNoGrades++;
                continue;
            }

            // Check if evaluation already exists for this period
            $exists = Evaluation::where('student_id', $studentId)
                ->where('evaluated_for_school_year', $academicYear)
                ->where('evaluated_for_semester', $semester)
                ->exists();

            if ($exists) {
                $skippedAlready++;
                continue;
            }

            $this->evaluationService->evaluateStudent($studentId, $academicYear, $semester);
            $evaluated++;
        }

        // Simplified success messages
        if ($evaluated > 0) {
            $message = "Successfully evaluated {$evaluated} student(s).";
            
            if ($skippedAlready > 0 || $skippedNoGrades > 0) {
                $skipped = [];
                if ($skippedAlready > 0) $skipped[] = "{$skippedAlready} already evaluated";
                if ($skippedNoGrades > 0) $skipped[] = "{$skippedNoGrades} with no grades";
                
                $message .= " Skipped: " . implode(', ', $skipped) . ".";
            }
            
            return redirect()->back()->with('success', $message);
        } else {
            $message = "No students were evaluated.";
            $reasons = [];
            if ($skippedAlready > 0) $reasons[] = "{$skippedAlready} already had evaluations";
            if ($skippedNoGrades > 0) $reasons[] = "{$skippedNoGrades} had no grades";
            
            if (!empty($reasons)) {
                $message .= " (" . implode(', ', $reasons) . ").";
            }
            
            return redirect()->back()->with('info', $message);
        }
    }
}