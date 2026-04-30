<?php

namespace Database\Seeders;

use App\Models\Teacher;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class TeacherSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         DB::table('teachers')->delete();
        // إنشاء مدارس نموذجية
        $teachers = [
            [
                // 'school_id' => '1',
                'user_id'=>1,
                'specilaiz'=>'Math',
                'degree'=>'Dib',
                'expirt_years'=>'10',

            ],
            [
                // 'school_id' => '1',
                'user_id'=>2,
                'specilaiz'=>'Science',
                'degree'=>'master',
                'expirt_years'=>'5',
            ],
            [
                // 'school_id' => '1',
                'user_id'=>3,
                'specilaiz'=>'History',
                'degree'=>'Bic',
                'expirt_years'=>'7',
            ],
            [
                // 'school_id' => '2',
                'user_id'=>4,
                'specilaiz'=>'English',
                'degree'=>'master',
                'expirt_years'=>'3',
            ],
            [
                // 'school_id' => '2',
                'user_id'=>5,
                'specilaiz'=>'Arabic',
                'degree'=>'Dib',
                'expirt_years'=>'8',
            ],




        ];

        foreach ($teachers as $teacher) {
            Teacher::create($teacher);
        }
    }
}
