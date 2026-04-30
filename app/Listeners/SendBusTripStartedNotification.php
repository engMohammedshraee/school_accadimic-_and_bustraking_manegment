<?php

namespace App\Listeners;

use App\Events\BusTripStarted;
use App\Notifications\BusTripNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendBusTripStartedNotification implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(BusTripStarted $event): void
    {
        $bus = $event->bus;
        $students = $bus->students;

        foreach ($students as $student) {
            $parents = $student->parents;

            foreach ($parents as $parent) {
                $notificationData = [
                    'bus_number' => $bus->plate_number,
                    'student_name' => $student->user->name,
                    'trip_type' => 'started',
                    'route_info' => $event->routeInfo,
                    'start_time' => now()->format('H:i')
                ];

                $parent->notify(new BusTripNotification($notificationData));
            }
        }
    }
}
