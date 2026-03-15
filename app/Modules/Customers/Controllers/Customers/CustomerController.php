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

class CustomerController extends Controller
{
    public function __construct(private readonly CustomerService $service)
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
            'data' => CustomerResource::collection($items->items()),
            'meta' => [
                'current_page' => $items->currentPage(),
                'last_page' => $items->lastPage(),
                'per_page' => $items->perPage(),
                'total' => $items->total(),
            ],
        ]);
    }

    public function store(StoreCustomerRequest $request): JsonResponse
    {
        $item = $this->service->create(CustomerData::fromArray($request->validated()));

        return response()->json([
            'success' => true,
            'data' => new CustomerResource($item),
        ], 201);
    }

    public function show(int $customer): JsonResponse
    {
        $item = $this->service->show($customer);

        return response()->json([
            'success' => true,
            'data' => new CustomerResource($item),
        ]);
    }

    public function update(UpdateCustomerRequest $request, int $customer): JsonResponse
    {
        $item = $this->service->update($customer, CustomerData::fromArray($request->validated()));

        return response()->json([
            'success' => true,
            'data' => new CustomerResource($item),
        ]);
    }

    public function destroy(int $customer): JsonResponse
    {
        $this->service->delete($customer);

        return response()->json([
            'success' => true,
            'message' => 'Cliente removido com sucesso.',
        ]);
    }
}
