<?php

use App\Http\Controllers\Api\V1;
use Illuminate\Support\Facades\Route;

Route::get('/health', function () {
    return response()->json(['health' => 'ok']);
});

Route::prefix('v1')->group(function () {
    Route::middleware(['auth:sanctum'])->group(function () {
        Route::get('/user', [V1\UserController::class, 'getAuthenticatedUser']);
    });

    Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
        Route::get('/admin', function () {
            return response()->json(['message' => 'Hello, admin!']);
        });
    });
});
