<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Administrativo - Aplicativo</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="min-h-screen">

    <!-- ============================================== -->
    <!-- NAVEGACIÓN (El código que faltaba) -->
    <!-- ============================================== -->
    <nav class="bg-white border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex">
                    <!-- Logo -->
                    <div class="shrink-0 flex items-center">
                        <a href="{{ url('/') }}" class="font-bold text-xl text-blue-600">
                            Mi Aplicativo
                        </a>
                    </div>

                    <!-- Enlaces de Navegación -->
                    <div class="hidden space-x-8 sm:-my-px sm:ml-10 sm:flex">
                        <a href="{{ url('/') }}" class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:outline-none focus:text-gray-700 focus:border-gray-300 transition duration-150 ease-in-out">
                            Dashboard
                        </a>

                        <!-- Menú de Usuarios (Solo si tiene permiso) -->
                        @can('ver-menu-usuarios')
                            <a href="{{ route('users.index') }}" class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:outline-none focus:text-gray-700 focus:border-gray-300 transition duration-150 ease-in-out">
                                Usuarios
                            </a>
                        @endcan

                        <!-- Menú de Roles (Solo si tiene permiso) -->
                        @can('ver-menu-roles')
                            <a href="{{ route('roles.index') }}" class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:outline-none focus:text-gray-700 focus:border-gray-300 transition duration-150 ease-in-out">
                                Roles
                            </a>
                        @endcan
                    </div>
                </div>

                <!-- Menú de Usuario (Derecha) -->
                <div class="hidden sm:flex sm:items-center sm:ml-6">
                    <div class="ml-3 relative flex items-center">
                        @if(Auth::check())
                            <span class="mr-4 text-gray-700 text-sm font-medium">
                                    {{ Auth::user()->name }}
                                </span>

                            <!-- Botón Cerrar Sesión -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="text-sm text-red-600 hover:text-red-900 font-bold ml-4">
                                    Cerrar Sesión
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- ============================================== -->
    <!-- CABECERA DE PÁGINA (Título) -->
    <!-- ============================================== -->
    <header class="bg-white shadow">
        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
            @yield('header')
        </div>
    </header>

    <!-- ============================================== -->
    <!-- CONTENIDO PRINCIPAL -->
    <!-- ============================================== -->
    <main>
        @yield('content')
    </main>
</div>

</body>
</html>
