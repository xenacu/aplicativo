<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Permission;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Lista de permisos iniciales para tu sistema
        $permisos = [
            ['name' => 'Ver Menú Usuarios', 'slug' => 'ver-menu-usuarios'],
            ['name' => 'Ver Menú Roles',    'slug' => 'ver-menu-roles'],
            ['name' => 'Crear Usuario',     'slug' => 'crear-usuario'],
            ['name' => 'Editar Usuario',    'slug' => 'editar-usuario'],
            ['name' => 'Eliminar Usuario',  'slug' => 'eliminar-usuario'],
            ['name' => 'Crear Roles',     'slug' => 'crear-rol'],
            ['name' => 'Editar Roles',    'slug' => 'editar-rol'],
            ['name' => 'Eliminar Roles',  'slug' => 'eliminar-rol'],
        ];

        foreach ($permisos as $p) {
            // Usamos firstOrCreate para evitar duplicados si corres el seeder dos veces
            Permission::firstOrCreate(
                ['slug' => $p['slug']], // Busca por slug
                ['name' => $p['name']]  // Si no existe, crea con este nombre
            );
        }
    }
}
