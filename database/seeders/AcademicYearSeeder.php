<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AcademicYear;

class AcademicYearSeeder extends Seeder
{
    public function run()
    {
        AcademicYear::updateOrCreate(
            [
                'school_year' => '2023-2024',
                'semester' => 1,
                'year_level' => 1,
            ],
            [
                'is_current' => true,
                'start_date' => '2023-08-01',
                'end_date' => '2023-12-15',
            ]
        );
    }
}
