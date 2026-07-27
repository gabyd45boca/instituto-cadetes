<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Creamos el usuario por defecto de Laravel (opcional)
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // 2. Llamamos a tu seeder de Seguridad, Roles y Usuarios Policiales
        $this->call([
            RoleAndPermissionSeeder::class,
            CadetSeeder::class,
        ]);
    }
}