<?php

namespace App\Events;

use App\Models\Bus;
use App\Models\Stop;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class BusArrivedAtStop
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public Bus $bus,
        public Stop $stop,
        public int $estimatedArrivalMinutes = 5
    ) {}
}
