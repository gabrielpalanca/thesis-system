<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (Schema::hasTable('evaluations')) {
            // remove any duplicate rows sharing the same id
            try {
                DB::statement(
                    'DELETE e1 FROM evaluations e1
                     INNER JOIN evaluations e2
                       ON e1.id = e2.id
                      AND e1.student_id = e2.student_id
                      AND e1.evaluation_date = e2.evaluation_date
                      AND e1.evaluation_code = e2.evaluation_code
                      AND e1.id > e2.id'
                );
            } catch (\Exception $e) {
                // ignore -- duplicates may not exist
            }

            // alter id column to auto increment
            try {
                DB::statement(
                    'ALTER TABLE `evaluations` MODIFY `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY'
                );
            } catch (\Exception $e) {
                // ignore if already correct
            }
        }
    }

    public function down()
    {
        // no-op
    }
};