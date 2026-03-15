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

class CompanyController extends Controller
{
    public function __construct(private readonly CompanyService $service)
    {
    }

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

    public function store(StoreCompanyRequest $request): JsonResponse
    {
        $item = $this->service->create(CompanyData::fromArray($request->validated()));

        return response()->json([
            'success' => true,
            'data' => new CompanyResource($item),
        ], 201);
    }

    public function show(int $company): JsonResponse
    {
        $item = $this->service->show($company);

        return response()->json([
            'success' => true,
            'data' => new CompanyResource($item),
        ]);
    }

    public function update(UpdateCompanyRequest $request, int $company): JsonResponse
    {
        $item = $this->service->update($company, CompanyData::fromArray($request->validated()));

        return response()->json([
            'success' => true,
            'data' => new CompanyResource($item),
        ]);
    }

    public function destroy(int $company): JsonResponse
    {
        $this->service->delete($company);

        return response()->json([
            'success' => true,
            'message' => 'Empresa removida com sucesso.',
        ]);
    }
}
