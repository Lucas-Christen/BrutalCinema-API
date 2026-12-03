<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Appends;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Table('salas')]
#[Fillable(['nome', 'fileiras', 'assentos_por_fileira', 'tipo', 'ativo'])]
#[Appends(['capacidade'])]
class Sala extends Model
{
    public const TIPOS = ['2D', '3D', 'IMAX'];

    protected function casts(): array
    {
        return [
            'fileiras' => 'integer',
            'assentos_por_fileira' => 'integer',
            'ativo' => 'boolean',
        ];
    }

    public function sessoes(): HasMany
    {
        return $this->hasMany(Sessao::class);
    }

    /** Capacidade calculada: fileiras x assentos por fileira. */
    protected function capacidade(): Attribute
    {
        return Attribute::get(fn () => $this->fileiras * $this->assentos_por_fileira);
    }
}
