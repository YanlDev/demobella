<?php

namespace Database\Factories;

use App\Enums\PaymentMethod;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PaymentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'matricula_id' => Enrollment::factory(),
            'monto' => fake()->randomElement([100, 200, 300, 500]),
            'metodo' => fake()->randomElement(PaymentMethod::cases()),
            'fecha' => fake()->dateTimeBetween('-1 month', 'now'),
            'comprobante' => fake()->optional()->numerify('OP-########'),
            'registrado_por' => User::factory(),
        ];
    }
}
