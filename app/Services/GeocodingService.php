<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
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

        // Successful lookups are cached for a week, so the same address is not
        // sent to Nominatim again (their usage policy asks clients to cache).
        $cacheKey = 'nominatim:' . sha1(mb_strtolower($address));

        try {
            $cached = Cache::get($cacheKey);
        } catch (\Throwable $e) {
            $cached = null;
        }

        if (is_array($cached)) {
            return $cached;
        }

        $result = $this->fetchFromNominatim($address);

        if ($result !== null) {
            try {
                Cache::put($cacheKey, $result, now()->addDays(7));
            } catch (\Throwable $e) {
                // Caching is optional; the lookup result is still returned.
            }
        }

        return $result;
    }

    private function fetchFromNominatim(string $address): ?array
    {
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
