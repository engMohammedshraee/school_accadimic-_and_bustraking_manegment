<?php

namespace App\Listeners;

use App\Events\EmergencyAlertTriggered;
use App\Notifications\EmergencyAlertNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendEmergencyAlertNotification implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(EmergencyAlertTriggered $event): void
    {
        $bus = $event->bus;
        $school = $event->school;

        // إرسال للمدرسة
        $schoolUsers = $school->users()->whereIn('user_type', ['staff', 'admin'])->get();

        foreach ($schoolUsers as $user) {
            $user->notify(new EmergencyAlertNotification([
                'bus_number' => $bus->plate_number,
                'alert_type' => $event->alertType,
                'message' => $event->message,
                'location' => $bus->currentLocation,
                'timestamp' => now()
            ]));
        }

        // إرسال لأولياء الأمور (إذا كان ضروري)
        if ($event->alertType === 'bus_emergency') {
            $students = $bus->students;

            foreach ($students as $student) {
                $parents = $student->parents;

                foreach ($parents as $parent) {
                    $parent->notify(new EmergencyAlertNotification([
                        'bus_number' => $bus->plate_number,
                        'alert_type' => $event->alertType,
                        'message' => $event->message,
                        'student_name' => $student->user->name,
                        'timestamp' => now()
                    ]));
                }
            }
        }
    }
}
