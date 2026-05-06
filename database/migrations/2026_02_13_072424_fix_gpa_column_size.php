<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('evaluations', function (Blueprint $table) {
            $table->decimal('cumulative_gpa', 5, 2)->nullable()->change();
            $table->decimal('semester_gpa', 5, 2)->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('evaluations', function (Blueprint $table) {
            $table->decimal('cumulative_gpa', 3, 2)->nullable()->change();
            $table->decimal('semester_gpa', 3, 2)->nullable()->change();
        });
    }
};