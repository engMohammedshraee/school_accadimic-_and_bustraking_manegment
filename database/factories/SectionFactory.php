<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class SectionFactory extends Factory
{
    public function definition(): array
    {
        $sections = ['A', 'B', 'C', 'D', 'E'];

        return [
            'name' => $this->faker->randomElement($sections),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
