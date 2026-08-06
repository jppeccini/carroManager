<?php

use App\Http\Controllers\LoginController;
use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Página inicial
|--------------------------------------------------------------------------
|
| Se estiver autenticado, vai para usuários.
| Caso contrário, vai para o login.
|
*/

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('usuarios.index')
        : redirect()->route('login');
})->name('home');

/*
|--------------------------------------------------------------------------
| Rotas para visitantes
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'mostrarFormulario'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'autenticar'])
        ->name('login.autenticar');
});

/*
|--------------------------------------------------------------------------
| Rotas protegidas
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return redirect()->route('usuarios.index');
    })->name('dashboard');

    Route::resource('usuarios', UsuarioController::class);

    Route::post('/logout', [LoginController::class, 'sair'])
        ->name('logout');
});