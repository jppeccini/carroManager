<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Usuario extends Authenticatable
{
    use SoftDeletes;

    protected $table = 'usuarios';

    protected $fillable = [
        'nome',
        'email',
        'senha',
    ];

    protected $hidden = [
        'senha',
    ];

    /**
     * Indica ao sistema de autenticação que o hash da senha está em "senha".
     */
    protected $authPasswordName = 'senha';

    /**
     * O MVP não possui a coluna remember_token nem o recurso "lembrar-me".
     */
    protected $rememberTokenName = null;

    /**
     * Converte senhas em texto puro para hash antes de persistir no banco.
     */
    protected function casts(): array
    {
        return [
            'senha' => 'hashed',
            'deleted_at' => 'datetime',
        ];
    }

    /**
     * Permite acessar os veículos vinculados a este usuário pela tabela pivô.
     */
    public function veiculos(): BelongsToMany
    {
        return $this->belongsToMany(
            Veiculo::class,
            'carros_vinculados',
            'usuario_id',
            'veiculo_id',
        );
    }
}
