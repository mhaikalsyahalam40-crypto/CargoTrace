<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\DashboardService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardApiController extends Controller
{
    public function __construct(
        private readonly DashboardService $dashboardService,
    ) {}

    /**
     * GET /api/dashboard/metrics
     * Returns role-scoped metrics via DashboardService::getMetricsForUser().
     */
    public function metrics(Request $request): JsonResponse
    {
        $data = $this->dashboardService->getMetricsForUser($request->user());

        return response()->json($data);
    }
}
