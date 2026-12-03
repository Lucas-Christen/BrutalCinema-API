<?php

use App\Http\Middleware\ExigeContaAtiva;
use App\Http\Middleware\ExigePerfil;
use App\Support\RespostaApi;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'perfil' => ExigePerfil::class,
            'ativo' => ExigeContaAtiva::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        // Todos os erros da API seguem o mesmo padrão JSON de RespostaApi
        $ehApi = fn (Request $request) => $request->is('api/*');

        $exceptions->render(fn (ValidationException $e, Request $request) => $ehApi($request)
            ? RespostaApi::erro('Dados inválidos.', 422, $e->errors()) : null);

        $exceptions->render(fn (AuthenticationException $e, Request $request) => $ehApi($request)
            ? RespostaApi::erro('Não autenticado. Envie o token no cabeçalho Authorization: Bearer <token>.', 401) : null);

        $exceptions->render(fn (NotFoundHttpException $e, Request $request) => $ehApi($request)
            ? RespostaApi::erro('Recurso não encontrado.', 404) : null);

        $exceptions->render(fn (MethodNotAllowedHttpException $e, Request $request) => $ehApi($request)
            ? RespostaApi::erro('Método HTTP não permitido nesta rota.', 405) : null);

        $exceptions->render(fn (HttpExceptionInterface $e, Request $request) => $ehApi($request)
            ? RespostaApi::erro($e->getMessage() ?: 'Erro na requisição.', $e->getStatusCode()) : null);

        $exceptions->render(fn (Throwable $e, Request $request) => $ehApi($request)
            ? RespostaApi::erro(config('app.debug') ? $e->getMessage() : 'Erro interno no servidor.', 500) : null);
    })->create();
