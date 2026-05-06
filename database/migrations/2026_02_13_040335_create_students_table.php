<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('student_no')->unique();
            $table->string('firstname');
            $table->string('middlename')->nullable();
            $table->string('lastname');
            $table->string('full_name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('course_code', 20)->default('BSCS');
            $table->integer('year_level')->default(1);
            $table->integer('semester')->default(1);
            $table->enum('academic_status', ['Regular', 'Irregular', 'Probationary', 'Dismissed', 'Graduated'])->default('Regular');
            $table->enum('enrollment_status', ['Enrolled', 'Not Enrolled', 'On Leave', 'Dropped'])->default('Not Enrolled');
            $table->date('date_enrolled')->nullable();
            $table->date('expected_graduation')->nullable();
            $table->decimal('cumulative_gpa', 3, 2)->default(0.00);
            $table->integer('total_units_earned')->default(0);
            $table->integer('total_units_enrolled')->default(0);
            $table->timestamps();
            
            $table->index(['course_code', 'year_level', 'semester']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('students');
    }
};