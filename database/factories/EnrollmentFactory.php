<?php

namespace Database\Factories;

use App\Enums\EnrollmentStatus;
use App\Models\Group;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

class EnrollmentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'estudiante_id' => Student::factory(),
            'grupo_id' => Group::factory(),
            'precio_acordado' => fake()->randomElement([300, 500, 800, 1000]),
            'estado' => EnrollmentStatus::ACTIVO,
            'fecha_inscripcion' => fake()->dateTimeBetween('-1 month', 'now'),
        ];
    }

    public function retired(): static
    {
        return $this->state(fn (array $attributes) => [
            'estado' => EnrollmentStatus::RETIRADO,
        ]);
    }

    public function graduated(): static
    {
        return $this->state(fn (array $attributes) => [
            'estado' => EnrollmentStatus::GRADUADO,
        ]);
    }
}
