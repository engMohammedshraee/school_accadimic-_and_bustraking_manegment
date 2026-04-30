<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

use App\Events\UserDeleted;
use App\Listeners\DeleteUserDocuments;
use App\Listeners\DeleteUserFiles;
use App\Listeners\DeleteUserRecord;

class EventServiceProvider extends ServiceProvider
{
    /**
     * الأحداث والـ listeners
     */
    protected $listen = [
        UserDeleted::class => [
            DeleteUserDocuments::class,
            DeleteUserFiles::class,
            DeleteUserRecord::class,
        ],
    ];

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        parent::boot();
    }
}