<?php

declare(strict_types=1);

namespace App\Modules\Auth\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Modules\Auth\DTOs\Auth\AuthenticatedUserData;
use App\Modules\Auth\DTOs\Auth\LoginData;
use App\Modules\Auth\Requests\Auth\LoginRequest;
use App\Modules\Auth\Services\Auth\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    public function __construct(private readonly AuthService $service) {}

    public function store(LoginRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $response = $this->service->login(
            new LoginData(
                email: (string) $validated['email'],
                password: (string) $validated['password'],
            )
        );

        return response()->json([
            'success' => true,
            'data' => $response,
        ]);
    }

    public function me(Request $request): JsonResponse
    {
        $user = $request->user();

        $response = $this->service->me(
            AuthenticatedUserData::fromArray([
                'id' => (int) $user->id,
                'name' => (string) $user->name,
                'email' => (string) $user->email,
                'token_id' => $user->currentAccessToken()?->id,
            ])
        );

        return response()->json([
            'success' => true,
            'data' => $response,
        ]);
    }

    public function destroy(Request $request): JsonResponse
    {
        $user = $request->user();

        $this->service->logout(
            AuthenticatedUserData::fromArray([
                'id' => (int) $user->id,
                'name' => (string) $user->name,
                'email' => (string) $user->email,
                'token_id' => $user->currentAccessToken()?->id,
            ])
        );

        return response()->json([
            'success' => true,
            'message' => 'Logout realizado com sucesso.',
        ]);
    }
}
