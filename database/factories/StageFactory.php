<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class StageFactory extends Factory
{
    public function definition(): array
    {
        $stages = ['ابتدائي', 'اساسي', 'ثانوي'];

        return [
            'name' => $this->faker->randomElement($stages),
            'code' => $this->faker->optional()->lexify('STG???'),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
