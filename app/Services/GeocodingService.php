<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeocodingService
{
    /**
     * Convert an address into geographic coordinates
     * using the OpenStreetMap Nominatim API.
     */
    public function geocode(string $address): ?array
    {
        $address = trim($address);

        if ($address === '') {
            return null;
        }

        try {
            $response = Http::withHeaders([
                'User-Agent' => config(
                    'services.nominatim.user_agent'
                ),
            ])->timeout(20)->get(
                rtrim(config('services.nominatim.url'), '/') . '/search',
                [
                    'q' => $address,
                    'format' => 'jsonv2',
                    'limit' => 1,
                    'countrycodes' => 'bd',
                ]
            );

            if (!$response->successful()) {
                Log::warning('Nominatim API request failed.', [
                    'status' => $response->status(),
                ]);

                return null;
            }

            $result = $response->json('0');

            if (
                !is_array($result) ||
                !isset($result['lat'], $result['lon'])
            ) {
                return null;
            }

            $latitude = (float) $result['lat'];
            $longitude = (float) $result['lon'];

            if (
                $latitude < -90 ||
                $latitude > 90 ||
                $longitude < -180 ||
                $longitude > 180
            ) {
                return null;
            }

            return [
                'latitude' => $latitude,
                'longitude' => $longitude,
                'display_name' => $result['display_name'] ?? null,
            ];

        } catch (\Throwable $e) {

            Log::error('Geocoding service error.', [
                'message' => $e->getMessage(),
            ]);

            return null;
        }
    }
}
