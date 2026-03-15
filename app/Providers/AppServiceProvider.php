<?php

declare(strict_types=1);

namespace App\Providers;

use App\Modules\Companies\Repositories\Contracts\Companies\CompanyRepositoryInterface;
use App\Modules\Companies\Repositories\Eloquent\Companies\CompanyRepository;
use App\Modules\Customers\Repositories\Contracts\Customers\CustomerRepositoryInterface;
use App\Modules\Customers\Repositories\Eloquent\Customers\CustomerRepository;
use App\Modules\Products\Repositories\Contracts\Products\ProductRepositoryInterface;
use App\Modules\Products\Repositories\Eloquent\Products\ProductRepository;
use App\Modules\Suppliers\Repositories\Contracts\Suppliers\SupplierRepositoryInterface;
use App\Modules\Suppliers\Repositories\Eloquent\Suppliers\SupplierRepository;
use Dedoc\Scramble\Scramble;
use Dedoc\Scramble\Support\Generator\OpenApi;
use Dedoc\Scramble\Support\Generator\SecurityScheme;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(CompanyRepositoryInterface::class, CompanyRepository::class);
        $this->app->bind(CustomerRepositoryInterface::class, CustomerRepository::class);
        $this->app->bind(SupplierRepositoryInterface::class, SupplierRepository::class);
        $this->app->bind(ProductRepositoryInterface::class, ProductRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Scramble::configure()
            ->withDocumentTransformers(function (OpenApi $openApi): void {
                $openApi->secure(
                    SecurityScheme::http('bearer', 'bearer')
                );
            });
    }
}
