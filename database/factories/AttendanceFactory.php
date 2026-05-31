<?php

namespace Database\Factories;

use App\Enums\AttendanceStatus;
use App\Models\ClassSession;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

class AttendanceFactory extends Factory
{
    public function definition(): array
    {
        $estado = $this->faker->randomElement(AttendanceStatus::cases());

        return [
            'sesion_id' => ClassSession::factory(),
            'estudiante_id' => Student::factory(),
            'estado' => $estado,
        ];
    }

    public function presente(): static
    {
        return $this->state(fn (array $attributes) => [
            'estado' => AttendanceStatus::PRESENTE,
        ]);
    }

    public function tardanza(): static
    {
        return $this->state(fn (array $attributes) => [
            'estado' => AttendanceStatus::TARDANZA,
        ]);
    }

    public function falta(): static
    {
        return $this->state(fn (array $attributes) => [
            'estado' => AttendanceStatus::FALTA,
        ]);
    }
}
