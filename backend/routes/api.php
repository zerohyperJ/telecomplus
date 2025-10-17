<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContractController;
use App\Http\Controllers\ServiceController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:api')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::apiResource('/contracts', ContractController::class);
    Route::apiResource('/services', ServiceController::class);
});

// Admin routes
Route::middleware(['auth:api'])->prefix('admin')->group(function () {
    Route::get('/clients', [AuthController::class, 'getClients']);
    Route::get('/services', [ServiceController::class, 'getAllServices']);
    Route::post('/services', [ServiceController::class, 'createService']);
    Route::put('/services/{id}', [ServiceController::class, 'adminUpdate']);
    Route::put('/services/{id}/status', [ServiceController::class, 'updateServiceStatus']);
    Route::delete('/services/{id}', [ServiceController::class, 'adminDestroy']);
    // Ruta de búsqueda DEBE ir ANTES de las rutas con parámetros dinámicos
    Route::get('/contracts/search/{contractNumber}', [ContractController::class, 'searchByContractNumber']);
    Route::put('/contracts/{id}/status', [ContractController::class, 'updateStatus']);
    Route::delete('/contracts/{id}', [ContractController::class, 'adminDestroy']);
    Route::get('/dashboard-stats', [AuthController::class, 'getDashboardStats']);
});