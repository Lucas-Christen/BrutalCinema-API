<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Um assento (fileira + número) vendido em uma sessão.
 */
#[Table('ingressos')]
#[Fillable(['sessao_id', 'user_id', 'fileira', 'numero', 'nome_cliente', 'cpf_cliente', 'tipo', 'valor_pago'])]
class Ingresso extends Model
{
    public const TIPOS = ['inteira', 'meia'];

    protected function casts(): array
    {
        return [
            'numero' => 'integer',
            'valor_pago' => 'decimal:2',
        ];
    }

    public function sessao(): BelongsTo
    {
        return $this->belongsTo(Sessao::class);
    }

    /** Cliente que comprou ou funcionário que vendeu no balcão. */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
