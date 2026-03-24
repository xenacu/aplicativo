@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">Órdenes de Trabajo</h2>
@endsection

@section('content')
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <a href="{{ route('incidents.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded mb-4 inline-block shadow">
                + Nueva Orden
            </a>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 overflow-x-auto">
                    <table class="min-w-full border-collapse border border-gray-200">
                        <thead class="bg-gray-50">
                        <tr>
                            <th class="border p-3 text-left">N° Orden</th>
                            <th class="border p-3 text-left">Fecha</th>
                            <th class="border p-3 text-left">Dependencia</th>
                            <th class="border p-3 text-left">Usuario</th>
                            <th class="border p-3 text-left">Equipo</th>
                            <th class="border p-3 text-center">Acciones</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach ($incidents as $incident)
                            <tr class="hover:bg-gray-50">
                                <td class="border p-3 font-bold text-blue-600">
                                    #{{ str_pad($incident->id, 4, '0', STR_PAD_LEFT) }}
                                </td>
                                <td class="border p-3">{{ \Carbon\Carbon::parse($incident->incident_date)->format('d/m/Y') }}</td>
                                <td class="border p-3">{{ $incident->dependency }}</td>
                                <td class="border p-3">{{ $incident->reported_by }}</td>
                                <td class="border p-3">
                                <span class="bg-gray-100 text-gray-800 text-xs font-semibold px-2 py-1 rounded">
                                    {{ $incident->equipment_type }}
                                </span>
                                </td>
                                <td class="border p-3 text-center">
                                    <!-- Botón Word -->
                                    <a href="{{ route('incidents.word', $incident->id) }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-1 px-3 rounded text-sm shadow inline-flex items-center">
                                        <!-- Icono opcional si usas FontAwesome -->
                                        <i class="fa-solid fa-file-word mr-1"></i>
                                        Word
                                    </a>
                                </td>
                                <td class="border p-3 text-center">

                                    <!-- Botón Vista Previa (Ojo) -->
                                    <a href="{{ route('incidents.preview', $incident->id) }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-1 px-3 rounded text-sm shadow inline-flex items-center mr-2" title="Ver documento">
                                        <!-- Ícono de Ojo -->
                                        <i class="fa-solid fa-eye mr-1"></i> Ver
                                    </a>

                                    <!-- Botón Editar (Opcional) -->
                                    <a href="{{ route('incidents.edit', $incident->id) }}" class="text-gray-500 hover:text-gray-700">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>

                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
