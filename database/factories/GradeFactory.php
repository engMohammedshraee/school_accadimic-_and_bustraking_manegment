<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class GradeFactory extends Factory
{
    public function definition(): array
    {
        $grades = ['الاول', 'الثاني ', ' الثالث', 'الرابع ', ' الخامس', ' السادس'];

        return [
            'name' => $this->faker->randomElement($grades),
            'stage_id' => \App\Models\Stage::factory(),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
