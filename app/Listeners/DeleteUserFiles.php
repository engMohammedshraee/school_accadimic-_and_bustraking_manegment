<?php

namespace App\Listeners;

use App\Events\UserDeleted;
use App\Models\Document;
use App\Models\User;
use App\Services\FileUploadService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class DeleteUserFiles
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
      $docs = Document::where('documentable_id', $event->userId)->get();

        foreach ($docs as $doc) {
            app(FileUploadService::class)->delete($doc->file_path);
        }
    }
}
