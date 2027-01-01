<?php

use App\Http\Controllers\AccountDeletionController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\AssetLinksController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\CircleController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HelpController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\LevelController;
use App\Http\Controllers\ManifestController;
use App\Http\Controllers\PrivacyController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\StudentSpaceController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', LandingController::class)->name('landing');
Route::get('/privacy/{language?}', PrivacyController::class)->whereIn('language', ['en'])->name('privacy');
Route::get('/.well-known/assetlinks.json', AssetLinksController::class)->withoutMiddleware('web');
// Fetched without cookies: with the web middleware each request would start a new session
Route::get('/manifest.webmanifest', ManifestController::class)->withoutMiddleware('web')->name('manifest');

Route::middleware('guest:web,student')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
});

// Staff and students
Route::middleware(['auth:web,student', 'auth.session', 'active'])->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
    Route::get('/home', fn () => redirect()->route(auth('student')->check() ? 'me' : 'dashboard'))->name('home');
    Route::get('/help/print', [HelpController::class, 'print'])->name('help.print');
    Route::get('/help/{topic?}', [HelpController::class, 'show'])->name('help');
    Route::get('/password', [PasswordController::class, 'edit'])->name('password.edit');
    Route::put('/password', [PasswordController::class, 'update'])->name('password.update');
    Route::get('/account/deletion', [AccountDeletionController::class, 'show'])->name('account.deletion');
    Route::post('/account/deletion', [AccountDeletionController::class, 'store'])->middleware('throttle:10,1');
    Route::delete('/account/deletion', [AccountDeletionController::class, 'cancel']);
});

// Students
Route::middleware(['auth:student', 'auth.session'])->group(function () {
    Route::get('/me', StudentSpaceController::class)->name('me');
});

// Administration and teachers
Route::middleware(['auth:web', 'auth.session', 'active'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/activities', ActivityController::class)->name('activities');
    Route::resource('students', StudentController::class)->only('index', 'show')->whereNumber('student');

    Route::get('/attendance', [AttendanceController::class, 'edit'])->name('attendance');
    Route::post('/attendance', [AttendanceController::class, 'store']);
    Route::get('/reports', [ReportController::class, 'index'])->name('reports');
    Route::get('/reports/print', [ReportController::class, 'print'])->name('reports.print');

    Route::middleware('admin')->group(function () {
        Route::resource('students', StudentController::class)->except('index', 'show')->whereNumber('student');
        Route::post('/students/{student}/password', [StudentController::class, 'password'])->name('students.password');
        Route::resource('circles', CircleController::class)->except('show');
        Route::resource('teachers', TeacherController::class)->except('show', 'destroy');
        Route::resource('users', UserController::class)->except('show');
        Route::post('/users/{user}/password', [UserController::class, 'password'])->name('users.password');
        Route::get('/settings', [SettingsController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');
        Route::delete('/deletion-requests/{type}/{id}', [AccountDeletionController::class, 'dismiss'])->whereIn('type', ['student', 'user'])->whereNumber('id')->name('deletions.dismiss');
        Route::resource('levels', LevelController::class)->except('index', 'show');
    });
});
