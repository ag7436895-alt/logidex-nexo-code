<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return redirect('/dashboard'); 
});

// Rutas Públicas (Cualquiera puede verlas)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);


// 🛡️ RUTAS PROTEGIDAS (Solo para usuarios que iniciaron sesión) 🛡️
Route::middleware('auth')->group(function () {
    // Ruta del Dashboard
Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');







    // Cerrar sesión
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Rutas para Productos
    Route::resource('productos', ProductController::class);

    // Rutas para Ventas
    Route::resource('ventas', SaleController::class);
    Route::get('/ventas/ticket/{id}', [SaleController::class, 'downloadTicket'])->name('ventas.ticket');

    // 👉 NUEVO: Rutas para Usuarios (Protegidas por el controlador)
    Route::resource('usuarios', App\Http\Controllers\UserController::class);
});