<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Veiculo extends Model
{
    protected $table = 'veiculos';

    protected $fillable = [
        'placa',
        'ano',
        'chassi',
        'renavam',
        'km_rodados',
    ];

    protected $casts = [
        'ano' => 'integer',
        'km_rodados' => 'integer',
    ];

    
    public function manutencoes(): HasMany
    {
        return $this->hasMany(Manutencao::class);
    }

};