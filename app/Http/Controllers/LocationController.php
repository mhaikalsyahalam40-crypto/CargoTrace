<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Services\External\GeocodingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class LocationController extends Controller
{
    public function __construct(
        private readonly GeocodingService $geocodingService
    ) {}

    /**
     * Display all locations.
     */
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Location::class);

        $query = Location::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%")
                    ->orWhere('country', 'like', "%{$search}%");
            });
        }

        $locations = $query->latest()
            ->paginate(10)
            ->withQueryString();

        $stats = [
            'total' => Location::count(),
            'cities' => Location::distinct('city')->count('city'),
            'countries' => Location::distinct('country')->count('country'),
        ];

        return view('locations.index', compact('locations', 'stats'));
    }

    /**
     * Show create form.
     */
    public function create(): View
    {
        Gate::authorize('create', Location::class);

        return view('locations.create');
    }

    /**
     * Store new location.
     */
    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', Location::class);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'country' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
        ]);

        Location::create($validated);

        return redirect()
            ->route('admin.locations.index')
            ->with('success', 'Location created successfully.');
    }

    /**
     * Display location details.
     */
    public function show(Location $location): View
    {
        Gate::authorize('view', $location);

        $location->loadCount([
            'originShipments',
            'destinationShipments',
        ]);

        return view('locations.show', compact('location'));
    }

    /**
     * Show edit form.
     */
    public function edit(Location $location): View
    {
        Gate::authorize('update', $location);

        return view('locations.edit', compact('location'));
    }

    /**
     * Update location.
     */
    public function update(Request $request, Location $location): RedirectResponse
    {
        Gate::authorize('update', $location);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'country' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
        ]);

        $location->update($validated);

        return redirect()
            ->route('admin.locations.index')
            ->with('success', 'Location updated successfully.');
    }

    /**
     * Delete location.
     */
    public function destroy(Location $location): RedirectResponse
    {
        Gate::authorize('delete', $location);

        $hasShipments = $location->originShipments()->exists()
            || $location->destinationShipments()->exists();

        if ($hasShipments) {
            return redirect()
                ->route('admin.locations.index')
                ->with('error', 'This location cannot be deleted because it is used by existing shipments.');
        }

        $location->delete();

        return redirect()
            ->route('admin.locations.index')
            ->with('success', 'Location deleted successfully.');
    }

    /**
     * Geocode an address/city query via OpenStreetMap Nominatim.
     */
    public function geocode(Request $request): JsonResponse
    {
        Gate::authorize('create', Location::class);

        $validated = $request->validate([
            'query' => ['required', 'string', 'max:255'],
        ]);

        return response()->json(
            $this->geocodingService->geocode($validated['query'])
        );
    }
}
