<?php

declare(strict_types=1);

use App\Modules\Customers\Controllers\Customers\CustomerController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum'])->group(function (): void {
    Route::get('/customers', [CustomerController::class, 'index'])->middleware('check.permission:customers.read');
    Route::get('/customers/{customer}', [CustomerController::class, 'show'])->middleware('check.permission:customers.read');
    Route::post('/customers', [CustomerController::class, 'store'])->middleware('check.permission:customers.write');
    Route::put('/customers/{customer}', [CustomerController::class, 'update'])->middleware('check.permission:customers.write');
    Route::patch('/customers/{customer}', [CustomerController::class, 'update'])->middleware('check.permission:customers.write');
    Route::delete('/customers/{customer}', [CustomerController::class, 'destroy'])->middleware('check.permission:customers.write');
});
