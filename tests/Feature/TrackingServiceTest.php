<?php

namespace Tests\Feature;

use App\Services\TrackingService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\Concerns\CreatesCargoTraceData;
use Tests\TestCase;

class TrackingServiceTest extends TestCase
{
    use RefreshDatabase;
    use CreatesCargoTraceData;

    private TrackingService $trackingService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->trackingService = app(TrackingService::class);
    }

    public function test_record_event_appends_event_and_syncs_status_and_eta(): void
    {
        $operator = $this->makeUser('logistics_operator');
        $expectedArrival = Carbon::parse('2026-12-10 12:00:00');
        $shipment = $this->makeShipment([
            'current_status' => 'created',
            'expected_arrival_at' => $expectedArrival,
            'estimated_arrival_at' => $expectedArrival,
        ]);
        $hub = $this->makeLocation('Batam Hub', ['latitude' => 1.0456, 'longitude' => 104.0305]);

        $newEta = $expectedArrival->copy()->addHours(8);
        $event = $this->trackingService->recordEvent($shipment, [
            'event_type' => 'booking_confirmed',
            'status' => 'booked',
            'location_id' => $hub->id,
            'event_time' => '2026-12-08 09:00:00',
            'estimated_arrival_at' => $newEta->toDateTimeString(),
            'description' => 'Booking confirmed at Batam Hub.',
        ], $operator);

        $fresh = $shipment->fresh();
        $this->assertSame('booked', $fresh->current_status);
        $this->assertSame(480, $fresh->delay_minutes);
        $this->assertSame('medium', $fresh->delay_severity);
        $this->assertEquals(1.0456, (float) $event->latitude);
        $this->assertEquals(104.0305, (float) $event->longitude);
    }

    public function test_chronological_ordering_rejects_backdated_event(): void
    {
        $operator = $this->makeUser('logistics_operator');
        $shipment = $this->makeShipment(['current_status' => 'created']);

        $this->trackingService->recordEvent($shipment, [
            'event_type' => 'booking_confirmed',
            'status' => 'booked',
            'event_time' => '2026-12-08 12:00:00',
        ], $operator);

        $this->expectException(ValidationException::class);

        $this->trackingService->recordEvent($shipment, [
            'event_type' => 'picked_up',
            'status' => 'picked_up',
            'event_time' => '2026-12-08 10:00:00',
        ], $operator);
    }

    public function test_get_current_location_returns_latest_valid_event_location(): void
    {
        $operator = $this->makeUser('logistics_operator');
        $shipment = $this->makeShipment(['current_status' => 'created']);
        $hub1 = $this->makeLocation('Hub One');
        $hub2 = $this->makeLocation('Hub Two', ['city' => 'Semarang', 'latitude' => -6.9667, 'longitude' => 110.4167]);

        $this->trackingService->recordEvent($shipment, [
            'event_type' => 'booking_confirmed',
            'status' => 'booked',
            'location_id' => $hub1->id,
            'event_time' => '2026-12-08 09:00:00',
        ], $operator);

        $this->trackingService->recordEvent($shipment, [
            'event_type' => 'picked_up',
            'status' => 'picked_up',
            'location_id' => $hub2->id,
            'event_time' => '2026-12-08 15:00:00',
        ], $operator);

        $current = $this->trackingService->getCurrentLocation($shipment);

        $this->assertSame('Hub Two', $current['name']);
        $this->assertSame('Semarang', $current['city']);
    }
}
