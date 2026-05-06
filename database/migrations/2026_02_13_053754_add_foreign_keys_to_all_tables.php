<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // 1. subjects → courses
        Schema::table('subjects', function (Blueprint $table) {
            $table->foreign('course_code')->references('course_code')->on('courses')->onDelete('restrict');
        });

        // 2. students → courses
        Schema::table('students', function (Blueprint $table) {
            $table->foreign('course_code')->references('course_code')->on('courses')->onDelete('restrict');
        });

        // 3. curriculum_structure → courses & subjects
        Schema::table('curriculum_structure', function (Blueprint $table) {
            $table->foreign('course_code')->references('course_code')->on('courses')->onDelete('cascade');
            $table->foreign('subject_code')->references('subject_code')->on('subjects')->onDelete('cascade');
        });

        // 4. prerequisites → subjects (both columns)
        Schema::table('prerequisites', function (Blueprint $table) {
            $table->foreign('subject_code')->references('subject_code')->on('subjects')->onDelete('cascade');
            $table->foreign('prerequisite_code')->references('subject_code')->on('subjects')->onDelete('cascade');
        });

        // 5. grades → students, subjects, admins
        Schema::table('grades', function (Blueprint $table) {
            $table->foreign('student_id')->references('id')->on('students')->onDelete('cascade');
            $table->foreign('subject_code')->references('subject_code')->on('subjects')->onDelete('restrict');
            $table->foreign('graded_by')->references('id')->on('admins')->onDelete('set null');
        });

        // 6. evaluations → students, admins
        Schema::table('evaluations', function (Blueprint $table) {
            $table->foreign('student_id')->references('id')->on('students')->onDelete('cascade');
            $table->foreign('evaluated_by')->references('id')->on('admins')->onDelete('set null');
        });

        // 7. evaluation_results → evaluations, academic_rules
        Schema::table('evaluation_results', function (Blueprint $table) {
            $table->foreign('evaluation_id')->references('id')->on('evaluations')->onDelete('cascade');
            $table->foreign('rule_id')->references('id')->on('academic_rules')->onDelete('restrict');
        });

        // 8. evaluation_logs → students, admins
        Schema::table('evaluation_logs', function (Blueprint $table) {
            $table->foreign('student_id')->references('id')->on('students')->onDelete('set null');
            $table->foreign('admin_id')->references('id')->on('admins')->onDelete('set null');
        });
    }

    public function down()
    {
        // Drop foreign keys in reverse order
        Schema::table('evaluation_logs', function (Blueprint $table) {
            $table->dropForeign(['student_id']);
            $table->dropForeign(['admin_id']);
        });

        Schema::table('evaluation_results', function (Blueprint $table) {
            $table->dropForeign(['evaluation_id']);
            $table->dropForeign(['rule_id']);
        });

        Schema::table('evaluations', function (Blueprint $table) {
            $table->dropForeign(['student_id']);
            $table->dropForeign(['evaluated_by']);
        });

        Schema::table('grades', function (Blueprint $table) {
            $table->dropForeign(['student_id']);
            $table->dropForeign(['subject_code']);
            $table->dropForeign(['graded_by']);
        });

        Schema::table('prerequisites', function (Blueprint $table) {
            $table->dropForeign(['subject_code']);
            $table->dropForeign(['prerequisite_code']);
        });

        Schema::table('curriculum_structure', function (Blueprint $table) {
            $table->dropForeign(['course_code']);
            $table->dropForeign(['subject_code']);
        });

        Schema::table('students', function (Blueprint $table) {
            $table->dropForeign(['course_code']);
        });

        Schema::table('subjects', function (Blueprint $table) {
            $table->dropForeign(['course_code']);
        });
    }
};