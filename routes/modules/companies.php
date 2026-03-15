<?php
declare(strict_types=1);

use App\Modules\Companies\Controllers\Companies\CompanyController;
use Illuminate\Support\Facades\Route;

Route::apiResource('companies', CompanyController::class)->middleware('auth:sanctum');
