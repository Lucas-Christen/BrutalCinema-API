<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegistroRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

/**
 * Autenticação por token (Laravel Sanctum).
 * O token retornado vai no cabeçalho: Authorization: Bearer <token>
 */
class AuthController extends Controller
{
    public function registrar(RegistroRequest $request): JsonResponse
    {
        $usuario = User::create([...$request->validated(), 'perfil' => 'cliente']);

        return $this->sucesso($this->comToken($usuario), 'Conta criada.', 201);
    }

    public function login(LoginRequest $request): JsonResponse
    {
        $usuario = User::where('email', $request->email)->first();

        // Mensagem genérica: não revela se o e-mail existe nem se a conta está inativa
        if ($usuario === null || ! $usuario->ativo || ! Hash::check($request->password, $usuario->password)) {
            return $this->erro('E-mail ou senha inválidos.', 401);
        }

        return $this->sucesso($this->comToken($usuario), 'Login realizado.');
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return $this->sucesso(null, 'Logout realizado. O token foi revogado.');
    }

    public function eu(Request $request): JsonResponse
    {
        return $this->sucesso($request->user());
    }

    /** @return array{usuario: User, token: string, tipo: string} */
    private function comToken(User $usuario): array
    {
        return [
            'usuario' => $usuario,
            'token' => $usuario->createToken('api')->plainTextToken,
            'tipo' => 'Bearer',
        ];
    }
}
