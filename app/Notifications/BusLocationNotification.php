<?php

namespace App\Notifications;

use App\Models\Bus;
use App\Models\Student;
use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Notifications\Notification;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Messages\VonageMessage; // <-- مهم
class BusLocationNotification extends Notification implements ShouldBroadcast
{
    use Queueable;

    public function __construct(
      public  $bus,
       public  $student,
        public  $distance,
         public  $notificationType
    ) {
        
     


    }

    /**
     * قنوات التوصيل
     */
    public function via(object $notifiable): array
    {
          
          $channels = ['database', 'broadcast'];
           Log::info('📢 via() returning channels', ['channels' => $channels]);
        return $channels;

    }


    /**
     * تخزين في قاعدة البيانات
     */
    public function toDatabase(object $notifiable): array
    {
         
        return [
            'title' => $this->getTitle(),
            'message' => $this->getMessage(),
            'timestamp' => now()->toISOString(),
        ];
    }

    /**
     * البث المباشر
     */
    public function toBroadcast(object $notifiable): BroadcastMessage
    {
          
        return new BroadcastMessage([
            'title' => $this->getTitle(),
            'message' => $this->getMessage(),
            'created_at' => now()->toISOString(),
        ]);
    }

    /**
     * إرسال رسالة SMS عبر Vonage
     */
 public function toVonage(object $notifiable): VonageMessage
{
    Log::info('toVonage called', [
        'to'   => $notifiable->phone, // أو routeNotificationForVonage($this)
        'msg'  => $this->getMessage(),
    ]);

    $distanceText = $this->formatDistance($this->distance);

    $text = "تنبيه: الباص على بعد {$distanceText} من منزل الطالب {$this->student->user->name}.";

    return (new VonageMessage)
        ->content($text)
        ->unicode();
}



    /**
     * تحديد قنوات البث - بناءً على parent_user_id
     */
    public function broadcastOn(): array
    {
           Log::info('BusLocationNotification to brodacast channel on ', [
            'bus_id' => $this->bus->id,
            'student_id' => $this->student->id,
            'distance' => $this->distance,
            'notification_type' => $this->notificationType,
        ]);
        $channels = [];

        foreach ($this->student->guardians as $guardian) {
            if (! $guardian->user) {
                continue;
            }

            $channels[] = new PrivateChannel('App.Models.User.' . $guardian->user->id);
        }

        $channels = collect($channels)
            ->unique(fn($ch) => $ch->name)
            ->values()
            ->all();

        return $channels;
    }

    /**
     * اسم الحدث للبث
     */
    public function broadcastAs(): string
    {
           Log::info('BusLocationNotification brodcast as  via ', [
            'bus_id' => $this->bus->id,
            'student_id' => $this->student->id,
            'distance' => $this->distance,
            'notification_type' => $this->notificationType,
        ]);
        return 'bus.location.notification';
    }

    public function toArray(object $notifiable): array
    {
        return $this->toDatabase($notifiable);
    }

    private function getMessage(): string
    {
        $distanceText = $this->formatDistance($this->distance);

        if ($this->notificationType === 'bus_near_home') {
            return "الباص على بعد {$distanceText} من منزل الطالب {$this->student->user->name}";
        }

        return "تحديث بخصوص الحافلة {$this->bus->plate_number} - الطالب: {$this->student->user->name}";
    }

    private function getTitle(): string
    {
        return $this->notificationType === 'bus_near_home'
            ? '🚌 الباص يقترب من المنزل'
            : 'تحديث الحافلة';
    }

    private function formatDistance(float $distance): string
    {
        return $distance < 1000
            ? round($distance) . ' متر'
            : round($distance / 1000, 1) . ' كم';
    }
}
