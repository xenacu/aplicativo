<?php

namespace App\Http\Controllers;

use App\Models\Incident;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf; // Importar librería PDF
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use PhpOffice\PhpWord\TemplateProcessor;

class IncidentController extends Controller
{
    use AuthorizesRequests;

    // Listar Incidencias
    public function index()
    {
        // Traemos las incidencias ordenadas por las más recientes
        $incidents = Incident::with('technician')->latest()->get();
        return view('incidents.index', compact('incidents'));
    }

    // Formulario de Creación
    public function create()
    {
        return view('incidents.create');
    }

    // Guardar en Oracle
    public function store(Request $request)
    {
        $request->validate([
            'dependency' => 'required',
            'reported_by' => 'required',
            'equipment_type' => 'required', // CPU, MONITOR, etc.
            'activity' => 'required',
            'incident_date' => 'required|date',
        ]);

        Incident::create([
            'technician_id' => Auth::id(), // El usuario logueado es el técnico
            'dependency' => $request->dependency,
            'reported_by' => $request->reported_by,
            'incident_date' => $request->incident_date,
            'equipment_type' => $request->equipment_type,
            'inventory_code' => $request->inventory_code,
            'sbn_code' => $request->sbn_code,
            'serial_number' => $request->serial_number,
            'activity' => $request->activity,
            'service_performed' => $request->service_performed,
            'status' => 'Registrado'
        ]);

        return redirect()->route('incidents.index')->with('success', 'Orden de trabajo registrada correctamente.');
    }

    // ⭐ GENERAR PDF (Formato Oficial A5) ⭐
    public function downloadPdf($id)
    {
        $incident = Incident::with('technician')->findOrFail($id);

        $pdf = Pdf::loadView('incidents.pdf', compact('incident'));

        // Configuración CLAVE para que salga igual al Word: Tamaño A5 Vertical
        $pdf->setPaper('a5', 'portrait');

        return $pdf->stream('OT_' . str_pad($incident->id, 4, '0', STR_PAD_LEFT) . '.pdf');
    }
    // ⭐ NUEVO MÉTODO PARA GENERAR WORD ⭐
    public function downloadWord($id)
    {
        $incident = Incident::with('technician')->findOrFail($id);

        // 1. Cargar la plantilla
        $templatePath = storage_path('app/templates/plantilla_orden.docx');

        if (!file_exists($templatePath)) {
            // Si no existe, lanza error 404
            abort(404, 'La plantilla Word no se encuentra en storage/app/templates/');
        }

        // Creamos el procesador con la plantilla
        $templateProcessor = new TemplateProcessor($templatePath);

        // 2. Reemplazar Variables Simples
        // str_pad añade ceros a la izquierda (ej: 5 -> 0005)
        $templateProcessor->setValue('ID', str_pad($incident->id, 4, '0', STR_PAD_LEFT));
        $templateProcessor->setValue('TECNICO', strtoupper($incident->technician->name));
        // Formateamos la fecha a d/m/Y
        $templateProcessor->setValue('FECHA', \Carbon\Carbon::parse($incident->incident_date)->format('d/m/Y'));
        $templateProcessor->setValue('DEPENDENCIA', strtoupper($incident->dependency));
        $templateProcessor->setValue('USUARIO', strtoupper($incident->reported_by));

        // Detalles del equipo
        $templateProcessor->setValue('COD_INVE', $incident->inventory_code ?? '___________');
        $templateProcessor->setValue('SBN', $incident->sbn_code ?? '___________');
        $templateProcessor->setValue('NS', $incident->serial_number ?? '___________');

        // Textos largos (PHPWord maneja saltos de línea automáticamente)
        $templateProcessor->setValue('ACTIVIDAD', $incident->activity);
        $templateProcessor->setValue('SERVICIO', $incident->service_performed ?? '');

        // 3. Lógica para los Checkboxes (Equipos)
        // Definimos la lista exacta de equipos que tienes en el Word
        $equiposPosibles = ['CPU', 'MONITOR', 'PROYECTOR', 'SCANNER', 'TECLADO', 'MULTIFUNCIONAL', 'IMPRESORA'];

        foreach ($equiposPosibles as $eq) {
            // Si el equipo de la incidencia coincide, ponemos "X", si no, espacio en blanco
            $marca = ($incident->equipment_type == $eq) ? 'X' : ' ';
            $templateProcessor->setValue('X_' . $eq, $marca);
        }

        // Manejo especial para "OTRO"
        $esOtro = !in_array($incident->equipment_type, $equiposPosibles);
        $templateProcessor->setValue('X_OTRO', $esOtro ? 'X' : ' ');

        // 4. Guardar temporalmente y descargar
        $fileName = 'Orden_Trabajo_' . str_pad($incident->id, 4, '0', STR_PAD_LEFT) . '.docx';
        $tempPath = storage_path('app/public/' . $fileName);

        // Asegurarse de que el directorio temporal exista
        if (!file_exists(storage_path('app/public'))) {
            mkdir(storage_path('app/public'), 0755, true);
        }

        $templateProcessor->saveAs($tempPath);

        // Descarga el archivo y lo borra del servidor después de enviarlo
        return response()->download($tempPath)->deleteFileAfterSend(true);
    }
    public function preview($id)
    {
        // Buscamos la incidencia con los datos del técnico
        $incident = Incident::with('technician')->findOrFail($id);

        return view('incidents.preview', compact('incident'));
    }
}
