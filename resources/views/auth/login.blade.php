<form method="POST" action="{{ route('login.autenticar') }}">
    @csrf

    <div>
        <label for="email">E-mail</label>

        <input
            type="email"
            id="email"
            name="email"
            value="{{ old('email') }}"
            required
        >

        @error('email')
            <p>{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="senha">Senha</label>

        <input
            type="password"
            id="senha"
            name="senha"
            required
        >

        @error('senha')
            <p>{{ $message }}</p>
        @enderror
    </div>

    <button type="submit">
        Entrar
    </button>
</form>