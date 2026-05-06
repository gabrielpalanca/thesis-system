<?php
// database/migrations/xxxx_xx_xx_add_inc_tracking_to_grades_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('grades', function (Blueprint $table) {
            if (!Schema::hasColumn('grades', 'inc_granted_at')) {
                $table->timestamp('inc_granted_at')->nullable()->after('grade_status');
            }
            if (!Schema::hasColumn('grades', 'inc_deadline')) {
                $table->timestamp('inc_deadline')->nullable()->after('inc_granted_at');
            }
            if (!Schema::hasColumn('grades', 'inc_completed_at')) {
                $table->timestamp('inc_completed_at')->nullable()->after('inc_deadline');
            }
            if (!Schema::hasColumn('grades', 'inc_remarks')) {
                $table->text('inc_remarks')->nullable()->after('inc_completed_at');
            }
            if (!Schema::hasColumn('grades', 'inc_completed_by')) {
                $table->unsignedBigInteger('inc_completed_by')->nullable()->after('inc_remarks');
            }
        });
    }

    public function down()
    {
        Schema::table('grades', function (Blueprint $table) {
            $table->dropColumn([
                'inc_granted_at',
                'inc_deadline',
                'inc_completed_at',
                'inc_remarks',
                'inc_completed_by'
            ]);
        });
    }
};