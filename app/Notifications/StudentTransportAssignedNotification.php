<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Messages\BroadcastMessage;

class StudentTransportAssignedNotification extends Notification implements ShouldQueue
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
            ->subject('🚌 تعيين النقل المدرسي')
            ->greeting('مرحباً ' . $notifiable->name)
            ->line('تم تعيين النقل المدرسي لابنك/ابنتك')
            ->line('الطالب: ' . $this->notificationData['student_name'])
            ->line('رقم الحافلة: ' . $this->notificationData['bus_number'])
            ->line('موقف الصعود: ' . $this->notificationData['stop_name'])
            ->line('السائق: ' . $this->notificationData['driver_name'])
            ->line('تاريخ التعيين: ' . $this->notificationData['assignment_date'])
            ->action('عرض تفاصيل النقل', url('/parent/transport'))
            ->salutation('مع تحيات نظام المدرسة الذكية');
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'type' => 'transport_assigned',
            'title' => '🚌 تعيين النقل المدرسي',
            'message' => 'تم تعيين النقل للطالب ' . $this->notificationData['student_name'] . ' على الحافلة ' . $this->notificationData['bus_number'],
            'data' => $this->notificationData,
            'timestamp' => now(),
        ];
    }

    public function toBroadcast(object $notifiable): BroadcastMessage
    {
        return new BroadcastMessage([
            'type' => 'transport_assigned',
            'title' => '🚌 تعيين النقل المدرسي',
            'message' => 'تم تعيين النقل للطالب ' . $this->notificationData['student_name'] . ' على الحافلة ' . $this->notificationData['bus_number'],
            'data' => $this->notificationData,
            'timestamp' => now(),
            'notifiable_id' => $notifiable->id
        ]);
    }
}
