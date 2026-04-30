<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Messages\BroadcastMessage;

class ExamResultNotification extends Notification implements ShouldQueue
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
            ->subject('📊 إشعار نتائج الامتحان')
            ->greeting('مرحباً ' . $notifiable->name)
            ->line('تم نشر نتائج الامتحان لابنك/ابنتك')
            ->line('الطالب: ' . $this->notificationData['student_name'])
            ->line('الامتحان: ' . $this->notificationData['exam_name'])
            ->line('المعدل: ' . $this->notificationData['average'])
            ->line('المجموع: ' . $this->notificationData['total_marks'])
            ->action('عرض النتائج الكاملة', url('/parent/academic-progress'))
            ->salutation('مع تحيات نظام المدرسة الذكية');
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'type' => 'exam_results',
            'title' => '📊 نتائج الامتحان',
            'message' => 'تم نشر نتائج ' . $this->notificationData['exam_name'] . ' للطالب ' . $this->notificationData['student_name'],
            'data' => $this->notificationData,
            'timestamp' => now(),
        ];
    }

    public function toBroadcast(object $notifiable): BroadcastMessage
    {
        return new BroadcastMessage([
            'type' => 'exam_results',
            'title' => '📊 نتائج الامتحان',
            'message' => 'تم نشر نتائج ' . $this->notificationData['exam_name'] . ' للطالب ' . $this->notificationData['student_name'],
            'data' => $this->notificationData,
            'timestamp' => now(),
            'notifiable_id' => $notifiable->id
        ]);
    }
}
