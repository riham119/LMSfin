<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\QcmpageController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CoursController;

// Redirect
Route::get('/', function () {
    return redirect('/signup');
});

// AUTH PAGES
Route::view('/signup', 'signup');
Route::view('/login', 'login');

Route::get('/dashboard', function () {
    if (!session()->has('user_id')) {
        return redirect('/login');
    }
    return view('dashboard');
});

// Pages
Route::get('/home', [HomeController::class, 'index'])->name('home');
Route::get('/cours', [CoursController::class, 'index'])->name('cours');

Route::view('/contact', 'contact');

// Actions
Route::post('/register', [AuthController::class, 'register']);
Route::post('/loginUser', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout']);

// Videos
Route::get('/videos', [VideoController::class, 'index']);
Route::get('/videos/course/{idCourse}', [VideoController::class, 'showByCourse'])
    ->name('videos.byCourse');

// Comments
Route::get('/comments', [CommentController::class, 'index']);
Route::post('/comments', [CommentController::class, 'store']);
Route::post('/comments/like/{id}', [CommentController::class, 'like']);

// QCM Page
Route::view('/qcm', 'qsmpage');

// QCM Categories
Route::view('/cloud', 'qcm.QcmCloud');
Route::view('/cybersecurity', 'qcm.QcmCybersecurity');
Route::view('/datascience', 'qcm.QCMDatascience');
Route::view('/devops', 'qcm.QcmDevops');
Route::view('/js', 'qcm.Qcmjs');
Route::view('/laravel', 'qcm.QcmLaravel');
Route::view('/python', 'qcm.QcmPythonProgramming');
Route::view('/react', 'qcm.QcmReactCom');
Route::view('/uiux', 'qcm.QcmUiux');

// Controllers
Route::get('/qcmpage', [QcmpageController::class, 'index'])->name('qcmpage');