<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use App\Services\External\WeatherService;
use App\Services\TrackingService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly DashboardService $dashboardService,
        private readonly WeatherService $weatherService,
        private readonly TrackingService $trackingService
    ) {}

    /**
     * Admin Dashboard
     */
    public function admin(Request $request): View
    {
        $days = (int) $request->get('days', 30);
        $granularity = (string) $request->get('granularity', 'daily');

        $data = $this->dashboardService->getMetricsForUser(auth()->user());
        $analytics = $this->dashboardService->getAdminAnalytics($days, $granularity);

        return view('dashboards.admin.index', array_merge(
            $data,
            ['analytics' => $analytics],
            $this->buildMapAndWeatherData($data['recentShipments'])
        ));
    }

    /**
     * Logistics Operator Dashboard
     */
    public function operator(Request $request): View
    {
        $days = (int) $request->get('days', 30);
        $granularity = (string) $request->get('granularity', 'daily');

        $data = $this->dashboardService->getMetricsForUser(auth()->user());
        $analytics = $this->dashboardService->getAdminAnalytics($days, $granularity, auth()->user());

        return view('dashboards.operator.index', array_merge(
            $data,
            ['analytics' => $analytics],
            $this->buildMapAndWeatherData($data['recentShipments'])
        ));
    }

    /**
     * Customer Dashboard
     */
    public function customer(Request $request): View
    {
        $days = (int) $request->get('days', 30);
        $granularity = (string) $request->get('granularity', 'daily');

        $data = $this->dashboardService->getMetricsForUser(auth()->user());
        $analytics = $this->dashboardService->getAdminAnalytics($days, $granularity, auth()->user());

        return view('dashboards.customer.index', array_merge(
            $data,
            ['analytics' => $analytics],
            $this->buildMapAndWeatherData($data['recentShipments'])
        ));
    }

    private function buildMapAndWeatherData($shipments): array
    {
        $shipments->loadMissing(['origin', 'destination', 'trackingEvents.location']);

        $routes = collect();
        $focusShipment = $shipments->first();

        foreach ($shipments as $shipment) {
            $points = [];

            if ($shipment->origin && $shipment->origin->latitude !== null && $shipment->origin->longitude !== null) {
                $points[] = [
                    'name' => $shipment->origin->name . ' (' . $shipment->origin->city . ')',
                    'type' => 'Origin',
                    'shipment' => $shipment->shipment_number,
                    'status' => strtoupper($shipment->current_status),
                    'lat' => (float) $shipment->origin->latitude,
                    'lon' => (float) $shipment->origin->longitude,
                ];
            }

            foreach ($shipment->trackingEvents->sortBy('event_time') as $ev) {
                $lat = $ev->latitude ?? $ev->location?->latitude;
                $lon = $ev->longitude ?? $ev->location?->longitude;
                if ($lat !== null && $lon !== null) {
                    $points[] = [
                        'name' => $ev->location?->name ?? 'Transit Checkpoint',
                        'type' => 'Checkpoint',
                        'shipment' => $shipment->shipment_number,
                        'status' => ucfirst(str_replace('_', ' ', $ev->status ?? $ev->event_type)),
                        'lat' => (float) $lat,
                        'lon' => (float) $lon,
                    ];
                }
            }

            if ($shipment->destination && $shipment->destination->latitude !== null && $shipment->destination->longitude !== null) {
                $points[] = [
                    'name' => $shipment->destination->name . ' (' . $shipment->destination->city . ')',
                    'type' => 'Destination',
                    'shipment' => $shipment->shipment_number,
                    'status' => strtoupper($shipment->current_status),
                    'lat' => (float) $shipment->destination->latitude,
                    'lon' => (float) $shipment->destination->longitude,
                ];
            }

            if (count($points) > 0) {
                $carrierName = strtolower($shipment->carrier?->name ?? '');
                $mode = str_contains($carrierName, 'maersk') || str_contains($carrierName, 'cma') || str_contains($carrierName, 'ocean') || str_contains($carrierName, 'sea')
                    ? 'ship'
                    : (str_contains($carrierName, 'jne') || str_contains($carrierName, 'truck') || str_contains($carrierName, 'land')
                        ? 'truck'
                        : 'plane');

                $routes->push([
                    'shipment_number' => $shipment->shipment_number,
                    'status' => strtoupper($shipment->current_status ?? ''),
                    'carrier' => $shipment->carrier?->name ?? '-',
                    'transport_mode' => $mode,
                    'points' => $points,
                ]);
            }
        }

        $weatherLocationName = 'Global Network';
        $weather = null;
        $forecast = null;

        if ($focusShipment) {
            $currentLoc = $this->trackingService->getCurrentLocation($focusShipment);
            $lat = $currentLoc['latitude'] ?? ($focusShipment->destination?->latitude !== null ? (float) $focusShipment->destination->latitude : null);
            $lon = $currentLoc['longitude'] ?? ($focusShipment->destination?->longitude !== null ? (float) $focusShipment->destination->longitude : null);

            $weatherLocationName = $currentLoc['name'] ?? ($focusShipment->destination?->city ?? 'Destination');
            $weather = $this->weatherService->getCurrentWeather($lat, $lon);
            $forecast = $this->weatherService->getWeatherForecast($lat, $lon, 5);
        }

        return [
            'mapRoutes' => $routes->values(),
            'weatherLocationName' => $weatherLocationName,
            'focusShipmentNumber' => $focusShipment?->shipment_number,
            'dashboardWeather' => $weather,
            'dashboardForecast' => $forecast,
        ];
    }
}
