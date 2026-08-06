@extends('layouts.app')

@section('titulo', 'Cadastrar usuário')

@section('conteudo')
    <h1>Cadastrar usuário</h1>

    <form method="POST" action="{{ route('usuarios.store') }}">
        @csrf

        @include('usuarios._form')

        <button type="submit">
            Cadastrar
        </button>
    </form>

    <a href="{{ route('usuarios.index') }}">
        Voltar
    </a>
@endsection