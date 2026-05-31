<?php

namespace Database\Factories;

use App\Enums\CertificateType;
use App\Models\Certificate;
use App\Models\Enrollment;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CertificateFactory extends Factory
{
    protected $model = Certificate::class;

    public function definition(): array
    {
        return [
            'matricula_id' => Enrollment::factory(),
            'codigo' => strtoupper(Str::random(10)),
            'fecha_emision' => fake()->date(),
            'fecha_vencimiento' => fake()->optional()->date(),
            'tipo' => fake()->randomElement(CertificateType::cases()),
            'notas' => fake()->optional()->sentence(),
            'pdf_ruta' => null,
        ];
    }

    public function forEnrollment(Enrollment $enrollment): static
    {
        return $this->state(fn (array $attributes) => [
            'matricula_id' => $enrollment->id,
        ]);
    }
}
