<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Services\ExceptionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ShipmentExceptionApiController extends Controller
{
    public function __construct(
        private readonly ExceptionService $exceptionService,
    ) {}

    /**
     * GET /api/shipment-exceptions
     */
    public function index(Request $request): JsonResponse
    {
        $query = ShipmentException::with(['shipment', 'reporter'])
            ->orderBy('detected_at', 'desc');

        if ($request->user()->role === 'customer') {
            $query->whereHas('shipment', fn ($q) =>
                $q->where('customer_id', $request->user()->id)
            );
        }

        if ($request->filled('shipment_id')) {
            $query->where('shipment_id', (int) $request->get('shipment_id'));
        }
        if ($request->filled('status')) {
            $query->where('status', strtoupper($request->get('status')));
        }
        if ($request->filled('exception_type')) {
            $query->where('exception_type', strtoupper($request->get('exception_type')));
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
     * POST /api/shipment-exceptions
     */
    public function store(Request $request): JsonResponse
    {
        Gate::authorize('create', ShipmentException::class);

        $validTypes = array_keys(config('cargotrace.exception_types', []));

        $data = $request->validate([
            'shipment_id'    => ['required', 'integer', 'exists:shipments,id'],
            'exception_type' => ['required', 'string', 'in:' . implode(',', $validTypes)],
            'severity'       => ['required', 'string', 'in:LOW,MEDIUM,HIGH,CRITICAL,low,medium,high,critical'],
            'description'    => ['required', 'string', 'max:1000'],
            'detected_at'    => ['required', 'date'],
        ]);

        $data['severity']       = strtolower($data['severity']);
        $data['exception_type'] = strtoupper($data['exception_type']);

        $shipment  = Shipment::findOrFail($data['shipment_id']);
        $exception = $this->exceptionService->report($shipment, $data, $request->user());

        return response()->json([
            'message'   => 'Exception reported successfully.',
            'exception' => $exception->load(['shipment', 'reporter']),
        ], 201);
    }

    /**
     * GET /api/shipment-exceptions/{id}
     */
    public function show(Request $request, ShipmentException $shipmentException): JsonResponse
    {
        if ($request->user()->role === 'customer') {
            Gate::authorize('view', $shipmentException->shipment);
        }

        return response()->json([
            'exception' => $shipmentException->load(['shipment', 'reporter']),
        ]);
    }

    /**
     * PUT /api/shipment-exceptions/{id}
     */
    public function update(Request $request, ShipmentException $shipmentException): JsonResponse
    {
        Gate::authorize('update', $shipmentException);

        $data = $request->validate([
            'status'      => ['sometimes', 'string', 'in:OPEN,INVESTIGATING,RESOLVED'],
            'description' => ['sometimes', 'string', 'max:1000'],
            'resolved_at' => ['nullable', 'date'],
        ]);

        $exception = $this->exceptionService->update($shipmentException, $data, $request->user());

        return response()->json([
            'message'   => 'Exception updated.',
            'exception' => $exception->load(['shipment', 'reporter']),
        ]);
    }
}
