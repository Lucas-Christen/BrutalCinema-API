<?php

namespace App\Http\Requests;

use App\Models\Filme;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Cadastro (POST) e atualização (PUT) de filme. O PUT envia o registro completo.
 */
class FilmeRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'titulo' => ['required', 'string', 'between:2,150'],
            'sinopse' => ['nullable', 'string', 'max:2000'],
            'duracao_min' => ['required', 'integer', 'between:1,600'],
            'classificacao' => ['required', 'string', Rule::in(Filme::CLASSIFICACOES)],
            'genero' => ['required', 'string', 'between:2,50'],
            // 1888 é o ano do primeiro filme da história
            'ano_lancamento' => ['nullable', 'integer', 'between:1888,'.(now()->year + 2)],
            'ativo' => ['sometimes', 'boolean'],
        ];
    }
}
