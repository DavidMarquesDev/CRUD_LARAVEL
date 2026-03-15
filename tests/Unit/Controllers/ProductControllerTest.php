<?php

declare(strict_types=1);

use App\Modules\Products\Controllers\Products\ProductController;
use App\Modules\Products\DTOs\Products\ProductData;
use App\Modules\Products\Models\Product;
use App\Modules\Products\Requests\Products\StoreProductRequest;
use App\Modules\Products\Requests\Products\UpdateProductRequest;
use App\Modules\Products\Services\Products\ProductService;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

it('index lista produtos com paginação', function (): void {
    $service = Mockery::mock(ProductService::class);
    $controller = new ProductController($service);

    $request = Request::create('/api/v1/products', 'GET', ['per_page' => 10]);

    $product = new Product([
        'company_id' => 1,
        'supplier_id' => 1,
        'name' => 'Processador Ryzen 5 5600',
        'sku' => 'RYZEN5600',
        'price' => '1099.90',
        'status' => 'active',
    ]);
    $product->id = 1;

    $service->shouldReceive('list')
        ->once()
        ->with(10)
        ->andReturn(new LengthAwarePaginator([$product], 1, 10, 1));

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

it('store cria produto com dto e retorna status 201', function (): void {
    $service = Mockery::mock(ProductService::class);
    $controller = new ProductController($service);

    $request = Mockery::mock(StoreProductRequest::class);
    $request->shouldReceive('validated')->once()->andReturn([
        'company_id' => 1,
        'supplier_id' => 1,
        'name' => 'HD Externo 1TB USB 3.0',
        'sku' => 'HD1TBUSB30',
        'price' => '349.90',
        'status' => 'active',
    ]);

    $product = new Product([
        'company_id' => 1,
        'supplier_id' => 1,
        'name' => 'HD Externo 1TB USB 3.0',
        'sku' => 'HD1TBUSB30',
        'price' => '349.90',
        'status' => 'active',
    ]);
    $product->id = 1;

    $service->shouldReceive('create')
        ->once()
        ->with(Mockery::on(function ($dto): bool {
            return $dto instanceof ProductData
                && $dto->companyId === 1
                && $dto->supplierId === 1
                && $dto->name === 'HD Externo 1TB USB 3.0';
        }))
        ->andReturn($product);

    $response = $controller->store($request);

    expect($response->getStatusCode())->toBe(201);
    $payload = $response->getData(true);
    expect($payload['success'])->toBeTrue();
    expect($payload['data']['id'])->toBe(1);
    expect($payload['data']['name'])->toBe('HD Externo 1TB USB 3.0');
});

it('show retorna produto por id', function (): void {
    $service = Mockery::mock(ProductService::class);
    $controller = new ProductController($service);

    $product = new Product([
        'company_id' => 1,
        'supplier_id' => 1,
        'name' => 'Pendrive 64GB USB 3.2',
        'sku' => 'PEN64USB32',
        'price' => '99.90',
        'status' => 'active',
    ]);
    $product->id = 1;

    $service->shouldReceive('show')->once()->with(1)->andReturn($product);

    $response = $controller->show(1);

    expect($response->getStatusCode())->toBe(200);
    $payload = $response->getData(true);
    expect($payload['success'])->toBeTrue();
    expect($payload['data']['id'])->toBe(1);
    expect($payload['data']['name'])->toBe('Pendrive 64GB USB 3.2');
});

it('update altera produto via dto', function (): void {
    $service = Mockery::mock(ProductService::class);
    $controller = new ProductController($service);

    $request = Mockery::mock(UpdateProductRequest::class);
    $request->shouldReceive('validated')->once()->andReturn([
        'company_id' => 1,
        'supplier_id' => 1,
        'name' => 'Processador Ryzen 7 5700X',
        'sku' => 'RYZEN75700X',
        'price' => '1499.90',
        'status' => 'active',
    ]);

    $product = new Product([
        'company_id' => 1,
        'supplier_id' => 1,
        'name' => 'Processador Ryzen 7 5700X',
        'sku' => 'RYZEN75700X',
        'price' => '1499.90',
        'status' => 'active',
    ]);
    $product->id = 1;

    $service->shouldReceive('update')
        ->once()
        ->with(
            1,
            Mockery::on(function ($dto): bool {
                return $dto instanceof ProductData
                    && $dto->name === 'Processador Ryzen 7 5700X'
                    && $dto->price === '1499.90';
            })
        )
        ->andReturn($product);

    $response = $controller->update($request, 1);

    expect($response->getStatusCode())->toBe(200);
    $payload = $response->getData(true);
    expect($payload['success'])->toBeTrue();
    expect($payload['data']['id'])->toBe(1);
    expect($payload['data']['name'])->toBe('Processador Ryzen 7 5700X');
});

it('destroy remove produto e retorna mensagem de sucesso', function (): void {
    $service = Mockery::mock(ProductService::class);
    $controller = new ProductController($service);

    $service->shouldReceive('delete')->once()->with(1);

    $response = $controller->destroy(1);

    expect($response->getStatusCode())->toBe(200);
    expect($response->getData(true))
        ->toMatchArray([
            'success' => true,
            'message' => 'Product removed successfully.',
        ]);
});
