<?php

use Illuminate\Foundation\Inspiring;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// جدولة المهام
Schedule::command('telescope:prune --hours=48')->daily();
Schedule::command('model:prune')->daily();

// تنظيف المواقع القديمة
Schedule::call(function () {
    \App\Models\BusLocation::where('created_at', '<', now()->subDays(7))->delete();
})->daily();

// إشعارات تلقائية
// Schedule::call(function () {
//     // إرسال إشعارات الحضور اليومي
//     NotificationService::sendDailyAttendanceNotifications();
// })->weekdays()->at('18:00');

// نسخ احتياطي
Schedule::command('backup:run')->dailyAt('02:00');
