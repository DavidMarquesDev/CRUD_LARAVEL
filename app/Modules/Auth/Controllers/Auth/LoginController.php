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
 * 🔐 Controller de autenticação.
 *
 * Coordena os endpoints de login, leitura do usuário autenticado e logout.
 * Todas as regras de negócio são delegadas para AuthService.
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
     * @param  AuthService  $service  Authentication application service.
     *
     * @author David <github.com/DavidMarquesDev>
     */
    public function __construct(private readonly AuthService $service) {}

    /**
     * 🔑 Realiza login e emite token Sanctum.
     *
     * Valida as credenciais via FormRequest, autentica o usuário e retorna
     * token Bearer com as abilities disponíveis para consumo da API.
     *
     * ## 🔐 Regras de Acesso
     * - ✅ Endpoint público
     * - 🚦 Recomendado uso de rate limit por middleware de rota
     *
     * ## 📨 Payload Esperado
     * - `email` (string, obrigatório): e-mail do usuário
     * - `password` (string, obrigatório): senha do usuário
     *
     * ## 📥 Exemplo de Request
     * ```json
     * {
     *   "email": "admin@example.com",
     *   "password": "secret123"
     * }
     * ```
     *
     * ## 📋 Estrutura da Resposta
     * - `success` (boolean)
     * - `data` (object)
     *   - `token` (string)
     *   - `token_type` (string)
     *   - `abilities` (array<string>)
     *   - `user` (object)
     *
     * ### ✅ Sucesso (200 OK)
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
     * ### ❌ Não Autorizado (401 Unauthorized)
     * ```json
     * {"success": false, "message": "Invalid credentials."}
     * ```
     *
     * ### ❌ Erro de Validação (422 Unprocessable Entity)
     * ```json
     * {"message": "The given data was invalid.", "errors": {"email": ["The email field is required."]}}
     * ```
     *
     * @param  LoginRequest  $request  Validated authentication input.
     * @return JsonResponse JSON response containing token and user context.
     *
     * @throws UnauthorizedHttpException When credentials are invalid.
     *
     * @example POST /api/v1/auth/login
     * Request: {"email":"admin@example.com","password":"secret123"}
     * Response: {"success":true,"data":{"token":"1|...","token_type":"Bearer","abilities":["companies.read"],"user":{"id":1,"name":"Admin","email":"admin@example.com"}}}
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
     * 👤 Retorna os dados do usuário autenticado.
     *
     * Lê o contexto do token atual e devolve a identidade do usuário logado.
     *
     * ## 🔐 Regras de Acesso
     * - ✅ Requer autenticação via `Sanctum` (Bearer Token)
     *
     * ## 🔎 Parâmetros (request)
     * - Nenhum parâmetro de entrada além do token de autenticação
     *
     * ## 📋 Estrutura da Resposta
     * - `success` (boolean)
     * - `data` (object): informações do usuário autenticado
     *
     * ### ✅ Sucesso (200 OK)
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
     * ### ❌ Não Autenticado (401 Unauthorized)
     * ```json
     * {"message": "Unauthenticated."}
     * ```
     *
     * @param  Request  $request  Authenticated HTTP request.
     * @return JsonResponse JSON response with current user information.
     *
     * @example GET /api/v1/auth/me
     * Response: {"success":true,"data":{"id":1,"name":"Admin","email":"admin@example.com"}}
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
     * 🚪 Realiza logout do usuário autenticado.
     *
     * Revoga o token atual do usuário, invalidando novas requisições com esse
     * mesmo token.
     *
     * ## 🔐 Regras de Acesso
     * - ✅ Requer autenticação via `Sanctum` (Bearer Token)
     *
     * ## 📨 Payload Esperado
     * - Nenhum payload no corpo da requisição
     *
     * ## 📋 Estrutura da Resposta
     * - `success` (boolean)
     * - `message` (string)
     *
     * ### ✅ Sucesso (200 OK)
     * ```json
     * {
     *   "success": true,
     *   "message": "Logout completed successfully."
     * }
     * ```
     *
     * ### ❌ Não Autenticado (401 Unauthorized)
     * ```json
     * {"message": "Unauthenticated."}
     * ```
     *
     * @param  Request  $request  Authenticated HTTP request.
     * @return JsonResponse JSON response confirming logout operation.
     *
     * @example POST /api/v1/auth/logout
     * Response: {"success":true,"message":"Logout completed successfully."}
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
