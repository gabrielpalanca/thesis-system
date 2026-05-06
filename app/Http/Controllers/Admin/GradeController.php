<?php
// app/Http/Controllers/Admin/GradeController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Grade;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Imports\SubjectGradesImport;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;

class GradeController extends Controller
{
    /**
     * Recalculate and update student's cumulative GPA
     */
    private function updateStudentGpa($studentId)
    {
        $student = Student::find($studentId);
        if (!$student) return;
        
        // Get all passed grades (Passed only, not Failed or Incomplete)
        $passedGrades = Grade::where('student_id', $studentId)
            ->where('grade_status', 'Passed')
            ->whereNotNull('final_grade')
            ->with('subject')
            ->get();
        
        if ($passedGrades->isEmpty()) {
            $student->cumulative_gpa = 0;
            $student->save();
            return;
        }
        
        $totalWeighted = 0;
        $totalUnits = 0;
        
        foreach ($passedGrades as $grade) {
            $units = $grade->subject->total_units ?? 0;
            $totalWeighted += ($grade->final_grade * $units);
            $totalUnits += $units;
        }
        
        $student->cumulative_gpa = $totalUnits > 0 ? round($totalWeighted / $totalUnits, 2) : 0;
        $student->save();
    }

    public function store(Request $request, $studentId)
    {
        $student = Student::findOrFail($studentId);
        $validated = $request->validate([
            'grades' => 'required|array',
            'grades.*.value' => 'nullable|numeric|min:74|max:99.99',
            'grades.*.is_inc' => 'nullable|boolean',
            'school_year' => 'required|string',
            'semester' => 'required|integer|min:1|max:3',
        ]);

        $savedCount = 0;
        foreach ($validated['grades'] as $subjectCode => $gradeData) {
            $isInc = isset($gradeData['is_inc']) && $gradeData['is_inc'] == 1;
            $gradeValue = $gradeData['value'] ?? null;

            // Check if there's an existing grade
            $existingGrade = Grade::where('student_id', $studentId)
                ->where('subject_code', $subjectCode)
                ->where('school_year', $validated['school_year'])
                ->where('semester', $validated['semester'])
                ->first();

            if ($isInc) {
                // INC handling
                $subject = Subject::where('subject_code', $subjectCode)->firstOrFail();
                $deadline = Carbon::now()->addYear();
                
                $data = [
                    'student_id' => $studentId,
                    'subject_code' => $subjectCode,
                    'school_year' => $validated['school_year'],
                    'semester' => $validated['semester'],
                    'grade' => null,
                    'final_grade' => null,
                    'grade_status' => 'Incomplete',
                    'units_earned' => 0,
                    'year_level' => $student->year_level,
                    'graded_by' => Auth::guard('admin')->id(),
                    'date_graded' => now(),
                    'inc_granted_at' => now(),
                    'inc_deadline' => $deadline,
                            'inc_completed_at' => null,   // ← ADD THIS
        'inc_completed_by' => null,    // ← ADD THIS
                ];

                if ($existingGrade) {
                    $existingGrade->update($data);
                } else {
                    Grade::create($data);
                }
                $savedCount++;
                
            } elseif ($gradeValue !== null) {
                // Regular grade handling
                $subject = Subject::where('subject_code', $subjectCode)->firstOrFail();
                $passing = $subject->passing_grade ?? 75;
                $status = $gradeValue >= $passing ? 'Passed' : 'Failed';
                $unitsEarned = ($status == 'Passed') ? $subject->total_units : 0;

                $data = [
                    'student_id' => $studentId,
                    'subject_code' => $subjectCode,
                    'school_year' => $validated['school_year'],
                    'semester' => $validated['semester'],
                    'grade' => $gradeValue,
                    'final_grade' => $gradeValue,
                    'grade_status' => $status,
                    'units_earned' => $unitsEarned,
                    'year_level' => $student->year_level,
                    'graded_by' => Auth::guard('admin')->id(),
                    'date_graded' => now(),
                ];

                if ($existingGrade) {
                    $existingGrade->update($data);
                } else {
                    Grade::create($data);
                }
                $savedCount++;
            }
        }

        // ===== UPDATE STUDENT GPA AFTER SAVING GRADES =====
        $this->updateStudentGpa($studentId);
        // =================================================

        if ($savedCount === 0) {
            return back()->with('error', 'No grades were entered.');
        }

        return back()->with('success', "$savedCount grade(s) saved successfully.");
    }

    /**
     * Add a single subject grade manually
     */
    public function addSubject(Request $request, $studentId)
    {
        $student = Student::findOrFail($studentId);

        $validated = $request->validate([
            'subject_code'  => 'required|string|exists:subjects,subject_code',
            'grade'         => 'nullable|numeric|min:74|max:99.99',
            'numeric_grade' => 'nullable|numeric|min:1.0|max:5.0',
            'school_year'   => 'required|string',
            'semester'      => 'required|integer|min:1|max:3',
        ]);

        if ($request->has('numeric_grade') && $request->numeric_grade !== null && !$request->has('grade')) {
            $validated['grade'] = $this->convertNumericToPercentage($request->numeric_grade);
        }

        // Check if a grade already exists for this subject/period
        $existingGrade = Grade::where('student_id', $studentId)
            ->where('subject_code', $validated['subject_code'])
            ->where('school_year', $validated['school_year'])
            ->where('semester', $validated['semester'])
            ->first();

        if ($existingGrade) {
            return redirect()->route('admin.students.show', $studentId)
                ->with('error', 'This subject is already added for the selected period.');
        }

        $subject = Subject::where('subject_code', $validated['subject_code'])->firstOrFail();
        $passing = $subject->passing_grade ?? 75;
        $status = $validated['grade'] >= $passing ? 'Passed' : 'Failed';
        $unitsEarned = ($status == 'Passed') ? $subject->total_units : 0;

        Grade::create([
            'student_id'   => $studentId,
            'subject_code' => $validated['subject_code'],
            'school_year'  => $validated['school_year'],
            'semester'     => $validated['semester'],
            'grade'        => $validated['grade'],
            'numeric_grade' => $validated['numeric_grade'] ?? null,
            'final_grade'  => $validated['grade'],
            'units_earned' => $unitsEarned,
            'grade_status' => $status,
            'year_level'   => $student->year_level,
            'graded_by'    => Auth::guard('admin')->id(),
            'date_graded'  => now(),
        ]);

        // ===== UPDATE STUDENT GPA AFTER ADDING SUBJECT =====
        $this->updateStudentGpa($studentId);
        // =================================================

        return redirect()->route('admin.students.show', $studentId)
            ->with('success', 'Subject added successfully.');
    }

    /**
     * Convert numeric grade to percentage
     */
    private function convertNumericToPercentage($numeric)
    {
        $map = [
            1.0 => 96,
            1.25 => 94,
            1.5 => 92,
            1.75 => 89,
            2.0 => 87,
            2.25 => 84,
            2.5 => 82,
            2.75 => 79,
            3.0 => 75,
            5.0 => 74,
        ];

        foreach ($map as $key => $value) {
            if (abs($numeric - $key) < 0.01) {
                return $value;
            }
        }

        return null;
    }

    /**
     * Import grades for one subject
     */
    public function importSubjectGrades(Request $request)
    {
        $request->validate([
            'subject_code' => 'required|string|exists:subjects,subject_code',
            'school_year'  => 'required|string',
            'semester'     => 'required|integer|min:1|max:3',
            'file'         => 'required|file|mimes:xlsx,xls,csv|max:2048',
        ]);

        try {
            $import = new SubjectGradesImport(
                $request->subject_code,
                $request->school_year,
                $request->semester
            );

            Excel::import($import, $request->file('file'));

            $inserted = $import->getInsertedCount();
            $failures = $import->failures();

            // ===== UPDATE GPA FOR ALL STUDENTS AFFECTED =====
            // Get all student IDs that had grades imported
            $affectedStudentIds = Grade::where('subject_code', $request->subject_code)
                ->where('school_year', $request->school_year)
                ->where('semester', $request->semester)
                ->pluck('student_id')
                ->unique();
            
            foreach ($affectedStudentIds as $studentId) {
                $this->updateStudentGpa($studentId);
            }
            // ================================================

            if ($failures->isNotEmpty()) {
                $errorMessages = [];
                foreach ($failures as $failure) {
                    $errorMessages[] = "Row {$failure->row()}: " . implode(', ', $failure->errors());
                }
                return redirect()->back()
                    ->with('warning', "Import completed with some errors. {$inserted} grade(s) added/updated.")
                    ->with('errors_detail', $errorMessages);
            }

            return redirect()->back()->with('success', "{$inserted} grade(s) imported successfully for subject {$request->subject_code}.");

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Import failed: ' . $e->getMessage());
        }
    }

    /**
     * Get subjects by course
     */
    public function getSubjectsByCourse($courseCode)
    {
        $subjects = Subject::where('course_code', $courseCode)
            ->orderBy('year_level')
            ->orderBy('semester')
            ->orderBy('subject_code')
            ->get(['subject_code', 'subject_name']);

        return response()->json($subjects);
    }
}