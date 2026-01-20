<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\UserARA;

class PostARAFactory extends Factory
{
    public function definition(): array
    {
        return [
            // user_id se llenará automáticamente con la relación en el seeder
            'title' => $this->faker->sentence(),
            'content' => $this->faker->paragraph(3),
            'excerpt' => $this->faker->sentence(),
            'views' => $this->faker->numberBetween(0, 1000),
            'category' => $this->faker->word(),
            'published_at' => $this->faker->dateTimeThisYear(),
            'is_published' => $this->faker->boolean(),
        ];
    }
}
