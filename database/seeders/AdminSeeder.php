<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

// 👇 ¡ESTAS SON LAS LÍNEAS QUE TE FALTAN! 👇
use App\Models\User;
use App\Models\Role;
use App\Models\Permission;
// 👆 SIN ESTO, EL SEEDER NO FUNCIONA 👆

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Crear el Rol "Administrador"
        $rolAdmin = Role::firstOrCreate(
            ['slug' => 'administrador'],
            ['name' => 'Administrador']
        );

        // 2. Asignarle TODOS los permisos existentes
        $todosLosPermisos = Permission::all();
        $rolAdmin->permissions()->sync($todosLosPermisos);

        // 3. Crear el Usuario "Admin"
        $usuarioAdmin = User::firstOrCreate(
            ['email' => 'admin@une.edu.pe'],
            [
                'name'     => 'Super Admin',
                'password' => Hash::make('admin123'),
            ]
        );

        // 4. Asignar el Rol al Usuario
        $usuarioAdmin->roles()->sync([$rolAdmin->id]);
    }
}
