<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Carrier;
use Illuminate\Http\JsonResponse;

class CarrierApiController extends Controller
{
    /**
     * GET /api/carriers
     */
    public function index(): JsonResponse
    {
        $carriers = Carrier::orderBy('name')->get([
            'id', 'name', 'contact_person', 'email', 'phone',
            'service_type', 'is_active', 'created_at',
        ]);

        return response()->json(['carriers' => $carriers]);
    }

    /**
     * GET /api/carriers/{id}
     */
    public function show(Carrier $carrier): JsonResponse
    {
        return response()->json(['carrier' => $carrier]);
    }
}
