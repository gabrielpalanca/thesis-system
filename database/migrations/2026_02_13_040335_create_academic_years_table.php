<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('academic_years', function (Blueprint $table) {
            $table->id();
            $table->string('school_year', 20);
            $table->integer('semester');
            $table->integer('year_level');
            $table->boolean('is_current')->default(false);
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->date('enrollment_start')->nullable();
            $table->date('enrollment_end')->nullable();
            $table->timestamps();
            
            $table->unique(['school_year', 'semester', 'year_level']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('academic_years');
    }
};