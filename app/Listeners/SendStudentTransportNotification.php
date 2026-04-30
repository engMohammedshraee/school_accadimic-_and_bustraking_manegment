<?php

namespace App\Listeners;

use Illuminate\Support\Facades\Log;
use App\Events\StudentAssignedToBus;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Notifications\StudentTransportAssignedNotification;

class SendStudentTransportNotification implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(StudentAssignedToBus $event): void
    {
        $student = $event->student;
        $bus = $event->bus;
        $stop = $event->stop;

        $parents = $student->parents;

        foreach ($parents as $parent) {
            $notificationData = [
                'student_name' => $student->user->name,
                'bus_number' => $bus->plate_number,
                'stop_name' => $stop->name,
                'assignment_date' => now()->format('Y-m-d'),
                'driver_name' => $bus->driver->name ?? 'سيتم تعيين سائق'
            ];

            $parent->notify(new StudentTransportAssignedNotification($notificationData));
        }
    }

    public function failed(StudentAssignedToBus $event, \Throwable $exception): void
    {
        Log::error('Failed to send student transport notification: ' . $exception->getMessage());
    }
}
