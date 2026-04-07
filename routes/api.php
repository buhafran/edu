<?php
use Illuminate\Http\Request;
use App\Http\Controllers\Api\AdminApplicationController;
use App\Http\Controllers\Api\ApplicationController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProfileController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/logout', [AuthController::class, 'logout']);
    });
});

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/profile', [ProfileController::class, 'show']);
    Route::put('/profile', [ProfileController::class, 'update']);

    Route::post('/applications', [ApplicationController::class, 'store']);
    Route::get('/applications/current', [ApplicationController::class, 'current']);
    Route::post('/applications/{id}/documents', [ApplicationController::class, 'uploadDocument']);
    Route::get('/applications/{id}/status', [ApplicationController::class, 'status']);

    Route::prefix('admin')->group(function () {
        Route::get('/applications', [AdminApplicationController::class, 'index']);
        Route::get('/applications/{id}', [AdminApplicationController::class, 'show']);
        Route::patch('/applications/{id}/decision', [AdminApplicationController::class, 'decision']);
    });
});
