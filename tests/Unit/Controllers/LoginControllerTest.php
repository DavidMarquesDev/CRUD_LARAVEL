<?php

declare(strict_types=1);

use App\Modules\Auth\Controllers\Auth\LoginController;
use App\Modules\Auth\DTOs\Auth\AuthenticatedUserData;
use App\Modules\Auth\DTOs\Auth\LoginData;
use App\Modules\Auth\Requests\Auth\LoginRequest;
use App\Modules\Auth\Services\Auth\AuthService;
use Illuminate\Http\Request;

it('store retorna token e dados do usuário autenticado', function (): void {
    $service = Mockery::mock(AuthService::class);
    $controller = new LoginController($service);

    $request = Mockery::mock(LoginRequest::class);
    $request->shouldReceive('validated')->once()->andReturn([
        'email' => 'davidtherion412294@gmail.com',
        'password' => '123456',
    ]);

    $service->shouldReceive('login')
        ->once()
        ->with(Mockery::on(function ($dto): bool {
            return $dto instanceof LoginData
                && $dto->email === 'davidtherion412294@gmail.com'
                && $dto->password === '123456';
        }))
        ->andReturn([
            'token' => '1|token',
            'token_type' => 'Bearer',
            'abilities' => ['products.read'],
            'user' => [
                'id' => 1,
                'name' => 'David Gomes Marques',
                'email' => 'davidtherion412294@gmail.com',
            ],
        ]);

    $response = $controller->store($request);

    expect($response->getStatusCode())->toBe(200);
    $payload = $response->getData(true);
    expect($payload['success'])->toBeTrue();
    expect($payload['data']['token_type'])->toBe('Bearer');
    expect($payload['data']['user']['name'])->toBe('David Gomes Marques');
});

it('me retorna dados do usuário logado', function (): void {
    $service = Mockery::mock(AuthService::class);
    $controller = new LoginController($service);

    $request = Mockery::mock(Request::class);
    $request->shouldReceive('user')->once()->andReturn(new class
    {
        public int $id = 1;

        public string $name = 'David Gomes Marques';

        public string $email = 'davidtherion412294@gmail.com';

        public function currentAccessToken(): ?object
        {
            return (object) ['id' => 99];
        }
    });

    $service->shouldReceive('me')
        ->once()
        ->with(Mockery::on(function ($dto): bool {
            return $dto instanceof AuthenticatedUserData
                && $dto->id === 1
                && $dto->name === 'David Gomes Marques'
                && $dto->email === 'davidtherion412294@gmail.com'
                && $dto->tokenId === 99;
        }))
        ->andReturn([
            'id' => 1,
            'name' => 'David Gomes Marques',
            'email' => 'davidtherion412294@gmail.com',
        ]);

    $response = $controller->me($request);

    expect($response->getStatusCode())->toBe(200);
    $payload = $response->getData(true);
    expect($payload['success'])->toBeTrue();
    expect($payload['data']['id'])->toBe(1);
    expect($payload['data']['email'])->toBe('davidtherion412294@gmail.com');
});

it('destroy realiza logout e retorna confirmação', function (): void {
    $service = Mockery::mock(AuthService::class);
    $controller = new LoginController($service);

    $request = Mockery::mock(Request::class);
    $request->shouldReceive('user')->once()->andReturn(new class
    {
        public int $id = 1;

        public string $name = 'David Gomes Marques';

        public string $email = 'davidtherion412294@gmail.com';

        public function currentAccessToken(): ?object
        {
            return (object) ['id' => 101];
        }
    });

    $service->shouldReceive('logout')
        ->once()
        ->with(Mockery::on(function ($dto): bool {
            return $dto instanceof AuthenticatedUserData
                && $dto->id === 1
                && $dto->tokenId === 101;
        }));

    $response = $controller->destroy($request);

    expect($response->getStatusCode())->toBe(200);
    expect($response->getData(true))
        ->toMatchArray([
            'success' => true,
            'message' => 'Logout completed successfully.',
        ]);
});
