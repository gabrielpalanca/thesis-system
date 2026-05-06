<?php
require __DIR__ . '/../vendor/autoload.php';
use Illuminate\Support\Facades\DB;
$rows = DB::select('select course_code,year_level,semester,subject_code,count(*) as cnt from curriculum_structure group by course_code,year_level,semester,subject_code having cnt>1');
print_r($rows);
