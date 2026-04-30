<?php

namespace App\Events;

use App\Models\Student;
use App\Models\School;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class StudentAttendanceMarked
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public Student $student,
        public School $school,
        public string $status,
        public string $date
    ) {}
}
