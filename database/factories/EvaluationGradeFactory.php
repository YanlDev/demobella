<?php

namespace Database\Factories;

use App\Models\Evaluation;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

class EvaluationGradeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'evaluacion_id' => Evaluation::factory(),
            'estudiante_id' => Student::factory(),
            'criterio_snapshot_id' => $this->faker->numberBetween(1, 10),
            'nota' => $this->faker->randomFloat(2, 0, 20),
            'observacion' => $this->faker->optional()->sentence(),
        ];
    }

    public function forEvaluation(Evaluation $evaluation): static
    {
        return $this->state(fn (array $attributes) => [
            'evaluacion_id' => $evaluation->id,
        ]);
    }

    public function forStudent(Student $student): static
    {
        return $this->state(fn (array $attributes) => [
            'estudiante_id' => $student->id,
        ]);
    }
}
