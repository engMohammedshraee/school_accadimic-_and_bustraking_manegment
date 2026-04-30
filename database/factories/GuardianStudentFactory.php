<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class GuardianStudentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'guardian_id' => \App\Models\Guardian::factory(),
            'student_id' => \App\Models\Student::factory(),
            'relation' => $this->faker->randomElement(['father', 'mother']),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
