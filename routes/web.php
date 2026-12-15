<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('blogs.index'));

Route::resource('users', UserController::class)->only(['index', 'store']);
Route::resource('blogs', BlogController::class);
