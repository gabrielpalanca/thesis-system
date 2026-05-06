<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // first, remove any accidental duplicate records that could
        // interfere with the ALTER (duplicates by primary key or unique
        // student/subject/year/semester combination).
        if (Schema::hasTable('grades')) {
            try {
                DB::statement(
                    'DELETE g1 FROM grades g1
                     INNER JOIN grades g2
                       ON g1.student_id = g2.student_id
                      AND g1.subject_code = g2.subject_code
                      AND g1.school_year = g2.school_year
                      AND g1.semester = g2.semester
                      AND g1.id > g2.id'
                );
            } catch (\Exception $e) {
                // ignore
            }

            // ensure id column has auto_increment as primary key
            try {
                DB::statement(
                    'ALTER TABLE `grades` MODIFY `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY'
                );
            } catch (\Exception $e) {
                // ignore; table probably already correct
            }
        }
    }

    public function down()
    {
        // no-op, leave column as auto-increment
    }
};