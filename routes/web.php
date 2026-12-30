<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest:web,student')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
});

// Staff and students
Route::middleware(['auth:web,student', 'auth.session', 'active'])->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
    Route::get('/home', fn () => redirect()->route(auth('student')->check() ? 'me' : 'dashboard'))->name('home');
    Route::get('/password', [PasswordController::class, 'edit'])->name('password.edit');
    Route::put('/password', [PasswordController::class, 'update'])->name('password.update');
});

// Students
Route::middleware(['auth:student', 'auth.session'])->group(function () {
    Route::view('/me', 'soon')->name('me');
});

// Administration and teachers
Route::middleware(['auth:web', 'auth.session', 'active'])->group(function () {
    Route::view('/dashboard', 'soon')->name('dashboard');
    Route::view('/activities', 'soon')->name('activities');
    Route::resource('students', StudentController::class)->only('index', 'show')->whereNumber('student');

    Route::middleware('admin')->group(function () {
        Route::resource('students', StudentController::class)->except('index', 'show')->whereNumber('student');
        Route::post('/students/{student}/password', [StudentController::class, 'password'])->name('students.password');
    });
});
