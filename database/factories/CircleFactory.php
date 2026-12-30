<?php

namespace Database\Factories;

use App\Models\Circle;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Circle> */
class CircleFactory extends Factory
{
    public function definition(): array
    {
        return ['name' => 'حلقة '.fake()->unique()->numberBetween(1, 99999), 'teacher_id' => User::factory()];
    }
}
