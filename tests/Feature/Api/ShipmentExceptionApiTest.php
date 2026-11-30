<?php

namespace Tests\Feature\Api;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\Concerns\CreatesCargoTraceData;
use Tests\TestCase;

class ShipmentExceptionApiTest extends TestCase
{
    use RefreshDatabase;
    use CreatesCargoTraceData;

    public function test_operator_can_report_and_resolve_exception_while_customer_is_read_only(): void
    {
        $operator = $this->makeUser('logistics_operator');
        $customer = $this->makeUser('customer');
        $otherCustomer = $this->makeUser('customer');
        $shipment = $this->makeShipment(['customer_id' => $customer->id]);

        Sanctum::actingAs($operator);

        $createRes = $this->postJson('/api/shipment-exceptions', [
            'shipment_id' => $shipment->id,
            'exception_type' => 'WEATHER_DELAY',
            'severity' => 'medium',
            'description' => 'Port closed due to storm.',
            'detected_at' => '2026-12-01 12:00:00',
        ]);

        $createRes->assertCreated()
            ->assertJsonPath('exception.exception_type', 'WEATHER_DELAY')
            ->assertJsonPath('exception.status', 'OPEN');

        $exceptionId = $createRes->json('exception.id');

        $this->putJson("/api/shipment-exceptions/{$exceptionId}", [
            'status' => 'INVESTIGATING',
        ])->assertOk()->assertJsonPath('exception.status', 'INVESTIGATING');

        Sanctum::actingAs($customer);
        $this->getJson('/api/shipment-exceptions')->assertOk()->assertJsonCount(1, 'data');
        $this->getJson("/api/shipment-exceptions/{$exceptionId}")->assertOk();
        $this->putJson("/api/shipment-exceptions/{$exceptionId}", ['status' => 'RESOLVED'])->assertForbidden();

        Sanctum::actingAs($otherCustomer);
        $this->getJson("/api/shipment-exceptions/{$exceptionId}")->assertForbidden();
    }
}
