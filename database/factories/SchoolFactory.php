<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

class SchoolFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->company() . ' School',
            'email' => $this->faker->unique()->safeEmail(),
            'password' => Hash::make('password123'),
            'phone' => $this->faker->phoneNumber(),
            'addres' => $this->faker->address(),
            'longitude' => $this->faker->longitude(),
            'latitude' => $this->faker->latitude(),
            'logo_image' => $this->faker->optional()->imageUrl(200, 200, 'school'),
            'status' => $this->faker->randomElement(['active', 'inactive', 'suspended']),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
