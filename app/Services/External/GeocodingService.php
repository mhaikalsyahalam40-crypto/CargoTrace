<?php

namespace App\Services\External;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class GeocodingService
{
    /**
     * Geocode an address/city/country query using OpenStreetMap Nominatim.
     *
     * @return array{
     *     found: bool,
     *     latitude: ?float,
     *     longitude: ?float,
     *     display_name: ?string,
     *     error: ?string
     * }
     */
    public function geocode(string $query): array
    {
        $trimmed = trim($query);
        if ($trimmed === '') {
            return [
                'found' => false,
                'latitude' => null,
                'longitude' => null,
                'display_name' => null,
                'error' => 'Search query is empty.',
            ];
        }

        $timeout = (int) config('cargotrace.external.timeout_seconds', 5);
        $url = (string) config('cargotrace.external.nominatim_url', 'https://nominatim.openstreetmap.org/search');
        $userAgent = (string) config('cargotrace.external.nominatim_user_agent', 'CargoTrace-UAS-StudentApp/1.0');

        try {
            $request = Http::timeout($timeout)
                ->withHeaders([
                    'User-Agent' => $userAgent,
                    'Accept-Language' => 'en',
                ])
                ->acceptJson();
            if (app()->environment('local')) {
                $request = $request->withoutVerifying();
            }
            $response = $request->get($url, [
                    'q' => $trimmed,
                    'format' => 'json',
                    'limit' => 1,
                ]);

            if ($response->failed()) {
                return [
                    'found' => false,
                    'latitude' => null,
                    'longitude' => null,
                    'display_name' => null,
                    'error' => "Geocoding service returned HTTP {$response->status()}.",
                ];
            }

            $results = $response->json();

            if (!is_array($results) || empty($results[0]['lat']) || empty($results[0]['lon'])) {
                return [
                    'found' => false,
                    'latitude' => null,
                    'longitude' => null,
                    'display_name' => null,
                    'error' => 'No matching coordinates found for this location.',
                ];
            }

            return [
                'found' => true,
                'latitude' => round((float) $results[0]['lat'], 7),
                'longitude' => round((float) $results[0]['lon'], 7),
                'display_name' => $results[0]['display_name'] ?? $trimmed,
                'error' => null,
            ];
        } catch (Throwable $e) {
            Log::warning('GeocodingService Nominatim request failed', [
                'message' => $e->getMessage(),
                'query' => $trimmed,
            ]);

            return [
                'found' => false,
                'latitude' => null,
                'longitude' => null,
                'display_name' => null,
                'error' => 'Geocoding service unavailable. You may enter latitude and longitude manually.',
            ];
        }
    }
}
