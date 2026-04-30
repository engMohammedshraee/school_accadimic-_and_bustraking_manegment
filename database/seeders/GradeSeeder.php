<?php

namespace Database\Seeders;

use App\Models\Grade;
use App\Models\stage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GradeSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('grades')->delete();
        // $stages = Stage::all();
        $gradeslevel1 = [
            ['name' => 'الاول'],
            ['name' => 'الثاني'],
            ['name' => 'الثالث'],
            ['name' => 'الرابع'],
            ['name' => 'الخامس'],
            ['name' => 'السادس'],
        ];
        $gradeslevel2 = [
            ['name' => 'السابع'],
            ['name' => 'الثامن'],
            ['name' => 'التاسع'],
        ];
        $gradeslevel3 = [
            ['name' => 'العاشر'],
            ['name' => 'الحادي عشر'],
            ['name' => 'الثاني عشر'],

        ];

            foreach ($gradeslevel1 as $grade) {
                Grade::create([
                    'stage_id' => 1,
                    'name' => $grade['name'],
                ]);
            }
            foreach ($gradeslevel2 as $grade) {
                Grade::create([
                    'stage_id' => 2,
                    'name' => $grade['name'],
                ]);
            }
            foreach ($gradeslevel3 as $grade) {
                Grade::create([
                    'stage_id' => 3,
                    'name' => $grade['name']
                ]);
            }
    }
}
