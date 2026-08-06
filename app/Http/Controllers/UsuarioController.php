<?php

namespace App\Http\Controllers;

use App\Services\UsuarioService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UsuarioController extends Controller
{
    public function __construct(
        private readonly UsuarioService $service
    ) {
    }

    public function index(): View
    {
        $usuarios = $this->service->listarTodos();

        return view('usuarios.index', compact('usuarios'));
    }

    public function create(): View
    {
        return view('usuarios.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:usuarios,email'],
            'senha' => ['required', 'string', 'min:8'],
        ]);

        $this->service->criar($dados);

        return redirect()
            ->route('usuarios.index')
            ->with('sucesso', 'Usuário cadastrado com sucesso.');
    }

    public function show(int $id): View
    {
        $usuario = $this->service->buscarPorId($id);

        return view('usuarios.show', compact('usuario'));
    }

    public function edit(int $id): View
    {
        $usuario = $this->service->buscarPorId($id);

        return view('usuarios.edit', compact('usuario'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                Rule::unique('usuarios', 'email')->ignore($id),
            ],
            'senha' => ['nullable', 'string', 'min:8'],
        ]);

        $this->service->atualizar($id, $dados);

        return redirect()
            ->route('usuarios.index')
            ->with('sucesso', 'Usuário atualizado com sucesso.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $this->service->excluir($id);

        return redirect()
            ->route('usuarios.index')
            ->with('sucesso', 'Usuário excluído com sucesso.');
    }
}