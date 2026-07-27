<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Resetear caché de permisos de Spatie
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // 1. CREAR O ACTUALIZAR PERMISOS
        $permissions = [
            'ver cadetes',
            'crear cadetes',
            'editar cadetes',
            'eliminar cadetes',
            'eliminar domicilio',
            'eliminar registro medico',
            'eliminar sancion',
            'eliminar evaluacion pista',
            'eliminar instruccion policial',
            'registrar tiro',
            'registrar obstaculos',
            'registrar sanciones',
            'ver historial medico',
            'registrar novedad medica',
        ];

        foreach ($permissions as $permissionName) {
            Permission::firstOrCreate(['name' => $permissionName]);
        }

        // 2. CREAR O ACTUALIZAR ROLES Y ASIGNAR PERMISOS
        $superAdmin = Role::firstOrCreate(['name' => 'SuperAdmin']);
        $superAdmin->syncPermissions(Permission::all());

        $instructor = Role::firstOrCreate(['name' => 'Oficial Instructor']);
        $instructor->syncPermissions(['ver cadetes', 'registrar tiro', 'registrar obstaculos', 'registrar sanciones']);

        $medico = Role::firstOrCreate(['name' => 'Servicio Medico']);
        $medico->syncPermissions(['ver cadetes', 'ver historial medico', 'registrar novedad medica']);

        // 3. CREAR USUARIOS DE PRUEBA DE LA INSTITUCIÓN
        $adminUser = User::firstOrCreate(
            ['email' => 'admin@instituto.edu.ar'],
            [
                'name' => 'Administrador General',
                'password' => Hash::make('Cadetes2026_Secure'), // Cambiar en producción
            ]
        );
        $adminUser->assignRole($superAdmin);

        $docUser = User::firstOrCreate(
            ['email' => 'medico@instituto.edu.ar'],
            [
                'name' => 'Dr. Juan Pérez',
                'password' => Hash::make('Medicina_2026'),
            ]
        );
        $docUser->assignRole($medico);
    }
}