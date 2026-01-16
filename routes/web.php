<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/index', [UserController::class, 'index'])->name('users.index');
// Route::get('/create', [UserController::class, 'index'])->name('users.create');
Route::resource('users', UserController::class);