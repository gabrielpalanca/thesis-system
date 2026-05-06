<?php

namespace App\Imports;

use App\Models\Student;
use App\Models\Course;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsFailures;

class StudentsImport implements ToModel, WithHeadingRow, WithValidation, SkipsOnFailure
{
    use SkipsFailures;

    protected $insertedCount = 0;

    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        // Skip if student already exists
        if (Student::where('student_no', $row['student_no'])->exists()) {
            return null;
        }

        $this->insertedCount++;

        $fullName = trim($row['first_name'] . ' ' . ($row['last_name'] ?? ''));

        return new Student([
            'student_no'          => $row['student_no'],
            'firstname'           => $row['first_name'],
            'lastname'            => $row['last_name'],
            'full_name'           => $fullName,
            'course_code'         => $row['course_code'],
            'year_level'          => $row['year_level'],
            'semester'            => $row['semester'],
            'academic_year'       => $row['academic_year'],
            // email and password left null (must be nullable)
            'cumulative_gpa'      => 0.00,
            'total_units_earned'  => 0,
            'total_units_enrolled'=> 0,
            'enrollment_status'   => 'Not Enrolled',
            'academic_status'     => 'Regular',
        ]);
    }

    /**
     * Validation rules.
     */
    public function rules(): array
    {
        return [
            'student_no'   => 'required|regex:/^[0-9]{2}-[0-9]{4}$/|unique:students,student_no',
            'first_name'   => 'required|string|max:50',
            'last_name'    => 'required|string|max:50',
            'course_code'  => 'required|exists:courses,course_code',
            'year_level'   => 'required|integer|min:1|max:4',
            'semester'     => 'required|integer|min:1|max:3',
            'academic_year'=> 'required|regex:/^\d{4}-\d{4}$/',
        ];
    }

    /**
     * Custom validation messages.
     */
    public function customValidationMessages()
    {
        return [
            'student_no.regex' => 'Student number must be in format XX-XXXX (e.g., 26-0005).',
            'student_no.unique' => 'Student number :input already exists.',
            'course_code.exists' => 'Course code :input does not exist.',
            'academic_year.regex' => 'Academic year must be in format YYYY-YYYY.',
        ];
    }

    public function getInsertedCount(): int
    {
        return $this->insertedCount;
    }
}