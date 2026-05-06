<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AcademicRule;

class AcademicRuleSeeder extends Seeder
{
    public function run()
    {
        $rules = [
            [
                'rule_code' => 'RULE-001',
                'rule_name' => 'Minimum Grade Requirement',
                'rule_type' => 'Grade Requirement',
                'applicable_to' => 'All Students',
                'description' => 'Student must obtain at least 75% in all enrolled subjects.',
                'condition_logic' => 'return $grade >= $subject->passing_grade;',
                'condition_type' => 'PHP',
                'parameters' => json_encode(['min_grade' => 75]),
                'evaluation_action' => 'DELAY_PROCEED',
                'violation_message' => 'You have failed one or more subjects. You must retake them.',
                'recommendation' => 'Retake failed subjects in the next offering.',
                'is_active' => true,
                'priority' => 1,
            ],
            [
                'rule_code' => 'RULE-002',
                'rule_name' => 'Maximum Failed Units per Semester',
                'rule_type' => 'Progression',
                'applicable_to' => 'All Students',
                'description' => 'Student cannot proceed if they have more than 9 failed units in the current semester.',
                'condition_logic' => 'return $failedUnits <= 9;',
                'condition_type' => 'PHP',
                'parameters' => json_encode(['max_failed_units' => 9]),
                'evaluation_action' => 'BLOCK_ENROLLMENT',
                'violation_message' => 'You have exceeded the maximum allowed failed units (9).',
                'recommendation' => 'Take summer classes to reduce failed units.',
                'is_active' => true,
                'priority' => 2,
            ],
            [
                'rule_code' => 'RULE-003',
                'rule_name' => 'Prerequisite Compliance',
                'rule_type' => 'Prerequisite',
                'applicable_to' => 'All Students',
                'description' => 'Student must pass all prerequisite subjects before enrolling in advanced subjects.',
                'condition_logic' => 'return $this->checkPrerequisites($student, $subject);',
                'condition_type' => 'PHP',
                'parameters' => json_encode([]),
                'evaluation_action' => 'BLOCK_ENROLLMENT',
                'violation_message' => 'Missing prerequisite requirements for one or more subjects.',
                'recommendation' => 'Complete the prerequisite subjects first.',
                'is_active' => true,
                'priority' => 3,
            ],
            [
                'rule_code' => 'RULE-004',
                'rule_name' => 'GPA Below 75%',
                'rule_type' => 'GPA Requirement',
                'applicable_to' => 'All Students',
                'description' => 'Student with GPA below 75% is placed on probation.',
                'condition_logic' => 'return $numericGpa > 3.0;',
                'condition_type' => 'PHP',
                'parameters' => json_encode(['min_gpa' => 3.0]),
                'evaluation_action' => 'ACADEMIC_PROBATION',
                'violation_message' => 'Your cumulative GPA is below 75%.',
                'recommendation' => 'Improve academic performance next semester to avoid dismissal.',
                'is_active' => true,
                'priority' => 4,
            ],
            [
                'rule_code' => 'RULE-005',
                'rule_name' => 'Maximum Academic Load',
                'rule_type' => 'Academic Load',
                'applicable_to' => 'All Students',
                'description' => 'Regular students cannot enroll in more than 24 units per semester.',
                'condition_logic' => 'return $totalUnits <= 24;',
                'condition_type' => 'PHP',
                'parameters' => json_encode(['max_units' => 24]),
                'evaluation_action' => 'WARNING',
                'violation_message' => 'Your academic load exceeds the recommended limit.',
                'recommendation' => 'Consider reducing your course load.',
                'is_active' => true,
                'priority' => 5,
            ],
        ];

        foreach ($rules as $rule) {
            AcademicRule::updateOrCreate(
                [
                    'rule_code' => $rule['rule_code'],
                ],
                $rule
            );
        }
    }
}