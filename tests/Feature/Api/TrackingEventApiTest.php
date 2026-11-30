<?php

namespace Tests\Feature\Api;

use App\Models\TrackingEvent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\Concerns\CreatesCargoTraceData;
use Tests\TestCase;

class TrackingEventApiTest extends TestCase
{
    use RefreshDatabase;
    use CreatesCargoTraceData;

    public function test_operator_can_record_tracking_event_and_customer_can_view_own(): void
    {
        $operator = $this->makeUser('logistics_operator');
        $customer = $this->makeUser('customer');
        $otherCustomer = $this->makeUser('customer');
        $shipment = $this->makeShipment([
            'customer_id' => $customer->id,
            'current_status' => 'created',
        ]);
        $location = $this->makeLocation('Tanjung Priok');

        Sanctum::actingAs($operator);

        $res = $this->postJson('/api/tracking-events', [
            'shipment_id' => $shipment->id,
            'event_type' => 'booking_confirmed',
            'status' => 'booked',
            'event_time' => '2026-12-01 10:00:00',
            'location_id' => $location->id,
            'description' => 'Booked with carrier.',
        ]);

        $res->assertCreated()
            ->assertJsonPath('event.event_type', 'booking_confirmed');

        $eventId = $res->json('event.id');

        Sanctum::actingAs($customer);
        $this->getJson('/api/tracking-events?shipment_id=' . $shipment->id)
            ->assertOk()
            ->assertJsonCount(1, 'data');

        $this->getJson("/api/tracking-events/{$eventId}")->assertOk();

        Sanctum::actingAs($otherCustomer);
        $this->getJson("/api/tracking-events/{$eventId}")->assertForbidden();
        $this->postJson('/api/tracking-events', [])->assertForbidden();
    }

    public function test_only_admin_can_delete_tracking_event(): void
    {
        $admin = $this->makeUser('admin');
        $operator = $this->makeUser('logistics_operator');
        $shipment = $this->makeShipment();
        $event = TrackingEvent::create([
            'shipment_id' => $shipment->id,
            'user_id' => $operator->id,
            'event_type' => 'shipment_created',
            'status' => 'created',
            'event_time' => now(),
        ]);

        Sanctum::actingAs($operator);
        $this->deleteJson("/api/tracking-events/{$event->id}")->assertForbidden();

        Sanctum::actingAs($admin);
        $this->deleteJson("/api/tracking-events/{$event->id}")->assertOk();
        $this->assertDatabaseMissing('tracking_events', ['id' => $event->id]);
    }
}
