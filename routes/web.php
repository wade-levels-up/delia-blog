<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get("/", [HomeController::class, 'index']);

Route::get("/posts/create", [PostController::class, 'create']);
Route::post('/posts', [PostController::class, 'store'])->middleware('throttle:storingPosts');

Route::get("/about", function () {
    return view('about');
});
