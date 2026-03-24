@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Vista Previa de la Orden
    </h2>
@endsection

@section('content')
    <div class="py-12 bg-gray-100">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <!-- Barra de Herramientas -->
            <div class="flex justify-between items-center mb-6">
                <a href="{{ route('incidents.index') }}" class="text-gray-600 hover:text-gray-900 font-bold">
                    &larr; Volver a la lista
                </a>
                <div class="flex space-x-3">
                    <!-- Botón para Editar si algo está mal -->
                    <a href="{{ route('incidents.edit', $incident->id) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded shadow">
                        Editar Datos
                    </a>
                    <!-- Botón para Descargar el Word Final -->
                    <a href="{{ route('incidents.word', $incident->id) }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded shadow flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                        Descargar Word
                    </a>
                </div>
            </div>

            <!-- SIMULACIÓN DE LA HOJA DE PAPEL (A5 Aprox en pantalla) -->
            <div class="bg-white shadow-2xl p-8 mx-auto border border-gray-300" style="width: 210mm; min-height: 297mm; font-family: 'Times New Roman', serif;">

                <!-- Encabezado -->
                <div class="text-center mb-6">
                    <h3 class="font-bold text-lg">UNIVERSIDAD NACIONAL DE EDUCACIÓN</h3>
                    <h4 class="text-md">Enrique Guzmán y Valle</h4>
                    <p class="italic text-sm">“Alma Máter del Magisterio Nacional”</p>
                    <br>
                    <h3 class="font-bold text-md">OFICINA DE TECNOLOGÍAS DE LA INFORMACIÓN</h3>
                    <h4 class="text-sm">Unidad de Soporte Técnico y Redes</h4>
                    <h2 class="font-bold text-xl mt-4 underline">ORDEN DE TRABAJO N° {{ str_pad($incident->id, 4, '0', STR_PAD_LEFT) }}–2025-USTyR-OTI</h2>
                </div>

                <!-- Datos Generales -->
                <div class="border border-black p-2 mb-4 text-sm">
                    <table class="w-full">
                        <tr>
                            <td class="font-bold w-24">TÉCNICO:</td>
                            <td>{{ strtoupper($incident->technician->name) }}</td>
                            <td class="font-bold w-24">FECHA:</td>
                            <td>{{ \Carbon\Carbon::parse($incident->incident_date)->format('d/m/Y') }}</td>
                        </tr>
                        <tr>
                            <td class="font-bold">OFICINA:</td>
                            <td>{{ strtoupper($incident->dependency) }}</td>
                            <td class="font-bold">USUARIO:</td>
                            <td>{{ strtoupper($incident->reported_by) }}</td>
                        </tr>
                    </table>
                </div>

                <!-- Equipos -->
                <div class="border border-black p-2 mb-4 text-sm">
                    <p class="font-bold mb-2">EQUIPO:</p>
                    <div class="grid grid-cols-4 gap-2 mb-4">
                        @php $equipos = ['CPU','MONITOR','PROYECTOR','SCANNER','TECLADO','MULTIFUNCIONAL','IMPRESORA','OTRO']; @endphp
                        @foreach($equipos as $eq)
                            <div class="flex items-center">
                                <span class="mr-1">{{ $eq }}</span>
                                <div class="border border-black w-4 h-4 flex items-center justify-center text-xs font-bold">
                                    {{ $incident->equipment_type == $eq ? 'X' : '' }}
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="flex justify-between border-t border-black border-dashed pt-2">
                        <div><span class="font-bold">COD. INVE:</span> {{ $incident->inventory_code ?? '___________' }}</div>
                        <div><span class="font-bold">SBN:</span> {{ $incident->sbn_code ?? '___________' }}</div>
                        <div><span class="font-bold">N/S:</span> {{ $incident->serial_number ?? '___________' }}</div>
                    </div>
                </div>

                <!-- Actividad -->
                <div class="border border-black p-2 mb-8 text-sm">
                    <div class="mb-4">
                        <span class="font-bold">ACTIVIDAD:</span>
                        <p class="mt-1 pl-2">{{ $incident->activity }}</p>
                    </div>

                    <div>
                        <span class="font-bold">SERVICIO REALIZADO:</span>
                        <div class="border border-gray-300 border-dashed h-24 mt-1 p-2">
                            {{ $incident->service_performed }}
                        </div>
                    </div>
                </div>

                <!-- Firmas -->
                <div class="mt-16 text-sm">
                    <p class="font-bold mb-12">CONFORMIDAD DE SERVICIO:</p>

                    <div class="flex justify-between px-10 text-center">
                        <div class="w-1/3 border-t border-black pt-2">
                            FIRMA DEL TÉCNICO
                        </div>
                        <div class="w-1/3 border-t border-black pt-2">
                            FIRMA DE LA DEPENDENCIA
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
@endsection

<!-- Columna Acciones en index.blade.php -->
<td class="border p-3 text-center">

    <!-- Botón Vista Previa (Ojo) -->
    <a href="{{ route('incidents.preview', $incident->id) }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-1 px-3 rounded text-sm shadow inline-flex items-center mr-2" title="Ver documento">
        <!-- Ícono de Ojo (si usas FontAwesome) -->
        <i class="fa-solid fa-eye mr-1"></i> Ver
    </a>

    <!-- Botón Editar (Opcional) -->
    <a href="{{ route('incidents.edit', $incident->id) }}" class="text-gray-500 hover:text-gray-700">
        <i class="fa-solid fa-pen"></i>
    </a>

</td>
