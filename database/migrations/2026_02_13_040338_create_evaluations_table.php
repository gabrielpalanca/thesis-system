<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('evaluations', function (Blueprint $table) {
            $table->id();
            $table->string('evaluation_code', 50)->unique();
            $table->unsignedBigInteger('student_id');
            $table->string('evaluated_for_school_year', 20)->nullable();
            $table->integer('evaluated_for_semester')->nullable();
            $table->integer('evaluated_for_year_level')->nullable();
            $table->date('evaluation_date');
            $table->unsignedBigInteger('evaluated_by')->nullable();
            $table->enum('evaluation_type', ['Automatic', 'Manual', 'Batch'])->default('Automatic');
            $table->enum('overall_status', [
                'QUALIFIED_TO_PROCEED', 'CONDITIONAL_PROCEED', 'NOT_QUALIFIED',
                'ACADEMIC_PROBATION', 'FOR_DISMISSAL', 'FOR_GRADUATION'
            ])->default('QUALIFIED_TO_PROCEED');
            $table->decimal('cumulative_gpa', 3, 2)->nullable();
            $table->decimal('semester_gpa', 3, 2)->nullable();
            $table->integer('total_units_earned')->nullable();
            $table->integer('total_units_enrolled')->nullable();
            $table->integer('total_units_passed')->nullable();
            $table->integer('total_units_failed')->nullable();
            $table->json('failed_subjects')->nullable();
            $table->json('missing_prerequisites')->nullable();
            $table->json('incomplete_subjects')->nullable();
            $table->json('at_risk_subjects')->nullable();
            $table->integer('total_rules_evaluated')->default(0);
            $table->integer('passed_rules')->default(0);
            $table->integer('failed_rules')->default(0);
            $table->text('recommendation')->nullable();
            $table->text('next_steps')->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();

            // ✅ Shortened index names (under 64 characters)
            $table->index(['student_id', 'evaluation_date'], 'eval_student_date_idx');
            $table->index('overall_status', 'eval_status_idx');
            $table->index(['evaluated_for_school_year', 'evaluated_for_semester'], 'eval_period_idx');
        });
    }

    public function down()
    {
        Schema::dropIfExists('evaluations');
    }
};