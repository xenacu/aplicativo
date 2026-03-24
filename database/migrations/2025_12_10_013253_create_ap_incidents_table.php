<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ap_incidents', function (Blueprint $table) {
            $table->id();

            // Relación con el técnico que registra (usuario logueado)
            $table->foreignId('technician_id')->constrained('ap_users');

            // Datos del solicitante y lugar
            $table->string('dependency');    // Dependencia / Oficina
            $table->string('reported_by');   // Usuario solicitante
            $table->date('incident_date');   // Fecha del reporte

            // Datos del Equipo (Radio Buttons / Checkbox)
            $table->string('equipment_type'); // CPU, MONITOR, PROYECTOR, etc.

            // Códigos de identificación (Opcionales)
            $table->string('inventory_code')->nullable(); // COD. INVE
            $table->string('sbn_code')->nullable();       // SBN
            $table->string('serial_number')->nullable();  // N/S

            // El problema y la solución
            $table->text('activity');                // ACTIVIDAD (Falla reportada)
            $table->text('service_performed')->nullable(); // SERVICIO REALIZADO

            $table->string('status')->default('Pendiente');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ap_incidents');
    }
};
