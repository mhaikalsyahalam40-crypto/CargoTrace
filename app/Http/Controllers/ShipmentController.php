<?php

namespace App\Http\Controllers;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\User;
use App\Services\EtaService;
use App\Services\External\WeatherService;
use App\Services\ShipmentService;
use App\Services\TrackingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ShipmentController extends Controller
{
    public function __construct(
        private readonly ShipmentService $shipmentService,
        private readonly TrackingService $trackingService,
        private readonly EtaService $etaService,
        private readonly WeatherService $weatherService
    ) {}

    /**
     * Display shipment list with server-side search, filtering, sorting, and pagination.
     */
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Shipment::class);

        $filters = $request->only([
            'search',
            'status',
            'carrier_id',
            'origin_location_id',
            'destination_location_id',
            'date_from',
            'date_to',
            'delay_status',
            'sort_by',
            'sort_dir',
            'history_only',
        ]);

        $shipments = $this->shipmentService->paginateForUser(auth()->user(), $filters, 10);
        $carriers = Carrier::orderBy('name')->get();
        $locations = Location::orderBy('name')->get();
        $statuses = config('cargotrace.shipment_statuses', []);

        return view('shipments.index', compact(
            'shipments',
            'carriers',
            'locations',
            'statuses'
        ));
    }

    /**
     * Show create shipment form.
     */
    public function create(): View
    {
        Gate::authorize('create', Shipment::class);

        $customers = User::where('role', 'customer')->orderBy('name')->get();
        $carriers = Carrier::where('is_active', true)->orderBy('name')->get();
        $locations = Location::orderBy('name')->get();

        return view('shipments.create', compact(
            'customers',
            'carriers',
            'locations'
        ));
    }

    /**
     * Store new shipment.
     */
    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', Shipment::class);

        $validated = $request->validate([
            'customer_id' => ['required', Rule::exists('users', 'id')->where('role', 'customer')],
            'carrier_id' => ['nullable', 'exists:carriers,id'],
            'origin_location_id' => ['required', 'exists:locations,id', 'different:destination_location_id'],
            'destination_location_id' => ['required', 'exists:locations,id'],
            'cargo_type' => ['required', 'string', 'max:100'],
            'weight' => ['nullable', 'numeric', 'min:0.01'],
            'volume' => ['nullable', 'numeric', 'min:0.01'],
            'expected_departure_at' => ['nullable', 'date'],
            'expected_arrival_at' => ['nullable', 'date', 'after_or_equal:expected_departure_at'],
            'estimated_arrival_at' => ['nullable', 'date', 'after_or_equal:expected_departure_at'],
            'items' => ['nullable', 'array'],
            'items.*.item_name' => ['required_with:items.*.quantity', 'nullable', 'string', 'max:150'],
            'items.*.description' => ['nullable', 'string', 'max:500'],
            'items.*.quantity' => ['nullable', 'integer', 'min:1'],
            'items.*.weight' => ['nullable', 'numeric', 'min:0'],
            'items.*.volume' => ['nullable', 'numeric', 'min:0'],
            'items.*.declared_value' => ['nullable', 'numeric', 'min:0'],
        ]);

        $shipment = $this->shipmentService->create($validated, auth()->user());

        return redirect()
            ->route($this->shipmentRoute('show'), $shipment)
            ->with('success', "Shipment {$shipment->shipment_number} created successfully.");
    }

    /**
     * Display shipment detail, ETA/delay evaluation, map, exceptions, and chronological timeline.
     */
    public function show(Shipment $shipment): View
    {
        Gate::authorize('view', $shipment);

        $shipment->load([
            'customer',
            'carrier',
            'origin',
            'destination',
            'items',
            'trackingEvents.location',
            'trackingEvents.user',
            'exceptions.reporter',
        ]);

        $trackingEvents = $shipment->trackingEvents
            ->sortBy([['event_time', 'asc'], ['id', 'asc']])
            ->values();

        $etaEvaluation = $this->etaService->evaluate($shipment);
        $currentLocation = $this->trackingService->getCurrentLocation($shipment);
        $weatherLat = $currentLocation['latitude'] ?? ($shipment->destination?->latitude !== null ? (float) $shipment->destination->latitude : null);
        $weatherLon = $currentLocation['longitude'] ?? ($shipment->destination?->longitude !== null ? (float) $shipment->destination->longitude : null);
        $weather = $this->weatherService->getCurrentWeather($weatherLat, $weatherLon);
        $forecast = $this->weatherService->getWeatherForecast($weatherLat, $weatherLon, 5);

        // Combine tracking events and exceptions into one chronological activity timeline.
        $timelineEntries = collect();
        foreach ($trackingEvents as $event) {
            $timelineEntries->push([
                'kind' => 'tracking',
                'timestamp' => $event->event_time,
                'model' => $event,
            ]);
        }
        foreach ($shipment->exceptions as $exception) {
            $timelineEntries->push([
                'kind' => 'exception',
                'timestamp' => $exception->detected_at,
                'model' => $exception,
            ]);
        }
        $timelineEntries = $timelineEntries
            ->sortBy(fn ($entry) => $entry['timestamp']?->timestamp ?? 0)
            ->values();

        return view('shipments.show', compact(
            'shipment',
            'trackingEvents',
            'timelineEntries',
            'etaEvaluation',
            'currentLocation',
            'weather',
            'forecast'
        ));
    }

    /**
     * Show edit shipment form.
     */
    public function edit(Shipment $shipment): View
    {
        Gate::authorize('update', $shipment);

        $shipment->load('items');
        $customers = User::where('role', 'customer')->orderBy('name')->get();
        $carriers = Carrier::orderBy('name')->get();
        $locations = Location::orderBy('name')->get();
        $allowedNext = $this->shipmentService->getAllowedNextStatuses($shipment->current_status);
        $availableStatuses = array_unique(array_merge([$shipment->current_status], $allowedNext));

        return view('shipments.edit', compact(
            'shipment',
            'customers',
            'carriers',
            'locations',
            'availableStatuses'
        ));
    }

    /**
     * Update shipment with lifecycle validation.
     */
    public function update(Request $request, Shipment $shipment): RedirectResponse
    {
        Gate::authorize('update', $shipment);

        $validated = $request->validate([
            'customer_id' => ['required', Rule::exists('users', 'id')->where('role', 'customer')],
            'carrier_id' => ['nullable', 'exists:carriers,id'],
            'origin_location_id' => ['required', 'exists:locations,id', 'different:destination_location_id'],
            'destination_location_id' => ['required', 'exists:locations,id'],
            'cargo_type' => ['required', 'string', 'max:100'],
            'weight' => ['nullable', 'numeric', 'min:0.01'],
            'volume' => ['nullable', 'numeric', 'min:0.01'],
            'expected_departure_at' => ['nullable', 'date'],
            'expected_arrival_at' => ['nullable', 'date', 'after_or_equal:expected_departure_at'],
            'estimated_arrival_at' => ['nullable', 'date', 'after_or_equal:expected_departure_at'],
            'current_status' => ['required', Rule::in(array_keys(config('cargotrace.shipment_statuses', [])))],
            'items' => ['nullable', 'array'],
            'items.*.item_name' => ['required_with:items.*.quantity', 'nullable', 'string', 'max:150'],
            'items.*.description' => ['nullable', 'string', 'max:500'],
            'items.*.quantity' => ['nullable', 'integer', 'min:1'],
            'items.*.weight' => ['nullable', 'numeric', 'min:0'],
            'items.*.volume' => ['nullable', 'numeric', 'min:0'],
            'items.*.declared_value' => ['nullable', 'numeric', 'min:0'],
        ]);

        $this->shipmentService->update($shipment, $validated, auth()->user());

        return redirect()
            ->route($this->shipmentRoute('show'), $shipment)
            ->with('success', 'Shipment updated successfully.');
    }

    /**
     * Delete shipment.
     */
    public function destroy(Shipment $shipment): RedirectResponse
    {
        Gate::authorize('delete', $shipment);

        $this->shipmentService->delete($shipment);

        return redirect()
            ->route($this->shipmentRoute('index'))
            ->with('success', 'Shipment deleted successfully.');
    }

    /**
     * Customer quick tracking lookup.
     */
    public function trackLookup(Request $request): View|RedirectResponse
    {
        Gate::authorize('viewAny', Shipment::class);

        $user = auth()->user();
        if ($request->filled('shipment_number')) {
            $query = Shipment::where('shipment_number', trim((string) $request->shipment_number));
            if ($user->role === 'customer') {
                $query->where('customer_id', $user->id);
            }
            $match = $query->first();
            if ($match) {
                return redirect()->route($this->shipmentRoute('show'), $match);
            }

            return back()->with('error', 'No matching shipment found for your account.');
        }

        $activeShipments = $this->shipmentService->paginateForUser($user, [
            'sort_by' => 'updated_at',
            'sort_dir' => 'desc',
        ], 10);

        return view('shipments.track', compact('activeShipments'));
    }

    /**
     * Refresh weather advisory JSON for a shipment's current/destination coordinates.
     */
    public function weather(Shipment $shipment): JsonResponse
    {
        Gate::authorize('view', $shipment);

        $shipment->load(['origin', 'destination', 'trackingEvents.location']);
        $currentLocation = $this->trackingService->getCurrentLocation($shipment);
        $lat = $currentLocation['latitude'] ?? ($shipment->destination?->latitude !== null ? (float) $shipment->destination->latitude : null);
        $lon = $currentLocation['longitude'] ?? ($shipment->destination?->longitude !== null ? (float) $shipment->destination->longitude : null);

        return response()->json([
            'location' => $currentLocation['name'],
            'weather' => $this->weatherService->getCurrentWeather($lat, $lon),
            'forecast' => $this->weatherService->getWeatherForecast($lat, $lon, 5),
        ]);
    }

    /**
     * Customer interactive circular Tracking Map & Weather Forecast view.
     */
    public function trackingMap(Request $request): View
    {
        Gate::authorize('viewAny', Shipment::class);

        $user = auth()->user();
        $shipmentsQuery = Shipment::with([
            'carrier',
            'origin',
            'destination',
            'trackingEvents.location',
        ])->latest('updated_at');

        if ($user->role === 'customer') {
            $shipmentsQuery->where('customer_id', $user->id);
        }

        $shipments = $shipmentsQuery->get();

        $selectedShipment = $request->filled('shipment_id')
            ? $shipments->firstWhere('id', (int) $request->shipment_id)
            : $shipments->first();

        $currentLocation = null;
        $weather = null;
        $forecast = null;
        $etaEvaluation = null;

        if ($selectedShipment) {
            $currentLocation = $this->trackingService->getCurrentLocation($selectedShipment);
            $etaEvaluation = $this->etaService->evaluate($selectedShipment);

            $lat = $currentLocation['latitude'] ?? ($selectedShipment->destination?->latitude !== null ? (float) $selectedShipment->destination->latitude : null);
            $lon = $currentLocation['longitude'] ?? ($selectedShipment->destination?->longitude !== null ? (float) $selectedShipment->destination->longitude : null);

            $weather = $this->weatherService->getCurrentWeather($lat, $lon);
            $forecast = $this->weatherService->getWeatherForecast($lat, $lon, 5);
        }

        return view('shipments.tracking-map', compact(
            'shipments',
            'selectedShipment',
            'currentLocation',
            'etaEvaluation',
            'weather',
            'forecast'
        ));
    }

    public function exportCsv(): StreamedResponse
    {
        $query = Shipment::with(['customer', 'carrier', 'origin', 'destination'])->latest();
        if (auth()->user()->role === 'customer') {
            $query->where('customer_id', auth()->id());
        }
        $shipments = $query->get();

        return response()->streamDownload(function () use ($shipments) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBFsep=,\r\n");
            fputcsv($out, [
                'Shipment Number', 'Customer', 'Carrier', 'Origin', 'Destination',
                'Cargo Type', 'Weight (kg)', 'Volume (m3)', 'Status',
                'Expected Departure', 'Expected Arrival', 'Actual Delivered',
            ]);
            foreach ($shipments as $s) {
                fputcsv($out, [
                    $s->shipment_number,
                    $s->customer?->name ?? '-',
                    $s->carrier?->name ?? '-',
                    ($s->origin?->city ?? '-') . ', ' . ($s->origin?->country ?? '-'),
                    ($s->destination?->city ?? '-') . ', ' . ($s->destination?->country ?? '-'),
                    $s->cargo_type,
                    $s->total_weight_kg ?? '-',
                    $s->total_volume_m3 ?? '-',
                    strtoupper($s->current_status ?? '-'),
                    optional($s->expected_departure_at)->format('Y-m-d H:i') ?: '-',
                    optional($s->expected_arrival_at)->format('Y-m-d H:i') ?: '-',
                    optional($s->actual_delivered_at)->format('Y-m-d H:i') ?: '-',
                ]);
            }
            fclose($out);
        }, 'cargotrace-shipments-' . now()->format('Ymd-His') . '.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function shipmentRoute(string $action): string
    {
        $prefix = match (auth()->user()->role) {
            'admin' => 'admin',
            'logistics_operator' => 'operator',
            'customer' => 'customer',
            default => abort(403),
        };

        return $prefix . '.shipments.' . $action;
    }
}
