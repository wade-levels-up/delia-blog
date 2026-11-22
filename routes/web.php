<?php

use App\Http\Controllers\Auth\Login;
use App\Http\Controllers\Auth\Logout;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Home
Route::get("/", [HomeController::class, 'index']);

// Posts
Route::get("/posts/create", [PostController::class, 'create'])->middleware('auth');
Route::post('/posts', [PostController::class, 'store'])->middleware(['auth', 'throttle:storingPosts']);
Route::put('/posts/{post}', [PostController::class, 'update'])->middleware('auth');
Route::get('/posts/{post}/edit', [PostController::class, 'edit'])->middleware('auth')->name('posts.edit');
Route::get('/posts/{post}', [PostController::class, 'show'])->name('posts.show');
Route::delete('/posts/{post}/delete', [PostController::class, 'delete'])->middleware('auth');

// Auth
Route::view('/login', 'auth.login')->middleware('guest')->name('login');
Route::post('/login', Login::class)->middleware('guest')->middleware('throttle:login');
Route::post('/logout', Logout::class)->middleware('auth')->name('logout');

// Pages
Route::get("/about", [UserController::class, 'show'])->name('user');
