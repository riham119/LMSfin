<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\VideoController;

Route::get('/', function () {
    return redirect('/signup');
});

// AUTH PAGES
Route::get('/signup', function () {
    return view('signup');
});

Route::get('/login', function () {
    return view('login');
});

Route::get('/dashboard', function () {
    if (!session()->has('user_id')) {
        return redirect('/login');
    }
    return view('dashboard');
});

// ACTIONS
Route::post('/register', [AuthController::class, 'register']);
Route::post('/loginUser', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout']);
Route::get('/videos', [VideoController::class, 'index']);