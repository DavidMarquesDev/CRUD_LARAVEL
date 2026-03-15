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
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;

/**
 * Controller responsible for authentication endpoints.
 *
 * This controller only coordinates HTTP input and output for the authentication flow.
 * All business rules remain in the service layer.
 *
 * @tags Authentication
 *
 * @author David <github.com/DavidMarquesDev>
 */
class LoginController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @param AuthService $service Service that handles login, session introspection, and logout.
     *
     * @author David <github.com/DavidMarquesDev>
     */
    public function __construct(private readonly AuthService $service)
    {
    }

    /**
     * Authenticate a user and return a Sanctum access token.
     *
     * This endpoint validates credentials through a FormRequest, creates a token with
     * predefined abilities, and returns the authenticated user context.
     *
     * ## Access Rules
     * - Public endpoint.
     * - Rate limited by route middleware.
     *
     * ## Request Example
     * ```json
     * {
     *   "email": "admin@example.com",
     *   "password": "secret123"
     * }
     * ```
     *
     * ## Success Response (200 OK)
     * ```json
     * {
     *   "success": true,
     *   "data": {
     *     "token": "1|token-value",
     *     "token_type": "Bearer",
     *     "abilities": [
     *       "companies.read",
     *       "companies.write",
     *       "customers.read",
     *       "customers.write",
     *       "suppliers.read",
     *       "suppliers.write",
     *       "products.read",
     *       "products.write",
     *       "docs.read"
     *     ],
     *     "user": {
     *       "id": 1,
     *       "name": "Admin User",
     *       "email": "admin@example.com"
     *     }
     *   }
     * }
     * ```
     *
     * ## Error Responses
     * - 401 Unauthorized when credentials are invalid.
     * - 422 Unprocessable Entity when payload validation fails.
     *
     * @param LoginRequest $request Validated request containing user credentials.
     *
     * @throws UnauthorizedHttpException When credentials are invalid.
     *
     * @return JsonResponse JSON payload containing token data and authenticated user.
     *
     * @example POST /api/v1/auth/login
     *
     * @author David <github.com/DavidMarquesDev>
     */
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

    /**
     * Return authenticated user identity based on the current token.
     *
     * ## Access Rules
     * - Requires `auth:sanctum`.
     *
     * ## Success Response (200 OK)
     * ```json
     * {
     *   "success": true,
     *   "data": {
     *     "id": 1,
     *     "name": "Admin User",
     *     "email": "admin@example.com"
     *   }
     * }
     * ```
     *
     * @param Request $request Authenticated request context.
     *
     * @return JsonResponse JSON payload with current user profile data.
     *
     * @example GET /api/v1/auth/me
     *
     * @author David <github.com/DavidMarquesDev>
     */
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

    /**
     * Revoke the current access token for the authenticated user.
     *
     * ## Access Rules
     * - Requires `auth:sanctum`.
     *
     * ## Success Response (200 OK)
     * ```json
     * {
     *   "success": true,
     *   "message": "Logout completed successfully."
     * }
     * ```
     *
     * @param Request $request Authenticated request context.
     *
     * @return JsonResponse JSON payload confirming token revocation.
     *
     * @example POST /api/v1/auth/logout
     *
     * @author David <github.com/DavidMarquesDev>
     */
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
            'message' => 'Logout completed successfully.',
        ]);
    }
}
