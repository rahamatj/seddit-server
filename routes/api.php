<?php

use App\Domains\Post\Controllers\PostController;
use App\Http\Controllers\Api\AdminAuthController;
use App\Http\Controllers\Api\UserAuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/hello', function () {
    return "Hello World";
});

//Route::get('/admin', function (Request $request) {
//    return "hello Admin";
//});

Route::get('/user/dashboard', function (Request $request) {
    return "hello User Dashboard";
})->middleware('auth:user-api');

Route::post('/user/login', [UserAuthController::class, 'login']);
Route::post('/admin/login', [AdminAuthController::class, 'login']);
Route::post('/admin/register', [UserAuthController::class, 'register']);

Route::get('/posts', [PostController::class, 'getAllPosts']);

Route::group(['middleware' => 'auth:user-api'], function () {
    Route::get('/', function (Request $request) {
        return $request->user();
    });

    Route::post('/logout', [UserAuthController::class, 'logout']);
});

Route::group(['middleware' => 'auth:admin-api', 'prefix' => 'admin'], function () {
    Route::get('/', function (Request $request) {
        return $request->user();
    });

    Route::post('/logout', [AdminAuthController::class, 'logout']);
});
