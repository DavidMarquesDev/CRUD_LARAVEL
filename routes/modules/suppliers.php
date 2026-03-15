<?php

declare(strict_types=1);

use App\Modules\Suppliers\Controllers\Suppliers\SupplierController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum'])->group(function (): void {
    Route::get('/suppliers', [SupplierController::class, 'index'])->middleware('check.permission:suppliers.read');
    Route::get('/suppliers/{supplier}', [SupplierController::class, 'show'])->middleware('check.permission:suppliers.read');
    Route::post('/suppliers', [SupplierController::class, 'store'])->middleware('check.permission:suppliers.write');
    Route::put('/suppliers/{supplier}', [SupplierController::class, 'update'])->middleware('check.permission:suppliers.write');
    Route::patch('/suppliers/{supplier}', [SupplierController::class, 'update'])->middleware('check.permission:suppliers.write');
    Route::delete('/suppliers/{supplier}', [SupplierController::class, 'destroy'])->middleware('check.permission:suppliers.write');
});
