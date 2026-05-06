<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            CourseSeeder::class,
            AdminSeeder::class,
            AcademicYearSeeder::class,
            SubjectSeeder::class,



            CurriculumStructureSeeder::class,
            PrerequisiteSeeder::class,
            AcademicRuleSeeder::class,
        ]);
    }
}