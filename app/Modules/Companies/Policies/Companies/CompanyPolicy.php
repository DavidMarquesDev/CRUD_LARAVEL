<?php
declare(strict_types=1);

namespace App\Modules\Companies\Policies\Companies;

use App\Models\User;
use App\Modules\Companies\Models\Company;

class CompanyPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->tokenCan('companies.read');
    }

    public function view(User $user, Company $company): bool
    {
        return $user->tokenCan('companies.read');
    }

    public function create(User $user): bool
    {
        return $user->tokenCan('companies.write');
    }

    public function update(User $user, Company $company): bool
    {
        return $user->tokenCan('companies.write');
    }

    public function delete(User $user, Company $company): bool
    {
        return $user->tokenCan('companies.write');
    }
}
