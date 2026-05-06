<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('subjects', function (Blueprint $table) {
            $table->id();
            $table->string('subject_code', 20)->unique();
            $table->string('subject_name');
            $table->text('description')->nullable();
            $table->enum('category', [
                'Core', 'Professional', 'General Education', 'Physical Education',
                'National Service Training Program', 'Religious Education',
                'Practicum', 'Thesis'
            ])->default('Core');
            $table->integer('lecture_hours')->default(0);
            $table->integer('laboratory_hours')->default(0);
            $table->decimal('lecture_units', 3, 1)->default(0);
            $table->decimal('laboratory_units', 3, 1)->default(0);
            $table->decimal('total_units', 3, 1);
            $table->integer('year_level');
            $table->integer('semester');
            $table->string('course_code', 20)->default('BSCS');
            $table->enum('offering_type', ['Regular', 'Summer', 'Both'])->default('Regular');
            $table->decimal('passing_grade', 5, 2)->default(75.00);
            $table->boolean('is_required')->default(true);
            $table->boolean('has_prerequisite')->default(false);
            $table->timestamps();
            
            $table->index(['course_code', 'year_level', 'semester']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('subjects');
    }
};