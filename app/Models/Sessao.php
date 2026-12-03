<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * Um filme exibido em uma sala em um horário.
 */
#[Table('sessoes')]
#[Fillable(['filme_id', 'sala_id', 'inicio', 'fim', 'preco', 'idioma', 'status'])]
class Sessao extends Model
{
    public const IDIOMAS = ['dublado', 'legendado'];

    /** Minutos reservados para limpeza da sala entre uma sessão e outra */
    public const INTERVALO_LIMPEZA_MIN = 15;

    protected function casts(): array
    {
        return [
            'inicio' => 'datetime:Y-m-d H:i:s',
            'fim' => 'datetime:Y-m-d H:i:s',
            'preco' => 'decimal:2',
        ];
    }

    public function filme(): BelongsTo
    {
        return $this->belongsTo(Filme::class);
    }

    public function sala(): BelongsTo
    {
        return $this->belongsTo(Sala::class);
    }

    public function ingressos(): HasMany
    {
        return $this->hasMany(Ingresso::class);
    }

    /** Término = início + duração do filme + intervalo de limpeza. */
    public static function calcularFim(Carbon $inicio, int $duracaoMin): Carbon
    {
        return $inicio->copy()->addMinutes($duracaoMin + self::INTERVALO_LIMPEZA_MIN);
    }

    /**
     * Sessões agendadas da sala cujo período se sobrepõe a [inicio, fim).
     */
    public function scopeConflitantes(Builder $query, int $salaId, Carbon $inicio, Carbon $fim, ?int $ignorarId = null): void
    {
        $query->where('sala_id', $salaId)
            ->where('status', 'agendada')
            ->where('inicio', '<', $fim)
            ->where('fim', '>', $inicio)
            ->when($ignorarId, fn (Builder $q) => $q->whereKeyNot($ignorarId));
    }

    public function scopeFuturas(Builder $query): void
    {
        $query->where('status', 'agendada')->where('inicio', '>', now());
    }

    public function iniciada(): bool
    {
        return $this->inicio->lte(now());
    }

    /** Sessão encerrada (já terminou) ou cancelada não pode mais ser alterada. */
    public function editavel(): bool
    {
        return $this->status === 'agendada' && $this->fim->gt(now());
    }

    /** Só é possível vender para sessão agendada e ainda não iniciada. */
    public function vendaAberta(): bool
    {
        return $this->status === 'agendada' && ! $this->iniciada();
    }
}
