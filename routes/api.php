<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProjectController;

// PUBLIC
Route::post('/login', [AuthController::class, 'login']);

// PROTECTED (SANCTUM)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/projects', [ProjectController::class, 'index']);
    Route::post('/logout', [AuthController::class, 'logout']);
});
		
