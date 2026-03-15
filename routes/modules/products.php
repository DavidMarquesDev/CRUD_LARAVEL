<?php
declare(strict_types=1);

use App\Modules\Products\Controllers\Products\ProductController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum'])->group(function (): void {
    Route::get('/products', [ProductController::class, 'index'])->middleware('check.permissao:products.read');
    Route::get('/products/{product}', [ProductController::class, 'show'])->middleware('check.permissao:products.read');
    Route::post('/products', [ProductController::class, 'store'])->middleware('check.permissao:products.write');
    Route::put('/products/{product}', [ProductController::class, 'update'])->middleware('check.permissao:products.write');
    Route::patch('/products/{product}', [ProductController::class, 'update'])->middleware('check.permissao:products.write');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->middleware('check.permissao:products.write');
});
