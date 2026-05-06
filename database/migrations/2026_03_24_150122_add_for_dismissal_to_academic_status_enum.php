<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // Modify the academic_status column to include 'For Dismissal'
        DB::statement("ALTER TABLE students MODIFY academic_status ENUM('Regular', 'Irregular', 'Probationary', 'Dismissed', 'Graduated', 'For Dismissal') DEFAULT 'Regular'");
    }

    public function down()
    {
        // Revert to original ENUM
        DB::statement("ALTER TABLE students MODIFY academic_status ENUM('Regular', 'Irregular', 'Probationary', 'Dismissed', 'Graduated') DEFAULT 'Regular'");
    }
};