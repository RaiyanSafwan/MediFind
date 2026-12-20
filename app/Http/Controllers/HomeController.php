<?php

namespace App\Http\Controllers;

use App\Services\MedicineAvailabilityService;
use App\Services\OpeningHoursService;
use App\Services\PharmacyDirectoryService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class HomeController extends Controller
{
    public function index(
        PharmacyDirectoryService $directory,
        MedicineAvailabilityService $availability,
        OpeningHoursService $openingHours
    ) {
        $stats = ['pharmacies' => 0, 'branches' => 0, 'medicines' => 0, 'open_now' => 0];
        $popular = [];
        $branches = collect();

        // The home page must always load, even if part of the data is missing.
        try {
            $now = $openingHours->now();
            $branches = $directory->search(null, false, $now);

            $stats['branches'] = $branches->count();
            $stats['pharmacies'] = $branches->pluck('pharmacy_name')->unique()->count();
            $stats['open_now'] = $branches->where('opening_status.state', 'open')->count();

            $names = $availability->inStockMedicineNames($now);
            $popular = array_slice($names['brands'] ?? [], 0, 10);

            $stats['medicines'] = DB::table('medicines')->where('is_active', true)->count();
        } catch (Throwable $e) {
            Log::warning('Home page data could not be loaded: ' . $e->getMessage());
        }

        return view('home', [
            'stats' => $stats,
            'popular' => $popular,
            'branches' => $branches->take(6),
        ]);
    }
}
