<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('api')->group(function () {
    Route::get('/sub-seddits', [App\Http\Controllers\SubSedditController::class, 'index']);
    Route::get('/posts', [App\Http\Controllers\PostController::class, 'index']);
});
