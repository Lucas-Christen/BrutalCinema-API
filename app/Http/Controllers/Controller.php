<?php

namespace App\Http\Controllers;

use App\Support\RespostaApi;
use Illuminate\Http\JsonResponse;

abstract class Controller
{
    protected function sucesso(mixed $data = null, string $mensagem = 'OK', int $status = 200): JsonResponse
    {
        return RespostaApi::sucesso($data, $mensagem, $status);
    }

    /**
     * @param  array<string, array<int, string>>  $erros
     */
    protected function erro(string $mensagem, int $status, array $erros = []): JsonResponse
    {
        return RespostaApi::erro($mensagem, $status, $erros);
    }
}
