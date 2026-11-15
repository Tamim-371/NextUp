<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BarberController;
use App\Http\Controllers\Api\ScheduleController;
use App\Http\Controllers\Api\ServiceController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
    });
});

Route::middleware('auth:sanctum')->group(function () {
    Route::get('users/me', [AuthController::class, 'me']);
});

Route::get('/barbers', [BarberController::class, 'index']);
Route::get('/barbers/{barber}', [BarberController::class, 'show']);
Route::get('/barbers/{barber}/services', [ServiceController::class, 'index']);
Route::get('/barbers/{barber}/schedule', [ScheduleController::class, 'show']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/barbers', [BarberController::class, 'store']);
    Route::patch('/barbers/{barber}', [BarberController::class, 'update']);
    Route::post('/barbers/{barber}/services', [ServiceController::class, 'store']);
    Route::patch('/services/{service}', [ServiceController::class, 'update']);
    Route::delete('/services/{service}', [ServiceController::class, 'destroy']);
    Route::put('/barbers/{barber}/schedule', [ScheduleController::class, 'replace']);
    Route::post('/barbers/{barber}/blocked-times', [ScheduleController::class, 'storeBlock']);
    Route::delete('/barbers/{barber}/blocked-times/{block}', [ScheduleController::class, 'destroyBlock']);
});
