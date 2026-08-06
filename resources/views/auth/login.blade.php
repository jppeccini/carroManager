@extends('layouts.app')

@section('titulo', 'Login')

@section('conteudo')
    <h1>Entrar</h1>

    <form method="POST" action="{{ route('login.autenticar') }}">
        @csrf

        <div>
            <label for="email">E-mail</label>

            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email') }}"
                required
                autofocus
            >

            @error('email')
                <p style="color: red">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="senha">Senha</label>

            <input
                id="senha"
                name="senha"
                type="password"
                required
            >

            @error('senha')
                <p style="color: red">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit">
            Entrar
        </button>
    </form>
@endsection