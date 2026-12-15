<?php

use App\Http\Controllers\AppController;
use App\Http\Controllers\ArriendoController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ConfiguracionController;
use App\Http\Controllers\DisponibilidadController;
use App\Http\Controllers\GastoController;
use App\Http\Controllers\JuegoController;
use Illuminate\Support\Facades\Route;

// Rutas de autenticación
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/recuperar-clave', [AuthController::class, 'showForgotPassword'])->name('password.request');
Route::post('/recuperar-clave', [AuthController::class, 'sendResetLink'])->name('password.email');
Route::get('/restablecer-clave/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
Route::post('/restablecer-clave', [AuthController::class, 'resetPassword'])->name('password.update');

// Calendario público de disponibilidad (sin autenticación)
Route::get('/disponibilidad', [DisponibilidadController::class, 'index'])->name('disponibilidad.index');

// Rutas privadas protegidas por sesión autenticada
Route::middleware('auth')->group(function () {
    Route::get('/', [AppController::class, 'index'])->name('app.index');
    Route::get('/resumen', [AppController::class, 'resumen'])->name('app.resumen');
    Route::post('/asistente/chat', [App\Http\Controllers\AsistenteController::class, 'chat'])
        ->name('asistente.chat');

    Route::put('/configuracion', [ConfiguracionController::class, 'update'])->name('configuracion.update');

    Route::post('/juegos', [JuegoController::class, 'store'])->name('juegos.store');
    Route::put('/juegos/{juego}', [JuegoController::class, 'update'])->name('juegos.update');
    Route::patch('/juegos/{juego}/toggle', [JuegoController::class, 'toggle'])->name('juegos.toggle');
    Route::delete('/juegos/{juego}', [JuegoController::class, 'destroy'])->name('juegos.destroy');

    Route::get('/arriendos/exportar-csv', [AppController::class, 'exportarCsv'])->name('arriendos.exportar-csv');
    Route::post('/arriendos', [ArriendoController::class, 'store'])->name('arriendos.store');
    Route::put('/arriendos/{arriendo}', [ArriendoController::class, 'update'])->name('arriendos.update');
    Route::post('/arriendos/{arriendo}/link-pago', [ArriendoController::class, 'generarLinkPago'])
        ->name('arriendos.link-pago');
    Route::post('/arriendos/{arriendo}/confirmar-pago', [ArriendoController::class, 'confirmarPago'])
        ->name('arriendos.confirmar-pago');
    Route::delete('/arriendos/{arriendo}', [ArriendoController::class, 'destroy'])->name('arriendos.destroy');

    Route::post('/gastos', [GastoController::class, 'store'])->name('gastos.store');
    Route::put('/gastos/{gasto}', [GastoController::class, 'update'])->name('gastos.update');
    Route::delete('/gastos/{gasto}', [GastoController::class, 'destroy'])->name('gastos.destroy');
});
