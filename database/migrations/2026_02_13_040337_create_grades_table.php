<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('grades', function (Blueprint $table) {
            $table->id();
            
            $table->string('subject_code', 20);
            $table->decimal('grade', 5, 2)->nullable();
            $table->decimal('final_grade', 5, 2)->nullable();
            $table->decimal('units_earned', 3, 1)->default(0);
            $table->string('school_year', 20);
            $table->integer('semester');
            $table->integer('year_level');
            $table->enum('grade_status', [
                'Enrolled', 'Passed', 'Failed', 'Incomplete', 'Dropped', 'Withdrawn', 'Not Taken'
            ])->default('Enrolled');
            $table->boolean('is_retake')->default(false);
            $table->foreignId('original_grade_id')->nullable()->constrained('grades')->nullOnDelete();
           $table->unsignedBigInteger('student_id');
            $table->text('grade_remarks')->nullable();
            $table->date('date_graded')->nullable();
            $table->timestamps();
            $table->unsignedBigInteger('graded_by')->nullable();
            $table->unique(['student_id', 'subject_code', 'school_year', 'semester'], 'unique_student_subject_year');
            
            $table->index(['student_id', 'grade_status']);
            $table->index(['subject_code', 'grade_status']);
            $table->index(['school_year', 'semester', 'year_level']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('grades');
    }
};