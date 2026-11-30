<?php

namespace App\Services;

use App\Models\Location;
use App\Models\Shipment;
use App\Models\TrackingEvent;
use App\Models\User;
use App\Notifications\ShipmentUpdateNotification;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TrackingService
{
    public function __construct(
        private readonly ShipmentService $shipmentService,
        private readonly EtaService $etaService
    ) {}

    /**
     * Record a new immutable tracking event and update shipment status/ETA atomically.
     *
     * @throws ValidationException
     */
    public function recordEvent(Shipment $shipment, array $data, User $actor): TrackingEvent
    {
        $eventTime = Carbon::parse($data['event_time']);
        $newStatus = !empty($data['status']) ? strtolower((string) $data['status']) : null;
        $estimatedArrival = !empty($data['estimated_arrival_at'])
            ? Carbon::parse($data['estimated_arrival_at'])
            : null;

        $oldStatus = $shipment->current_status;
        $statusChanged = false;

        $event = DB::transaction(function () use (
            $shipment,
            $data,
            $actor,
            $eventTime,
            $newStatus,
            $estimatedArrival,
            &$oldStatus,
            &$statusChanged
        ) {
            $lockedShipment = Shipment::with('customer')
                ->whereKey($shipment->id)
                ->lockForUpdate()
                ->firstOrFail();

            $oldStatus = $lockedShipment->current_status;

            // Validate chronological ordering against latest existing event.
            $latestEvent = TrackingEvent::where('shipment_id', $lockedShipment->id)
                ->orderByDesc('event_time')
                ->orderByDesc('id')
                ->first();

            if ($latestEvent && $eventTime->lt($latestEvent->event_time)) {
                throw ValidationException::withMessages([
                    'event_time' => sprintf(
                        'Event timestamp (%s) cannot be earlier than the latest recorded event (%s).',
                        $eventTime->format('Y-m-d H:i'),
                        $latestEvent->event_time->format('Y-m-d H:i')
                    ),
                ]);
            }

            if ($newStatus !== null && $newStatus !== $oldStatus) {
                $this->shipmentService->assertValidTransition($oldStatus, $newStatus);
                $statusChanged = true;
            }

            // Inherit coordinates from selected location if not explicitly provided.
            $latitude = $data['latitude'] ?? null;
            $longitude = $data['longitude'] ?? null;

            if (($latitude === null || $longitude === null) && !empty($data['location_id'])) {
                $location = Location::find($data['location_id']);
                if ($location) {
                    $latitude = $latitude ?? $location->latitude;
                    $longitude = $longitude ?? $location->longitude;
                }
            }

            $event = TrackingEvent::create([
                'shipment_id' => $lockedShipment->id,
                'user_id' => $actor->id,
                'location_id' => $data['location_id'] ?? null,
                'event_type' => $data['event_type'],
                'status' => $newStatus,
                'description' => $data['description'] ?? null,
                'latitude' => $latitude,
                'longitude' => $longitude,
                'event_time' => $eventTime,
            ]);

            if ($statusChanged) {
                $updatePayload = ['current_status' => $newStatus];
                if ($newStatus === 'delivered') {
                    $updatePayload['delivered_at'] = $eventTime;
                }
                $lockedShipment->update($updatePayload);
            }

            if ($estimatedArrival !== null || $statusChanged) {
                $this->etaService->syncShipment($lockedShipment, $estimatedArrival);
            }

            return $event->fresh(['shipment.customer', 'location', 'user']);
        });

        $updatedShipment = $event->shipment;

        if ($updatedShipment && $updatedShipment->customer) {
            if ($statusChanged) {
                $updatedShipment->customer->notify(new ShipmentUpdateNotification(
                    title: 'Shipment Status Updated',
                    message: "Shipment {$updatedShipment->shipment_number} status changed from "
                        . strtoupper($oldStatus) . ' to ' . strtoupper((string) $newStatus) . '.',
                    shipmentId: $updatedShipment->id,
                    shipmentNumber: $updatedShipment->shipment_number,
                    status: $newStatus
                ));
            } else {
                $locationLabel = $event->location?->name ?? 'route checkpoint';
                $updatedShipment->customer->notify(new ShipmentUpdateNotification(
                    title: 'New Tracking Checkpoint',
                    message: "Shipment {$updatedShipment->shipment_number} recorded '{$event->event_type}' at {$locationLabel}.",
                    shipmentId: $updatedShipment->id,
                    shipmentNumber: $updatedShipment->shipment_number,
                    status: $updatedShipment->current_status
                ));
            }
        }

        return $event;
    }

    /**
     * Resolve the current location from the latest valid tracking event.
     *
     * @return array{
     *     name: string,
     *     city: ?string,
     *     country: ?string,
     *     latitude: ?float,
     *     longitude: ?float,
     *     event_time: ?string,
     *     event_type: ?string
     * }
     */
    public function getCurrentLocation(Shipment $shipment): array
    {
        $latest = $shipment->trackingEvents()
            ->with('location')
            ->orderByDesc('event_time')
            ->orderByDesc('id')
            ->first();

        if (!$latest) {
            $origin = $shipment->origin;

            return [
                'name' => $origin?->name ?? 'Origin pending',
                'city' => $origin?->city,
                'country' => $origin?->country,
                'latitude' => $origin?->latitude !== null ? (float) $origin->latitude : null,
                'longitude' => $origin?->longitude !== null ? (float) $origin->longitude : null,
                'event_time' => null,
                'event_type' => null,
            ];
        }

        return [
            'name' => $latest->location?->name ?? 'In Transit Coordinates',
            'city' => $latest->location?->city,
            'country' => $latest->location?->country,
            'latitude' => $latest->latitude !== null
                ? (float) $latest->latitude
                : ($latest->location?->latitude !== null ? (float) $latest->location->latitude : null),
            'longitude' => $latest->longitude !== null
                ? (float) $latest->longitude
                : ($latest->location?->longitude !== null ? (float) $latest->location->longitude : null),
            'event_time' => $latest->event_time?->format('d M Y, H:i'),
            'event_type' => $latest->event_type,
        ];
    }
}
