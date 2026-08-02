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
        Schema::create('term_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('subject_assignment_id')->constrained()->cascadeOnDelete();
            $table->foreignId('school_id')->constrained()->cascadeOnDelete();

            $table->string('academic_year');
            $table->tinyInteger('term_id');

            $table->decimal('coursework_score', 5, 2)->default(0); // من 20
            $table->decimal('final_exam_score', 5, 2)->default(0); // من 30
            $table->decimal('total', 5, 2)->default(0); // من 50
            $table->enum('status', ['passed', 'failed', 'supplement', 'postponed'])->default('failed');
            $table->boolean('is_approved')->default(false);
            $table->timestamps();
            $table->unique([
                'student_id',
                'subject_assignment_id',
                'term_id',
                'academic_year'
            ], 'unique_term_result');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('term_results');
    }
};
