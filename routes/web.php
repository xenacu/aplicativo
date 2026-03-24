<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\IncidentController; // Asegúrate de importar esto
use App\Models\User;
use App\Models\Role;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// --- RUTAS PÚBLICAS ---

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

// --- RUTAS PROTEGIDAS (Solo usuarios logueados) ---
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {
        $totalUsuarios = User::count();
        $totalRoles = Role::count();
        return view('dashboard', compact('totalUsuarios', 'totalRoles'));
    })->name('dashboard');

    // Gestión de Usuarios y Roles (Protegidos por Policies/Authorize en el controlador)
    Route::resource('users', UserController::class);
    Route::resource('roles', RoleController::class);


    // ⭐ MÓDULO DE INCIDENCIAS (Protegido por App Access) ⭐
    // Solo entran usuarios con la app 'incidencias' asignada (o Admins)
    Route::middleware(['app.access:incidencias'])->group(function () {

        Route::resource('incidents', IncidentController::class);

        Route::get('/incidents/{id}/pdf', [IncidentController::class, 'downloadPdf'])->name('incidents.pdf');
        Route::get('/incidents/{id}/word', [IncidentController::class, 'downloadWord'])->name('incidents.word');
        Route::get('/incidents/{id}/preview', [IncidentController::class, 'preview'])->name('incidents.preview');
    });

});
