<?php

namespace Database\Factories;

use App\Models\Circle;
use App\Models\Level;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Student> */
class StudentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'registration_number' => (string) fake()->unique()->numberBetween(20261000, 20269999),
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'gender' => fake()->randomElement(['m', 'f']),
            'birth_date' => fake()->dateTimeBetween('-17 years', '-6 years'),
            'circle_id' => Circle::factory(),
            'level_id' => fn () => Level::firstOrCreate(['name' => 'المستوى 1'])->id,
            'hizb' => 5,
            'password' => 'password',
        ];
    }
}
