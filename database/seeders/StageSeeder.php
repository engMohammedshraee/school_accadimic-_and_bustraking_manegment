<?php

namespace Database\Seeders;

use App\Models\Stage;
use App\Models\School;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class StageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('stages')->delete();

        // $schools=School::all();
        $stages=[
            ['name' => 'المرحلة الابتدائية', 'code' => 'primary'],
            ['name' => 'المرحلة الاعدادية', 'code' => 'middle'],
            ['name' => 'المرحلة الثانوية', 'code' => 'high'],
        ];
            foreach($stages as $stage){
                Stage::create([
                    'school_id'=>1,
                    'name'=>$stage['name'],
                    'code'=>$stage['code'],
                ]);
            }
    }
}
