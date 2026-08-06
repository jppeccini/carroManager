<?php

namespace App\Repositories;

use App\Models\Usuario;
use Illuminate\Database\Eloquent\Collection;

class UsuarioRepository
{
    public function listarTodos(): Collection
    {
        return Usuario::query()
            ->orderBy('nome')
            ->get();
    }

    public function buscarPorId(int $id): Usuario
    {
        return Usuario::query()->findOrFail($id);
    }

    public function criar(array $dados): Usuario
    {
        return Usuario::query()->create($dados);
    }

    public function atualizar(int $id, array $dados): Usuario
    {
        $usuario = $this->buscarPorId($id);

        $usuario->update($dados);

        return $usuario->refresh();
    }

    public function excluir(int $id): void
    {
        $usuario = $this->buscarPorId($id);

        $usuario->delete();
    }
}