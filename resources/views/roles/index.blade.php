@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">Gestión de Roles</h2>
@endsection

@section('content')
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Botón Crear (Protegido) -->
            @can('crear-rol')
                <a href="{{ route('roles.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded mb-4 inline-block shadow">
                    + Crear Nuevo Rol
                </a>
            @endcan

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 overflow-x-auto">
                    <table class="min-w-full border-collapse border border-gray-200">
                        <thead class="bg-gray-50">
                        <tr>
                            <th class="border border-gray-300 p-3 text-left">Rol</th>
                            <th class="border border-gray-300 p-3 text-left">Permisos</th>
                            <th class="border border-gray-300 p-3 text-center">Acciones</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach ($roles as $role)
                            <tr class="hover:bg-gray-50">
                                <td class="border border-gray-300 p-3 font-bold">{{ $role->name }}</td>
                                <td class="border border-gray-300 p-3">
                                    <div class="flex flex-wrap gap-1">
                                        @foreach($role->permissions as $permission)
                                            <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full">
                                            {{ $permission->name }}
                                        </span>
                                        @endforeach
                                    </div>
                                </td>
                                <td class="border border-gray-300 p-3 text-center">

                                    <!-- Botón Editar (Protegido) -->
                                    @can('editar-rol')
                                        <a href="{{ route('roles.edit', $role->id) }}" class="text-indigo-600 hover:text-indigo-900 font-bold mr-3">Editar</a>
                                    @endcan

                                    <!-- Botón Eliminar (Protegido) -->
                                    @can('eliminar-rol')
                                        <!-- Protegemos que no se borre al admin visualmente -->
                                        @if($role->slug !== 'administrador')
                                            <form action="{{ route('roles.destroy', $role->id) }}" method="POST" class="inline-block" onsubmit="return confirm('¿Estás seguro de borrar este rol?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900 font-bold">Borrar</button>
                                            </form>
                                        @endif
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
