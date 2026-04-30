<?php

namespace App\Listeners;

use App\Events\UserDeleted;
use App\Models\Document;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class DeleteUserDocuments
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
    public function handle(UserDeleted $event): void
    {
           Document::where('documentable_id', $event->userId)
            ->where('documentable_type', User::class)
            ->delete();
    }
}
