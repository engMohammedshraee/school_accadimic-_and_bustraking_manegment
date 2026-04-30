<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('monthly_marks', function (Blueprint $table) {
            $table->id();
            // معلومات الطالب والأكاديمية باستخدام foreignId()
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('stage_id')->constrained('stages')->cascadeOnDelete();
            $table->foreignId('grade_id')->constrained('grades')->cascadeOnDelete();
            $table->foreignId('section_id')->constrained('sections')->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained('subjects')->cascadeOnDelete();
            // معلومات الشهر والتقييم
            $table->integer('month_number');
            $table->string('month_name')->nullable();
            $table->string('academic_year');
            // درجات المكونات الأربعة
            // تحريري
            $table->integer('written');
            // شفوي
            $table->integer('oral');
            // واجبات
            $table->integer('homework');
            // مواضبة
            $table->integer('attendance');
            // المجاميع المحسوبة
            $table->integer('total');
            // $table->integer('term');

            // معلومات الإدخال
            $table->foreignId('teacher_id')->constrained('teachers')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('monthly_marks');
    }
};
