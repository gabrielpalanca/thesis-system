<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Prerequisite;

class PrerequisiteSeeder extends Seeder
{
    public function run()
    {
        $prerequisites = [
            // Year 1 -> Year 2
            ['CS 123A', 'CS 111', 'Strict Prerequisite', 75.00, true, 'Must pass Computer Programming I before Intermediate Programming'],
            ['CS 324', 'GE 4', 'Recommended Prerequisite', 75.00, false, 'College Algebra recommended for Discrete Structures'],

            // Year 2 prerequisites
            ['CS 122A', 'CS 123A', 'Strict Prerequisite', 75.00, true, 'Must pass Intermediate Programming before Data Structures'],
            ['CS 210', 'CS 111', 'Strict Prerequisite', 75.00, true, 'Must pass Computer Programming I before OOP'],
            ['CS 222A', 'CS 324', 'Strict Prerequisite', 75.00, true, 'Must pass Discrete Structures before Intelligent Systems'],
            ['CS 211A', 'CS 110', 'Strict Prerequisite', 75.00, true, 'Must pass Introduction to Computing before Information Management'],
            ['CS 221A', 'CS 312A', 'Strict Prerequisite', 75.00, true, 'Must pass Systems Fundamentals before Architecture & Organization'],
            ['CS 121A', 'CS 111', 'Strict Prerequisite', 75.00, true, 'Must pass Computer Programming I before Graphics & Multimedia'],

            // Year 3 prerequisites
            ['CS 413A', 'CS 210', 'Strict Prerequisite', 75.00, true, 'Must pass OOP before Web Systems'],
            ['CS 410', 'CS 324', 'Strict Prerequisite', 75.00, true, 'Must pass Discrete Structures before Automata Theory'],
            ['CS 323A', 'CS 121A', 'Strict Prerequisite', 75.00, true, 'Must pass Graphics & Multimedia before HCI'],
            // Fixed: CS 322 -> CS 325 (Networks and Communication)
            ['CS 325', 'CS 221A', 'Strict Prerequisite', 75.00, true, 'Must pass Architecture & Organization before Networks'],
            ['CS 220', 'CS 312A', 'Strict Prerequisite', 75.00, true, 'Must pass Systems Fundamentals before Operating Systems'],
            ['CS 422A', 'CS 122A', 'Strict Prerequisite', 75.00, true, 'Must pass Data Structures before Programming Languages'],
            ['CS 420A', 'CS 122A', 'Strict Prerequisite', 75.00, true, 'Must pass Data Structures before Algorithm & Complexity'],
            ['CS 327', 'Math 2', 'Strict Prerequisite', 75.00, true, 'Must pass Linear Algebra before Computational Science'],
            ['CS 321', 'CS 122A', 'Strict Prerequisite', 75.00, true, 'Must pass Data Structures before Software Engineering'],

            // Year 4 prerequisites
            ['CS 412', 'CS 321', 'Strict Prerequisite', 75.00, true, 'Must pass Software Engineering before Thesis I'],
            ['CS 416A', 'CS 413A', 'Strict Prerequisite', 75.00, true, 'Must pass Web Systems before App Development'],
            ['CS 417', 'CS 321', 'Strict Prerequisite', 75.00, true, 'Must pass Software Engineering before Integrative Programming'],
            ['CS 427', 'CS 220', 'Strict Prerequisite', 75.00, true, 'Must pass Operating Systems before System Administration'],
            ['CS 421', 'CS 412', 'Strict Prerequisite', 75.00, true, 'Must pass CS Thesis I before CS Thesis 2'],
            // Fixed: CS 322 -> CS 325
            ['CS 426A', 'CS 325', 'Strict Prerequisite', 75.00, true, 'Must pass Networks before Parallel & Distributed Computing'],
            ['CS 411A', 'CS 316', 'Strict Prerequisite', 75.00, true, 'Must pass Information Assurance before Social Issues'],
            ['PRACTicum', 'CS 321', 'Strict Prerequisite', 75.00, true, 'Must pass Software Engineering before OJT'],
            ['CS 428', 'GE 11', 'Recommended Prerequisite', 75.00, false, 'Social Science recommended for Technopreneurship'],
            ['CS 429', 'CS 416A', 'Strict Prerequisite', 75.00, true, 'Must pass App Development before Advanced App Dev 2'],
        ];

        foreach ($prerequisites as $p) {
            Prerequisite::updateOrCreate(
                [
                    'subject_code' => $p[0],
                    'prerequisite_code' => $p[1],
                ],
                [
                    'prerequisite_type' => $p[2],
                    'minimum_grade' => $p[3],
                    'is_strict' => $p[4],
                    'relationship_notes' => $p[5],
                ]
            );
        }
    }
}