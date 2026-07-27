<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Cadet;

class CadetSeeder extends Seeder
{
    public function run(): void
    {
        Cadet::factory()->count(30)->create();
    }
}