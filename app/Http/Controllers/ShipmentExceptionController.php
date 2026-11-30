<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Services\ExceptionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ShipmentExceptionController extends Controller
{
    public function __construct(
        private readonly ExceptionService $exceptionService
    ) {}

    /**
     * Display all shipment exceptions.
     */
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', ShipmentException::class);

        $query = ShipmentException::with(['shipment.customer', 'reporter']);

        if ($request->filled('search')) {
            $search = trim((string) $request->search);

            $query->where(function ($q) use ($search) {
                $q->where('exception_type', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhereHas('shipment', fn ($s) => $s->where('shipment_number', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('severity')) {
            $query->where('severity', strtolower((string) $request->severity));
        }

        if ($request->filled('status')) {
            $query->where('status', strtoupper((string) $request->status));
        }

        $exceptions = $query
            ->latest('detected_at')
            ->paginate(10)
            ->withQueryString();

        $stats = [
            'total' => ShipmentException::count(),
            'open' => ShipmentException::where('status', 'OPEN')->count(),
            'investigating' => ShipmentException::where('status', 'INVESTIGATING')->count(),
            'resolved' => ShipmentException::where('status', 'RESOLVED')->count(),
            'today' => ShipmentException::whereDate('detected_at', today())->count(),
        ];

        return view('shipment-exceptions.index', compact(
            'exceptions',
            'stats'
        ));
    }

    /**
     * Show create form.
     */
    public function create(Request $request): View
    {
        Gate::authorize('create', ShipmentException::class);

        $shipments = Shipment::with('customer')->latest()->get();
        $selectedShipmentId = $request->integer('shipment_id') ?: null;

        return view('shipment-exceptions.create', compact('shipments', 'selectedShipmentId'));
    }

    /**
     * Store new exception via ExceptionService.
     */
    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', ShipmentException::class);

        $validated = $request->validate([
            'shipment_id' => ['required', 'exists:shipments,id'],
            'exception_type' => ['required', Rule::in(array_keys(config('cargotrace.exception_types', [])))],
            'severity' => ['required', Rule::in(array_keys(config('cargotrace.exception_severities', [])))],
            'status' => ['required', Rule::in(array_keys(config('cargotrace.exception_statuses', [])))],
            'description' => ['required', 'string'],
            'detected_at' => ['required', 'date'],
            'estimated_arrival_at' => ['nullable', 'date'],
        ]);

        $shipment = Shipment::findOrFail($validated['shipment_id']);
        $this->exceptionService->report($shipment, $validated, auth()->user());

        return redirect()
            ->route($this->routePrefix() . '.shipment-exceptions.index')
            ->with('success', 'Shipment exception created successfully.');
    }

    /**
     * Display exception details.
     */
    public function show(ShipmentException $shipment_exception): View
    {
        Gate::authorize('view', $shipment_exception);

        $exception = $shipment_exception->load([
            'shipment.customer',
            'shipment.carrier',
            'shipment.origin',
            'shipment.destination',
            'reporter',
        ]);

        return view('shipment-exceptions.show', compact('exception'));
    }

    /**
     * Show edit form.
     */
    public function edit(ShipmentException $shipment_exception): View
    {
        Gate::authorize('update', $shipment_exception);

        $exception = $shipment_exception;
        $shipments = Shipment::with('customer')->latest()->get();

        return view('shipment-exceptions.edit', compact('exception', 'shipments'));
    }

    /**
     * Update exception via ExceptionService.
     */
    public function update(Request $request, ShipmentException $shipment_exception): RedirectResponse
    {
        Gate::authorize('update', $shipment_exception);

        $validated = $request->validate([
            'shipment_id' => ['required', 'exists:shipments,id'],
            'exception_type' => ['required', Rule::in(array_keys(config('cargotrace.exception_types', [])))],
            'severity' => ['required', Rule::in(array_keys(config('cargotrace.exception_severities', [])))],
            'status' => ['required', Rule::in(array_keys(config('cargotrace.exception_statuses', [])))],
            'description' => ['required', 'string'],
            'detected_at' => ['required', 'date'],
        ]);

        $this->exceptionService->update($shipment_exception, $validated, auth()->user());

        return redirect()
            ->route($this->routePrefix() . '.shipment-exceptions.show', $shipment_exception)
            ->with('success', 'Shipment exception updated successfully.');
    }

    /**
     * Delete exception (admin only).
     */
    public function destroy(ShipmentException $shipment_exception): RedirectResponse
    {
        Gate::authorize('delete', $shipment_exception);

        $shipment_exception->delete();

        return redirect()
            ->route($this->routePrefix() . '.shipment-exceptions.index')
            ->with('success', 'Shipment exception deleted successfully.');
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
