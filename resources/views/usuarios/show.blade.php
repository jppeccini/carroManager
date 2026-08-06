@extends('layouts.app')

@section('titulo', 'Usuário')

@section('conteudo')
    <h1>{{ $usuario->nome }}</h1>

    <p>
        <strong>E-mail:</strong>
        {{ $usuario->email }}
    </p>

    <p>
        <strong>Cadastrado em:</strong>
        {{ $usuario->created_at->format('d/m/Y H:i') }}
    </p>

    <a href="{{ route('usuarios.edit', $usuario->id) }}">
        Editar
    </a>

    <a href="{{ route('usuarios.index') }}">
        Voltar
    </a>
@endsection