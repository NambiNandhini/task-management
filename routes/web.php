<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\TaskController;
use App\Http\Controllers\User\DashboardController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/register/store', [AuthController::class, 'store'])->name('register.store');

Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login/auth', [AuthController::class, 'authenticate'])->name('login.auth');

Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/admin/dashboard',[AuthController::class,'adminDashboard'])->name('admin.dashboard');;

Route::get('/user/dashboard',[AuthController::class,'userDashboard']);

Route::middleware('auth')->group(function () {

    Route::resource('tasks', TaskController::class);

});

Route::middleware('auth')->group(function () {
    Route::get('/user/dashboard', [DashboardController::class, 'index'])
        ->name('user.dashboard');
});

