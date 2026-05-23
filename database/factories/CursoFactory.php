<?php

namespace Database\Factories;

use App\Models\Catedratico;
use Illuminate\Database\Eloquent\Factories\Factory;

class CursoFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nombre' => fake()->randomElement([
                'Programacion',
                'Base de Datos',
                'Redes',
                'Matematica',
                'Fisica',
                'Quimica',
                'Estadistica',
                'Algoritmos',
                'Laravel',
                'Java'
            ]),

            'codigo' => fake()->unique()->bothify('CUR####'),

            'creditos' => fake()->numberBetween(1, 5),

            'catedratico_id' => Catedratico::inRandomOrder()->first()->id,
        ];
    }
}