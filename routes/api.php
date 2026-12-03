<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\FitnessAPIController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    // Authentication
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    // Protected v1 Fitness Tracker Endpoints
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);

        // Profile & Activities
        Route::post('/profile', [FitnessAPIController::class, 'setProfile']);
        Route::get('/activities', [FitnessAPIController::class, 'activities']);

        // Activity Logging & Summary Log
        Route::post('/activity-logs', [FitnessAPIController::class, 'logActivity']);
        Route::get('/activity-logs', [FitnessAPIController::class, 'activityLog']);
    });
});
