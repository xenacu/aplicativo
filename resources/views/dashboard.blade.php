@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Panel de Control
    </h2>
@endsection

@section('content')

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- 1. SALUDO -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6 border-l-4 border-gray-800">
                <div class="p-6 text-gray-900">
                    <h3 class="text-2xl font-bold text-gray-800">Hola, {{ Auth::user()->name }} 👋</h3>
                    <p class="text-gray-600 mt-1">
                        Tienes el rol de:
                        @foreach(Auth::user()->roles as $role)
                            <span class="bg-gray-200 text-gray-800 text-xs font-bold px-2 py-1 rounded">{{ $role->name }}</span>
                        @endforeach
                    </p>
                </div>
            </div>

            <!-- 2. GESTIÓN RÁPIDA (Aquí están los botones que pediste) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- TARJETA DE USUARIOS -->
                @can('ver-menu-usuarios')
                    <div class="bg-white overflow-hidden shadow-lg sm:rounded-lg">
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-4">
                                <div>
                                    <h4 class="text-xl font-bold text-gray-800 flex items-center gap-2">
                                        👥 Usuarios
                                    </h4>
                                    <p class="text-sm text-gray-500">Gestionar acceso al sistema</p>
                                </div>
                                <div class="bg-blue-100 text-blue-800 font-bold px-3 py-1 rounded-full text-lg">
                                    {{ $totalUsuarios ?? '0' }} Reg.
                                </div>
                            </div>

                            <hr class="mb-4">

                            <div class="flex flex-col sm:flex-row gap-3">
                                <!-- Botón VER LISTA -->
                                <a href="{{ route('users.index') }}" class="flex-1 text-center bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-3 px-4 rounded border border-gray-300 transition">
                                    📂 Ver Lista
                                </a>

                                <!-- Botón CREAR USUARIO (Tu requerimiento) -->
                                @can('crear-usuario')
                                    <a href="{{ route('users.create') }}" class="flex-1 text-center bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded shadow transition transform hover:scale-105">
                                        + Crear Usuario
                                    </a>
                                @endcan
                            </div>
                        </div>
                    </div>
                @endcan

                <!-- TARJETA DE ROLES -->
                @can('ver-menu-roles')
                    <div class="bg-white overflow-hidden shadow-lg sm:rounded-lg">
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-4">
                                <div>
                                    <h4 class="text-xl font-bold text-gray-800 flex items-center gap-2">
                                        🔑 Roles y Permisos
                                    </h4>
                                    <p class="text-sm text-gray-500">Configurar niveles de seguridad</p>
                                </div>
                                <div class="bg-purple-100 text-purple-800 font-bold px-3 py-1 rounded-full text-lg">
                                    {{ $totalRoles ?? '0' }} Reg.
                                </div>
                            </div>

                            <hr class="mb-4">

                            <div class="flex flex-col sm:flex-row gap-3">
                                <!-- Botón GESTIONAR -->
                                <a href="{{ route('roles.index') }}" class="flex-1 text-center bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-3 px-4 rounded border border-gray-300 transition">
                                    📂 Gestionar
                                </a>

                                <!-- Botón CREAR ROL (AÑADIDO) -->
                                @can('crear-rol')
                                    <a href="{{ route('roles.create') }}" class="flex-1 text-center bg-purple-600 hover:bg-purple-700 text-white font-bold py-3 px-4 rounded shadow transition transform hover:scale-105">
                                        + Crear Rol
                                    </a>
                                @endcan
                            </div>
                        </div>
                    </div>
                @endcan
                <!-- SECCIÓN MIS APLICACIONES -->
                <h3 class="text-xl font-bold text-gray-800 mb-4 mt-8 px-1 border-b pb-2">
                    🚀 Mis Aplicaciones
                </h3>

                @if(Auth::user()->applications->count() > 0 || Auth::user()->hasRole('administrador'))
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">

                        @php
                            // Si es Admin ve todo, si no, solo lo asignado
                            $misApps = Auth::user()->hasRole('administrador')
                                        ? \App\Models\Application::where('is_active', true)->get()
                                        : Auth::user()->applications;
                        @endphp

                        @foreach($misApps as $app)
                            <a href="{{ url($app->url) }}" class="group block bg-white overflow-hidden shadow-md sm:rounded-lg hover:shadow-xl transition transform hover:-translate-y-1 border border-gray-200 h-full">
                                <div class="p-6 flex flex-col items-center text-center h-full justify-center">
                                    <!-- Icono (Requiere FontAwesome) -->
                                    <div class="h-16 w-16 bg-indigo-50 text-indigo-600 rounded-full flex items-center justify-center mb-4 text-3xl group-hover:bg-indigo-600 group-hover:text-white transition duration-300">
                                        <i class="fa-solid {{ $app->icon ?? 'fa-cube' }}"></i>
                                    </div>
                                    <h4 class="text-lg font-bold text-gray-800 group-hover:text-indigo-600 mb-2">{{ $app->name }}</h4>
                                    <p class="text-sm text-gray-500">{{ $app->description }}</p>
                                </div>
                            </a>
                        @endforeach

                    </div>
                @else
                    <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded shadow-sm">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm text-yellow-700">
                                    No tienes aplicaciones asignadas. Contacta al administrador.
                                </p>
                            </div>
                        </div>
                    </div>
                @endif

            </div>

        </div>
    </div>
@endsection
