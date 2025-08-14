<?php

use App\Http\Controllers\AuthLoginController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UsersController;
use Illuminate\Support\Facades\Route;

//LOGIN-LOGOUT
Route::get('/admin/login', [AuthLoginController::class, 'showLoginForm'])->name('login');
Route::post('/admin/login', [AuthLoginController::class, 'login']);
Route::post('/admin/logout', [AuthLoginController::class, 'logout'])->name('logout');

Route::middleware('auth')->prefix('admin')->group(function () {
    //HOME
    Route::get('/', [HomeController::class, 'index']);
    Route::resource('users', UsersController::class);
});
