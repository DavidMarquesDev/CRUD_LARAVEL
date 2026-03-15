<?php

declare(strict_types=1);

namespace App\Modules\Auth\Services\Auth;

use App\Models\User;
use App\Modules\Auth\DTOs\Auth\AuthenticatedUserData;
use App\Modules\Auth\DTOs\Auth\LoginData;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\PersonalAccessToken;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;

class AuthService
{
    /**
     * @var list<string>
     */
    private const DEFAULT_ABILITIES = [
        'companies.read',
        'companies.write',
        'customers.read',
        'customers.write',
        'suppliers.read',
        'suppliers.write',
        'products.read',
        'products.write',
        'docs.read',
    ];

    public function login(LoginData $dto): array
    {
        /** @var User|null $user */
        $user = User::query()
            ->select(['id', 'name', 'email', 'password'])
            ->where('email', $dto->email)
            ->first();

        if ($user === null || ! Hash::check($dto->password, $user->password)) {
            throw new UnauthorizedHttpException('', 'Credenciais inválidas.');
        }

        $token = $user->createToken('api-token', self::DEFAULT_ABILITIES)->plainTextToken;

        return [
            'token' => $token,
            'token_type' => 'Bearer',
            'abilities' => self::DEFAULT_ABILITIES,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ],
        ];
    }

    public function me(AuthenticatedUserData $dto): array
    {
        return [
            'id' => $dto->id,
            'name' => $dto->name,
            'email' => $dto->email,
        ];
    }

    public function logout(AuthenticatedUserData $dto): void
    {
        if ($dto->tokenId !== null) {
            PersonalAccessToken::query()
                ->whereKey($dto->tokenId)
                ->delete();
        }
    }
}
