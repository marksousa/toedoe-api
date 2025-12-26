<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

//Route::prefix('v1')->group(base_path('routes/api/v1.php'));
Route::prefix('v2')->middleware('auth:sanctum')->group(base_path('routes/api/v2.php'));

Route::prefix('auth')->group(function () {
    Route::post('/login', \App\Http\Controllers\Api\Auth\LoginController::class);
    Route::post('/register', \App\Http\Controllers\Api\Auth\RegisterController::class);
    Route::post('/logout', \App\Http\Controllers\Api\Auth\LogoutController::class)->middleware('auth:sanctum');
});
