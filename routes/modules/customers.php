<?php
declare(strict_types=1);

use App\Modules\Customers\Controllers\Customers\CustomerController;
use Illuminate\Support\Facades\Route;

Route::apiResource('customers', CustomerController::class)->middleware('auth:sanctum');
