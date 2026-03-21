<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    public function handle(Request $request, Closure $next, string $permissions): Response
    {
        $user = $request->user();

        if ($user === null) {
            return new JsonResponse([
                'success' => false,
                'message' => 'User is not authenticated.',
            ], 401);
        }

        $permissionList = array_filter(
            array_map('trim', preg_split('/[|,]/', $permissions) ?: [])
        );

        foreach ($permissionList as $permission) {
            if ($user->tokenCan($permission)) {
                return $next($request);
            }
        }

        return new JsonResponse([
            'success' => false,
            'message' => 'You do not have permission to access this resource.',
        ], 403);
    }
}
