<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            if (!Schema::hasColumn('students', 'is_graduating')) {
                $table->boolean('is_graduating')->default(false)->after('enrollment_status');
            }
            if (!Schema::hasColumn('students', 'max_units_allowed')) {
                $table->integer('max_units_allowed')->default(20)->after('is_graduating');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn(['is_graduating', 'max_units_allowed']);
        });
    }
};