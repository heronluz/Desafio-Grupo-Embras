<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Publicidade extends Model
{
    protected $table = 'cad_publicidade';

    protected $fillable = [
        'titulo',
        'descricao',
        'imagem',
        'botao_link',
        'titulo_botao_link',
        'dt_inicio',
        'dt_fim',
        'encerrada_em',
    ];

    protected $casts = [
        'dt_inicio' => 'date',
        'dt_fim' => 'date',
        'encerrada_em' => 'datetime',
    ];

    public function estados()
    {
        return $this->belongsToMany(
            Estado::class,
            'cad_publicidade_estado',
            'id_publicidade',
            'id_estado'
        );
    }
}
