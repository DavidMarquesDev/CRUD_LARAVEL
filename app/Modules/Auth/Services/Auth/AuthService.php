<?php
declare(strict_types=1);

namespace App\Modules\Auth\Services\Auth;

use App\Models\User;
use App\Modules\Auth\DTOs\Auth\LoginData;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;

class AuthService
{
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

        $token = $user->createToken('api-token')->plainTextToken;

        return [
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ],
        ];
    }
}
