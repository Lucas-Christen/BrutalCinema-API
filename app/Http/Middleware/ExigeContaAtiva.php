<?php

namespace App\Http\Middleware;

use App\Support\RespostaApi;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Conta desativada perde o acesso na hora, mesmo com um token já emitido.
 */
class ExigeContaAtiva
{
    public function handle(Request $request, Closure $next): Response
    {
        $usuario = $request->user();

        if ($usuario !== null && ! $usuario->ativo) {
            $usuario->currentAccessToken()?->delete();

            return RespostaApi::erro('Conta desativada.', 403);
        }

        return $next($request);
    }
}
