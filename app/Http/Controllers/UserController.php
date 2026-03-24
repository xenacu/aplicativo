<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use App\Models\Application; // <--- IMPORTANTE: Importar el modelo Application
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class UserController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        $this->authorize('ver-menu-usuarios');
        $users = User::with(['roles', 'applications'])->get(); // Cargamos roles y apps
        return view('users.index', compact('users'));
    }

    public function create()
    {
        $this->authorize('crear-usuario');
        $roles = Role::all();

        // ⭐ CAMBIO 1: Traer todas las aplicaciones activas para el formulario
        $apps = Application::where('is_active', true)->get();

        return view('users.create', compact('roles', 'apps'));
    }

    public function store(Request $request)
    {
        $this->authorize('crear-usuario');

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:ap_users',
            'password' => 'required|string|min:8',
            'apps' => 'array', // Validar que apps sea un array
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        if ($request->has('role_id')) {
            $user->roles()->sync([$request->role_id]);
        }

        // ⭐ CAMBIO 2: Guardar la relación de Aplicaciones
        if ($request->has('apps')) {
            $user->applications()->sync($request->apps);
        }

        return redirect()->route('users.index')->with('success', 'Usuario creado correctamente.');
    }

    public function edit($id)
    {
        $this->authorize('editar-usuario');

        // Cargamos el usuario con sus apps actuales para marcar los checkboxes
        $user = User::with('applications')->find($id);
        $roles = Role::all();

        // ⭐ CAMBIO 3: Traer apps para el formulario de edición
        $apps = Application::where('is_active', true)->get();

        return view('users.edit', compact('user', 'roles', 'apps'));
    }

    public function update(Request $request, $id)
    {
        $this->authorize('editar-usuario');

        $user = User::find($id);

        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:ap_users,email,'.$id,
            'apps' => 'array',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        if ($request->has('role_id')) {
            $user->roles()->sync([$request->role_id]);
        }

        // ⭐ CAMBIO 4: Actualizar aplicaciones (Sync maneja agregar/quitar)
        // Usamos ?? [] para que si desmarca todas, se borren las relaciones.
        $user->applications()->sync($request->apps ?? []);

        return redirect()->route('users.index')->with('success', 'Usuario actualizado correctamente.');
    }

    public function destroy($id)
    {
        $this->authorize('eliminar-usuario');
        User::find($id)->delete();
        return redirect()->route('users.index')->with('success', 'Usuario eliminado correctamente.');
    }
}
