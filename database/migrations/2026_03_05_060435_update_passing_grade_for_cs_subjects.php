<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        DB::table('subjects')
            ->where('subject_code', 'like', 'CS%')
            ->update(['passing_grade' => 80.00]);
    }

    public function down()
    {
        DB::table('subjects')
            ->where('subject_code', 'like', 'CS%')
            ->update(['passing_grade' => 75.00]);
    }
};