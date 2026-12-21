<?php

use App\Http\Controllers\MainController;
use App\Http\Controllers\ReservaController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Enrutamiento de vistas generales
Route::get('/', [MainController::class, 'index'])->name('inicio');
Route::get('/requisitos', [MainController::class, 'donate'])->name('requisitos');
Route::get('/quienes-somos', [MainController::class, 'about_us'])->name('quienes-somos');

// Enrutamiento de vistas de control de sesión
Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Enrutamiento de vistas de reservas -> Se puede gestionar la autorización a las mismas, de momento serán visibles para todos
/**
 * En el caso de listar (index): mostrar únicamente reservas de ese usuario, si es admin, mostrar todas las reservas.
 */
Route::resource('reservas', ReservaController::class);