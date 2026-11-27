<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RouteService
{
    public function getDrivingRoute(
        float $startLongitude,
        float $startLatitude,
        float $endLongitude,
        float $endLatitude
    ): ?array {

        $apiKey = config('services.openrouteservice.key');

        if (empty($apiKey)) {
            Log::warning('OpenRouteService API key is missing.');
            return null;
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => $apiKey,
                'Content-Type' => 'application/json',
            ])->connectTimeout(5)->timeout(10)->get(
                rtrim(config('services.openrouteservice.url'), '/')
                    . '/v2/directions/driving-car',
                [
                    'start' => "{$startLongitude},{$startLatitude}",
                    'end' => "{$endLongitude},{$endLatitude}",
                ]
            );

            if (!$response->successful()) {
                Log::warning('OpenRouteService request failed.', [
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
                return null;
            }

            return [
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
                'message' => $e->getMessage(),
            ]);

            return null;
        }
    }
}
