<?php

namespace App\Http\Requests;

use App\Models\Ingresso;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Compra (cliente) ou venda no balcão (admin e funcionário) de 1 a 10 assentos.
 * Cada assento chega como "A-5" (fileira-número).
 */
class IngressoRequest extends FormRequest
{
    public const MAX_ASSENTOS = 10;

    /** O CPF pode vir com máscara; só os dígitos são validados e gravados. */
    protected function prepareForValidation(): void
    {
        if (is_string($this->cpf_cliente)) {
            $this->merge(['cpf_cliente' => preg_replace('/\D/', '', $this->cpf_cliente)]);
        }
    }

    public function rules(): array
    {
        return [
            'sessao_id' => ['required', 'integer', 'exists:sessoes,id'],
            'assentos' => ['required', 'array', 'min:1', 'max:'.self::MAX_ASSENTOS],
            'assentos.*' => ['required', 'string', 'distinct', 'regex:/^[A-Z]-\d{1,2}$/'],
            'tipo' => ['required', 'string', Rule::in(Ingresso::TIPOS)],
            'cpf_cliente' => ['required', 'digits:11'],
            // No balcão o funcionário informa o nome; o cliente usa o nome da própria conta
            'nome_cliente' => [Rule::requiredIf(fn () => ! $this->user()->temPerfil('cliente')), 'nullable', 'string', 'between:2,100'],
        ];
    }
}
