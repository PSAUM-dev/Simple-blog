<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Middleware\AdminMiddleware;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/signin', fn () => view('auth.signing'))->name('login');
Route::get('/signup', action: fn () => view('auth.signup'))->name('signup');

Route::resource('post', PostController::class);

Route::controller(AuthController::class)->group(function () {
    Route::post('/register', 'register')->name('register');
    Route::post('/login', 'login')->name('signin');
    Route::get('/logout', 'logout')->middleware('auth')->name('logout');
});

// Admin
Route::prefix('admin')->name('admin.')
    ->middleware(['auth', AdminMiddleware::class])->group(function () {

        Route::get('/', [DashboardController::class,'index'])->name('dashboard');
        Route::delete('/posts/destroymultiple', [AdminPostController::class,'destroyMultiple'])->name('destroyMultiple');

        Route::resource('posts', AdminPostController::class);
        
    });