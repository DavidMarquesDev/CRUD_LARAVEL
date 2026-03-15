<?php
declare(strict_types=1);

use App\Modules\Auth\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;

Route::post('/auth/login', [LoginController::class, 'store']);
