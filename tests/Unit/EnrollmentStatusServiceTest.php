<?php

namespace Tests\Unit;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Student;
use App\Models\Grade;
use App\Services\EnrollmentStatusService;

class EnrollmentStatusServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_with_no_fails_is_regular()
    {
        // Create a minimal student
        $student = Student::create([
            'student_no' => 'TST-0001',
            'firstname' => 'Test',
            'lastname' => 'Student',
            'full_name' => 'Test Student',
            'email' => 'test@student.local',
            'password' => 'password',
            'course_code' => 'BSCS',
            'year_level' => 1,
            'semester' => 1,
        ]);

        $service = new EnrollmentStatusService();
        $status = $service->determineAcademicStatus($student);

        $this->assertEquals('Regular', $status);
    }
}
