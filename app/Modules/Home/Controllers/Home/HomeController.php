<?php
declare(strict_types=1);

namespace App\Modules\Home\Controllers\Home;

use App\Http\Controllers\Controller;
use App\Modules\Home\Services\Home\HomeService;
use Illuminate\Http\JsonResponse;

class HomeController extends Controller
{
    public function __construct(private readonly HomeService $service)
    {
    }

    public function index(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $this->service->payload(),
        ]);
    }
}
