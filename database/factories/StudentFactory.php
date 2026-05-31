<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class StudentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'dni' => fake()->unique()->numerify('########'),
            'nombres' => fake()->firstName(),
            'apellidos' => fake()->lastName(),
            'celular' => fake()->numerify('9########'),
            'direccion' => fake()->optional()->address(),
            'fecha_nacimiento' => fake()->optional()->date(),
            'foto' => null,
            'apoderado_nombre' => fake()->optional()->name(),
            'apoderado_celular' => fake()->optional()->numerify('9########'),
            'observaciones' => fake()->optional()->sentence(),
        ];
    }
}
