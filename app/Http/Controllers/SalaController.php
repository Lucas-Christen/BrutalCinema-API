<?php

namespace App\Http\Controllers;

use App\Http\Requests\SalaRequest;
use App\Models\Ingresso;
use App\Models\Sala;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SalaController extends Controller
{
    /** Lista as salas. Filtro opcional: ?ativo=1 */
    public function index(Request $request): JsonResponse
    {
        $salas = Sala::query()
            ->when($request->has('ativo'), fn ($q) => $q->where('ativo', $request->boolean('ativo')))
            ->orderBy('nome')
            ->get();

        return $this->sucesso($salas);
    }

    public function store(SalaRequest $request): JsonResponse
    {
        $sala = Sala::create($request->validated());

        return $this->sucesso($sala->refresh(), 'Sala cadastrada.', 201);
    }

    public function show(Sala $sala): JsonResponse
    {
        return $this->sucesso($sala->loadCount('sessoes'));
    }

    /**
     * Atualiza a sala. Não permite reduzi-la abaixo de um assento já vendido
     * em sessão futura, nem desativá-la com sessões futuras.
     */
    public function update(SalaRequest $request, Sala $sala): JsonResponse
    {
        $dados = $request->validated();

        if (($dados['ativo'] ?? true) === false && $sala->sessoes()->futuras()->exists()) {
            return $this->erro('Não é possível desativar: a sala possui sessões futuras agendadas.', 409);
        }

        $maior = Ingresso::query()
            ->whereHas('sessao', fn ($q) => $q->where('sala_id', $sala->id)->futuras())
            ->selectRaw('COALESCE(MAX(ORD(fileira) - 64), 0) AS fileira, COALESCE(MAX(numero), 0) AS numero')
            ->first();

        $erros = [];
        if ($dados['fileiras'] < $maior->fileira) {
            $erros['fileiras'] = ['Há ingresso vendido na fileira '.chr(64 + $maior->fileira).". Mínimo: {$maior->fileira} fileiras."];
        }
        if ($dados['assentos_por_fileira'] < $maior->numero) {
            $erros['assentos_por_fileira'] = ["Há ingresso vendido no assento {$maior->numero}. Mínimo: {$maior->numero} assentos por fileira."];
        }
        if ($erros !== []) {
            return $this->erro('Dados inválidos.', 422, $erros);
        }

        $sala->update($dados);

        return $this->sucesso($sala->refresh(), 'Sala atualizada.');
    }

    /** Remove a sala. Com sessões vinculadas, a remoção é bloqueada para preservar o histórico. */
    public function destroy(Sala $sala): JsonResponse
    {
        if ($sala->sessoes()->exists()) {
            return $this->erro('Não é possível remover: a sala possui sessões. Desative-a com PUT e "ativo": false.', 409);
        }

        $sala->delete();

        return $this->sucesso(null, 'Sala removida.');
    }
}
