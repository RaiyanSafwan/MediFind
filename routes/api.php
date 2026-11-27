<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PharmacyMapController;

// Feature 4: Pharmacy Map and Route APIs

Route::get('/pharmacies/map', [
    PharmacyMapController::class,
    'index'
]);

Route::get('/pharmacies/{branchId}/location', [
    PharmacyMapController::class,
    'location'
])->whereNumber('branchId');

// Limited to 30 requests per minute per user/IP to protect the
// OpenRouteService free quota.
Route::get('/pharmacies/{branchId}/route', [
    PharmacyMapController::class,
    'route'
])->whereNumber('branchId')->middleware('throttle:30,1');
