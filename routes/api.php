<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PresenceController;

/*Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');*/

// Public auth endpoints
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

    Route::get('/me', [App\Http\Controllers\Api\AuthController::class, 'me']);
    Route::apiResource('users', App\Http\Controllers\Api\UserController::class, ['index','store', 'update', 'destroy']);
    Route::apiResource('presences', App\Http\Controllers\Api\PresenceController::class);
    Route::apiResource('courses', App\Http\Controllers\Api\CourseController::class);
    Route::apiResource('logs', App\Http\Controllers\Api\LogController::class);
    Route::get('/attestations/{userId}', [App\Http\Controllers\Api\AttestationController::class, 'generatePDF']);
