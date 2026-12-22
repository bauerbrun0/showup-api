<?php

use App\Http\Controllers\WebLoginController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [WebLoginController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [WebLoginController::class, 'logout']);
});
