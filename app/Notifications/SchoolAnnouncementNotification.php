<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Messages\BroadcastMessage;

class SchoolAnnouncementNotification extends Notification implements ShouldQueue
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
            ->subject('📢 إعلان من المدرسة')
            ->greeting('مرحباً ' . $notifiable->name)
            ->line('هناك إعلان جديد من المدرسة')
            ->line('المدرسة: ' . $this->notificationData['school_name'])
            ->line('نوع الإعلان: ' . $this->notificationData['type'])
            ->line('الرسالة: ' . $this->notificationData['message'])
            ->line('التاريخ: ' . $this->notificationData['announcement_date'])
            ->action('عرض التفاصيل', url('/announcements'))
            ->salutation('مع تحيات نظام المدرسة الذكية');
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'type' => 'school_announcement',
            'title' => '📢 إعلان من ' . $this->notificationData['school_name'],
            'message' => $this->notificationData['message'],
            'data' => $this->notificationData,
            'timestamp' => now(),
        ];
    }

    public function toBroadcast(object $notifiable): BroadcastMessage
    {
        return new BroadcastMessage([
            'type' => 'school_announcement',
            'title' => '📢 إعلان من ' . $this->notificationData['school_name'],
            'message' => $this->notificationData['message'],
            'data' => $this->notificationData,
            'timestamp' => now(),
            'notifiable_id' => $notifiable->id
        ]);
    }
}
