<?php

use App\Http\Controllers\AuthLoginController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

//LOGIN-LOGOUT
Route::get('/login', [AuthLoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthLoginController::class, 'login']);
Route::post('/logout', [AuthLoginController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    //HOME
    Route::get('/', [HomeController::class, 'index']);
});
