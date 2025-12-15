<?php

use Illuminate\Support\Facades\Route;

Route::apiResource('tasks', \App\Http\Controllers\Api\V2\TaskController::class);
Route::patch('tasks/{task}/complete', \App\Http\Controllers\Api\V2\CompleteTaskController::class);
