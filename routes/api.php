<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CarController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/ping', fn () => [
    'message' => 'Exam Var27 Petruchik API',
    'auth' => 'Laravel Sanctum',
    'frontend' => config('cors.allowed_origins'),
]);

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/profile', [AuthController::class, 'profile']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::apiResource('cars', CarController::class);

    Route::get('/user', function (Request $request) {
        return $request->user();
    });
});
