<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('blogs.index'));

// Users (1.1, 1.2)
Route::resource('users', UserController::class)->except(['show']);

// Trash (1.7)
Route::get('/trash', [UserController::class, 'trash'])->name('trash.index');
Route::patch('/trash/users/{id}/restore', [UserController::class, 'restore'])
    ->whereNumber('id')
    ->name('trash.users.restore');
Route::delete('/trash/users/{id}/force-delete', [UserController::class, 'forceDelete'])
    ->whereNumber('id')
    ->name('trash.users.force-delete');
Route::patch('/trash/blogs/{id}/restore', [BlogController::class, 'restore'])
    ->whereNumber('id')
    ->name('trash.blogs.restore');
Route::delete('/trash/blogs/{id}/force-delete', [BlogController::class, 'forceDelete'])
    ->whereNumber('id')
    ->name('trash.blogs.force-delete');

// Blogs (1.3, 1.4, 1.5)
Route::resource('blogs', BlogController::class);
