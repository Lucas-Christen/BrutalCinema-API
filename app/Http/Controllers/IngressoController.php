<?php

namespace App\Http\Controllers;

use App\Http\Requests\IngressoRequest;
use App\Models\Ingresso;
use App\Models\Sessao;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Venda (balcão) e compra (cliente) de ingressos.
 */
class IngressoController extends Controller
{
    /** Admin e funcionário veem todos; o cliente vê só os seus. Filtro opcional: ?sessao_id= */
    public function index(Request $request): JsonResponse
    {
        $ingressos = $this->visiveis($request)
            ->with(['sessao:id,filme_id,sala_id,inicio,fim,status', 'sessao.filme:id,titulo', 'sessao.sala:id,nome', 'user:id,name'])
            ->when($request->filled('sessao_id'), fn ($q) => $q->where('sessao_id', $request->integer('sessao_id')))
            ->latest('id')
            ->get();

        return $this->sucesso($ingressos);
    }

    public function show(Request $request, int $ingresso): JsonResponse
    {
        $registro = $this->visiveis($request)->with('sessao.filme', 'sessao.sala', 'user:id,name')->findOrFail($ingresso);

        return $this->sucesso($registro);
    }

    /**
     * Vende vários assentos em uma única transação: se um falhar, nenhum é gravado.
     * O valor é calculado no servidor (meia-entrada = 50% do preço da sessão).
     */
    public function store(IngressoRequest $request): JsonResponse
    {
        $dados = $request->validated();
        $sessao = Sessao::with('sala')->findOrFail($dados['sessao_id']);

        if (! $sessao->vendaAberta()) {
            return $this->erro('Sessão indisponível para venda: cancelada ou já iniciada.', 409);
        }

        $assentos = [];
        foreach ($dados['assentos'] as $codigo) {
            [$fileira, $numero] = explode('-', $codigo);
            $numero = (int) $numero;

            if (ord($fileira) - 64 > $sessao->sala->fileiras || $numero < 1 || $numero > $sessao->sala->assentos_por_fileira) {
                return $this->erro('Dados inválidos.', 422, ['assentos' => ["Assento {$fileira}{$numero} fora dos limites da sala."]]);
            }
            $assentos[] = [$fileira, $numero];
        }

        $ocupados = $sessao->ingressos()
            ->where(function (Builder $q) use ($assentos) {
                foreach ($assentos as [$fileira, $numero]) {
                    $q->orWhere(fn ($sub) => $sub->where('fileira', $fileira)->where('numero', $numero));
                }
            })
            ->get(['fileira', 'numero'])
            ->map(fn ($i) => $i->fileira.$i->numero);

        if ($ocupados->isNotEmpty()) {
            return $this->erro('Assento já ocupado: '.$ocupados->join(', ').'.', 409);
        }

        $usuario = $request->user();
        $preco = (float) $sessao->preco;
        $base = [
            'sessao_id' => $sessao->id,
            'user_id' => $usuario->id,
            'nome_cliente' => $usuario->temPerfil('cliente') ? $usuario->name : $dados['nome_cliente'],
            'cpf_cliente' => $dados['cpf_cliente'],
            'tipo' => $dados['tipo'],
            'valor_pago' => $dados['tipo'] === 'meia' ? round($preco / 2, 2) : $preco,
        ];

        try {
            $vendidos = DB::transaction(fn () => collect($assentos)->map(
                fn ($a) => Ingresso::create([...$base, 'fileira' => $a[0], 'numero' => $a[1]])
            ));
        } catch (UniqueConstraintViolationException) {
            // Outro usuário comprou um dos assentos no mesmo instante
            return $this->erro('Um dos assentos acabou de ser vendido. Escolha novamente.', 409);
        }

        $mensagem = $vendidos->count() > 1 ? 'Ingressos vendidos.' : 'Ingresso vendido.';

        return $this->sucesso($vendidos->map->refresh(), $mensagem, 201);
    }

    /** Cancela o ingresso, o que libera o assento. Só antes do início da sessão. */
    public function destroy(Ingresso $ingresso): JsonResponse
    {
        if ($ingresso->sessao->iniciada()) {
            return $this->erro('Não é possível cancelar: a sessão já começou.', 409);
        }

        $ingresso->delete();

        return $this->sucesso(null, "Ingresso {$ingresso->fileira}{$ingresso->numero} cancelado. Assento liberado.");
    }

    /** @return Builder<Ingresso> */
    private function visiveis(Request $request): Builder
    {
        $usuario = $request->user();

        return Ingresso::query()->when($usuario->temPerfil('cliente'), fn ($q) => $q->where('user_id', $usuario->id));
    }
}
