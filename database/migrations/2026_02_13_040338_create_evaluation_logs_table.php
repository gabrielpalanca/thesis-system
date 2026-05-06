<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('evaluation_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_id')->nullable();
            $table->unsignedBigInteger('admin_id')->nullable();
            $table->enum('action_type', [
                'EVALUATION_RUN', 'GRADE_INPUT', 'RULE_CREATED', 'RULE_UPDATED',
                'RULE_DELETED', 'STUDENT_ENROLLED', 'STATUS_CHANGED'
            ]);
            $table->text('action_description');
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->json('before_state')->nullable();
            $table->json('after_state')->nullable();
            $table->timestamps();
            
            $table->index(['student_id', 'action_type', 'created_at']);
            $table->index(['admin_id', 'created_at']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('evaluation_logs');
    }
};