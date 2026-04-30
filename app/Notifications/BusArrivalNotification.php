<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Messages\DatabaseMessage;

class BusArrivalNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public array $notificationData
    ) {}

    public function via(object $notifiable): array
    {
        return ['database', 'broadcast', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('🚌 إشعار وصول الحافلة')
            ->greeting('مرحباً ' . $notifiable->name)
            ->line('حافلة ابنك/ابنتك في الطريق إليكم')
            ->line('الحافلة: ' . $this->notificationData['bus'])
            ->line('الموقف: ' . $this->notificationData['stop'])
            ->line('الوقت المتوقع للوصول: ' . $this->notificationData['estimated_arrival'])
            ->line('الطالب: ' . $this->notificationData['student_name'])
            ->action('تتبع الحافلة', url('/parent/tracking'))
            ->salutation('مع تحيات نظام المدرسة الذكية');
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'type' => 'bus_arrival',
            'title' => '🚌 الحافلة في الطريق',
            'message' => 'حافلة ' . $this->notificationData['bus'] . ' في طريقها إلى موقف ' . $this->notificationData['stop'],
            'data' => $this->notificationData,
            'timestamp' => now(),
        ];
    }

    public function toBroadcast(object $notifiable): BroadcastMessage
    {
        return new BroadcastMessage([
            'type' => 'bus_arrival',
            'title' => '🚌 الحافلة في الطريق',
            'message' => 'حافلة ' . $this->notificationData['bus'] . ' في طريقها إلى موقف ' . $this->notificationData['stop'],
            'data' => $this->notificationData,
            'timestamp' => now(),
            'notifiable_id' => $notifiable->id
        ]);
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'bus_arrival',
            'title' => '🚌 الحافلة في الطريق',
            'message' => 'حافلة ' . $this->notificationData['bus'] . ' في طريقها إلى موقف ' . $this->notificationData['stop'],
            'data' => $this->notificationData,
        ];
    }
}
