<?php

namespace Database\Factories;

use App\Enums\AttendanceStatus;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TeacherAttendanceFactory extends Factory
{
    public function definition(): array
    {
        $estado = fake()->randomElement(AttendanceStatus::cases());

        return [
            'docente_id' => Teacher::factory(),
            'sesion_id' => null,
            'fecha' => fake()->dateTimeBetween('-1 month', 'now'),
            'estado' => $estado,
            'hora_entrada' => $estado !== AttendanceStatus::FALTA ? fake()->time('H:i') : null,
            'hora_salida' => $estado !== AttendanceStatus::FALTA ? fake()->time('H:i') : null,
            'registrado_por' => User::factory(),
        ];
    }

    public function presente(): static
    {
        return $this->state(fn (array $attributes) => [
            'estado' => AttendanceStatus::PRESENTE,
            'hora_entrada' => '09:00',
            'hora_salida' => '12:00',
        ]);
    }

    public function tardanza(): static
    {
        return $this->state(fn (array $attributes) => [
            'estado' => AttendanceStatus::TARDANZA,
            'hora_entrada' => '09:30',
            'hora_salida' => '12:00',
        ]);
    }

    public function falta(): static
    {
        return $this->state(fn (array $attributes) => [
            'estado' => AttendanceStatus::FALTA,
            'hora_entrada' => null,
            'hora_salida' => null,
        ]);
    }
}
