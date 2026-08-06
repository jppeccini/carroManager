<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('titulo', 'CarroManager')</title>
</head>
<body>

    @auth
        <nav>
            <a href="{{ route('usuarios.index') }}">
                Usuários
            </a>

            <span>
                Olá, {{ auth()->user()->nome }}
            </span>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit">
                    Sair
                </button>
            </form>
        </nav>
    @endauth

    @if (session('sucesso'))
        <p style="color: green">
            {{ session('sucesso') }}
        </p>
    @endif

    <main>
        @yield('conteudo')
    </main>

</body>
</html>