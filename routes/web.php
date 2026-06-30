<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\StudentsController;
use App\Http\Middleware\AgeCheck;
use App\Http\Middleware\CountryCheck;
use App\Http\Controllers\LoginController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', function () {
    return view('home');
});

Route::get('/user', [UserController::class, 'getUser']);
// Route::get('/user-name',[UserController::class, 'getuserName']);
// Route::get('/user-name/{name}',[UserController::class, 'username']);
// Route::get('/admin-login',[UserController::class, 'adminlogin']);

// Route::get('/user-home',[UserController::class, 'userHome']);
// Route::get('/user-about',[UserController::class, 'userAbout']);
Route::get('students',[StudentsController::class, 'getStudents']);
// Route::view('user-form','user-form');

// Route::view('/home/profile/user','home');

Route::view('login','login');

Route::post('login',[LoginController::class, 'login']);
Route::view('profile','profile');

Route::post('/logout',[LoginController::class, 'logout']);
// Route::view('home','home')->middleware('check1');
// Route::view('about','about');


// grouping of middleware with routes
// Route::middleware('check1')->group(function(){
//     Route::view('home','home');
//     Route::view('about','about');
// });

// Route ::view('home','home')->middleware(AgeCheck::class,CountryCheck::class);
// Route ::view('about','about')->middleware(AgeCheck::class);

// Route::get('/users',[UserController::class, 'users']);