<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Catedratico;

class CatedraticoSeeder extends Seeder
{
    public function run(): void
    {
        Catedratico::factory(250)->create();
    }
}