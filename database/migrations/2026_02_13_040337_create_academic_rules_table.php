<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('academic_rules', function (Blueprint $table) {
            $table->id();
            $table->string('rule_code', 50)->unique();
            $table->string('rule_name');
            $table->enum('rule_type', [
                'Progression', 'Retention', 'Graduation', 'Academic Load',
                'Prerequisite', 'Grade Requirement', 'GPA Requirement', 'Curriculum Compliance'
            ])->default('Progression');
            $table->enum('applicable_to', [
                'All Students', 'Year 1 Students', 'Year 2 Students', 'Year 3 Students',
                'Year 4 Students', 'Irregular Students', 'Probationary Students'
            ])->default('All Students');
            $table->text('description');
            $table->text('condition_logic');
            $table->enum('condition_type', ['SQL', 'PHP', 'JSON'])->default('PHP');
            $table->json('parameters')->nullable();
            $table->enum('evaluation_action', [
                'ALLOW_PROCEED', 'CONDITIONAL_PROCEED', 'DELAY_PROCEED',
                'REQUIRE_SUMMER', 'ACADEMIC_PROBATION', 'BLOCK_ENROLLMENT',
                'RECOMMEND_SHIFT', 'WARNING'
            ])->default('ALLOW_PROCEED');
            $table->text('violation_message');
            $table->text('recommendation')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('priority')->default(1);
            $table->date('effective_date')->nullable();
            $table->date('expiry_date')->nullable();
            $table->timestamps();
            
            $table->index(['rule_type', 'applicable_to']);
            $table->index(['is_active', 'priority']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('academic_rules');
    }
};