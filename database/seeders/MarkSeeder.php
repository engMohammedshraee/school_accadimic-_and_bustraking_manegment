<?php

namespace Database\Seeders;

use App\Models\Exam;
use App\Models\Mark;
use App\Models\School;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Database\Seeder;

class MarkSeeder extends Seeder
{
    public function run(): void
    {
        $schools = School::all();

        foreach ($schools as $school) {
            $students = Student::where('school_id', $school->id)->get();
            $exams = Exam::where('school_id', $school->id)->get();
            $subjects = Subject::all();

            foreach ($exams as $exam) {
                foreach ($students as $student) {
                    foreach ($subjects as $subject) {
                        // إنشاء درجات لـ 70% من المواد فقط (لتباين واقعي)
                        if (rand(1, 100) <= 70) {
                            Mark::create([
                                'school_id' => $school->id,
                                'student_id' => $student->id,
                                'subject_id' => $subject->id,
                                'exam_id' => $exam->id,
                                'tca' => rand(10, 40),
                                'exm' => rand(30, 60),
                                'cum_ave' => rand(50, 95),
                            ]);
                        }
                    }
                }
            }
        }

        // إنشاء بعض الدرجات الإضافية
        Mark::factory()->count(1000)->create();
    }
}
