<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PharmacyBranch;
use App\Services\RouteService;
use Illuminate\Http\Request;

class PharmacyMapController extends Controller
{
    /**
     * Display active pharmacy branches with coordinates.
     */
    public function index()
    {
        $branches = PharmacyBranch::query()
            ->where('listing_status', 'active')
            ->whereHas('pharmacy', function ($query) {
                $query->where('status', 'approved');
            })
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->with('pharmacy:id,name')
            ->get()
            ->map(function ($branch) {
                return [
                    'branch_id' => $branch->id,
                    'pharmacy_name' => $branch->pharmacy->name,
                    'branch_name' => $branch->name,
                    'address' => $branch->address,
                    'contact_phone' => $branch->contact_phone,
                    'latitude' => (float) $branch->latitude,
                    'longitude' => (float) $branch->longitude,
                    'location_source' => $branch->location_source,
                    'verified' => $branch->location_verified_at !== null,
                ];
            });

        return response()->json([
            'success' => true,
            'count' => $branches->count(),
            'branches' => $branches,
        ]);
    }

    /**
     * Show a selected pharmacy branch location.
     */
    public function location($branchId)
    {
        $branch = PharmacyBranch::query()
            ->where('listing_status', 'active')
            ->whereHas('pharmacy', function ($query) {
                $query->where('status', 'approved');
            })
            ->findOrFail($branchId);

        if ($branch->latitude === null || $branch->longitude === null) {
            return response()->json([
                'success' => false,
                'message' => 'Location coordinates are unavailable.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'branch' => [
                'branch_id' => $branch->id,
                'pharmacy_name' => $branch->pharmacy->name,
                'branch_name' => $branch->name,
                'address' => $branch->address,
                'latitude' => (float) $branch->latitude,
                'longitude' => (float) $branch->longitude,
                'verified' => $branch->location_verified_at !== null,
            ],
            'map_url' => 'https://www.openstreetmap.org/?mlat='
                . $branch->latitude . '&mlon=' . $branch->longitude,
        ]);
    }

    /**
     * Calculate driving route from customer to pharmacy.
     */
    public function route(Request $request, $branchId, RouteService $routeService)
    {
        $validated = $request->validate([
            'origin_lat' => ['required', 'numeric', 'between:-90,90'],
            'origin_lng' => ['required', 'numeric', 'between:-180,180'],
        ]);

        $branch = PharmacyBranch::query()
            ->where('listing_status', 'active')
            ->whereHas('pharmacy', function ($query) {
                $query->where('status', 'approved');
            })
            ->findOrFail($branchId);

        if ($branch->latitude === null || $branch->longitude === null) {
            return response()->json([
                'success' => false,
                'message' => 'Pharmacy coordinates are unavailable.',
            ], 404);
        }

        $route = $routeService->getDrivingRoute(
            (float) $validated['origin_lng'],
            (float) $validated['origin_lat'],
            (float) $branch->longitude,
            (float) $branch->latitude
        );

        

        if ($route === null) {
            $mapUrl = 'https://www.openstreetmap.org/?mlat='
                . $branch->latitude
                . '&mlon='
                . $branch->longitude;

            return response()->json([
                'success' => false,
                'message' => 'Driving route is currently unavailable.',

                'branch' => [
                    'branch_id' => $branch->id,
                    'pharmacy_name' => $branch->pharmacy->name,
                    'branch_name' => $branch->name,
                    'address' => $branch->address,
                    'latitude' => (float) $branch->latitude,
                    'longitude' => (float) $branch->longitude,
                ],

                'map_url' => $mapUrl,

                'fallback_directions_url' =>
                    'https://www.openstreetmap.org/directions?engine=fossgis_osrm_car&route='
                    . $validated['origin_lat'] . ','
                    . $validated['origin_lng'] . ';'
                    . $branch->latitude . ','
                    . $branch->longitude,

            ], 503);
        }

        return response()->json([
            'success' => true,
            'branch_id' => $branch->id,
            'distance_km' => $route['distance_km'],
            'duration_minutes' => $route['duration_minutes'],
            'geometry' => $route['geometry'],
        ]);
    }
}
