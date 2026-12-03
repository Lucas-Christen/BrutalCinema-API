<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Cadastro público: toda conta criada por aqui recebe o perfil "cliente".
 */
class RegistroRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'between:2,100'],
            'email' => ['required', 'string', 'email', 'max:150', 'unique:users,email'],
            // Bcrypt considera só os primeiros 72 bytes da senha
            'password' => ['required', 'string', 'between:6,72', 'confirmed'],
        ];
    }
}
