<?php
declare(strict_types=1);

namespace App\Modules\Companies\Models;

use App\Modules\Customers\Models\Customer;
use App\Modules\Products\Models\Product;
use App\Modules\Suppliers\Models\Supplier;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Company extends Model
{
    protected $fillable = [
        'name',
        'document',
        'email',
        'phone',
        'status',
    ];

    public function customers(): HasMany
    {
        return $this->hasMany(Customer::class);
    }

    public function suppliers(): HasMany
    {
        return $this->hasMany(Supplier::class);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
