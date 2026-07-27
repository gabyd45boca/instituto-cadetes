<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('verified');
        $this->middleware(function ($request, $next) {
            abort_unless($request->user() && $request->user()->hasRole('SuperAdmin'), 403);
            return $next($request);
        });
    }

    public function index(Request $request)
    {
        $roles = Role::with('permissions')->orderBy('name')->get();
        $permissions = Permission::orderBy('name')->get();
        $users = User::with('roles')->orderBy('name')->get();

        return view('roles-permissions', compact('roles', 'permissions', 'users'));
    }

    public function storeRole(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:roles,name',
        ]);

        Role::create(['name' => $request->name]);

        return back()->with('success', 'Rol creado con éxito.');
    }

    public function storePermission(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:permissions,name',
        ]);

        Permission::create(['name' => $request->name]);

        return back()->with('success', 'Permiso creado con éxito.');
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'roles' => 'nullable|array',
            'roles.*' => 'exists:roles,id',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        if ($request->filled('roles')) {
            $selectedRoles = Role::whereIn('id', $request->roles)->get();
            $user->syncRoles($selectedRoles);
        }

        return back()->with('success', 'Usuario creado con éxito.');
    }

    public function editUser(User $user)
    {
        $roles = Role::orderBy('name')->get();

        return view('roles-permissions-user-edit', compact('user', 'roles'));
    }

    public function updateUser(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8|confirmed',
            'roles' => 'nullable|array',
            'roles.*' => 'exists:roles,id',
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        if ($request->filled('password')) {
            $user->update(['password' => Hash::make($request->password)]);
        }

        $selectedRoles = Role::whereIn('id', $request->input('roles', []))->get();
        $user->syncRoles($selectedRoles);

        return redirect()->route('roles-permissions')->with('success', "Usuario {$user->name} actualizado con éxito.");
    }

    public function destroyUser(User $user)
    {
        if (auth()->id() === $user->id) {
            return back()->with('error', 'No puedes eliminar tu propio usuario desde esta sección.');
        }

        $user->delete();

        return back()->with('success', 'Usuario eliminado exitosamente.');
    }

    public function syncUserRoles(Request $request, User $user)
    {
        $request->validate([
            'roles' => 'nullable|array',
            'roles.*' => 'string|max:255',
        ]);

        $roles = collect($request->input('roles', []));
        $roleIds = $roles->filter(fn ($value) => ctype_digit(strval($value)))->unique()->values()->all();
        $roleNames = $roles->filter(fn ($value) => !ctype_digit(strval($value)))->unique()->values()->all();

        $selectedRoles = Role::whereIn('id', $roleIds)
            ->orWhereIn('name', $roleNames)
            ->get();

        if ($roles->count() > 0 && $selectedRoles->count() === 0) {
            return back()->withErrors(['roles' => 'Uno o más roles no existen.'])->withInput();
        }

        $user->syncRoles($selectedRoles);

        return back()->with('success', "Roles actualizados para {$user->name}.");
    }

    public function syncPermissions(Request $request, Role $role)
    {
        $request->validate([
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $selectedPermissions = Permission::whereIn('id', $request->input('permissions', []))->get();
        $role->syncPermissions($selectedPermissions);

        return back()->with('success', "Permisos actualizados para el rol {$role->name}.");
    }

    public function destroyRole(Role $role)
    {
        $role->delete();

        return back()->with('success', 'Rol eliminado.');
    }

    public function destroyPermission(Permission $permission)
    {
        $permission->delete();

        return back()->with('success', 'Permiso eliminado.');
    }
}
