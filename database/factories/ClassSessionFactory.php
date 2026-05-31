<?php

namespace Database\Factories;

use App\Models\Group;
use Illuminate\Database\Eloquent\Factories\Factory;

class ClassSessionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'grupo_id' => Group::factory(),
            'numero_sesion' => $this->faker->numberBetween(1, 20),
            'fecha' => $this->faker->dateTimeBetween('-1 month', '+2 months'),
            'tema' => $this->faker->randomElement([
                'Corte básico',
                'Técnica de degradado',
                'Coloración',
                'Acabados finales',
                'Diseño de barba',
                'Consulta de dudas',
                'Práctica general',
            ]),
            'observaciones' => $this->faker->optional()->sentence(),
        ];
    }
}
