<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Messages\BroadcastMessage;

class AttendanceNotification extends Notification implements ShouldQueue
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
        $status = $this->notificationData['status'] === 'absent' ? 'غائب' : 'حاضر';

        return (new MailMessage)
            ->subject('📋 إشعار الحضور والغياب')
            ->greeting('مرحباً ' . $notifiable->name)
            ->line('تم تسجيل حالة حضور/غياب لابنك/ابنتك')
            ->line('الطالب: ' . $this->notificationData['student_name'])
            ->line('التاريخ: ' . $this->notificationData['date'])
            ->line('الحالة: ' . $status)
            ->line('المادة: ' . ($this->notificationData['subject'] ?? 'جميع المواد'))
            ->action('عرض التفاصيل', url('/parent/attendance'))
            ->salutation('مع تحيات نظام المدرسة الذكية');
    }

    public function toDatabase(object $notifiable): array
    {
        $status = $this->notificationData['status'] === 'absent' ? 'غائب' : 'حاضر';

        return [
            'type' => 'attendance',
            'title' => '📋 ' . $status . ' - ' . $this->notificationData['student_name'],
            'message' => 'تم تسجيل ' . $status . ' للطالب في ' . $this->notificationData['date'],
            'data' => $this->notificationData,
            'timestamp' => now(),
        ];
    }

    public function toBroadcast(object $notifiable): BroadcastMessage
    {
        $status = $this->notificationData['status'] === 'absent' ? 'غائب' : 'حاضر';

        return new BroadcastMessage([
            'type' => 'attendance',
            'title' => '📋 ' . $status . ' - ' . $this->notificationData['student_name'],
            'message' => 'تم تسجيل ' . $status . ' للطالب في ' . $this->notificationData['date'],
            'data' => $this->notificationData,
            'timestamp' => now(),
            'notifiable_id' => $notifiable->id
        ]);
    }
}
