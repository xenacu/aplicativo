@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">Editar Usuario: {{ $user->name }}</h2>
@endsection

@section('content')
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <form action="{{ route('users.update', $user->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Nombre:</label>
                            <input type="text" name="name" value="{{ $user->name }}" class="shadow border rounded w-full py-2 px-3" required>
                        </div>
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Email:</label>
                            <input type="email" name="email" value="{{ $user->email }}" class="shadow border rounded w-full py-2 px-3" required>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Contraseña (Opcional):</label>
                            <input type="password" name="password" class="shadow border rounded w-full py-2 px-3" placeholder="Dejar en blanco para mantener">
                        </div>
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Rol:</label>
                            <select name="role_id" class="shadow border rounded w-full py-2 px-3 bg-white">
                                <option value="">-- Sin Rol --</option>
                                @foreach($roles as $role)
                                    <option value="{{ $role->id }}"
                                        {{ $user->roles->contains($role->id) ? 'selected' : '' }}>
                                        {{ $role->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <hr class="mb-6 border-gray-300">

                    <!-- ⭐ SECCIÓN APLICACIONES (NUEVO) ⭐ -->
                    <div class="mb-6">
                        <label class="block text-gray-800 text-lg font-bold mb-3">
                            <i class="fa-solid fa-rocket mr-2 text-indigo-600"></i> Asignar Aplicaciones
                        </label>

                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 bg-gray-50 p-4 rounded border border-gray-200">
                            @foreach($apps as $app)
                                <label class="flex items-start space-x-3 cursor-pointer p-2 hover:bg-white rounded transition border border-transparent hover:border-gray-200">

                                    <!-- Verificamos si el usuario YA TIENE la app asignada -->
                                    <input type="checkbox" name="apps[]" value="{{ $app->id }}"
                                           class="form-checkbox h-5 w-5 text-indigo-600 rounded mt-1"
                                        {{ $user->applications->contains($app->id) ? 'checked' : '' }}>

                                    <div>
                                        <span class="text-gray-800 font-bold block">{{ $app->name }}</span>
                                        <span class="text-gray-500 text-xs">{{ $app->description }}</span>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="flex items-center justify-end">
                        <a href="{{ route('users.index') }}" class="text-gray-500 mr-4 hover:underline">Cancelar</a>
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded shadow">
                            Actualizar Usuario
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
@endsection
