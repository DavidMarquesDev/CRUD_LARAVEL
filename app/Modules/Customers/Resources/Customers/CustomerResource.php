<?php
declare(strict_types=1);

namespace App\Modules\Customers\Resources\Customers;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CustomerResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource->id,
            'company_id' => $this->resource->company_id,
            'name' => $this->resource->name,
            'document' => $this->resource->document,
            'email' => $this->resource->email,
            'phone' => $this->resource->phone,
            'status' => $this->resource->status,
            'created_at' => $this->resource->created_at,
            'updated_at' => $this->resource->updated_at,
        ];
    }
}
