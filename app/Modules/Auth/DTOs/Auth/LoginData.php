<?php
declare(strict_types=1);

namespace App\Modules\Auth\DTOs\Auth;

final class LoginData
{
    public function __construct(
        public readonly string $email,
        public readonly string $password,
    ) {
    }
}
