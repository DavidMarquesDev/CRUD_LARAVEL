<?php
declare(strict_types=1);

namespace App\Modules\Suppliers\Policies\Suppliers;

use App\Models\User;
use App\Modules\Suppliers\Models\Supplier;

class SupplierPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->tokenCan('suppliers.read');
    }

    public function view(User $user, Supplier $supplier): bool
    {
        return $user->tokenCan('suppliers.read');
    }

    public function create(User $user): bool
    {
        return $user->tokenCan('suppliers.write');
    }

    public function update(User $user, Supplier $supplier): bool
    {
        return $user->tokenCan('suppliers.write');
    }

    public function delete(User $user, Supplier $supplier): bool
    {
        return $user->tokenCan('suppliers.write');
    }
}
