<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Messages\BroadcastMessage;

class DriverAssignmentNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public array $notificationData
    ) {}

    public function via(object $notifiable): array
    {
        return ['database', 'broadcast'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('🚌 تعيين حافلة جديدة')
            ->greeting('مرحباً ' . $notifiable->name)
            ->line('تم تعيينك كسائق لحافلة جديدة')
            ->line('رقم الحافلة: ' . $this->notificationData['bus_number'])
            ->line('السعة: ' . $this->notificationData['capacity'] . ' راكب')
            ->line('حالة الحافلة: ' . $this->notificationData['bus_status'])
            ->line('تاريخ التعيين: ' . $this->notificationData['assignment_date'])
            ->action('عرض تفاصيل الحافلة', url('/driver/bus'))
            ->salutation('مع تحيات نظام المدرسة الذكية');
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'type' => 'driver_assignment',
            'title' => '🚌 تعيين حافلة جديدة',
            'message' => 'تم تعيينك كسائق للحافلة ' . $this->notificationData['bus_number'],
            'data' => $this->notificationData,
            'timestamp' => now(),
        ];
    }

    public function toBroadcast(object $notifiable): BroadcastMessage
    {
        return new BroadcastMessage([
            'type' => 'driver_assignment',
            'title' => '🚌 تعيين حافلة جديدة',
            'message' => 'تم تعيينك كسائق للحافلة ' . $this->notificationData['bus_number'],
            'data' => $this->notificationData,
            'timestamp' => now(),
            'notifiable_id' => $notifiable->id
        ]);
    }
}
