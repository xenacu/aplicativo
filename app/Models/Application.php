<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    use HasFactory;

    protected $table = 'ap_applications'; // Tu tabla personalizada

    protected $fillable = ['name', 'slug', 'icon', 'description', 'url', 'is_active'];

    // Relación con Usuarios
    public function users() {
        return $this->belongsToMany(User::class, 'ap_application_user', 'application_id', 'user_id');
    }
}
