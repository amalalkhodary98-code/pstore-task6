<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/register',[RegisterController::class, 'create'])->name('register');
Route::post('/register',[RegisterController::class, 'store']);

Route::get('/login', function () {
    return redirect('/register');
})->name('login');

Route::post('/logout',[RegisterController::class, 'logout'])->name('logout');

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('auth')->name('dashboard');
