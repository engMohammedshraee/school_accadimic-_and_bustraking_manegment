<?php

namespace App\Events;

use App\Models\Exam;
use App\Models\Student;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ExamResultsPublished
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public Exam $exam,
        public Student $student,
        public float $averageScore
    ) {}
}
