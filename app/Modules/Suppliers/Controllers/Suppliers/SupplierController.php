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

class SupplierController extends Controller
{
    public function __construct(private readonly SupplierService $service)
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
            'data' => SupplierResource::collection($items->items()),
            'meta' => [
                'current_page' => $items->currentPage(),
                'last_page' => $items->lastPage(),
                'per_page' => $items->perPage(),
                'total' => $items->total(),
            ],
        ]);
    }

    public function store(StoreSupplierRequest $request): JsonResponse
    {
        $item = $this->service->create(SupplierData::fromArray($request->validated()));

        return response()->json([
            'success' => true,
            'data' => new SupplierResource($item),
        ], 201);
    }

    public function show(int $supplier): JsonResponse
    {
        $item = $this->service->show($supplier);

        return response()->json([
            'success' => true,
            'data' => new SupplierResource($item),
        ]);
    }

    public function update(UpdateSupplierRequest $request, int $supplier): JsonResponse
    {
        $item = $this->service->update($supplier, SupplierData::fromArray($request->validated()));

        return response()->json([
            'success' => true,
            'data' => new SupplierResource($item),
        ]);
    }

    public function destroy(int $supplier): JsonResponse
    {
        $this->service->delete($supplier);

        return response()->json([
            'success' => true,
            'message' => 'Fornecedor removido com sucesso.',
        ]);
    }
}
