<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TeacherFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'especialidad' => fake()->randomElement(['Barbería', 'Colorimetría', 'Uñas Acrílicas', 'Maquillaje', 'Peluquería']),
            'bio' => fake()->optional()->sentence(),
            'experiencia' => fake()->optional()->paragraph(),
            'activo' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'activo' => false,
        ]);
    }
}
