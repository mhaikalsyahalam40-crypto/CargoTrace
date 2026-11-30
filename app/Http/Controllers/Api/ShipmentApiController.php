<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use App\Services\EtaService;
use App\Services\External\WeatherService;
use App\Services\ShipmentService;
use App\Services\TrackingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class ShipmentApiController extends Controller
{
    public function __construct(
        private readonly ShipmentService $shipmentService,
        private readonly EtaService      $etaService,
        private readonly WeatherService  $weatherService,
        private readonly TrackingService $trackingService,
    ) {}

    /**
     * GET /api/shipments
     * List shipments (scoped by role).
     */
    public function index(Request $request): JsonResponse
    {
        $filters = $request->only([
            'search', 'status', 'carrier_id',
            'origin_location_id', 'destination_location_id',
            'date_from', 'date_to', 'delay_status',
            'sort_by', 'sort_direction',
        ]);

        $perPage = (int) $request->get('per_page', 15);
        $perPage = min(max($perPage, 1), 100);

        $paginator = $this->shipmentService->paginateForUser($request->user(), $filters, $perPage);

        return response()->json([
            'data'       => $paginator->items(),
            'pagination' => [
                'total'        => $paginator->total(),
                'per_page'     => $paginator->perPage(),
                'current_page' => $paginator->currentPage(),
                'last_page'    => $paginator->lastPage(),
            ],
        ]);
    }

    /**
     * POST /api/shipments
     * Create a new shipment (admin or logistics_operator only).
     */
    public function store(Request $request): JsonResponse
    {
        Gate::authorize('create', Shipment::class);

        $data = $request->validate([
            'customer_id'              => ['required', 'integer', 'exists:users,id'],
            'carrier_id'               => ['required', 'integer', 'exists:carriers,id'],
            'origin_location_id'       => ['required', 'integer', 'exists:locations,id', 'different:destination_location_id'],
            'destination_location_id'  => ['required', 'integer', 'exists:locations,id'],
            'cargo_type'               => ['required', 'string', 'max:100'],
            'weight'                   => ['nullable', 'numeric', 'min:0'],
            'volume'                   => ['nullable', 'numeric', 'min:0'],
            'expected_departure_at'    => ['required', 'date'],
            'expected_arrival_at'      => ['required', 'date', 'after:expected_departure_at'],
            'estimated_arrival_at'     => ['nullable', 'date'],
            'notes'                    => ['nullable', 'string'],
            'items'                    => ['nullable', 'array'],
            'items.*.description'      => ['required_with:items', 'string', 'max:255'],
            'items.*.quantity'         => ['required_with:items', 'integer', 'min:1'],
            'items.*.weight'           => ['nullable', 'numeric', 'min:0'],
        ]);

        $shipment = $this->shipmentService->create($data, $request->user());

        return response()->json([
            'message'  => 'Shipment created successfully.',
            'shipment' => $this->formatShipment($shipment->fresh([
                'customer', 'carrier', 'origin', 'destination',
            ])),
        ], 201);
    }

    /**
     * GET /api/shipments/{id}
     * Show a single shipment with ETA evaluation.
     */
    public function show(Request $request, Shipment $shipment): JsonResponse
    {
        Gate::authorize('view', $shipment);

        $shipment->load([
            'customer', 'carrier', 'origin', 'destination',
            'items', 'trackingEvents.location', 'exceptions',
        ]);

        $eta = $this->etaService->evaluate($shipment);

        return response()->json([
            'shipment'       => $this->formatShipment($shipment),
            'eta_evaluation' => $eta,
        ]);
    }

    /**
     * PUT /api/shipments/{id}
     * Update a shipment.
     */
    public function update(Request $request, Shipment $shipment): JsonResponse
    {
        Gate::authorize('update', $shipment);

        $data = $request->validate([
            'carrier_id'               => ['sometimes', 'integer', 'exists:carriers,id'],
            'origin_location_id'       => ['sometimes', 'integer', 'exists:locations,id'],
            'destination_location_id'  => ['sometimes', 'integer', 'exists:locations,id'],
            'cargo_type'               => ['sometimes', 'string', 'max:100'],
            'weight'                   => ['nullable', 'numeric', 'min:0'],
            'volume'                   => ['nullable', 'numeric', 'min:0'],
            'expected_departure_at'    => ['sometimes', 'date'],
            'expected_arrival_at'      => ['sometimes', 'date'],
            'estimated_arrival_at'     => ['nullable', 'date'],
            'current_status'           => ['sometimes', 'string'],
            'notes'                    => ['nullable', 'string'],
        ]);

        $shipment = $this->shipmentService->update($shipment, $data, $request->user());

        return response()->json([
            'message'  => 'Shipment updated successfully.',
            'shipment' => $this->formatShipment($shipment->fresh([
                'customer', 'carrier', 'origin', 'destination',
            ])),
        ]);
    }

    /**
     * DELETE /api/shipments/{id}
     * Delete a shipment (admin/operator; not allowed when delivered).
     */
    public function destroy(Request $request, Shipment $shipment): JsonResponse
    {
        Gate::authorize('delete', $shipment);

        $this->shipmentService->delete($shipment);

        return response()->json(['message' => 'Shipment deleted successfully.']);
    }

    // -------------------------------------------------------------------------
    // Extra endpoints
    // -------------------------------------------------------------------------

    /**
     * GET /api/shipments/{id}/eta
     */
    public function eta(Shipment $shipment): JsonResponse
    {
        Gate::authorize('view', $shipment);

        return response()->json($this->etaService->evaluate($shipment));
    }

    /**
     * GET /api/shipments/{id}/weather
     */
    public function weather(Shipment $shipment): JsonResponse
    {
        Gate::authorize('view', $shipment);

        $shipment->load('destination');

        $lat = $shipment->destination?->latitude;
        $lon = $shipment->destination?->longitude;

        $weather = $this->weatherService->getCurrentWeather(
            $lat !== null ? (float) $lat : null,
            $lon !== null ? (float) $lon : null
        );

        return response()->json($weather, $lat !== null && $lon !== null ? 200 : 422);
    }

    /**
     * GET /api/shipments/{id}/current-location
     */
    public function currentLocation(Shipment $shipment): JsonResponse
    {
        Gate::authorize('view', $shipment);

        $location = $this->trackingService->getCurrentLocation($shipment);

        return response()->json([
            'current_location' => $location,
        ]);
    }

    /**
     * GET /api/track/{shipmentNumber}
     * Public-facing track by shipment number (no auth needed but keep auth gate).
     */
    public function track(Request $request, string $shipmentNumber): JsonResponse
    {
        $shipment = Shipment::with([
            'customer', 'carrier', 'origin', 'destination',
            'trackingEvents.location',
        ])->where('shipment_number', strtoupper(trim($shipmentNumber)))->firstOrFail();

        // Customers can only track their own shipments
        $user = $request->user();
        if ($user->role === 'customer' && $shipment->customer_id !== $user->id) {
            return response()->json(['error' => 'Forbidden.'], 403);
        }

        return response()->json([
            'shipment'       => $this->formatShipment($shipment),
            'eta_evaluation' => $this->etaService->evaluate($shipment),
        ]);
    }

    // -------------------------------------------------------------------------
    private function formatShipment(Shipment $shipment): array
    {
        return [
            'id'                      => $shipment->id,
            'shipment_number'         => $shipment->shipment_number,
            'current_status'          => $shipment->current_status,
            'cargo_type'              => $shipment->cargo_type,
            'weight'                  => $shipment->weight,
            'volume'                  => $shipment->volume,
            'expected_departure_at'   => $shipment->expected_departure_at?->toIso8601String(),
            'expected_arrival_at'     => $shipment->expected_arrival_at?->toIso8601String(),
            'estimated_arrival_at'    => $shipment->estimated_arrival_at?->toIso8601String(),
            'delivered_at'            => $shipment->delivered_at?->toIso8601String(),
            'delay_minutes'           => $shipment->delay_minutes ?? 0,
            'delay_severity'          => $shipment->delay_severity,
            'delay_reason'            => $shipment->delay_reason,
            'customer'                => $shipment->relationLoaded('customer') ? [
                'id'    => $shipment->customer?->id,
                'name'  => $shipment->customer?->name,
                'email' => $shipment->customer?->email,
            ] : null,
            'carrier'                 => $shipment->relationLoaded('carrier') ? [
                'id'           => $shipment->carrier?->id,
                'name'         => $shipment->carrier?->name,
                'service_type' => $shipment->carrier?->service_type,
            ] : null,
            'origin'                  => $shipment->relationLoaded('origin') ? [
                'id'        => $shipment->origin?->id,
                'name'      => $shipment->origin?->name,
                'city'      => $shipment->origin?->city,
                'country'   => $shipment->origin?->country,
                'latitude'  => $shipment->origin?->latitude,
                'longitude' => $shipment->origin?->longitude,
            ] : null,
            'destination'             => $shipment->relationLoaded('destination') ? [
                'id'        => $shipment->destination?->id,
                'name'      => $shipment->destination?->name,
                'city'      => $shipment->destination?->city,
                'country'   => $shipment->destination?->country,
                'latitude'  => $shipment->destination?->latitude,
                'longitude' => $shipment->destination?->longitude,
            ] : null,
            'tracking_events'         => $shipment->relationLoaded('trackingEvents')
                ? $shipment->trackingEvents->map(fn ($e) => [
                    'id'          => $e->id,
                    'event_type'  => $e->event_type,
                    'status'      => $e->status,
                    'event_time'  => $e->event_time?->toIso8601String(),
                    'description' => $e->description,
                    'latitude'    => $e->latitude,
                    'longitude'   => $e->longitude,
                    'location'    => $e->location ? [
                        'name' => $e->location->name,
                        'city' => $e->location->city,
                    ] : null,
                ])->toArray()
                : null,
            'exceptions'              => $shipment->relationLoaded('exceptions')
                ? $shipment->exceptions->map(fn ($ex) => [
                    'id'             => $ex->id,
                    'exception_type' => $ex->exception_type,
                    'severity'       => $ex->severity,
                    'status'         => $ex->status,
                    'detected_at'    => $ex->detected_at?->toIso8601String(),
                    'resolved_at'    => $ex->resolved_at?->toIso8601String(),
                    'description'    => $ex->description,
                ])->toArray()
                : null,
            'created_at'              => $shipment->created_at?->toIso8601String(),
            'updated_at'              => $shipment->updated_at?->toIso8601String(),
        ];
    }
}
