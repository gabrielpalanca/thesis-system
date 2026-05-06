<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CurriculumStructure;

class CurriculumStructureSeeder extends Seeder
{
    public function run()
    {
        $curriculum = [
            // Year 1 - Sem 1
            ['BSCS', 1, 1, 'RE 101', 1],
            ['BSCS', 1, 1, 'CS 110', 2],
            ['BSCS', 1, 1, 'CS 111', 3],
            ['BSCS', 1, 1, 'GE 1', 4],
            ['BSCS', 1, 1, 'PE 1', 5],
            ['BSCS', 1, 1, 'NSTP 1', 6],
            // Year 1 - Sem 2
            ['BSCS', 1, 2, 'RE 102', 1],
            ['BSCS', 1, 2, 'CS 324', 2],
            ['BSCS', 1, 2, 'CS 123A', 3],
            ['BSCS', 1, 2, 'CS 312A', 4],
            ['BSCS', 1, 2, 'PE 2', 5],
            ['BSCS', 1, 2, 'NSTP 2', 6],
            // Year 2 - Sem 1
            ['BSCS', 2, 1, 'RE 103', 1],
            ['BSCS', 2, 1, 'GE 4', 2],
            ['BSCS', 2, 1, 'CS 122A', 3],
            ['BSCS', 2, 1, 'CS 210', 4],
            ['BSCS', 2, 1, 'CS 222A', 5],
            ['BSCS', 2, 1, 'PE 3', 6],
            ['BSCS', 2, 1, 'GE 7', 7],
            // Year 2 - Sem 2
            ['BSCS', 2, 2, 'RE 104', 1],
            ['BSCS', 2, 2, 'CS 211A', 2],
            ['BSCS', 2, 2, 'CS 221A', 3],
            ['BSCS', 2, 2, 'CS 121A', 4],
            ['BSCS', 2, 2, 'GE 10', 5],
            ['BSCS', 2, 2, 'PE 4', 6],
            ['BSCS', 2, 2, 'GE 8', 7],
            // Year 3 - Sem 1
            ['BSCS', 3, 1, 'RE 105', 1],
            ['BSCS', 3, 1, 'CS 413A', 2],
            ['BSCS', 3, 1, 'CS 410', 3],
            ['BSCS', 3, 1, 'CS 323A', 4],
            ['BSCS', 3, 1, 'CS 325', 5],
            ['BSCS', 3, 1, 'GE 5', 6],
            ['BSCS', 3, 1, 'GE 12', 7],
            // Year 3 - Sem 2
            ['BSCS', 3, 2, 'RE 106', 1],
            ['BSCS', 3, 2, 'Math 2', 2],
            ['BSCS', 3, 2, 'CS 316', 3],
            ['BSCS', 3, 2, 'CS 220', 4],
            ['BSCS', 3, 2, 'CS 422A', 5],
            ['BSCS', 3, 2, 'CS 420A', 6],
            ['BSCS', 3, 2, 'CS 327', 7],
            ['BSCS', 3, 2, 'CS 321', 8],
            // Summer (between Year 3 and Year 4)
            ['BSCS', 3, 3, 'PRACTicum', 1],   // <-- ADDED
            // Year 4 - Sem 1
            ['BSCS', 4, 1, 'RE 107', 1],
            ['BSCS', 4, 1, 'GE 3', 2],
            ['BSCS', 4, 1, 'CS 412', 3],
            ['BSCS', 4, 1, 'CS 416A', 4],
            ['BSCS', 4, 1, 'GE 9', 5],
            ['BSCS', 4, 1, 'GE 2', 6],
            ['BSCS', 4, 1, 'CS 417', 7],
            ['BSCS', 4, 1, 'CS 427', 8],
            // Year 4 - Sem 2
            ['BSCS', 4, 2, 'GE 6', 1],
            ['BSCS', 4, 2, 'CS 421', 2],
            ['BSCS', 4, 2, 'CS 426A', 3],
            ['BSCS', 4, 2, 'CS 411A', 4],
            ['BSCS', 4, 2, 'Fil 101 A', 5],
            ['BSCS', 4, 2, 'GE 11', 6],
            ['BSCS', 4, 2, 'CS 428', 7],
            ['BSCS', 4, 2, 'CS 429', 8],
        ];

        foreach ($curriculum as $item) {
            CurriculumStructure::updateOrCreate(
                [
                    'course_code' => $item[0],
                    'year_level' => $item[1],
                    'semester' => $item[2],
                    'subject_code' => $item[3],
                ],
                [
                    'sequence_order' => $item[4],
                ]
            );
        }
    }
}