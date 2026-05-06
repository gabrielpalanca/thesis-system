<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Student;

class StudentPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_login_and_see_dashboard()
    {
        // make sure a course exists so FK constraint passes
        \App\Models\Course::create([
            'course_code' => 'CSE101',
            'course_name' => 'Test Course',
            'total_units_required' => 100,
            'duration_years' => 4,
            'curriculum_version' => '2025',
            'is_active' => true,
        ]);

        // create a sample student
        $student = Student::create([
            'student_no' => '2026-0001',
            'firstname'  => 'Jane',
            'middlename' => null,
            'lastname'   => 'Doe',
            'full_name'  => 'Jane Doe',
            'email'      => 'jane.doe@shc.edu.ph',
            'password'   => 'password',
            'course_code'=> 'CSE101',
            'year_level' => 1,
            'semester'   => 1,
            'academic_year'=> '2025-2026',
        ]);

        // attempt to login via email
        $response = $this->post('/student/login', [
            'username' => 'jane.doe@shc.edu.ph',
            'password' => 'password',
        ]);

        $response->assertRedirect('/student/dashboard');
        $this->assertAuthenticatedAs($student, 'student');

        // logout and try again using student number
        auth()->guard('student')->logout();

        $response2 = $this->post('/student/login', [
            'username' => '2026-0001',
            'password' => 'password',
        ]);

        $response2->assertRedirect('/student/dashboard');
        $this->assertAuthenticatedAs($student, 'student');

        // after login, hit dashboard
        $this->actingAs($student, 'student');
        $dashboard = $this->get('/student/dashboard');
        $dashboard->assertStatus(200);
        $dashboard->assertSee('Jane Doe');
    }

    public function test_guest_cannot_access_dashboard()
    {
        $this->get('/student/dashboard')
            ->assertRedirect('/login');
    }
}
