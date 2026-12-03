<?php

namespace App\Http\Controllers;

use App\Http\Requests\FilmeRequest;
use App\Models\Filme;
use App\Models\Sessao;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FilmeController extends Controller
{
    /** Lista os filmes. Filtro opcional: ?ativo=1 */
    public function index(Request $request): JsonResponse
    {
        $filmes = Filme::query()
            ->when($request->has('ativo'), fn ($q) => $q->where('ativo', $request->boolean('ativo')))
            ->orderBy('titulo')
            ->get();

        return $this->sucesso($filmes);
    }

    public function store(FilmeRequest $request): JsonResponse
    {
        $filme = Filme::create($request->validated());

        return $this->sucesso($filme->refresh(), 'Filme cadastrado.', 201);
    }

    public function show(Filme $filme): JsonResponse
    {
        return $this->sucesso($filme->loadCount('sessoes'));
    }

    /**
     * Atualiza o filme. Se a duração mudar, recalcula o término das sessões futuras
     * e bloqueia a alteração caso alguma passe a invadir a sessão seguinte da sala.
     */
    public function update(FilmeRequest $request, Filme $filme): JsonResponse
    {
        $dados = $request->validated();
        $futuras = $filme->sessoes()->futuras()->get();

        if (($dados['ativo'] ?? true) === false && $futuras->isNotEmpty()) {
            return $this->erro('Não é possível desativar: o filme possui sessões futuras agendadas.', 409);
        }

        foreach ($futuras as $sessao) {
            $sessao->fim = Sessao::calcularFim($sessao->inicio, $dados['duracao_min']);
            $conflito = Sessao::conflitantes($sessao->sala_id, $sessao->inicio, $sessao->fim, $sessao->id)->with('filme')->first();

            if ($conflito !== null) {
                return $this->erro(sprintf(
                    'Esta duração causaria conflito na sessão de %s com "%s", às %s.',
                    $sessao->inicio->format('d/m/Y H:i'),
                    $conflito->filme->titulo,
                    $conflito->inicio->format('H:i')
                ), 409);
            }
        }

        DB::transaction(function () use ($filme, $dados, $futuras) {
            $filme->update($dados);
            $futuras->each->save();
        });

        return $this->sucesso($filme->refresh(), 'Filme atualizado.');
    }

    /** Remove o filme. Com sessões vinculadas, a remoção é bloqueada para preservar o histórico. */
    public function destroy(Filme $filme): JsonResponse
    {
        if ($filme->sessoes()->exists()) {
            return $this->erro('Não é possível remover: o filme possui sessões. Desative-o com PUT e "ativo": false.', 409);
        }

        $filme->delete();

        return $this->sucesso(null, 'Filme removido.');
    }
}
