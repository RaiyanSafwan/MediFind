<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PharmacyMapController;
use App\Http\Controllers\Api\InventoryAlertController;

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
Route::prefix('inventory/alerts')->group(function () {

    Route::get('/low-stock', [
        InventoryAlertController::class,
        'lowStock'
    ]);

    Route::get('/near-expiry', [
        InventoryAlertController::class,
        'nearExpiry'
    ]);

    Route::get('/thresholds', [
        InventoryAlertController::class,
        'thresholds'
    ]);

    Route::patch('/{inventoryId}/threshold', [
        InventoryAlertController::class,
        'updateThreshold'
    ])->whereNumber('inventoryId');

});