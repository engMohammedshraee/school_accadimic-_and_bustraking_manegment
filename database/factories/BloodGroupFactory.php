<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class BloodGroupFactory extends Factory
{
    public function definition(): array
    {
        $bloodGroups = ['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'];

        return [
            'name' => $this->faker->randomElement($bloodGroups),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
