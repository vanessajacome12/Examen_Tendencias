<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\VentaController;
use App\Http\Controllers\InventarioController;
use App\Http\Controllers\DashboardController;


// Rutas de autenticación (login, register, logout)
Auth::routes();


// Redirige el inicio al dashboard
Route::get('/', function () {
    return redirect()->route('dashboard');
});


// Dashboard (solo usuarios autenticados)
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');



// =========================================================
// ===============  RUTAS PARA USUARIOS NORMALES ===========
// =========================================================
// Usuarios normales pueden VER, pero NO crear/editar/eliminar
Route::middleware(['auth'])->group(function () {

    Route::resource('clientes', ClienteController::class)->only(['index']);
    Route::resource('productos', ProductoController::class)->only(['index']);
    Route::resource('proveedores', ProveedorController::class)->only(['index']);
    Route::resource('ventas', VentaController::class)->only(['index']);
    Route::resource('inventarios', InventarioController::class)->only(['index']);
});


// =========================================================
// ===============  RUTAS PARA ADMINISTRADORES ==============
// =========================================================
// Admin puede crear, editar, eliminar
Route::middleware(['auth', 'admin'])->group(function () {

    Route::resource('clientes', ClienteController::class)->except(['index']);
    Route::resource('productos', ProductoController::class)->except(['index']);
    Route::resource('proveedores', ProveedorController::class)->except(['index']);
    Route::resource('ventas', VentaController::class)->except(['index']);

    // Inventarios no debe editar ni eliminar, solo crear y ver
    Route::resource('inventarios', InventarioController::class)->except(['index', 'edit', 'update', 'destroy']);
});
