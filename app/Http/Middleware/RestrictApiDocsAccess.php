<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Laravel\Sanctum\PersonalAccessToken;
use Symfony\Component\HttpFoundation\Response;

class RestrictApiDocsAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        if (app()->isLocal()) {
            return $next($request);
        }

        $usuario = $request->user();

        if ($usuario !== null && $usuario->tokenCan('docs.read')) {
            return $next($request);
        }

        $bearerToken = $request->bearerToken();

        if ($bearerToken !== null) {
            $personalToken = PersonalAccessToken::findToken($bearerToken);

            if ($personalToken !== null && in_array('docs.read', $personalToken->abilities, true)) {
                return $next($request);
            }
        }

        if ($request->expectsJson()) {
            return new JsonResponse([
                'success' => false,
                'message' => 'Acesso não autorizado à documentação da API.',
            ], 403);
        }

        abort(403, 'Acesso não autorizado à documentação da API.');
    }
}
