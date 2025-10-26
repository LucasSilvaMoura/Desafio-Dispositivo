<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DeviceController;

Route::prefix('devices')->group(function () {
    Route::post('/', [DeviceController::class, 'store']);
    Route::get('/', [DeviceController::class, 'index']);
    Route::put('/{id}', [DeviceController::class, 'update']);
    Route::delete('/{id}', [DeviceController::class, 'destroy']);
    Route::patch('/{id}/use', [DeviceController::class, 'toggleUse']);
});