<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class BandaARAFactory extends Factory
{
    public function definition(): array
    {
        // Generamos datos realistas de metal
        return [
            'nombre' => $this->faker->unique()->words(2, true) . ' Band',
            'genero' => $this->faker->randomElement(['Nu Metal', 'Thrash Metal', 'Deathcore', 'Heavy Metal', 'Groove Metal']),
            'anio_formacion' => $this->faker->numberBetween(1980, 2024),
            'descripcion' => $this->faker->sentence(10),
        ];
    }
}
