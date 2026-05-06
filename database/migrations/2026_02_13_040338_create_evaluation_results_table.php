<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('evaluation_results', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('evaluation_id');
            $table->unsignedBigInteger('rule_id');
            $table->enum('rule_status', ['PASSED', 'FAILED', 'WARNING', 'NOT_APPLICABLE'])->default('PASSED');
            $table->text('condition_evaluated')->nullable();
            $table->string('actual_value', 255)->nullable();
            $table->string('expected_value', 255)->nullable();
            $table->decimal('deviation', 5, 2)->nullable();
            $table->text('feedback_message')->nullable();
            $table->json('subjects_involved')->nullable();
            $table->timestamps();

            // ✅ Shortened index names
            $table->index(['evaluation_id', 'rule_id'], 'eres_eval_rule_idx');
            $table->index('rule_status', 'eres_status_idx');
        });
    }

    public function down()
    {
        Schema::dropIfExists('evaluation_results');
    }
};