<?php

namespace Database\Seeders;

use App\Models\Bus;
use App\Models\School;
use App\Models\User;
use Illuminate\Database\Seeder;

class BusSeeder extends Seeder
{
    public function run(): void
    {
        $schools = School::all();

        foreach ($schools as $school) {
            // الحصول على سائقين لهذه المدرسة
            $drivers = User::where('school_id', $school->id)
                         ->where('user_type', 'driver')
                         ->get();

            // إنشاء حافلات نشطة
            Bus::factory()->count(5)->active()->create([
                'school_id' => $school->id,
            ])->each(function ($bus) use ($drivers) {
                // تعيين سائق عشوائي للحافلة
                if ($drivers->isNotEmpty()) {
                    $bus->update(['user_id' => $drivers->random()->id]);
                }
            });

            // إنشاء حافلات قيد الصيانة
            Bus::factory()->count(2)->maintenance()->create([
                'school_id' => $school->id,
            ]);
        }
    }
}
