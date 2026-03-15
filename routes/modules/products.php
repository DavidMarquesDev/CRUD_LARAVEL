<?php
declare(strict_types=1);

use App\Modules\Products\Controllers\Products\ProductController;
use Illuminate\Support\Facades\Route;

Route::apiResource('products', ProductController::class)->middleware('auth:sanctum');
