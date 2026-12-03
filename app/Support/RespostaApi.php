<?php

namespace App\Support;

use Illuminate\Http\JsonResponse;

/**
 * Padrão único das respostas da API.
 *
 * Sucesso: { "status": "success", "message": "...", "data": ... }
 * Erro:    { "status": "error", "message": "...", "errors": { campo: [mensagens] } }
 */
class RespostaApi
{
    public static function sucesso(mixed $data = null, string $mensagem = 'OK', int $status = 200): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'message' => $mensagem,
            'data' => $data,
        ], $status);
    }

    /**
     * @param  array<string, array<int, string>>  $erros
     */
    public static function erro(string $mensagem, int $status, array $erros = []): JsonResponse
    {
        $corpo = ['status' => 'error', 'message' => $mensagem];

        if ($erros !== []) {
            $corpo['errors'] = $erros;
        }

        return response()->json($corpo, $status);
    }
}
