<?php

namespace App\Events;

use App\Models\Bus;
use App\Models\School;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class EmergencyAlertTriggered
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public Bus $bus,
        public School $school,
        public string $alertType,
        public string $message,
        public array $additionalData = []
    ) {}
}
