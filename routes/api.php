<?php

use App\Http\Controllers\Api\HealthController;
use App\Http\Controllers\Api\V1;
use Illuminate\Support\Facades\Route;

Route::get('/health', [HealthController::class, 'getHealth']);

Route::prefix('v1')->group(function () {
    Route::post('/register', [V1\RegistrationController::class, 'register']);

    Route::middleware(['auth:sanctum'])->group(function () {
        Route::get('/users/me', [V1\UserController::class, 'getAuthenticatedUser']);
    });

    Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
        Route::get('/admin', function () {
            return response()->json(['message' => 'Hello, admin!']);
        });
    });
});
