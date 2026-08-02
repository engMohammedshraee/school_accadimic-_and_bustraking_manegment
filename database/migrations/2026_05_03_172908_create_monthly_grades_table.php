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

        Schema::create('monthly_grades', function (Blueprint $table) {
            $table->id();

            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('subject_assignment_id')->constrained()->cascadeOnDelete();

            $table->foreignId('school_id')->constrained()->cascadeOnDelete();

            $table->string('academic_year'); // 2025-2026
            $table->tinyInteger('term_id'); // 1 or 2
            $table->tinyInteger('month_number'); // 1,2,3

            $table->decimal('written', 5, 2)->default(0);
            $table->decimal('oral', 5, 2)->default(0);
            $table->decimal('homework', 5, 2)->default(0);
            $table->decimal('attendance', 5, 2)->default(0);

            $table->decimal('total', 5, 2)->default(0);

            $table->enum('status', ['draft', 'submitted', 'approved', 'rejected'])
                ->default('draft');

            $table->timestamps();

            $table->unique([
                'student_id',
                'subject_assignment_id',
                'term_id',
                'month_number',
                'academic_year'
            ], 'unique_month_grade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('monthly_grades');
    }
};
