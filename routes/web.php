<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/sub-seddits', [App\Http\Controllers\SubSedditController::class, 'index']);
Route::get('/posts', [App\Domains\Post\Controllers\PostController::class, 'index']);
