<?php

namespace App\Http\Controllers;

use App\Services\MedicineAvailabilityService;
use App\Services\OpeningHoursService;
use App\Services\StockFreshnessService;
use Illuminate\Http\Request;

/**
 * Module 3, Feature 9: filter medicine search results by stock freshness,
 * opening hours and pharmacy confirmation status.
 */
class MedicineAvailabilityController extends Controller
{
    public function index(
        Request $request,
        MedicineAvailabilityService $availability,
        StockFreshnessService $freshness,
        OpeningHoursService $openingHours
    ) {
        $filters = $availability->normalizeFilters($request->query());

        $freshnessOptions = [];
        foreach ($freshness->filterOptionsHours() as $hours) {
            $freshnessOptions[$hours] = 'Updated within ' . $freshness->describeHours($hours);
        }

        return view('directory.availability', [
            'filters' => $filters,
            'results' => $availability->search($filters),
            'suggestions' => $availability->inStockMedicineNames(),
            'freshnessOptions' => $freshnessOptions,
            'confirmedHoursLabel' => $freshness->describeHours($freshness->confirmedWithinHours()),
            'now' => $openingHours->now(),
        ]);
    }
}
