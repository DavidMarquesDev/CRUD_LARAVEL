<?php

declare(strict_types=1);

namespace App\Modules\Auth\Services\Auth;

use App\Models\User;
use App\Modules\Auth\DTOs\Auth\AuthenticatedUserData;
use App\Modules\Auth\DTOs\Auth\LoginData;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\PersonalAccessToken;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;

/**
 * Application service responsible for authentication business rules.
 *
 * This service manages login, authenticated user profile projection,
 * and token revocation actions.
 *
 * @author David <github.com/DavidMarquesDev>
 */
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

    /**
     * Authenticate credentials and return an access token payload.
     *
     * @param  LoginData  $dto  Authentication data transfer object.
     * @return array<string, mixed> Token payload with user identity and abilities.
     *
     * @throws UnauthorizedHttpException When email or password is invalid.
     *
     * @example
     * $payload = $service->login(new LoginData('admin@example.com', 'secret123'));
     *
     * @author David <github.com/DavidMarquesDev>
     */
    public function login(LoginData $dto): array
    {
        /** @var User|null $user */
        $user = User::query()
            ->select(['id', 'name', 'email', 'password'])
            ->where('email', $dto->email)
            ->first();

        if ($user === null || ! Hash::check($dto->password, $user->password)) {
            throw new UnauthorizedHttpException('', 'Invalid credentials.');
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

    /**
     * Build authenticated user profile output.
     *
     * @param  AuthenticatedUserData  $dto  Authenticated user context DTO.
     * @return array{id:int,name:string,email:string} Profile payload for API response.
     *
     * @example
     * $profile = $service->me($authenticatedUserData);
     *
     * @author David <github.com/DavidMarquesDev>
     */
    public function me(AuthenticatedUserData $dto): array
    {
        return [
            'id' => $dto->id,
            'name' => $dto->name,
            'email' => $dto->email,
        ];
    }

    /**
     * Revoke the current access token when token id is available.
     *
     * @param  AuthenticatedUserData  $dto  Authenticated user context DTO.
     *
     * @example
     * $service->logout($authenticatedUserData);
     *
     * @author David <github.com/DavidMarquesDev>
     */
    public function logout(AuthenticatedUserData $dto): void
    {
        if ($dto->tokenId !== null) {
            PersonalAccessToken::query()
                ->whereKey($dto->tokenId)
                ->delete();
        }
    }
}
