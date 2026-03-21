<?php

declare(strict_types=1);

use App\Modules\Companies\Controllers\Companies\CompanyController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum'])->group(function (): void {
    Route::get('/companies', [CompanyController::class, 'index'])->middleware('check.permission:companies.read');
    Route::get('/companies/{company}', [CompanyController::class, 'show'])->middleware('check.permission:companies.read');
    Route::post('/companies', [CompanyController::class, 'store'])->middleware('check.permission:companies.write');
    Route::put('/companies/{company}', [CompanyController::class, 'update'])->middleware('check.permission:companies.write');
    Route::patch('/companies/{company}', [CompanyController::class, 'update'])->middleware('check.permission:companies.write');
    Route::delete('/companies/{company}', [CompanyController::class, 'destroy'])->middleware('check.permission:companies.write');
});
