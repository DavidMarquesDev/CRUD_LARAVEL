<?php
declare(strict_types=1);

namespace App\Modules\Auth\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Modules\Auth\DTOs\Auth\LoginData;
use App\Modules\Auth\Requests\Auth\LoginRequest;
use App\Modules\Auth\Services\Auth\AuthService;
use Illuminate\Http\JsonResponse;

class LoginController extends Controller
{
    public function __construct(private readonly AuthService $service)
    {
    }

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
}
