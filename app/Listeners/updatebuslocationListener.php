<?php

namespace App\Listeners;

use App\Events\BusLocationUpdateEvent;
use App\Models\Student;
use App\Models\Bus;
use App\Notifications\BusLocationNotification;
use App\Services\SmsService;                // ⬅️ إضافة
use Illuminate\Support\Facades\Log;

class updatebuslocationListener
{
    public function __construct(private SmsService $sms) {}  // ⬅️ حقن السيرفس

    /**
     * معالجة حدث تحديث موقع الحافلة
     */
    public function handle(BusLocationUpdateEvent $event): void
    {
       
        $busId    = $event->busId;
        $location = $event->location;
        $latitude = $location->latitude;
        $longitude = $location->longitude;

        $students = Student::with(['guardians.homeLocation', 'user'])
            ->where('bus_id', $busId)
            ->get();

        if ($students->isEmpty()) {
            return;
        }

        $bus = Bus::find($busId);

        if (! $bus) {
            return;
        }

        foreach ($students as $student) {
            $this->processStudentNotification($student, $bus, $latitude, $longitude);
        }
    }

    /**
     * معالجة إرسال الإشعار للطالب وأولياء أموره
     */
    private function processStudentNotification(Student $student, Bus $bus, $latitude, $longitude): void
    {
        $homeLocation = $this->getStudentHomeLocation($student);

        if (! $homeLocation) {
            return;
        }

        $distance = $this->calculateDistance(
            $latitude,
            $longitude,
            $homeLocation['latitude'],
            $homeLocation['longitude']
        );

      

        if ($distance <= 500) {
            $this->sendNotificationToguardians($student, $bus, $distance);
        }
    }

    /**
     * إرسال الإشعار لأولياء أمور الطالب
     */
    private function sendNotificationToguardians(Student $student, Bus $bus, float $distance): void
    {
        if ($student->guardians->isEmpty()) {
            return;
        }
        // dd($student->guardians);

        foreach ($student->guardians as $guardian) {
            if (! $guardian->user) {
                continue;
            }

         

            try {
                  Log::info("Sending notification to guardian {$guardian->user->id} for student {$student->id} with distance {$distance} meters");
                // إشعار داخلي (database + broadcast)
                $guardian->user->notify(new BusLocationNotification(
                    $bus,
                    $student,
                    $distance,
                    'bus_near_home'
                ));
                // $text= "باص الطالب {$student->user->name} قريب المنزل";
             
                // إرسال SMS فعلي عبر Vonage API
                $text = "باص الطالب محمد قريب المنزل";
                $this->sms->send($guardian->user->phone, $text);

            } catch (\Exception $e) {
                Log::error("Failed to send notification/SMS to guardian {$guardian->id}: " . $e->getMessage());
            }
        }
    }

    private function getStudentHomeLocation(Student $student): ?array
    {
        $guardian = $student->guardians->first();

        if (
            $guardian &&
            $guardian->homeLocation &&
            $guardian->homeLocation->latitude &&
            $guardian->homeLocation->longitude
        ) {
            return [
                'latitude'  => $guardian->homeLocation->latitude,
                'longitude' => $guardian->homeLocation->longitude,
            ];
        }

        return null;
    }

    private function calculateDistance($lat1, $lon1, $lat2, $lon2): float
    {
        $earthRadius = 6371000;

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }
}
