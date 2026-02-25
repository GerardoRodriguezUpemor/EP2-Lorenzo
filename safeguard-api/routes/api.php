<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\TrayectoController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Ruta pública para el Login (Sin esta, Insomnia da 404)
Route::post('/login', [AuthController::class, 'login']);

// Rutas protegidas (Requieren Token)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/trayectos/iniciar', [TrayectoController::class, 'iniciar']);
    Route::put('/trayectos/{id}/cancelar', [TrayectoController::class, 'cancelar']);
    Route::put('/trayectos/{id}/verificar-llegada', [TrayectoController::class, 'verificarLlegada']);
    Route::get('/trayectos/{id}', [TrayectoController::class, 'show']);
});
