<?php

declare(strict_types=1);

namespace App\Modules\Customers\Controllers\Customers;

use App\Http\Controllers\Controller;
use App\Modules\Customers\DTOs\Customers\CustomerData;
use App\Modules\Customers\Requests\Customers\StoreCustomerRequest;
use App\Modules\Customers\Requests\Customers\UpdateCustomerRequest;
use App\Modules\Customers\Resources\Customers\CustomerResource;
use App\Modules\Customers\Services\Customers\CustomerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * 👥 Controller de clientes.
 *
 * Coordena os endpoints HTTP de CRUD de clientes.
 * As regras de negócio ficam centralizadas em CustomerService.
 *
 * @tags Customers
 *
 * @author David <github.com/DavidMarquesDev>
 */
class CustomerController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @param  CustomerService  $service  Customer application service.
     *
     * @author David <github.com/DavidMarquesDev>
     */
    public function __construct(private readonly CustomerService $service) {}

    /**
     * 📚 Lista clientes com paginação.
     *
     * Retorna uma coleção paginada de clientes para listagens e telas de
     * consulta.
     *
     * ## 🔐 Regras de Acesso
     * - ✅ Requer autenticação via `Sanctum` (Bearer Token)
     *
     * ## 🔎 Parâmetros (query)
     * - `per_page` (integer, opcional, 1..100): tamanho da página
     *
     * ## 📋 Estrutura da Resposta
     * - `success` (boolean)
     * - `data` (array): lista de clientes
     * - `meta` (object): metadados de paginação
     *
     * ### ✅ Sucesso (200 OK)
     * ```json
     * {
     *   "success": true,
     *   "data": [
     *     {
     *       "id": 1,
     *       "name": "John Doe"
     *     }
     *   ],
     *   "meta": {
     *     "current_page": 1,
     *     "last_page": 1,
     *     "per_page": 15,
     *     "total": 1
     *   }
     * }
     * ```
     *
     * ### ❌ Não Autenticado (401 Unauthorized)
     * ```json
     * {"message": "Unauthenticated."}
     * ```
     *
     * ### ❌ Erro de Validação (422 Unprocessable Entity)
     * ```json
     * {"message": "The given data was invalid.", "errors": {"per_page": ["The per page field must not be greater than 100."]}}
     * ```
     *
     * @param  Request  $request  HTTP request containing pagination filters.
     * @return JsonResponse JSON response with paginated customer collection.
     *
     * @example GET /api/v1/customers?per_page=15
     * Response: {"success":true,"data":[{"id":1,"name":"John Doe"}],"meta":{"current_page":1,"last_page":1,"per_page":15,"total":1}}
     *
     * @author David <github.com/DavidMarquesDev>
     */
    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $perPage = isset($validated['per_page']) ? (int) $validated['per_page'] : 15;
        $items = $this->service->list($perPage);

        return response()->json([
            'success' => true,
            'data' => CustomerResource::collection($items->items()),
            'meta' => [
                'current_page' => $items->currentPage(),
                'last_page' => $items->lastPage(),
                'per_page' => $items->perPage(),
                'total' => $items->total(),
            ],
        ]);
    }

    /**
     * ➕ Cria um novo cliente.
     *
     * Cria o cliente a partir de dados validados por FormRequest.
     *
     * ## 🔐 Regras de Acesso
     * - ✅ Requer autenticação via `Sanctum` (Bearer Token)
     *
     * ## 📨 Payload Esperado
     * - Campos definidos em `StoreCustomerRequest`
     *
     * ## 📥 Exemplo de Request
     * ```json
     * {
     *   "name": "John Doe",
     *   "email": "john@example.com"
     * }
     * ```
     *
     * ## 📋 Estrutura da Resposta
     * - `success` (boolean)
     * - `data` (object): cliente criado
     *
     * ### ✅ Sucesso (201 Created)
     * ```json
     * {
     *   "success": true,
     *   "data": {
     *     "id": 1,
     *     "name": "John Doe",
     *     "email": "john@example.com"
     *   }
     * }
     * ```
     *
     * ### ❌ Não Autenticado (401 Unauthorized)
     * ```json
     * {"message": "Unauthenticated."}
     * ```
     *
     * ### ❌ Erro de Validação (422 Unprocessable Entity)
     * ```json
     * {"message": "The given data was invalid.", "errors": {"email": ["The email must be a valid email address."]}}
     * ```
     *
     * @param  StoreCustomerRequest  $request  Validated request with customer payload.
     * @return JsonResponse JSON response with created customer resource.
     *
     * @example POST /api/v1/customers
     * Request: {"name":"John Doe","email":"john@example.com"}
     * Response: {"success":true,"data":{"id":1,"name":"John Doe","email":"john@example.com"}}
     *
     * @author David <github.com/DavidMarquesDev>
     */
    public function store(StoreCustomerRequest $request): JsonResponse
    {
        $item = $this->service->create(CustomerData::fromArray($request->validated()));

        return response()->json([
            'success' => true,
            'data' => new CustomerResource($item),
        ], 201);
    }

    /**
     * 🔎 Exibe os detalhes de um cliente.
     *
     * Busca o cliente pelo identificador da rota e devolve seus dados no padrão
     * de resposta da API.
     *
     * ## 🔐 Regras de Acesso
     * - ✅ Requer autenticação via `Sanctum` (Bearer Token)
     *
     * ## 🔎 Parâmetros (route)
     * - `customer` (integer, obrigatório): identificador do cliente
     *
     * ## 📋 Estrutura da Resposta
     * - `success` (boolean)
     * - `data` (object): cliente encontrado
     *
     * ### ✅ Sucesso (200 OK)
     * ```json
     * {
     *   "success": true,
     *   "data": {
     *     "id": 1,
     *     "name": "John Doe"
     *   }
     * }
     * ```
     *
     * ### ❌ Não Autenticado (401 Unauthorized)
     * ```json
     * {"message": "Unauthenticated."}
     * ```
     *
     * ### ❌ Não Encontrado (404 Not Found)
     * ```json
     * {"success": false, "message": "Customer not found."}
     * ```
     *
     * @param  int  $customer  Customer identifier.
     * @return JsonResponse JSON response with a single customer resource.
     *
     * @example GET /api/v1/customers/1
     * Response: {"success":true,"data":{"id":1,"name":"John Doe"}}
     *
     * @author David <github.com/DavidMarquesDev>
     */
    public function show(int $customer): JsonResponse
    {
        $item = $this->service->show($customer);

        return response()->json([
            'success' => true,
            'data' => new CustomerResource($item),
        ]);
    }

    /**
     * ✏️ Atualiza um cliente existente.
     *
     * Atualiza os dados permitidos do cliente identificado na rota.
     *
     * ## 🔐 Regras de Acesso
     * - ✅ Requer autenticação via `Sanctum` (Bearer Token)
     *
     * ## 🔎 Parâmetros (route)
     * - `customer` (integer, obrigatório): identificador do cliente
     *
     * ## 📨 Payload Esperado
     * - Campos definidos em `UpdateCustomerRequest`
     *
     * ## 📥 Exemplo de Request
     * ```json
     * {
     *   "name": "John Updated"
     * }
     * ```
     *
     * ## 📋 Estrutura da Resposta
     * - `success` (boolean)
     * - `data` (object): cliente atualizado
     *
     * ### ✅ Sucesso (200 OK)
     * ```json
     * {
     *   "success": true,
     *   "data": {
     *     "id": 1,
     *     "name": "John Updated"
     *   }
     * }
     * ```
     *
     * ### ❌ Não Autenticado (401 Unauthorized)
     * ```json
     * {"message": "Unauthenticated."}
     * ```
     *
     * ### ❌ Não Encontrado (404 Not Found)
     * ```json
     * {"success": false, "message": "Customer not found."}
     * ```
     *
     * ### ❌ Erro de Validação (422 Unprocessable Entity)
     * ```json
     * {"message": "The given data was invalid.", "errors": {"name": ["The name field must be a string."]}}
     * ```
     *
     * @param  UpdateCustomerRequest  $request  Validated request with update payload.
     * @param  int  $customer  Customer identifier.
     * @return JsonResponse JSON response with updated customer resource.
     *
     * @example PUT /api/v1/customers/1
     * Request: {"name":"John Updated"}
     * Response: {"success":true,"data":{"id":1,"name":"John Updated"}}
     *
     * @author David <github.com/DavidMarquesDev>
     */
    public function update(UpdateCustomerRequest $request, int $customer): JsonResponse
    {
        $item = $this->service->update($customer, CustomerData::fromArray($request->validated()));

        return response()->json([
            'success' => true,
            'data' => new CustomerResource($item),
        ]);
    }

    /**
     * 🗑️ Remove um cliente.
     *
     * Exclui o cliente identificado na rota e retorna confirmação.
     *
     * ## 🔐 Regras de Acesso
     * - ✅ Requer autenticação via `Sanctum` (Bearer Token)
     *
     * ## 🔎 Parâmetros (route)
     * - `customer` (integer, obrigatório): identificador do cliente
     *
     * ## 📋 Estrutura da Resposta
     * - `success` (boolean)
     * - `message` (string)
     *
     * ### ✅ Sucesso (200 OK)
     * ```json
     * {
     *   "success": true,
     *   "message": "Customer removed successfully."
     * }
     * ```
     *
     * ### ❌ Não Autenticado (401 Unauthorized)
     * ```json
     * {"message": "Unauthenticated."}
     * ```
     *
     * ### ❌ Não Encontrado (404 Not Found)
     * ```json
     * {"success": false, "message": "Customer not found."}
     * ```
     *
     * @param  int  $customer  Customer identifier.
     * @return JsonResponse JSON response confirming deletion.
     *
     * @example DELETE /api/v1/customers/1
     * Response: {"success":true,"message":"Customer removed successfully."}
     *
     * @author David <github.com/DavidMarquesDev>
     */
    public function destroy(int $customer): JsonResponse
    {
        $this->service->delete($customer);

        return response()->json([
            'success' => true,
            'message' => 'Customer removed successfully.',
        ]);
    }
}
