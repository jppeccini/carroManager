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

    protected $authPasswordName = 'senha';

    protected $rememberTokenName = null;

    protected function casts(): array
    {
        return [
            'senha' => 'hashed',
        ];
    }

    public function veiculos(): HasMany
    {
        return $this->hasMany(Veiculo::class);
    }
}