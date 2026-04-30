<?php

namespace Database\Seeders;

use App\Models\School;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $schools = School::all();

        foreach ($schools as $school) {
            // إنشاء طلاب لكل مدرسة
            Student::factory()->count(50)->create([
                'school_id' => $school->id,
            ]);

            // بعض الطلاب مع سكن داخلي
            Student::factory()->count(10)->withDorm()->create([
                'school_id' => $school->id,
            ]);

            // بعض الطلاب مع نقل
            Student::factory()->count(30)->withTransport()->create([
                'school_id' => $school->id,
            ]);
        }
    }
}
