<?php

use App\Http\Controllers\MainController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/', [MainController::class, 'index'])->name('inicio');
Route::get('/requisitos', [MainController::class, 'donate'])->name('requisitos');
Route::get('/quienes-somos', [MainController::class, 'about_us'])->name('quienes-somos');

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
