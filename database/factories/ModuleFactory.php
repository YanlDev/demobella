<?php

namespace Database\Factories;

use App\Models\Course;
use Illuminate\Database\Eloquent\Factories\Factory;

class ModuleFactory extends Factory
{
    public function definition(): array
    {
        return [
            'curso_id' => Course::factory(),
            'nombre' => fake()->randomElement([
                'Corte Básico',
                'Fade Clásico',
                'Degradado Completo',
                'Color Base',
                'Decoloración',
                'Uñas Base',
                'French Manicure',
                'Maquillaje Día',
                'Maquillaje Noche',
            ]),
            'orden' => fake()->numberBetween(1, 10),
        ];
    }
}
