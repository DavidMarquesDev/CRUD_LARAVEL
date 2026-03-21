<?php

declare(strict_types=1);

use App\Modules\Auth\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;

Route::post('/auth/login', [LoginController::class, 'store'])->middleware('throttle:60,1');
Route::middleware('auth:sanctum')->group(function (): void {
    Route::get('/auth/me', [LoginController::class, 'me']);
    Route::post('/auth/logout', [LoginController::class, 'destroy']);
});
