<?php

namespace Tests\Unit;

use App\Models\Shipment;
use App\Services\EtaService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesCargoTraceData;
use Tests\TestCase;

class EtaServiceTest extends TestCase
{
    use RefreshDatabase;
    use CreatesCargoTraceData;

    private EtaService $etaService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->etaService = app(EtaService::class);
    }

    public function test_no_delay_when_eta_equals_expected(): void
    {
        $expected = Carbon::parse('2026-12-10 12:00:00');
        $shipment = new Shipment([
            'expected_arrival_at' => $expected,
            'estimated_arrival_at' => $expected->copy(),
            'current_status' => 'in_transit',
        ]);

        $result = $this->etaService->evaluate($shipment);

        $this->assertFalse($result['is_delayed']);
        $this->assertSame(0, $result['delay_minutes']);
        $this->assertNull($result['delay_severity']);
        $this->assertFalse($result['exceeds_threshold']);
    }

    public function test_on_time_when_eta_is_earlier_than_expected(): void
    {
        $expected = Carbon::parse('2026-12-10 12:00:00');
        $shipment = new Shipment([
            'expected_arrival_at' => $expected,
            'estimated_arrival_at' => $expected->copy()->subHours(3),
            'current_status' => 'in_transit',
        ]);

        $result = $this->etaService->evaluate($shipment);

        $this->assertFalse($result['is_delayed']);
        $this->assertSame(0, $result['delay_minutes']);
        $this->assertNull($result['delay_severity']);
    }

    public function test_delay_calculated_in_minutes_and_low_severity(): void
    {
        $expected = Carbon::parse('2026-12-10 12:00:00');
        $shipment = new Shipment([
            'expected_arrival_at' => $expected,
            'estimated_arrival_at' => $expected->copy()->addHours(4),
            'current_status' => 'in_transit',
        ]);

        $result = $this->etaService->evaluate($shipment);

        $this->assertTrue($result['is_delayed']);
        $this->assertSame(240, $result['delay_minutes']);
        $this->assertSame(4.0, $result['delay_hours']);
        $this->assertSame('low', $result['delay_severity']);
    }

    public function test_medium_severity_for_delay_between_6_and_24_hours(): void
    {
        $expected = Carbon::parse('2026-12-10 12:00:00');
        $shipment = new Shipment([
            'expected_arrival_at' => $expected,
            'estimated_arrival_at' => $expected->copy()->addHours(12),
            'current_status' => 'in_transit',
        ]);

        $result = $this->etaService->evaluate($shipment);

        $this->assertTrue($result['is_delayed']);
        $this->assertSame(720, $result['delay_minutes']);
        $this->assertSame('medium', $result['delay_severity']);
    }

    public function test_high_severity_for_delay_over_24_hours(): void
    {
        $expected = Carbon::parse('2026-12-10 12:00:00');
        $shipment = new Shipment([
            'expected_arrival_at' => $expected,
            'estimated_arrival_at' => $expected->copy()->addHours(30),
            'current_status' => 'in_transit',
        ]);

        $result = $this->etaService->evaluate($shipment);

        $this->assertTrue($result['is_delayed']);
        $this->assertSame(1800, $result['delay_minutes']);
        $this->assertSame('high', $result['delay_severity']);
    }

    public function test_configurable_delay_threshold_is_respected(): void
    {
        config(['cargotrace.delay_threshold_hours' => 12.0]);

        $expected = Carbon::parse('2026-12-10 12:00:00');
        $withinTolerance = new Shipment([
            'expected_arrival_at' => $expected,
            'estimated_arrival_at' => $expected->copy()->addHours(8),
        ]);
        $breached = new Shipment([
            'expected_arrival_at' => $expected,
            'estimated_arrival_at' => $expected->copy()->addHours(14),
        ]);

        $res1 = $this->etaService->evaluate($withinTolerance);
        $res2 = $this->etaService->evaluate($breached);

        $this->assertTrue($res1['is_delayed']);
        $this->assertFalse($res1['exceeds_threshold']);
        $this->assertTrue($res2['exceeds_threshold']);
    }

    public function test_sync_shipment_persists_eta_and_delay_fields(): void
    {
        $expected = Carbon::parse('2026-12-10 12:00:00');
        $shipment = $this->makeShipment([
            'expected_arrival_at' => $expected,
            'estimated_arrival_at' => $expected,
        ]);

        $newEta = $expected->copy()->addHours(10);
        $this->etaService->syncShipment($shipment, $newEta);

        $fresh = $shipment->fresh();
        $this->assertSame(600, $fresh->delay_minutes);
        $this->assertSame('medium', $fresh->delay_severity);
        $this->assertNotNull($fresh->delay_reason);
        $this->assertTrue($fresh->estimated_arrival_at->equalTo($newEta));
    }
}
