<?php

declare(strict_types=1);

namespace App\Modules\Home\Controllers\Home;

use App\Http\Controllers\Controller;
use App\Modules\Home\Services\Home\HomeService;
use Illuminate\Http\JsonResponse;

/**
 * Controller responsible for home and health-check endpoint.
 *
 * This controller exposes a lightweight endpoint with application metadata.
 *
 * @author David <github.com/DavidMarquesDev>
 */
class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @param  HomeService  $service  Service that prepares home payload data.
     *
     * @author David <github.com/DavidMarquesDev>
     */
    public function __construct(private readonly HomeService $service) {}

    /**
     * Return API basic metadata and status.
     *
     * @return JsonResponse JSON response with API name, status, and version.
     *
     * @example GET /api/v1/home
     * Response: {"success":true,"data":{"name":"crud-vendas","status":"ok","version":"v1"}}
     *
     * @author David <github.com/DavidMarquesDev>
     */
    public function index(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $this->service->payload(),
        ]);
    }
}
