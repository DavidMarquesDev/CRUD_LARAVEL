<?php
declare(strict_types=1);

namespace App\Providers;

use App\Modules\Companies\Models\Company;
use App\Modules\Companies\Policies\Companies\CompanyPolicy;
use App\Modules\Customers\Models\Customer;
use App\Modules\Customers\Policies\Customers\CustomerPolicy;
use App\Modules\Products\Models\Product;
use App\Modules\Products\Policies\Products\ProductPolicy;
use App\Modules\Suppliers\Models\Supplier;
use App\Modules\Suppliers\Policies\Suppliers\SupplierPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Company::class => CompanyPolicy::class,
        Customer::class => CustomerPolicy::class,
        Supplier::class => SupplierPolicy::class,
        Product::class => ProductPolicy::class,
    ];

    public function boot(): void
    {
        Gate::define('companies.read', fn ($user): bool => $user->tokenCan('companies.read'));
        Gate::define('companies.write', fn ($user): bool => $user->tokenCan('companies.write'));
        Gate::define('customers.read', fn ($user): bool => $user->tokenCan('customers.read'));
        Gate::define('customers.write', fn ($user): bool => $user->tokenCan('customers.write'));
        Gate::define('suppliers.read', fn ($user): bool => $user->tokenCan('suppliers.read'));
        Gate::define('suppliers.write', fn ($user): bool => $user->tokenCan('suppliers.write'));
        Gate::define('products.read', fn ($user): bool => $user->tokenCan('products.read'));
        Gate::define('products.write', fn ($user): bool => $user->tokenCan('products.write'));
        Gate::define('docs.read', fn ($user): bool => $user->tokenCan('docs.read'));
    }
}
