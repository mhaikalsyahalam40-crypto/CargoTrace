<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Models\Shipment;
use App\Models\TrackingEvent;
use App\Services\TrackingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TrackingEventController extends Controller
{
    public function __construct(
        private readonly TrackingService $trackingService
    ) {}

    /**
     * Display all tracking events.
     */
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', TrackingEvent::class);

        $query = TrackingEvent::with([
            'shipment.customer',
            'location',
            'user',
        ]);

        if ($request->filled('search')) {
            $search = trim((string) $request->search);

            $query->where(function ($q) use ($search) {
                $q->where('event_type', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhereHas('shipment', fn ($s) => $s->where('shipment_number', 'like', "%{$search}%"))
                    ->orWhereHas('location', fn ($l) => $l->where('name', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('status')) {
            $query->where('status', strtolower((string) $request->status));
        }

        $trackingEvents = $query
            ->latest('event_time')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $stats = [
            'total' => TrackingEvent::count(),
            'in_transit' => TrackingEvent::where('status', 'in_transit')->count(),
            'delivered' => TrackingEvent::where('status', 'delivered')->count(),
            'today' => TrackingEvent::whereDate('event_time', today())->count(),
        ];

        return view('tracking-events.index', compact(
            'trackingEvents',
            'stats'
        ));
    }

    /**
     * Show create form.
     */
    public function create(Request $request): View
    {
        Gate::authorize('create', TrackingEvent::class);

        $shipments = Shipment::with('customer')->latest()->get();
        $locations = Location::orderBy('name')->get();
        $selectedShipmentId = $request->integer('shipment_id') ?: null;

        return view('tracking-events.create', compact(
            'shipments',
            'locations',
            'selectedShipmentId'
        ));
    }

    /**
     * Store a new append-only tracking event.
     */
    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', TrackingEvent::class);

        $validated = $this->validateTrackingEvent($request);
        $shipment = Shipment::findOrFail($validated['shipment_id']);

        $this->trackingService->recordEvent($shipment, $validated, auth()->user());

        return redirect()
            ->route($this->routePrefix() . '.tracking-events.index')
            ->with('success', 'Tracking event created successfully.');
    }

    /**
     * Display tracking event details.
     */
    public function show(TrackingEvent $tracking_event): View
    {
        Gate::authorize('view', $tracking_event);

        $trackingEvent = $tracking_event->load([
            'shipment.customer',
            'shipment.carrier',
            'shipment.origin',
            'shipment.destination',
            'location',
            'user',
        ]);

        return view('tracking-events.show', compact('trackingEvent'));
    }

    /**
     * Show edit form (descriptive/location correction for non-delivered shipments).
     */
    public function edit(TrackingEvent $tracking_event): View
    {
        Gate::authorize('update', $tracking_event);

        $trackingEvent = $tracking_event->load('shipment');
        $shipments = Shipment::with('customer')->latest()->get();
        $locations = Location::orderBy('name')->get();

        return view('tracking-events.edit', compact(
            'trackingEvent',
            'shipments',
            'locations'
        ));
    }

    /**
     * Update tracking event metadata without overwriting shipment lifecycle integrity.
     */
    public function update(Request $request, TrackingEvent $tracking_event): RedirectResponse
    {
        Gate::authorize('update', $tracking_event);

        if ($tracking_event->shipment?->current_status === 'delivered') {
            return back()->with('error', 'Tracking events for delivered shipments cannot be modified.');
        }

        $validated = $request->validate([
            'location_id' => ['nullable', 'exists:locations,id'],
            'description' => ['nullable', 'string'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
        ]);

        $tracking_event->update($validated);

        return redirect()
            ->route($this->routePrefix() . '.tracking-events.show', $tracking_event)
            ->with('success', 'Tracking event notes updated successfully.');
    }

    /**
     * Delete tracking event (admin only, non-delivered shipments only).
     */
    public function destroy(TrackingEvent $tracking_event): RedirectResponse
    {
        Gate::authorize('delete', $tracking_event);

        if ($tracking_event->shipment?->current_status === 'delivered') {
            return back()->with('error', 'Tracking history for delivered shipments cannot be deleted.');
        }

        $tracking_event->delete();

        return redirect()
            ->route($this->routePrefix() . '.tracking-events.index')
            ->with('success', 'Tracking event deleted successfully.');
    }

    private function validateTrackingEvent(Request $request): array
    {
        $statuses = array_keys(config('cargotrace.shipment_statuses', []));
        $eventTypes = array_keys(config('cargotrace.tracking_event_types', []));

        return $request->validate([
            'shipment_id' => ['required', 'exists:shipments,id'],
            'event_type' => ['required', 'string', 'max:50', Rule::in($eventTypes)],
            'status' => ['nullable', Rule::in($statuses)],
            'location_id' => ['nullable', 'exists:locations,id'],
            'description' => ['nullable', 'string'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'event_time' => ['required', 'date'],
            'estimated_arrival_at' => ['nullable', 'date'],
        ]);
    }

    private function routePrefix(): string
    {
        return match (auth()->user()->role) {
            'admin' => 'admin',
            'logistics_operator' => 'operator',
            default => abort(403),
        };
    }
}
