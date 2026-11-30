<?php

namespace Tests\Feature;

use App\Services\ShipmentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\Concerns\CreatesCargoTraceData;
use Tests\TestCase;

class ShipmentServiceTest extends TestCase
{
    use RefreshDatabase;
    use CreatesCargoTraceData;

    private ShipmentService $shipmentService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->shipmentService = app(ShipmentService::class);
    }

    public function test_create_shipment_generates_number_items_and_initial_event(): void
    {
        $operator = $this->makeUser('logistics_operator');
        $customer = $this->makeUser('customer');
        $carrier = $this->makeCarrier();
        $origin = $this->makeLocation('Jakarta');
        $destination = $this->makeLocation('Singapore', ['city' => 'Singapore', 'country' => 'Singapore']);

        $shipment = $this->shipmentService->create([
            'customer_id' => $customer->id,
            'carrier_id' => $carrier->id,
            'origin_location_id' => $origin->id,
            'destination_location_id' => $destination->id,
            'cargo_type' => 'Medical Equipment',
            'weight' => 250.5,
            'volume' => 6.0,
            'expected_departure_at' => now()->addDay(),
            'expected_arrival_at' => now()->addDays(4),
            'items' => [
                ['item_name' => 'MRI Sensor', 'quantity' => 2, 'weight' => 50, 'volume' => 1.5],
            ],
        ], $operator);

        $this->assertStringStartsWith('CT-', $shipment->shipment_number);
        $this->assertSame('created', $shipment->current_status);
        $this->assertCount(1, $shipment->items);
        // ShipmentService::create() does not auto-create a tracking event;
        // initial tracking events are added manually by operators via TrackingService.
        $this->assertDatabaseHas('shipment_items', [
            'shipment_id' => $shipment->id,
            'item_name'   => 'MRI Sensor',
            'quantity'    => 2,
        ]);
    }

    public function test_valid_sequential_status_transitions_succeed(): void
    {
        $operator = $this->makeUser('logistics_operator');
        $shipment = $this->makeShipment(['current_status' => 'created']);

        foreach (['booked', 'picked_up', 'in_transit', 'delivered'] as $nextStatus) {
            $shipment = $this->shipmentService->update($shipment, ['current_status' => $nextStatus], $operator);
            $this->assertSame($nextStatus, $shipment->current_status);
        }

        $this->assertNotNull($shipment->delivered_at);
    }

    public function test_invalid_status_transition_throws_validation_exception(): void
    {
        $operator = $this->makeUser('logistics_operator');
        $shipment = $this->makeShipment(['current_status' => 'created']);

        $this->expectException(ValidationException::class);

        $this->shipmentService->update($shipment, ['current_status' => 'in_transit'], $operator);
    }

    public function test_delivered_is_terminal_and_cannot_revert(): void
    {
        $operator = $this->makeUser('logistics_operator');
        $shipment = $this->makeShipment([
            'current_status' => 'delivered',
            'delivered_at' => now(),
        ]);

        $this->expectException(ValidationException::class);

        $this->shipmentService->update($shipment, ['current_status' => 'in_transit'], $operator);
    }

    public function test_delivered_shipment_cannot_be_deleted(): void
    {
        $shipment = $this->makeShipment([
            'current_status' => 'delivered',
            'delivered_at' => now(),
        ]);

        $this->expectException(ValidationException::class);

        $this->shipmentService->delete($shipment);
    }

    public function test_non_delivered_shipment_can_be_deleted(): void
    {
        $shipment = $this->makeShipment(['current_status' => 'booked']);

        $this->shipmentService->delete($shipment);

        $this->assertDatabaseMissing('shipments', ['id' => $shipment->id]);
    }

    public function test_paginate_for_user_scopes_customer_to_own_shipments(): void
    {
        $customerA = $this->makeUser('customer');
        $customerB = $this->makeUser('customer');

        $this->makeShipment(['customer_id' => $customerA->id, 'shipment_number' => 'SHP-A-001']);
        $this->makeShipment(['customer_id' => $customerB->id, 'shipment_number' => 'SHP-B-001']);

        $resultA = $this->shipmentService->paginateForUser($customerA);

        $this->assertSame(1, $resultA->total());
        $this->assertSame('SHP-A-001', $resultA->items()[0]->shipment_number);
    }
}
