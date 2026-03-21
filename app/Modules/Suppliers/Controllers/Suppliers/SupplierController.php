<?php

declare(strict_types=1);

namespace App\Modules\Suppliers\Controllers\Suppliers;

use App\Http\Controllers\Controller;
use App\Modules\Suppliers\DTOs\Suppliers\SupplierData;
use App\Modules\Suppliers\Requests\Suppliers\StoreSupplierRequest;
use App\Modules\Suppliers\Requests\Suppliers\UpdateSupplierRequest;
use App\Modules\Suppliers\Resources\Suppliers\SupplierResource;
use App\Modules\Suppliers\Services\Suppliers\SupplierService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * 🏭 Controller de fornecedores.
 *
 * Coordena os endpoints HTTP de CRUD de fornecedores.
 * Regras de negócio permanecem na camada de serviços.
 *
 * @tags Suppliers
 *
 * @author David <github.com/DavidMarquesDev>
 */
class SupplierController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @param  SupplierService  $service  Supplier application service.
     *
     * @author David <github.com/DavidMarquesDev>
     */
    public function __construct(private readonly SupplierService $service) {}

    /**
     * 📚 Lista fornecedores com paginação.
     *
     * Retorna uma lista paginada de fornecedores para consulta e manutenção.
     *
     * ## 🔐 Regras de Acesso
     * - ✅ Requer autenticação via `Sanctum` (Bearer Token)
     *
     * ## 🔎 Parâmetros (query)
     * - `per_page` (integer, opcional, 1..100): tamanho da página
     *
     * ## 📋 Estrutura da Resposta
     * - `success` (boolean)
     * - `data` (array): lista de fornecedores
     * - `meta` (object): metadados de paginação
     *
     * ### ✅ Sucesso (200 OK)
     * ```json
     * {
     *   "success": true,
     *   "data": [
     *     {
     *       "id": 1,
     *       "name": "Global Supplies"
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
     * {"message": "The given data was invalid.", "errors": {"per_page": ["The per page field must be an integer."]}}
     * ```
     *
     * @param  Request  $request  HTTP request containing pagination filters.
     * @return JsonResponse JSON response with paginated supplier collection.
     *
     * @example GET /api/v1/suppliers?per_page=15
     * Response: {"success":true,"data":[{"id":1,"name":"Global Supplies"}],"meta":{"current_page":1,"last_page":1,"per_page":15,"total":1}}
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
            'data' => SupplierResource::collection($items->items()),
            'meta' => [
                'current_page' => $items->currentPage(),
                'last_page' => $items->lastPage(),
                'per_page' => $items->perPage(),
                'total' => $items->total(),
            ],
        ]);
    }

    /**
     * ➕ Cria um novo fornecedor.
     *
     * Cria um fornecedor com base em payload validado por FormRequest.
     *
     * ## 🔐 Regras de Acesso
     * - ✅ Requer autenticação via `Sanctum` (Bearer Token)
     *
     * ## 📨 Payload Esperado
     * - Campos definidos em `StoreSupplierRequest`
     *
     * ## 📥 Exemplo de Request
     * ```json
     * {
     *   "name": "Global Supplies",
     *   "email": "sales@global.com"
     * }
     * ```
     *
     * ## 📋 Estrutura da Resposta
     * - `success` (boolean)
     * - `data` (object): fornecedor criado
     *
     * ### ✅ Sucesso (201 Created)
     * ```json
     * {
     *   "success": true,
     *   "data": {
     *     "id": 1,
     *     "name": "Global Supplies",
     *     "email": "sales@global.com"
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
     * {"message": "The given data was invalid.", "errors": {"name": ["The name field is required."]}}
     * ```
     *
     * @param  StoreSupplierRequest  $request  Validated request with supplier payload.
     * @return JsonResponse JSON response with created supplier resource.
     *
     * @example POST /api/v1/suppliers
     * Request: {"name":"Global Supplies","email":"sales@global.com"}
     * Response: {"success":true,"data":{"id":1,"name":"Global Supplies","email":"sales@global.com"}}
     *
     * @author David <github.com/DavidMarquesDev>
     */
    public function store(StoreSupplierRequest $request): JsonResponse
    {
        $item = $this->service->create(SupplierData::fromArray($request->validated()));

        return response()->json([
            'success' => true,
            'data' => new SupplierResource($item),
        ], 201);
    }

    /**
     * 🔎 Exibe os detalhes de um fornecedor.
     *
     * Busca o fornecedor pelo identificador da rota.
     *
     * ## 🔐 Regras de Acesso
     * - ✅ Requer autenticação via `Sanctum` (Bearer Token)
     *
     * ## 🔎 Parâmetros (route)
     * - `supplier` (integer, obrigatório): identificador do fornecedor
     *
     * ## 📋 Estrutura da Resposta
     * - `success` (boolean)
     * - `data` (object): fornecedor encontrado
     *
     * ### ✅ Sucesso (200 OK)
     * ```json
     * {
     *   "success": true,
     *   "data": {
     *     "id": 1,
     *     "name": "Global Supplies"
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
     * {"success": false, "message": "Supplier not found."}
     * ```
     *
     * @param  int  $supplier  Supplier identifier.
     * @return JsonResponse JSON response with a single supplier resource.
     *
     * @example GET /api/v1/suppliers/1
     * Response: {"success":true,"data":{"id":1,"name":"Global Supplies"}}
     *
     * @author David <github.com/DavidMarquesDev>
     */
    public function show(int $supplier): JsonResponse
    {
        $item = $this->service->show($supplier);

        return response()->json([
            'success' => true,
            'data' => new SupplierResource($item),
        ]);
    }

    /**
     * ✏️ Atualiza um fornecedor existente.
     *
     * Atualiza os campos permitidos do fornecedor identificado na rota.
     *
     * ## 🔐 Regras de Acesso
     * - ✅ Requer autenticação via `Sanctum` (Bearer Token)
     *
     * ## 🔎 Parâmetros (route)
     * - `supplier` (integer, obrigatório): identificador do fornecedor
     *
     * ## 📨 Payload Esperado
     * - Campos definidos em `UpdateSupplierRequest`
     *
     * ## 📥 Exemplo de Request
     * ```json
     * {
     *   "name": "Global Supplies Inc."
     * }
     * ```
     *
     * ## 📋 Estrutura da Resposta
     * - `success` (boolean)
     * - `data` (object): fornecedor atualizado
     *
     * ### ✅ Sucesso (200 OK)
     * ```json
     * {
     *   "success": true,
     *   "data": {
     *     "id": 1,
     *     "name": "Global Supplies Inc."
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
     * {"success": false, "message": "Supplier not found."}
     * ```
     *
     * ### ❌ Erro de Validação (422 Unprocessable Entity)
     * ```json
     * {"message": "The given data was invalid.", "errors": {"email": ["The email must be a valid email address."]}}
     * ```
     *
     * @param  UpdateSupplierRequest  $request  Validated request with update payload.
     * @param  int  $supplier  Supplier identifier.
     * @return JsonResponse JSON response with updated supplier resource.
     *
     * @example PUT /api/v1/suppliers/1
     * Request: {"name":"Global Supplies Inc."}
     * Response: {"success":true,"data":{"id":1,"name":"Global Supplies Inc."}}
     *
     * @author David <github.com/DavidMarquesDev>
     */
    public function update(UpdateSupplierRequest $request, int $supplier): JsonResponse
    {
        $item = $this->service->update($supplier, SupplierData::fromArray($request->validated()));

        return response()->json([
            'success' => true,
            'data' => new SupplierResource($item),
        ]);
    }

    /**
     * 🗑️ Remove um fornecedor.
     *
     * Exclui o fornecedor identificado na rota e retorna confirmação.
     *
     * ## 🔐 Regras de Acesso
     * - ✅ Requer autenticação via `Sanctum` (Bearer Token)
     *
     * ## 🔎 Parâmetros (route)
     * - `supplier` (integer, obrigatório): identificador do fornecedor
     *
     * ## 📋 Estrutura da Resposta
     * - `success` (boolean)
     * - `message` (string)
     *
     * ### ✅ Sucesso (200 OK)
     * ```json
     * {
     *   "success": true,
     *   "message": "Supplier removed successfully."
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
     * {"success": false, "message": "Supplier not found."}
     * ```
     *
     * @param  int  $supplier  Supplier identifier.
     * @return JsonResponse JSON response confirming deletion.
     *
     * @example DELETE /api/v1/suppliers/1
     * Response: {"success":true,"message":"Supplier removed successfully."}
     *
     * @author David <github.com/DavidMarquesDev>
     */
    public function destroy(int $supplier): JsonResponse
    {
        $this->service->delete($supplier);

        return response()->json([
            'success' => true,
            'message' => 'Supplier removed successfully.',
        ]);
    }
}
