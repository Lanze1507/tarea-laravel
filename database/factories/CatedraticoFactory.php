<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CatedraticoFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nombres' => fake()->firstName(),
            'apellidos' => fake()->lastName(),
            'telefono' => fake()->phoneNumber(),
            'correo' => fake()->unique()->safeEmail(),
        ];
    }
}