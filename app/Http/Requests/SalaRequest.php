<?php

namespace App\Http\Requests;

use App\Models\Sala;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Cadastro (POST) e atualização (PUT) de sala. Fileiras vão de A (1) até Z (26).
 */
class SalaRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'nome' => ['required', 'string', 'between:2,50', Rule::unique('salas', 'nome')->ignore($this->route('sala'))],
            'fileiras' => ['required', 'integer', 'between:1,26'],
            'assentos_por_fileira' => ['required', 'integer', 'between:1,50'],
            'tipo' => ['required', 'string', Rule::in(Sala::TIPOS)],
            'ativo' => ['sometimes', 'boolean'],
        ];
    }
}
