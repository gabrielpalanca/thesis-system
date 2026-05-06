<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // First, modify the column to be a string instead of enum
        Schema::table('academic_rules', function (Blueprint $table) {
            // Change the column type from enum to string
            $table->string('applicable_to', 100)->default('All Students')->change();
        });
    }

    public function down()
    {
        // Revert back to enum (this is complex, but we'll set default)
        Schema::table('academic_rules', function (Blueprint $table) {
            // Note: Reverting from string back to enum may lose data
            // You may need to manually handle this
            $table->enum('applicable_to', [
                'All Students', 'Year 1 Students', 'Year 2 Students', 'Year 3 Students',
                'Year 4 Students', 'Irregular Students', 'Probationary Students'
            ])->default('All Students')->change();
        });
    }
};