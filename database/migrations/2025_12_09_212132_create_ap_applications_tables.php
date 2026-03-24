<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // 1. Tabla de APLICACIONES (Módulos)
        Schema::create('ap_applications', function (Blueprint $table) {
            $table->id();
            $table->string('name');        // Ej: "Control de Inventario"
            $table->string('slug')->unique(); // Ej: "inventario" (clave para rutas)
            $table->string('icon')->nullable(); // Ej: "fa-box"
            $table->string('description')->nullable();
            $table->string('url')->nullable(); // Ej: "/inventario"
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 2. Tabla Pivote: USUARIOS <-> APLICACIONES
        Schema::create('ap_application_user', function (Blueprint $table) {
            // Relacionamos con tu tabla ap_users
            $table->foreignId('user_id')->constrained('ap_users')->onDelete('cascade');
            $table->foreignId('application_id')->constrained('ap_applications')->onDelete('cascade');

            $table->primary(['user_id', 'application_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('ap_application_user');
        Schema::dropIfExists('ap_applications');
    }
};
