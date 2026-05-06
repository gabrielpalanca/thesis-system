<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('students', function (Blueprint $table) {
            // Change cumulative_gpa from decimal(3,2) to decimal(5,2) – allows up to 999.99
            $table->decimal('cumulative_gpa', 5, 2)->nullable()->change();
            
            // Change total_units_earned from integer to decimal(5,1) – allows half‑units
            $table->decimal('total_units_earned', 5, 1)->default(0)->change();
            
            // Also change total_units_enrolled for consistency
            $table->decimal('total_units_enrolled', 5, 1)->default(0)->change();
        });
    }

    public function down()
    {
        Schema::table('students', function (Blueprint $table) {
            $table->decimal('cumulative_gpa', 3, 2)->nullable()->change();
            $table->integer('total_units_earned')->default(0)->change();
            $table->integer('total_units_enrolled')->default(0)->change();
        });
    }
};