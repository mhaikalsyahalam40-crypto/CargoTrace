<?php

namespace App\Services\External;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class WeatherService
{
    /**
     * Fetch current weather conditions for a coordinate pair.
     *
     * NOTE: Weather data is informational operational context only and is
     * never presented as proof of delay prediction.
     *
     * @return array{
     *     available: bool,
     *     provider: string,
     *     temperature_c: ?float,
     *     wind_speed_kmh: ?float,
     *     condition: string,
     *     observed_at: ?string,
     *     disclaimer: string,
     *     error: ?string
     * }
     */
    public function getCurrentWeather(?float $latitude, ?float $longitude): array
    {
        $disclaimer = 'Informational weather observation only; not used as proof of delay prediction.';

        if ($latitude === null || $longitude === null) {
            return [
                'available' => false,
                'provider' => 'none',
                'temperature_c' => null,
                'wind_speed_kmh' => null,
                'condition' => 'Coordinates unavailable',
                'observed_at' => null,
                'disclaimer' => $disclaimer,
                'error' => 'Location coordinates are not set.',
            ];
        }

        $cacheKey = sprintf('weather:%s:%s', round($latitude, 3), round($longitude, 3));

        $cached = Cache::get($cacheKey);
        if (is_array($cached) && ($cached['available'] ?? false) === true) {
            return $cached;
        }

        $apiKey = config('cargotrace.external.openweather_api_key');
        $provider = config('cargotrace.external.weather_provider', 'open_meteo');

        $result = ($provider === 'openweather' && !empty($apiKey))
            ? $this->fetchFromOpenWeather($latitude, $longitude, $apiKey, $disclaimer)
            : $this->fetchFromOpenMeteo($latitude, $longitude, $disclaimer);

        if (($result['available'] ?? false) === true) {
            Cache::put($cacheKey, $result, now()->addMinutes(15));
        }

        return $result;
    }

    private function fetchFromOpenMeteo(float $latitude, float $longitude, string $disclaimer): array
    {
        $timeout = (int) config('cargotrace.external.timeout_seconds', 5);
        $url = (string) config('cargotrace.external.open_meteo_url', 'https://api.open-meteo.com/v1/forecast');

        try {
            $request = Http::timeout($timeout)->acceptJson();
            if (app()->environment('local')) {
                $request = $request->withoutVerifying();
            }
            $response = $request->get($url, [
                    'latitude' => $latitude,
                    'longitude' => $longitude,
                    'current' => 'temperature_2m,wind_speed_10m,weather_code',
                    'timezone' => 'UTC',
                ]);

            if ($response->failed()) {
                return $this->fallbackResponse('open_meteo', $disclaimer, "Weather service returned HTTP {$response->status()}.");
            }

            $current = $response->json('current');

            if (!is_array($current) || !array_key_exists('temperature_2m', $current)) {
                return $this->fallbackResponse('open_meteo', $disclaimer, 'Weather service returned empty or incomplete data.');
            }

            $code = (int) ($current['weather_code'] ?? -1);

            return [
                'available' => true,
                'provider' => 'Open-Meteo',
                'temperature_c' => isset($current['temperature_2m']) ? (float) $current['temperature_2m'] : null,
                'wind_speed_kmh' => isset($current['wind_speed_10m']) ? (float) $current['wind_speed_10m'] : null,
                'condition' => $this->describeWmoCode($code),
                'observed_at' => $current['time'] ?? now()->toIso8601String(),
                'disclaimer' => $disclaimer,
                'error' => null,
            ];
        } catch (Throwable $e) {
            Log::warning('WeatherService Open-Meteo request failed', [
                'message' => $e->getMessage(),
                'lat' => $latitude,
                'lon' => $longitude,
            ]);

            return $this->fallbackResponse('Open-Meteo', $disclaimer, 'Weather service temporarily unavailable.');
        }
    }

    private function fetchFromOpenWeather(float $latitude, float $longitude, string $apiKey, string $disclaimer): array
    {
        $timeout = (int) config('cargotrace.external.timeout_seconds', 5);
        $url = (string) config('cargotrace.external.openweather_url');

        try {
            $response = Http::timeout($timeout)
                ->acceptJson()
                ->get($url, [
                    'lat' => $latitude,
                    'lon' => $longitude,
                    'appid' => $apiKey,
                    'units' => 'metric',
                ]);

            if ($response->failed()) {
                return $this->fallbackResponse('OpenWeatherMap', $disclaimer, "Weather service returned HTTP {$response->status()}.");
            }

            $data = $response->json();

            if (!is_array($data) || !isset($data['main']['temp'])) {
                return $this->fallbackResponse('OpenWeatherMap', $disclaimer, 'Weather service returned empty data.');
            }

            return [
                'available' => true,
                'provider' => 'OpenWeatherMap',
                'temperature_c' => (float) $data['main']['temp'],
                'wind_speed_kmh' => isset($data['wind']['speed']) ? round((float) $data['wind']['speed'] * 3.6, 1) : null,
                'condition' => ucfirst((string) ($data['weather'][0]['description'] ?? 'Unavailable')),
                'observed_at' => now()->toIso8601String(),
                'disclaimer' => $disclaimer,
                'error' => null,
            ];
        } catch (Throwable $e) {
            Log::warning('WeatherService OpenWeatherMap request failed', [
                'message' => $e->getMessage(),
            ]);

            return $this->fallbackResponse('OpenWeatherMap', $disclaimer, 'Weather service temporarily unavailable.');
        }
    }

    /**
     * Fetch multi-day weather forecast ("Prediksi Cuaca") for a coordinate pair via Open-Meteo.
     *
     * @return array{
     *     available: bool,
     *     provider: string,
     *     days: array<int, array{
     *         date: string,
     *         condition: string,
     *         icon: string,
     *         temp_min_c: ?float,
     *         temp_max_c: ?float,
     *         precipitation_prob: ?int,
     *         wind_speed_max_kmh: ?float
     *     }>,
     *     disclaimer: string,
     *     error: ?string
     * }
     */
    public function getWeatherForecast(?float $latitude, ?float $longitude, int $days = 5): array
    {
        $disclaimer = 'Informational weather forecast only; not used as proof of delay prediction.';

        if ($latitude === null || $longitude === null) {
            return [
                'available' => false,
                'provider' => 'none',
                'days' => [],
                'disclaimer' => $disclaimer,
                'error' => 'Location coordinates are not set.',
            ];
        }

        $days = min(max($days, 1), 7);
        $cacheKey = sprintf('weather_forecast:%s:%s:%d', round($latitude, 3), round($longitude, 3), $days);

        $cached = Cache::get($cacheKey);
        if (is_array($cached) && ($cached['available'] ?? false) === true) {
            return $cached;
        }

        $timeout = (int) config('cargotrace.external.timeout_seconds', 5);
        $url = (string) config('cargotrace.external.open_meteo_url', 'https://api.open-meteo.com/v1/forecast');

        try {
            $request = Http::timeout($timeout)->acceptJson();
            if (app()->environment('local')) {
                $request = $request->withoutVerifying();
            }
            $response = $request->get($url, [
                    'latitude' => $latitude,
                    'longitude' => $longitude,
                    'daily' => 'weather_code,temperature_2m_max,temperature_2m_min,precipitation_probability_max,wind_speed_10m_max',
                    'forecast_days' => $days,
                    'timezone' => 'auto',
                ]);

            if ($response->failed()) {
                return [
                    'available' => false,
                    'provider' => 'Open-Meteo',
                    'days' => [],
                    'disclaimer' => $disclaimer,
                    'error' => "Forecast service returned HTTP {$response->status()}.",
                ];
            }

            $daily = $response->json('daily');
            if (!is_array($daily) || empty($daily['time'])) {
                return [
                    'available' => false,
                    'provider' => 'Open-Meteo',
                    'days' => [],
                    'disclaimer' => $disclaimer,
                    'error' => 'Forecast service returned empty data.',
                ];
            }

            $forecastDays = [];
            foreach ($daily['time'] as $idx => $date) {
                $code = (int) ($daily['weather_code'][$idx] ?? -1);
                $forecastDays[] = [
                    'date' => (string) $date,
                    'condition' => $this->describeWmoCode($code),
                    'icon' => $this->iconForWmoCode($code),
                    'temp_min_c' => isset($daily['temperature_2m_min'][$idx]) ? (float) $daily['temperature_2m_min'][$idx] : null,
                    'temp_max_c' => isset($daily['temperature_2m_max'][$idx]) ? (float) $daily['temperature_2m_max'][$idx] : null,
                    'precipitation_prob' => isset($daily['precipitation_probability_max'][$idx]) ? (int) $daily['precipitation_probability_max'][$idx] : null,
                    'wind_speed_max_kmh' => isset($daily['wind_speed_10m_max'][$idx]) ? (float) $daily['wind_speed_10m_max'][$idx] : null,
                ];
            }

            $result = [
                'available' => true,
                'provider' => 'Open-Meteo',
                'days' => $forecastDays,
                'disclaimer' => $disclaimer,
                'error' => null,
            ];

            Cache::put($cacheKey, $result, now()->addMinutes(30));

            return $result;
        } catch (Throwable $e) {
            Log::warning('WeatherService forecast request failed', [
                'message' => $e->getMessage(),
                'lat' => $latitude,
                'lon' => $longitude,
            ]);

            return [
                'available' => false,
                'provider' => 'Open-Meteo',
                'days' => [],
                'disclaimer' => $disclaimer,
                'error' => 'Weather forecast temporarily unavailable.',
            ];
        }
    }

    private function iconForWmoCode(int $code): string
    {
        return match (true) {
            $code === 0 => '☀️',
            in_array($code, [1, 2, 3], true) => '⛅',
            in_array($code, [45, 48], true) => '🌫️',
            in_array($code, [51, 53, 55, 56, 57], true) => '🌦️',
            in_array($code, [61, 63, 65, 66, 67, 80, 81, 82], true) => '🌧️',
            in_array($code, [71, 73, 75, 77, 85, 86], true) => '❄️',
            in_array($code, [95, 96, 99], true) => '⛈️',
            default => '🌤️',
        };
    }

    private function fallbackResponse(string $provider, string $disclaimer, string $error): array
    {
        return [
            'available' => false,
            'provider' => $provider,
            'temperature_c' => null,
            'wind_speed_kmh' => null,
            'condition' => 'Unavailable (fallback active)',
            'observed_at' => null,
            'disclaimer' => $disclaimer,
            'error' => $error,
        ];
    }

    private function describeWmoCode(int $code): string
    {
        return match (true) {
            $code === 0 => 'Clear sky',
            in_array($code, [1, 2, 3], true) => 'Partly cloudy',
            in_array($code, [45, 48], true) => 'Fog',
            in_array($code, [51, 53, 55, 56, 57], true) => 'Drizzle',
            in_array($code, [61, 63, 65, 66, 67, 80, 81, 82], true) => 'Rain',
            in_array($code, [71, 73, 75, 77, 85, 86], true) => 'Snow',
            in_array($code, [95, 96, 99], true) => 'Thunderstorm',
            default => 'Variable conditions',
        };
    }
}
