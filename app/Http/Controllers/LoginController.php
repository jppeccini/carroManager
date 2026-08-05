<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function mostrarFormulario(): View
    {
        return view('auth.login');
    }

    public function autenticar(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'email' => ['required', 'email'],
            'senha' => ['required', 'string'],
        ]);

        $autenticou = Auth::attempt([
            'email' => $dados['email'],

            // O Auth espera a chave "password", mesmo que a
            // coluna no banco tenha o nome "senha".
            'password' => $dados['senha'],
        ]);

        if (! $autenticou) {
            return back()
                ->withErrors([
                    'email' => 'E-mail ou senha incorretos.',
                ])
                ->onlyInput('email');
        }

        // Gera um novo ID de sessão após o login.
        $request->session()->regenerate();

        return redirect()->intended('/dashboard');
    }

    public function sair(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}