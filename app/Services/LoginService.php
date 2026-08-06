<?php

namespace App\Services;

use Illuminate\Support\Facades\Auth;

class LoginService
{
    public function autenticar(string $email, string $senha): bool
    {
        return Auth::attempt([
            'email' => strtolower(trim($email)),

            // "password" representa a senha digitada.
            // O Model informa que a coluna real se chama "senha".
            'password' => $senha,
        ]);
    }

    public function sair(): void
    {
        Auth::logout();
    }
} 