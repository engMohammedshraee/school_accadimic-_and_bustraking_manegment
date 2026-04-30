<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class BusFactory extends Factory
{
    public function definition(): array
    {
        return [
            'school_id' => 1,
            'driver_id' => function (array $attributes) {
                return \App\Models\User::factory()->create(['user_type' => 'driver'])->id;
            },
            'plate_number' => $this->faker->unique()->regexify('[A-Z]{2,3}-\d{3,4}'),
            'busAdmin_id'=>$this->faker->randomElement([1,2,3,4]),
            'bus_number'=>$this->faker->randomElement([1,2,3]),
            'capacity'=>20,
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
