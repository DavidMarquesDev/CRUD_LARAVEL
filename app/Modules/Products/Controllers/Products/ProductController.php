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

class ProductController extends Controller
{
    public function __construct(private readonly ProductService $service)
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
            'data' => ProductResource::collection($items->items()),
            'meta' => [
                'current_page' => $items->currentPage(),
                'last_page' => $items->lastPage(),
                'per_page' => $items->perPage(),
                'total' => $items->total(),
            ],
        ]);
    }

    public function store(StoreProductRequest $request): JsonResponse
    {
        $item = $this->service->create(ProductData::fromArray($request->validated()));

        return response()->json([
            'success' => true,
            'data' => new ProductResource($item),
        ], 201);
    }

    public function show(int $product): JsonResponse
    {
        $item = $this->service->show($product);

        return response()->json([
            'success' => true,
            'data' => new ProductResource($item),
        ]);
    }

    public function update(UpdateProductRequest $request, int $product): JsonResponse
    {
        $item = $this->service->update($product, ProductData::fromArray($request->validated()));

        return response()->json([
            'success' => true,
            'data' => new ProductResource($item),
        ]);
    }

    public function destroy(int $product): JsonResponse
    {
        $this->service->delete($product);

        return response()->json([
            'success' => true,
            'message' => 'Produto removido com sucesso.',
        ]);
    }
}
