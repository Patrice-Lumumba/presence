<?php

use App\Http\Controllers\Api\AdminUserController;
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

    Route::post('/presence/verify-code', [\App\Http\Controllers\Api\AttendanceController::class, 'verifyCode']);
    Route::post('/presence/check-in',   [\App\Http\Controllers\Api\AttendanceController::class, 'checkIn']);
    Route::post('/presence/check-out',  [\App\Http\Controllers\Api\AttendanceController::class, 'checkOut']);

    Route::post('admin/users', [AdminUserController::class, 'store']);
    Route::post('/admin/attendance/{id}/force-close', [\App\Http\Controllers\Api\AdminAttendanceController::class, 'forceClose']);
    Route::get('/admin/attendance/{student}/{course}', [\App\Http\Controllers\Api\AttestationController::class, 'generate']);
