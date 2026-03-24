<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\Permission;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Usamos un try-catch para evitar errores si las tablas aún no existen en Oracle
        try {

            // 1. LLAVE MAESTRA (Super Admin)
            // Esto asegura que si tienes el rol 'administrador', puedas ver TODO,
            // sin importar si el permiso específico está asignado o no.
            Gate::before(function ($user, $ability) {
                if ($user->hasRole('administrador')) {
                    return true;
                }
            });

            // 2. CARGAR PERMISOS INDIVIDUALES
            // Leemos todos los permisos de la base de datos
            $permissions = Permission::all();

            foreach ($permissions as $permission) {
                // Definimos la regla:
                // "¿Puede el usuario X hacer 'crear-usuario'?" -> Sí, si tiene el permiso asignado.
                Gate::define($permission->slug, function ($user) use ($permission) {
                    return $user->hasPermission($permission->slug);
                });
            }

        } catch (\Exception $e) {
            // Si la base de datos no conecta o la tabla no existe (ej: al migrar),
            // no hacemos nada para no romper la aplicación.
        }
    }
}
