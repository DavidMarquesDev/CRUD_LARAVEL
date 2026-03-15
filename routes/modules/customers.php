<?php
declare(strict_types=1);

use App\Modules\Customers\Controllers\Customers\CustomerController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum'])->group(function (): void {
    Route::get('/customers', [CustomerController::class, 'index'])->middleware('check.permissao:customers.read');
    Route::get('/customers/{customer}', [CustomerController::class, 'show'])->middleware('check.permissao:customers.read');
    Route::post('/customers', [CustomerController::class, 'store'])->middleware('check.permissao:customers.write');
    Route::put('/customers/{customer}', [CustomerController::class, 'update'])->middleware('check.permissao:customers.write');
    Route::patch('/customers/{customer}', [CustomerController::class, 'update'])->middleware('check.permissao:customers.write');
    Route::delete('/customers/{customer}', [CustomerController::class, 'destroy'])->middleware('check.permissao:customers.write');
});
