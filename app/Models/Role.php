<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;

    // 1. Apuntamos explícitamente a tu tabla personalizada
    protected $table = 'ap_roles';

    protected $fillable = ['name', 'slug'];

    // Relación: Un Rol tiene muchos Permisos
    public function permissions() {
        // Especificamos la tabla pivote 'ap_permission_role'
        return $this->belongsToMany(Permission::class, 'ap_permission_role', 'role_id', 'permission_id');
    }

    // Relación: Un Rol pertenece a muchos Usuarios
    public function users() {
        // Especificamos la tabla pivote 'ap_role_user'
        return $this->belongsToMany(User::class, 'ap_role_user', 'role_id', 'user_id');
    }
}
