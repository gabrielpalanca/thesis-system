<?php

namespace App\Imports;

use App\Models\Grade;
use App\Models\Student;
use App\Models\Subject;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Illuminate\Support\Facades\Auth;

class SubjectGradesImport implements ToModel, WithHeadingRow, WithValidation, SkipsOnFailure
{
    use SkipsFailures;

    protected $subjectCode;
    protected $schoolYear;
    protected $semester;
    protected $insertedCount = 0;

    public function __construct($subjectCode, $schoolYear, $semester)
    {
        $this->subjectCode = $subjectCode;
        $this->schoolYear = $schoolYear;
        $this->semester = $semester;
    }

    public function model(array $row)
    {
        // Find student by student number
        $student = Student::where('student_no', $row['student_no'])->first();
        if (!$student) {
            return null; // validation will catch this
        }

        $subject = Subject::where('subject_code', $this->subjectCode)->first();
        if (!$subject) {
            return null; // should not happen because we validate subject exists
        }

        $isInc = isset($row['is_inc']) && $row['is_inc'] == 1;
        $gradeValue = $row['grade'] ?? null;
        $numericGrade = $row['numeric_grade'] ?? null;

        if ($isInc) {
            $status = 'Incomplete';
            $unitsEarned = 0;
            $finalGrade = null;
        } elseif ($gradeValue !== null) {
            $passing = $subject->passing_grade ?? 75;
            $status = $gradeValue >= $passing ? 'Passed' : 'Failed';
            $unitsEarned = ($status == 'Passed') ? $subject->total_units : 0;
            $finalGrade = $gradeValue;
        } else {
            // No grade and not INC – skip row
            return null;
        }

        $this->insertedCount++;

        return Grade::updateOrCreate(
            [
                'student_id'   => $student->id,
                'subject_code' => $this->subjectCode,
                'school_year'  => $this->schoolYear,
                'semester'     => $this->semester,
            ],
            [
                'grade'         => $finalGrade,
                'numeric_grade' => $numericGrade,
                'final_grade'   => $finalGrade,
                'units_earned'  => $unitsEarned,
                'grade_status'  => $status,
                'year_level'    => $student->year_level,
                'graded_by'     => Auth::guard('admin')->id(),
                'date_graded'   => now(),
            ]
        );
    }

    public function rules(): array
    {
        return [
            'student_no'   => 'required|string|exists:students,student_no',
            'grade'        => 'nullable|numeric|min:74|max:99.99',
            'is_inc'       => 'nullable|in:0,1',
            'numeric_grade'=> 'nullable|numeric|min:1.0|max:5.0',
        ];
    }

    public function customValidationMessages()
    {
        return [
            'student_no.exists' => 'Student number :input does not exist.',
            'grade.min'         => 'Grade must be at least 74.',
            'grade.max'         => 'Grade must not exceed 99.99.',
        ];
    }

    public function getInsertedCount(): int
    {
        return $this->insertedCount;
    }
}