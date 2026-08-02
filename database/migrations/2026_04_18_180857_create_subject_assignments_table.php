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
        Schema::create('subject_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subject_id')->constrained()->onDelete('cascade');
            $table->foreignId('grade_id')->constrained()->onDelete('cascade');//الصف مثلا الاول الثاني الثالث الرابع الخامس
            $table->foreignId('section_id')->constrained()->onDelete('cascade');//الشعبة مثلا A   B   C  D  
            $table->foreignId('teacher_id')->constrained()->onDelete('cascade'); // بفرض المدرسين في جدول users
            $table->integer('periods_per_week')->default(1);
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->index(['grade_id', 'section_id','teacher_id']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subject_assignments');
    }
};
