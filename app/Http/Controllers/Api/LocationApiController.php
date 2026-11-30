<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Services\External\GeocodingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LocationApiController extends Controller
{
    public function __construct(
        private readonly GeocodingService $geocodingService,
    ) {}

    /**
     * GET /api/locations
     */
    public function index(): JsonResponse
    {
        $locations = Location::orderBy('name')->get([
            'id', 'name', 'city', 'country', 'address',
            'latitude', 'longitude', 'created_at',
        ]);

        return response()->json(['locations' => $locations]);
    }

    /**
     * GET /api/locations/{id}
     */
    public function show(Location $location): JsonResponse
    {
        return response()->json(['location' => $location]);
    }

    /**
     * POST /api/locations/geocode
     * Geocode an address string using Nominatim.
     */
    public function geocode(Request $request): JsonResponse
    {
        $data = $request->validate([
            'address' => ['required', 'string', 'max:500'],
        ]);

        $result = $this->geocodingService->geocode($data['address']);

        if (empty($result['found'])) {
            return response()->json([
                'found'   => false,
                'error'   => $result['error'] ?? 'Could not geocode the provided address.',
                'address' => $data['address'],
            ], 422);
        }

        return response()->json([
            'found'        => true,
            'address'      => $data['address'],
            'latitude'     => $result['latitude'],
            'longitude'    => $result['longitude'],
            'display_name' => $result['display_name'],
        ]);
    }
}
