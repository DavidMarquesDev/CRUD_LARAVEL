<?php

declare(strict_types=1);

namespace App\Modules\Companies\Controllers\Companies;

use App\Http\Controllers\Controller;
use App\Modules\Companies\DTOs\Companies\CompanyData;
use App\Modules\Companies\Requests\Companies\StoreCompanyRequest;
use App\Modules\Companies\Requests\Companies\UpdateCompanyRequest;
use App\Modules\Companies\Resources\Companies\CompanyResource;
use App\Modules\Companies\Services\Companies\CompanyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * 🏢 Controller de empresas (Companies).
 *
 * Orquestra as requisições HTTP do módulo de empresas e delega as regras de
 * negócio para a camada de serviço.
 * Este controller não contém regra de negócio.
 *
 * @tags Companies
 *
 * @author David <github.com/DavidMarquesDev>
 */
class CompanyController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @param  CompanyService  $service  Company application service.
     *
     * @author David <github.com/DavidMarquesDev>
     */
    public function __construct(private readonly CompanyService $service) {}

    /**
     * 📚 Lista empresas com paginação.
     *
     * Retorna uma lista paginada de empresas com metadados de paginação.
     * Permite controlar o tamanho da página via query string.
     *
     * ## 🔐 Regras de Acesso
     * - ✅ Requer autenticação via `Sanctum` (Bearer Token)
     *
     * ## 🔎 Parâmetros (query)
     * - `per_page` (integer, opcional, 1..100): quantidade de itens por página
     *
     * ## 📋 Estrutura da Resposta
     * - `success` (boolean)
     * - `data` (array): lista de empresas
     * - `meta` (object): dados de paginação (`current_page`, `last_page`, `per_page`, `total`)
     *
     * ### ✅ Sucesso (200 OK)
     * ```json
     * {
     *   "success": true,
     *   "data": [
     *     {
     *       "id": 1,
     *       "name": "ACME LTDA"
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
     * {"success": false, "message": "Unauthenticated."}
     * ```
     *
     * ### ❌ Erro de Validação (422 Unprocessable Entity)
     * ```json
     * {"message": "The given data was invalid.", "errors": {"per_page": ["The per page field must be at least 1."]}}
     * ```
     *
     * @param  Request  $request  HTTP request containing pagination filters.
     * @return JsonResponse JSON response with paginated company collection.
     *
     * @example GET /api/v1/companies?per_page=15
     * Response: {"success":true,"data":[{"id":1,"name":"ACME"}],"meta":{"current_page":1,"last_page":1,"per_page":15,"total":1}}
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
            'data' => CompanyResource::collection($items->items()),
            'meta' => [
                'current_page' => $items->currentPage(),
                'last_page' => $items->lastPage(),
                'per_page' => $items->perPage(),
                'total' => $items->total(),
            ],
        ]);
    }

    /**
     * ➕ Cria uma nova empresa.
     *
     * Cria um registro de empresa a partir de payload validado por FormRequest.
     *
     * ## 🔐 Regras de Acesso
     * - ✅ Requer autenticação via `Sanctum` (Bearer Token)
     *
     * ## 📨 Payload Esperado
     * - Campos definidos em `StoreCompanyRequest`
     *
     * ## 📥 Exemplo de Request
     * ```json
     * {
     *   "name": "ACME LTDA",
     *   "email": "contato@acme.com"
     * }
     * ```
     *
     * ## 📋 Estrutura da Resposta
     * - `success` (boolean)
     * - `data` (object): empresa criada
     *
     * ### ✅ Sucesso (201 Created)
     * ```json
     * {
     *   "success": true,
     *   "data": {
     *     "id": 1,
     *     "name": "ACME LTDA",
     *     "email": "contato@acme.com"
     *   }
     * }
     * ```
     *
     * ### ❌ Não Autenticado (401 Unauthorized)
     * ```json
     * {"success": false, "message": "Unauthenticated."}
     * ```
     *
     * ### ❌ Erro de Validação (422 Unprocessable Entity)
     * ```json
     * {"message": "The given data was invalid.", "errors": {"name": ["The name field is required."]}}
     * ```
     *
     * @param  StoreCompanyRequest  $request  Validated request with company payload.
     * @return JsonResponse JSON response with created company resource.
     *
     * @example POST /api/v1/companies
     * Request: {"name":"ACME LTDA","email":"contato@acme.com"}
     * Response: {"success":true,"data":{"id":1,"name":"ACME LTDA","email":"contato@acme.com"}}
     *
     * @author David <github.com/DavidMarquesDev>
     */
    public function store(StoreCompanyRequest $request): JsonResponse
    {
        $item = $this->service->create(CompanyData::fromArray($request->validated()));

        return response()->json([
            'success' => true,
            'data' => new CompanyResource($item),
        ], 201);
    }

    /**
     * 🔎 Exibe os detalhes de uma empresa.
     *
     * Retorna os dados de uma empresa específica com base no identificador.
     *
     * ## 🔐 Regras de Acesso
     * - ✅ Requer autenticação via `Sanctum` (Bearer Token)
     *
     * ## 🔎 Parâmetros (route)
     * - `company` (integer, obrigatório): identificador da empresa
     *
     * ## 📋 Estrutura da Resposta
     * - `success` (boolean)
     * - `data` (object): empresa encontrada
     *
     * ### ✅ Sucesso (200 OK)
     * ```json
     * {
     *   "success": true,
     *   "data": {
     *     "id": 1,
     *     "name": "ACME LTDA"
     *   }
     * }
     * ```
     *
     * ### ❌ Não Autenticado (401 Unauthorized)
     * ```json
     * {"success": false, "message": "Unauthenticated."}
     * ```
     *
     * ### ❌ Não Encontrado (404 Not Found)
     * ```json
     * {"success": false, "message": "Company not found."}
     * ```
     *
     * @param  int  $company  Company identifier.
     * @return JsonResponse JSON response with a single company resource.
     *
     * @example GET /api/v1/companies/1
     * Response: {"success":true,"data":{"id":1,"name":"ACME LTDA"}}
     *
     * @author David <github.com/DavidMarquesDev>
     */
    public function show(int $company): JsonResponse
    {
        $item = $this->service->show($company);

        return response()->json([
            'success' => true,
            'data' => new CompanyResource($item),
        ]);
    }

    /**
     * ✏️ Atualiza uma empresa existente.
     *
     * Atualiza os campos permitidos da empresa identificada na rota.
     *
     * ## 🔐 Regras de Acesso
     * - ✅ Requer autenticação via `Sanctum` (Bearer Token)
     *
     * ## 🔎 Parâmetros (route)
     * - `company` (integer, obrigatório): identificador da empresa
     *
     * ## 📨 Payload Esperado
     * - Campos definidos em `UpdateCompanyRequest`
     *
     * ## 📥 Exemplo de Request
     * ```json
     * {
     *   "name": "ACME Group"
     * }
     * ```
     *
     * ## 📋 Estrutura da Resposta
     * - `success` (boolean)
     * - `data` (object): empresa atualizada
     *
     * ### ✅ Sucesso (200 OK)
     * ```json
     * {
     *   "success": true,
     *   "data": {
     *     "id": 1,
     *     "name": "ACME Group"
     *   }
     * }
     * ```
     *
     * ### ❌ Não Autenticado (401 Unauthorized)
     * ```json
     * {"success": false, "message": "Unauthenticated."}
     * ```
     *
     * ### ❌ Não Encontrado (404 Not Found)
     * ```json
     * {"success": false, "message": "Company not found."}
     * ```
     *
     * ### ❌ Erro de Validação (422 Unprocessable Entity)
     * ```json
     * {"message": "The given data was invalid.", "errors": {"name": ["The name field must be a string."]}}
     * ```
     *
     * @param  UpdateCompanyRequest  $request  Validated request with update payload.
     * @param  int  $company  Company identifier.
     * @return JsonResponse JSON response with updated company resource.
     *
     * @example PUT /api/v1/companies/1
     * Request: {"name":"ACME Group"}
     * Response: {"success":true,"data":{"id":1,"name":"ACME Group"}}
     *
     * @author David <github.com/DavidMarquesDev>
     */
    public function update(UpdateCompanyRequest $request, int $company): JsonResponse
    {
        $item = $this->service->update($company, CompanyData::fromArray($request->validated()));

        return response()->json([
            'success' => true,
            'data' => new CompanyResource($item),
        ]);
    }

    /**
     * 🗑️ Remove uma empresa.
     *
     * Exclui a empresa identificada na rota e retorna confirmação da operação.
     *
     * ## 🔐 Regras de Acesso
     * - ✅ Requer autenticação via `Sanctum` (Bearer Token)
     *
     * ## 🔎 Parâmetros (route)
     * - `company` (integer, obrigatório): identificador da empresa
     *
     * ## 📋 Estrutura da Resposta
     * - `success` (boolean)
     * - `message` (string)
     *
     * ### ✅ Sucesso (200 OK)
     * ```json
     * {
     *   "success": true,
     *   "message": "Company removed successfully."
     * }
     * ```
     *
     * ### ❌ Não Autenticado (401 Unauthorized)
     * ```json
     * {"success": false, "message": "Unauthenticated."}
     * ```
     *
     * ### ❌ Não Encontrado (404 Not Found)
     * ```json
     * {"success": false, "message": "Company not found."}
     * ```
     *
     * @param  int  $company  Company identifier.
     * @return JsonResponse JSON response confirming deletion.
     *
     * @example DELETE /api/v1/companies/1
     * Response: {"success":true,"message":"Company removed successfully."}
     *
     * @author David <github.com/DavidMarquesDev>
     */
    public function destroy(int $company): JsonResponse
    {
        $this->service->delete($company);

        return response()->json([
            'success' => true,
            'message' => 'Company removed successfully.',
        ]);
    }
}
