<?php

namespace App\Listeners;

use App\Events\ParentMessageSent;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\DB;

class LogParentMessage implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(ParentMessageSent $event): void
    {
        // تسجيل الرسالة في قاعدة البيانات
        DB::table('parent_messages')->insert([
            'parent_user_id' => $event->parent->id,
            'student_id' => $event->student->id,
            'message' => $event->message,
            'message_type' => $event->messageType,
            'school_id' => $event->student->school_id,
            'created_at' => now(),
            'updated_at' => now()
        ]);
    }
}
