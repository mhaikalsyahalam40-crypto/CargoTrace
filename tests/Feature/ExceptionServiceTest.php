<?php

namespace Tests\Feature;

use App\Services\ExceptionService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\Concerns\CreatesCargoTraceData;
use Tests\TestCase;

class ExceptionServiceTest extends TestCase
{
    use RefreshDatabase;
    use CreatesCargoTraceData;

    private ExceptionService $exceptionService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->exceptionService = app(ExceptionService::class);
    }

    public function test_report_exception_creates_record_and_syncs_eta(): void
    {
        $operator = $this->makeUser('logistics_operator');
        $expected = Carbon::parse('2026-12-10 12:00:00');
        $shipment = $this->makeShipment([
            'expected_arrival_at' => $expected,
            'estimated_arrival_at' => $expected,
        ]);

        $newEta = $expected->copy()->addHours(26);
        $exception = $this->exceptionService->report($shipment, [
            'exception_type' => 'CUSTOMS_HOLD',
            'severity' => 'high',
            'status' => 'OPEN',
            'description' => 'Awaiting customs clearance.',
            'detected_at' => '2026-12-08 11:00:00',
            'estimated_arrival_at' => $newEta->toDateTimeString(),
        ], $operator);

        $this->assertSame('CUSTOMS_HOLD', $exception->exception_type);
        $this->assertSame('OPEN', $exception->status);
        $this->assertSame('high', $shipment->fresh()->delay_severity);
    }

    public function test_invalid_exception_type_throws_validation_exception(): void
    {
        $operator = $this->makeUser('logistics_operator');
        $shipment = $this->makeShipment();

        $this->expectException(ValidationException::class);

        $this->exceptionService->report($shipment, [
            'exception_type' => 'INVALID_TYPE',
            'severity' => 'low',
            'status' => 'OPEN',
            'description' => 'Invalid type test.',
            'detected_at' => now(),
        ], $operator);
    }

    public function test_valid_exception_transitions_open_to_investigating_to_resolved(): void
    {
        $operator = $this->makeUser('logistics_operator');
        $shipment = $this->makeShipment();

        $exception = $this->exceptionService->report($shipment, [
            'exception_type' => 'PORT_CONGESTION',
            'severity' => 'medium',
            'status' => 'OPEN',
            'description' => 'Berth queue delay.',
            'detected_at' => now(),
        ], $operator);

        $investigating = $this->exceptionService->update($exception, ['status' => 'INVESTIGATING'], $operator);
        $this->assertSame('INVESTIGATING', $investigating->status);
        $this->assertNull($investigating->resolved_at);

        $resolved = $this->exceptionService->update($investigating, ['status' => 'RESOLVED'], $operator);
        $this->assertSame('RESOLVED', $resolved->status);
        $this->assertNotNull($resolved->resolved_at);
    }

    public function test_resolved_exception_cannot_transition_back_to_open(): void
    {
        $operator = $this->makeUser('logistics_operator');
        $shipment = $this->makeShipment();

        $exception = $this->exceptionService->report($shipment, [
            'exception_type' => 'DOCUMENTATION_ISSUE',
            'severity' => 'low',
            'status' => 'RESOLVED',
            'description' => 'Resolved immediately.',
            'detected_at' => now(),
        ], $operator);

        $this->expectException(ValidationException::class);

        $this->exceptionService->update($exception, ['status' => 'OPEN'], $operator);
    }
}
