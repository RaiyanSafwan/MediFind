<?php

namespace App\Http\Controllers;

use App\Services\OpeningHoursService;
use App\Services\PharmacyDirectoryService;
use Illuminate\Http\Request;

/**
 * Module 3, Feature 8: public directory of participating pharmacy branches.
 */
class PharmacyDirectoryController extends Controller
{
    public function index(
        Request $request,
        PharmacyDirectoryService $directory,
        OpeningHoursService $openingHours
    ) {
        $search = $request->query('q');
        $search = is_string($search) ? trim(mb_substr($search, 0, 100)) : '';
        $openNow = $request->query('open') === 'now';

        $now = $openingHours->now();

        return view('directory.index', [
            'branches' => $directory->search($search, $openNow, $now),
            'totalPublished' => $directory->eligibleBranches()->count(),
            'search' => $search,
            'openNow' => $openNow,
            'now' => $now,
        ]);
    }

    public function show(
        int $branch,
        PharmacyDirectoryService $directory,
        OpeningHoursService $openingHours
    ) {
        $now = $openingHours->now();
        $details = $directory->find($branch, $now);

        // Draft, inactive or suspended listings, and branches of
        // pharmacies that are not approved, are not public.
        abort_if($details === null, 404);

        return view('directory.show', [
            'branch' => $details,
            'now' => $now,
        ]);
    }
}
