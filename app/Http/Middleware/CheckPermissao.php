<?php
declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPermissao
{
    public function handle(Request $request, Closure $next, string $permissoes): Response
    {
        $usuario = $request->user();

        if ($usuario === null) {
            return new JsonResponse([
                'success' => false,
                'message' => 'Usuário não autenticado.',
            ], 401);
        }

        $listaPermissoes = array_filter(
            array_map('trim', preg_split('/[|,]/', $permissoes) ?: [])
        );

        foreach ($listaPermissoes as $permissao) {
            if ($usuario->tokenCan($permissao)) {
                return $next($request);
            }
        }

        return new JsonResponse([
            'success' => false,
            'message' => 'Você não possui permissão para acessar este recurso.',
        ], 403);
    }
}
