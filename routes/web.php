<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CadetController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MedicalRecordController;
use App\Http\Controllers\DisciplinarySanctionController;
use App\Http\Controllers\ObstacleEvaluationController;
use App\Http\Controllers\TacticalInstructionController;
use App\Http\Controllers\CadetAddressController;
use App\Http\Controllers\RolePermissionController;

// 1. Redirigir la raíz directamente al dashboard
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// 2. Rutas protegidas (Requieren inicio de sesión)
Route::middleware(['auth', 'verified'])->group(function () {

    // Ruta principal / Dashboard
    Route::get('/dashboard', [CadetController::class, 'index'])->name('dashboard');

    // CRUD de Cadetes
    Route::resource('cadets', CadetController::class);

    // Roles y permisos
    Route::get('/roles-permisos', [RolePermissionController::class, 'index'])->name('roles-permissions');
    Route::post('/roles-permisos/roles', [RolePermissionController::class, 'storeRole'])->name('roles-permissions.roles.store');
    Route::post('/roles-permisos/permissions', [RolePermissionController::class, 'storePermission'])->name('roles-permissions.permissions.store');
    Route::post('/roles-permisos/usuarios', [RolePermissionController::class, 'storeUser'])->name('roles-permissions.users.store');
    Route::get('/roles-permisos/usuarios/{user}/editar', [RolePermissionController::class, 'editUser'])->name('roles-permissions.users.edit');
    Route::put('/roles-permisos/usuarios/{user}', [RolePermissionController::class, 'updateUser'])->name('roles-permissions.users.update');
    Route::delete('/roles-permisos/usuarios/{user}', [RolePermissionController::class, 'destroyUser'])->name('roles-permissions.users.destroy');
    Route::post('/roles-permisos/usuarios/{user}/roles', [RolePermissionController::class, 'syncUserRoles'])->name('roles-permissions.users.roles.sync');
    Route::post('/roles-permisos/roles/{role}/permissions', [RolePermissionController::class, 'syncPermissions'])->name('roles-permissions.roles.permissions.sync');
    Route::delete('/roles-permisos/roles/{role}', [RolePermissionController::class, 'destroyRole'])->name('roles-permissions.roles.destroy');
    Route::delete('/roles-permisos/permissions/{permission}', [RolePermissionController::class, 'destroyPermission'])->name('roles-permissions.permissions.destroy');

    // Reportes
    Route::get('/reportes', function () {
        abort_unless(auth()->check() && auth()->user()->hasRole('SuperAdmin'), 403);
        return view('reports');
    })->name('reports');

    // Auditorías
    Route::get('/auditorias', function () {
        abort_unless(auth()->check() && auth()->user()->hasRole('SuperAdmin'), 403);
        return view('audits');
    })->name('audits');

    // Rutas de Perfil (Requeridas por la barra de navegación de Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::post('/medical-records', [MedicalRecordController::class, 'store'])->name('medical-records.store');
    Route::delete('/medical-records/{id}', [MedicalRecordController::class, 'destroy'])->name('medical-records.destroy');

    Route::post('/disciplinary-sanctions', [DisciplinarySanctionController::class, 'store'])->name('disciplinary-sanctions.store');
    Route::delete('/disciplinary-sanctions/{id}', [DisciplinarySanctionController::class, 'destroy'])->name('disciplinary-sanctions.destroy');

    Route::post('/obstacle-evaluations', [ObstacleEvaluationController::class, 'store'])->name('obstacle-evaluations.store');
    Route::delete('/obstacle-evaluations/{id}', [ObstacleEvaluationController::class, 'destroy'])->name('obstacle-evaluations.destroy');

    Route::post('/tactical-instructions', [TacticalInstructionController::class, 'store'])->name('tactical-instructions.store');
    Route::delete('/tactical-instructions/{id}', [TacticalInstructionController::class, 'destroy'])->name('tactical-instructions.destroy');

    Route::post('/cadet-address', [CadetAddressController::class, 'storeOrUpdate'])->name('cadet-address.store');

    Route::delete('/cadet-address/{id}', [CadetAddressController::class, 'destroy'])->name('cadet-address.destroy');
});

// 3. Rutas de autenticación (Login, Logout, Registro)
require __DIR__ . '/auth.php';
