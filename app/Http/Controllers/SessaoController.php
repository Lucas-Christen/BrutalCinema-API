<?php

namespace App\Http\Controllers;

use App\Http\Requests\SessaoRequest;
use App\Models\Filme;
use App\Models\Sessao;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class SessaoController extends Controller
{
    /** Lista as sessões. Filtros opcionais: ?futuras=1, ?filme_id=, ?sala_id= */
    public function index(Request $request): JsonResponse
    {
        $sessoes = Sessao::with(['filme:id,titulo,duracao_min,classificacao', 'sala:id,nome,tipo,fileiras,assentos_por_fileira'])
            ->withCount('ingressos')
            ->when($request->boolean('futuras'), fn ($q) => $q->futuras())
            ->when($request->filled('filme_id'), fn ($q) => $q->where('filme_id', $request->integer('filme_id')))
            ->when($request->filled('sala_id'), fn ($q) => $q->where('sala_id', $request->integer('sala_id')))
            ->orderBy('inicio')
            ->get();

        return $this->sucesso($sessoes);
    }

    public function store(SessaoRequest $request): JsonResponse
    {
        [$dados, $conflito] = $this->preparar($request->validated());

        if ($conflito !== null) {
            return $this->erro($conflito, 409);
        }

        $sessao = Sessao::create($dados);

        return $this->sucesso($sessao->refresh()->load('filme', 'sala'), 'Sessão cadastrada.', 201);
    }

    public function show(Sessao $sessao): JsonResponse
    {
        return $this->sucesso($sessao->load('filme', 'sala')->loadCount('ingressos'));
    }

    /**
     * Atualiza a sessão. Sessão encerrada ou cancelada não pode ser alterada,
     * e sessão com ingressos vendidos não pode trocar de sala.
     */
    public function update(SessaoRequest $request, Sessao $sessao): JsonResponse
    {
        if (! $sessao->editavel()) {
            return $this->erro('Sessão encerrada ou cancelada não pode ser alterada.', 409);
        }

        $dadosValidados = $request->validated();

        if ((int) $dadosValidados['sala_id'] !== $sessao->sala_id && $sessao->ingressos()->exists()) {
            return $this->erro('Sessão com ingressos vendidos não pode trocar de sala.', 409);
        }

        [$dados, $conflito] = $this->preparar($dadosValidados, $sessao->id);

        if ($conflito !== null) {
            return $this->erro($conflito, 409);
        }

        $sessao->update($dados);

        return $this->sucesso($sessao->refresh()->load('filme', 'sala'), 'Sessão atualizada.');
    }

    /** Remove a sessão. Com ingressos vendidos, a remoção é bloqueada. */
    public function destroy(Sessao $sessao): JsonResponse
    {
        if ($sessao->ingressos()->exists()) {
            return $this->erro('Não é possível remover: a sessão possui ingressos vendidos.', 409);
        }

        $sessao->delete();

        return $this->sucesso(null, 'Sessão removida.');
    }

    /**
     * Mapa de assentos da sessão, gerado a partir das dimensões da sala.
     * Assentos não têm tabela própria: os ocupados são os ingressos vendidos.
     */
    public function assentos(Sessao $sessao): JsonResponse
    {
        $sala = $sessao->sala;
        $ocupados = $sessao->ingressos()->get(['fileira', 'numero'])
            ->map(fn ($i) => "{$i->fileira}-{$i->numero}")
            ->flip();

        $fileiras = [];
        for ($f = 1; $f <= $sala->fileiras; $f++) {
            $letra = chr(64 + $f);
            $assentos = [];
            for ($n = 1; $n <= $sala->assentos_por_fileira; $n++) {
                $assentos[] = ['codigo' => "{$letra}-{$n}", 'numero' => $n, 'ocupado' => $ocupados->has("{$letra}-{$n}")];
            }
            $fileiras[] = ['fileira' => $letra, 'assentos' => $assentos];
        }

        return $this->sucesso([
            'sessao_id' => $sessao->id,
            'venda_aberta' => $sessao->vendaAberta(),
            'capacidade' => $sala->capacidade,
            'ocupados' => $ocupados->count(),
            'livres' => $sala->capacidade - $ocupados->count(),
            'fileiras' => $fileiras,
        ]);
    }

    /**
     * Calcula o término e verifica sobreposição de horário na mesma sala.
     *
     * @return array{0: array<string, mixed>, 1: string|null} [dados prontos, mensagem de conflito]
     */
    private function preparar(array $dados, ?int $ignorarId = null): array
    {
        $filme = Filme::findOrFail($dados['filme_id']);
        $inicio = Carbon::createFromFormat('Y-m-d H:i', $dados['inicio'])->startOfMinute();
        $fim = Sessao::calcularFim($inicio, $filme->duracao_min);

        $conflito = Sessao::conflitantes($dados['sala_id'], $inicio, $fim, $ignorarId)->with('filme', 'sala')->first();

        $mensagem = $conflito === null ? null : sprintf(
            'Conflito na %s: "%s" ocupa das %s às %s (inclui %d min de limpeza).',
            $conflito->sala->nome,
            $conflito->filme->titulo,
            $conflito->inicio->format('H:i'),
            $conflito->fim->format('H:i'),
            Sessao::INTERVALO_LIMPEZA_MIN
        );

        return [[...$dados, 'inicio' => $inicio, 'fim' => $fim], $mensagem];
    }
}
