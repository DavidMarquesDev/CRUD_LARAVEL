<?php
declare(strict_types=1);

use App\Modules\Suppliers\Controllers\Suppliers\SupplierController;
use Illuminate\Support\Facades\Route;

Route::apiResource('suppliers', SupplierController::class)->middleware('auth:sanctum');
