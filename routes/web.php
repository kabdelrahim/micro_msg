<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\ProfileController;
use App\Http\Middleware\CheckMessageLength;
use App\Http\Controllers\MessagesController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/post/new', [UsersController::class, 'create'])->name('posts.create');
Route::post('/post/store', [UsersController::class, 'store'])->name('posts.store')->middleware(CheckMessageLength::class);

Route::get('/dashboard', [UsersController::class, 'index'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/user/{id}', [PublicController::class, 'index'])->name('public.index');

require __DIR__.'/auth.php';
