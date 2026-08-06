@extends('layouts.app')

@section('titulo', 'Usuários')

@section('conteudo')
    <h1>Usuários</h1>

    <a href="{{ route('usuarios.create') }}">
        Cadastrar usuário
    </a>

    <table>
        <thead>
            <tr>
                <th>Nome</th>
                <th>E-mail</th>
                <th>Ações</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($usuarios as $usuario)
                <tr>
                    <td>{{ $usuario->nome }}</td>
                    <td>{{ $usuario->email }}</td>

                    <td>
                        <a href="{{ route('usuarios.show', $usuario->id) }}">
                            Visualizar
                        </a>

                        <a href="{{ route('usuarios.edit', $usuario->id) }}">
                            Editar
                        </a>

                        <form
                            method="POST"
                            action="{{ route('usuarios.destroy', $usuario->id) }}"
                            style="display: inline"
                        >
                            @csrf
                            @method('DELETE')

                            <button type="submit">
                                Excluir
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">
                        Nenhum usuário cadastrado.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection