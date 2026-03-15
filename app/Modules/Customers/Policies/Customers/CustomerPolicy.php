<?php
declare(strict_types=1);

namespace App\Modules\Customers\Policies\Customers;

use App\Models\User;
use App\Modules\Customers\Models\Customer;

class CustomerPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->tokenCan('customers.read');
    }

    public function view(User $user, Customer $customer): bool
    {
        return $user->tokenCan('customers.read');
    }

    public function create(User $user): bool
    {
        return $user->tokenCan('customers.write');
    }

    public function update(User $user, Customer $customer): bool
    {
        return $user->tokenCan('customers.write');
    }

    public function delete(User $user, Customer $customer): bool
    {
        return $user->tokenCan('customers.write');
    }
}
