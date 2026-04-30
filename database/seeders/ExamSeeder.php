<?php

namespace Database\Seeders;

use App\Models\Exam;
use App\Models\School;
use Illuminate\Database\Seeder;

class ExamSeeder extends Seeder
{
    public function run(): void
    {
        $schools = School::all();
        $currentYear = date('Y');

        foreach ($schools as $school) {
            // إنشاء امتحانات للعام الحالي
            for ($term = 1; $term <= 3; $term++) {
                Exam::create([
                    'school_id' => $school->id,
                    'name' => 'اختبار منتصف الفصل ' . $term,
                    'term' => $term,
                    'year' => $currentYear,
                ]);

                Exam::create([
                    'school_id' => $school->id,
                    'name' => 'اختبار نهاية الفصل ' . $term,
                    'term' => $term,
                    'year' => $currentYear,
                ]);
            }

            // إنشاء امتحانات للعام الماضي
            $lastYear = $currentYear - 1;
            for ($term = 1; $term <= 3; $term++) {
                Exam::create([
                    'school_id' => $school->id,
                    'name' => 'اختبار نهاية الفصل ' . $term,
                    'term' => $term,
                    'year' => $lastYear,
                ]);
            }
        }
    }
}
