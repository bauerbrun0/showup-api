<?php

use App\Http\Controllers\Api\HealthController;
use App\Http\Controllers\Api\V1;
use Illuminate\Support\Facades\Route;

Route::get('/health', [HealthController::class, 'getHealth']);

Route::prefix('v1')->group(function () {
    Route::post('/register', [V1\RegistrationController::class, 'register']);

    Route::query('/events', [V1\EventController::class, 'index']);
    Route::get('/events/{event}', [V1\EventController::class, 'show']);

    Route::middleware(['auth:sanctum'])->group(function () {
        Route::get('/users/me', [V1\UserController::class, 'show']);
    });

    Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
        Route::post('/events', [V1\EventController::class, 'store']);
        Route::patch('events/{event}', [V1\EventController::class, 'update']);
        Route::delete('/events/{event}', [V1\EventController::class, 'destroy']);
    });
});
