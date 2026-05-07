<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Api\TaskController;

Route::middleware('auth:sanctum')->group(function () {
Route::get('/tasks', [TaskController::class, 'myTasks']);
Route::post('/tasks/{task}/status', [TaskController::class, 'updateStatus']);
});
Route::middleware('auth:sanctum')->get('/my-tasks', function (Request $request) {
    return $request->user()->tasks;
});
Route::get('/n1', [TaskController::class, 'nPlusOne']);
Route::get('/n1-fixed', [TaskController::class, 'nPlusOneFixed']);