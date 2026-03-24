@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Gestión de Usuarios
    </h2>
@endsection

@section('content')
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Botón Crear -->
            @can('crear-usuario')
                <a href="{{ route('users.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded mb-4 inline-block shadow transition">
                    + Crear Nuevo Usuario
                </a>
            @endcan

            <!-- Tabla -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 overflow-x-auto">
                    <table class="min-w-full border-collapse border border-gray-200 text-sm">
                        <thead class="bg-gray-50 text-gray-700 uppercase">
                        <tr>
                            <th class="border border-gray-300 p-3 text-left">Nombre</th>
                            <th class="border border-gray-300 p-3 text-left">Email</th>
                            <th class="border border-gray-300 p-3 text-left">Rol</th>
                            <!-- ⭐ NUEVA COLUMNA ⭐ -->
                            <th class="border border-gray-300 p-3 text-left">Aplicaciones</th>
                            <th class="border border-gray-300 p-3 text-center">Acciones</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach ($users as $user)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="border border-gray-300 p-3 font-medium">{{ $user->name }}</td>
                                <td class="border border-gray-300 p-3 text-gray-600">{{ $user->email }}</td>

                                <!-- Columna Rol -->
                                <td class="border border-gray-300 p-3">
                                    @foreach($user->roles as $role)
                                        <span class="bg-green-100 text-green-800 text-xs font-semibold mr-1 px-2 py-0.5 rounded">
                                            {{ $role->name }}
                                        </span>
                                    @endforeach
                                </td>

                                <!-- ⭐ NUEVA COLUMNA: APLICACIONES ⭐ -->
                                <td class="border border-gray-300 p-3">
                                    @if($user->applications->isNotEmpty())
                                        <div class="flex flex-wrap gap-1">
                                            @foreach($user->applications as $app)
                                                <span class="bg-indigo-100 text-indigo-800 text-xs font-semibold px-2 py-0.5 rounded border border-indigo-200" title="{{ $app->description }}">
                                                    {{ $app->name }}
                                                </span>
                                            @endforeach
                                        </div>
                                    @else
                                        <span class="text-gray-400 text-xs italic">Ninguna</span>
                                    @endif
                                </td>

                                <!-- Columna Acciones -->
                                <td class="border border-gray-300 p-3 text-center">
                                    @can('editar-usuario')
                                        <a href="{{ route('users.edit', $user->id) }}" class="text-indigo-600 hover:text-indigo-900 mr-3 font-bold transition">Editar</a>
                                    @endcan

                                    @can('eliminar-usuario')
                                        <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="inline-block" onsubmit="return confirm('¿Estás seguro de borrar este usuario?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900 font-bold transition">Borrar</button>
                                        </form>
                                    @endcan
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
