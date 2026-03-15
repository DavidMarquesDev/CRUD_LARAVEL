<?php
declare(strict_types=1);

use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function (): void {
    require __DIR__.'/modules/auth.php';
    require __DIR__.'/modules/home.php';
    require __DIR__.'/modules/customers.php';
    require __DIR__.'/modules/suppliers.php';
    require __DIR__.'/modules/companies.php';
    require __DIR__.'/modules/products.php';
});
