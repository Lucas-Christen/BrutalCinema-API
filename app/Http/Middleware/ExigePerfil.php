<?php

namespace App\Http\Middleware;

use App\Support\RespostaApi;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Libera a rota apenas para os perfis informados. Uso: ->middleware('perfil:admin,funcionario')
 */
class ExigePerfil
{
    public function handle(Request $request, Closure $next, string ...$perfis): Response
    {
        if (! $request->user()?->temPerfil(...$perfis)) {
            return RespostaApi::erro('Seu perfil não tem permissão para esta ação.', 403);
        }

        return $next($request);
    }
}
