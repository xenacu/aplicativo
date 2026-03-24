<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    // 1. Definimos la tabla explícitamente (para que encuentre 'ap_permissions' y no 'permissions')
    protected $table = 'ap_permissions';

    // 2. Permitimos la asignación masiva para estos campos (Soluciona el error de MassAssignment)
    protected $fillable = [
        'name',
        'slug'
    ];

    // Relación con Roles
    public function roles() {
        // Especificamos la tabla pivote correcta
        return $this->belongsToMany(Role::class, 'ap_permission_role', 'permission_id', 'role_id');
    }
}
