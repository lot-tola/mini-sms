<?php

use App\Http\Controllers\EditController;
use App\Http\Controllers\LogoutController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LoginController;
use App\Models\Post;
use Illuminate\Support\Facades\Route;



Route::view('/signup', 'auth.signup')->middleware('guest');

Route::post('/signup', RegisterController::class)->middleware('guest');

Route::post('/logout', LogoutController::class);

Route::get('/login', function(){
    return view('auth.login');
})->name('login');

Route::post('/login', LoginController::class);

Route::get('/', [PostController::class, 'index']);
Route::middleware('auth')->group(function(){
    Route::post('/posts', [PostController::class, 'store']);
    Route::get('/posts/{post}/edit', [PostController::class, 'edit']);
    Route::put('/posts/{post}', [PostController::class, 'update']);
    Route::delete('/posts/{post}', [PostController::class, 'destroy']);
});


