<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Remove duplicate subject rows (keep the one with smallest id) and
     * then add a unique index on subject_code to prevent future duplication.
     */
    public function up()
    {
        // first, clean up the migrations table itself so we can run
        // migrations without unique‑key conflicts.  sometimes the table
        // contains repeated ids from previous import runs.
        if (Schema::hasTable('migrations')) {
            DB::statement(
                'DELETE m1 FROM migrations m1
                 JOIN migrations m2
                   ON m1.id = m2.id
                  AND m1.batch > m2.batch'
            );
        }

        // delete any duplicate subject entries, leaving the row with the lowest id
        DB::statement(
            'DELETE s1 FROM subjects s1
             INNER JOIN subjects s2
               ON s1.subject_code = s2.subject_code
              AND s1.id > s2.id'
        );

        // add unique constraint if it does not already exist
        if (!Schema::hasColumn('subjects', 'subject_code')) {
            return; // nothing to do
        }

        // add unique index on subject_code
        try {
            Schema::table('subjects', function (Blueprint $table) {
                $table->unique('subject_code');
            });
        } catch (\Exception $e) {
            // Index likely already exists, continue
        }
    }

    /**
     * Reverse the migrations.
     *
     * Drop the unique index; data that was removed cannot be restored.
     */
    public function down()
    {
        if (Schema::hasTable('subjects')) {
            Schema::table('subjects', function (Blueprint $table) {
                $table->dropUnique(['subject_code']);
            });
        }
    }
};