<?php

namespace App\Listeners;

use App\Events\SendEmailforparent;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class Sendemail
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(SendEmailforparent $event): void
    {
        //
    }
}
