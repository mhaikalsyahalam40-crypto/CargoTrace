<?php

namespace App\Services;

use App\Models\Shipment;
use Carbon\Carbon;

class EtaService
{
    /**
     * Evaluate deterministic ETA, delay duration, severity, and explanation.
     *
     * @return array{
     *     expected_arrival_at: ?string,
     *     estimated_arrival_at: ?string,
     *     is_delayed: bool,
     *     delay_minutes: int,
     *     delay_hours: float,
     *     delay_severity: ?string,
     *     threshold_hours: float,
     *     exceeds_threshold: bool,
     *     reason: string,
     *     formula: string
     * }
     */
    public function evaluate(Shipment $shipment, ?Carbon $overrideEta = null): array
    {
        $expected = $shipment->expected_arrival_at?->copy();
        $estimated = $overrideEta?->copy()
            ?? $shipment->estimated_arrival_at?->copy()
            ?? ($shipment->current_status === 'delivered' ? $shipment->delivered_at?->copy() : null)
            ?? $expected?->copy();

        $thresholdHours = (float) config('cargotrace.delay_threshold_hours', 0);

        if (!$expected || !$estimated) {
            return [
                'expected_arrival_at' => $expected?->toIso8601String(),
                'estimated_arrival_at' => $estimated?->toIso8601String(),
                'is_delayed' => false,
                'delay_minutes' => 0,
                'delay_hours' => 0.0,
                'delay_severity' => null,
                'threshold_hours' => $thresholdHours,
                'exceeds_threshold' => false,
                'reason' => 'Expected arrival or estimated arrival is not scheduled yet.',
                'formula' => 'ETA - Expected Arrival (unavailable)',
            ];
        }

        // A shipment is delayed strictly when ETA > expected arrival.
        if ($estimated->lte($expected)) {
            $earlyMinutes = (int) $estimated->diffInMinutes($expected);

            return [
                'expected_arrival_at' => $expected->toIso8601String(),
                'estimated_arrival_at' => $estimated->toIso8601String(),
                'is_delayed' => false,
                'delay_minutes' => 0,
                'delay_hours' => 0.0,
                'delay_severity' => null,
                'threshold_hours' => $thresholdHours,
                'exceeds_threshold' => false,
                'reason' => $earlyMinutes === 0
                    ? "On schedule: ETA ({$estimated->format('Y-m-d H:i')}) matches expected arrival ({$expected->format('Y-m-d H:i')})."
                    : "On schedule: ETA ({$estimated->format('Y-m-d H:i')}) is {$earlyMinutes} minutes earlier than expected arrival ({$expected->format('Y-m-d H:i')}).",
                'formula' => 'max(0, ETA - Expected Arrival) = 0 minutes',
            ];
        }

        $delayMinutes = (int) $expected->diffInMinutes($estimated);
        $delayHours = round($delayMinutes / 60, 2);
        $severity = $this->classifySeverity($delayHours);
        $exceedsThreshold = $thresholdHours > 0
            ? $delayHours > $thresholdHours
            : $delayMinutes > 0;

        $thresholdText = $thresholdHours > 0
            ? "Threshold is {$thresholdHours}h (" . ($exceedsThreshold ? 'breached' : 'within configured tolerance') . ').'
            : 'Configured threshold is 0h (all positive delays flagged).';

        $reason = sprintf(
            'Delayed by %s hours (%d min): ETA (%s) exceeds expected arrival (%s). Severity: %s. %s',
            number_format($delayHours, 2),
            $delayMinutes,
            $estimated->format('Y-m-d H:i'),
            $expected->format('Y-m-d H:i'),
            strtoupper($severity),
            $thresholdText
        );

        return [
            'expected_arrival_at' => $expected->toIso8601String(),
            'estimated_arrival_at' => $estimated->toIso8601String(),
            'is_delayed' => true,
            'delay_minutes' => $delayMinutes,
            'delay_hours' => $delayHours,
            'delay_severity' => $severity,
            'threshold_hours' => $thresholdHours,
            'exceeds_threshold' => $exceedsThreshold,
            'reason' => $reason,
            'formula' => sprintf(
                '%s - %s = %d minutes (%.2f hours)',
                $estimated->format('Y-m-d H:i'),
                $expected->format('Y-m-d H:i'),
                $delayMinutes,
                $delayHours
            ),
        ];
    }

    /**
     * Classify delay severity based on delay duration in hours.
     *
     * - 0 to 6 hours: low
     * - >6 to 24 hours: medium
     * - >24 hours: high
     */
    public function classifySeverity(float $delayHours): ?string
    {
        if ($delayHours <= 0) {
            return null;
        }

        if ($delayHours <= 6.0) {
            return 'low';
        }

        if ($delayHours <= 24.0) {
            return 'medium';
        }

        return 'high';
    }

    /**
     * Persist deterministic ETA and delay metrics onto the shipment model.
     */
    public function syncShipment(Shipment $shipment, ?Carbon $overrideEta = null): Shipment
    {
        $evaluation = $this->evaluate($shipment, $overrideEta);

        $shipment->estimated_arrival_at = $evaluation['estimated_arrival_at']
            ? Carbon::parse($evaluation['estimated_arrival_at'])
            : null;
        $shipment->delay_minutes = $evaluation['delay_minutes'];
        $shipment->delay_severity = $evaluation['delay_severity'];
        $shipment->delay_reason = $evaluation['reason'];
        $shipment->save();

        return $shipment;
    }
}
