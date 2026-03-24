@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">Editar Rol: {{ $role->name }}</h2>
@endsection

@section('content')
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <form action="{{ route('roles.update', $role->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-6">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Nombre del Rol:</label>
                        <input type="text" name="name" value="{{ $role->name }}" class="shadow border rounded w-full py-2 px-3 focus:outline-none focus:shadow-outline" required>
                    </div>

                    <div class="mb-6">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Permisos:</label>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 bg-gray-50 p-4 rounded border">
                            @foreach($permissions as $permission)
                                <label class="inline-flex items-center space-x-2 cursor-pointer">
                                    <!-- contains() verifica si el rol ya tiene este permiso para marcar el check -->
                                    <input type="checkbox" name="permissions[]" value="{{ $permission->id }}"
                                           class="form-checkbox h-5 w-5 text-blue-600 rounded"
                                        {{ $role->permissions->contains($permission->id) ? 'checked' : '' }}>
                                    <span class="text-gray-700">{{ $permission->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="flex items-center justify-end">
                        <a href="{{ route('roles.index') }}" class="text-gray-500 mr-4 hover:underline">Cancelar</a>
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                            Actualizar Rol
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
@endsection
