@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">Registrar Nueva Orden</h2>
@endsection

@section('content')
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <form action="{{ route('incidents.store') }}" method="POST">
                    @csrf

                    <!-- Fila 1 -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-gray-700 font-bold mb-2">Fecha:</label>
                            <input type="date" name="incident_date" value="{{ date('Y-m-d') }}" class="shadow border rounded w-full py-2 px-3" required>
                        </div>
                        <div>
                            <label class="block text-gray-700 font-bold mb-2">Técnico:</label>
                            <input type="text" value="{{ Auth::user()->name }}" class="shadow border rounded w-full py-2 px-3 bg-gray-100" readonly>
                        </div>
                    </div>

                    <!-- Fila 2 -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-gray-700 font-bold mb-2">Dependencia / Oficina:</label>
                            <input type="text" name="dependency" class="shadow border rounded w-full py-2 px-3" required>
                        </div>
                        <div>
                            <label class="block text-gray-700 font-bold mb-2">Usuario Solicitante:</label>
                            <input type="text" name="reported_by" class="shadow border rounded w-full py-2 px-3" required>
                        </div>
                    </div>

                    <hr class="my-6">

                    <!-- Equipos -->
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Equipo:</label>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-2">
                            @php $equipos = ['CPU','MONITOR','PROYECTOR','SCANNER','TECLADO','MULTIFUNCIONAL','IMPRESORA','OTRO']; @endphp
                            @foreach($equipos as $eq)
                                <label class="inline-flex items-center">
                                    <input type="radio" name="equipment_type" value="{{ $eq }}" class="form-radio text-blue-600">
                                    <span class="ml-2">{{ $eq }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Códigos -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">COD. INVE:</label>
                            <input type="text" name="inventory_code" class="shadow border rounded w-full py-2 px-3">
                        </div>
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">SBN:</label>
                            <input type="text" name="sbn_code" class="shadow border rounded w-full py-2 px-3">
                        </div>
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">N/S:</label>
                            <input type="text" name="serial_number" class="shadow border rounded w-full py-2 px-3">
                        </div>
                    </div>

                    <!-- Detalles -->
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Actividad / Problema:</label>
                        <textarea name="activity" rows="3" class="shadow border rounded w-full py-2 px-3" required></textarea>
                    </div>

                    <div class="mb-6">
                        <label class="block text-gray-700 font-bold mb-2">Servicio Realizado:</label>
                        <textarea name="service_performed" rows="3" class="shadow border rounded w-full py-2 px-3"></textarea>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-6 rounded shadow">
                            Guardar Orden
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
@endsection
