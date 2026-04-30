<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class StudentFactory extends Factory
{
    public function definition(): array
    {
        $currentYear = date('Y');

        return [
            'user_id' => function (array $attributes) {
                return \App\Models\User::factory()->create(['user_type' => 'student'])->id;
            },
            'school_id' => \App\Models\School::factory(),
            'grade_id' =>7,
            'section_id' => \App\Models\Section::factory(),
            'year_admitted' => $this->faker->dateTimeBetween('-4 years','now')->format('Y-m-d'),
            'id_number' => $this->faker->unique()->numberBetween(100000, 999999),
            'bus_id' => 6,
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
