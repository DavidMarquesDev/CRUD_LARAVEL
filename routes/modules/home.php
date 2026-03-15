<?php
declare(strict_types=1);

use App\Modules\Home\Controllers\Home\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/home', [HomeController::class, 'index']);
