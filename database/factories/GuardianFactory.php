<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class GuardianFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => function (array $attributes) {
                return \App\Models\User::factory()->create(['user_type' => 'guardian'])->id;
            },
            'school_id' => \App\Models\School::factory(),
            'home_location_id' => null, // ستحتاج لربطها بجدول home_locations
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
