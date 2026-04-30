<?php

namespace Database\Seeders;

use App\Models\Subject;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SubjectSeeder extends Seeder
{
    public function run(): void
    {
        $subjects = [
            'اللغة العربية',
            'اللغة الإنجليزية',
            'الرياضيات',
            'العلوم',
            'الدراسات الاجتماعية',
            'التربية الإسلامية',
            'الحاسب الآلي',
            'التربية الفنية',
            'التربية البدنية',
            'الفيزياء',
            'الكيمياء',
            'الأحياء'
        ];

        foreach ($subjects as $subject) {
            Subject::create([
                'name' => $subject,
                'slug' => Str::slug($subject)
            ]);
        }
    }
}
