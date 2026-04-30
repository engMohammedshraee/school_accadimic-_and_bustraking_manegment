<?php

namespace Database\Seeders;

use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;

class ParentStudentSeeder extends Seeder
{
    public function run(): void
    {
        $students = Student::all();
        $relationshipTypes = ['father', 'mother', 'guardian'];

        foreach ($students as $student) {
            // الحصول على أولياء أمور من نفس المدرسة
            $parents = User::where('school_id', $student->school_id)
                         ->where('user_type', 'parent')
                         ->inRandomOrder()
                         ->take(rand(1, 2)) // 1-2 ولي أمر لكل طالب
                         ->get();

            foreach ($parents as $parent) {
                $student->parents()->attach($parent->id, [
                    'relationship_type' => $relationshipTypes[array_rand($relationshipTypes)],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
