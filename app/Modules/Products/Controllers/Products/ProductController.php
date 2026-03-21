<?php

declare(strict_types=1);

namespace App\Modules\Products\Controllers\Products;

use App\Http\Controllers\Controller;
use App\Modules\Products\DTOs\Products\ProductData;
use App\Modules\Products\Requests\Products\StoreProductRequest;
use App\Modules\Products\Requests\Products\UpdateProductRequest;
use App\Modules\Products\Resources\Products\ProductResource;
use App\Modules\Products\Services\Products\ProductService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * 📦 Controller de produtos.
 *
 * Coordena os endpoints HTTP de CRUD de produtos.
 * As regras de negócio são delegadas para ProductService.
 *
 * @tags Products
 *
 * @author David <github.com/DavidMarquesDev>
 */
class ProductController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @param  ProductService  $service  Product application service.
     *
     * @author David <github.com/DavidMarquesDev>
     */
    public function __construct(private readonly ProductService $service) {}

    /**
     * 📚 Lista produtos com paginação.
     *
     * Retorna uma lista paginada de produtos para consumo da interface e
     * integrações.
     *
     * ## 🔐 Regras de Acesso
     * - ✅ Requer autenticação via `Sanctum` (Bearer Token)
     *
     * ## 🔎 Parâmetros (query)
     * - `per_page` (integer, opcional, 1..100): tamanho da página
     *
     * ## 📋 Estrutura da Resposta
     * - `success` (boolean)
     * - `data` (array): lista de produtos
     * - `meta` (object): metadados de paginação
     *
     * ### ✅ Sucesso (200 OK)
     * ```json
     * {
     *   "success": true,
     *   "data": [
     *     {
     *       "id": 1,
     *       "name": "Notebook"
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
     * {"message": "The given data was invalid.", "errors": {"per_page": ["The per page field must be at least 1."]}}
     * ```
     *
     * @param  Request  $request  HTTP request containing pagination filters.
     * @return JsonResponse JSON response with paginated product collection.
     *
     * @example GET /api/v1/products?per_page=15
     * Response: {"success":true,"data":[{"id":1,"name":"Notebook"}],"meta":{"current_page":1,"last_page":1,"per_page":15,"total":1}}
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
            'data' => ProductResource::collection($items->items()),
            'meta' => [
                'current_page' => $items->currentPage(),
                'last_page' => $items->lastPage(),
                'per_page' => $items->perPage(),
                'total' => $items->total(),
            ],
        ]);
    }

    /**
     * ➕ Cria um novo produto.
     *
     * Cria um produto com base em payload validado por FormRequest.
     *
     * ## 🔐 Regras de Acesso
     * - ✅ Requer autenticação via `Sanctum` (Bearer Token)
     *
     * ## 📨 Payload Esperado
     * - Campos definidos em `StoreProductRequest`
     *
     * ## 📥 Exemplo de Request
     * ```json
     * {
     *   "name": "Notebook",
     *   "price": 4999.90
     * }
     * ```
     *
     * ## 📋 Estrutura da Resposta
     * - `success` (boolean)
     * - `data` (object): produto criado
     *
     * ### ✅ Sucesso (201 Created)
     * ```json
     * {
     *   "success": true,
     *   "data": {
     *     "id": 1,
     *     "name": "Notebook",
     *     "price": 4999.90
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
     * @param  StoreProductRequest  $request  Validated request with product payload.
     * @return JsonResponse JSON response with created product resource.
     *
     * @example POST /api/v1/products
     * Request: {"name":"Notebook","price":4999.90}
     * Response: {"success":true,"data":{"id":1,"name":"Notebook","price":4999.90}}
     *
     * @author David <github.com/DavidMarquesDev>
     */
    public function store(StoreProductRequest $request): JsonResponse
    {
        $item = $this->service->create(ProductData::fromArray($request->validated()));

        return response()->json([
            'success' => true,
            'data' => new ProductResource($item),
        ], 201);
    }

    /**
     * 🔎 Exibe um produto específico.
     *
     * Busca e retorna os detalhes de um produto pelo identificador recebido
     * na rota.
     *
     * ## 🔐 Regras de Acesso
     * - ✅ Requer autenticação via `Sanctum` (Bearer Token)
     *
     * ## 🔎 Parâmetros (route)
     * - `product` (integer, obrigatório): identificador do produto
     *
     * ## 📋 Estrutura da Resposta
     * - `success` (boolean)
     * - `data` (object): dados do produto
     *
     * ### ✅ Sucesso (200 OK)
     * ```json
     * {
     *   "success": true,
     *   "data": {
     *     "id": 1,
     *     "name": "Notebook"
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
     * {"success": false, "message": "Product not found."}
     * ```
     *
     * @param  int  $product  Product identifier.
     * @return JsonResponse JSON response with a single product resource.
     *
     * @example GET /api/v1/products/1
     * Response: {"success":true,"data":{"id":1,"name":"Notebook"}}
     *
     * @author David <github.com/DavidMarquesDev>
     */
    public function show(int $product): JsonResponse
    {
        $item = $this->service->show($product);

        return response()->json([
            'success' => true,
            'data' => new ProductResource($item),
        ]);
    }

    /**
     * ✏️ Atualiza um produto existente.
     *
     * Atualiza os campos permitidos do produto identificado na rota.
     *
     * ## 🔐 Regras de Acesso
     * - ✅ Requer autenticação via `Sanctum` (Bearer Token)
     *
     * ## 🔎 Parâmetros (route)
     * - `product` (integer, obrigatório): identificador do produto
     *
     * ## 📨 Payload Esperado
     * - Campos definidos em `UpdateProductRequest`
     *
     * ## 📥 Exemplo de Request
     * ```json
     * {
     *   "name": "Notebook Pro",
     *   "price": 5299.90
     * }
     * ```
     *
     * ## 📋 Estrutura da Resposta
     * - `success` (boolean)
     * - `data` (object): produto atualizado
     *
     * ### ✅ Sucesso (200 OK)
     * ```json
     * {
     *   "success": true,
     *   "data": {
     *     "id": 1,
     *     "name": "Notebook Pro",
     *     "price": 5299.90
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
     * {"success": false, "message": "Product not found."}
     * ```
     *
     * ### ❌ Erro de Validação (422 Unprocessable Entity)
     * ```json
     * {"message": "The given data was invalid.", "errors": {"price": ["The price field must be a number."]}}
     * ```
     *
     * @param  UpdateProductRequest  $request  Validated request with update payload.
     * @param  int  $product  Product identifier.
     * @return JsonResponse JSON response with updated product resource.
     *
     * @example PUT /api/v1/products/1
     * Request: {"name":"Notebook Pro","price":5299.90}
     * Response: {"success":true,"data":{"id":1,"name":"Notebook Pro","price":5299.90}}
     *
     * @author David <github.com/DavidMarquesDev>
     */
    public function update(UpdateProductRequest $request, int $product): JsonResponse
    {
        $item = $this->service->update($product, ProductData::fromArray($request->validated()));

        return response()->json([
            'success' => true,
            'data' => new ProductResource($item),
        ]);
    }

    /**
     * 🗑️ Remove um produto.
     *
     * Exclui o produto identificado na rota e retorna confirmação da operação.
     *
     * ## 🔐 Regras de Acesso
     * - ✅ Requer autenticação via `Sanctum` (Bearer Token)
     *
     * ## 🔎 Parâmetros (route)
     * - `product` (integer, obrigatório): identificador do produto
     *
     * ## 📋 Estrutura da Resposta
     * - `success` (boolean)
     * - `message` (string)
     *
     * ### ✅ Sucesso (200 OK)
     * ```json
     * {
     *   "success": true,
     *   "message": "Product removed successfully."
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
     * {"success": false, "message": "Product not found."}
     * ```
     *
     * @param  int  $product  Product identifier.
     * @return JsonResponse JSON response confirming deletion.
     *
     * @example DELETE /api/v1/products/1
     * Response: {"success":true,"message":"Product removed successfully."}
     *
     * @author David <github.com/DavidMarquesDev>
     */
    public function destroy(int $product): JsonResponse
    {
        $this->service->delete($product);

        return response()->json([
            'success' => true,
            'message' => 'Product removed successfully.',
        ]);
    }
}
