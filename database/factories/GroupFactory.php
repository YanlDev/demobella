<?php

namespace Database\Factories;

use App\Enums\GroupStatus;
use App\Models\Course;
use App\Models\Teacher;
use Illuminate\Database\Eloquent\Factories\Factory;

class GroupFactory extends Factory
{
    public function definition(): array
    {
        $year = date('Y');
        $mes = fake()->randomElement(['MAR', 'ABR', 'MAY', 'JUN', 'JUL', 'AGO']);
        $turno = fake()->randomElement(['MAN', 'TAR', 'NOCHE']);

        return [
            'curso_id' => Course::factory(),
            'docente_id' => Teacher::factory(),
            'codigo' => strtoupper(fake()->unique()->lexify("????-{$year}-{$mes}-{$turno}")),
            'aula' => fake()->randomElement(['Aula 1', 'Aula 2', 'Aula 3', 'Laboratorio']),
            'cupos' => fake()->randomElement([10, 15, 20, 25]),
            'horario' => fake()->randomElement([
                'Lun-Mié 09:00-12:00',
                'Lun-Mié 15:00-18:00',
                'Lun-Mié 18:00-21:00',
                'Sáb 09:00-14:00',
            ]),
            'fecha_inicio' => fake()->dateTimeBetween('-1 month', '+1 month'),
            'fecha_fin' => fake()->dateTimeBetween('+2 months', '+4 months'),
            'sesiones_previstas' => fake()->randomElement([8, 10, 12, 16]),
            'estado' => GroupStatus::INSCRIPCION,
            'observaciones' => fake()->optional()->sentence(),
        ];
    }

    public function enCurso(): static
    {
        return $this->state(fn (array $attributes) => [
            'estado' => GroupStatus::EN_CURSO,
        ]);
    }

    public function finalizado(): static
    {
        return $this->state(fn (array $attributes) => [
            'estado' => GroupStatus::FINALIZADO,
        ]);
    }
}
