<?php

namespace App\Events;

use App\Models\Bus;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class BusTripEnded
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public Bus $bus,
        public string $routeInfo
    ) {}
}
