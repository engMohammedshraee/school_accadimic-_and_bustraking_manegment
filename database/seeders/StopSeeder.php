<?php

namespace Database\Seeders;

use App\Models\School;
use App\Models\Stop;
use Illuminate\Database\Seeder;

class StopSeeder extends Seeder
{
    public function run(): void
    {
        $schools = School::all();

        foreach ($schools as $school) {
            // إنشاء مواقف رئيسية حول المدرسة
            $mainStops = [
                ['name' => 'الموقف الرئيسي - ' . $school->name, 'lat' => 24.7136, 'lng' => 46.6753],
                ['name' => 'حي النخيل - ' . $school->name, 'lat' => 24.7236, 'lng' => 46.6853],
                ['name' => 'حي العليا - ' . $school->name, 'lat' => 24.7036, 'lng' => 46.6653],
                ['name' => 'حي السليمانية - ' . $school->name, 'lat' => 24.7336, 'lng' => 46.6953],
                ['name' => 'حي العزيزية - ' . $school->name, 'lat' => 24.6936, 'lng' => 46.6553],
            ];

            foreach ($mainStops as $stop) {
                Stop::create([
                    'school_id' => $school->id,
                    'name' => $stop['name'],
                    'latitude' => $stop['lat'] + (rand(-100, 100) / 10000), // تغيير بسيط في الموقع
                    'longitude' => $stop['lng'] + (rand(-100, 100) / 10000),
                    'description' => 'موقف رئيسي لخدمة طلاب المدرسة',
                ]);
            }

            // إنشاء مواقف إضافية
            Stop::factory()->count(10)->create([
                'school_id' => $school->id,
            ]);
        }
    }
}
