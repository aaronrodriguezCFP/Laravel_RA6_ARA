<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BandaARA;

class BandaARASeeder extends Seeder
{
    public function run(): void
    {
        BandaARA::factory()->count(10)->create();
    }
}
