<?php

declare(strict_types=1);

use App\Modules\Suppliers\Controllers\Suppliers\SupplierController;
use App\Modules\Suppliers\DTOs\Suppliers\SupplierData;
use App\Modules\Suppliers\Models\Supplier;
use App\Modules\Suppliers\Requests\Suppliers\StoreSupplierRequest;
use App\Modules\Suppliers\Requests\Suppliers\UpdateSupplierRequest;
use App\Modules\Suppliers\Services\Suppliers\SupplierService;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

it('index lista fornecedores com paginação', function (): void {
    $service = Mockery::mock(SupplierService::class);
    $controller = new SupplierController($service);

    $request = Request::create('/api/v1/suppliers', 'GET', ['per_page' => 10]);

    $supplier = new Supplier([
        'company_id' => 1,
        'name' => 'Fornecedor Exemplo',
        'document' => '12345678000199',
        'status' => 'active',
    ]);
    $supplier->id = 1;

    $service->shouldReceive('list')
        ->once()
        ->with(10)
        ->andReturn(new LengthAwarePaginator([$supplier], 1, 10, 1));

    $response = $controller->index($request);

    expect($response->getStatusCode())->toBe(200);
    expect($response->getData(true))
        ->toMatchArray([
            'success' => true,
            'meta' => [
                'current_page' => 1,
                'last_page' => 1,
                'per_page' => 10,
                'total' => 1,
            ],
        ]);
});

it('store cria fornecedor com dto e retorna status 201', function (): void {
    $service = Mockery::mock(SupplierService::class);
    $controller = new SupplierController($service);

    $request = Mockery::mock(StoreSupplierRequest::class);
    $request->shouldReceive('validated')->once()->andReturn([
        'company_id' => 1,
        'name' => 'Fornecedor Tech',
        'document' => '12345678000199',
        'email' => 'fornecedor@tech.com',
        'phone' => '31999999999',
        'status' => 'active',
    ]);

    $supplier = new Supplier([
        'company_id' => 1,
        'name' => 'Fornecedor Tech',
        'document' => '12345678000199',
        'email' => 'fornecedor@tech.com',
        'phone' => '31999999999',
        'status' => 'active',
    ]);
    $supplier->id = 1;

    $service->shouldReceive('create')
        ->once()
        ->with(Mockery::on(function ($dto): bool {
            return $dto instanceof SupplierData
                && $dto->companyId === 1
                && $dto->name === 'Fornecedor Tech';
        }))
        ->andReturn($supplier);

    $response = $controller->store($request);

    expect($response->getStatusCode())->toBe(201);
    $payload = $response->getData(true);
    expect($payload['success'])->toBeTrue();
    expect($payload['data']['id'])->toBe(1);
    expect($payload['data']['name'])->toBe('Fornecedor Tech');
});

it('show retorna fornecedor por id', function (): void {
    $service = Mockery::mock(SupplierService::class);
    $controller = new SupplierController($service);

    $supplier = new Supplier([
        'company_id' => 1,
        'name' => 'Fornecedor Tech',
        'document' => '12345678000199',
        'status' => 'active',
    ]);
    $supplier->id = 1;

    $service->shouldReceive('show')->once()->with(1)->andReturn($supplier);

    $response = $controller->show(1);

    expect($response->getStatusCode())->toBe(200);
    $payload = $response->getData(true);
    expect($payload['success'])->toBeTrue();
    expect($payload['data']['id'])->toBe(1);
    expect($payload['data']['name'])->toBe('Fornecedor Tech');
});

it('update altera fornecedor via dto', function (): void {
    $service = Mockery::mock(SupplierService::class);
    $controller = new SupplierController($service);

    $request = Mockery::mock(UpdateSupplierRequest::class);
    $request->shouldReceive('validated')->once()->andReturn([
        'company_id' => 1,
        'name' => 'Fornecedor Atualizado',
        'document' => '12345678000199',
        'email' => 'atualizado@tech.com',
        'phone' => '31988888888',
        'status' => 'active',
    ]);

    $supplier = new Supplier([
        'company_id' => 1,
        'name' => 'Fornecedor Atualizado',
        'document' => '12345678000199',
        'email' => 'atualizado@tech.com',
        'phone' => '31988888888',
        'status' => 'active',
    ]);
    $supplier->id = 1;

    $service->shouldReceive('update')
        ->once()
        ->with(
            1,
            Mockery::on(function ($dto): bool {
                return $dto instanceof SupplierData
                    && $dto->name === 'Fornecedor Atualizado'
                    && $dto->email === 'atualizado@tech.com';
            })
        )
        ->andReturn($supplier);

    $response = $controller->update($request, 1);

    expect($response->getStatusCode())->toBe(200);
    $payload = $response->getData(true);
    expect($payload['success'])->toBeTrue();
    expect($payload['data']['id'])->toBe(1);
    expect($payload['data']['name'])->toBe('Fornecedor Atualizado');
});

it('destroy remove fornecedor e retorna mensagem de sucesso', function (): void {
    $service = Mockery::mock(SupplierService::class);
    $controller = new SupplierController($service);

    $service->shouldReceive('delete')->once()->with(1);

    $response = $controller->destroy(1);

    expect($response->getStatusCode())->toBe(200);
    expect($response->getData(true))
        ->toMatchArray([
            'success' => true,
            'message' => 'Supplier removed successfully.',
        ]);
});
