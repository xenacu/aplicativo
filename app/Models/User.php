<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Tabla personalizada
    protected $table = 'ap_users';

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // ⭐ CORRECCIÓN AQUÍ: Quitamos la línea de 'hashed' ⭐
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // Relación con Roles
    public function roles() {
        return $this->belongsToMany(Role::class, 'ap_role_user', 'user_id', 'role_id');
    }

    // ⭐ Función hasRole (Necesaria para la Llave Maestra)
    public function hasRole($roleSlug) {
        return $this->roles->contains('slug', $roleSlug);
    }

    // ⭐ Función hasPermission (Necesaria para los @can)
    public function hasPermission($permissionSlug) {
        foreach ($this->roles as $role) {
            if ($role->permissions->contains('slug', $permissionSlug)) {
                return true;
            }
        }
        return false;
    }
    // RELACIÓN CON APLICACIONES
    public function applications() {
        return $this->belongsToMany(Application::class, 'ap_application_user', 'user_id', 'application_id');
    }

    // VERIFICAR ACCESO A APP
    public function hasAccessToApp($appSlug) {
        // Si es administrador, tiene acceso a todo (Llave Maestra)
        if ($this->hasRole('administrador')) {
            return true;
        }
        return $this->applications->contains('slug', $appSlug);
    }
}
