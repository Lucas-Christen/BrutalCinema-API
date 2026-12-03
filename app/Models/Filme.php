<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Table('filmes')]
#[Fillable(['titulo', 'sinopse', 'duracao_min', 'classificacao', 'genero', 'ano_lancamento', 'ativo'])]
class Filme extends Model
{
    public const CLASSIFICACOES = ['L', '10', '12', '14', '16', '18'];

    protected function casts(): array
    {
        return [
            'duracao_min' => 'integer',
            'ano_lancamento' => 'integer',
            'ativo' => 'boolean',
        ];
    }

    public function sessoes(): HasMany
    {
        return $this->hasMany(Sessao::class);
    }
}
