<?php

namespace App\Services;

use App\Models\Carrier;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class DashboardService
{
    /**
     * Build database-backed dashboard metrics and chart datasets for the given user role.
     *
     * @return array<string, mixed>
     */
    public function getMetricsForUser(User $user): array
    {
        $shipmentQuery = Shipment::query();
        $exceptionQuery = ShipmentException::query();

        if ($user->role === 'customer') {
            $shipmentQuery->where('customer_id', $user->id);
            $exceptionQuery->whereHas('shipment', fn ($q) => $q->where('customer_id', $user->id));
        }

        $totalShipments = (clone $shipmentQuery)->count();
        $inTransitShipments = (clone $shipmentQuery)->where('current_status', 'in_transit')->count();
        $deliveredShipments = (clone $shipmentQuery)->where('current_status', 'delivered')->count();
        $delayedShipments = (clone $shipmentQuery)->where('delay_minutes', '>', 0)->count();
        $pendingProcessing = (clone $shipmentQuery)->whereIn('current_status', ['created', 'booked', 'picked_up'])->count();

        $openExceptions = (clone $exceptionQuery)->whereIn('status', ['OPEN', 'INVESTIGATING'])->count();
        $shipmentsWithExceptions = (clone $shipmentQuery)->whereHas('exceptions')->count();

        $delayRate = $totalShipments > 0
            ? round(($delayedShipments / $totalShipments) * 100, 1)
            : 0.0;

        $exceptionRate = $totalShipments > 0
            ? round(($shipmentsWithExceptions / $totalShipments) * 100, 1)
            : 0.0;

        // Shipments by status (in canonical lifecycle order).
        $statusCountsRaw = (clone $shipmentQuery)
            ->select('current_status', DB::raw('COUNT(*) as total'))
            ->groupBy('current_status')
            ->pluck('total', 'current_status')
            ->toArray();

        $statuses = config('cargotrace.shipment_statuses', []);
        $byStatus = [];
        foreach ($statuses as $key => $label) {
            $byStatus[] = [
                'key' => $key,
                'label' => $label,
                'count' => (int) ($statusCountsRaw[$key] ?? 0),
            ];
        }

        // Shipments by carrier.
        $carrierCounts = (clone $shipmentQuery)
            ->leftJoin('carriers', 'shipments.carrier_id', '=', 'carriers.id')
            ->select(
                DB::raw("COALESCE(carriers.name, 'Unassigned') as carrier_name"),
                DB::raw('COUNT(shipments.id) as total')
            )
            ->groupBy('carrier_name')
            ->orderByDesc('total')
            ->get()
            ->map(fn ($row) => [
                'label' => $row->carrier_name,
                'count' => (int) $row->total,
            ])
            ->values()
            ->all();

        $recentShipments = (clone $shipmentQuery)
            ->with(['customer', 'carrier', 'origin', 'destination', 'latestTrackingEvent.location'])
            ->latest()
            ->take(5)
            ->get();

        // Globe Routes, Map Points & Live Weather
        $allForGlobe = (clone $shipmentQuery)
            ->with(['customer', 'carrier', 'origin', 'destination', 'trackingEvents.location'])
            ->get();

        $mapPoints = [];
        $globeRoutes = [];
        foreach ($allForGlobe as $s) {
            $addPt = function ($loc, string $label, string $type) use (&$mapPoints, $s) {
                if ($loc && $loc->latitude !== null && $loc->longitude !== null) {
                    $mapPoints[] = [
                        'id' => $s->id,
                        'label' => $label,
                        'shipment' => $s->shipment_number,
                        'status' => strtoupper($s->current_status),
                        'carrier' => $s->carrier?->name ?? '-',
                        'type' => $type,
                        'city' => $loc->city,
                        'country' => $loc->country,
                        'lat' => (float) $loc->latitude,
                        'lng' => (float) $loc->longitude,
                    ];
                }
            };

            $addPt($s->origin, 'Origin', 'origin');
            $checkpoints = [];
            foreach ($s->trackingEvents->sortBy('event_time') as $ev) {
                $addPt($ev->location, 'Tracking: ' . str_replace('_', ' ', $ev->status ?? $ev->event_type ?? ''), 'tracking');
                if ($ev->location && $ev->location->latitude !== null && $ev->location->longitude !== null) {
                    $checkpoints[] = [
                        'city' => $ev->location->city,
                        'country' => $ev->location->country,
                        'lat' => (float) $ev->location->latitude,
                        'lng' => (float) $ev->location->longitude,
                    ];
                }
            }
            $addPt($s->destination, 'Destination', 'destination');

            if ($s->origin && $s->destination && $s->origin->latitude !== null && $s->destination->latitude !== null) {
                $cName = strtolower($s->carrier?->name ?? '');
                $mode = str_contains($cName, 'maersk') || str_contains($cName, 'cma') || str_contains($cName, 'ocean') || str_contains($cName, 'sea')
                    ? 'ship'
                    : (str_contains($cName, 'jne') || str_contains($cName, 'truck') || str_contains($cName, 'land')
                        ? 'truck'
                        : 'plane');

                $globeRoutes[] = [
                    'id' => $s->id,
                    'shipment_number' => $s->shipment_number,
                    'status' => strtoupper($s->current_status),
                    'carrier' => $s->carrier?->name ?? '-',
                    'transport_mode' => $mode,
                    'origin' => [
                        'city' => $s->origin->city,
                        'country' => $s->origin->country,
                        'lat' => (float) $s->origin->latitude,
                        'lng' => (float) $s->origin->longitude,
                    ],
                    'destination' => [
                        'city' => $s->destination->city,
                        'country' => $s->destination->country,
                        'lat' => (float) $s->destination->latitude,
                        'lng' => (float) $s->destination->longitude,
                    ],
                    'checkpoints' => $checkpoints,
                ];
            }
        }

        $weatherLoc = $recentShipments->first()?->destination ?? $allForGlobe->first()?->destination;
        $destinationWeather = null;
        if ($weatherLoc && $weatherLoc->latitude !== null && $weatherLoc->longitude !== null && !app()->runningUnitTests()) {
            try {
                $resp = Http::timeout(4)->get('https://api.open-meteo.com/v1/forecast', [
                    'latitude' => (float) $weatherLoc->latitude,
                    'longitude' => (float) $weatherLoc->longitude,
                    'current_weather' => 'true',
                    'timezone' => 'auto',
                ]);
                if ($resp->ok() && isset($resp['current_weather'])) {
                    $cw = $resp['current_weather'];
                    $code = (int) ($cw['weathercode'] ?? 0);
                    $cond = $code === 0 ? 'Clear Sky' : ($code <= 3 ? 'Partly Cloudy' : ($code <= 48 ? 'Foggy' : ($code <= 67 ? 'Rainy' : 'Thunderstorm')));
                    $destinationWeather = [
                        'city' => $weatherLoc->city,
                        'country' => $weatherLoc->country,
                        'temperature' => $cw['temperature'] ?? '--',
                        'windspeed' => $cw['windspeed'] ?? '--',
                        'condition' => $cond,
                    ];
                }
            } catch (\Throwable $e) {
            }
        }

        return [
            'stats' => [
                'total_shipments' => $totalShipments,
                'in_transit' => $inTransitShipments,
                'delivered' => $deliveredShipments,
                'delayed_shipments' => $delayedShipments,
                'pending_processing' => $pendingProcessing,
                'open_exceptions' => $openExceptions,
                'delay_rate' => $delayRate,
                'exception_rate' => $exceptionRate,
                'total_customers' => $user->role === 'admin' ? User::where('role', 'customer')->count() : null,
                'active_carriers' => $user->role === 'admin' ? Carrier::where('is_active', true)->count() : null,
            ],
            'charts' => [
                'by_status' => $byStatus,
                'by_carrier' => $carrierCounts,
            ],
            'recentShipments' => $recentShipments,
            'globeRoutes' => $globeRoutes,
            'mapPoints' => $mapPoints,
            'destinationWeather' => $destinationWeather,
        ];
    }

    /**
     * Build real database-backed analytics for Admin and Customer Dashboards (role-scoped).
     *
     * @return array<string, mixed>
     */
    public function getAdminAnalytics(int $days = 30, string $granularity = 'daily', ?User $user = null): array
    {
        $days = in_array($days, [7, 30, 90, 365], true) ? $days : 30;
        $granularity = in_array($granularity, ['daily', 'weekly', 'monthly'], true) ? $granularity : 'daily';

        $end = now()->endOfDay();
        $start = now()->subDays($days - 1)->startOfDay();
        $prevEnd = $start->copy()->subSecond();
        $prevStart = $prevEnd->copy()->subDays($days - 1)->startOfDay();

        $baseQuery = function () use ($user) {
            $q = Shipment::query();
            if ($user && $user->role === 'customer') {
                $q->where('shipments.customer_id', $user->id);
            }
            return $q;
        };

        $currentShipments = $baseQuery()->whereBetween('created_at', [$start, $end])->get();
        $previousShipments = $baseQuery()->whereBetween('created_at', [$prevStart, $prevEnd])->get();

        // Overall totals across database (role-scoped) + period comparison
        $allTotal = $baseQuery()->count();
        $allDelivered = $baseQuery()->where('current_status', 'delivered')->count();
        $allInTransit = $baseQuery()->where('current_status', 'in_transit')->count();
        $allPending = $baseQuery()->whereIn('current_status', ['created', 'booked', 'picked_up'])->count();
        $allFailed = $baseQuery()->whereHas('exceptions', fn ($q) => $q->whereIn('status', ['OPEN', 'INVESTIGATING']))->count();

        $pctChange = function (int $cur, int $prev): array {
            if ($prev === 0) {
                return [
                    'value' => $cur > 0 ? 100.0 : 0.0,
                    'direction' => $cur > 0 ? 'up' : 'neutral',
                ];
            }
            $diff = round((($cur - $prev) / $prev) * 100, 1);

            return [
                'value' => abs($diff),
                'direction' => $diff > 0 ? 'up' : ($diff < 0 ? 'down' : 'neutral'),
            ];
        };

        $curTotal = $currentShipments->count();
        $prevTotal = $previousShipments->count();
        $curDelivered = $currentShipments->where('current_status', 'delivered')->count();
        $prevDelivered = $previousShipments->where('current_status', 'delivered')->count();
        $curInTransit = $currentShipments->where('current_status', 'in_transit')->count();
        $prevInTransit = $previousShipments->where('current_status', 'in_transit')->count();
        $curPending = $currentShipments->whereIn('current_status', ['created', 'booked', 'picked_up'])->count();
        $prevPending = $previousShipments->whereIn('current_status', ['created', 'booked', 'picked_up'])->count();

        $cards = [
            'total' => ['count' => $allTotal, 'period_count' => $curTotal, 'change' => $pctChange($curTotal, $prevTotal)],
            'delivered' => ['count' => $allDelivered, 'period_count' => $curDelivered, 'change' => $pctChange($curDelivered, $prevDelivered)],
            'in_transit' => ['count' => $allInTransit, 'period_count' => $curInTransit, 'change' => $pctChange($curInTransit, $prevInTransit)],
            'pending' => ['count' => $allPending, 'period_count' => $curPending, 'change' => $pctChange($curPending, $prevPending)],
        ];

        // Build Shipment Trend series (Daily / Weekly / Monthly)
        $trendLabels = [];
        $trendTotal = [];
        $trendDelivered = [];
        $trendPending = [];

        if ($granularity === 'daily') {
            $cursor = $start->copy();
            while ($cursor->lte($end)) {
                $key = $cursor->format('Y-m-d');
                $bucket = $currentShipments->filter(fn ($s) => $s->created_at?->format('Y-m-d') === $key);
                $trendLabels[] = $cursor->format('d M');
                $trendTotal[] = $bucket->count();
                $trendDelivered[] = $bucket->where('current_status', 'delivered')->count();
                $trendPending[] = $bucket->whereIn('current_status', ['created', 'booked', 'picked_up'])->count();
                $cursor->addDay();
            }
        } elseif ($granularity === 'weekly') {
            $cursor = $start->copy()->startOfWeek();
            while ($cursor->lte($end)) {
                $weekEnd = $cursor->copy()->endOfWeek();
                $bucket = $currentShipments->filter(fn ($s) => $s->created_at && $s->created_at->between($cursor, $weekEnd));
                $trendLabels[] = $cursor->format('d M');
                $trendTotal[] = $bucket->count();
                $trendDelivered[] = $bucket->where('current_status', 'delivered')->count();
                $trendPending[] = $bucket->whereIn('current_status', ['created', 'booked', 'picked_up'])->count();
                $cursor->addWeek();
            }
        } else {
            $cursor = $start->copy()->startOfMonth();
            while ($cursor->lte($end)) {
                $key = $cursor->format('Y-m');
                $bucket = $currentShipments->filter(fn ($s) => $s->created_at?->format('Y-m') === $key);
                $trendLabels[] = $cursor->format('M Y');
                $trendTotal[] = $bucket->count();
                $trendDelivered[] = $bucket->where('current_status', 'delivered')->count();
                $trendPending[] = $bucket->whereIn('current_status', ['created', 'booked', 'picked_up'])->count();
                $cursor->addMonth();
            }
        }

        // Donut status breakdown (Delivered, In Transit, Pending, Failed/Exception)
        $donutTotal = max(1, $allDelivered + $allInTransit + $allPending + $allFailed);
        $statusDonut = [
            ['label' => 'Delivered', 'count' => $allDelivered, 'pct' => round(($allDelivered / $donutTotal) * 100), 'color' => '#10B981'],
            ['label' => 'In Transit', 'count' => $allInTransit, 'pct' => round(($allInTransit / $donutTotal) * 100), 'color' => '#2563EB'],
            ['label' => 'Pending', 'count' => $allPending, 'pct' => round(($allPending / $donutTotal) * 100), 'color' => '#F59E0B'],
            ['label' => 'Failed', 'count' => $allFailed, 'pct' => round(($allFailed / $donutTotal) * 100), 'color' => '#EF4444'],
        ];

        // Top Destinations from actual DB (role-scoped)
        $topDestRows = $baseQuery()
            ->join('locations', 'shipments.destination_location_id', '=', 'locations.id')
            ->select('locations.city', 'locations.country', DB::raw('COUNT(shipments.id) as total'))
            ->groupBy('locations.city', 'locations.country')
            ->orderByDesc('total')
            ->get();

        $destSum = max(1, (int) $topDestRows->sum('total'));
        $topDestinations = $topDestRows->take(4)->map(fn ($row) => [
            'name' => $row->city . ($row->country ? ', ' . $row->country : ''),
            'count' => (int) $row->total,
            'pct' => (int) round(($row->total / $destSum) * 100),
        ])->values()->all();

        // Monthly Performance (Last 6 months: Current Year vs Previous Year)
        $currentYear = now()->year;
        $prevYear = $currentYear - 1;
        $allYearShipments = $baseQuery()->whereYear('created_at', '>=', $prevYear)->get();

        $monthlyLabels = [];
        $monthlyCurrentYear = [];
        $monthlyPrevYear = [];

        for ($i = 5; $i >= 0; $i--) {
            $monthDate = now()->subMonths($i);
            $m = (int) $monthDate->format('m');
            $monthlyLabels[] = $monthDate->format('M');
            $monthlyCurrentYear[] = $allYearShipments->filter(
                fn ($s) => $s->created_at && (int) $s->created_at->format('Y') === $currentYear && (int) $s->created_at->format('m') === $m
            )->count();
            $monthlyPrevYear[] = $allYearShipments->filter(
                fn ($s) => $s->created_at && (int) $s->created_at->format('Y') === $prevYear && (int) $s->created_at->format('m') === $m
            )->count();
        }

        return [
            'days' => $days,
            'granularity' => $granularity,
            'cards' => $cards,
            'trend' => [
                'labels' => $trendLabels,
                'total' => $trendTotal,
                'delivered' => $trendDelivered,
                'pending' => $trendPending,
            ],
            'status_donut' => $statusDonut,
            'top_destinations' => $topDestinations,
            'monthly_performance' => [
                'labels' => $monthlyLabels,
                'prev_year_label' => (string) $prevYear,
                'curr_year_label' => (string) $currentYear,
                'prev_year' => $monthlyPrevYear,
                'curr_year' => $monthlyCurrentYear,
            ],
        ];
    }
}
