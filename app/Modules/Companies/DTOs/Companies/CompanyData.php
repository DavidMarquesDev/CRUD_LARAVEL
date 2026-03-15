<?php
declare(strict_types=1);

namespace App\Modules\Companies\DTOs\Companies;

final class CompanyData
{
    public function __construct(
        public readonly string $name,
        public readonly string $document,
        public readonly ?string $email,
        public readonly ?string $phone,
        public readonly string $status,
    ) {
    }

    public static function fromArray(array $payload): self
    {
        return new self(
            name: (string) $payload['name'],
            document: (string) $payload['document'],
            email: isset($payload['email']) ? (string) $payload['email'] : null,
            phone: isset($payload['phone']) ? (string) $payload['phone'] : null,
            status: (string) $payload['status'],
        );
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'document' => $this->document,
            'email' => $this->email,
            'phone' => $this->phone,
            'status' => $this->status,
        ];
    }
}
