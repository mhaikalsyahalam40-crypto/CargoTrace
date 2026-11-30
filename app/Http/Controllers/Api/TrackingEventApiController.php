<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use App\Models\TrackingEvent;
use App\Services\TrackingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class TrackingEventApiController extends Controller
{
    public function __construct(
        private readonly TrackingService $trackingService,
    ) {}

    /**
     * GET /api/tracking-events?shipment_id=&per_page=
     */
    public function index(Request $request): JsonResponse
    {
        $query = TrackingEvent::with(['shipment', 'location', 'user'])
            ->orderBy('event_time', 'asc');

        // Role scoping: customers can only see events for their shipments
        if ($request->user()->role === 'customer') {
            $query->whereHas('shipment', fn ($q) =>
                $q->where('customer_id', $request->user()->id)
            );
        }

        if ($request->filled('shipment_id')) {
            $query->where('shipment_id', (int) $request->get('shipment_id'));
        }

        $perPage = min((int) $request->get('per_page', 25), 100);
        $paginator = $query->paginate($perPage);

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
     * POST /api/tracking-events
     */
    public function store(Request $request): JsonResponse
    {
        Gate::authorize('create', TrackingEvent::class);

        $data = $request->validate([
            'shipment_id'  => ['required', 'integer', 'exists:shipments,id'],
            'event_type'   => ['required', 'string', 'max:100'],
            'status'       => ['nullable', 'string', 'in:created,booked,picked_up,in_transit,delivered'],
            'event_time'   => ['required', 'date'],
            'location_id'  => ['nullable', 'integer', 'exists:locations,id'],
            'latitude'     => ['nullable', 'numeric', 'between:-90,90'],
            'longitude'    => ['nullable', 'numeric', 'between:-180,180'],
            'description'  => ['nullable', 'string', 'max:1000'],
        ]);

        $shipment = Shipment::findOrFail($data['shipment_id']);

        $event = $this->trackingService->recordEvent($shipment, $data, $request->user());

        return response()->json([
            'message' => 'Tracking event recorded.',
            'event'   => $event->load(['location', 'user']),
        ], 201);
    }

    /**
     * GET /api/tracking-events/{id}
     */
    public function show(Request $request, TrackingEvent $trackingEvent): JsonResponse
    {
        Gate::authorize('view', $trackingEvent);

        return response()->json([
            'event' => $trackingEvent->load(['shipment', 'location', 'user']),
        ]);
    }

    /**
     * DELETE /api/tracking-events/{id}  (admin only)
     */
    public function destroy(Request $request, TrackingEvent $trackingEvent): JsonResponse
    {
        Gate::authorize('delete', $trackingEvent);

        $trackingEvent->delete();

        return response()->json(['message' => 'Tracking event deleted.']);
    }
}
