<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class RoleController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        // Solo permiso para VER la lista
        $this->authorize('ver-menu-roles');

        $roles = Role::all();
        return view('roles.index', compact('roles'));
    }

    public function create()
    {
        // Solo permiso para CREAR
        $this->authorize('crear-rol');

        $permissions = Permission::all();
        return view('roles.create', compact('permissions'));
    }

    public function store(Request $request)
    {
        $this->authorize('crear-rol');

        $request->validate([
            'name' => 'required|unique:ap_roles,name',
            'permissions' => 'array'
        ]);

        $role = Role::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
        ]);

        if ($request->has('permissions')) {
            $role->permissions()->sync($request->permissions);
        }

        return redirect()->route('roles.index')->with('success', 'Rol creado correctamente.');
    }

    public function edit($id)
    {
        // Solo permiso para EDITAR
        $this->authorize('editar-rol');

        $role = Role::with('permissions')->find($id);
        $permissions = Permission::all();
        return view('roles.edit', compact('role', 'permissions'));
    }

    public function update(Request $request, $id)
    {
        $this->authorize('editar-rol');

        $role = Role::find($id);

        // Validamos unique ignorando el ID actual
        $request->validate([
            'name' => 'required|unique:ap_roles,name,' . $id,
        ]);

        $role->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
        ]);

        $role->permissions()->sync($request->permissions ?? []);

        return redirect()->route('roles.index')->with('success', 'Rol actualizado correctamente.');
    }

    public function destroy($id)
    {
        // Solo permiso para ELIMINAR
        $this->authorize('eliminar-rol');

        $role = Role::find($id);

        // Evitar borrar el rol Administrador para no bloquear el sistema
        if ($role->slug === 'administrador') {
            return redirect()->route('roles.index')->with('error', 'No puedes eliminar el rol Administrador principal.');
        }

        $role->delete();
        return redirect()->route('roles.index')->with('success', 'Rol eliminado correctamente.');
    }
}
