<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Application;

class ApplicationSeeder extends Seeder
{
    public function run()
    {
        $apps = [
            [
                'name' => 'Gestión de Inventario',
                'slug' => 'inventario',
                'icon' => 'fa-box-open',
                'description' => 'Control de stock y almacenes',
                'url' => '/inventario'
            ],
            [
                'name' => 'Recursos Humanos',
                'slug' => 'rrhh',
                'icon' => 'fa-users',
                'description' => 'Gestión de personal',
                'url' => '/rrhh'
            ],
            // Agrega más aquí...
        ];

        foreach ($apps as $app) {
            Application::firstOrCreate(['slug' => $app['slug']], $app);
        }
    }
}
