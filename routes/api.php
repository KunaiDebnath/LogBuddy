<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\ProjectController;
use App\Http\Controllers\Api\V1\ApiKeyController;
use App\Http\Controllers\Api\V1\ActivityController;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');



Route::prefix('v1')->group(function () {

    Route::middleware('throttle:5,1')->group(function () {
        Route::post('/register', [AuthController::class, 'register']);
        Route::post('/login', [AuthController::class, 'login']);
    });

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);

        Route::get('/projects', [ProjectController::class, 'index']);
        Route::post('/projects', [ProjectController::class, 'store']);
        Route::get('/projects/{id}', [ProjectController::class, 'show']);
        Route::put('/projects/{id}', [ProjectController::class, 'update']);
        Route::delete('/projects/{id}', [ProjectController::class, 'destroy']);

        Route::get('/projects/{projectId}/keys', [ApiKeyController::class, 'index']);
        Route::post('/projects/{projectId}/keys', [ApiKeyController::class, 'store']);
        Route::delete('/keys/{id}', [ApiKeyController::class, 'destroy']);
    });
    Route::middleware(['throttle:60,1', 'api.key:write'])->group(function () {
        Route::post('/activities', [ActivityController::class, 'store']);
    });

    Route::middleware(['throttle:120,1', 'api.key:read'])->group(function () {
        Route::get('/activities', [ActivityController::class, 'index']);
        Route::get('/activities/{id}', [ActivityController::class, 'show']);
        Route::get('/users/{externalUserId}/activities', [ActivityController::class, 'userActivities']);
        Route::get('/analytics', [ActivityController::class, 'analytics']);
    });
});
