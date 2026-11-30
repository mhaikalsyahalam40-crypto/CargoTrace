<?php

namespace App\Services;

use App\Models\Shipment;
use App\Models\ShipmentItem;
use App\Models\User;
use App\Notifications\ShipmentUpdateNotification;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ShipmentService
{
    public function __construct(
        private readonly EtaService $etaService
    ) {}

    /**
     * Paginate shipments with role scoping, filters, and sorting.
     */
    public function paginateForUser(User $user, array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $query = Shipment::with([
            'customer',
            'carrier',
            'origin',
            'destination',
            'latestTrackingEvent.location',
        ])->withCount([
            'exceptions as open_exceptions_count' => fn ($q) => $q->whereIn('status', ['OPEN', 'INVESTIGATING']),
        ]);

        if ($user->role === 'customer') {
            $query->where('customer_id', $user->id);
        }

        if (!empty($filters['search'])) {
            $search = trim((string) $filters['search']);
            $query->where(function ($q) use ($search) {
                $q->where('shipment_number', 'like', "%{$search}%")
                    ->orWhere('cargo_type', 'like', "%{$search}%")
                    ->orWhereHas('customer', fn ($cq) => $cq->where('name', 'like', "%{$search}%"));
            });
        }

        if (!empty($filters['status'])) {
            $query->where('current_status', strtolower((string) $filters['status']));
        }

        if (!empty($filters['carrier_id'])) {
            $query->where('carrier_id', (int) $filters['carrier_id']);
        }

        if (!empty($filters['origin_location_id'])) {
            $query->where('origin_location_id', (int) $filters['origin_location_id']);
        }

        if (!empty($filters['destination_location_id'])) {
            $query->where('destination_location_id', (int) $filters['destination_location_id']);
        }

        if (!empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', (string) $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', (string) $filters['date_to']);
        }

        if (!empty($filters['delay_status'])) {
            if ($filters['delay_status'] === 'delayed') {
                $query->where('delay_minutes', '>', 0);
            } elseif ($filters['delay_status'] === 'on_time') {
                $query->where('delay_minutes', '<=', 0);
            }
        }

        if (!empty($filters['history_only'])) {
            $query->where('current_status', 'delivered');
        }

        $allowedSorts = [
            'created_at',
            'shipment_number',
            'expected_departure_at',
            'expected_arrival_at',
            'estimated_arrival_at',
            'current_status',
            'delay_minutes',
        ];

        $sortBy = in_array($filters['sort_by'] ?? '', $allowedSorts, true)
            ? $filters['sort_by']
            : 'created_at';
        $sortDir = strtolower((string) ($filters['sort_dir'] ?? 'desc')) === 'asc' ? 'asc' : 'desc';

        $query->orderBy($sortBy, $sortDir);

        return $query->paginate($perPage)->withQueryString();
    }

    /**
     * Create a new shipment with optional cargo items and initial ETA evaluation.
     */
    public function create(array $data, ?User $actor = null): Shipment
    {
        $items = $data['items'] ?? [];
        unset($data['items']);

        $shipment = DB::transaction(function () use ($data, $items) {
            $data['shipment_number'] = $this->generateUniqueShipmentNumber();
            $data['current_status'] = 'created';

            if (empty($data['estimated_arrival_at']) && !empty($data['expected_arrival_at'])) {
                $data['estimated_arrival_at'] = $data['expected_arrival_at'];
            }

            $shipment = Shipment::create($data);

            $this->syncItems($shipment, $items);

            $this->etaService->syncShipment($shipment);

            return $shipment->fresh([
                'customer',
                'carrier',
                'origin',
                'destination',
                'items',
            ]);
        });

        if ($shipment->customer) {
            $shipment->customer->notify(new ShipmentUpdateNotification(
                title: 'New Shipment Created',
                message: "Shipment {$shipment->shipment_number} has been created and is awaiting booking.",
                shipmentId: $shipment->id,
                shipmentNumber: $shipment->shipment_number,
                status: $shipment->current_status
            ));
        }

        return $shipment;
    }

    /**
     * Update an existing shipment while enforcing lifecycle status rules.
     *
     * @throws ValidationException
     */
    public function update(Shipment $shipment, array $data, ?User $actor = null): Shipment
    {
        $items = $data['items'] ?? null;
        unset($data['items']);

        $oldStatus = $shipment->current_status;
        $newStatus = isset($data['current_status'])
            ? strtolower((string) $data['current_status'])
            : $oldStatus;

        $data['current_status'] = $newStatus;

        if ($newStatus !== $oldStatus) {
            $this->assertValidTransition($oldStatus, $newStatus);
        }

        $updatedShipment = DB::transaction(function () use ($shipment, $data, $items, $oldStatus, $newStatus) {
            $locked = Shipment::whereKey($shipment->id)->lockForUpdate()->firstOrFail();

            if ($newStatus !== $oldStatus && $newStatus === 'delivered' && empty($locked->delivered_at)) {
                $data['delivered_at'] = now();
            }

            $locked->update($data);

            if (is_array($items)) {
                $locked->items()->delete();
                $this->syncItems($locked, $items);
            }

            $overrideEta = !empty($data['estimated_arrival_at'])
                ? Carbon::parse($data['estimated_arrival_at'])
                : null;

            $this->etaService->syncShipment($locked, $overrideEta);

            return $locked->fresh([
                'customer',
                'carrier',
                'origin',
                'destination',
                'items',
            ]);
        });

        if ($newStatus !== $oldStatus && $updatedShipment->customer) {
            $updatedShipment->customer->notify(new ShipmentUpdateNotification(
                title: 'Shipment Status Updated',
                message: "Shipment {$updatedShipment->shipment_number} status changed from {$oldStatus} to {$newStatus}.",
                shipmentId: $updatedShipment->id,
                shipmentNumber: $updatedShipment->shipment_number,
                status: $newStatus
            ));
        }

        return $updatedShipment;
    }

    /**
     * Delete a shipment (blocked if already delivered unless explicitly handled).
     *
     * @throws ValidationException
     */
    public function delete(Shipment $shipment): void
    {
        if ($shipment->current_status === 'delivered') {
            throw ValidationException::withMessages([
                'shipment' => 'Delivered shipments are terminal records and cannot be deleted.',
            ]);
        }

        DB::transaction(fn () => $shipment->delete());
    }

    /**
     * Validate shipment lifecycle transition:
     * created -> booked -> picked_up -> in_transit -> delivered.
     *
     * @throws ValidationException
     */
    public function assertValidTransition(string $fromStatus, string $toStatus): void
    {
        $from = strtolower($fromStatus);
        $to = strtolower($toStatus);

        if ($from === $to) {
            return;
        }

        if ($from === 'delivered') {
            throw ValidationException::withMessages([
                'status' => 'Shipment is already DELIVERED (terminal status) and cannot transition to another status.',
            ]);
        }

        $transitions = config('cargotrace.shipment_transitions', []);
        $allowed = $transitions[$from] ?? [];

        if (!in_array($to, $allowed, true)) {
            $expectedNext = empty($allowed) ? 'none' : implode(', ', array_map('strtoupper', $allowed));

            throw ValidationException::withMessages([
                'status' => sprintf(
                    'Invalid status transition from %s to %s. Allowed next status: %s.',
                    strtoupper($from),
                    strtoupper($to),
                    $expectedNext
                ),
            ]);
        }
    }

    /**
     * Get allowed next statuses for a given shipment status.
     *
     * @return list<string>
     */
    public function getAllowedNextStatuses(string $currentStatus): array
    {
        $transitions = config('cargotrace.shipment_transitions', []);

        return $transitions[strtolower($currentStatus)] ?? [];
    }

    private function syncItems(Shipment $shipment, array $items): void
    {
        foreach ($items as $item) {
            if (empty($item['item_name'])) {
                continue;
            }

            ShipmentItem::create([
                'shipment_id' => $shipment->id,
                'item_name' => $item['item_name'],
                'description' => $item['description'] ?? null,
                'quantity' => (int) ($item['quantity'] ?? 1),
                'weight' => $item['weight'] ?? null,
                'volume' => $item['volume'] ?? null,
                'declared_value' => $item['declared_value'] ?? null,
            ]);
        }
    }

    private function generateUniqueShipmentNumber(): string
    {
        do {
            $shipmentNumber = 'CT-' . now()->format('Ymd') . '-' . Str::upper(Str::random(6));
        } while (Shipment::where('shipment_number', $shipmentNumber)->exists());

        return $shipmentNumber;
    }
}
