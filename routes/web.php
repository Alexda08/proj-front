<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\AdminController;

// Route::get('/', function () {
//     return view('home');
// });

Route::get('/', [HomeController::class, 'index'])->name('/');

Route::get('/home', [HomeController::class, 'index'])->name('home');
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/doLogin', [LoginController::class, 'doLogin'])->name('doLogin');

Route::middleware('token.auth')->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin');
    Route::get('/admin/modules', [AdminController::class, 'modules'])->name('admin.modules');
    Route::post('/admin/module/toggle/{module}', [AdminController::class, 'toggleModule'])->name('module.toggle');
});

