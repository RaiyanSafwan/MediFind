<?php

namespace App\Services;

use App\Models\PharmacyBranch;

class BranchLocationService
{
    /**
     * Save coordinates after staff has reviewed and confirmed them.
     */
    public function saveReviewedCoordinates(
        PharmacyBranch $branch,
        float $latitude,
        float $longitude,
        string $source
    ): bool {
        return $this->persistCoordinates(
            $branch,
            $latitude,
            $longitude,
            $source,
            true
        );
    }

    /**
     * Legacy geocoding method.
     */
    public function updateLocation(
        PharmacyBranch $branch
    ): bool {
        $result = app(GeocodingService::class)
            ->geocode($branch->address);

        if ($result === null) {
            return false;
        }

        return $this->persistCoordinates(
            $branch,
            $result['latitude'],
            $result['longitude'],
            'nominatim',
            false
        );
    }

    private function persistCoordinates(
        PharmacyBranch $branch,
        float $latitude,
        float $longitude,
        string $source,
        bool $verified
    ): bool {
        if (
            !is_finite($latitude) ||
            !is_finite($longitude) ||
            $latitude < -90 ||
            $latitude > 90 ||
            $longitude < -180 ||
            $longitude > 180
        ) {
            return false;
        }

        if (!in_array($source, ['nominatim', 'manual'], true)) {
            return false;
        }

        return $branch->getConnection()->transaction(function () use (
            $branch,
            $latitude,
            $longitude,
            $source,
            $verified
        ) {
            $branch->latitude = $latitude;
            $branch->longitude = $longitude;
            $branch->location_source = $source;
            $branch->location_verified_at = $verified
                ? now()
                : null;

            return $branch->save();
        });
    }
}
