<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;

// Public home route
Route::get('/', function () {
    return redirect()->route('login');
});

// Guest routes
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.submit');

});

// Authenticated routes
Route::middleware('auth')->group(function () {
    // Workshop 5: Course search

    Route::get(
        '/courses/search',
        [CourseController::class, 'search']
    )->name('courses.search');

    // Workshop 5: Student data
    // student resource route.
    Route::get(
        '/students/data',
        [StudentController::class, 'data']
    )->name('students.data');

    Route::resource('students', StudentController::class);

    Route::resource('courses', CourseController::class);

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

});
