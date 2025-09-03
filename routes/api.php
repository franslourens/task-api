<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('v1')
    ->as('v1.')
    ->middleware(['auth:sanctum'])
    ->group(function () {
        Route::get('task', [TaskController::class, 'index'])
            //->middleware('throttle:10,1')
            ->name('task.index');
    });