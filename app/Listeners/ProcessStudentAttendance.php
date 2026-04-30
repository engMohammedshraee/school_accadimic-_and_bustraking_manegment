<?php

namespace App\Listeners;

use App\Events\StudentAttendanceMarked;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\DB;

class ProcessStudentAttendance implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(StudentAttendanceMarked $event): void
    {
        $student = $event->student;
        $status = $event->status;
        $date = $event->date;

        // تحديث سجل الحضور في قاعدة البيانات
        DB::table('student_attendance')->updateOrInsert(
            [
                'student_id' => $student->id,
                'date' => $date
            ],
            [
                'status' => $status,
                'school_id' => $student->school_id,
                'created_at' => now(),
                'updated_at' => now()
            ]
        );

        // إذا كان الغياب، أرسل إشعار لولي الأمر
        if ($status === 'absent') {
            $parents = $student->parents;

            foreach ($parents as $parent) {
                // يمكن إضافة إشعار الغياب هنا
            }
        }
    }
}
