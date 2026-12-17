<?php

use App\Http\Controllers\MainController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/', [MainController::class, 'index'])->name('inicio');

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
