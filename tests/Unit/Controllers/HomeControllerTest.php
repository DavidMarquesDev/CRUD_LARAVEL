<?php

declare(strict_types=1);

use App\Modules\Home\Controllers\Home\HomeController;
use App\Modules\Home\Services\Home\HomeService;

it('index retorna payload da home com status ok', function (): void {
    $service = Mockery::mock(HomeService::class);
    $controller = new HomeController($service);

    $service->shouldReceive('payload')
        ->once()
        ->andReturn([
            'name' => 'crud-vendas',
            'status' => 'ok',
            'version' => 'v1',
        ]);

    $response = $controller->index();

    expect($response->getStatusCode())->toBe(200);
    expect($response->getData(true))
        ->toMatchArray([
            'success' => true,
            'data' => [
                'name' => 'crud-vendas',
                'status' => 'ok',
                'version' => 'v1',
            ],
        ]);
});
