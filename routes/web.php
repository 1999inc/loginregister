<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('home');
});

Route::get('/login', function () {
    return view('login');
});

Route::get('/register', function () {
    return view('register');
});

Route::post('/login/user', [UserController::class, 'login']);
Route::post('/create', [UserController::class, 'register']);
Route::post('/logout', [UserController::class, 'logout']);