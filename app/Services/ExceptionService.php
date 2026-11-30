<?php

namespace App\Services;

use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\User;
use App\Notifications\ShipmentUpdateNotification;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ExceptionService
{
    public function __construct(
        private readonly EtaService $etaService
    ) {}

    /**
     * Report a new shipment exception and notify stakeholders.
     *
     * @throws ValidationException
     */
    public function report(Shipment $shipment, array $data, User $reporter): ShipmentException
    {
        $type = strtoupper((string) $data['exception_type']);
        $severity = strtolower((string) ($data['severity'] ?? 'medium'));
        $status = strtoupper((string) ($data['status'] ?? 'OPEN'));

        $this->assertValidType($type);
        $this->assertValidStatus($status);

        $exception = DB::transaction(function () use ($shipment, $data, $reporter, $type, $severity, $status) {
            $lockedShipment = Shipment::with('customer')
                ->whereKey($shipment->id)
                ->lockForUpdate()
                ->firstOrFail();

            $exception = ShipmentException::create([
                'shipment_id' => $lockedShipment->id,
                'reported_by' => $reporter->id,
                'exception_type' => $type,
                'severity' => $severity,
                'status' => $status,
                'description' => $data['description'],
                'detected_at' => Carbon::parse($data['detected_at']),
                'resolved_at' => $status === 'RESOLVED' ? now() : null,
            ]);

            if (!empty($data['estimated_arrival_at'])) {
                $this->etaService->syncShipment(
                    $lockedShipment,
                    Carbon::parse($data['estimated_arrival_at'])
                );
            }

            return $exception->fresh(['shipment.customer', 'reporter']);
        });

        $this->notifyStakeholders($exception, true);

        return $exception;
    }

    /**
     * Update an existing shipment exception with validated status transitions.
     *
     * @throws ValidationException
     */
    public function update(ShipmentException $exception, array $data, User $actor): ShipmentException
    {
        $oldStatus = strtoupper((string) $exception->status);
        $newStatus = strtoupper((string) ($data['status'] ?? $oldStatus));

        $type = isset($data['exception_type'])
            ? strtoupper((string) $data['exception_type'])
            : $exception->exception_type;

        $this->assertValidType($type);
        $this->assertValidStatus($newStatus);

        if ($newStatus !== $oldStatus) {
            $this->assertValidTransition($oldStatus, $newStatus);
        }

        $updated = DB::transaction(function () use ($exception, $data, $type, $newStatus) {
            $locked = ShipmentException::whereKey($exception->id)->lockForUpdate()->firstOrFail();

            $resolvedAt = $newStatus === 'RESOLVED'
                ? ($locked->resolved_at ?? now())
                : null;

            $locked->update([
                'shipment_id' => $data['shipment_id'] ?? $locked->shipment_id,
                'exception_type' => $type,
                'severity' => strtolower((string) ($data['severity'] ?? $locked->severity)),
                'status' => $newStatus,
                'description' => $data['description'] ?? $locked->description,
                'detected_at' => isset($data['detected_at'])
                    ? Carbon::parse($data['detected_at'])
                    : $locked->detected_at,
                'resolved_at' => $resolvedAt,
            ]);

            return $locked->fresh(['shipment.customer', 'reporter']);
        });

        if ($newStatus !== $oldStatus) {
            $this->notifyStakeholders($updated, false);
        }

        return $updated;
    }

    /**
     * @throws ValidationException
     */
    public function assertValidType(string $type): void
    {
        $allowed = array_keys(config('cargotrace.exception_types', []));

        if (!in_array($type, $allowed, true)) {
            throw ValidationException::withMessages([
                'exception_type' => 'Invalid exception type. Allowed: ' . implode(', ', $allowed),
            ]);
        }
    }

    /**
     * @throws ValidationException
     */
    public function assertValidStatus(string $status): void
    {
        $allowed = array_keys(config('cargotrace.exception_statuses', []));

        if (!in_array($status, $allowed, true)) {
            throw ValidationException::withMessages([
                'status' => 'Invalid exception status. Allowed: ' . implode(', ', $allowed),
            ]);
        }
    }

    /**
     * @throws ValidationException
     */
    public function assertValidTransition(string $fromStatus, string $toStatus): void
    {
        $from = strtoupper($fromStatus);
        $to = strtoupper($toStatus);

        if ($from === $to) {
            return;
        }

        $transitions = config('cargotrace.exception_transitions', []);
        $allowed = $transitions[$from] ?? [];

        if (!in_array($to, $allowed, true)) {
            throw ValidationException::withMessages([
                'status' => sprintf(
                    'Invalid exception status transition from %s to %s.',
                    $from,
                    $to
                ),
            ]);
        }
    }

    private function notifyStakeholders(ShipmentException $exception, bool $isNew): void
    {
        $shipment = $exception->shipment;
        if (!$shipment) {
            return;
        }

        $label = str_replace('_', ' ', $exception->exception_type);
        $title = $isNew
            ? "Shipment Exception Reported ({$label})"
            : "Exception Status Updated ({$exception->status})";

        $message = $isNew
            ? "An exception ({$label}, severity: " . strtoupper($exception->severity) . ") was reported on shipment {$shipment->shipment_number}."
            : "Exception ({$label}) on shipment {$shipment->shipment_number} is now {$exception->status}.";

        if ($shipment->customer) {
            $shipment->customer->notify(new ShipmentUpdateNotification(
                title: $title,
                message: $message,
                shipmentId: $shipment->id,
                shipmentNumber: $shipment->shipment_number,
                status: $shipment->current_status
            ));
        }

        // Notify admins and logistics operators on new high/critical or open exceptions.
        if ($isNew) {
            User::whereIn('role', ['admin', 'logistics_operator'])
                ->where('id', '!=', $exception->reported_by)
                ->get()
                ->each(function (User $staff) use ($title, $message, $shipment) {
                    $staff->notify(new ShipmentUpdateNotification(
                        title: $title,
                        message: $message,
                        shipmentId: $shipment->id,
                        shipmentNumber: $shipment->shipment_number,
                        status: $shipment->current_status
                    ));
                });
        }
    }
}
