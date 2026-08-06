<?php

namespace App\Services;

use App\Models\Usuario;
use App\Repositories\UsuarioRepository;
use Illuminate\Database\Eloquent\Collection;

class UsuarioService
{
    public function __construct(
        private readonly UsuarioRepository $repository
    ) {
    }

    public function listarTodos(): Collection
    {
        return $this->repository->listarTodos();
    }

    public function buscarPorId(int $id): Usuario
    {
        return $this->repository->buscarPorId($id);
    }

    public function criar(array $dados): Usuario
    {
        $dados['nome'] = trim($dados['nome']);
        $dados['email'] = strtolower(trim($dados['email']));

        return $this->repository->criar($dados);
    }

    public function atualizar(int $id, array $dados): Usuario
    {
        $dados['nome'] = trim($dados['nome']);
        $dados['email'] = strtolower(trim($dados['email']));

        if (empty($dados['senha'])) {
            unset($dados['senha']);
        }

        return $this->repository->atualizar($id, $dados);
    }

    public function excluir(int $id): void
    {
        $this->repository->excluir($id);
    }
}