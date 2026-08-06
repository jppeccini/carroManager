<div>
    <label for="nome">Nome</label>

    <input
        id="nome"
        name="nome"
        type="text"
        value="{{ old('nome', $usuario->nome ?? '') }}"
        required
    >

    @error('nome')
        <p style="color: red">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="email">E-mail</label>

    <input
        id="email"
        name="email"
        type="email"
        value="{{ old('email', $usuario->email ?? '') }}"
        required
    >

    @error('email')
        <p style="color: red">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="senha">
        Senha

        @isset($usuario)
            — deixe vazia para manter a atual
        @endisset
    </label>

    <input
        id="senha"
        name="senha"
        type="password"
        @empty($usuario) required @endempty
    >

    @error('senha')
        <p style="color: red">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="senha_confirmation">
        Confirmar senha
    </label>

    <input
        id="senha_confirmation"
        name="senha_confirmation"
        type="password"
        @empty($usuario) required @endempty
    >
</div>