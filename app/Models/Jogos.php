<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jogos extends Model
{
    protected $table = 'jogos';

    protected $fillable = [
        'id_jogo',
        'palavra_secreta',
        'tamanho_palavra',
        'tentativas_maximas',
        'tentativas_realizadas',
        'encerrado',
        'venceu',
    ];
}
