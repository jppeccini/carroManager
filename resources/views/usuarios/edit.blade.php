@extends('layouts.app')

@section('titulo', 'Editar usuário')

@section('conteudo')
    <h1>Editar usuário</h1>

    <form
        method="POST"
        action="{{ route('usuarios.update', $usuario->id) }}"
    >
        @csrf
        @method('PUT')

        @include('usuarios._form')

        <button type="submit">
            Salvar alterações
        </button>
    </form>

    <a href="{{ route('usuarios.index') }}">
        Voltar
    </a>
@endsection