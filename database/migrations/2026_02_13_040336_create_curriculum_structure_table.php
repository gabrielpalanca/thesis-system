<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('curriculum_structure', function (Blueprint $table) {
            $table->id();
            $table->string('course_code', 20);
            $table->integer('year_level');
            $table->integer('semester');
            $table->string('subject_code', 20);
            $table->boolean('is_core_requirement')->default(true);
            $table->decimal('min_grade_required', 5, 2)->default(75.00);
            $table->integer('max_attempts_allowed')->default(3);
            $table->integer('sequence_order')->nullable();
            $table->text('prerequisite_of')->nullable();
            $table->timestamps();
            
            $table->unique(['course_code', 'year_level', 'semester', 'subject_code'], 'unique_curriculum_item');
           
        });
    }

    public function down()
    {
        Schema::dropIfExists('curriculum_structure');
    }
};