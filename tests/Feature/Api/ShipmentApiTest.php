<?php

namespace Tests\Feature\Api;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Laravel\Sanctum\Sanctum;
use Tests\Concerns\CreatesCargoTraceData;
use Tests\TestCase;

class ShipmentApiTest extends TestCase
{
    use RefreshDatabase;
    use CreatesCargoTraceData;

    public function test_customer_only_sees_own_shipments_and_cannot_view_others(): void
    {
        $customerA = $this->makeUser('customer');
        $customerB = $this->makeUser('customer');
        $own = $this->makeShipment(['customer_id' => $customerA->id, 'shipment_number' => 'SHP-OWN-1']);
        $other = $this->makeShipment(['customer_id' => $customerB->id, 'shipment_number' => 'SHP-OTH-2']);

        Sanctum::actingAs($customerA);

        $this->getJson('/api/shipments')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.shipment_number', 'SHP-OWN-1');

        $this->getJson("/api/shipments/{$own->id}")
            ->assertOk()
            ->assertJsonStructure(['shipment', 'eta_evaluation']);

        $this->getJson("/api/shipments/{$other->id}")->assertForbidden();
        $this->getJson("/api/track/{$other->shipment_number}")->assertForbidden();
    }

    public function test_operator_can_create_update_and_delete_non_delivered_shipment(): void
    {
        $operator = $this->makeUser('logistics_operator');
        $customer = $this->makeUser('customer');
        $carrier = $this->makeCarrier();
        $origin = $this->makeLocation('Origin');
        $destination = $this->makeLocation('Destination');

        Sanctum::actingAs($operator);

        $createRes = $this->postJson('/api/shipments', [
            'customer_id' => $customer->id,
            'carrier_id' => $carrier->id,
            'origin_location_id' => $origin->id,
            'destination_location_id' => $destination->id,
            'cargo_type' => 'Machinery',
            'weight' => 500,
            'volume' => 10,
            'expected_departure_at' => now()->addDay()->toDateTimeString(),
            'expected_arrival_at' => now()->addDays(3)->toDateTimeString(),
        ]);

        $createRes->assertCreated()
            ->assertJsonPath('shipment.current_status', 'created');

        $shipmentId = $createRes->json('shipment.id');

        $this->putJson("/api/shipments/{$shipmentId}", [
            'current_status' => 'booked',
        ])->assertOk()->assertJsonPath('shipment.current_status', 'booked');

        $this->deleteJson("/api/shipments/{$shipmentId}")->assertOk();
        $this->assertDatabaseMissing('shipments', ['id' => $shipmentId]);
    }

    public function test_customer_cannot_create_update_or_delete_shipment(): void
    {
        $customer = $this->makeUser('customer');
        $shipment = $this->makeShipment(['customer_id' => $customer->id]);

        Sanctum::actingAs($customer);

        $this->postJson('/api/shipments', [])->assertForbidden();
        $this->putJson("/api/shipments/{$shipment->id}", ['cargo_type' => 'X'])->assertForbidden();
        $this->deleteJson("/api/shipments/{$shipment->id}")->assertForbidden();
    }

    public function test_validation_rejects_same_origin_and_destination(): void
    {
        $operator = $this->makeUser('logistics_operator');
        $customer = $this->makeUser('customer');
        $carrier = $this->makeCarrier();
        $location = $this->makeLocation('Same Port');

        Sanctum::actingAs($operator);

        $this->postJson('/api/shipments', [
            'customer_id' => $customer->id,
            'carrier_id' => $carrier->id,
            'origin_location_id' => $location->id,
            'destination_location_id' => $location->id,
            'cargo_type' => 'Food',
            'expected_departure_at' => now()->addDay()->toDateTimeString(),
            'expected_arrival_at' => now()->addDays(2)->toDateTimeString(),
        ])->assertStatus(422)->assertJsonValidationErrors(['origin_location_id']);
    }

    public function test_eta_weather_and_current_location_endpoints_work_with_mocked_weather(): void
    {
        Http::fake([
            '*' => Http::response([
                'current' => [
                    'temperature_2m' => 29.4,
                    'wind_speed_10m' => 11.2,
                    'weather_code' => 1,
                    'time' => '2026-11-29T15:00',
                ],
            ], 200),
        ]);

        $customer = $this->makeUser('customer');
        $shipment = $this->makeShipment(['customer_id' => $customer->id]);

        Sanctum::actingAs($customer);

        $this->getJson("/api/shipments/{$shipment->id}/eta")
            ->assertOk()
            ->assertJsonStructure(['is_delayed', 'delay_minutes', 'formula']);

        $this->getJson("/api/shipments/{$shipment->id}/weather")
            ->assertOk()
            ->assertJsonPath('available', true)
            ->assertJsonPath('temperature_c', 29.4)
            ->assertJsonStructure(['disclaimer']);

        $this->getJson("/api/shipments/{$shipment->id}/current-location")
            ->assertOk()
            ->assertJsonStructure(['current_location']);
    }
}
