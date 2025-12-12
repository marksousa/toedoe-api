<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('v1')->group(function () {
   Route::apiResource('tasks', \App\Http\Controllers\Api\V1\TaskController::class);
   Route::patch('tasks/{task}/complete', \App\Http\Controllers\Api\V1\CompleteTaskController::class);
});
