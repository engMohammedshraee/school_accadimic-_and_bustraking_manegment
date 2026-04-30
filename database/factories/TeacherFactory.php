<?php

namespace Database\Factories;

use App\Models\Teacher;
use Illuminate\Database\Eloquent\Factories\Factory;

class TeacherFactory extends Factory
{
    protected $model = Teacher::class;

    public function definition(): array
    {
        return [
            'school_id' => 1,
            'user_id' => 6, // افتراضي
            'degree' => 'Bic',
            'expirt_years' => 5,
            'specilaiz' => 'math',
        ];
    }
}
