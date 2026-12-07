<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PharmacyBranch;
use App\Services\RouteService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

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
                    'verified_at' => $branch->location_verified_at?->toIso8601String(),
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
     * External map links used when the route cannot be calculated.
     */
    private const OSM_ENGINES = [
        'driving' => 'fossgis_osrm_car',
        'cycling' => 'fossgis_osrm_bike',
        'walking' => 'fossgis_osrm_foot',
    ];

    private const GOOGLE_TRAVEL_MODES = [
        'driving' => 'driving',
        'cycling' => 'bicycling',
        'walking' => 'walking',
    ];

    /**
     * Calculate the route from the customer to a pharmacy for one
     * travel mode: driving (car), cycling (bicycle) or walking.
     */
    public function route(Request $request, $branchId, RouteService $routeService)
    {
        $validated = $request->validate([
            'origin_lat' => ['required', 'numeric', 'between:-90,90'],
            'origin_lng' => ['required', 'numeric', 'between:-180,180'],
            'mode' => ['nullable', Rule::in(array_keys(RouteService::PROFILES))],
        ]);

        $mode = $validated['mode'] ?? 'driving';
        $modeLabel = RouteService::LABELS[$mode];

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

        $route = $routeService->getRoute(
            $mode,
            (float) $validated['origin_lng'],
            (float) $validated['origin_lat'],
            (float) $branch->longitude,
            (float) $branch->latitude
        );

        if ($route === null) {
            $origin = $validated['origin_lat'] . ',' . $validated['origin_lng'];
            $destination = $branch->latitude . ',' . $branch->longitude;

            return response()->json([
                'success' => false,
                'mode' => $mode,
                'mode_label' => $modeLabel,
                'message' => $modeLabel . ' route is currently unavailable.',

                'branch' => [
                    'branch_id' => $branch->id,
                    'pharmacy_name' => $branch->pharmacy->name,
                    'branch_name' => $branch->name,
                    'address' => $branch->address,
                    'latitude' => (float) $branch->latitude,
                    'longitude' => (float) $branch->longitude,
                ],

                'map_url' => 'https://www.openstreetmap.org/?mlat='
                    . $branch->latitude
                    . '&mlon='
                    . $branch->longitude,

                'fallback_directions_url' =>
                    'https://www.openstreetmap.org/directions?engine='
                    . self::OSM_ENGINES[$mode]
                    . '&route=' . $origin . ';' . $destination,

                'google_maps_url' =>
                    'https://www.google.com/maps/dir/?api=1'
                    . '&origin=' . $origin
                    . '&destination=' . $destination
                    . '&travelmode=' . self::GOOGLE_TRAVEL_MODES[$mode],

            ], 503);
        }

        return response()->json([
            'success' => true,
            'branch_id' => $branch->id,
            'mode' => $mode,
            'mode_label' => $modeLabel,
            'distance_meters' => $route['distance_meters'],
            'distance_km' => $route['distance_km'],
            'duration_seconds' => $route['duration_seconds'],
            'duration_minutes' => $route['duration_minutes'],
            'geometry' => $route['geometry'],
        ]);
    }
}
