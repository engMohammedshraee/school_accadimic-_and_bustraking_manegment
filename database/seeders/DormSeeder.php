<?php

namespace Database\Seeders;

use App\Models\Dorm;
use App\Models\School;
use Illuminate\Database\Seeder;

class DormSeeder extends Seeder
{
    public function run(): void
    {
        $schools = School::all();

        foreach ($schools as $school) {
            $dorms = [
                ['name' => 'المهجع الشمالي', 'capacity' => 50],
                ['name' => 'المهجع الجنوبي', 'capacity' => 40],
                ['name' => 'المهجع الشرقي', 'capacity' => 30],
            ];

            foreach ($dorms as $dorm) {
                Dorm::create([
                    'school_id' => $school->id,
                    'name' => $dorm['name'],
                    'capacity' => $dorm['capacity'],
                    'description' => 'مهجع مريح مجهز بكل الخدمات',
                ]);
            }
        }
    }
}
