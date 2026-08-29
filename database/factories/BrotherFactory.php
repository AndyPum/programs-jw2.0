<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Brother>
 */
class BrotherFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => null,
            'congregation_id' => 1,
            'couple_id' => null,
            'name' => $this->faker->name(),
            'privilege' => $this->faker->numberBetween(0, 3),
            'genre' => $this->faker->numberBetween(0, 1),
            'age' => $this->faker->numberBetween(18, 90),
            'marital_status' => $this->faker->boolean(),
            'baptized' => $this->faker->boolean(80),
            'last_asignation' => $this->faker->optional()->date(),
        ];
    }
}