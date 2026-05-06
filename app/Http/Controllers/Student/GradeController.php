<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Grade;
use App\Models\Subject;

class GradeController extends Controller
{
    public function store(Request $request)
    {
        $student = Auth::guard('student')->user();
        $validated = $request->validate([
            'grades' => 'required|array',
            'grades.*.subject_code' => 'required|string|exists:subjects,subject_code',
            'grades.*.grade' => 'nullable|numeric|min:74|max:99.99',
            'school_year' => 'required|string',
            'semester' => 'required|integer|min:1|max:3',
        ]);

        $savedCount = 0;
        $skippedCount = 0;
        
        foreach ($validated['grades'] as $gradeData) {
            $subjectCode = $gradeData['subject_code'];
            $gradeValue = $gradeData['grade'] ?? null;
            
            // Skip if no grade value
            if ($gradeValue === null) continue;
            
            $subject = Subject::where('subject_code', $subjectCode)->firstOrFail();
            
            // ===== CHECK KUNG INC ITO =====
            $existingGrade = Grade::where('student_id', $student->id)
                ->where('subject_code', $subjectCode)
                ->where('school_year', $validated['school_year'])
                ->where('semester', $validated['semester'])
                ->first();
            
            // KUNG INC, BAWAL I-EDIT NG STUDENT
            if ($existingGrade && $existingGrade->grade_status === 'Incomplete') {
                $skippedCount++;
                continue; // Skip - hindi pwedeng i-update ng student ang INC
            }
            // ===============================
            
            $passing = $subject->passing_grade ?? 75;
            $status = $gradeValue >= $passing ? 'Passed' : 'Failed';
            $unitsEarned = ($status == 'Passed') ? $subject->total_units : 0;
            
            Grade::updateOrCreate(
                [
                    'student_id' => $student->id,
                    'subject_code' => $subjectCode,
                    'school_year' => $validated['school_year'],
                    'semester' => $validated['semester'],
                ],
                [
                    'grade' => $gradeValue,
                    'final_grade' => $gradeValue,
                    'units_earned' => $unitsEarned,
                    'grade_status' => $status,
                    'year_level' => $student->year_level,
                    'graded_by' => null,
                    'date_graded' => now(),
                ]
            );
            $savedCount++;
        }
        
        if ($savedCount === 0) {
            if ($skippedCount > 0) {
                return back()->with('error', 'INC grades cannot be edited by students. Please contact your instructor.');
            }
            return back()->with('error', 'No grades were entered.');
        }
        
        $message = "$savedCount grade(s) saved successfully.";
        if ($skippedCount > 0) {
            $message .= " $skippedCount INC grade(s) were skipped (cannot be edited).";
        }
        
        return back()->with('success', $message);
    }
}