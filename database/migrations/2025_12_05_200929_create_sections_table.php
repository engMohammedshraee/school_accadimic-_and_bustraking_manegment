<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('sections', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // أ، ب، ج، 1، 2...

            // المدرسة المالكة للشعبة
            $table->foreignId('school_id')
                ->constrained('schools')
                ->cascadeOnDelete();

            // الصف الذي تنتمي له الشعبة
            $table->foreignId('grade_id')
                ->constrained('grades')
                ->cascadeOnDelete();

            // مشرف الشعبة (معلم / موظف)
            $table->foreignId('supervisor_id')
                ->nullable()
                ->constrained('teachers')
                ->nullOnDelete();
            // $table->integer('capacity')->nullable(); // سعة الشعبة (عدد الطلاب المسموح به)

            $table->timestamps();

            // لا تتكرر نفس الشعبة لنفس الصف في نفس المدرسة
            $table->unique(['school_id', 'grade_id', 'name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sections');
    }
};
