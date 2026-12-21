<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PharmacyMapController;

// Health Check
Route::get('/health', function () {
    return response()->json([
        'success' => true,
        'message' => 'MediFind API is running successfully.',
    ]);
});

// Feature 4: Pharmacy Map and Route APIs
Route::get('/pharmacies/map', [
    PharmacyMapController::class,
    'index'
]);

Route::get('/pharmacies/{branchId}/location', [
    PharmacyMapController::class,
    'location'
])->whereNumber('branchId');

Route::get('/pharmacies/{branchId}/route', [
    PharmacyMapController::class,
    'route'
])->whereNumber('branchId')->middleware('throttle:30,1');

// Feature 01: Inventory Low-Stock and Near-Expiry Alerts
// The alert data now lives in routes/web.php under /staff/alerts, behind
// staff login, and is limited to the staff member's assigned branches.
// (Before, these public routes let anyone read stock or change thresholds.)