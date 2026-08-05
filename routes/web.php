<?php

use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [LoginController::class, 'mostrarFormulario'])
    ->name('login');

Route::post('/login', [LoginController::class, 'autenticar'])
    ->name('login.autenticar');

Route::post('/logout', [LoginController::class, 'sair'])
    ->middleware('auth')
    ->name('logout');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth');