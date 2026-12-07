<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Pharmacy;
use App\Models\PharmacyBranch;
use App\Services\BranchLocationService;
use App\Services\GeocodingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PharmacyAddressValidationController extends Controller
{
    /**
     * Show branches assigned to the pharmacy staff member.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        if (!$user && app()->environment('local')) {
            $user = User::on('module2')->find(4);
        }

        abort_unless(
            $user &&
            $user->role === 'pharmacy_staff' &&
            $user->is_active,
            403,
            'Active pharmacy staff access is required.'
        );

        $assignedBranchIds = DB::connection('module2')
            ->table('branch_staff')
            ->where('user_id', $user->id)
            ->where('is_active', true)
            ->pluck('branch_id');

        $branches = PharmacyBranch::on('module2')
            ->whereIn('id', $assignedBranchIds)
            ->orderBy('name')
            ->get([
                'id',
                'pharmacy_id',
                'name',
                'address',
                'latitude',
                'longitude',
                'location_source',
                'location_verified_at',
            ]);

        // Load pharmacy details from the same Module 2 database.
        foreach ($branches as $branch) {
            $branch->setRelation(
                'pharmacy',
                Pharmacy::on('module2')->find($branch->pharmacy_id)
            );
        }

        return view(
            'pharmacy-staff.address-validation',
            compact('branches')
        );
    }

    /**
     * Return saved coordinates or a Nominatim suggestion.
     */
    public function lookup(
        Request $request,
        GeocodingService $geocodingService
    ) {
        $validated = $request->validate([
            'branch_id' => ['required', 'integer'],
        ]);

        $branch = $this->assignedBranch(
            $request,
            (int) $validated['branch_id']
        );

        if (
            $branch->location_verified_at !== null &&
            $branch->latitude !== null &&
            $branch->longitude !== null
        ) {
            return response()->json([
                'success' => true,
                'saved_location' => true,
                'suggestion' => [
                    'latitude' => (float) $branch->latitude,
                    'longitude' => (float) $branch->longitude,
                    'display_name' => $branch->address,
                    'match_type' => 'saved_location',
                ],
                'match_type' => 'saved_location',
                'is_approximate' => false,
                'message' => 'Previously reviewed branch location loaded successfully.',
            ]);
        }

        if (empty(trim((string) $branch->address))) {
            return response()->json([
                'success' => false,
                'message' => 'This branch does not have an address. Please enter coordinates manually.',
            ], 422);
        }

        $result = $geocodingService->geocode($branch->address);

        if ($result === null) {
            return response()->json([
                'success' => false,
                'message' => 'No location suggestion was found. You can select the exact branch location manually on the map.',
            ], 503);
        }

        $matchType = $result['match_type'] ?? 'full_address';
        $isApproximate = $matchType === 'simplified_address';

        return response()->json([
            'success' => true,
            'suggestion' => [
                'latitude' => $result['latitude'],
                'longitude' => $result['longitude'],
                'display_name' => $result['display_name'] ?? null,
                'match_type' => $matchType,
            ],
            'match_type' => $matchType,
            'is_approximate' => $isApproximate,
            'message' => $isApproximate
                ? 'An approximate area suggestion was found. Verify the exact pharmacy location on the map before saving.'
                : 'An address suggestion was found. Verify the marker before saving.',
        ]);
    }

    /**
     * Save coordinates only after staff review.
     */
    public function save(
        Request $request,
        BranchLocationService $locationService
    ) {
        $validated = $request->validate([
            'branch_id' => ['required', 'integer'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'source' => ['required', 'in:nominatim,manual'],
        ]);

        $branch = $this->assignedBranch(
            $request,
            (int) $validated['branch_id']
        );

        $saved = $locationService->saveReviewedCoordinates(
            $branch,
            (float) $validated['latitude'],
            (float) $validated['longitude'],
            $validated['source']
        );

        if (!$saved) {
            return response()->json([
                'success' => false,
                'message' => 'Coordinates could not be saved. Please check the values.',
            ], 422);
        }

        $branch->refresh();

        return response()->json([
            'success' => true,
            'message' => 'Branch location saved successfully.',
            'branch' => [
                'id' => $branch->id,
                'latitude' => (float) $branch->latitude,
                'longitude' => (float) $branch->longitude,
                'location_source' => $branch->location_source,
                'location_verified_at' => $branch->location_verified_at,
            ],
        ]);
    }

    /**
     * Verify staff assignment and retrieve the branch from Module 2 DB.
     */
    private function assignedBranch(
        Request $request,
        int $branchId
    ): PharmacyBranch {
        $user = $request->user();

        if (!$user && app()->environment('local')) {
            $user = User::on('module2')->find(4);
        }

        abort_unless(
            $user &&
            $user->role === 'pharmacy_staff' &&
            $user->is_active,
            403,
            'Active pharmacy staff access is required.'
        );

        $isAssigned = DB::connection('module2')
            ->table('branch_staff')
            ->where('user_id', $user->id)
            ->where('branch_id', $branchId)
            ->where('is_active', true)
            ->exists();

        abort_unless(
            $isAssigned,
            403,
            'You are not assigned to this pharmacy branch.'
        );

        return PharmacyBranch::on('module2')->findOrFail($branchId);
    }
}
