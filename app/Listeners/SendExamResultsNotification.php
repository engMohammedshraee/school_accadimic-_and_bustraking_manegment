<?php

namespace App\Listeners;

use Illuminate\Support\Facades\Log;
use App\Events\ExamResultsPublished;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Notifications\ExamResultNotification;

class SendExamResultsNotification implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(ExamResultsPublished $event): void
    {
        $student = $event->student;
        $exam = $event->exam;

        $parents = $student->parents;

        foreach ($parents as $parent) {
            $notificationData = [
                'student_name' => $student->user->name,
                'exam_name' => $exam->name,
                'average' => $event->averageScore,
                'total_marks' => 'سيتم تحديدها'
            ];

            $parent->notify(new ExamResultNotification($notificationData));
        }
    }

    public function failed(ExamResultsPublished $event, \Throwable $exception): void
    {
        Log::error('Failed to send exam results notification: ' . $exception->getMessage());
    }
}
