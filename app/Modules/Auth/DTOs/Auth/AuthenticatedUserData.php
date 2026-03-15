<?php

declare(strict_types=1);

namespace App\Modules\Auth\DTOs\Auth;

final readonly class AuthenticatedUserData
{
    public function __construct(
        public int $id,
        public string $name,
        public string $email,
        public ?int $tokenId,
    ) {}

    public static function fromArray(array $attributes): self
    {
        return new self(
            id: (int) $attributes['id'],
            name: (string) $attributes['name'],
            email: (string) $attributes['email'],
            tokenId: isset($attributes['token_id']) ? (int) $attributes['token_id'] : null,
        );
    }
}
