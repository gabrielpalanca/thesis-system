<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('prerequisites', function (Blueprint $table) {
            $table->id();
            $table->string('subject_code', 20);
            $table->string('prerequisite_code', 20);
            $table->enum('prerequisite_type', [
                'Strict Prerequisite', 'Corequisite', 'Recommended Prerequisite', 'Admission Requirement'
            ])->default('Strict Prerequisite');
            $table->decimal('minimum_grade', 5, 2)->default(75.00);
            $table->boolean('is_strict')->default(true);
            $table->text('relationship_notes')->nullable();
            $table->timestamps();
            
            $table->unique(['subject_code', 'prerequisite_code'], 'unique_prerequisite');
        });
    }

    public function down()
    {
        Schema::dropIfExists('prerequisites');
    }
};