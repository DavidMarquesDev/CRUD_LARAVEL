<?php
declare(strict_types=1);

namespace App\Modules\Products\DTOs\Products;

final class ProductData
{
    public function __construct(
        public readonly int $companyId,
        public readonly ?int $supplierId,
        public readonly string $name,
        public readonly string $sku,
        public readonly string $price,
        public readonly string $status,
    ) {
    }

    public static function fromArray(array $payload): self
    {
        return new self(
            companyId: (int) $payload['company_id'],
            supplierId: isset($payload['supplier_id']) ? (int) $payload['supplier_id'] : null,
            name: (string) $payload['name'],
            sku: (string) $payload['sku'],
            price: (string) $payload['price'],
            status: (string) $payload['status'],
        );
    }

    public function toArray(): array
    {
        return [
            'company_id' => $this->companyId,
            'supplier_id' => $this->supplierId,
            'name' => $this->name,
            'sku' => $this->sku,
            'price' => $this->price,
            'status' => $this->status,
        ];
    }
}
