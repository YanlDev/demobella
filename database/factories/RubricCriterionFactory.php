<?php

namespace Database\Factories;

use App\Models\Rubric;
use Illuminate\Database\Eloquent\Factories\Factory;

class RubricCriterionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'rubrica_id' => Rubric::factory(),
            'nombre' => $this->faker->randomElement([
                'Técnica',
                'Presentación',
                'Limpieza',
                'Precisión',
                'Tiempo',
                'Creatividad',
            ]),
            'puntaje_max' => $this->faker->randomElement([10, 15, 20, 25]),
            'peso' => 1.00,
            'orden' => $this->faker->numberBetween(1, 10),
        ];
    }
}
