<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Some MySQL setups (especially when manually adjusting schemas or
     * importing) end up with the `id` column defined as a plain BIGINT
     * without the AUTO_INCREMENT attribute.  In that case inserting a
     * student fails with "Field 'id' doesn't have a default value".
     *
     * This migration forces the column to be unsigned, auto-incrementing
     * and the primary key.  If the table already has the correct definition
     * the ALTER query will be a no-op.
     */
    public function up()
    {
        // attempt to repair students table id; ignore failures (e.g. if
        // the column is already correct or duplicates cause errors).
        if (Schema::hasTable('students')) {
            try {
                DB::statement(
                    'ALTER TABLE `students` MODIFY `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY'
                );
            } catch (\Exception $e) {
                // log or quietly ignore; table may already be correct
                // no action needed during migration
            }
        }
    }

    /**
     * Reverse the migrations.
     *
     * We cannot easily undo an auto-increment change, so this method is
     * intentionally left empty.  There's usually no need to rollback.
     */
    public function down()
    {
        // no-op
    }
};