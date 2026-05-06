<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CourseSeeder extends Seeder
{
    public function run()
    {
        DB::table('courses')->updateOrInsert(
            [
                'course_code' => 'BSCS',
            ],
            [
                'course_name' => 'Bachelor of Science in Computer Science',
                'total_units_required' => 180,
                'duration_years' => 4,
                'curriculum_version' => 'AY 2022-2023',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
}
