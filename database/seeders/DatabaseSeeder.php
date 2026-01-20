<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\UserARA;
use App\Models\PostARA;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Crea 5 usuarios, y a cada uno le crea 3 posts automáticamente
        UserARA::factory()
            ->count(5)
            ->has(PostARA::factory()->count(3), 'posts')
            ->create();
    }
}
