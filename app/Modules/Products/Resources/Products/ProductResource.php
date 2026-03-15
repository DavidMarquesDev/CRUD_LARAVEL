<?php
declare(strict_types=1);

namespace App\Modules\Products\Resources\Products;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource->id,
            'company_id' => $this->resource->company_id,
            'supplier_id' => $this->resource->supplier_id,
            'name' => $this->resource->name,
            'sku' => $this->resource->sku,
            'price' => $this->resource->price,
            'status' => $this->resource->status,
            'created_at' => $this->resource->created_at,
            'updated_at' => $this->resource->updated_at,
        ];
    }
}
