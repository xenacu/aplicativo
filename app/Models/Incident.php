<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Incident extends Model
{
    use HasFactory;

    // Apuntamos a la tabla correcta
    protected $table = 'ap_incidents';

    protected $fillable = [
        'technician_id',
        'dependency',
        'reported_by',
        'incident_date',
        'equipment_type',
        'inventory_code',
        'sbn_code',
        'serial_number',
        'activity',
        'service_performed',
        'status'
    ];

    // Relación: Una incidencia pertenece a un Técnico (User)
    public function technician()
    {
        return $this->belongsTo(User::class, 'technician_id');
    }
}
