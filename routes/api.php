<?php

use App\Http\Controllers\front\AccountController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('register', [AccountController::class, 'register'])->name('users.register');
Route::post('login', [AccountController::class, 'autenticate'])->name('users.login');


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
