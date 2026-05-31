<?php

namespace Database\Factories;

use App\Enums\CourseStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

class CourseFactory extends Factory
{
    public function definition(): array
    {
        $nombre = $this->faker->unique()->randomElement([
            'Barbería Profesional',
            'Colorimetría Avanzada',
            'Uñas Acrílicas y Gel',
            'Maquillaje Social',
            'Peluquería Integral',
            'Corte Masculino Moderno',
            'Diseño de Cejas',
            'Lifting de Pestañas',
        ]);

        return [
            'nombre' => $nombre,
            'slug' => '',
            'duracion_horas' => $this->faker->randomElement([20, 30, 40, 60, 80]),
            'precio_base' => $this->faker->randomElement([300, 500, 800, 1000, 1500]),
            'descripcion' => $this->faker->optional()->paragraph(),
            'nota_minima_aprobatoria' => 11.00,
            'visible_en_web' => false,
            'estado' => CourseStatus::ACTIVO,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'estado' => CourseStatus::INACTIVO,
        ]);
    }

    public function visible(): static
    {
        return $this->state(fn (array $attributes) => [
            'visible_en_web' => true,
        ]);
    }
}
