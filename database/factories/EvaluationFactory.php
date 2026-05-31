<?php

namespace Database\Factories;

use App\Models\Group;
use App\Models\Rubric;
use Illuminate\Database\Eloquent\Factories\Factory;

class EvaluationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'grupo_id' => Group::factory(),
            'rubrica_id' => Rubric::factory(),
            'rubrica_snapshot' => [
                'rubrica_id' => 1,
                'rubrica_nombre' => 'Test Rubric',
                'criterios' => [
                    ['id' => 1, 'nombre' => 'Técnica', 'puntaje_max' => 20, 'peso' => 1.0],
                ],
            ],
            'fecha' => $this->faker->dateTimeBetween('-1 month', 'now'),
            'observaciones' => $this->faker->optional()->sentence(),
        ];
    }

    public function forGroup(Group $group): static
    {
        return $this->state(fn (array $attributes) => [
            'grupo_id' => $group->id,
        ]);
    }

    public function withSnapshot(array $snapshot): static
    {
        return $this->state(fn (array $attributes) => [
            'rubrica_snapshot' => $snapshot,
        ]);
    }

    public function approved(): static
    {
        return $this->state(fn (array $attributes) => [
            'rubrica_id' => Rubric::factory()->approved()->withCriteria(3),
        ]);
    }
}
