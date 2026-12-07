<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use InvalidArgumentException;

class RouteService
{
    /**
     * Travel modes offered to customers, mapped to
     * OpenRouteService routing profiles.
     */
    public const PROFILES = [
        'driving' => 'driving-car',
        'cycling' => 'cycling-regular',
        'walking' => 'foot-walking',
    ];

    /**
     * Human readable names for each travel mode.
     */
    public const LABELS = [
        'driving' => 'Car',
        'cycling' => 'Bicycle',
        'walking' => 'Walking',
    ];

    /**
     * Get the route between two points for one travel mode.
     *
     * Returns null when the provider is unavailable, the API key
     * is missing or no route can be found, so the caller can fall
     * back to showing the pharmacy location and external map links.
     */
    public function getRoute(
        string $mode,
        float $startLongitude,
        float $startLatitude,
        float $endLongitude,
        float $endLatitude
    ): ?array {

        if (!array_key_exists($mode, self::PROFILES)) {
            throw new InvalidArgumentException(
                "Unsupported travel mode: {$mode}"
            );
        }

        $profile = self::PROFILES[$mode];

        $apiKey = config('services.openrouteservice.key');

        if (empty($apiKey)) {
            Log::warning('OpenRouteService API key is missing.');
            return null;
        }

        try {
            // A short network hiccup should not hide a travel mode, so a
            // failed connection is tried once more. Error responses from
            // the provider (4xx/5xx) are not repeated.
            $response = Http::withHeaders([
                'Authorization' => $apiKey,
                'Content-Type' => 'application/json',
            ])->connectTimeout(5)->timeout(10)->retry(
                2,
                300,
                fn ($exception) => $exception instanceof ConnectionException,
                false
            )->get(
                rtrim(config('services.openrouteservice.url'), '/')
                    . '/v2/directions/' . $profile,
                [
                    'start' => "{$startLongitude},{$startLatitude}",
                    'end' => "{$endLongitude},{$endLatitude}",
                ]
            );

            if (!$response->successful()) {
                Log::warning('OpenRouteService request failed.', [
                    'mode' => $mode,
                    'status' => $response->status(),
                ]);

                return null;
            }

            $summary = $response->json(
                'features.0.properties.summary'
            );

            $geometry = $response->json(
                'features.0.geometry'
            );

            if (
                !is_array($summary) ||
                !isset($summary['distance'], $summary['duration']) ||
                !is_array($geometry)
            ) {
                Log::warning('OpenRouteService returned no route.', [
                    'mode' => $mode,
                ]);

                return null;
            }

            return [
                'mode' => $mode,
                'profile' => $profile,
                'distance_meters' => $summary['distance'],
                'distance_km' => round(
                    $summary['distance'] / 1000,
                    2
                ),
                'duration_seconds' => $summary['duration'],
                'duration_minutes' => round(
                    $summary['duration'] / 60,
                    1
                ),
                'geometry' => $geometry,
            ];

        } catch (\Throwable $e) {

            Log::error('OpenRouteService error.', [
                'mode' => $mode,
                'message' => $e->getMessage(),
            ]);

            return null;
        }
    }

    /**
     * Driving (car) route. Kept for existing callers.
     */
    public function getDrivingRoute(
        float $startLongitude,
        float $startLatitude,
        float $endLongitude,
        float $endLatitude
    ): ?array {
        return $this->getRoute(
            'driving',
            $startLongitude,
            $startLatitude,
            $endLongitude,
            $endLatitude
        );
    }
}
