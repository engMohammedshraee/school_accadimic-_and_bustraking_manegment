<?php

namespace Database\Seeders;

use App\Models\School;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SchoolSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('schools')->delete();
        // إنشاء مدارس نموذجية
        $schools = [
            [
                'name' => 'مدارس يقظة العلم ',
                'email' => 'elite@school.com',
                'password' => Hash::make('password'),
                'phone' => '+966500000001',
                'status' => 'active'
            ],
            [
                'name' => 'مدرسة الأوائل المتكاملة',
                'email' => 'awael@school.com',
                'password' => Hash::make('password'),
                'phone' => '+966500000002',
                'status' => 'active'
            ],
            [
                'name' => 'مدرسة المستقبل النموذجية',
                'email' => 'future@school.com',
                'password' => Hash::make('password'),
                'phone' => '+966500000003',
                'status' => 'active'
            ],
            [
                'name' => 'مدرسة النجاح',
                'email' => 'success@school.com',
                'password' => Hash::make('password'),
                'phone' => '+966500000004',
                'status' => 'active'
            ]
            ,
            [
                'name' => 'مدرسة النخبة العالمية',
                'email' => 'elite3@school.com',
                'password' => Hash::make('password'),
                'phone' => '+966500000005',
                'status' => 'active'
            ]
        ];

        foreach ($schools as $school) {
            School::create($school);
        }

        // إنشاء مدارس إضافية
        // School::factory()->count(5)->create();
    }
}
