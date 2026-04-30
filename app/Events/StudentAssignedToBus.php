<?php

namespace App\Events;

use App\Models\Student;
use App\Models\Bus;
use App\Models\Stop;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class StudentAssignedToBus
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public Student $student,
        public Bus $bus,
        public Stop $stop
    ) {}
}
