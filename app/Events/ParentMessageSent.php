<?php

namespace App\Events;

use App\Models\User;
use App\Models\Student;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ParentMessageSent
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public User $parent,
        public Student $student,
        public string $message,
        public string $messageType = 'general'
    ) {}
}
