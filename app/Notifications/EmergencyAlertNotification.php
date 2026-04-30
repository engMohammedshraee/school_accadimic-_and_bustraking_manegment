<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Messages\VonageMessage;

class EmergencyAlertNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public array $notificationData
    ) {}

    public function via(object $notifiable): array
    {
        // في حالات الطوارئ، نرسل عبر جميع القنوات بما فيها SMS
        return ['database', 'broadcast', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('🚨 تنبيه طارئ')
            ->greeting('تنبيه مهم')
            ->line('هناك تنبيه طارئ من نظام المدرسة')
            ->line('نوع التنبيه: ' . $this->notificationData['alert_type'])
            ->line('الرسالة: ' . $this->notificationData['message'])
            ->line('الحافلة: ' . $this->notificationData['bus_number'])
            ->line('الوقت: ' . $this->notificationData['timestamp']->format('Y-m-d H:i:s'))
            ->action('عرض التفاصيل', url('/emergency'))
            ->salutation('نظام الإنذار الآلي - المدرسة الذكية');
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'type' => 'emergency_alert',
            'title' => '🚨 تنبيه طارئ',
            'message' => $this->notificationData['message'],
            'data' => $this->notificationData,
            'timestamp' => now(),
            'priority' => 'high',
        ];
    }

    public function toBroadcast(object $notifiable): BroadcastMessage
    {
        return new BroadcastMessage([
            'type' => 'emergency_alert',
            'title' => '🚨 تنبيه طارئ',
            'message' => $this->notificationData['message'],
            'data' => $this->notificationData,
            'timestamp' => now(),
            'notifiable_id' => $notifiable->id,
            'priority' => 'high'
        ]);
    }

  
}
