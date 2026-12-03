<?php

namespace App\Http\Requests;

use App\Models\Sessao;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Cadastro (POST) e atualização (PUT) de sessão. O término é calculado no controller.
 */
class SessaoRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'filme_id' => ['required', 'integer', Rule::exists('filmes', 'id')->where('ativo', true)],
            'sala_id' => ['required', 'integer', Rule::exists('salas', 'id')->where('ativo', true)],
            'inicio' => ['required', 'date_format:Y-m-d H:i', 'after:now'],
            'preco' => ['required', 'numeric', 'between:0.01,999999.99'],
            'idioma' => ['required', 'string', Rule::in(Sessao::IDIOMAS)],
        ];
    }

    public function messages(): array
    {
        return ['inicio.after' => 'O início deve ser uma data futura.'];
    }
}
