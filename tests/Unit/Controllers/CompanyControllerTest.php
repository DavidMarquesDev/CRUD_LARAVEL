<?php

declare(strict_types=1);

use App\Modules\Companies\Controllers\Companies\CompanyController;
use App\Modules\Companies\DTOs\Companies\CompanyData;
use App\Modules\Companies\Models\Company;
use App\Modules\Companies\Requests\Companies\StoreCompanyRequest;
use App\Modules\Companies\Requests\Companies\UpdateCompanyRequest;
use App\Modules\Companies\Services\Companies\CompanyService;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

it('index lista empresas com metadados de paginação', function (): void {
    $service = Mockery::mock(CompanyService::class);
    $controller = new CompanyController($service);

    $request = Request::create('/api/v1/companies', 'GET', ['per_page' => 10]);

    $company = new Company([
        'name' => 'Pichau Informática',
        'document' => '12345678000199',
        'status' => 'active',
    ]);
    $company->id = 1;

    $service->shouldReceive('list')
        ->once()
        ->with(10)
        ->andReturn(new LengthAwarePaginator([$company], 1, 10, 1));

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

it('store cria empresa com dto e retorna status 201', function (): void {
    $service = Mockery::mock(CompanyService::class);
    $controller = new CompanyController($service);

    $request = Mockery::mock(StoreCompanyRequest::class);
    $request->shouldReceive('validated')->once()->andReturn([
        'name' => 'Pichau Informática',
        'document' => '12345678000199',
        'email' => 'contato@pichau.com.br',
        'phone' => '31999999999',
        'status' => 'active',
    ]);

    $company = new Company([
        'name' => 'Pichau Informática',
        'document' => '12345678000199',
        'email' => 'contato@pichau.com.br',
        'phone' => '31999999999',
        'status' => 'active',
    ]);
    $company->id = 1;

    $service->shouldReceive('create')
        ->once()
        ->with(Mockery::on(function ($dto): bool {
            return $dto instanceof CompanyData
                && $dto->name === 'Pichau Informática'
                && $dto->document === '12345678000199';
        }))
        ->andReturn($company);

    $response = $controller->store($request);

    expect($response->getStatusCode())->toBe(201);
    $payload = $response->getData(true);
    expect($payload['success'])->toBeTrue();
    expect($payload['data']['id'])->toBe(1);
    expect($payload['data']['name'])->toBe('Pichau Informática');
});

it('show retorna empresa por id', function (): void {
    $service = Mockery::mock(CompanyService::class);
    $controller = new CompanyController($service);

    $company = new Company([
        'name' => 'Pichau Informática',
        'document' => '12345678000199',
        'status' => 'active',
    ]);
    $company->id = 1;

    $service->shouldReceive('show')->once()->with(1)->andReturn($company);

    $response = $controller->show(1);

    expect($response->getStatusCode())->toBe(200);
    $payload = $response->getData(true);
    expect($payload['success'])->toBeTrue();
    expect($payload['data']['id'])->toBe(1);
    expect($payload['data']['name'])->toBe('Pichau Informática');
});

it('update altera empresa via dto', function (): void {
    $service = Mockery::mock(CompanyService::class);
    $controller = new CompanyController($service);

    $request = Mockery::mock(UpdateCompanyRequest::class);
    $request->shouldReceive('validated')->once()->andReturn([
        'name' => 'Pichau Tech',
        'document' => '12345678000199',
        'email' => 'vendas@pichau.com.br',
        'phone' => '31988888888',
        'status' => 'active',
    ]);

    $company = new Company([
        'name' => 'Pichau Tech',
        'document' => '12345678000199',
        'email' => 'vendas@pichau.com.br',
        'phone' => '31988888888',
        'status' => 'active',
    ]);
    $company->id = 1;

    $service->shouldReceive('update')
        ->once()
        ->with(
            1,
            Mockery::on(function ($dto): bool {
                return $dto instanceof CompanyData
                    && $dto->name === 'Pichau Tech'
                    && $dto->email === 'vendas@pichau.com.br';
            })
        )
        ->andReturn($company);

    $response = $controller->update($request, 1);

    expect($response->getStatusCode())->toBe(200);
    $payload = $response->getData(true);
    expect($payload['success'])->toBeTrue();
    expect($payload['data']['id'])->toBe(1);
    expect($payload['data']['name'])->toBe('Pichau Tech');
});

it('destroy remove empresa e retorna mensagem de sucesso', function (): void {
    $service = Mockery::mock(CompanyService::class);
    $controller = new CompanyController($service);

    $service->shouldReceive('delete')->once()->with(1);

    $response = $controller->destroy(1);

    expect($response->getStatusCode())->toBe(200);
    expect($response->getData(true))
        ->toMatchArray([
            'success' => true,
            'message' => 'Company removed successfully.',
        ]);
});
