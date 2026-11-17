<?php

namespace App\Services;

use App\Models\PharmacyBranch;
use Illuminate\Support\Facades\DB;

class BranchLocationService
{
    public function updateLocation(
        PharmacyBranch $branch
    ): bool {

        $result = app(GeocodingService::class)
            ->geocode($branch->address);

        if ($result === null) {
            return false;
        }

        return DB::transaction(function () use (
            $branch,
            $result
        ) {

            $branch->latitude = $result['latitude'];
            $branch->longitude = $result['longitude'];
            $branch->location_source = 'nominatim';

            // Geocoding does not mean manually verified.
            $branch->location_verified_at = null;

            return $branch->save();
        });
    }
}
