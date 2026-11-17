
<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PharmacyMapController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Feature 4: Pharmacy Map and Route APIs

Route::get('/pharmacies/map', [
    PharmacyMapController::class,
    'index'
]);

Route::get('/pharmacies/{branchId}/location', [
    PharmacyMapController::class,
    'location'
]);

Route::get('/pharmacies/{branchId}/route', [
    PharmacyMapController::class,
    'route'
]);
