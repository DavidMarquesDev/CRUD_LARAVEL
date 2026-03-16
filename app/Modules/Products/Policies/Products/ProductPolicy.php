<?php
declare(strict_types=1);

namespace App\Modules\Products\Policies\Products;

use App\Models\User;
use App\Modules\Products\Models\Product;

class ProductPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->tokenCan('products.read');
    }

    public function view(User $user, Product $product): bool
    {
        return $user->tokenCan('products.read');
    }

    public function create(User $user): bool
    {
        return $user->tokenCan('products.write');
    }

    public function update(User $user, Product $product): bool
    {
        return $user->tokenCan('products.write');
    }

    public function delete(User $user, Product $product): bool
    {
        return $user->tokenCan('products.write');
    }
}
