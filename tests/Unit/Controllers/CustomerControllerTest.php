<?php

declare(strict_types=1);

use App\Modules\Customers\Controllers\Customers\CustomerController;
use App\Modules\Customers\DTOs\Customers\CustomerData;
use App\Modules\Customers\Models\Customer;
use App\Modules\Customers\Requests\Customers\StoreCustomerRequest;
use App\Modules\Customers\Requests\Customers\UpdateCustomerRequest;
use App\Modules\Customers\Services\Customers\CustomerService;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

it('index lista clientes com paginação', function (): void {
    $service = Mockery::mock(CustomerService::class);
    $controller = new CustomerController($service);

    $request = Request::create('/api/v1/customers', 'GET', ['per_page' => 10]);

    $customer = new Customer([
        'company_id' => 1,
        'name' => 'Cliente Exemplo',
        'document' => '12345678901',
        'status' => 'active',
    ]);
    $customer->id = 1;

    $service->shouldReceive('list')
        ->once()
        ->with(10)
        ->andReturn(new LengthAwarePaginator([$customer], 1, 10, 1));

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

it('store cria cliente com dto e retorna status 201', function (): void {
    $service = Mockery::mock(CustomerService::class);
    $controller = new CustomerController($service);

    $request = Mockery::mock(StoreCustomerRequest::class);
    $request->shouldReceive('validated')->once()->andReturn([
        'company_id' => 1,
        'name' => 'Cliente Teste',
        'document' => '12345678901',
        'email' => 'cliente@teste.com',
        'phone' => '31999999999',
        'status' => 'active',
    ]);

    $customer = new Customer([
        'company_id' => 1,
        'name' => 'Cliente Teste',
        'document' => '12345678901',
        'email' => 'cliente@teste.com',
        'phone' => '31999999999',
        'status' => 'active',
    ]);
    $customer->id = 1;

    $service->shouldReceive('create')
        ->once()
        ->with(Mockery::on(function ($dto): bool {
            return $dto instanceof CustomerData
                && $dto->companyId === 1
                && $dto->name === 'Cliente Teste';
        }))
        ->andReturn($customer);

    $response = $controller->store($request);

    expect($response->getStatusCode())->toBe(201);
    $payload = $response->getData(true);
    expect($payload['success'])->toBeTrue();
    expect($payload['data']['id'])->toBe(1);
    expect($payload['data']['name'])->toBe('Cliente Teste');
});

it('show retorna cliente por id', function (): void {
    $service = Mockery::mock(CustomerService::class);
    $controller = new CustomerController($service);

    $customer = new Customer([
        'company_id' => 1,
        'name' => 'Cliente Teste',
        'document' => '12345678901',
        'status' => 'active',
    ]);
    $customer->id = 1;

    $service->shouldReceive('show')->once()->with(1)->andReturn($customer);

    $response = $controller->show(1);

    expect($response->getStatusCode())->toBe(200);
    $payload = $response->getData(true);
    expect($payload['success'])->toBeTrue();
    expect($payload['data']['id'])->toBe(1);
    expect($payload['data']['name'])->toBe('Cliente Teste');
});

it('update altera cliente via dto', function (): void {
    $service = Mockery::mock(CustomerService::class);
    $controller = new CustomerController($service);

    $request = Mockery::mock(UpdateCustomerRequest::class);
    $request->shouldReceive('validated')->once()->andReturn([
        'company_id' => 1,
        'name' => 'Cliente Atualizado',
        'document' => '12345678901',
        'email' => 'atualizado@teste.com',
        'phone' => '31988888888',
        'status' => 'active',
    ]);

    $customer = new Customer([
        'company_id' => 1,
        'name' => 'Cliente Atualizado',
        'document' => '12345678901',
        'email' => 'atualizado@teste.com',
        'phone' => '31988888888',
        'status' => 'active',
    ]);
    $customer->id = 1;

    $service->shouldReceive('update')
        ->once()
        ->with(
            1,
            Mockery::on(function ($dto): bool {
                return $dto instanceof CustomerData
                    && $dto->name === 'Cliente Atualizado'
                    && $dto->email === 'atualizado@teste.com';
            })
        )
        ->andReturn($customer);

    $response = $controller->update($request, 1);

    expect($response->getStatusCode())->toBe(200);
    $payload = $response->getData(true);
    expect($payload['success'])->toBeTrue();
    expect($payload['data']['id'])->toBe(1);
    expect($payload['data']['name'])->toBe('Cliente Atualizado');
});

it('destroy remove cliente e retorna mensagem de sucesso', function (): void {
    $service = Mockery::mock(CustomerService::class);
    $controller = new CustomerController($service);

    $service->shouldReceive('delete')->once()->with(1);

    $response = $controller->destroy(1);

    expect($response->getStatusCode())->toBe(200);
    expect($response->getData(true))
        ->toMatchArray([
            'success' => true,
            'message' => 'Customer removed successfully.',
        ]);
});
