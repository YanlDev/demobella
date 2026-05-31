<?php

namespace Database\Factories;

use App\Enums\RubricCreatorRole;
use App\Models\Course;
use App\Models\RubricCriterion;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class RubricFactory extends Factory
{
    public function definition(): array
    {
        return [
            'curso_id' => Course::factory(),
            'nombre' => $this->faker->randomElement([
                'Evaluación práctica corte fade',
                'Examen teórico colorimetría',
                'Práctica de uñas acrílicas',
                'Evaluación final barbería',
                'Examen de corrección de color',
            ]),
            'descripcion' => $this->faker->optional()->paragraph(),
            'creado_por' => User::factory(),
            'creado_por_rol' => RubricCreatorRole::ADMIN,
            'aprobada' => true,
            'activa' => true,
        ];
    }

    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'aprobada' => false,
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'activa' => false,
        ]);
    }

    public function approved(): static
    {
        return $this->state(fn (array $attributes) => [
            'aprobada' => true,
        ]);
    }

    public function forCourse(?Course $course = null): static
    {
        return $this->state(fn (array $attributes) => [
            'curso_id' => $course?->id,
        ]);
    }

    public function withCriteria(int $count = 3): static
    {
        return $this->has(
            RubricCriterion::factory()->count($count)->sequence(fn ($i) => [
                'nombre' => 'Criterio '.($i + 1),
                'puntaje_max' => $this->faker->randomElement([10, 15, 20, 25]),
                'peso' => 1.00,
                'orden' => $i + 1,
            ]),
            'criteria'
        );
    }
}
