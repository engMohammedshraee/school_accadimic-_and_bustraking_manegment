<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

class UserFactory extends Factory
{
    public function definition(): array
    {
        $userTypes = ['admin', 'teacher', 'student', 'driver', 'guardian', 'school_guard'];

        return [
            'name' => $this->faker->unique()->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'password' => Hash::make('password123'),
            'username' => $this->faker->unique()->userName(),
            'user_type' => $this->faker->randomElement($userTypes),
            'birthdate' => $this->faker->date(),
            'gender' => $this->faker->randomElement(['male', 'female']),
            'photo' => $this->faker->optional()->imageUrl(100, 100, 'people'),
            'phone' => $this->faker->phoneNumber(),
            'blood_id' => \App\Models\BloodGroup::inRandomOrder()->first()->id ?? null,
            'state' => null, // ستحتاج لربطها بجدول المناطق
            'city' => null, // ستحتاج لربطها بجدول المدن
            'country' => null, // ستحتاج لربطها بجدول الدول
            'address' => $this->faker->address(),
            'email_verified_at' => $this->faker->optional()->dateTime(),
            'remember_token' => \Illuminate\Support\Str::random(10),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
