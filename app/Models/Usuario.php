<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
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
     * Informa que o hash da senha está na coluna "senha".
     */
    protected $authPasswordName = 'senha';

    /**
     * O sistema não possui a opção "lembrar-me".
     */
    protected $rememberTokenName = null;

    /**
     * Converte a senha para hash antes de salvá-la.
     */
    protected function casts(): array
    {
        return [
            'senha' => 'hashed',
        ];
    }

    /**
     * Um usuário pode possuir vários veículos.
     */
    public function veiculos(): HasMany
    {
        return $this->hasMany(Veiculo::class);
    }
}