<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DeviceController;
use App\Http\Controllers\AuthController;

// Rotas públicas (sem autenticação)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Rotas protegidas (com autenticação)
Route::middleware('auth:sanctum')->prefix('devices')->group(function () {
    Route::post('/', [DeviceController::class, 'store']);
    Route::get('/', [DeviceController::class, 'index']);
    Route::put('/{id}', [DeviceController::class, 'update']);
    Route::delete('/{id}', [DeviceController::class, 'destroy']);
    Route::patch('/{id}/use', [DeviceController::class, 'toggleUse']);
});