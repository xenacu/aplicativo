<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tabla de PERMISOS (ap_permissions)
        // Creamos esto primero porque es la base de tu requerimiento (Vistas)
        Schema::create('ap_permissions', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nombre visible (ej: Ver Panel)
            $table->string('slug')->unique(); // Identificador interno (ej: ver-panel)
            $table->timestamps();
        });

        // 2. Tabla de ROLES (ap_roles)
        Schema::create('ap_roles', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nombre visible (ej: Administrador)
            $table->string('slug')->unique(); // Identificador interno (ej: admin)
            $table->timestamps();
        });

        // 3. Tabla Pivote: ROLES tienen PERMISOS (ap_permission_role)
        Schema::create('ap_permission_role', function (Blueprint $table) {
            // Definimos claves foráneas explícitas apuntando a las tablas 'ap_'
            $table->foreignId('role_id')->constrained('ap_roles')->onDelete('cascade');
            $table->foreignId('permission_id')->constrained('ap_permissions')->onDelete('cascade');

            // Clave primaria compuesta
            $table->primary(['role_id', 'permission_id']);
        });

        // 4. Tabla Pivote: USUARIOS tienen ROLES (ap_role_user)
        Schema::create('ap_role_user', function (Blueprint $table) {
            // Conectamos 'ap_users' (del archivo anterior) con 'ap_roles'
            $table->foreignId('user_id')->constrained('ap_users')->onDelete('cascade');
            $table->foreignId('role_id')->constrained('ap_roles')->onDelete('cascade');

            $table->primary(['user_id', 'role_id']);
        });
    }

    public function down(): void
    {
        // Borramos en orden inverso para evitar errores de claves foráneas
        Schema::dropIfExists('ap_role_user');
        Schema::dropIfExists('ap_permission_role');
        Schema::dropIfExists('ap_roles');
        Schema::dropIfExists('ap_permissions');
    }
};
